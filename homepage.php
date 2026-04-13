<?php

/**
 * Template Name: Home page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();
?>
<style>
    /* .home-page .expertise-section .p-4.border.h-100 {
        padding: 1.4rem !important;
    } */
</style>
<div id="content" class="site-content home-page pt-md-150">
  <div id="primary" class="content-area">

    <!-- Hook to add something nice -->
    <?php bs_after_primary(); ?>

    <main id="main" class="site-main">

      <div class="entry-content">
 <!-- Hero section start here -->
 <div class="hero-section">
        <div class="synoligo-img position-relative">
        <div class="ratiodd ratio-16x9dd">
<video autoplay muted loop id="myVideo" class="object-fit-cover w-100" style="height:650px">
  <source src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/home-banner-video.mp4" type="video/mp4">
  Your browser does not support HTML5 video.
</video>
</div>
            
            <div class="synoligo-main-text position-absolute">
                <div class="container">
                   <div class="d-xl-flex justify-content-end">
                    <div class="synoligo-main-text-inner">
                            <h1><?php echo wp_kses_post( get_field('hero_banner_title') );  ?></h1>
                            <div class="text-image-row"> 
                                <p class="py-2"><?php echo wp_kses_post ( get_field('hero_banner_description') ); ?> </p>
                                <a href="https://shop.synoligo.com/products/dual-labeled-probes?tab=ordering" target="_blank"><img src="https://synoligo.com/wp-content/uploads/2025/08/discount-promo.png" alt="50% Off Your First Probe Order"></a>
                            </div>
                            <!-- <div class="d-lg-block">
                                <a href="<?php echo esc_attr( get_field('hero_banner_cta') ); ?>" class="btn btn-primary py-md-3">Learn More > </a>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Hero section End here -->

    <!-- Expertise section start here -->
    <div class="expertise-section d-none d-xl-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h2 class="py-1"><?php echo esc_html( get_field('expertise_section_title') ); ?></h2>
                    <p class="py-1"><?php echo wp_kses_post ( get_field('expertise_section_description') ); ?></p>
					<div class="stat-square"></div>
                </div>
                <div class="col-lg-8">
                    <div class="row g-0">
                        <div class="col-md-4 position-relative">
                            <div class="p-4 border border-bottom-0 border-right-0 h-100">
                                <div class="ps-3 pt-2">
                                    <h3><a href="<?php echo esc_attr( get_field('expertise_1_link') ); ?>" class="stretched-link"> <?php echo esc_html( get_field('expertise_1_title') ); ?></a></h3>
                                    <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_1_description') ); ?></p>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4 position-relative">
                            <div class="p-4 border border-bottom-0 h-100">
                                <div class="ps-3 pt-2">
									<h3><a href="<?php echo esc_attr( get_field('expertise_2_link') ); ?>" class="stretched-link"><?php echo esc_html( get_field('expertise_2_title') ); ?></a></h3>
                                    <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_2_description') ); ?></p>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4 position-relative">
                            <div class="p-4 border border-bottom-0 border-left-0 h-100">
                                <div class="ps-3 pt-2" style="margin-left: -3px;">
									<h3><a href="<?php echo esc_attr( get_field('expertise_3_link') ); ?>" class="stretched-link"><?php echo esc_html( get_field('expertise_3_title') ); ?></a></h3>
                                    <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_3_description') ); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="row g-0">
                            <div class="col-md-4 position-relative">
                                <div class="p-4 pb-5 border border-top-0 border-bottom-0 border-right-0 h-100">
                                    <div class="ps-3 text-center">
										<a href="<?php echo esc_attr( get_field('expertise_1_link') ); ?>" class="stretched-link">
											<img src="https://synoligo.com/wp-content/uploads/2024/03/research_innovation.png" class="img-fluid" alt="research-icon"></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 position-relative">
                                <div class="p-4 pb-5 border border-top-0 border-bottom-0 h-100">
                                    <div class="ps-3 text-center">
										<a href="<?php echo esc_attr( get_field('expertise_2_link') ); ?>" class="stretched-link">
											<img src="https://synoligo.com/wp-content/uploads/2024/03/molecular-diagnostics.png" class="img-fluid" alt="molecular-icon"></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 position-relative">
                                <div class="p-4 pb-5 border border-top-0 border-bottom-0 border-left-0 h-100">
                                    <div class="ps-3 text-center">
										<a href="<?php echo esc_attr( get_field('expertise_3_link') ); ?>" class="stretched-link">
                                        <img src="https://synoligo.com/wp-content/uploads/2024/03/therapeutic-development.png" class="img-fluid"
											 alt="therapeutic-icon"></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-0 expertise-list">
                            <div class="col-md-4 position-relative">
                                <div class="h-100 bg-primary p-4 border border-top-0 border-right-0">
                                    <div class="ps-3">
										<a href="<?php echo esc_attr( get_field('expertise_1_link') ); ?>" class="stretched-link">
                                    <?php echo wp_kses_post( get_field('expertise_1_points') );  ?> 
										</a>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-4 position-relative">
                                <div class="h-100 bg-primary p-4 border border-top-0">
                                    <div class="ps-3">
										<a href="<?php echo esc_attr( get_field('expertise_2_link') ); ?>" class="stretched-link">
                                    <?php echo wp_kses_post( get_field('expertise_2_points') );  ?> 
										</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 position-relative">
                                <div class="h-100 bg-primary p-4 border border-top-0 border-left-0">
                                    <div class="ps-3">
										<a href="<?php echo esc_attr( get_field('expertise_3_link') ); ?>" class="stretched-link">
                                    <?php echo wp_kses_post( get_field('expertise_3_points') );  ?> 
										</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 ">
                            <a href="<?php echo esc_attr( get_field('expertise_cta') ); ?>" class="btn btn-success py-md-3 rounded-pill">Learn More ></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="expertise-section d-block d-xl-none">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <h2 class="p-1"><?php echo esc_html( get_field('expertise_section_title') ); ?></h2>
                    <p class="p-1"><?php echo wp_kses_post ( get_field('expertise_section_description') ); ?></p>
					
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="border border-bottom-0">
                                <div class="p-4">
                                    <div class="ps-3 pt-2">
                                        <h3><?php echo esc_html( get_field('expertise_1_title') ); ?></h3>
                                        <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_1_description') ); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="px-4 pb-4">
                                    <div class="ps-3">
                                        <img src="https://synoligo.com/wp-content/uploads/2024/03/research_innovation.png" class="img-fluid" alt="research-icon">
                                    </div>
                                </div>
                                <div class="bg-primary p-4">
                                <?php echo wp_kses_post( get_field('expertise_1_points') );  ?> 
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="border border-bottom-0">
                                <div class="p-4 h-100">
                                    <div class="ps-3 pt-2">
                                        <h3><?php echo esc_html( get_field('expertise_2_title') ); ?></h3>
                                        <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_2_description') ); ?></p>
                                    </div>
                                </div>
                                <div class="px-4 pb-4">
                                    <div class="ps-3">
                                        <img src="https://synoligo.com/wp-content/uploads/2024/03/molecular-diagnostics.png" class="img-fluid" alt="molecular-icon">
                                    </div>
                                </div>
                                <div class="h-100 bg-primary p-4 ">
                                <?php echo wp_kses_post( get_field('expertise_2_points') );  ?> 
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="border">
                                <div class="p-4">
                                    <div class="ps-3 pt-2">
                                        <h3><?php echo esc_html( get_field('expertise_3_title') ); ?></h3>
                                        <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_3_description') ); ?></p>
                                    </div>
                                </div>
                                <div class="px-4 pb-4">
                                    <div class="ps-4">
                                        <img src="https://synoligo.com/wp-content/uploads/2024/03/therapeutic-development.png" class="img-fluid"
                                            alt="therapeutic-icon">
                                    </div>
                                </div>
                                <div class="bg-primary p-4">
                                <?php echo wp_kses_post( get_field('expertise_3_points') );  ?> 
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="<?php echo esc_attr( get_field('expertise_cta') ); ?>" class="btn btn-success rounded-pill">Learn More ></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Expertise section End here -->

    <!-- why choose section start here -->
    <div class="why-section bg-primary">
        <div class="container">
			 <h2 class="mb-4"><?php echo esc_html( get_field('why_choose_us_title') ); ?></h2>
            <div class="row gx-3 ">
                <div class="col-lg-6">
                   
                    <!-- <p class="py-2"><?php echo wp_kses_post ( get_field('why_choose_us_description') ); ?></p> -->
                    <div class="choose-properties d-flex justify-content-center py-2 gap-3">
                        <div class="right-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="choose-properties-title mt-1 ">
                            <h6><?php echo esc_html( get_field('why_choose_us_item_title_1') ); ?></h6>
                            <p class="pb-lg-4 pb-3 me-lg-5"><?php echo wp_kses_post ( get_field('why_choose_us_item_description_1') ); ?></p>
                        </div>
                    </div>
                    <div class="choose-properties d-flex py-2 gap-3 ">
                        <div class="right-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="choose-properties-title mt-1 ">
                            <h6 mt><?php echo esc_html( get_field('why_choose_us_item_title_2') ); ?></h6>
                            <p class="pb-lg-4 pb-3 me-lg-5"><?php echo wp_kses_post ( get_field('why_choose_us_item_description_2') ); ?></p>
                        </div>
                    </div>
                    <div class="choose-properties d-flex py-2 gap-3">
                        <div class="right-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="choose-properties-title  mt-1">
                            <h6><?php echo esc_html( get_field('why_choose_us_item_title_3') ); ?></h6>
                            <p class="pb-lg-4 pb-3 me-lg-5"><?php echo wp_kses_post ( get_field('why_choose_us_item_description_3') ); ?></p>
                        </div>
                    </div>
					 <div class="choose-properties d-flex py-2 gap-3">
                        <div class="right-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="choose-properties-title  mt-1">
                            <h6><?php echo esc_html( get_field('why_choose_us_item_title_4') ); ?></h6>
                            <p class="pb-lg-4 pb-3 me-lg-5 border-bottom-0"><?php echo wp_kses_post ( get_field('why_choose_us_item_description_4') ); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-lg-block d-none pe-lg-5">
                <?php 
