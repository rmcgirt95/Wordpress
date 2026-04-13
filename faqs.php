<?php

/**
 * Template Name: FAQs
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();
?>
<div id="content" class="site-content faqs-page pt-md-100">
  <div id="primary" class="content-area">

    <!-- Hook to add something nice -->
    <?php bs_after_primary(); ?>

    <main id="main" class="site-main">

      <div class="entry-content">

<div class="container">
	<h1 class="mb-4 fw-bold"><?php the_title(); ?></h1>
	
	<?php if( have_rows('faqs') ): ?>
    <div class="faqs">
    <?php 
    $counter = 1; // Initialize counter variable
    while( have_rows('faqs') ): the_row(); 
       
    ?>
        <div class="faqs-item">
			<div class="faqs-question bg-white shadow mb-3 ">
				<div class="faqs-number">
					<?php echo $counter; ?>
				</div>
				<div class="faqs-question-text">
					<?php echo acf_esc_html( get_sub_field('faqs_question') ); ?>
				</div>
				<div class="faqs-arrow">
					<i class="bi bi-chevron-down"></i>
				</div>
			</div>
            <div class="faqs-answer mb-4">
				<?php echo acf_esc_html( get_sub_field('faqs_answer') ); ?>
			</div>
            
        </div>
    <?php 
        $counter++; // Increment the counter
    endwhile; ?>
    </div>
<?php endif; ?>

	
		  </div>
      </div>
</main>
</div>
</div>

<?php
get_footer();
?>

