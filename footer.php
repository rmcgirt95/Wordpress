<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Bootscore
 *
 * @version 5.3.0
 */

?>


<div class="new-subscribe-section">
    <div class="container mt-4 mt-lg-5">
        <div class="new-subscribe-inner">
            <div class="subcribe-tringle d-none d-lg-block">
            <img src="https://synoligo.com/wp-content/uploads/2024/12/subscribe-tringle.png" class="img-fluid">
            </div>
        <div class="row align-items-center">
        <div class="col-lg-9">
            <h2>Stay up to date with newsletter</h2>
            <p>Get access to technical content, promotions, upcoming events and press release.</p>
        </div>
        <div class="col-lg-3 text-center">
        <button type="button" class="btn btn-success py-md-3 px-md-5 rounded-pill"  data-bs-toggle="modal" data-bs-target="#subscribeModal">Sign Me Up</a>
        </div>
        </div>
        </div>
    </div>
</div>

<?php if(false): ?>
<!-- subscribe-section NEW start -->
<style>
.footer-connect-section { padding: 32px 0; }
.footer-connect-inner {
    background: linear-gradient(100deg, #1B75BB 0%, #152F5C 100%);
    border-radius: 16px;
    padding: 28px 36px;
    max-width: 1006px;
    margin: 0 auto;
}
.footer-connect-desktop {
    display: flex;
    align-items: stretch;
}
.footer-connect-left {
    flex: 0 0 calc(62% - 41px);
    display: flex;
    align-items: center;
    gap: 24px;
}
.footer-connect-right {
    flex: 0 0 calc(38% - 41px);
    display: flex;
    align-items: flex-start;
    gap: 16px;
}
.footer-connect-icon-newsletter { width: 124px; height: 106px; object-fit: contain; flex-shrink: 0; }
.footer-connect-icon-linkedin  { width: 45px;  height: 44px;  object-fit: contain; flex-shrink: 0; }
.footer-connect-title {
    font-size: 32px;
    font-weight: 600;
    color: #BFF7BC;
    margin-bottom: 8px;
    line-height: 1.2;
}
.footer-connect-bar { display: block; margin-bottom: 14px; }
.footer-connect-title--linkedin { color: #71C7F6; font-size: 24px; }
.footer-connect-desc {
    font-size: 18px;
    color: #fff;
    line-height: 1.5;
    margin: 0;
}
.footer-connect-left .footer-connect-desc { max-width: 100%; }
.footer-connect-right .footer-connect-desc { max-width: 250px; }
.footer-connect-divider {
    width: 2px;
    flex-shrink: 0;
    align-self: stretch;
    background: #1A6BAF;
    margin: 4px 41px;
    border-radius: 1px;
}
@media (max-width: 991px) {
    .footer-connect-inner { padding: 28px 24px; }
    .footer-connect-desktop { display: none; }
    .footer-connect-col { padding: 16px 0; }
    .footer-connect-col + .footer-connect-col { border-top: 1px solid rgba(255,255,255,0.15); }
    .footer-connect-title { font-size: 24px; }
}
</style>
<div class="footer-connect-section">
    <div class="container">
        <div class="footer-connect-inner">
            <div class="footer-connect-desktop">
                <!-- Newsletter column -->
                <a href="#" data-bs-toggle="modal" data-bs-target="#subscribeModal" class="footer-connect-left" style="text-decoration:none;">
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-icon.png" alt="Newsletter" class="footer-connect-icon-newsletter">
                    <div>
                        <h3 class="footer-connect-title">Subscribe to our Newsletter</h3>
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-blue-bar.png" alt="" width="41" height="11" class="footer-connect-bar">
                        <p class="footer-connect-desc">Get access to technical content, promotions, upcoming events and press release.</p>
                    </div>
                </a>
                <!-- Divider -->
                <div class="footer-connect-divider"></div>
                <!-- LinkedIn column -->
                <a href="https://www.linkedin.com/company/synoligo/" target="_blank" rel="noopener noreferrer" class="footer-connect-right" style="text-decoration:none;">
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-linkedin-icon.png" alt="LinkedIn" class="footer-connect-icon-linkedin">
                    <div>
                        <h3 class="footer-connect-title footer-connect-title--linkedin">Connect @ LinkedIn</h3>
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-green-bar.png" alt="" width="36" height="9" class="footer-connect-bar">
                        <p class="footer-connect-desc">Follow us on LinkedIn for current news, events and career opportunities.</p>
                    </div>
                </a>
            </div>
            <!-- Mobile layout -->
            <div class="d-lg-none">
                <div class="footer-connect-col">
                    <div class="d-flex align-items-center gap-3">
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-icon.png" alt="Newsletter" class="footer-connect-icon-newsletter">
                        <div>
                            <h3 class="footer-connect-title">Subscribe to our Newsletter</h3>
                            <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-blue-bar.png" alt="" width="41" height="11" class="footer-connect-bar">
                            <p class="footer-connect-desc">Get access to technical content, promotions, upcoming events and press release.</p>
                        </div>
                    </div>
                </div>
                <div class="footer-connect-col">
                    <div class="d-flex align-items-center gap-3">
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-linkedin-icon.png" alt="LinkedIn" class="footer-connect-icon-linkedin">
                        <div>
                            <h3 class="footer-connect-title footer-connect-title--linkedin">Connect @ LinkedIn</h3>
                            <img src="https://synoligo.com/wp-content/uploads/2026/04/subscribe-green-bar.png" alt="" width="36" height="9" class="footer-connect-bar">
                            <p class="footer-connect-desc">Follow us on LinkedIn for current news, events and career opportunities.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- subscribe-section end -->
<?php endif; ?>


<div class="modal fade" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="subscribeModalLabel">Subscribe to our newsletter</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <div id="mc_embed_shell">
        <div id="mc_embed_signup">
            <form
                action="https://synoligo.us18.list-manage.com/subscribe/post?u=a8fd23bbcd92dba629616db30&amp;id=beaa0fab12&amp;f_id=003b10e1f0"
                method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate"
                target="_self" novalidate="">
                <div id="mc_embed_signup_scroll d-flex flex-column g-4">                   
                    <div class="mc-field-group w-100 mb-3">
                        <label for="mce-EMAIL" class="d-none">Email Address <span class="asterisk">*</span></label>
                        <input type="email" name="EMAIL" placeholder="Email" class="required email form-control rounded-pill form-control-lg"id="mce-EMAIL" required="" value="">
                        </div>
                    <div class="mc-field-group w-100 mb-3">
                        <label for="mce-FNAME" class="d-none">First Name <span class="asterisk">*</span></label>
                        <input type="text" name="FNAME" placeholder="First Name" class="required text form-control rounded-pill form-control-lg" id="mce-FNAME" value="" required="">
                    </div>
                    <div class="mc-field-group w-100 mb-3">
                        <label for="mce-LNAME" class="d-none">Last Name <span class="asterisk">*</span></label>
                        <input type="text" name="LNAME" placeholder="Last Name" class="required text form-control rounded-pill form-control-lg" id="mce-LNAME" value="" required="">
                    </div>
                    <div class="mc-field-group w-100 mb-3">
                        <label for="mce-MMERGE6" class="d-none">Company <span class="asterisk">*</span></label>
                        <input type="text" name="MMERGE6" placeholder="Company" class="required text form-control rounded-pill form-control-lg" id="mce-MMERGE6" value="" required="">
                    </div>
                    <div id="mce-responses" class="clear">
                        <div class="response" id="mce-error-response" style="display: none;"></div>
                        <div class="response" id="mce-success-response" style="display: none;"></div>
                    </div>
                    <div aria-hidden="true" style="position: absolute; left: -5000px;"><input type="text"
                            name="b_a8fd23bbcd92dba629616db30_beaa0fab12" tabindex="-1" value=""></div>
                    <div class="clear"><input type="submit" name="subscribe" id="mc-embedded-subscribe" class="button btn btn-primary rounded-pill px-5 w-100" value="Subscribe"></div>
                </div>
            </form>
        </div>
    </div>
		  
		  
      </div>
      
    </div>
  </div>
</div>
<!-- Modal End -->

<!--footer-section start here -->

<footer class="pt-4 footer-section">
        <div class="container px-lg-3 px-4 pt-xl-5">
            <div class="row justify-content-lg-between">
                <div class="col-xxl-auto col-lg-3 col-lg-auto mb-lg-0 mb-4 pt-3">
                    <img src="/wp-content/uploads/2024/03/logo.png" class="app-logo">

                </div>
                <div class="col-xxl-auto col-lg-3 col-lg-auto ">
                    <h5 class="text-black fw-800 py-3">Contact</h5>
                    <div class="mt-2">
                        <div class="d-flex gap-3 mb-2">
                            <div>
                                <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/location-icon.png" class="img-fluid">
                            </div>
                            <div class="footer-text">
                            101 Southcenter Court, Suite 800​<br>
Morrisville, NC 27560​<br>
USA​

                            </div>
                        </div>
                        <div class="d-flex gap-2 mb-2">
                            <div>
                                <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/phone_blue.png" class="img-fluid">
                            </div>
                            <div class="footer-text">
                                +1 919 650 1014
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <div>
                                <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/email.png" class="img-fluid">
                            </div>
                            <div class="footer-text">info@synoligo.com</div>

                        </div>
                        <div class="footer-bx ">
                            <a href="/contact-us/" class="btn btn-primary rounded-pill">Book a Meeting Today <i
                                    class="bi bi-chevron-right"></i></a>
                        </div>



                    </div>
                </div>
                <div class="col-xxl-auto col-lg-3 col-lg-auto d-noned d-lg-block">
                    <h5 class="text-black fw-800 pt-3">Explore</h5>
                    <div>
                        <ul class="nav flex-column foot-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="/company-overview/">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/technology/">Technology</a>
                            </li>
							<li class="nav-item">
                                <a class="nav-link" href="/news-and-events/">News & Events</a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link" href="/faqs/">FAQs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/cookie-policy/">Cookie Policy</a>
                            </li>
							<li class="nav-item">
                                <a class="nav-link" href="/privacy-policy/">Privacy Policy</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/terms-and-conditions/">Terms & Conditions</a>
                            </li> 
                        </ul>
                    </div>
                </div>
                <div class="col-xxl-auto col-lg-3 col-lg-auto col-lg-3">
                    <h5 class="text-black fw-800 pt-3 d-noned d-lg-block">Oligo Services</h5>
                    <div class="d-noned d-lg-block">
                        <ul class="nav flex-column foot-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="/research-oligos/">Research Oligos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/diagnostic-oligos/">Diagnostic Oligos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/therapeutic-oligos/">Therapeutic Oligos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="pt-5  d-noned d-lg-block">
                        <ul class="nav sm-link">
                            <li class="nav-item">
                                <a class="nav-link" href="https://www.linkedin.com/company/synoligo/" target="_blank">
                                    <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/linkdin-blue.png">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright text-center">
            Copyright © <?= date('Y'); ?> Synoligo Biotechnologies, Inc. - All Rights Reserved
        </div>
    </footer>
<!-- To top button -->
<a href="#" class="btn btn-primary shadow top-button position-fixed zi-1020 back-to-top"><i class="fa-solid fa-chevron-up"></i><span class="visually-hidden-focusable">To top</span></a>
    </div><!-- #page -->
<?php wp_footer(); ?>
<script>
    // Enable hover for Bootstrap dropdowns
    jQuery(document).ready(function ($) {
        $('.navbar-nav .nav-item.dropdown').hover(
            function () {
                $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeIn(400);
            },
            function () {
                $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeOut(400);
            }
        );
    });
</script>
 <script type="text/javascript">
        _linkedin_partner_id = "6908092";
        window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
        window._linkedin_data_partner_ids.push(_linkedin_partner_id);
    </script>
    <script type="text/javascript">
        (function (l) {
            if (!l) {
                window.lintrk = function (a, b) { window.lintrk.q.push([a, b]) };
                window.lintrk.q = []
            }
            var s = document.getElementsByTagName("script")[0];
            var b = document.createElement("script");
            b.type = "text/javascript"; b.async = true;
            b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
            s.parentNode.insertBefore(b, s);
        })(window.lintrk);
    </script>
    <noscript>
        <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=6908092&fmt=gif" />
    </noscript>

    <!-- <script>
	document.addEventListener('contextmenu', function (e) {
	  if (e.target.tagName === 'IMG') {
		e.preventDefault();
	  }
	}, false);
	</script> -->
</body>

</html>
