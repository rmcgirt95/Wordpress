<?php

/**
 * Template Name: About
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();
?>
<div id="content" class="site-content home-page">
  <div id="primary" class="content-area">

    <!-- Hook to add something nice -->
    <?php bs_after_primary(); ?>

    <main id="main" class="site-main">

      <div class="entry-content">
<!-- Hero section start here -->
<div class="hero-section about-hero-section">
        <div class="synoligo-img position-relative">
        <?php 
$hero_banner_background_image = get_field('hero_banner_background_image');
if( !empty( $hero_banner_background_image ) ): ?>
    <img src="<?php echo esc_url($hero_banner_background_image['url']); ?>" class="img-fluid" alt="<?php echo esc_attr($hero_banner_background_image['alt']); ?>" />
<?php endif; ?>
            <div class="synoligo-main-text position-absolute">
                <div class="container">
                    <div class="synoligo-main-text-inner about-main-text">
                        <h1><?php echo wp_kses_post( get_field('hero_banner_title') );  ?></h1>
                        <p class="py-2"><?php echo wp_kses_post ( get_field('hero_banner_description') ); ?>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Hero section End here -->




     <!-- our-facility section start here -->
     <div class="our-facility-section">
        <div class="container">
            <div class="our-facility-header d-flex justify-content-center align-items-center gap-2 pb-lg-4 pb-2 pb-lg-0">
                <h3 class="facility-tab-btn active-tab">Our Facility</h3>
                <h3 class="team-tab-btn">Our Team</h3>
            </div>
            <div id="team">
                <div class="row gx-3 gx-lg-0">
                    <div class="col-lg-6  offset-lg-3">
                        <div class="our-facility-inner p-lg-5 p-4 h-100">
                            <h3 class="pb-lg-2 pb-3"><?php echo esc_html( get_field('our_team_title') ); ?></h3>
                            <p class="pt-lg-3 pt-2"><?php echo wp_kses_post ( get_field('our_team_description') ); ?> </p>
                        </div>
                    </div>
                   
                    <!-- <div class="col-lg-6">
                        <div class="h-100 position-relative">
                            <div class="our-facility-img">
                                <img src="./images/about-facility-img.png" class="img-fluid">
                            </div>
                        </div>

                    </div> -->

                </div>
            </div>
            <div id="facility">
                <div class="row gx-3 gx-lg-0">
                    <div class="col-lg-6 ">
                        <div class="our-facility-inner p-lg-5 p-4 h-100">
                            <h3 class="pb-lg-2 pb-3"><?php echo esc_html( get_field('our_facility_title') ); ?></h3>
                            <p class="pt-lg-3 pt-2"><?php echo wp_kses_post ( get_field('our_facility_description') ); ?> 
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 ">
                        <div class="h-100 position-relative">
                            <div class="our-facility-img">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12937.892210743681!2d-78.815095!3d35.8374024!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89acf139b2ffc649%3A0x9f088798170e413d!2sSynoligo%20Biotechnologies%2C%20Inc.!5e0!3m2!1sen!2sin!4v1708412586767!5m2!1sen!2sin"
                                    width="100%" height="458" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- our-facility section End here -->

    <!-- Leadership Team section start here -->
    <div class="leadership-team-section">
        <div class="container">
            <h3 class="d-flex justify-content-center align-items-center py-lg-4 py-1"><?php echo esc_html( get_field('leadership_team_title') ); ?></h3>
            <div class="leadership-team-inner ">

                <div class="row">
                <div class="col-lg-6">
                    <div class="leadership-founder">
                        <span><?php echo esc_html( get_field('xibo_designation') ); ?></span>
                        <div class="leadership-header-text">
                            <h2 class="py-2"><?php echo esc_html( get_field('xibo_full_name') ); ?></h2>
                            <div class="leadership-img mb-3">
                                <a href="<?php echo esc_attr( get_field('xibo_linkedin_profile_url') ); ?>" target="_blank"><img src="/wp-content/uploads/2024/03/linkedin-white.png" class="img-fluid" alt="Dr. Xibo Li Linkedin Profile"></a>
                            </div>
                        </div>
                        <p class="leadership-team-border "><?php echo wp_kses_post ( get_field('xibo_profile_details') ); ?> 
                        </p>
                        </div>
                    </div>
                    <hr class="d-lg-none pt-4 mt-4">
                    <div class="col-lg-6">
                    <div class="leadership-founder">
                        <span><?php echo esc_html( get_field('baozhong_designation') ); ?></span>
                        <div class="leadership-header-text">
                            <h2 class="py-2"><?php echo esc_html( get_field('baozhong_full_name') ); ?></h2>
                            <div class="leadership-img mb-3">
                                <a href="<?php echo esc_attr( get_field('baozhong_linkedin_profile_url') ); ?>" target="_blank"><img src="/wp-content/uploads/2024/03/linkedin-white.png" class="img-fluid" alt="Dr. Baozhong Zhao Linkedin Profile"></a>
                            </div>
                        </div>
                        <p><?php echo wp_kses_post ( get_field('baozhong_profile_details') ); ?>  </p>
                    </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Leadership Team section End here -->



    <!-- decisions-and-action-section start here -->
    <div class="decisions-and-action-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="decisions-header-text">
                        <h3><?php echo esc_html( get_field('core_values_section_title') ); ?></h3>
                        <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/about-arrow-icon.png" class="img-fluid py-3" alt="">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row row-cols-1 row-cols-lg-2 g-3">
                        <div class="col">
                            <div class="integrity-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_1') ); ?></h2>
                                    <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/about-integration-icon.png" class=" img-fluid" alt="">
                                </div>
                                <div>
                                    <p><?php echo wp_kses_post ( get_field('core_value_description_1') ); ?> </p>
                                </div>
                            </div>

                        </div>
                        <div class="col">
                            <div class="trust-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_2') ); ?></h2>
                                    <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/about-trus-icon.png" class=" img-fluid" alt="">
                                </div>
                                <div>
                                    <p><?php echo wp_kses_post ( get_field('core_value_description_2') ); ?> </p>
                                </div>
                            </div>


                        </div>
                        <div class="col">
                            <div class="commitment-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_3') ); ?></h2>
                                    <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/about-meeting-point.png" class=" img-fluid" alt="">
                                </div>
                                <div>
                                    <p><?php echo wp_kses_post ( get_field('core_value_description_3') ); ?> </p>
                                </div>
                            </div>

                        </div>
                        <div class="col">
                            <div class="collabration-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_4') ); ?></h2>
                                    <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/about-collaboration.png" class=" img-fluid" alt="">
                                </div>
                                <div>
                                    <p><?php echo wp_kses_post ( get_field('core_value_description_4') ); ?> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- decisions-and-action-section End here -->
      </div>
</main>
</div>
</div>

<?php
get_footer();
?>

<script>
        jQuery(document).ready(function ($) {

            $(".facility-tab-btn").click(function () {
                $("#team").hide();
                $("#facility").show();
                $(this).addClass('active-tab');
                $('.team-tab-btn').removeClass('active-tab');
            });

            $(".team-tab-btn").click(function () {
                $("#facility").hide();
                $("#team").show();
                $(this).addClass('active-tab');
                $('.facility-tab-btn').removeClass('active-tab');
            });

          
        });
    </script>