<?php

/**
 * Template Name: News and Events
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
<div class="news-event-page-header">
    <div class="container">
    <div class="row">
    <div class="col-lg-6">
<h1>News & Events</h1>
</div>
<div class="col-lg-6">
<p>
"Stay in the loop with all things Synoligo! 
Subscribe to our newsletter now to receive the latest news, press releases, event announcements, and other important updates directly to your inbox. Don't miss out on being part of our journey!"
</p>
    </div>
</div>
<div class="news-event-menu">
<a href="/news-and-events/">Home <span>|</span></a>
<a href="?category=news">News <span>|</span></a>
<a href="?category=events">Events</a>
</div>
    </div>
</div> 
<!-- news-event-page-header END here -->

<div class="latest-news-event pt-5">
    <div class="container">
		<div class="latest-news-event-white-bg">
			
		</div>
		<div class="latest-news-event-inner">
        <?php
			 $category_slug = isset($_GET['category']) ? $_GET['category'] : '';
        $args = array(
            'post_type' => 'news-events', // Change this to your custom post type if necessary
            'posts_per_page' => 1, // Fetches only the latest post
            'order' => 'DESC', // Ensures the latest post is fetched
            'orderby' => 'date' // Orders posts by date
        );
			if (!empty($category_slug)) {
        $args['category_name'] = $category_slug;
    }
        $latest_post_query = new WP_Query($args);
        if ($latest_post_query->have_posts()):
            while ($latest_post_query->have_posts()): $latest_post_query->the_post();
                // Get categories of the post
                $categories = get_the_terms(get_the_ID(), 'category');
                $category_name = !empty($categories) ? esc_html($categories[0]->name) : 'Uncategorized';
        ?>
        <div class="event-news-date-type">
            <div class="d-flex align-items-center"><i class="bi bi-calendar-event"></i> <?php echo get_the_date('F j, Y'); ?></div>
            <div class="d-flex align-items-center"><i class="bi bi-bookmark-star"></i> <?php echo $category_name; ?></div>
        </div>

        <div class="event-news-content text-white">
           <?php echo wp_trim_words(get_the_content(), 50, '...'); ?>
            <a href="<?php the_permalink(); ?>" class="btn btn-link ps-0 text-white">Read More</a> <!-- Read More Link -->
        </div>
        <div class="latest-news-event-img">
            <div class="ratio ratio-16x9">
                <img src="<?php the_post_thumbnail_url(); ?>" class="img-fluid"/>
            </div> 
        </div>
        <?php
            endwhile;
        else:
            echo '<p>No latest posts found.</p>';
        endif;
        wp_reset_postdata();
        ?>
    </div>
		</div>
</div>


<!-- latest-news-event END here -->

<div class="all-other-news-events">
    <div class="container px-4">
    <div class="row g-5 row-cols-1 row-cols-md-2">
<!--    <div class="row"> -->
    <?php
		
   $category_slug = isset($_GET['category']) ? $_GET['category'] : '';
    $args = array(
        'post_type' => 'news-events',
       // 'posts_per_page' => -1, // To retrieve all posts
      'offset' => 1,
    
    );
		if (!empty($category_slug)) {
        $args['category_name'] = $category_slug;
    }
    $query = new WP_Query($args);
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            // Get categories
            $categories = get_the_terms(get_the_ID(), 'category');
            $category_name = '';
            if (!empty($categories)) {
                $category_name = $categories[0]->name;
            }
    ?>
            <div class="col">
                <div class="news-events-card h-100">
                    <div class="ratio ratio-16x9">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" class="img-fluid" />
                    </div>
                    <div class="news-events-card-body">
                        <div class="event-news-date-type">
                            <div class="d-flex align-items-center"><i class="bi bi-calendar-event"></i> <?php echo get_the_date('F j, Y'); ?></div>
                            <div class="d-flex align-items-center"><i class="bi bi-bookmark-star"></i> <?php echo $category_name; ?></div>
                        </div>
                        <div class="event-news-content">
                            <div>
								<?php echo wp_trim_words(get_the_content(), 20, '...'); ?>
							</div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-link ps-0 text-white">Read More</a>
							
                        </div>
                    </div>
                </div>
            </div>
<!-- 		Load more button -->
    <?php
        endwhile;
    endif;
		
    wp_reset_postdata();
    ?>
		
</div>

  </div>
    </div>

 <!-- All other latest-news-event END here -->

		  
		  
      </div>
</main>
</div>
</div>

<?php
get_footer();
?>
