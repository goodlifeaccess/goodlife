<?php
/**
 * TEMPORARY Laravel cache cleanup script for shared cPanel hosting (no SSH needed).
 *
 * Clears ONLY:
 *   - storage/framework/cache/data   (file-cache entries named as 40-char hashes)
 *   - storage/framework/views        (compiled Blade files named <hash>.php)
 *   - bootstrap/cache                (packages.php, services.php; optionally
 *                                     config.php, events.php, routes-*.php)
 *
 * Never touches: sessions, storage/app (uploads), storage/logs, .env, vendor,
 * app source, database, public files. Symlinks are never followed or removed.
 *
 * Usage: upload into the site's web root (the folder that holds Laravel's
 * index.php), open it in a browser, run a DRY RUN, review, then DELETE, then
 * use the "Delete this script" button. It disables itself 2 hours after upload.
 *
 * Plain PHP only, works on PHP 7.4 to 8.x (this app needs PHP 8.2 or newer).
 */

declare(strict_types=1);

// ---------------------------------------------------------------- settings --

// Secret token. Change it if you like (at least 32 random characters).
const CLEANUP_TOKEN = 'aadc0dc3c94d046ff01d604393e60a00d9a25c4387312212';

// Leave empty to auto-detect from index.php next to this script. Otherwise
// give the Laravel folder (the one containing "artisan"), for example:
// const LARAVEL_ROOT = __DIR__ . '/../goodlife';
const LARAVEL_ROOT = '';

// The script stops working this many seconds after the file was uploaded/saved.
const EXPIRE_AFTER_SECONDS = 7200;

// How many file names to list in the report (totals always count everything).
const MAX_LISTED = 300;

// ------------------------------------------------------------------ setup ---

ini_set('display_errors', '0');
error_reporting(0);
@set_time_limit(300);

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function human_bytes(float $b): string
{
    $u = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = 0;
    while ($b >= 1024 && $i < count($u) - 1) {
        $b /= 1024;
        $i++;
    }
    return ($i === 0 ? (string) (int) $b : number_format($b, 2)) . ' ' . $u[$i];
}

/** True when $path is $base itself or strictly inside it (both real paths). */
function is_inside(string $path, string $base): bool
{
    $base = rtrim($base, '/\\');
    if ($path === $base) {
        return true;
    }
    $prefix = $base . DIRECTORY_SEPARATOR;
    return strncmp($path, $prefix, strlen($prefix)) === 0;
}

/** Path relative to the Laravel root, with forward slashes. Never shows the absolute path. */
function rel(string $path, string $root): string
{
    $root = rtrim($root, '/\\') . DIRECTORY_SEPARATOR;
    if (strncmp($path, $root, strlen($root)) === 0) {
        $path = substr($path, strlen($root));
    }
    return str_replace('\\', '/', $path);
}

function looks_like_laravel(string $dir): bool
{
    return is_file($dir . '/artisan')
        && is_file($dir . '/bootstrap/app.php')
        && is_dir($dir . '/storage/framework')
        && is_dir($dir . '/bootstrap/cache');
}

/** Find the Laravel root: explicit setting, then index.php's vendor path, then the parent folder. */
function find_laravel_root(): ?string
{
    $candidates = [];
    if (LARAVEL_ROOT !== '') {
        $candidates[] = LARAVEL_ROOT;
    } else {
        $index = __DIR__ . '/index.php';
        if (is_file($index) && !is_link($index)) {
            $src = (string) file_get_contents($index, false, null, 0, 20000);
            if (preg_match("~__DIR__\s*\.\s*['\"]([^'\"]*)/vendor/autoload\.php['\"]~", $src, $m)) {
                $candidates[] = __DIR__ . $m[1];
            }
        }
        $candidates[] = dirname(__DIR__);
    }
    foreach ($candidates as $c) {
        $real = realpath($c);
        if ($real !== false && is_dir($real) && looks_like_laravel($real)) {
            return $real;
        }
    }
    return null;
}

/**
 * Resolve an approved cache folder. It must exist, must not be a symlink,
 * and its real path must be inside the Laravel root.
 */