$why_choose_us_image = get_field('why_choose_us_image');
if( !empty( $why_choose_us_image ) ): ?>
    <img src="<?php echo esc_url($why_choose_us_image['url']); ?>" class="img-fluid" alt="<?php echo esc_attr($why_choose_us_image['alt']); ?>" />
<?php endif; ?>
                </div>

            </div>
        </div>
        <div class="d-lg-none ">
        <?php 
if( !empty( $why_choose_us_image ) ): ?>
    <img src="<?php echo esc_url($why_choose_us_image['url']); ?>" class="img-fluid" alt="<?php echo esc_attr($why_choose_us_image['alt']); ?>" />
<?php endif; ?>
        </div>
    </div>
    <!-- why choose section End here -->

    <!-- stat & satisfaction section start here -->
    <div class="stat-section">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-1 row-cols-xl-2">
                <div class="col-lg-5 col-xl-6 pe-xl-5">
                    <div class="pe-xl-5">
                        
                        <h2 class="stat-title"><?php echo esc_html( get_field('stat_title') ); ?></h2>
                        <p class="fw-light "><?php echo wp_kses_post ( get_field('stat_description') ); ?></p>
						<div class="stat-square"></div>
                    </div>
                </div>
                <div class="col-lg-7 col-xl-6">
                    <div class="stat-sequence ">
                        <div class=" d-flex align-items-center mb-4">
                            <div class="flex-shrink-0">
                                <img src="/wp-content/uploads/2024/05/stats-icon-01.png" alt="sequence-icon">
                            </div>
                            <div class="d-md-flex flex-grow-1 ms-4">
                                <div class="col-width stat-count d-flex">
                                  
                                 
                                    <?php
