<?php

/**
 * Template Name: Leadership
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();
?>
<div id="content" class="site-content home-page pt-md-150">
  <div id="primary" class="content-area">

    <!-- Hook to add something nice -->
    <?php bs_after_primary(); ?>

    <main id="main" class="site-main">

      <div class="entry-content">
<!-- Hero section start here -->
<div class="about-hero">
	<?php 
$leadership_hero_image = get_field('leadership_hero_image');
if( !empty( $leadership_hero_image ) ): ?>
    <img src="<?php echo esc_url($leadership_hero_image['url']); ?>" class="img-fluid w-100" alt="<?php echo esc_attr($leadership_hero_image['alt']); ?>" />
<?php endif; ?>
		  </div>
    <!-- Hero section End here -->


<div class="container company-overview-sction">
	 <h1><?php echo get_the_title(); ?> <i class="bi bi-arrow-down-right"></i></h1>
	<p><?php echo wp_kses_post ( get_field('leadership_description') ); ?></p>
		  </div>

 



   <!-- Leadership Team section start here -->
    <div class="leadership-team-section">
        <div class="container">
            <h3 class="py-lg-4 py-1"><?php echo esc_html( get_field('leadership_team_title') ); ?> <i class="bi bi-arrow-down-right"></i></h3>
            <div class="leadership-team-inner ">

                <div class="row g-5">
                <div class="col-lg-6">
                    <div class="leadership-founder">
						<div class=" d-flex">
							
						
						<div class="flex-grow-1">
							 <span><?php echo esc_html( get_field('xibo_designation') ); ?></span>
							 <h2 class="py-2"><?php echo esc_html( get_field('xibo_full_name') ); ?></h2>
						</div>
                       
                        <div class="leadership-header-text flex-shrink-0">
                           
                            <div class="leadership-img mb-3">
                                <a href="<?php echo esc_attr( get_field('xibo_linkedin_profile_url') ); ?>" target="_blank"><img src="/wp-content/uploads/2024/03/linkedin-white.png" class="img-fluid" alt="Dr. Xibo Li Linkedin Profile"></a>
                            </div>
                        </div>
							</div>
                        <p class="leadership-team-border "><?php echo wp_kses_post ( get_field('xibo_profile_details') ); ?> 
                        </p>
                        </div>
                    </div>
                  
                    <div class="col-lg-6">
                    <div class="leadership-founder">
							<div class=" d-flex">
								 <div class="flex-grow-1">
									  <span><?php echo esc_html( get_field('baozhong_designation') ); ?></span>
									  <h2 class="py-2"><?php echo esc_html( get_field('baozhong_full_name') ); ?></h2>
								</div>
								 <div class="leadership-header-text flex-shrink-0">
                           
                            <div class="leadership-img mb-3">
                                <a href="<?php echo esc_attr( get_field('baozhong_linkedin_profile_url') ); ?>" target="_blank"><img src="/wp-content/uploads/2024/03/linkedin-white.png" class="img-fluid" alt="Dr. Baozhong Zhao Linkedin Profile"></a>
                            </div>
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