function resolve_target_dir(string $root, string $relDir): ?string
{
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relDir);
    // Refuse if any part of the chain below the root is a symlink.
    $walk = $root;
    foreach (explode('/', $relDir) as $part) {
        $walk .= DIRECTORY_SEPARATOR . $part;
        if (is_link($walk)) {
            return null;
        }
    }
    $real = realpath($path);
    if ($real === false || !is_dir($real) || !is_inside($real, $root) || $real === $root) {
        return null;
    }
    return $real;
}

/**
 * Scan (and optionally delete) matching files in one approved folder.
 *
 * @param array{label:string,dir:string,pattern:string,recursive:bool,prune:bool} $t
 */
function process_target(array $t, string $root, bool $delete, array &$report): void
{
    $base = resolve_target_dir($root, $t['dir']);
    if ($base === null) {
        $report['notes'][] = $t['dir'] . ': folder not found, is a symlink, or is outside the app. Skipped.';
        return;
    }
    if ($delete && !is_writable($base)) {
        $report['errors'][] = $t['dir'] . ': folder is not writable, nothing deleted here (Laravel could not rebuild it either).';
        return;
    }
    walk_dir($base, $base, $t, $root, $delete, $report, 0);
}

function walk_dir(string $dir, string $base, array $t, string $root, bool $delete, array &$report, int $depth): void
{
    if ($depth > 6) {
        return;
    }
    $entries = scandir($dir);
    if ($entries === false) {
        $report['errors'][] = rel($dir, $root) . ': could not read folder.';
        return;
    }
    foreach ($entries as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $name;

        if (is_link($path)) {
            $report['skipped'][] = rel($path, $root) . ' (symlink, not touched)';
            continue;
        }
        if (is_dir($path)) {
            if (!$t['recursive']) {
                continue;
            }
            $realSub = realpath($path);
            if ($realSub === false || !is_inside($realSub, $base) || $realSub === $base) {
                $report['skipped'][] = rel($path, $root) . ' (outside approved folder)';
                continue;
            }
            walk_dir($realSub, $base, $t, $root, $delete, $report, $depth + 1);
            // Remove a now-empty hash sub-folder (rmdir only works on empty folders).
            if ($delete && $t['prune'] && preg_match('~^[A-Fa-f0-9]{2}$~', $name)) {
                $left = scandir($realSub);
                if ($left !== false && count($left) === 2) {
                    @rmdir($realSub);
                }
            }
            continue;
        }
        if (!is_file($path)) {
            continue;
        }
        if (!preg_match($t['pattern'], $name)) {
            if ($name !== '.gitignore') {
                $report['skipped'][] = rel($path, $root) . ' (not a recognised cache file, kept)';
            }
            continue;
        }
        $real = realpath($path);
        if ($real === false || !is_inside($real, $base) || $real === $base) {
            $report['skipped'][] = rel($path, $root) . ' (outside approved folder)';
            continue;
        }

        $size = (float) (filesize($real) ?: 0);
        $relPath = rel($real, $root);

        if (!$delete) {
            $report['files'][] = [$relPath, $size];
            $report['count']++;
            $report['bytes'] += $size;
            continue;
        }
        if (@unlink($real)) {
            $report['files'][] = [$relPath, $size];
            $report['count']++;
            $report['bytes'] += $size;
        } else {
            $report['errors'][] = $relPath . ': could not delete (permission or file in use).';
        }
    }
}

/** Read-only size of a folder, used to show storage/logs. Does not follow symlinks. */
function folder_size(string $dir, int $depth = 0): float
{
    if ($depth > 6 || is_link($dir)) {
        return 0;
    }
    $total = 0.0;
    $entries = scandir($dir);
    if ($entries === false) {
        return 0;
    }
    foreach ($entries as $n) {
        if ($n === '.' || $n === '..') {
            continue;
        }
        $p = $dir . DIRECTORY_SEPARATOR . $n;
        if (is_link($p)) {
            continue;
        }
        if (is_dir($p)) {
            $total += folder_size($p, $depth + 1);
        } elseif (is_file($p)) {
            $total += (float) (filesize($p) ?: 0);
        }
    }
    return $total;
}