$sequences_delivered = esc_html( get_field('sequences_delivered') );

// Check if the value is not empty
if (!empty($sequences_delivered)) {
    // Convert the string to an array of characters
    $digits_array = str_split($sequences_delivered);

    // Wrap each digit in a <span> element
    $wrapped_digits = array_map(function ($digit) {
        return '<span class="stat-count-border">' . esc_html($digit) . '</span>';
    }, $digits_array);

    // Output the result
    echo implode('', $wrapped_digits);
}
?>
<span class="stat-count-border">+</span>
                                </div>
                                <div class="col-width stat-count-label ps-md-5">
                                    <h5 class="mb-0  ms-md-2">Sequences Delivered Daily</h5>
                                </div>
                            </div>
                        </div>
                        <div class="stats-bottom-border"></div>

                        <div class="stat-relation d-flex align-items-center mt-3 pb-lg-0">
                            <div class="flex-shrink-0">
                                <img src="/wp-content/uploads/2024/05/stats-icon-02.png" alt="public-relation">
                            </div>
                            <div class="d-md-flex flex-grow-1 ms-4">
                                <div class="col-width d-flex">
                                    <span class="text-start "> <?php echo esc_html( get_field('active_customer') ); ?>+</span>
                                </div>
                                <div class="col-width stat-count-label ps-md-5 d-flex align-items-center">
                                    <h5 class="mb-0  ms-md-2">Active <br class="d-none d-lg-block"> Customer</h5>
                                </div>
                            </div>
                        </div>
                        <div class="stats-bottom-border"></div>
						
						 <div class="stat-relation d-flex align-items-center mt-3 pb-lg-0">
                            <div class="flex-shrink-0">
                                <img src="/wp-content/uploads/2024/05/stats-icon-03.png" alt="public-relation" style="width:53px;">
                            </div>
                            <div class="d-md-flex flex-grow-1 ms-4">
                                <div class="col-width d-flex align-items-center">
                                    <span class="text-start "> <?php echo esc_html( get_field('unique_modification_always_in_stock') ); ?>+</span>
                                </div>
                                <div class="col-width stat-count-label ps-md-5 d-flex align-items-center">
                                    <h5 class="mb-0  ms-md-2">Unique <br class="d-none d-lg-block"> Modification Always In Stock</h5>
                                </div>
                            </div>
                        </div>
						 <div class="stats-bottom-border"></div>
						
						 <div class="stat-relation d-flex align-items-center mt-3 pb-lg-0">
                            <div class="flex-shrink-0" style="width:53px;">
