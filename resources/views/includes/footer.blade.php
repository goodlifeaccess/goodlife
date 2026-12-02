<!-- Sticky action buttons -->
<div class="sticky-actions">
    <button type="button" class="sticky-btn sticky-btn-order" id="orderOnlineStickyBtn" title="Order Online" aria-label="Order Online">
        <i class="fa fa-shopping-bag sticky-btn-icon"></i>
        <span class="sticky-btn-text">Order Online</span>
    </button>
    <a href="https://api.whatsapp.com/send?phone=+250791232150&text=Hello%20Goodlife" class="float" target="_blank" rel="noopener noreferrer" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
        <i class="fa fa-whatsapp my-float"></i>
    </a>
</div>

<!-- Order Online popup modal -->
<div class="modal fade" id="orderOnlineModal" tabindex="-1" role="dialog" aria-labelledby="orderOnlineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderOnlineModalLabel">Order Online</h5>
                <button type="button" class="close order-online-modal-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="text-muted mb-4">Get your health and beauty products delivered. Choose a partner:</p>
                <div class="row g-3 justify-content-center">
                    <div class="col-6 col-md-4">
                        <a href="https://www.vubavuba.rw/" target="_blank" rel="noopener noreferrer" class="order-online-modal-card">
                            <div class="order-online-modal-logo">
                                <img src="{{ asset('images/partners/vubavuba.png') }}" alt="Vuba Vuba">
                            </div>
                            <span class="order-online-modal-label">Vuba Vuba</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="https://harakameds.com/stores/goodlife-kisimenti" target="_blank" rel="noopener noreferrer" class="order-online-modal-card">
                            <div class="order-online-modal-logo">
                                <img src="{{ asset('images/partners/haraka.png') }}" alt="Harakameds">
                            </div>
                            <span class="order-online-modal-label">Harakameds</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('orderOnlineStickyBtn');
    var modalEl = document.getElementById('orderOnlineModal');
    if (btn && modalEl) {
        btn.addEventListener('click', function() {
            if (typeof jQuery !== 'undefined' && jQuery(modalEl).modal) {
                jQuery('#orderOnlineModal').modal('show');
            } else {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
                document.body.classList.add('modal-open');
                var backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.id = 'orderOnlineModalBackdrop';
                document.body.appendChild(backdrop);
                function closeModal() {
                    modalEl.classList.remove('show');
                    modalEl.style.display = 'none';
                    document.body.classList.remove('modal-open');
                    var b = document.getElementById('orderOnlineModalBackdrop');
                    if (b) b.remove();
                }
                backdrop.addEventListener('click', closeModal);
                var closeBtn = modalEl.querySelector('.order-online-modal-close');
                if (closeBtn) closeBtn.addEventListener('click', closeModal);
            }
        });
    }
});
</script>

<footer class="ftco-footer ftco-section img" style="">
<div class="overlay"></div>
<div class="container-fluid px-md-5">
<div class="row mb-5">
<div class="col-md">
<div class="ftco-footer-widget mb-4">
<h2 class="ftco-heading-2">
<img src="{{asset('images/logos/New-logo.jpg')}}" alt="logo" style="width: 100px; ">

</h2>
<p>Rwanda’s largest pharmacy chain, we operate 15 locations and are the 
first multi-city pharmacy chain in Rwanda</p>
<ul class="ftco-footer-social list-unstyled mt-5">
<li class="ftco-animate"><a href="https://x.com/goodliferwanda" target="_blank"><span class="fa fa-twitter"></span></a></li>
<li class="ftco-animate"><a href="https://www.facebook.com/p/Goodlife-Rwanda-100086144434241/" target="_blank"><span class="icon-facebook"></span></a></li>
<li class="ftco-animate"><a href="https://www.instagram.com/goodliferwanda/" target="_blank"><span class="icon-instagram"></span></a></li>
</ul>
</div>
</div>
<div class="col-md">
<div class="ftco-footer-widget mb-4 ml-md-4">
<h2 class="ftco-heading-2">Services</h2>
<ul class="list-unstyled">
<li><a href="#"><span class="icon-long-arrow-right mr-2"></span>pharmacy</a></li>
<li><a href="#"><span class="icon-long-arrow-right mr-2"></span>health</a></li>
<li><a href="#"><span class="icon-long-arrow-right mr-2"></span>beauty retailer</a></li>
</ul>
</div>
</div>
<div class="col-md">
<div class="ftco-footer-widget mb-4 ml-md-4">
<h2 class="ftco-heading-2">Links</h2>
<ul class="list-unstyled">
<li><a href="/"><span class="icon-long-arrow-right mr-2"></span>Home</a></li>
<li><a href="/about"><span class="icon-long-arrow-right mr-2"></span>About</a></li>
<li><a href="/#service-section"><span class="icon-long-arrow-right mr-2"></span>Services</a></li>
<li><a href="/branches"><span class="icon-long-arrow-right mr-2"></span>Branches</a></li>
<!-- <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Blog</a></li> -->
<li><a href="/contact"><span class="icon-long-arrow-right mr-2"></span>Contact</a></li>
</ul>
</div>
</div>

<div class="col-md">
<div class="ftco-footer-widget mb-4">
<h2 class="ftco-heading-2">Have a Questions?</h2>
<div class="block-23 mb-3">
<ul>
<li><span class="icon icon-map-marker"></span><span class="text">Head Office, Kigali 24J3+V2 Kigali, RW</span></li>
<li><a href="#"><span class="icon icon-phone"></span><span class="text">+250 791 232 266</span></a></li>
<li><a href="#"><span class="icon icon-envelope pr-4"></span><span class="text"><span style="text-transform: lowercase;">info@goodlife.rw</span></span></a></li>
</ul>
</div>
</div>
</div>
</div>
<div class="row">
<div class="col-md-12 text-center">
<p>
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved by Goodlife
</p>
</div>
</div>
</div>
</footer>