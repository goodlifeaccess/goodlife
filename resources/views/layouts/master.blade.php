
<!DOCTYPE html>
<html lang="en">
<head>
<title>Goodlife</title>
<meta charset="utf-8">
<link rel="icon" href="{{asset('images/favo/favicon.ico')}}?v={{ time() }}" type="image/x-icon">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/teams/team-1/assets/css/team-1.css" />
<link rel="stylesheet" type="text/css" href="lightbox2/dist/css/lightbox.min.css">
     <script src="lightbox2/dist/js/lightbox-plus-jquery.min.js"></script>
<link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
    @yield('header')
    @yield('content')        
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/aos.js') }}"></script>
    <script src="{{ asset('js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('js/scrollax.min.js') }}"></script>
    <script src="{{ asset('js/google-map.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script  >

<style>
.fa.fa-twitter{
	font-family:sans-serif;
}
.fa.fa-twitter::before{
	content:"𝕏";
	font-size:1.2em;
}

.team-imge{
  width: 100%;
  height: 300px;
  object-fit: cover;
}
  
  .to-hide{
    height: 200px;
    padding: 10px;
  }
  .mobile-post{
    display: hidden;
  }
  @media (max-width: 768px) {
    .to-hide{
      height: 50px;
    }
    .desktop-post{
    display: hidden;
    }
  }

  .about-img
        {
            display: none;
        }
      
    @media (max-width: 768px) {
 
        .map-home{
        height: 400px;
        width: 100%;
      }
      .team-imge{
  width: 100%;
  height: auto;

}
    }

    /* Sticky actions: Order Online + WhatsApp */
    .sticky-actions {
        position: fixed;
        bottom: 40px;
        right: 40px;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 12px;
        z-index: 100;
    }
    .float {
        position: relative;
        width: 60px;
        height: 60px;
        bottom: auto;
        right: auto;
        background-color: #25d366;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 2px 2px 3px #999;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }
    .float:hover { color: #FFF; }
    .my-float { margin-top: 0; }

    .sticky-btn-order {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        background: #0070C0;
        color: #fff;
        border: none;
        border-radius: 50px;
        font-size: 15px;
        font-weight: 600;
        box-shadow: 2px 2px 8px rgba(0,0,0,0.2);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .sticky-btn-order:hover { color: #fff; transform: translateY(-2px); box-shadow: 2px 4px 12px rgba(0,0,0,0.25); }
    .sticky-btn-icon { font-size: 22px; }
    .sticky-btn-text { white-space: nowrap; }

    /* Order Online modal cards */
    .order-online-modal-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px 16px;
        text-decoration: none;
        color: inherit;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    a.order-online-modal-card:hover { color: inherit; transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .order-online-modal-logo { height: 70px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; }
    .order-online-modal-logo img { max-width: 100%; max-height: 60px; object-fit: contain; }
    .order-online-modal-label { font-size: 0.9rem; font-weight: 600; color: #0070C0; }
    #orderOnlineModal .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
    }
    #orderOnlineModal .modal-header .modal-title { margin: 0; flex-shrink: 0; }
    #orderOnlineModal .modal-header .close {
        font-size: 1.5rem;
        opacity: 0.7;
        padding: 0.25rem 0.5rem;
        margin: 0 0 0 auto;
        order: 2;
    }
    #orderOnlineModal .modal-header .close:hover { opacity: 1; }

    @media (max-width: 576px) {
        .sticky-actions { bottom: 20px; right: 20px; gap: 8px; }
        .sticky-btn-text { display: none; }
        .sticky-btn-order { padding: 14px 16px; }
        .sticky-btn-icon { font-size: 24px; }
    }
</style>

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-23581568-13');
</script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vef91dfe02fce4ee0ad053f6de4f175db1715022073587" integrity="sha512-sDIX0kl85v1Cl5tu4WGLZCpH/dV9OHbA4YlKCuCiMmOQIk4buzoYDZSFj+TvC71mOBLh8CDC/REgE0GX0xcbjA==" data-cf-beacon='{"rayId":"88a8f2c8ec1273b2","version":"2024.4.1","token":"cd0b4b3a733644fc843ef0b185f98241"}' crossorigin="anonymous"></script>
</body>
</html>