<?php

/**
 * Template Name: Company Overview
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
<div class="about-hero">
	<?php 
$company_overview_hero_image = get_field('company_overview_hero_image');
if( !empty( $company_overview_hero_image ) ): ?>
    <img src="<?php echo esc_url($company_overview_hero_image['url']); ?>" class="img-fluid w-100" alt="<?php echo esc_attr($company_overview_hero_image['alt']); ?>" />
<?php endif; ?>
		  </div>
    <!-- Hero section End here -->


<div class="container company-overview-sction">
	 <h1><?php echo get_the_title(); ?> <i class="bi bi-arrow-down-right"></i></h1>
	<p><?php echo wp_kses_post ( get_field('company_overview_description') ); ?></p>
		  </div>

 



    <!-- decisions-and-action-section start here -->
    <div class="decisions-and-action-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="decisions-header-text">
                        <h3><?php echo esc_html( get_field('core_values_section_title') ); ?><i class="bi bi-arrow-down-right"></i></h3>
                       <a href="/contact-us/" class="d-none text-decoration-none text-dark mt-4"><img src="/wp-content/uploads/2024/04/chat-icon.png"> Let's Talk</a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row row-cols-1 row-cols-lg-2 g-3">
                        <div class="col">
                            <div class="integrity-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_1') ); ?></h2>
                                    <img src="/wp-content/uploads/2024/04/core-value-integrity-icon.png" class=" img-fluid" alt="">
                                </div>
                                <div class="decisions-card-border-top">
                                    <p class="text-white"><?php echo wp_kses_post ( get_field('core_value_description_1') ); ?> </p>
                                </div>
                            </div>

                        </div>
                        <div class="col">
                            <div class="trust-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_2') ); ?></h2>
                                    <img src="/wp-content/uploads/2024/04/core-value-trust-icon.png" class=" img-fluid" alt="">
                                </div>
                                 <div class="decisions-card-border-top">
                                    <p><?php echo wp_kses_post ( get_field('core_value_description_2') ); ?> </p>
                                </div>
                            </div>


                        </div>
						<div class="col order-md-4">
                            <div class="collabration-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_4') ); ?></h2>
                                    <img src="/wp-content/uploads/2024/04/core-value-collaboration-iocn.png" class=" img-fluid" alt="">
                                </div>
                                 <div class="decisions-card-border-top">
                                    <p class="text-white"><?php echo wp_kses_post ( get_field('core_value_description_4') ); ?> </p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="commitment-card decisions-integrity-card h-100">
                                <div class="integrity-inner d-flex justify-content-between align-items-center">
                                    <h2><?php echo esc_html( get_field('core_value_title_3') ); ?></h2>
                                    <img src="/wp-content/uploads/2024/04/core-value-commitment-icon.png" class=" img-fluid" alt="">
                                </div>
                                 <div class="decisions-card-border-top">
                                    <p ><?php echo wp_kses_post ( get_field('core_value_description_3') ); ?> </p>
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