function page(string $title, string $body): void
{
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="robots" content="noindex,nofollow">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1"><title>' . h($title) . '</title><style>'
        . 'body{font:15px/1.5 system-ui,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;color:#222}'
        . 'h1{font-size:22px}fieldset{border:1px solid #ccc;border-radius:6px;margin:14px 0;padding:12px}'
        . 'input[type=password]{width:100%;padding:8px;font:inherit}button{padding:8px 16px;font:inherit;cursor:pointer}'
        . '.ok{background:#e8f6ea;border:1px solid #9c9;padding:10px;border-radius:6px}'
        . '.warn{background:#fff6e0;border:1px solid #e0b850;padding:10px;border-radius:6px}'
        . '.err{background:#fde8e8;border:1px solid #d99;padding:10px;border-radius:6px}'
        . 'table{border-collapse:collapse;width:100%;font-size:13px}td{border-bottom:1px solid #eee;padding:3px 6px}'
        . 'td.n{text-align:right;white-space:nowrap}ul{font-size:13px}.danger{background:#b3261e;color:#fff;border:0;border-radius:4px}'
        . '</style></head><body>' . $body . '</body></html>';
    exit;
}

function form_html(): string
{
    return '<form method="post" autocomplete="off">'
        . '<fieldset><legend>Secret token</legend><input type="password" name="token" required></fieldset>'
        . '<fieldset><legend>Options</legend>'
        . '<label><input type="checkbox" name="include_config" value="1"> Also clear cached config, routes and events '
        . '(<code>bootstrap/cache/config.php</code>, <code>routes-*.php</code>, <code>events.php</code>). '
        . 'Only tick this if the <code>.env</code> file on the server is complete and correct.</label></fieldset>'
        . '<fieldset><legend>Action</legend>'
        . '<label><input type="radio" name="action" value="dryrun" checked> <b>Dry run</b>: only list what would be deleted</label><br>'
        . '<label><input type="radio" name="action" value="delete"> <b>Delete</b>: really delete the cache files</label><br>'
        . '<label style="margin-left:22px"><input type="checkbox" name="confirm" value="1"> I ran a dry run and reviewed the list</label><br>'
        . '<label><input type="radio" name="action" value="selfdestruct"> <b>Delete this script</b> from the server (do this when finished)</label>'
        . '</fieldset><button type="submit">Run</button></form>';
}

// ----------------------------------------------------------------- guards ---

if (strlen(CLEANUP_TOKEN) < 32 || CLEANUP_TOKEN === 'CHANGE_ME') {
    page('Not configured', '<div class="err">This script has no valid secret token set. Edit CLEANUP_TOKEN in the file.</div>');
}

$uploadedAt = filemtime(__FILE__);
if ($uploadedAt === false || time() - $uploadedAt > EXPIRE_AFTER_SECONDS) {
    http_response_code(410);
    page('Expired', '<div class="err">This temporary script has expired. Delete it from the server '
        . '(or open it in cPanel File Manager and save it again to restart the 2-hour window).</div>');
}

$method = isset($_SERVER['REQUEST_METHOD']) ? (string) $_SERVER['REQUEST_METHOD'] : 'GET';

if ($method !== 'POST') {
    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET, POST');
        page('Not allowed', '<div class="err">Method not allowed.</div>');
    }
    page('Cache cleanup', '<h1>Laravel cache cleanup (temporary)</h1>' . form_html());
}

$token = isset($_POST['token']) && is_string($_POST['token']) ? $_POST['token'] : '';
if (!hash_equals(CLEANUP_TOKEN, $token)) {
    sleep(2); // slow down guessing
    http_response_code(403);
    page('Forbidden', '<div class="err">Wrong token.</div>' . form_html());
}

$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : 'dryrun';

if ($action === 'selfdestruct') {
    $gone = @unlink(__FILE__);
    page('Done', $gone
        ? '<div class="ok">This script has been deleted from the server. You can close this page.</div>'
        : '<div class="err">Could not delete the script automatically. Delete it now in cPanel File Manager.</div>');
}

$delete = ($action === 'delete');
if ($delete && empty($_POST['confirm'])) {
    page('Confirm first', '<div class="warn">To delete, tick "I ran a dry run and reviewed the list". Nothing was deleted.</div>' . form_html());
}

$root = find_laravel_root();
if ($root === null) {
    page('App not found', '<div class="err">The Laravel application folder was not found. Put this script in the same folder '
        . 'as Laravel\'s <code>index.php</code>, or set LARAVEL_ROOT at the top of the file.</div>');
}