<!--                                 <img src="/wp-content/uploads/2024/05/stats-icon-03.png" alt="public-relation" style="width:53px;"> -->
								<i class="bi bi-boxes" style="font-size:38px; color:#7cc36f"></i> 
								
                            </div>
                            <div class="d-md-flex flex-grow-1 ms-4">
                                <div class="col-width d-flex">
                                    <span class="text-start" style="font-size:30px;"><?php echo esc_html( get_field('scalability') ); ?></span>
                                </div>
                                <div class="col-width stat-count-label ps-md-5 d-flex align-items-center">
                                    <h5 class="mb-0  ms-md-2">Scalability</h5>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="satisfaction">
                <div class="customers-satisfaction text-center">
                    <h2 class="mt-5 pt-xl-5">Customer Satisfaction Guaranteed!</h2>
                    <h5 class="py-3">Testimonials</h5>
                </div>
                <div class="testimonials-carousel">
                    <div class="position-absolute quote-img d-flex justify-content-center align-items-center">
                        <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/quote.png" alt="quote">
                    </div>
                    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                           

                                <?php 
if( have_rows('testimonials') ): 
    $slide_number = 0; // Initialize the slide number

    while( have_rows('testimonials') ): 
        the_row(); 
       
        ?>

     

        <!-- Add the button for each slide -->
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?php echo $slide_number; ?>"
            class="<?php echo ($slide_number === 0) ? 'active' : ''; ?>" aria-current="<?php echo ($slide_number === 0) ? 'true' : 'false'; ?>"
            aria-label="Slide <?php echo $slide_number + 1; ?>"></button>

        <?php 
        $slide_number++; // Increment the slide number
    endwhile; 
endif; 
?>

                        </div>
                        <div class="carousel-inner">
                      

                            <?php if( have_rows('testimonials') ): ?>
   
    <?php 
        $counter = 0; // Initialize counter variable
        while( have_rows('testimonials') ): the_row(); 
            
            $active_class = ($counter == 0) ? 'active' : ''; // Add active class to the first li
        ?>
        <div class="carousel-item <?php echo $active_class; ?>">
                                <div class="customers-review  position-relative">
           
                <p><?php echo esc_html( get_sub_field('testimonial') ); ?></p>
                <span><?php echo esc_html( get_sub_field('testimonial_author') ); ?></span>
                            </div>
                            </div>
        <?php 
            $counter++; // Increment counter variable
        endwhile; ?>
  
<?php endif; ?>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- stat & satisfaction section End here -->

		  <div class="scientific-corner-section" id="scientificCorner">
<div class="container">
    <div class="row">
        <div class="col-lg-5">
