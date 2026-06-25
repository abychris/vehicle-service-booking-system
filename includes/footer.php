<!-- Footer -->
<div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s" id="contact">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Address</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, Kalaburagi, Karnataka</p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+91 98765 43210</p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@vehserv.com</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Opening Hours</h4>
                <h6 class="text-light">Monday - Friday:</h6>
                <p class="mb-4">08.00 AM - 08.00 PM</p>
                <h6 class="text-light">Saturday:</h6>
                <p class="mb-0">09.00 AM - 05.00 PM</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Quick Links</h4>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php">Home</a>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#about">About Us</a>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#services">Our Services</a>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#contact">Contact Us</a>
                <?php if (!isLoggedIn()): ?>
                <a class="btn btn-link" href="<?= SITE_URL ?>/register.php">Register</a>
                <?php endif; ?>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Our Services</h4>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#services">Oil Change</a>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#services">Engine Tune-Up</a>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#services">Brake Service</a>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#services">Wheel Alignment</a>
                <a class="btn btn-link" href="<?= SITE_URL ?>/index.php#services">AC Service</a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <?= date('Y') ?> <strong>VehServ</strong>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-menu">
                        <a href="<?= SITE_URL ?>/index.php">Home</a>
                        <a href="<?= SITE_URL ?>/index.php#contact">Help</a>
                        <a href="<?= SITE_URL ?>/login.php">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" id="backToTop"><i class="fa fa-arrow-up"></i></a>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/lib/animate/wow.min.js" onerror="this.remove()"></script>
<script src="<?= SITE_URL ?>/lib/easing/easing.min.js"></script>
<script src="<?= SITE_URL ?>/lib/counterup/counterup.min.js"></script>
<script src="<?= SITE_URL ?>/js/main.js"></script>
<script>
// Sticky navbar
$(window).scroll(function(){
    if($(this).scrollTop()>300){ $('.sticky-top').css('top','0px'); } else { $('.sticky-top').css('top','-100px'); }
});

// Dropdown hover
$(window).on("load resize",function(){
    if(this.matchMedia("(min-width:992px)").matches){
        $(".dropdown").hover(function(){
            $(this).addClass("show").find(".dropdown-toggle").attr("aria-expanded","true");
            $(this).find(".dropdown-menu").addClass("show");
        },function(){
            $(this).removeClass("show").find(".dropdown-toggle").attr("aria-expanded","false");
            $(this).find(".dropdown-menu").removeClass("show");
        });
    }
});

// Back to top
$(window).scroll(function(){ $(this).scrollTop()>300?$('.back-to-top').fadeIn('slow'):$('.back-to-top').fadeOut('slow'); });
$('.back-to-top').click(function(e){ e.preventDefault(); window.scrollTo({top:0,behavior:'smooth'}); return false; });

// Counter
try { if($.fn.counterUp) $('[data-toggle="counter-up"]').counterUp({ delay:10, time:2000 }); } catch(e) {}

// Auto-dismiss alerts
setTimeout(function(){ $('.alert-dismissible').fadeOut(); }, 4000);

// Confirm delete
$('.btn-delete').click(function(e){ if(!confirm('Are you sure you want to delete this?')) e.preventDefault(); });

// Service checkbox total
function updateTotal(){
    var total=0;
    $('.service-cb:checked').each(function(){ total+=parseFloat($(this).data('price')); });
    $('#totalAmount').text('₹'+total.toFixed(2));
}
$(document).on('change','.service-cb', updateTotal);

// Vehicle/service selection highlight
$(document).on('change','.vehicle-rb,.service-cb',function(){
    var $opt=$(this).siblings('.vehicle-opt,.service-opt');
    $opt.parent().find('.vehicle-opt,.service-opt').removeClass('selected-opt');
    if($(this).is(':checked')) $opt.addClass('selected-opt');
});
</script>
<?php if(isset($extraJs)) echo $extraJs; ?>
</body>
</html>