// ---------------------------------------------------------------- targets ---

$bootstrapPattern = !empty($_POST['include_config'])
    ? '~^(packages|services|config|events|compiled|routes(-v\d+)?)\.php$~'
    : '~^(packages|services|compiled)\.php$~';

$targets = [
    ['label' => 'Application file cache', 'dir' => 'storage/framework/cache/data',
     'pattern' => '~^[A-Fa-f0-9]{40}$~', 'recursive' => true, 'prune' => true],
    ['label' => 'Compiled Blade views', 'dir' => 'storage/framework/views',
     'pattern' => '~^[A-Fa-f0-9]{32,64}\.php$~', 'recursive' => false, 'prune' => false],
    ['label' => 'Bootstrap cache', 'dir' => 'bootstrap/cache',
     'pattern' => $bootstrapPattern, 'recursive' => false, 'prune' => false],
];

// -------------------------------------------------------------------- run ---

$sections = '';
$grandCount = 0;
$grandBytes = 0.0;
$allErrors = [];

foreach ($targets as $t) {
    $report = ['files' => [], 'skipped' => [], 'errors' => [], 'notes' => [], 'count' => 0, 'bytes' => 0.0];
    process_target($t, $root, $delete, $report);

    $grandCount += $report['count'];
    $grandBytes += $report['bytes'];
    $allErrors = array_merge($allErrors, $report['errors']);

    $s = '<h2>' . h($t['label']) . ' <small>(' . h($t['dir']) . ')</small></h2>'
        . '<p><b>' . $report['count'] . '</b> file(s), <b>' . human_bytes($report['bytes']) . '</b> '
        . ($delete ? 'deleted' : 'would be deleted') . '.</p>';
    foreach ($report['notes'] as $n) {
        $s .= '<div class="warn">' . h($n) . '</div>';
    }
    if ($report['files']) {
        $s .= '<details><summary>Show files</summary><table>';
        foreach (array_slice($report['files'], 0, MAX_LISTED) as $f) {
            $s .= '<tr><td>' . h($f[0]) . '</td><td class="n">' . human_bytes($f[1]) . '</td></tr>';
        }
        if (count($report['files']) > MAX_LISTED) {
            $s .= '<tr><td colspan="2">… and ' . (count($report['files']) - MAX_LISTED) . ' more</td></tr>';
        }
        $s .= '</table></details>';
    }
    if ($report['skipped']) {
        $s .= '<details><summary>' . count($report['skipped']) . ' item(s) kept on purpose</summary><ul>';
        foreach (array_slice($report['skipped'], 0, MAX_LISTED) as $k) {
            $s .= '<li>' . h($k) . '</li>';
        }
        $s .= '</ul></details>';
    }
    $sections .= $s;
}

$logsDir = resolve_target_dir($root, 'storage/logs');
$logsInfo = $logsDir !== null
    ? '<p class="warn">For information only (NOT touched): <code>storage/logs</code> uses <b>'
      . human_bytes(folder_size($logsDir)) . '</b>.</p>'
    : '';

$summaryClass = $allErrors ? 'warn' : 'ok';
$summary = '<div class="' . $summaryClass . '"><b>' . ($delete ? 'Cleanup finished' : 'Dry run (nothing deleted)') . ':</b> '
    . $grandCount . ' file(s), ' . human_bytes($grandBytes) . ($delete ? ' recovered' : ' would be recovered')
    . ($allErrors ? ', ' . count($allErrors) . ' error(s)' : '') . '.</div>';

$errorsHtml = '';
if ($allErrors) {
    $errorsHtml = '<h2>Errors</h2><div class="err"><ul>';
    foreach ($allErrors as $e) {
        $errorsHtml .= '<li>' . h($e) . '</li>';
    }
    $errorsHtml .= '</ul></div>';
}

page('Cache cleanup report', '<h1>Laravel cache cleanup report</h1>' . $summary . $errorsHtml . $sections . $logsInfo
    . '<p>Kept: sessions, uploads (storage/app), logs, .env, vendor, app code, database.</p>'
    . '<hr><h2>Next step</h2>' . form_html());