<!--             <img src="https://synoligo.com/wp-content/uploads/2024/11/science-corner-icon.png" width="84" alt="Scientific Corner"> -->
            <h2 class="stat-title"><?php echo esc_html( get_field('scientific_corner_section_title') ); ?></h2>
            <p class="fw-light sc-section-description"><?php echo wp_kses_post ( get_field('scientific_corner_section_description') ); ?>
            </p>
            <div class="stat-square"></div>
        </div>
        <div class="col-lg-7 mt-5 mt-lg-0">
            <div class="sc-section-item mb-4">
                <div class="row">
                    <div class="col-4">
                        <div class="ratio ratio-1x1">
                            <img src="<?php the_field('scientific_corner_blog_image'); ?>">
                          </div>
                    </div>
                    <div class="col-8">
                       <div class="p-lg-4 ps-lg-2">
                        <h3><?php echo esc_html( get_field('scientific_corner_blog_title') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('scientific_corner_blog_description') ); ?> </p>
                        <a href="<?php echo esc_attr( get_field('scientific_corner_blog_cta') ); ?>">Read More</a>
                       </div>
                    </div>
                </div>
            </div>
            <div class="sc-section-item mb-4">
                <div class="row">
                    <div class="col-4">
                        <div class="ratio ratio-1x1">
                            <img src="<?php the_field('scientific_corner_flyer_image'); ?>">
                          </div>
                    </div>
                    <div class="col-8">
                       <div class="p-lg-4 ps-lg-2">
                        <h3><?php echo esc_html( get_field('scientific_corner_flyer_title') ); ?> </h3>
                        <p><?php echo wp_kses_post ( get_field('scientific_corner_flyer_description') ); ?></p>
						   			<?php
// Get the current URL
$current_url = $_SERVER['REQUEST_URI'];

// Get the ACF fields
$download_link = get_field('scientific_corner_flyer_url');
$subscribe_link = get_field('scientific_corner_flyer_form_url');

