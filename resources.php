<?php

/**
 * Template Name: Resources
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();

function syno_get_term_slug($term) {
  if (is_object($term) && isset($term->slug)) return (string) $term->slug;

  if (is_array($term)) {
    if (!empty($term['slug'])) return (string) $term['slug'];
    if (!empty($term['value'])) return (string) $term['value'];
    if (!empty($term['term_id'])) {
      $t = get_term((int)$term['term_id']);
      return (!is_wp_error($t) && isset($t->slug)) ? (string)$t->slug : '';
    }
  }

  if (is_numeric($term)) {
    $t = get_term((int)$term);
    return (!is_wp_error($t) && isset($t->slug)) ? (string)$t->slug : '';
  }

  return trim((string)$term);
}
?>
<div id="content" class="site-content resources-page py-4 py-md-5 pt-md-100">

  <div id="primary" class="content-area">

    <!-- Hook to add something nice -->
    <?php bs_after_primary(); ?>

    <main id="main" class="site-main">

      <div class="entry-content">
    <div class="container">
        <div class="d-none d-md-block">
        <nav aria-label="breadcrumb" id="resources-breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">Home</li>
    <li class="breadcrumb-item">Resources</li>
<!--     <li class="breadcrumb-item active" aria-current="page">Oligo Mods</li> -->
  </ol>
</nav>
<nav aria-label="breadcrumb" id="omeries-breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">Home</li>
    <li class="breadcrumb-item">Resources</li>
    <li class="breadcrumb-item active" aria-current="page">Oligo Modification by Type</li>
  </ol>
</nav>
        </div>
 

<div class="resources-tabs">
<div class="resources-tab active" data-target-tabid="#resources" data-target-breadcrumbid="#resources-breadcrumb">
<?php echo esc_html( get_field('resources_tab_title') ); ?>
    </div>
    <div class="resources-tab" data-target-tabid="#oligoModificationSeries" data-target-breadcrumbid="#omeries-breadcrumb">
    <?php echo esc_html( get_field('om_series_tab_title') ); ?>	
    </div>
  <div class="resources-tab" data-target-tabid="#industry-insights" data-target-breadcrumbid="#industry-insights-breadcrumb">
  Industry Insights
</div>


	 <div class="resources-tab" data-target-tabid="#brochures" data-target-breadcrumbid="#brochures-breadcrumb">
     <?php echo esc_html( get_field('brochures_tab_title') ); ?>
    </div>
    <div class="resources-tab" data-target-tabid="#posters" data-target-breadcrumbid="#posters-breadcrumb">
     <?php echo esc_html( get_field('posters_tab_title') ); ?>
    </div>
</div>

<div id="resources" class="resources-tab-content active">
    <h2 class="my-3 my-md-4 fw-bold"><?php echo esc_html( get_field('resources_tab_title') ); ?></h2>
    <p>
    <?php echo wp_kses_post ( get_field('resources_tab_text_1') ); ?>
</p>
<h3><?php echo esc_html( get_field('resources_tab_text_title') ); ?></h3>
<p><?php echo wp_kses_post ( get_field('resources_tab_text_2') ); ?></p>
	<div class="bg-primary py-3 px-4  text-white">
		<b>READ OUR LATEST BLOG POST:</b>
	<?php
// Arguments for the query
$args = array(
    'category_name'  => 'oligo-modification-pplication,oligo-modification-by-type,oligo-modification-property', // Category slugs, separated by commas
    'posts_per_page' => 1,                // Number of posts to display
    'orderby'        => 'date',           // Order by date
    'order'          => 'DESC'            // Order in descending order (latest first)
);

// The Query
$query = new WP_Query($args);

// The Loop
if ($query->have_posts()) {
    while ($query->have_posts()) {
        $query->the_post();
        echo '<a class="text-white" href="' . get_permalink() . '"><b> ' . get_the_title() . '</b></a>';
    }
} else {
    echo 'No posts found';
}

// Restore original post data
wp_reset_postdata();
?>
	</div>
<!-- <h3>What are modified oligonucleotides?</h3>
<p>
Oligonucleotides stand as pivotal components in the intricate landscape of biological processes, orchestrating essential genetic functions. Whether in the form of DNA or RNA, these molecular fragments play indispensable roles in regulating gene expression, mediating protein synthesis, and facilitating crucial cellular mechanisms. At Synoligo, we recognize the paramount importance of oligonucleotides, especially when modified to enhance their stability, specificity, and functionality. These modifications not only expand the versatility of oligonucleotides but also empower researchers to unlock new insights into complex biological pathways, driving forward our understanding of life's fundamental processes.
</p> -->
</div>
<div id="oligoModificationSeries" class="resources-tab-content">
<h2 class="my-3 my-md-4 fw-bold"><?php echo esc_html( get_field('om_series_tab_title') ); ?></h2>
<h3><?php echo esc_html( get_field('om_series_tab_text_title') ); ?></h3>
<p>

<?php echo wp_kses_post ( get_field('om_series_tab_text') ); ?>
	</p>
	<div class="bg-primary py-3 px-4  text-white">
		<b>READ OUR LATEST BLOG POST:</b>
	<?php
// Arguments for the query
$args = array(
    'category_name'  => 'oligo-modification-pplication,oligo-modification-by-type,oligo-modification-property', // Category slugs, separated by commas
    'posts_per_page' => 1,                // Number of posts to display
    'orderby'        => 'date',           // Order by date
    'order'          => 'DESC'            // Order in descending order (latest first)
);

// The Query
$query = new WP_Query($args);

// The Loop
if ($query->have_posts()) {
    while ($query->have_posts()) {
        $query->the_post();
        // Display the post content
        echo '<a class="text-white" href="' . get_permalink() . '"><b> ' . get_the_title() . '</b></a>';
    }
} else {
    // No posts found
    echo 'No posts found';
}

// Restore original post data
wp_reset_postdata();
?>
	</div>
<!-- <h5 class="fw-bold my-4">Oligonucleotide Modification Information</h5> -->
<div class="om-item">
    <h5 class="fw-bold mt-4">Oligo Modification by Property</h5>
<?php
// Check if the outer repeater field exists
if (have_rows('om_series_table_rows')) :
    echo '<div class="oms-columns">'; // Start the outer list
    while (have_rows('om_series_table_rows')) : the_row();

        // Get the taxonomy term for the current row
        $category = get_sub_field('om_series_table_row_category');
       


$category = get_sub_field('om_series_table_row_category');
$category_slug = syno_get_term_slug($category);
echo '<!-- APP CATEGORY SLUG: ' . esc_html($category_slug) . ' -->';

if ($category_slug === 'oligo-modification-property') :

            // Check if the first nested repeater field exists
            if (have_rows('om_series_table_column_1')) :
                echo '<div class="oms-column-item"><ul class="oms-column-level-1">'; // Start the first nested list item
                $first_li = true; // Track first <li>
                while (have_rows('om_series_table_column_1')) : the_row();

                    $link_1 = get_sub_field('om_series_table_column_1_link');
                    if ($link_1) :
                        echo '<li>';
                        if ($link_1['url'] === '#') {
                            echo '<div>' . esc_html($link_1['title']) . '</div>';
                        } else {
                            echo '<a href="' . esc_url($link_1['url']) . '" target="' . esc_attr($link_1['target'] ?: '_self') . '">' . esc_html($link_1['title']) . '</a>';
                        }

                        // Check if second-level repeater exists
                        if (have_rows('om_series_table_column_2')) :
echo '<ul class="oms-column-level-2 is-closed">';
                            while (have_rows('om_series_table_column_2')) : the_row();

                                $link_2 = get_sub_field('om_series_table_column_2_link');
                                if ($link_2) :
                                    echo '<li>';
                                    if ($link_2['url'] === '#') {
                                        echo '<div>' . esc_html($link_2['title']) . '</div>';
                                    } else {
                                        echo '<a href="' . esc_url($link_2['url']) . '" target="' . esc_attr($link_2['target'] ?: '_self') . '">' . esc_html($link_2['title']) . '</a>';
                                    }

                                    // Check if third-level repeater exists
                                    if (have_rows('om_series_table_column_3')) :
                                        echo '<ul class="oms-column-level-3 d-lg-none">';
                                        while (have_rows('om_series_table_column_3')) : the_row();

                                            $link_3 = get_sub_field('om_series_table_column_3_link');
                                            if ($link_3) :
                                                echo '<li>';
                                                if ($link_3['url'] === '#') {
                                                    echo '<div>' . esc_html($link_3['title']) . '</div>';
                                                } else {
                                                    echo '<a href="' . esc_url($link_3['url']) . '" target="' . esc_attr($link_3['target'] ?: '_self') . '">' . esc_html($link_3['title']) . '</a>';
                                                }

                                                // Check if fourth-level repeater exists
                                                if (have_rows('om_series_table_column_4')) :
                                                    echo '<ul class="oms-column-level-4 d-lg-none">';
                                                    while (have_rows('om_series_table_column_4')) : the_row();

                                                        $link_4 = get_sub_field('om_series_table_column_4_link');
                                                        if ($link_4) :
                                                            echo '<li>';
                                                            if ($link_4['url'] === '#') {
                                                                echo '<div>' . esc_html($link_4['title']) . '</div>';
                                                            } else {
                                                                echo '<a href="' . esc_url($link_4['url']) . '" target="' . esc_attr($link_4['target'] ?: '_self') . '">' . esc_html($link_4['title']) . '</a>';
                                                            }

                                                            // Check if fifth-level repeater exists
                                                            if (have_rows('om_series_table_column_5')) :
                                                                echo '<ul class="oms-column-level-5 d-lg-none">';
                                                                while (have_rows('om_series_table_column_5')) : the_row();

                                                                    $link_5 = get_sub_field('om_series_table_column_5_link');
                                                                    if ($link_5) :
                                                                        echo '<li>';
                                                                        if ($link_5['url'] === '#') {
                                                                            echo '<div>' . esc_html($link_5['title']) . '</div>';
                                                                        } else {
                                                                            echo '<a href="' . esc_url($link_5['url']) . '" target="' . esc_attr($link_5['target'] ?: '_self') . '">' . esc_html($link_5['title']) . '</a>';
                                                                        }
                                                                        echo '</li>';
                                                                    endif;

                                                                endwhile;
                                                                echo '</ul>'; // End the fifth nested list
                                                            endif;

                                                            echo '</li>';
                                                        endif;

                                                    endwhile;
                                                    echo '</ul>'; // End the fourth nested list
                                                endif;

                                                echo '</li>';
                                            endif;

                                        endwhile;
                                        echo '</ul>'; // End the third nested list
                                    endif;

                                    echo '</li>';
                                endif;

                            endwhile;
                            echo '</ul>'; // End the second nested list
                        endif;

                        echo '</li>';
                    endif;
                    $first_li = false; // Mark after first <li>

                endwhile;
                echo '</ul></div>'; // End the first nested list item
            endif;

        endif; // End of category filter

    endwhile;
    echo '</div>'; // End the outer list
endif;
?>


	</div>
	
	<div class="om-item">
    <h5 class="fw-bold mt-4">Oligo Modification by Application</h5>
    
<?php
// Check if the outer repeater field exists
if (have_rows('om_series_table_rows')) :
    echo '<div class="oms-columns">'; // Start the outer list
    while (have_rows('om_series_table_rows')) : the_row();

        // Get the taxonomy term for the current row
         // Get the taxonomy term for the current row
        $category = get_sub_field('om_series_table_row_category');

        // Normalize category to a slug/string safely (uses your helper at top)
        $category_slug = syno_get_term_slug($category);
echo '<!-- APP CATEGORY SLUG: ' . esc_html($category_slug) . ' -->';

        // TEMP: allow any of these until you confirm the exact stored value
        if (
          $category_slug === 'oligo-modification-by-application' ||
          $category_slug === 'oligo-modification-application' ||
          $category_slug === 'Oligo Modification By Application'
        ) :




            // Check if the first nested repeater field exists
            if (have_rows('om_series_table_column_1')) :
                echo '<div class="oms-column-item"><ul class="oms-column-level-1">'; // Start the first nested list item
                $first_li = true; // Track first <li>
                while (have_rows('om_series_table_column_1')) : the_row();

                    $link_1 = get_sub_field('om_series_table_column_1_link');
                    if ($link_1) :
                        echo '<li>';
                        if ($link_1['url'] === '#') {
                            echo '<div>' . esc_html($link_1['title']) . '</div>';
                        } else {
                            echo '<a href="' . esc_url($link_1['url']) . '" target="' . esc_attr($link_1['target'] ?: '_self') . '">' . esc_html($link_1['title']) . '</a>';
                        }

                        // Check if second-level repeater exists
                        if (have_rows('om_series_table_column_2')) :
echo '<ul class="oms-column-level-2 is-closed">';
                            while (have_rows('om_series_table_column_2')) : the_row();

                                $link_2 = get_sub_field('om_series_table_column_2_link');
                                if ($link_2) :
                                    echo '<li>';
                                    if ($link_2['url'] === '#') {
                                        echo '<div>' . esc_html($link_2['title']) . '</div>';
                                    } else {
                                        echo '<a href="' . esc_url($link_2['url']) . '" target="' . esc_attr($link_2['target'] ?: '_self') . '">' . esc_html($link_2['title']) . '</a>';
                                    }

                                    // Check if third-level repeater exists
                                    if (have_rows('om_series_table_column_3')) :
                                        echo '<ul class="oms-column-level-3 d-lg-none">';
                                        while (have_rows('om_series_table_column_3')) : the_row();

                                            $link_3 = get_sub_field('om_series_table_column_3_link');
                                            if ($link_3) :
                                                echo '<li>';
                                                if ($link_3['url'] === '#') {
                                                    echo '<div>' . esc_html($link_3['title']) . '</div>';
                                                } else {
                                                    echo '<a href="' . esc_url($link_3['url']) . '" target="' . esc_attr($link_3['target'] ?: '_self') . '">' . esc_html($link_3['title']) . '</a>';
                                                }

                                                // Check if fourth-level repeater exists
                                                if (have_rows('om_series_table_column_4')) :
                                                    echo '<ul class="oms-column-level-4 d-lg-none">';
                                                    while (have_rows('om_series_table_column_4')) : the_row();

                                                        $link_4 = get_sub_field('om_series_table_column_4_link');
                                                        if ($link_4) :
                                                            echo '<li>';
                                                            if ($link_4['url'] === '#') {
                                                                echo '<div>' . esc_html($link_4['title']) . '</div>';
                                                            } else {
                                                                echo '<a href="' . esc_url($link_4['url']) . '" target="' . esc_attr($link_4['target'] ?: '_self') . '">' . esc_html($link_4['title']) . '</a>';
                                                            }

                                                            // Check if fifth-level repeater exists
                                                            if (have_rows('om_series_table_column_5')) :
                                                                echo '<ul class="oms-column-level-5 d-lg-none">';
                                                                while (have_rows('om_series_table_column_5')) : the_row();

                                                                    $link_5 = get_sub_field('om_series_table_column_5_link');
                                                                    if ($link_5) :
                                                                        echo '<li>';
                                                                        if ($link_5['url'] === '#') {
                                                                            echo '<div>' . esc_html($link_5['title']) . '</div>';
                                                                        } else {
                                                                            echo '<a href="' . esc_url($link_5['url']) . '" target="' . esc_attr($link_5['target'] ?: '_self') . '">' . esc_html($link_5['title']) . '</a>';
                                                                        }
                                                                        echo '</li>';
                                                                    endif;

                                                                endwhile;
                                                                echo '</ul>'; // End the fifth nested list
                                                            endif;

                                                            echo '</li>';
                                                        endif;

                                                    endwhile;
                                                    echo '</ul>'; // End the fourth nested list
                                                endif;

                                                echo '</li>';
                                            endif;

                                        endwhile;
                                        echo '</ul>'; // End the third nested list
                                    endif;

                                    echo '</li>';
                                endif;

                            endwhile;
                            echo '</ul>'; // End the second nested list
                        endif;

                        echo '</li>';
                    endif;
                    $first_li = false; // Mark after first <li>

                endwhile;
                echo '</ul></div>'; // End the first nested list item
            endif;

        endif; // End of category filter

    endwhile;
    echo '</div>'; // End the outer list
endif;
?>


	</div>
<div class="om-item">
<h5 class="fw-bold om-section-title">Oligo Purity</h5>
<?php
if (have_rows('om_series_table_rows')) :
  echo '<div class="oms-columns">';

  while (have_rows('om_series_table_rows')) : the_row();

    $category = get_sub_field('om_series_table_row_category');
    $category_slug = syno_get_term_slug($category);

    if ($category_slug === 'oligo-purity') :

      if (have_rows('om_series_table_column_1')) :
        echo '<div class="oms-column-item"><ul class="oms-column-level-1">';
        $first_li = true;

        while (have_rows('om_series_table_column_1')) : the_row();

          $link_1 = get_sub_field('om_series_table_column_1_link');
          if (!$link_1) continue;

          echo '<li>';
          echo ($link_1['url'] === '#')
            ? '<div>' . esc_html($link_1['title']) . '</div>'
            : '<a href="' . esc_url($link_1['url']) . '">' . esc_html($link_1['title']) . '</a>';

          $col2 = get_sub_field('om_series_table_column_2');
          if (!empty($col2)) {
echo '<ul class="oms-column-level-2 is-closed">';

            foreach ($col2 as $row2) {
              $link_2 = $row2['om_series_table_column_2_link'] ?? null;
              if (!$link_2) continue;

              echo '<li>';
              echo ($link_2['url'] === '#')
                ? '<div>' . esc_html($link_2['title']) . '</div>'
                : '<a href="' . esc_url($link_2['url']) . '">' . esc_html($link_2['title']) . '</a>';
              echo '</li>';
            }

            echo '</ul>';
          }

          echo '</li>';
          $first_li = false;

        endwhile;

        echo '</ul></div>';
      endif;

    endif;

  endwhile;

  echo '</div>';
endif;
?>
</div>


</div>
	
<div id="brochures" class="resources-tab-content">
    <h2 class="my-3 my-md-4 fw-bold"><?php echo esc_html( get_field('brochures_tab_title') ); ?></h2>
			<p>
            <?php echo wp_kses_post ( get_field('brochures_tab_text') ); ?>
			</p>
			
    <?php if (have_rows('brochures_items')) : ?>
        <?php while (have_rows('brochures_items')) : the_row(); ?>
            <?php 
                $brochure_title = get_sub_field('brochures_item_title'); 
                $brochure_download_url = get_sub_field('brochures_item_download_url'); 
                $brochure_image = get_sub_field('brochures_item_image'); 
            ?>
            <div class="row align-items-center mt-5 border-bottom pb-5">
                <div class="col-md-4">
                    <?php if ($brochure_image) : ?>
                        <img src="<?php echo esc_url($brochure_image['url']); ?>" class="shadow" alt="<?php echo esc_attr($brochure_title); ?>">
                    <?php else : ?>
                        <img src="/wp-content/uploads/2024/08/brochure-img-01b.png" class="shadow" alt="Default Image">
                    <?php endif; ?>
                </div>
                <div class="col-md-5">
                    <h3 class="px-md-5 py-4">
                        <?php echo esc_html($brochure_title ?: 'Get a comprehensive view on our services!'); ?>
                    </h3>
                </div>
                <div class="col-md-3">
                    <?php
                    // Get the current URL
                    $current_url = $_SERVER['REQUEST_URI'];

                    // Check if the URL contains the word "download"
                    if (strpos($current_url, 'download') !== false && $brochure_download_url) {
                        echo '<a href="' . esc_url($brochure_download_url) . '" class="btn btn-primary rounded-pill">Download <i class="bi bi-file-earmark-arrow-down"></i></a>';
                    } else {
                        echo '<a href="https://mailchi.mp/9b7ac6adec18/subscribe" target="_blank" class="btn btn-primary rounded-pill">Subscribe to Download <i class="bi bi-file-earmark-arrow-down"></i></a>';
                    }
                    ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>


<div id="posters" class="resources-tab-content">
    <h2 class="my-3 my-md-4 fw-bold"><?php echo esc_html( get_field('posters_tab_title') ); ?></h2>
			<p>
            <?php echo wp_kses_post ( get_field('posters_tab_text') ); ?>
			</p>
			
    <?php if (have_rows('posters_items')) : ?>
        <?php while (have_rows('posters_items')) : the_row(); ?>
            <?php 
                $poster_title = get_sub_field('posters_item_title'); 
                $poster_download_url = get_sub_field('posters_item_download_url'); 
                $poster_image = get_sub_field('posters_item_image'); 
            ?>
            <div class="row align-items-center mt-5 border-bottom pb-5">
                <div class="col-md-4">
                    <?php if ($poster_image) : ?>
                        <img src="<?php echo esc_url($poster_image['url']); ?>" class="shadow" alt="<?php echo esc_attr($poster_title); ?>">
                    <?php endif; ?>
                </div>
                <div class="col-md-5">
                    <h3 class="px-md-5 py-4">
                        <?php echo esc_html($poster_title ?: 'Press download to view poster.'); ?>
                    </h3>
                </div>
                <div class="col-md-3">
                    <?php
                    // Get the current URL
                    $current_url = $_SERVER['REQUEST_URI'];

                    // Check if the URL contains the word "download"
                    if ($poster_download_url) {
                        echo '<a href="' . esc_url($poster_download_url) . '" download class="btn btn-primary rounded-pill">Download <i class="bi bi-file-earmark-arrow-down"></i></a>';
                    }
                    ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<div id="industry-insights" class="resources-tab-content">
  <div class="om-item">
    <h2 class="my-3 my-md-4 fw-bold">Industry Insights</h2>

    <?php
    $filtered = [];

    if (have_rows('insight_items')) :
      while (have_rows('insight_items')) : the_row();

        $left = trim((string) get_sub_field('left_title'));
        if ($left === '') continue;

        $children = [];

        if (have_rows('right_items')) :
          while (have_rows('right_items')) : the_row();

            $rt = trim((string) get_sub_field('right_title'));
            $ds = trim((string) get_sub_field('description'));
            $lk = trim((string) get_sub_field('link')); // URL field returns string

            if ($rt === '' && $ds === '' && $lk === '') continue;

            $children[] = [
              'title' => $rt,
              'desc'  => $ds,
              'link'  => $lk,
            ];

          endwhile;
        endif;

        if (empty($children)) continue;

        $filtered[] = [
          'left'     => $left,
          'children' => $children,
        ];

      endwhile;
    endif;
<?php echo '<pre style="color:red;">'; print_r($filtered); echo '</pre>'; ?>
    if (!empty($filtered)) :
    ?>
      <div class="custom-table-wrapper mb-4 js-hover-panels">

        <!-- LEFT (Parents) -->
        <div class="custom-table-left">
          <?php foreach ($filtered as $i => $row) : ?>
            <div class="table-item no-link"
                 data-panel="panel-<?php echo (int) $i; ?>"
                 aria-controls="panel-<?php echo (int) $i; ?>">
              <div class="table-link">
                <?php echo esc_html($row['left']); ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- RIGHT (Children) -->
        <div class="custom-table-right">
          <?php foreach ($filtered as $i => $row) : ?>
            <div class="right-panel"
                 id="panel-<?php echo (int) $i; ?>"
                 data-panel="panel-<?php echo (int) $i; ?>">

              <div class="insight-children-wrap">
                <?php foreach ($row['children'] as $child) : ?>

                  <?php if (!empty($child['title']) && !empty($child['link'])) : ?>
                    <a class="insight-chip" href="<?php echo esc_url($child['link']); ?>">
                      <?php echo esc_html($child['title']); ?>
                    </a>
                  <?php elseif (!empty($child['title'])) : ?>
                    <div class="insight-chip" role="text">
                      <?php echo esc_html($child['title']); ?>
                    </div>
                  <?php endif; ?>

                  <?php if (!empty($child['desc'])) : ?>
                    <div class="insight-desc">
                      <?php echo esc_html($child['desc']); ?>
                    </div>
                  <?php endif; ?>

                <?php endforeach; ?>
              </div>

            </div>
          <?php endforeach; ?>
        </div>

      </div>
    <?php endif; ?>

  </div>
</div>




<script>
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".js-hover-panels").forEach(wrapper => {

    const items  = wrapper.querySelectorAll(".custom-table-left .table-item[data-panel]");
    const panels = wrapper.querySelectorAll(".custom-table-right .right-panel[data-panel]");

    const hideAll = () => {
      items.forEach(i => i.classList.remove("is-active"));
      panels.forEach(p => p.classList.remove("is-active"));
    };

    const showPanel = (key) => {
      items.forEach(i => i.classList.toggle("is-active", i.dataset.panel === key));
      panels.forEach(p => p.classList.toggle("is-active", p.dataset.panel === key));
    };

    // 🔥 If only ONE insight → auto expand and stop hover logic
    if (items.length === 1) {
      showPanel(items[0].dataset.panel);
      wrapper.classList.add("single-insight");
      return; // stop here — no hover behavior
    }

    // Normal multi-item behavior
    hideAll();

    items.forEach(item => {
      item.addEventListener("mouseenter", () => showPanel(item.dataset.panel));
      item.addEventListener("focus", () => showPanel(item.dataset.panel));
    });

    wrapper.addEventListener("mouseleave", hideAll);
  });
});
</script>


<script>
        jQuery(document).ready(function ($) {
 // Function to extract id from URL
    function getIdFromUrl(url) {
        var match = url.match(/#(.+)/);
        return match ? match[1] : null;
    }

    // Get the id from the URL
    var url = window.location.href;
    var id = getIdFromUrl(url);

    // If id is not null, execute the code
    if (id === "oligoModificationSeries") {
        $("#oligoModificationSeries").siblings().removeClass('active');
        $("#oligoModificationSeries").addClass('active');
		$("#omeries-breadcrumb").siblings().hide();
        $("#omeries-breadcrumb").show();
        $(".resources-tab:nth-child(2)").siblings().removeClass('active');
        $(".resources-tab:nth-child(2)").addClass('active');
    }
	if (id === "brochures") {
        $("#brochures").siblings().removeClass('active');
        $("#brochures").addClass('active');
	    ////$("#omeries-breadcrumb").siblings().hide();
        ////$("#omeries-breadcrumb").show();
        $(".resources-tab:nth-child(4)").siblings().removeClass('active');
        $(".resources-tab:nth-child(4)").addClass('active');
        // $(".resources-tab:last-child").siblings().removeClass('active');
        // $(".resources-tab:last-child").addClass('active');
    }
    if (id === "posters") {
        $("#posters").siblings().removeClass('active');
        $("#posters").addClass('active');
        $(".resources-tab:last-child").siblings().removeClass('active');
        $(".resources-tab:last-child").addClass('active');
    }

if (id === "industry-insights") {
  $("#industry-insights").siblings().removeClass('active');
  $("#industry-insights").addClass('active');
	//	$("#omeries-breadcrumb").siblings().hide();
       // $("#omeries-breadcrumb").show();
       $(".resources-tab:nth-child(3)").siblings().removeClass('active');
       $(".resources-tab:nth-child(3)").addClass('active');
    }
            $(".resources-tab").click(function () {
                var gettargettabid = $(this).data("target-tabid");
                var getbreadcrumbid = $(this).data("target-breadcrumbid"); 
                $(gettargettabid).siblings().removeClass('active');
                $(gettargettabid).addClass('active');
                $(getbreadcrumbid).siblings().hide();
                $(getbreadcrumbid).show();
                $(this).siblings().removeClass('active');
                $(this).addClass('active');
				 // Extract the current URL
    var currentURL = window.location.href;
    
    // Check if there's already an anchor/id in the URL
    var anchorIndex = currentURL.indexOf("#");
    var newURL = currentURL;
    
    if (anchorIndex !== -1) {
        // Remove existing anchor/id
        newURL = currentURL.substring(0, anchorIndex);
    }
    
    // Get the id from the clicked tab
    var tabId = $(this).data("target-tabid");
    
    // Append the id to the new URL
    newURL += "#" + tabId.substring(1); // Removing the '#' from the id
    
    // Update the URL
    window.history.replaceState(null, null, newURL);
            });

              $(".resources-post-subtitle").hover(
        function () {
          // Add the 'hovered' class only to siblings of the hovered element
          $(this).siblings(".resources-post-subtitle").addClass("nothovered");
        },
        function () {
          // Remove the 'hovered' class from siblings when hover ends
          $(this).siblings(".resources-post-subtitle").removeClass("nothovered");
        }
      );
          
        });
	jQuery(document).ready(function($) {
    // Mouseover on first-level list items
   

    $('ul.oms-column-level-1 > li').on('mouseover', function() {
  $(this).addClass('active');
  $(this).siblings().removeClass('active');

  // show this submenu
  $(this).children('ul.oms-column-level-2').addClass('is-open').removeClass('is-closed');

  // hide sibling submenus
  $(this).siblings().find('ul.oms-column-level-2').addClass('is-closed').removeClass('is-open');

    });
    $('ul.oms-column-level-2 > li').on('mouseover', function() {
		$(this).addClass('active');
		$(this).siblings().removeClass('active');
        // Add class to the hovered item's child ul.level-02
        $(this).children('ul.oms-column-level-3').addClass('d-lg-block').removeClass('d-lg-none');
        
        // Add class to siblings' ul.level-02
        $(this).siblings().find('ul.oms-column-level-3').addClass('d-lg-none').removeClass('d-lg-block');
    });
    $('ul.oms-column-level-3 > li').on('mouseover', function() {
		$(this).addClass('active');
		$(this).siblings().removeClass('active');
        // Add class to the hovered item's child ul.level-02
        $(this).children('ul.oms-column-level-4').addClass('d-lg-block').removeClass('d-lg-none');
        
        // Add class to siblings' ul.level-02
        $(this).siblings().find('ul.oms-column-level-4').addClass('d-lg-none').removeClass('d-lg-block');
    });
    $('ul.oms-column-level-4 > li').on('mouseover', function() {
		$(this).addClass('active');
		$(this).siblings().removeClass('active');
        // Add class to the hovered item's child ul.level-02
        $(this).children('ul.oms-column-level-5').addClass('d-lg-block').removeClass('d-lg-none');
        
        // Add class to siblings' ul.level-02
        $(this).siblings().find('ul.oms-column-level-5').addClass('d-lg-none').removeClass('d-lg-block');
    });
    $('ul.oms-level-05 > li').on('mouseover', function() {
		$(this).addClass('active');
		$(this).siblings().removeClass('active');
    });

});

    </script>
