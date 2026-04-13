<?php

/**
 * Template Name: Careers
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
$career_hero_image = get_field('career_hero_image');
if( !empty( $career_hero_image ) ): ?>
    <img src="<?php echo esc_url($career_hero_image['url']); ?>" class="img-fluid w-100" alt="<?php echo esc_attr($career_hero_image['alt']); ?>" />
<?php endif; ?>
		  </div>
    <!-- Hero section End here -->


<div class="container company-overview-sction">
	 <h1><?php echo get_the_title(); ?> <i class="bi bi-arrow-down-right"></i></h1>
	<p><?php echo wp_kses_post ( get_field('career_description') ); ?></p>
		  </div>

 <div class="ceo-message-section">
	 <div class="container">
		  <h3 class="py-lg-4 py-1"><?php echo esc_html( get_field('ceo_message_title') ); ?> <i class="bi bi-arrow-down-right"></i></h3>
		 <div class="ceo-message">
			<?php echo wp_kses_post ( get_field('ceo_message') ); ?> 
			 <div class="ceo-name">
				 <span>Founder & CEO</span>
				 Dr. Xibo Li
			 </div>
		 </div>
		 <div class="career-bottom-section">
			 <div class="row">
				 <div class="col-lg-6">
					 <div class="career-bottom-title">
						 Ready to make a difference? 
					 </div>
				 </div>
				  <div class="col-lg-6 text-right">
					 <div class="career-bottom-subtitle">
						Become a <span>synoligomer!</span>
					 </div>
					  <div class="career-bottom-text">
						Please submit your resume/CV to:<br> 
hr@synoligo.com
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