// Check if the URL contains the word "download"
if (strpos($current_url, 'download') !== false) {
    // If "download" is found in the URL, show the ACF download link
    echo '<a href="' . esc_url($download_link) . '">Download</a>';
} else {
    // If "download" is not found in the URL, show the ACF subscribe link
    echo '<a href="' . esc_url($subscribe_link) . '" target="_blank">Subscribe to Download</a>';
}
?>

                       
                       </div>
                    </div>
                </div>
            </div>
            <div class="sc-section-item mb-4">
                <div class="row">
                    <div class="col-4">
                        <div class="ratio ratio-1x1">
                            <img src="<?php the_field('scientific_corner_faqs_image'); ?>">
                          </div>
                    </div>
                    <div class="col-8">
                       <div class="p-lg-4 ps-lg-2">
                        <h3><?php echo esc_html( get_field('scientific_corner_faqs_title') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('scientific_corner_faqs_description') ); ?></p>
                        <a href="<?php echo esc_attr( get_field('scientific_corner_faqs_cta') ); ?>">Search FAQs</a>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>

    <!--order-section section start here -->
    <div class="orders-section">
        <div class="container">
            <h2 class="d-flex justify-content-center align-items-center Ordering-title pb-4"><?php echo esc_html( get_field('ordering_process_title') ); ?></h2>

            <div class="row row-cols-1 row-cols-xl-4 gx-0 ">
                <div class="col">
                    <div class="Ordering-container h-100  p-4 ">
                        <div class="order-procees-image">
                            <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/chat.png" class="img-fluid " alt="chat-icon">
                        </div>
                        <h4 class="pt-3"><?php echo esc_html( get_field('ordering_process_step_title_1') ); ?></h4>
                        <p><?php echo wp_kses_post ( get_field('ordering_process_step_description_1') ); ?></p>
                    </div>
                </div>
                <div class="col  ">
                    <div class="Ordering-container1 h-100 p-4">
                        <div class="order-procees-image">
                            <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/purchase-icon.png" class="img-fluid " alt="purchase-icon">
                        </div>
                        <h4 class="pt-3"><?php echo esc_html( get_field('ordering_process_step_title_2') ); ?></h4>
                        <p><?php echo wp_kses_post ( get_field('ordering_process_step_description_2') ); ?></p>
                    </div>
                </div>
                <div class="col  ">
                    <div class="Ordering-container2 h-100 p-4">
                        <div class="order-procees-image">
                            <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/production-icon.png" class="img-fluid " alt=" production-icon">
                        </div>
                        <h4 class="pt-3"><?php echo esc_html( get_field('ordering_process_step_title_3') ); ?></h4>
                        <p><?php echo wp_kses_post ( get_field('ordering_process_step_description_3') ); ?></p>
                    </div>
                </div>
                <div class="col  ">
                    <div class="Ordering-container3 h-100 p-4">
                        <div class="order-procees-image">
                            <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/delivery-icon.png" class="img-fluid " alt=" delivery-icon">
                        </div>
                        <h4 class="pt-3"><?php echo esc_html( get_field('ordering_process_step_title_4') ); ?></h4>
                        <p><?php echo wp_kses_post ( get_field('ordering_process_step_description_4') ); ?></p>
                    </div>
                </div>
            </div>
            <div class="mt-5 d-flex justify-content-center align-items-center">
                <a href="<?php echo esc_attr( get_field('ordering_process_cta') ); ?>" class="btn btn-success py-md-3 rounded-pill">Speak to a Scientist ></a>

            </div>



        </div>
    </div>

    <!--order-section section End here -->



    <!--events-social-section start here -->
    <div class="events-social-section">
        <div class="container px-4">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-6 position-relative">
                    <div class="px-lg-5 px-md-2 px-sm-2 h-100 ">
                        <h2 class="pb-lg-3">News & Events</h2>
                        <div class="card devider-border">
                            <div id="carouselEventNews1" class="carousel slide">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <div class="card-inner">
                                            <!-- <img src="https://synoligo.com/wp-content/uploads/2024/11/grand-opening-new-facility.png" class="card-img-top img-fluid" alt="...">
                                            <div class="card-body p-xl-4">
												<p class="card-text">Morrisville, North Carolina, October 29, 2024 — Synoligo Biotechnologies Inc., a Contract Research and Development Organization (CRDO) based in Research Triangle Park, announced the expansion of its production capabilities with the addition of a new 5,000 square foot facility dedicated to high-throughput custom oligonucleotide</p> 
                                                <a href="https://synoligo.com/news-events/synoligo-biotechnologies-unveils-new-facility-to-enhance-oligonucleotide-synthesis-capacity/"
                                                    class="btn-link mt-2 text-decoration-none d-flex align-items-center stretched-link">
                                                    <span>Read more </span>
                                                    <i class="bi bi-chevron-right" 
                                                    ></i>
                                                </a>
                                            </div> -->
                                            <!-- <img src="https://synoligo.com/wp-content/uploads/2025/05/Press-Release-Posts-and-Product-Launch.png" class="card-img-top img-fluid" alt="...">
                                            <div class="card-body p-xl-4">
												<p class="card-text">SynOligo Biotechnologies and Lumiphore Announce a Partnership to Provide [Time-Resolved] Luminescent Oligos and Assays for the Nucleic Acid Amplification Testing Market (NAAT). The partnership aims to provide game-changing luminescent lanthanide-based oligo probes for diagnostics and life science research applications.</p> 
                                                <a href="https://synoligo.com/news-events/synoligo-partners-with-lumiphore-to-provide-luminescent-lanthanide-based-oligo-probes/"
                                                    class="btn-link mt-2 text-decoration-none d-flex align-items-center stretched-link">
                                                    <span>Read more </span>
                                                    <i class="bi bi-chevron-right" 
                                                    ></i>
                                                </a>
                                            </div> -->
                                            <img src="https://synoligo.com/wp-content/uploads/2025/07/Ecommerce-Launch-PR_Home-Page.png" class="card-img-top img-fluid" alt="Oligo Shop">
                                            <div class="card-body p-xl-4">
												<p class="card-text">Synoligo Biotechnologies Launches Cutting-Edge E-commerce Platform for Oligonucleotide Synthesis, Empowering Researchers with Streamlined Access</p> 
                                                <a href="https://synoligo.com/news-events/synoligo-launches-a-new-e-commerce-platform-offering-researchers-faster-access-to-high-quality-oligonucleotides/"
                                                    class="btn-link mt-2 text-decoration-none d-flex align-items-center stretched-link">
                                                    <span>Read more </span>
                                                    <i class="bi bi-chevron-right" 
                                                    ></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 position-relative">
                    <div class="px-lg-5 px-md-2 px-sm-2 h-100">
                        <h2 class="pb-lg-3">Social Media</h2>
                        <div class="card overflow-hidden">
                       <script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>
<div class="elfsight-app-75cd346f-cff3-4a82-92ff-0600776e5ff2" data-elfsight-app-lazy></div>
							<style>
							.cNpaPk img {
	object-fit: contain !important;
}
							</style>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--events-social-section End here -->
		 
</div>
</main>
</div>
</div>

<?php
get_footer();
?>
<script>
jQuery(document).ready(function ($) {
    //jQuery(document).on("ready", function($){
    $('.jhnBVT').next().removeAttr("style");
    $('.jhnBVT').hide();
    ///alert();
});
</script>
