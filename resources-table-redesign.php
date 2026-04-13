<?php
/**
 * Template Name: Resource Warehouse Custom
 * Description: Sidebar tree + searchable/filterable resource table (CPT + Taxonomy + ACF).
 */

get_header();
define('RW_TAX', 'rw_category');
define('RW_CPT', 'rw_resource');       

// Gate: allow downloads only when URL contains ?download=1 (or any "download" keyword)
function rw_downloads_allowed() {
  // Example: /resources/?download=1#brochures
  return (isset($_GET['download']) && $_GET['download'] == '1');
}

function rw_subscribe_url() {
  return 'https://synoligo.com/subscribe-to-download/';
}
/**
 * Helpers
 */
function rw_get_descendant_terms_flat($parent_id) {
  $out = [];
  $children = rw_get_child_terms((int) $parent_id);

  foreach ($children as $child) {
    $out[] = $child;
    $out = array_merge($out, rw_get_descendant_terms_flat((int) $child->term_id));
  }

  return $out;
}
function rw_get_top_terms() {
  $terms = get_terms([
    'taxonomy' => RW_TAX,
    'parent' => 0,
    'hide_empty' => false,
  ]);

  if (is_wp_error($terms) || empty($terms)) {
    return [];
  }

  return rw_sort_terms_newest_first($terms);
}
function rw_get_display_date_for_post($post_id, $preferred_term_id = 0) {
  $post_id = (int) $post_id;
  return rw_get_formatted_post_date($post_id);
}
function rw_get_child_terms($parent_id) {
  $terms = get_terms([
    'taxonomy' => RW_TAX,
    'parent' => (int) $parent_id,
    'hide_empty' => false,
  ]);
  return (!is_wp_error($terms) && !empty($terms)) ? $terms : [];
}

function rw_get_resource_posts_for_term($term_id) {
  return new WP_Query([
    'post_type' => RW_CPT,
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'order' => 'ASC',
    'tax_query' => [
      [
        'taxonomy' => RW_TAX,
        'field' => 'term_id',
        'terms' => (int) $term_id,
      ]
    ],
  ]);
}

function rw_get_resource_posts_for_term_direct($term_id) {
  return new WP_Query([
    'post_type' => RW_CPT,
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'order' => 'ASC',
    'tax_query' => [
      [
        'taxonomy' => RW_TAX,
        'field' => 'term_id',
        'terms' => (int) $term_id,
        'include_children' => false,
      ]
    ],
  ]);
}

function rw_term_tree_has_any_posts($term_id) {
  $q = new WP_Query([
    'post_type' => RW_CPT,
    'post_status' => 'publish',
    'posts_per_page' => 1,
    'tax_query' => [
      [
        'taxonomy' => RW_TAX,
        'field' => 'term_id',
        'terms' => (int) $term_id,
        'include_children' => true,
      ]
    ],
  ]);
  $has = $q->have_posts();
  wp_reset_postdata();
  return $has;
}
function rw_hide_post_rows_for_term($term_name) {
  $terms_to_hide_posts_under = [
    'oligo modification by property',
    'oligo modification by application',
    'oligo purity',
    'industry insights',
    'manufacturing',
  ];

  return in_array(strtolower(trim((string) $term_name)), $terms_to_hide_posts_under, true);
}
function rw_indent_class_for_depth($depth) {
  $d = (int) $depth;
  if ($d <= 0) return '';
  if ($d > 4) $d = 4;
  return 'rw-indent-' . $d;
}
function rw_should_show_term_without_link($term_name) {
  $allowed = [
    'oligo modification by property',
    'oligo modification by application',
    'oligo purity',
    'industry insights',
    'manufacturing',
  ];

  return in_array(strtolower(trim((string) $term_name)), $allowed, true);
}
function rw_clean_text($text) {
  $text = html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
  $text = wp_strip_all_tags($text);
  return trim($text);
}
function rw_post_has_visible_term($post_id) {
  $terms = get_the_terms($post_id, RW_TAX);

  if (is_wp_error($terms) || empty($terms)) {
    return false;
  }

  foreach ($terms as $term) {
    $term_id = (int) $term->term_id;

    $redirect_url = rw_get_term_redirect_url($term_id);
    $show_without_link = rw_should_show_term_without_link($term->name);
    $term_date = rw_get_formatted_term_date($term_id);
    $post_date = rw_get_formatted_post_date($post_id);

    $term_is_visible_in_ui = (!empty($redirect_url) || $show_without_link);
    $has_any_date = (!empty($post_date) || !empty($term_date));

    if ($term_is_visible_in_ui && $has_any_date) {
      return true;
    }
  }

  return false;
}

function rw_count_visible_clickable_items_for_top_term($top_term_id) {
  $top_term_id = (int) $top_term_id;

  if ($top_term_id <= 0) {
    return 0;
  }

  $count = 0;
  $seen_terms = [];
  $seen_posts = [];

  $walk = function($term_id) use (&$walk, &$count, &$seen_terms, &$seen_posts, $top_term_id) {
    $term_id = (int) $term_id;

    if ($term_id <= 0 || isset($seen_terms[$term_id])) {
      return;
    }

    $seen_terms[$term_id] = true;

    $term = get_term($term_id, RW_TAX);
    if (!$term || is_wp_error($term)) {
      return;
    }

    $children = rw_get_child_terms($term_id);
    $redirect_url = rw_get_term_redirect_url($term_id);
    $show_without_link = rw_should_show_term_without_link($term->name);
    $normalized_term_name = strtolower(trim(wp_strip_all_tags((string) $term->name)));

    /*
      Match rw_render_term_rows_recursive():

      - count clickable term rows (terms with redirect_url)
      - do NOT count subheader-only rows (show_without_link)
    */
    if (!empty($redirect_url) && !$show_without_link) {
      $count++;
    }

    /*
      Match rw_render_posts_for_term_direct():

      - posts only render for terms that have redirect_url
      - avoid duplicates per top section
      - skip post whose title exactly matches current term name
    */
    if (!empty($redirect_url)) {
      $posts_q = rw_get_resource_posts_for_term_direct($term_id);

      if ($posts_q->have_posts()) {
        while ($posts_q->have_posts()) {
          $posts_q->the_post();

          $pid = get_the_ID();

          if (isset($seen_posts[$pid])) {
            continue;
          }

          $title = rw_clean_text(get_the_title($pid));
          $normalized_title = strtolower(trim($title));

          if ($normalized_term_name !== '' && $normalized_title === $normalized_term_name) {
            continue;
          }

          $seen_posts[$pid] = true;
          $count++;
        }

        wp_reset_postdata();
      }
    }

    if (!empty($children)) {
      foreach ($children as $child_term) {
        $walk($child_term->term_id);
      }
    }
  };

  $walk($top_term_id);

  return $count;
}

function rw_collect_posts_for_term_direct($term_id, $top_id, $depth = 0, $current_term_name = '', &$seen_posts_by_top = []) {
  $rows = [];
  $term = get_term((int) $term_id, RW_TAX);

  if (!$term || is_wp_error($term)) {
    error_log('RW DEBUG: invalid term for rw_collect_posts_for_term_direct term_id=' . print_r($term_id, true));
    return $rows;
  }

  $term_redirect_url = rw_get_term_redirect_url($term_id);
  $show_without_link = rw_should_show_term_without_link($term->name);

  error_log('RW DEBUG: checking term ' . $term->name . ' | term_id=' . $term_id . ' | top_id=' . $top_id . ' | redirect=' . $term_redirect_url . ' | show_without_link=' . ($show_without_link ? 'yes' : 'no'));

$posts_q = rw_get_resource_posts_for_term($term_id);
  error_log('RW DEBUG: query result for term "' . $term->name . '" (' . $term_id . ') => found_posts=' . (int) $posts_q->found_posts . ' | post_count=' . (int) $posts_q->post_count);

  if (!$posts_q->have_posts()) {
    return $rows;
  }

  $top_id = (int) $top_id;

  if (!isset($seen_posts_by_top[$top_id])) {
    $seen_posts_by_top[$top_id] = [];
  }

  $normalized_term_name = strtolower(trim(wp_strip_all_tags((string) $current_term_name)));
  $indent_class = rw_indent_class_for_depth($depth + 1);

  while ($posts_q->have_posts()) {
    $posts_q->the_post();

    $pid = get_the_ID();
    $title = rw_clean_text(get_the_title($pid));
    $normalized_title = strtolower(trim($title));

    error_log('RW DEBUG: found post "' . $title . '" | pid=' . $pid . ' | term=' . $term->name);

    if (isset($seen_posts_by_top[$top_id][$pid])) {
      error_log('RW DEBUG: skipped duplicate pid=' . $pid);
      continue;
    }

    if ($normalized_term_name !== '' && $normalized_title === $normalized_term_name) {
      error_log('RW DEBUG: skipped exact title/term match pid=' . $pid . ' | title=' . $title . ' | current_term_name=' . $current_term_name);
      continue;
    }

    $url = get_field('rw_link_url', $pid);
    if (!$url) {
      $url = get_permalink($pid);
    }

    $date_posted_display = rw_get_display_date_for_post($pid, $term_id);
    $date_ts = rw_date_to_timestamp($date_posted_display);

    ob_start();
    echo '<tr class="rw-article-row" '
      . 'data-rw-top-term="' . esc_attr((int) $top_id) . '" '
      . 'data-rw-term="' . esc_attr((int) $term_id) . '">';

    echo '<td class="' . esc_attr($indent_class) . '">';
    echo '<a class="rw-article-link" href="' . esc_url($url) . '" target="_blank" rel="noopener">';
    echo '<span class="rw-article-title">' . esc_html($title) . '</span>';

    if (!empty($date_posted_display)) {
      echo '<span class="rw-article-date">' . esc_html($date_posted_display) . '</span>';
    }

    echo '</a>';
    echo '</td>';
    echo '</tr>';
    $html = ob_get_clean();

    $seen_posts_by_top[$top_id][$pid] = true;

    $rows[] = [
      'html' => $html,
      'date_ts' => $date_ts,
      'sort_title' => $title,
    ];
  }

  wp_reset_postdata();

  error_log('RW DEBUG: returning rows for term "' . $term->name . '" => ' . count($rows));

  return $rows;
}

function rw_collect_term_blocks_recursive($term, $top_id, $depth = 0, &$seen_terms = [], &$seen_posts_by_top = []) {
  $blocks = [];
  $term_id = (int) $term->term_id;

  if (isset($seen_terms[$term_id])) {
    return $blocks;
  }
  $seen_terms[$term_id] = true;

  $children = rw_get_child_terms($term_id);
  $has_kids = !empty($children);

  $indent_parent = rw_indent_class_for_depth($depth);
  $redirect_url = rw_get_term_redirect_url($term_id);
  $show_without_link = rw_should_show_term_without_link($term->name);
$is_subheader_term = $show_without_link;

$top_term_obj = get_term((int) $top_id, RW_TAX);
$top_term_name = ($top_term_obj && !is_wp_error($top_term_obj))
  ? strtolower(trim((string) $top_term_obj->name))
  : '';

$current_term_name = strtolower(trim((string) $term->name));

$is_duplicate_of_top_heading = (
  $is_subheader_term &&
  $top_term_name !== '' &&
  $current_term_name === $top_term_name
);
  /*
    If this term itself should not render as a row, just recurse into children
    and return their blocks.
  */
  if (empty($redirect_url) && !$show_without_link) {
    if ($has_kids) {
      foreach ($children as $child_term) {
        $blocks = array_merge(
          $blocks,
          rw_collect_term_blocks_recursive($child_term, $top_id, $depth + 1, $seen_terms, $seen_posts_by_top)
        );
      }
    }
    return $blocks;
  }

  $toggle_key = 'term-' . $term_id;
  $term_date_display = rw_get_formatted_term_date($term_id);
  $term_date_ts = rw_date_to_timestamp($term_date_display);

 $term_html = '';

if (!$is_duplicate_of_top_heading) {
  ob_start();
  echo '<tr class="rw-parent-row'
    . (!empty($redirect_url) ? '' : ' rw-parent-row-no-link')
    . ($is_subheader_term ? ' rw-subheader-row' : '')
    . '" '
    . 'data-toggle="' . esc_attr($toggle_key) . '" '
    . 'data-rw-top-term="' . esc_attr((int) $top_id) . '" '
    . 'data-rw-term="' . esc_attr($term_id) . '">';

  echo '<td class="' . esc_attr($indent_parent) . '">';

  if (!empty($redirect_url)) {
    echo '<a class="rw-item-link' . ($is_subheader_term ? ' rw-subheader-link' : '') . '" href="' . esc_url($redirect_url) . '" target="_self" rel="noopener">';
    echo '<span class="rw-item-title">' . esc_html($term->name) . '</span>';

    if (!empty($term_date_display)) {
      echo '<span class="rw-item-date">' . esc_html($term_date_display) . '</span>';
    }

    echo '</a>';
  } else {
    echo '<div class="rw-item-label' . ($is_subheader_term ? ' rw-subheader-label' : '') . '">';
    echo '<span class="rw-item-title">' . esc_html($term->name) . '</span>';

    if (!empty($term_date_display)) {
      echo '<span class="rw-item-date">' . esc_html($term_date_display) . '</span>';
    }

    echo '</div>';
  }

  echo '</td></tr>';
  $term_html = ob_get_clean();
}

  $direct_post_rows = rw_collect_posts_for_term_direct($term_id, $top_id, $depth, $term->name, $seen_posts_by_top);

  $child_blocks = [];
  if ($has_kids) {
    foreach ($children as $child_term) {
      $child_blocks = array_merge(
        $child_blocks,
        rw_collect_term_blocks_recursive($child_term, $top_id, $depth + 1, $seen_terms, $seen_posts_by_top)
      );
    }
  }

  /*
    Sort direct posts within this term by date
  */
  $direct_post_rows = rw_sort_renderable_rows_newest_first($direct_post_rows);

  /*
    Sort child blocks by newest content inside each block
  */
  usort($child_blocks, function ($a, $b) {
    $a_ts = (int) ($a['date_ts'] ?? 0);
    $b_ts = (int) ($b['date_ts'] ?? 0);

    if ($a_ts === $b_ts) {
      return strcasecmp((string) ($a['sort_title'] ?? ''), (string) ($b['sort_title'] ?? ''));
    }

    return $b_ts <=> $a_ts;
  });

$all_html_rows = [];

if ($term_html !== '') {
  $all_html_rows[] = $term_html;
}

  $max_ts = $term_date_ts;

  foreach ($direct_post_rows as $row) {
    $all_html_rows[] = $row['html'];
    $row_ts = (int) ($row['date_ts'] ?? 0);
    if ($row_ts > $max_ts) {
      $max_ts = $row_ts;
    }
  }

  foreach ($child_blocks as $block) {
    foreach ($block['rows'] as $row_html) {
      $all_html_rows[] = $row_html;
    }

    $child_ts = (int) ($block['date_ts'] ?? 0);
    if ($child_ts > $max_ts) {
      $max_ts = $child_ts;
    }
  }

  $blocks[] = [
    'rows' => $all_html_rows,
    'date_ts' => $max_ts,
    'sort_title' => (string) $term->name,
  ];

  return $blocks;
}

function rw_sort_renderable_rows_newest_first($rows) {
  if (empty($rows) || !is_array($rows)) {
    return [];
  }

  usort($rows, function ($a, $b) {
    $a_ts = (int) ($a['date_ts'] ?? 0);
    $b_ts = (int) ($b['date_ts'] ?? 0);

    if ($a_ts === $b_ts) {
      return strcasecmp((string) ($a['sort_title'] ?? ''), (string) ($b['sort_title'] ?? ''));
    }

    return $b_ts <=> $a_ts;
  });

  return $rows;
}

function rw_get_formatted_term_date($term_id) {
  $term_id = (int) $term_id;

  $date_posted_raw = get_field('date_posted', 'rw_category_' . $term_id);

  if (!empty($date_posted_raw)) {
    $date_posted_raw = trim((string) $date_posted_raw);

    $formats = ['Ymd', 'Y-m-d', 'm/d/Y', 'n/j/Y', 'F j, Y'];

    foreach ($formats as $format) {
      $dt = DateTime::createFromFormat($format, $date_posted_raw);
      if ($dt instanceof DateTime) {
        return $dt->format('n/j/Y');
      }
    }

    $timestamp = strtotime($date_posted_raw);
    if ($timestamp) {
      return date('n/j/Y', $timestamp);
    }
  }

  return '';
}

function rw_date_to_timestamp($date_string) {
  $date_string = trim((string) $date_string);

  if ($date_string === '') {
    return 0;
  }

  $formats = ['n/j/Y', 'F j, Y', 'Y-m-d', 'Ymd', 'm/d/Y'];

  foreach ($formats as $format) {
    $dt = DateTime::createFromFormat($format, $date_string);
    if ($dt instanceof DateTime) {
      return (int) $dt->getTimestamp();
    }
  }

  $ts = strtotime($date_string);
  return $ts ? (int) $ts : 0;
}

function rw_sort_terms_newest_first($terms) {
  if (empty($terms) || !is_array($terms)) {
    return [];
  }

  usort($terms, function ($a, $b) {
    $a_name = strtolower(trim((string) $a->name));
    $b_name = strtolower(trim((string) $b->name));
    $a_slug = strtolower(trim((string) $a->slug));
    $b_slug = strtolower(trim((string) $b->slug));

    $a_is_scientific = ($a_name === 'scientific articles' || $a_slug === 'scientific-articles');
    $b_is_scientific = ($b_name === 'scientific articles' || $b_slug === 'scientific-articles');

    $a_is_industry = ($a_name === 'industry insights' || $a_slug === 'industry-insights');
    $b_is_industry = ($b_name === 'industry insights' || $b_slug === 'industry-insights');

    $a_is_purity = ($a_name === 'oligo purity' || $a_slug === 'oligo-purity');
    $b_is_purity = ($b_name === 'oligo purity' || $b_slug === 'oligo-purity');

    // Force Scientific Articles before Industry Insights
    if ($a_is_scientific && !$b_is_scientific) return -1;
    if (!$a_is_scientific && $b_is_scientific) return 1;

    if ($a_is_industry && !$b_is_industry) return 1;
    if (!$a_is_industry && $b_is_industry) return -1;

    // Force Oligo Purity to bottom
    if ($a_is_purity && !$b_is_purity) return 1;
    if (!$a_is_purity && $b_is_purity) return -1;

    $a_ts = rw_get_term_sort_timestamp($a->term_id);
    $b_ts = rw_get_term_sort_timestamp($b->term_id);

    if ($a_ts === $b_ts) {
      return strcasecmp((string) $a->name, (string) $b->name);
    }

    return $b_ts <=> $a_ts;
  });

  return $terms;
}
function rw_get_term_sort_timestamp($term_id) {
  return rw_date_to_timestamp(rw_get_formatted_term_date($term_id));
}
function rw_render_posts_for_term_direct($term_id, $top_id, $depth = 0, $current_term_name = '', &$seen_posts_by_top = []) {
  $term = get_term((int) $term_id, RW_TAX);

  if (!$term || is_wp_error($term)) {
    return;
  }

  $term_redirect_url = rw_get_term_redirect_url($term_id);
  $show_without_link = rw_should_show_term_without_link($term->name);

  // Allow posts under linked terms OR subheader-only terms
  if (empty($term_redirect_url) && !$show_without_link) {
    return;
  }

  $posts_q = rw_get_resource_posts_for_term_direct($term_id);

  if (!$posts_q->have_posts()) {
    return;
  }

  $top_id = (int) $top_id;

  if (!isset($seen_posts_by_top[$top_id])) {
    $seen_posts_by_top[$top_id] = [];
  }

  $normalized_term_name = strtolower(trim(wp_strip_all_tags((string) $current_term_name)));

  $posts_to_render = [];

  while ($posts_q->have_posts()) : $posts_q->the_post();
    $pid = get_the_ID();
    $title = rw_clean_text(get_the_title($pid));
    $normalized_title = strtolower(trim($title));

    if (isset($seen_posts_by_top[$top_id][$pid])) {
      continue;
    }

    if ($normalized_term_name !== '' && $normalized_title === $normalized_term_name) {
      continue;
    }

    $url = get_field('rw_link_url', $pid);
    if (!$url) {
      $url = get_permalink($pid);
    }

    $date_posted_display = rw_get_display_date_for_post($pid, $term_id);
    $date_ts = $date_posted_display ? strtotime($date_posted_display) : 0;

    $posts_to_render[] = [
      'pid' => $pid,
      'title' => $title,
      'url' => $url,
      'date_posted_display' => $date_posted_display,
      'date_ts' => $date_ts,
    ];
  endwhile;

  wp_reset_postdata();

  usort($posts_to_render, function ($a, $b) {
    if ($a['date_ts'] === $b['date_ts']) {
      return strcasecmp($a['title'], $b['title']);
    }
    return $b['date_ts'] <=> $a['date_ts'];
  });

  $indent_class = rw_indent_class_for_depth($depth + 1);

  foreach ($posts_to_render as $item) {
    $pid = (int) $item['pid'];

    if (isset($seen_posts_by_top[$top_id][$pid])) {
      continue;
    }

    $seen_posts_by_top[$top_id][$pid] = true;

    echo '<tr class="rw-article-row" '
      . 'data-rw-top-term="' . esc_attr((int) $top_id) . '" '
      . 'data-rw-term="' . esc_attr((int) $term_id) . '">';

    echo '<td class="' . esc_attr($indent_class) . '">';
    echo '<a class="rw-article-link" href="' . esc_url($item['url']) . '" target="_blank" rel="noopener">';
    echo '<span class="rw-article-title">' . esc_html($item['title']) . '</span>';

    if (!empty($item['date_posted_display'])) {
      echo '<span class="rw-article-date">' . esc_html($item['date_posted_display']) . '</span>';
    }

    echo '</a>';
    echo '</td>';
    echo '</tr>';
  }
}

function rw_get_formatted_post_date($post_id) {
  $post_id = (int) $post_id;

  $date_posted_raw = get_field('date_posted', $post_id);

  if (!empty($date_posted_raw)) {
    $date_posted_raw = trim((string) $date_posted_raw);

    $formats = ['Ymd', 'Y-m-d', 'm/d/Y', 'n/j/Y', 'F j, Y'];

    foreach ($formats as $format) {
      $dt = DateTime::createFromFormat($format, $date_posted_raw);
      if ($dt instanceof DateTime) {
        return $dt->format('n/j/Y');
      }
    }

    $timestamp = strtotime($date_posted_raw);
    if ($timestamp) {
      return date('n/j/Y', $timestamp);
    }
  }

  return '';
}


$top_terms = rw_get_top_terms();

$scientific_articles_term = get_term_by('name', 'Scientific Articles', RW_TAX);
$default_top_id = $scientific_articles_term
  ? (int) $scientific_articles_term->term_id
  : (!empty($top_terms) ? (int) $top_terms[0]->term_id : 0);
?>

<div class="resource-warehouse resources-redesign-scope" id="resourceWarehouse">


<div class="rw-intro-wrap">
  <div class="rw-intro-card">
<h1 class="rw-intro-eyebrow">Resources</h1>
   <p class="rw-intro-text">
Welcome to Synoligo’s resources page! As a leading Contract Research and Development Organization specializing in custom oligo synthesis and modification, we are excited to share our expertise and insights with you. At Synoligo, we are committed to delivering top-quality oligos and serving as trusted partners for our clients. Our blog series aims to demystify the world of oligonucleotides and modifications, offering valuable knowledge to both seasoned researchers and newcomers alike.
</p>


  </div>
</div>
<div class="bg-primary py-3 px-4 text-white">
  <b>READ OUR LATEST BLOG POST:</b>
<?php
$latest_resource = null;
$latest_resource_ts = 0;

$all_terms = get_terms([
    'taxonomy'   => RW_TAX,
    'hide_empty' => false,
]);

if (!is_wp_error($all_terms) && !empty($all_terms)) {
    foreach ($all_terms as $term) {
        $term_id = (int) $term->term_id;
        $term_name = rw_clean_text($term->name);
        $term_url = rw_get_term_redirect_url($term_id);
        $term_date_string = rw_get_formatted_term_date($term_id);
        $ts = !empty($term_date_string) ? strtotime($term_date_string) : 0;

        if (empty($term_url) || empty($ts)) {
            continue;
        }

        if ($ts > $latest_resource_ts) {
            $latest_resource_ts = $ts;
            $latest_resource = [
                'title' => $term_name,
                'url'   => $term_url,
            ];
        }
    }
}

if (!empty($latest_resource)) {
    echo '<a class="text-white" href="' . esc_url($latest_resource['url']) . '"><b>' . esc_html($latest_resource['title']) . '</b></a>';
} else {
    echo 'No posts found';
}
?>
</div>
<div class="rw-layout">
  <!-- LEFT SIDEBAR -->
  <aside class="rw-sidebar" aria-label="Browse resources sidebar">

<?php
function rw_get_term_redirect_url($term_id) {
  $url = get_field('redirect_url', 'rw_category_' . (int) $term_id);
  $url = is_string($url) ? trim($url) : '';
  return $url ? $url : '';
}



function rw_render_term_tree($parent_id = 0, $level = 0, $top_id = 0) {
  $terms = get_terms([
  'taxonomy' => RW_TAX,
  'parent' => (int) $parent_id,
  'hide_empty' => false,
  'orderby' => 'term_order',
  'order' => 'ASC',
]);

  if (is_wp_error($terms) || empty($terms)) {
    if ($level === 0) {
      echo '<ul class="rw-tree level-0" id="rwTree"><li class="rw-leaf"><em>No Resource Categories found.</em></li></ul>';
    }
    return;
  }

  echo '<ul class="rw-tree level-0" id="rwTree">';

  foreach ($terms as $term) {
    $term_id = (int) $term->term_id;
    $redirect_url = rw_get_term_redirect_url($term_id);

    echo '<li class="rw-leaf">';

    if ($redirect_url) {
      echo '<a class="rw-leaf-link" href="' . esc_url($redirect_url) . '" target="_self" rel="noopener" '
        . 'data-rw-level="0" '
        . 'data-rw-top-term="' . esc_attr($term_id) . '" '
        . 'data-rw-term="' . esc_attr($term_id) . '">';
      echo esc_html($term->name);
      echo '</a>';
    } else {
      echo '<button class="rw-leaf-btn" type="button" '
        . 'data-rw-level="0" '
        . 'data-rw-top-term="' . esc_attr($term_id) . '" '
        . 'data-rw-term="' . esc_attr($term_id) . '">';
      echo esc_html($term->name);
      echo '</button>';
    }

    echo '</li>';
  }

  echo '</ul>';
}
?>
<div class="rw-sidebar-card rw-search-card">
  <div class="rw-search-row">
    <div class="rw-search-title">Search Resources</div>

    <div class="rw-search-input-wrap">
      <input
        id="rwSearchInput"
        class="rw-search-input"
        type="search"
        placeholder="Search keyword, title, etc."
        autocomplete="off"
        aria-label="Search resources"
      />
      <button class="rw-search-clear" type="button" id="rwSearchClear" aria-label="Clear search">×</button>
    </div>

    <button class="rw-search-btn" type="button" data-rw-action="runSearch">Search</button>

    <button class="rw-browse-all-btn" type="button" id="rwBrowseAllBtn">
      Browse All
    </button>

    <div id="rwSearchStatus" class="rw-search-status" aria-live="polite"></div>
  </div>
</div>

<div id="rwMobileSearchResults" class="rw-mobile-search-results"></div>

<div class="rw-sidebar-card">
  <?php rw_render_term_tree(0, 0, 0); ?>
</div>

    </aside>

    <!-- RIGHT MAIN -->
<main class="rw-main" aria-label="Latest additions list">
  <div class="rw-main-card">

    <div id="rwSearchResults" class="rw-search-results"></div>

    <div id="rwBrowseAllOutside" class="rw-table-wrap rw-browse-all-outside" hidden>
      <table class="rw-table rw-browse-all-table">
        <tbody id="rwBrowseAllBody"></tbody>
      </table>
    </div>

<?php
$brochure_term = get_term_by('slug', 'brochures', RW_TAX);
$RW_BROCHURES_TOP_ID = $brochure_term ? (int) $brochure_term->term_id : 0;
$oligo_series_term = get_term_by('slug', 'oligo-modification-series', RW_TAX);
$RW_OLIGO_SERIES_TOP_ID = $oligo_series_term ? (int) $oligo_series_term->term_id : 0;
$poster_term = get_term_by('slug', 'posters', RW_TAX);
$RW_POSTERS_TOP_ID = $poster_term ? (int) $poster_term->term_id : 0;

$downloads_allowed = rw_downloads_allowed();
$rw_brochures_search = [];
$rw_posters_search = [];
$rw_all_articles_search = [];
?>

<div id="rwBrochuresPanel"
     class="rw-special-panel"
     style="display:none;"
     data-rw-top-term="<?php echo esc_attr((int)$RW_BROCHURES_TOP_ID); ?>">

<div class="rw-section-title-wrap rw-special-section-title-wrap">
  <h3 class="rw-section-title rw-special-panel-title">
    <?php echo esc_html(get_field('brochures_tab_title') ?: 'Brochures'); ?>
  </h3>
</div>

  <?php if ($txt = get_field('brochures_tab_text')) : ?>
  <?php endif; ?>

  <?php if (have_rows('brochures_items')) : ?>
    <?php while (have_rows('brochures_items')) : the_row();
      $title = (string) get_sub_field('brochures_item_title');
      $download_url = (string) get_sub_field('brochures_item_download_url');
      $img = get_sub_field('brochures_item_image');
    ?>
    <?php
      $img_url = (is_array($img) && !empty($img['url'])) ? (string) $img['url'] : '';
      $href = ($downloads_allowed && !empty($download_url)) ? $download_url : rw_subscribe_url();

      $rw_brochures_search[] = [
        'type' => 'brochures',
        'section' => 'Brochures',
        'title' => $title,
        'href' => $href,
        'img' => $img_url,
        'date_posted' => '',
      ];
    ?>

    <div class="rw-special-item">
      <div class="rw-special-media">
        <?php if (!empty($img['url'])) : ?>
          <img
            src="<?php echo esc_url($img['url']); ?>"
            alt="<?php echo esc_attr($title); ?>"
          >
        <?php endif; ?>
      </div>

      <div class="rw-special-body">
      <h4 class="rw-special-title">
  <?php echo esc_html($title); ?>
</h4>
      </div>

      <div class="rw-special-action">
        <?php if ($downloads_allowed && !empty($download_url)) : ?>
          <a class="rw-mini-action"
             href="<?php echo esc_url($download_url); ?>"
             target="_blank"
             rel="noopener">
            Download
          </a>
        <?php else : ?>
          <a class="rw-mini-action"
             href="<?php echo esc_url(rw_subscribe_url()); ?>"
             target="_blank"
             rel="noopener">
            Subscribe to Download
          </a>
        <?php endif; ?>
      </div>
    </div>

    <?php endwhile; ?>
  <?php else : ?>
    <p><em>No brochures found.</em></p>
  <?php endif; ?>

</div>

<div id="rwPostersPanel"
     class="rw-special-panel"
     style="display:none;"
     data-rw-top-term="<?php echo esc_attr((int)$RW_POSTERS_TOP_ID); ?>">

<div class="rw-section-title-wrap rw-special-section-title-wrap">
  <h3 class="rw-section-title rw-special-panel-title">
    <?php echo esc_html(get_field('posters_tab_title') ?: 'Posters'); ?>
  </h3>
</div>

  <?php if ($txt = get_field('posters_tab_text')) : ?>
    <p><?php echo wp_kses_post($txt); ?></p>
  <?php endif; ?>

  <?php if (have_rows('posters_items')) : ?>
    <?php while (have_rows('posters_items')) : the_row();
      $title = (string) get_sub_field('posters_item_title');
      $download_url = (string) get_sub_field('posters_item_download_url');
      $img = get_sub_field('posters_item_image');
    ?>
    <?php
      $img_url = (is_array($img) && !empty($img['url'])) ? (string) $img['url'] : '';
      $href = ($downloads_allowed && !empty($download_url)) ? $download_url : rw_subscribe_url();
  $rw_posters_search[] = [
  'type' => 'posters',
  'section' => 'Posters',
  'title' => $title,
  'href' => $href,
  'img' => $img_url,
  'date_posted' => '',
];
    ?>

     <div class="rw-special-item">
  <div class="rw-special-media">
    <?php if (!empty($img['url'])) : ?>
      <img
        src="<?php echo esc_url($img['url']); ?>"
        alt="<?php echo esc_attr($title); ?>"
      >
    <?php endif; ?>
  </div>

  <div class="rw-special-body">
    <div class="rw-special-title">
      <?php echo esc_html($title); ?>
    </div>
  </div>

  <div class="rw-special-action">
    <?php if ($downloads_allowed && !empty($download_url)) : ?>
      <a class="rw-mini-action"
         href="<?php echo esc_url($download_url); ?>"
         target="_blank"
         rel="noopener">
        Download
      </a>
    <?php else : ?>
      <a class="rw-mini-action"
         href="<?php echo esc_url(rw_subscribe_url()); ?>"
         target="_blank"
         rel="noopener">
        Subscribe to Download
      </a>
    <?php endif; ?>
  </div>
</div>
    <?php endwhile; ?>
  <?php else : ?>
    <p><em>No posters found.</em></p>
  <?php endif; ?>

</div>


<?php
$rw_all_articles_search = [];
$rw_seen_search_posts = [];

$top_terms = rw_get_top_terms();

foreach ($top_terms as $top_term) {
  $top_term_id = (int) $top_term->term_id;

  $descendants = rw_get_descendant_terms_flat($top_term_id);

  if (empty($descendants)) {
    $descendants = [$top_term];
  }

  foreach ($descendants as $child) {
    $child_id = (int) $child->term_id;

    $posts_q = rw_get_resource_posts_for_term_direct($child_id);

    if (!$posts_q->have_posts()) {
      wp_reset_postdata();
      continue;
    }

    while ($posts_q->have_posts()) {
      $posts_q->the_post();

      $pid = get_the_ID();

      if (isset($rw_seen_search_posts[$pid])) {
        continue;
      }

      $title = rw_clean_text(get_the_title($pid));
      $normalized_title = strtolower(trim($title));
      $normalized_child_name = strtolower(trim((string) $child->name));

      if ($normalized_child_name !== '' && $normalized_title === $normalized_child_name) {
        continue;
      }

      $url = get_field('rw_link_url', $pid);
      if (!$url) {
        $url = get_permalink($pid);
      }

      $date_posted_display = rw_get_display_date_for_post($pid, $child_id);
      $tag_text = (string) get_field('rw_tag', $pid);

      $term_names = [];
      $terms = get_the_terms($pid, RW_TAX);

      if (!is_wp_error($terms) && !empty($terms)) {
        foreach ($terms as $term_obj) {
          $term_names[] = $term_obj->name;
        }
      }

      $is_new = false;
      if (!empty($date_posted_display)) {
        $timestamp = strtotime($date_posted_display);
        if ($timestamp && (time() - $timestamp) < (60 * 60 * 24 * 30)) {
          $is_new = true;
        }
      }

      $rw_seen_search_posts[$pid] = true;

      $rw_all_articles_search[] = [
        'type'        => 'article',
        'title'       => $title,
        'href'        => $url,
        'meta'        => $top_term->name,
        'child_term'  => $child->name,
        'date_posted' => $date_posted_display,
        'is_new'      => $is_new,
        'tags'        => $tag_text,
        'terms'       => implode(' ', $term_names),
      ];
    }

    wp_reset_postdata();
  }
}
$deduped_articles = [];

foreach ($rw_all_articles_search as $item) {
  $key = strtolower(trim((string) ($item['title'] ?? '')));

  if ($key === '') {
    continue;
  }

  if (!isset($deduped_articles[$key])) {
    $deduped_articles[$key] = $item;
    continue;
  }

  $existing = $deduped_articles[$key];

  $existing_has_date = !empty($existing['date_posted']);
  $current_has_date  = !empty($item['date_posted']);

  $existing_ts = $existing_has_date ? strtotime($existing['date_posted']) : 0;
  $current_ts  = $current_has_date ? strtotime($item['date_posted']) : 0;

  // Prefer the one with a date
  if (!$existing_has_date && $current_has_date) {
    $deduped_articles[$key] = $item;
    continue;
  }

  // If both have dates, keep the newer one
  if ($existing_has_date && $current_has_date && $current_ts > $existing_ts) {
    $deduped_articles[$key] = $item;
    continue;
  }

  // If neither has a date, keep the first one
}

$rw_all_articles_search = array_values($deduped_articles);
usort($rw_all_articles_search, function ($a, $b) {
  $a_ts = !empty($a['date_posted']) ? strtotime($a['date_posted']) : 0;
  $b_ts = !empty($b['date_posted']) ? strtotime($b['date_posted']) : 0;

  if ($a_ts === $b_ts) {
    return strcasecmp((string) ($a['title'] ?? ''), (string) ($b['title'] ?? ''));
  }

  return $b_ts <=> $a_ts;
});
?>

<?php
$rw_all_terms_search = [];

$all_terms = get_terms([
  'taxonomy'   => RW_TAX,
  'hide_empty' => false,
]);

if (!is_wp_error($all_terms) && !empty($all_terms)) {
  foreach ($all_terms as $term) {
    $term_id = (int) $term->term_id;
    $redirect_url = rw_get_term_redirect_url($term_id);

    // Skip terms that do not have a valid redirect URL
    if (empty($redirect_url)) {
      continue;
    }

    $rw_all_terms_search[] = [
      'term_id'  => $term_id,
      'parent'   => (int) $term->parent,
      'name'     => $term->name,
      'slug'     => $term->slug,
      'url'      => $redirect_url,
      'redirect' => $redirect_url,
    ];
  }
}
?>
<script>
(function () {
  const isSubscribed = localStorage.getItem("rwSubscribed");

  if (isSubscribed === "true") {
    const url = new URL(window.location.href);

    // If not already unlocked
    if (url.searchParams.get("download") !== "1") {
      url.searchParams.set("download", "1");

      // preserve hash like #brochures
      window.location.replace(url.toString());
    }
  }
})();
</script>
<script>
window.RW_ALL_TERMS = <?php echo wp_json_encode($rw_all_terms_search); ?>;
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll('.rw-result-title-text, .rw-article-title, .rw-item-title').forEach(el => {
    el.innerHTML = el.innerHTML
      .replace(/ₒ/g, '<sub style="font-size:0.95em; vertical-align:-0.05em;">o</sub>')
      .replace(/ₛ/g, '<sub style="font-size:0.95em; vertical-align:-0.05em;">s</sub>')
      .replace(/(\d+)o\b/g, '$1<sub style="font-size:0.95em; vertical-align:-0.05em;">o</sub>')
      .replace(/(\d+)s\b/g, '$1<sub style="font-size:0.95em; vertical-align:-0.05em;">s</sub>');
  });
});
</script>
<script>
  function clearActiveSidebarState() {
  document.querySelectorAll('#rwTree .is-active, #rwBrowseAllBtn.is-active').forEach(el => {
    el.classList.remove('is-active');
  });

  const browseAllBtn = document.getElementById("rwBrowseAllBtn");
  if (browseAllBtn) {
    browseAllBtn.disabled = false;
    browseAllBtn.removeAttribute("disabled");
    browseAllBtn.removeAttribute("aria-disabled");
  browseAllBtn.style.pointerEvents = "auto";

  }
}
function hideAllResourceViews() {
  const outsideBox = document.getElementById("rwBrowseAllOutside");
  const mainTableWrap = document.getElementById("rwMainTableWrap");
  const brochuresPanel = document.getElementById("rwBrochuresPanel");
  const postersPanel = document.getElementById("rwPostersPanel");

  if (outsideBox) outsideBox.hidden = true;
  if (mainTableWrap) mainTableWrap.style.display = "none";
  if (brochuresPanel) brochuresPanel.style.display = "none";
  if (postersPanel) postersPanel.style.display = "none";
}
function showBrowseAll() {

  const resultsBox = document.getElementById("rwSearchResults");
  const searchInput = document.getElementById("rwSearchInput");
  const clearBtn = document.getElementById("rwSearchClear");
  const browseAllBtn = document.getElementById("rwBrowseAllBtn");
  const outsideBox = document.getElementById("rwBrowseAllOutside");
  const browseBody = document.getElementById("rwBrowseAllBody");
 console.log("DOM check:", {
    outsideBoxExists: !!outsideBox,
    browseBodyExists: !!browseBody,
    currentHTML: browseBody ? browseBody.innerHTML.length : "NO BODY"
  });
  const brochureTopId = String(<?php echo (int)$RW_BROCHURES_TOP_ID; ?> || "");
  const posterTopId = String(<?php echo (int)$RW_POSTERS_TOP_ID; ?> || "");

  if (!outsideBox || !browseBody) return;

  hideAllResourceViews();
  clearActiveSidebarState();

  if (browseAllBtn) {
    browseAllBtn.classList.add("is-active");
    browseAllBtn.disabled = false;
    browseAllBtn.removeAttribute("disabled");
    browseAllBtn.removeAttribute("aria-disabled");
    browseAllBtn.style.pointerEvents = "";
  }

  if (searchInput) searchInput.value = "";
  if (clearBtn) clearBtn.style.display = "none";

  if (resultsBox) {
    resultsBox.innerHTML = "";
    resultsBox.classList.remove("is-visible");
  }

  outsideBox.hidden = false;
outsideBox.style.display = "";
browseBody.innerHTML = "";

const allRows = Array.from(
  document.querySelectorAll("#rwTable tbody tr")
);

const browseRows = [];
const seenRowKeys = new Set();
let totalArticles = 0;

allRows.forEach(row => {
    const rowTop = String(row.getAttribute("data-rw-top-term") || "");

    if (rowTop === brochureTopId || rowTop === posterTopId) return;

    const isSectionRow = row.classList.contains("rw-section-row");
    const isParentRow = row.classList.contains("rw-parent-row");
    const isArticleRow = row.classList.contains("rw-article-row");

    if (!isSectionRow && !isParentRow && !isArticleRow) return;

    const clone = row.cloneNode(true);
    clone.style.display = "";
    clone.removeAttribute("style");

    const key =
      (clone.getAttribute("data-rw-top-term") || "") + "|" +
      (clone.getAttribute("data-rw-term") || "") + "|" +
      clone.className + "|" +
      clone.textContent.trim();

    if (seenRowKeys.has(key)) return;
    seenRowKeys.add(key);

    if (isArticleRow) totalArticles++;

    browseRows.push(clone.outerHTML);
  });

  if (!browseRows.length) {
    browseBody.innerHTML = '<tr><td><div class="rw-no-results-box">No resources found.</div></td></tr>';
    return;
  }

  const totalLabel = totalArticles === 1 ? "Article" : "Articles";

  browseBody.innerHTML =
    '<tr class="rw-section-row rw-browse-all-total-row">' +
      '<td>' +
        '<div class="rw-section-title-wrap">' +
          '<span class="rw-section-count-badge">' + totalArticles + ' ' + totalLabel + '</span>' +
        '</div>' +
      '</td>' +
    '</tr>' +
    browseRows.join("");
}
function rwBuildArticlesFromTable() {
  const table = document.getElementById("rwTable");
  if (!table) return [];

  const rows = Array.from(
    table.querySelectorAll(
      'tr.rw-article-row, tr.rw-parent-row:not(.rw-parent-row-no-link):not(.rw-subheader-row)'
    )
  );

  const itemsByTitle = new Map();

  rows.forEach(row => {
    const isArticleRow = row.classList.contains("rw-article-row");
    const isParentRow = row.classList.contains("rw-parent-row");

    const link = row.querySelector(".rw-article-link, .rw-item-link");
    const titleEl = row.querySelector(".rw-article-title, .rw-item-title");
    const dateEl = row.querySelector(".rw-article-date, .rw-item-date");

    if (!link || !titleEl) return;

    const title = (titleEl.textContent || "").trim();
    const href = (link.getAttribute("href") || "").trim();
    const date_posted = dateEl ? (dateEl.textContent || "").trim() : "";
    const topTermId = row.getAttribute("data-rw-top-term") || "";
    const termId = row.getAttribute("data-rw-term") || "";

    if (!title || !href) return;

    let meta = "";
    const sectionRow = table.querySelector(
      `tr.rw-section-row[data-rw-top-term="${CSS.escape(topTermId)}"]`
    );
    if (sectionRow) {
      const heading = sectionRow.querySelector(".rw-section-title");
      if (heading) {
        meta = (heading.textContent || "").trim();
      }
    }

    let child_term = "";

    if (isArticleRow) {
      const parentRow = row.previousElementSibling;
      if (parentRow && parentRow.classList.contains("rw-parent-row")) {
        const parentTitle = parentRow.querySelector(".rw-item-title");
        if (parentTitle) {
          child_term = (parentTitle.textContent || "").trim();
        }
      }
    } else if (isParentRow) {
      child_term = title;
    }

    const ts = date_posted ? (Date.parse(date_posted) || 0) : 0;
    const is_new = ts > 0
      ? (Date.now() - ts) < (1000 * 60 * 60 * 24 * 30)
      : false;

    const item = {
      type: "article",
      title,
      href,
      meta,
      child_term,
      date_posted,
      is_new,
      tags: "",
      terms: "",
      top_term_id: topTermId,
      term_id: termId
    };

    const key = title.toLowerCase();
    const existing = itemsByTitle.get(key);

    if (!existing) {
      itemsByTitle.set(key, item);
      return;
    }

    const existingHasDate = !!existing.date_posted;
    const currentHasDate = !!item.date_posted;

    const existingTs = existingHasDate ? (Date.parse(existing.date_posted) || 0) : 0;
    const currentTs = currentHasDate ? (Date.parse(item.date_posted) || 0) : 0;

    // Prefer the result with a date
    if (!existingHasDate && currentHasDate) {
      itemsByTitle.set(key, item);
      return;
    }

    // If both have dates, keep the newer one
    if (existingHasDate && currentHasDate && currentTs > existingTs) {
      itemsByTitle.set(key, item);
      return;
    }

    // If neither has a date, keep the first one
  });

  const items = Array.from(itemsByTitle.values());

  items.sort((a, b) => {
    const aTs = a.date_posted ? (Date.parse(a.date_posted) || 0) : 0;
    const bTs = b.date_posted ? (Date.parse(b.date_posted) || 0) : 0;

    if (aTs === bTs) {
      return String(a.title || "").localeCompare(String(b.title || ""));
    }

    return bTs - aTs;
  });

  return items;
}

window.addEventListener("load", function () {
  window.RW_ALL_ARTICLES = rwBuildArticlesFromTable();
  console.log("RW_ALL_ARTICLES rebuilt from table =", window.RW_ALL_ARTICLES.length, window.RW_ALL_ARTICLES);
});
</script>

<script>
  window.RW_SPECIAL_ITEMS = <?php echo wp_json_encode([
    'brochures' => $rw_brochures_search,
    'posters' => $rw_posters_search,
  ]); ?>;

</script>
<script>
  window.RW_DEFAULT_TOP_ID = null; // disable default category
</script>

<script>
window.addEventListener("load", function () {
  const mainWrap = document.getElementById("rwMainTableWrap");
  const browseWrap = document.getElementById("rwBrowseAllOutside");
  const browseBtn = document.getElementById("rwBrowseAllBtn");

  if (mainWrap) {
    mainWrap.hidden = true;
    mainWrap.style.display = "none";
  }

  if (browseBtn) {
    browseBtn.classList.add("is-active");
  }

  if (typeof showBrowseAll === "function") {
    showBrowseAll();
  }

  if (browseWrap) {
    browseWrap.hidden = false;
    browseWrap.style.display = "";
  }
});
</script>
<script>
window.addEventListener("load", function () {
  setTimeout(function () {
    if (typeof clearActiveSidebarState === "function") {
      clearActiveSidebarState();
    }

    const browseBtn = document.getElementById("rwBrowseAllBtn");
    if (browseBtn) {
      browseBtn.classList.add("is-active");
    }

    if (typeof showBrowseAll === "function") {
      showBrowseAll();
    }
  }, 50);
});
</script>
<div class="rw-table-wrap" id="rwMainTableWrap" hidden>
      <table class="rw-table" id="rwTable">
    <tbody>
<?php



?>
<?php if (!empty($top_terms)) : ?>
<?php foreach ($top_terms as $parent) : ?>
  <?php
    $seen_terms = [];
    $seen_posts_by_top = [];

    // Always recurse from the parent itself so direct posts on the top term are included.
    $render_blocks = rw_collect_term_blocks_recursive(
      $parent,
      (int) $parent->term_id,
      0,
      $seen_terms,
      $seen_posts_by_top
    );

    usort($render_blocks, function ($a, $b) {
      $a_title = strtolower(trim((string) ($a['sort_title'] ?? '')));
      $b_title = strtolower(trim((string) ($b['sort_title'] ?? '')));

      if ($a_title === 'manufacturing' && $b_title !== 'manufacturing') {
        return 1;
      }

      if ($a_title !== 'manufacturing' && $b_title === 'manufacturing') {
        return -1;
      }

      if ($a_title === 'oligo purity' && !in_array($b_title, ['oligo purity', 'manufacturing'], true)) {
        return 1;
      }

      if (!in_array($a_title, ['oligo purity', 'manufacturing'], true) && $b_title === 'oligo purity') {
        return -1;
      }

      $a_ts = (int) ($a['date_ts'] ?? 0);
      $b_ts = (int) ($b['date_ts'] ?? 0);

      if ($a_ts === $b_ts) {
        return strcasecmp((string) ($a['sort_title'] ?? ''), (string) ($b['sort_title'] ?? ''));
      }

      return $b_ts <=> $a_ts;
    });

    $normal_blocks = $render_blocks;

    $count = rw_count_visible_clickable_items_for_top_term($parent->term_id);
    $resource_label = ($count === 1) ? 'Article' : 'Articles';
  ?>

  <tr class="rw-section-row" data-rw-top-term="<?php echo esc_attr((int) $parent->term_id); ?>">
    <td>
      <div class="rw-section-title-wrap">
        <h3 class="rw-section-title">
          <?php echo esc_html($parent->name); ?>
        </h3>

        <span class="rw-section-count-badge">
          <?php echo (int) $count; ?> <?php echo $resource_label; ?>
        </span>
      </div>
    </td>
  </tr>

  <?php foreach ($normal_blocks as $block) : ?>
    <?php foreach ($block['rows'] as $row_html) : ?>
      <?php echo $row_html; ?>
    <?php endforeach; ?>
  <?php endforeach; ?>



<?php endforeach; ?>
<?php else : ?>
  <tr>
    <td><em>No categories found. Create terms under Resources → Resource Categories.</em></td>
  </tr>
<?php endif; ?>

    </tbody>
  </table>
</div>

      </div>
    </main>

  </div>
</div>
<style>
   .resources-redesign-scope {
  --rw-bg: #f5f9fc;
  --rw-surface: #ffffff;
  --rw-surface-soft: #f8fbfa;
  --rw-border: #dbe7e2;
  --rw-border-strong: #bfd6cd;
  --rw-text: #10231c;
  --rw-text-soft: #587066;
  --rw-heading: #0a1f18;
  --rw-brand: #3BB54A;
  --rw-brand-dark: #1f8f59;
  --rw-brand-soft: #eaf8f1;
  --rw-shadow: 0 10px 30px rgba(16, 35, 28, 0.08);
  --rw-shadow-soft: 0 6px 18px rgba(16, 35, 28, 0.06);
  --rw-radius-xl: 22px;
  --rw-radius-lg: 18px;
  --rw-radius-md: 14px;
  --rw-radius-sm: 10px;
  --rw-sidebar-width: 260px;
  background: linear-gradient(180deg, #f7faf9 0%, #f2f5f4 100%);
  padding: 36px 0 60px;
  color: var(--rw-text);
}

.resources-redesign-scope * {
  box-sizing: border-box;
}
.rw-search-title{
font-size:17px;
font-weight:800;
color:#17372c;
margin-bottom:6px;
letter-spacing:.03em;
text-transform:uppercase;
}
.rw-section-count {
  font-size: 0.6em;
  font-weight: 600;
  color: #7a8f86;
  margin-left: 6px;
}

.resources-redesign-scope .rw-layout {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: var(--rw-sidebar-width) minmax(0, 1fr);
  gap: 28px;
  align-items: start;
}

.resources-redesign-scope .rw-sidebar {
  position: sticky;
  top: 24px;
  display: flex;
  flex-direction: column;
    z-index: 1000;
  gap: 18px;
}

.resources-redesign-scope .rw-sidebar-card,
.resources-redesign-scope .rw-main-card {
  border: 1px solid var(--rw-border);
  border-radius: var(--rw-radius-xl);
  box-shadow: var(--rw-shadow);
  backdrop-filter: blur(8px);
}

.resources-redesign-scope .rw-search-card {
  padding: 16px;
 top: 24px;
  z-index: 1001;
  background: linear-gradient(180deg, rgba(255,255,255,0.96) 0%, rgba(248,252,250,0.96) 100%);
  border-radius: 18px;
}

.resources-redesign-scope .rw-search-row {
  display: flex;
  flex-direction: column;
  gap: 12px;
  width: 100%;
}

.resources-redesign-scope .rw-search-input-wrap {
  width: 100%;
  min-width: 0;
}
.resources-redesign-scope .rw-search-btn,
.resources-redesign-scope .rw-browse-all-btn {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  white-space: nowrap;
}
.resources-redesign-scope .rw-search-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: #8aa096;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  pointer-events: none;
  z-index: 2;
  display: none;
}

.resources-redesign-scope .rw-search-input {
  width: 100%;
  height: 44px;
  margin-left: 0;
  max-width: 100%;
  border: 1px solid #cfe1d9;
  border-radius: 12px;
  background: #ffffff;
  color: #17372c;
  font-size: 16px;
  font-weight: 500;
  line-height: 44px;
}

.resources-redesign-scope .rw-search-input::placeholder {
  color: #8ca198;
  font-size: 12px;
  font-weight: 500;
  opacity: 1;
  white-space: nowrap;
}

.resources-redesign-scope .rw-search-input:focus {
  border-color: var(--rw-brand);
  background: #ffffff;
  box-shadow:
    0 0 0 3px rgba(43, 182, 115, 0.10),
    inset 0 1px 2px rgba(16, 35, 28, 0.04);
}

.resources-redesign-scope .rw-search-input::-webkit-search-cancel-button {
  -webkit-appearance: none;
  appearance: none;
}

.resources-redesign-scope .rw-search-clear {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  width: 24px;
  height: 24px;
  border: 0;
  border-radius: 999px;
  background: #edf4f1;
  color: #5f746b;
  font-size: 16px;
  font-weight: 700;
  line-height: 1;
  display: none;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.resources-redesign-scope .rw-search-clear:hover {
  background: #dfece7;
  color: #24453a;
}

.resources-redesign-scope .rw-search-btn {
  width: 100%;
  height: 44px;
  min-width: 0;
  padding: 0 16px;
  border: 0;
  border-radius: 12px;
  background: #3BB54A !important;
  color: #fff;
  font-size: 13px;
  font-weight: 800;
  letter-spacing: 0.02em;
  cursor: pointer;
}



.resources-redesign-scope .rw-tree {
  list-style: none;
  padding: 0;
  margin: 0;
}

.resources-redesign-scope .rw-tree.level-0 {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.resources-redesign-scope .rw-leaf {
  margin: 0;
}



.resources-redesign-scope .rw-main-card {
  padding: clamp(18px, 2.5vw, 32px);
  min-height: 500px;
  border: 1px solid var(--rw-border);
  border-radius: var(--rw-radius-xl);
  box-shadow: var(--rw-shadow);
  backdrop-filter: blur(8px);
  display: flex;
  flex-direction: column;
}

.resources-redesign-scope .rw-search-results {
  display: none;
  margin-bottom: 18px;
}

.resources-redesign-scope .rw-search-results.is-visible {
  display: block;
}

.resources-redesign-scope .rw-result {
  border: 1px solid var(--rw-border);
  border-radius: 16px;
  background: #fff;
  overflow: hidden;
  margin-bottom: 12px;
  box-shadow: var(--rw-shadow-soft);
}

.resources-redesign-scope .rw-result-link {
  display: block;
  padding: 16px 18px;
  text-decoration: none;
  color: inherit;
}

.resources-redesign-scope .rw-result-title {
  font-size: 18px;
  line-height: 1.3;
  font-weight: 800;
  color: var(--rw-heading);
  margin-bottom: 4px;
}
.resources-redesign-scope .rw-search-results.is-visible {
  display: block;
}

.resources-redesign-scope .rw-result {
  border: 1px solid var(--rw-border);
  border-radius: 16px;
  background: #fff;
  overflow: hidden;
  margin-bottom: 12px;
  box-shadow: var(--rw-shadow-soft);
}

.resources-redesign-scope .rw-result:last-child {
  margin-bottom: 0;
}

.resources-redesign-scope .rw-result-link {
  display: block;
  padding: 16px 18px;
  text-decoration: none;
  color: inherit;
}

.resources-redesign-scope .rw-result-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
}

.resources-redesign-scope .rw-result-title {
  display: flex;
  align-items: center;
  gap: 8px;
  flex: 1 1 auto;
  min-width: 0;
}

.resources-redesign-scope .rw-result-title-text {
  display: block;
  flex: 1 1 auto;
  min-width: 0;
  white-space: normal;
  word-break: normal;
  overflow-wrap: break-word;
  font-size: 18px;
  line-height: 1.3;
  font-weight: 800;
  color: var(--rw-heading);
}

.resources-redesign-scope .rw-result-date {
  flex: 0 0 auto;
  white-space: nowrap;
  margin-left: 12px;
  text-align: right;
  font-size: 18px;
  line-height: 1.3;
  font-weight: 800;
  color: var(--rw-text-soft);
}

.resources-redesign-scope .rw-result-meta {
  margin-top: 6px;
  font-size: 13px;
  font-weight: 700;
  color: var(--rw-text-soft);
  text-transform: uppercase;
  letter-spacing: 0.06em;
  font-weight: 700;
  display: none;
}

.resources-redesign-scope .rw-table-wrap {
  width: 100%;
  overflow-x: hidden;
}

.resources-redesign-scope .rw-table {
  width: 100%;
  table-layout: fixed;
  border-collapse: separate;
  border-spacing: 0;
}

.resources-redesign-scope .rw-section-title {
  font-size: clamp(24px, 2.4vw, 34px);
  line-height: 1.1;
  font-weight: 900;
  letter-spacing: -0.02em;
  color: var(--rw-heading);
  padding-bottom: 14px;
  margin-bottom: 8px;
  border-bottom: 1px solid var(--rw-border);
}

.resources-redesign-scope .rw-item-link {
  display: block;
  padding: 16px 20px;
  font-size: 19px;
  line-height: 1.35;
  font-weight: 800;
  color: #17372c;
  text-decoration: none;
  border-radius: 12px;
}

.resources-redesign-scope .rw-special-panel {
  display: grid;
  gap: 18px;
}

.resources-redesign-scope .rw-special-item {
  display: grid;
  grid-template-columns: 180px minmax(0, 1fr) auto;
  gap: 20px;
  align-items: center;
  padding: 18px;
  border: 1px solid var(--rw-border);
  border-radius: 18px;
  background: linear-gradient(180deg, #ffffff 0%, #fbfdfc 100%);
  box-shadow: var(--rw-shadow-soft);
}

.resources-redesign-scope .rw-special-media {
  width: 100%;
}

.resources-redesign-scope .rw-special-media img {
  width: 100%;
  max-width: 180px;
  height: auto;
  display: block;
  border-radius: 12px;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
}

.resources-redesign-scope .rw-special-title {
  font-size: 22px;
  line-height: 1.25;
  font-weight: 900;
  color: var(--rw-heading);
}

.resources-redesign-scope .rw-special-action {
  display: flex;
  justify-content: flex-end;
  align-items: center;
}

.resources-redesign-scope .rw-mini-action {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 46px;
  padding: 0 16px;
  border-radius: 12px;
  background: #3BB54A;
  color: #fff;
  text-decoration: none;
  font-size: 14px;
  font-weight: 800;
  white-space: nowrap;
  box-shadow: 0 8px 18px rgba(43, 182, 115, 0.22);
  transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;

}

.resources-redesign-scope .rw-subheader-row td {
  padding-top: 22px;
  padding-bottom: 6px;
  border-bottom: 0;
}

.resources-redesign-scope .rw-subheader-label,
.resources-redesign-scope .rw-subheader-link {
  display: block;
  padding: 8px 20px 10px;
  margin-top: 4px;
  margin-bottom: 2px;
  background: transparent;
  border: 0;
  border-radius: 0;
  box-shadow: none;
  text-decoration: none;
  pointer-events: none;
}

.resources-redesign-scope .rw-subheader-label .rw-item-title,
.resources-redesign-scope .rw-subheader-link .rw-item-title {
  display: inline-block;
  font-size: 1.35rem;
  line-height: 1.2;
  font-weight: 700;
  color: #2f5a9a;
  text-transform: capitalize;
  letter-spacing: 0.02em;
  padding-bottom: 8px;
  border-bottom: 2px solid #63c9ff;
}

.resources-redesign-scope .rw-intro-wrap {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto 16px;
  padding: 0 24px;
}

.resources-redesign-scope .rw-intro-card {
  padding: 28px 30px;
}

.resources-redesign-scope .rw-intro-eyebrow {
  display: block;
  min-height: 30px;
  padding: 0;
  margin: 0 auto 18px;
  color: #2e5998;
  font-size: clamp(34px, 5vw, 48px);
  font-weight: 900;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  text-align: center;
}

.resources-redesign-scope .rw-intro-block + .rw-intro-block {
  margin-top: 22px;
  padding-top: 22px;
  border-top: 1px solid var(--rw-border);
}

.resources-redesign-scope .rw-intro-heading {
  margin: 0 0 10px;
  font-size: clamp(24px, 2.3vw, 34px);
  line-height: 1.1;
  font-weight: 900;
  letter-spacing: -0.02em;
  color: var(--rw-heading);
}

.resources-redesign-scope .rw-intro-text {
  margin: 0;
  max-width: 1100px;
  font-size: 17px;
  line-height: 1.8;
  color: var(--rw-text-soft);
}

.bg-primary {
  background-color: var(--primary-blue-color) !important;
  color: #FFF !important;
  max-width: 1100px;
  width: calc(100% - 48px);
  margin-left: auto;
  margin-right: auto;
  margin-bottom: 16px;
  border-radius: 16px;
}

.rw-intro-text {
    margin: 0;
    max-width: 1500px;
    font-size: 17px !important;
    line-height: 1.8;
    color: inherit !important;
    margin-bottom: 15px;
    margin-left: auto !important;
    margin-right: auto !important;
    text-align: center !important;
}

.bg-primary a {
  color: #fff !important;
  text-decoration: underline;
}
.resources-redesign-scope .rw-section-title-wrap {
  position: relative;
  display: flex;
  align-items: center;
}

/* CENTER the title */
.resources-redesign-scope .rw-section-title {
  margin: 0 auto;
  text-align: center;
}

/* PIN badge to the right */
.resources-redesign-scope .rw-section-count-badge {
  position: absolute;
  right: 0;
}
@media (max-width: 1100px) {
  .resources-redesign-scope .rw-layout {
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 22px;
  }

  .resources-redesign-scope .rw-special-item {
    grid-template-columns: 150px minmax(0, 1fr);
  }

  .resources-redesign-scope .rw-special-action {
    grid-column: 1 / -1;
  justify-content: flex-end;
  }

  .resources-redesign-scope .rw-special-media img {
    max-width: 150px;
  }
}


@media (max-width: 480px) {
  .resources-redesign-scope {
    padding: 18px 0 30px;
  }

  .resources-redesign-scope .rw-layout {
    padding: 0 12px;
    gap: 14px;
  }

  .resources-redesign-scope .rw-intro-wrap {
    padding: 0 12px;
  }

  .resources-redesign-scope .rw-intro-card {
    padding: 18px 14px;
  }

  .resources-redesign-scope .rw-intro-eyebrow {
    font-size: 28px;
    line-height: 1.1;
  }

  .resources-redesign-scope .rw-intro-heading {
    font-size: 22px;
  }

  .resources-redesign-scope .rw-intro-text {
    font-size: 14px;
    line-height: 1.65;
  }

  .resources-redesign-scope .rw-search-card,
  .resources-redesign-scope .rw-main-card {
    padding: 14px;
    border-radius: 16px;
  }

  .resources-redesign-scope .rw-leaf-link,
  .resources-redesign-scope .rw-leaf-btn,
  .resources-redesign-scope .rw-node-btn {
    min-height: 48px;
    font-size: 14px;
    padding: 12px;
  }

  .resources-redesign-scope .rw-section-title {
    font-size: 22px;
  }

  .resources-redesign-scope .rw-item-link {
    font-size: 15px;
    padding: 12px 10px;
  }

  .resources-redesign-scope .rw-result-title {
    font-size: 15px;
  }

  .resources-redesign-scope .rw-result-meta {
    font-size: 11px;
  }

  .resources-redesign-scope .rw-special-title {
    font-size: 17px;
  }

  .resources-redesign-scope .rw-mini-action {
    font-size: 13px;
    padding: 0 12px;
  }

  .bg-primary {
    width: calc(100% - 24px);
    margin: 0 auto;
    text-align: center;
    padding: 12px 14px !important;
    font-size: 13px;
    border-radius: 12px;
  }
    .resources-redesign-scope .rw-search-input {
    padding: 0 38px 0 12px;
    font-size: 15px;
  }

  .resources-redesign-scope .rw-search-input::placeholder {
    font-size: 14px;
  }
}
/* Let the main content actually use available width */
.resources-redesign-scope .rw-main,
.resources-redesign-scope .rw-main-card,
.resources-redesign-scope .rw-table-wrap,
.resources-redesign-scope .rw-table,
.resources-redesign-scope .rw-table tbody,
.resources-redesign-scope .rw-table tr,
.resources-redesign-scope .rw-table td {
  min-width: 0;
  width: 100%;
}

/* Prevent table from forcing weird narrow text columns */
.resources-redesign-scope .rw-table {
  table-layout: fixed;
}

/* Make item rows fill the row correctly */
.resources-redesign-scope .rw-item-link,
.resources-redesign-scope .rw-article-link,
.resources-redesign-scope .rw-item-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  width: 100%;
  min-width: 0;
}

/* Keep titles readable and stop letter-by-letter wrapping */
.resources-redesign-scope .rw-item-title,
.resources-redesign-scope .rw-article-title {
  display: block;
  flex: 1 1 auto;
  min-width: 0;
  white-space: normal;
  word-break: normal;
  overflow-wrap: break-word;
}

/* Keep dates on one line */
.resources-redesign-scope .rw-item-date,
.resources-redesign-scope .rw-article-date {
  flex: 0 0 auto;
  white-space: nowrap;
  margin-left: 12px;
  text-align: right;
}

.resources-redesign-scope .rw-new-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-left: 8px;
  padding: 3px 7px;
  border-radius: 999px;
  background: #2bb673;
  color: #fff;
  font-size: 13px;
  font-weight: 800;
  letter-spacing: 0.06em;
  vertical-align: middle;
}

.resources-redesign-scope .rw-section-title-wrap {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  padding-bottom: 14px;
  margin-bottom: 8px;
  flex-wrap: wrap;
}

.resources-redesign-scope .rw-section-title {
  font-size: clamp(24px, 2.4vw, 34px);
  line-height: 1.1;
  font-weight: 900;
  letter-spacing: -0.02em;
  color: var(--rw-heading);
  margin: 0;
}
/* Hide badge only for Browse All header */
.rw-browse-all-total-row .rw-section-count-badge {
  display: none !important;
}
.resources-redesign-scope .rw-section-count-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 34px;
  padding: 0 12px;
  border: 1px solid #d6e7df;
  border-radius: 999px;
  background: #f3faf6;
  color: #2a6b52;
  font-size: 13px;
  font-weight: 800;
  white-space: nowrap;
}

.resources-redesign-scope .rw-browse-all-heading {
  font-size: clamp(24px, 2.4vw, 34px);
  line-height: 1.1;
  font-weight: 900;
  letter-spacing: -0.02em;
  color: var(--rw-heading);
  margin: 0 0 18px;
  padding-bottom: 14px;
  border-bottom: 1px solid var(--rw-border);
}

.resources-redesign-scope .rw-result-meta.rw-result-meta-date-only {
  text-transform: none;
  letter-spacing: 0;
  font-size: 14px;
  font-weight: 700;
  color: var(--rw-text-soft);
}
/* Outside header */
.rw-browse-all-header-outside {
  text-align: center;
  margin-bottom: 18px;
}

.rw-browse-all-title {
  font-size: 18px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #6f8f83;
}

/* Optional divider */
.rw-browse-all-header-outside::after {
  content: "";
  display: block;
  height: 1px;
  width: 60%;
  margin: 12px auto 0;
  background: linear-gradient(
    to right,
    transparent,
    #dbe7e2,
    transparent
  );
}

.resources-redesign-scope .rw-leaf-link.is-active,
.resources-redesign-scope .rw-leaf-btn.is-active,
.resources-redesign-scope .rw-node-btn.is-active {
  background: #3BB54A;
  border-color: var(--rw-brand-dark);
  color: #fff;
}

.resources-redesign-scope .rw-leaf-link.is-active:hover,
.resources-redesign-scope .rw-leaf-btn.is-active:hover,
.resources-redesign-scope .rw-node-btn.is-active:hover {
  background: #3BB54A;
  border-color: var(--rw-brand-dark);
  color: #fff;
}
.resources-redesign-scope #rwTree .rw-leaf-btn.is-active,
.resources-redesign-scope #rwTree .rw-leaf-link.is-active,
.resources-redesign-scope #rwTree .rw-node-btn.is-active {
  background: #3BB54A;
  border-color: var(--rw-brand-dark);
  color: #fff;
}
.resources-redesign-scope #rwTree .rw-leaf-btn.is-active,
.resources-redesign-scope #rwTree .rw-leaf-link.is-active,
.resources-redesign-scope #rwTree .rw-node-btn.is-active {
  background: #3BB54A !important;
  border-color: var(--rw-brand-dark) !important;
  color: #fff !important;
  box-shadow: 0 6px 18px rgba(16, 35, 28, 0.08);
}
.resources-redesign-scope .rw-browse-all-btn.is-active {
  background: #3BB54A;
  border-color: var(--rw-brand-dark);
  color: #fff;
}
.resources-redesign-scope .rw-hardcoded-subheader-row td {
  padding-top: 28px;
  padding-bottom: 10px;
}

.resources-redesign-scope .rw-hardcoded-subheader-label {
  display: block;
  width: 100%;
  padding: 0 20px 12px;
  margin: 0;
  pointer-events: none;
}

.rw-result + .rw-result {
  margin-top: 16px;
}

.rw-result-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
}

.rw-result-title {
  display: flex;
  align-items: center;
  gap: 8px;
  min-width: 0;
}


.rw-result-date {
  white-space: nowrap;
  flex-shrink: 0;
}

.rw-result-meta {
  margin-top: 6px;
}
.resources-redesign-scope .rw-hardcoded-subheader-label .rw-item-title {
  display: block;
  width: 100%;
  text-align: center;
  font-size: clamp(22px, 2.2vw, 30px);
  line-height: 1.1;
  font-weight: 900;
  color: var(--rw-heading);
  letter-spacing: -0.02em;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--rw-border);
  text-transform: none;
}
@media (max-width: 640px) {
  .resources-redesign-scope .rw-result-head {
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
  }

  .resources-redesign-scope .rw-result-date {
    margin-left: 0;
    text-align: left;
    white-space: normal;
  }
}


@media (max-width: 640px) {
  .resources-redesign-scope .rw-item-link,
  .resources-redesign-scope .rw-article-link,
  .resources-redesign-scope .rw-item-label {
    flex-direction: column;
    align-items: flex-start;
  }

  .resources-redesign-scope .rw-item-date,
  .resources-redesign-scope .rw-article-date {
    margin-left: 0;
    text-align: left;
    white-space: normal;
  }
}

@media (min-width: 901px) {
  .resources-redesign-scope .rw-mobile-sidebar-toggle,
  .resources-redesign-scope .rw-mobile-back-to-menu {
    display: none !important;
  }
   .resources-redesign-scope .rw-mobile-search-results {
    display: none !important;
  }
}

.resources-redesign-scope .rw-leaf-link.is-active:hover,
.resources-redesign-scope .rw-leaf-btn.is-active:hover,
.resources-redesign-scope .rw-node-btn.is-active:hover {
  color: #ffffff;
  filter: brightness(1.03);
}
.resources-redesign-scope .rw-browse-all-btn:hover {
  background: linear-gradient(180deg, #ffffff 0%, #edf8f2 100%);
  border-color: #b7d8ca;
  color: #103126;
  box-shadow: 0 10px 24px rgba(16, 35, 28, 0.10);
  transform: translateY(-1px);
}
.resources-redesign-scope .rw-browse-all-btn:active {
  transform: translateY(0);
  box-shadow: 0 5px 14px rgba(16, 35, 28, 0.08);
}

.resources-redesign-scope .rw-browse-all-btn.is-active {
  background: 3BB54A;
  color: #ffffff;
  border-color: #1f8f59;
  box-shadow: 0 10px 24px rgba(43, 182, 115, 0.28);
}
.resources-redesign-scope .rw-leaf-link.is-active,
.resources-redesign-scope .rw-leaf-btn.is-active,
.resources-redesign-scope .rw-node-btn.is-active {
   background: #3BB54A;
  color: #ffffff !important;
  border-color: #1f8f59 !important;
  box-shadow: 0 8px 18px rgba(43, 182, 115, 0.24) !important;
}
/* Make Browse All match active sidebar */
.resources-redesign-scope .rw-browse-all-btn.is-active {
  background: #3BB54A;
  color: #ffffff;
  border-color: #1f8f59;
  box-shadow: 0 8px 18px rgba(43, 182, 115, 0.24);
}

/* Optional: hover polish */
.resources-redesign-scope .rw-browse-all-btn.is-active:hover {
  filter: brightness(1.05);
}
.resources-redesign-scope .rw-browse-all-btn {
  width: 100%;
  min-height: 46px;
  padding: 0 16px;
  border: 1px solid #cfe1d9;
  border-radius: 999px;
  background: linear-gradient(180deg, #ffffff 0%, #f5fbf8 100%);
  color: #17372c;
  font-size: 14px;
  font-weight: 800;
  letter-spacing: 0.02em;
  cursor: pointer;
  box-shadow: 0 6px 16px rgba(16, 35, 28, 0.06);
  transition:
    background 0.2s ease,
    border-color 0.2s ease,
    color 0.2s ease,
    box-shadow 0.2s ease,
    transform 0.2s ease;
}
 .resources-redesign-scope .rw-mobile-back-to-menu {
    display: none !important;
  }
.resources-redesign-scope .rw-mobile-search-results {
  display: none;
  width: 100%;
  margin-top: 12px;
}
.resources-redesign-scope .rw-mobile-search-results {
  display: none;
}
.resources-redesign-scope .rw-item-title {
  text-align: center !important;
  display: block !important;
  width: 100% !important;

  border: none !important;
  border-bottom: none !important;
}

.resources-redesign-scope .rw-special-section-title-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  padding-bottom: 14px;
  margin-bottom: 8px;
  flex-wrap: wrap;
  border-bottom: 1px solid var(--rw-border);
}
.resources-redesign-scope .rw-browse-all-btn.is-active {
  display: none !important;
}
.resources-redesign-scope .rw-special-panel-title.rw-section-title {
  margin: 0;
  padding-bottom: 0;
  border-bottom: 0;
  text-align: center;
}
.resources-redesign-scope .rw-browse-all-outside {
  display: block;
  margin-top: 10px;
  padding: 8px 0 0;
}

.resources-redesign-scope .rw-browse-all-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 16px;
}

.resources-redesign-scope .rw-browse-all-table tbody tr {
  background: transparent;
}

.resources-redesign-scope .rw-browse-all-table td {
  padding: 0;
  border: 0;
}

/* Make Browse All rows feel like cards */
.resources-redesign-scope .rw-browse-all-table .rw-parent-row td,
.resources-redesign-scope .rw-browse-all-table .rw-article-row td {
  background: linear-gradient(180deg, #ffffff 0%, #fbfdfc 100%);
  border: 1px solid var(--rw-border);
  border-radius: 18px;
  box-shadow: var(--rw-shadow-soft);
  overflow: hidden;
}

/* Better row hover */
.resources-redesign-scope .rw-browse-all-table .rw-item-link,
.resources-redesign-scope .rw-browse-all-table .rw-article-link,
.resources-redesign-scope .rw-browse-all-table .rw-item-label {
  padding: 20px 22px;
  transition: background 0.2s ease, transform 0.2s ease;
}

.resources-redesign-scope .rw-browse-all-table .rw-item-link:hover,
.resources-redesign-scope .rw-browse-all-table .rw-article-link:hover {
  background: #f8fcfa;
}

/* Browse All heading area */
.resources-redesign-scope .rw-browse-all-header-outside {
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 0 18px;
  padding: 0 0 14px;
  border-bottom: 1px solid var(--rw-border);
}

.resources-redesign-scope .rw-browse-all-title {
  font-size: clamp(24px, 2.3vw, 34px);
  line-height: 1.1;
  font-weight: 900;
  letter-spacing: -0.02em;
  color: var(--rw-heading);
  text-transform: none;
}

.resources-redesign-scope .rw-browse-all-header-outside::after {
  display: none;
}

/* =========================
   SIDEBAR CATEGORY BUTTONS
   ========================= */

.resources-redesign-scope .rw-sidebar-card {
  background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(248,252,250,0.98) 100%);
}

.resources-redesign-scope .rw-leaf-link,
.resources-redesign-scope .rw-leaf-btn,
.resources-redesign-scope .rw-node-btn {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  width: 100%;
  min-height: 58px;
  padding: 16px 18px;
  border: 1px solid #d9e7e1;
  border-radius: 12px;
  background: #ffffff;
  color: #1b2d25;
  font-size: 17px;
  font-weight: 700;
  text-decoration: none;
  box-shadow: 0 2px 8px rgba(16, 35, 28, 0.03);
  transition:
    background 0.2s ease,
    border-color 0.2s ease,
    box-shadow 0.2s ease,
    transform 0.2s ease,
    color 0.2s ease;
}

.resources-redesign-scope .rw-leaf-link:hover,
.resources-redesign-scope .rw-leaf-btn:hover,
.resources-redesign-scope .rw-node-btn:hover {
  background: #f7fcf9;
  border-color: #bfd8cd;
  box-shadow: 0 8px 20px rgba(16, 35, 28, 0.08);
  transform: translateY(-1px);
}

.resources-redesign-scope .rw-leaf-link.is-active,
.resources-redesign-scope .rw-leaf-btn.is-active,
.resources-redesign-scope .rw-node-btn.is-active {
  background: linear-gradient(180deg, #2db673 0%, #1f8f59 100%) !important;
  border-color: #1f8f59 !important;
  color: #ffffff !important;
  box-shadow: 0 10px 24px rgba(43, 182, 115, 0.24) !important;
}

/* =========================
   MAIN RESULT CARDS
   ========================= */

.resources-redesign-scope .rw-result {
  border: 1px solid var(--rw-border);
  border-radius: 18px;
  background: linear-gradient(180deg, #ffffff 0%, #fbfdfc 100%);
  overflow: hidden;
  margin-bottom: 14px;
  box-shadow: var(--rw-shadow-soft);
}

.resources-redesign-scope .rw-result-link {
  display: block;
  padding: 20px 22px;
  text-decoration: none;
  color: inherit;
}

.resources-redesign-scope .rw-result-link:hover {
  background: #f8fcfa;
}

.resources-redesign-scope .rw-result-title-text {
  font-size: 17px;
  line-height: 1.35;
}

.resources-redesign-scope .rw-result-date {
  font-size: 16px;
  color: #5f756c;
}

.resources-redesign-scope .rw-result-meta {
  margin-top: 8px;
  font-size: 12px;
  letter-spacing: 0.08em;
}
.resources-redesign-scope .rw-mobile-search-results.is-visible {
  display: block;
}
/* =========================
   SEARCH STATUS
   ========================= */

.resources-redesign-scope .rw-search-status {
  min-height: 20px;
  font-size: 14px;
  font-weight: 700;
  color: #5a7067;
  padding-top: 2px;
}
.resources-redesign-scope .rw-search-title {
  white-space: normal;
  word-break: normal;
}

 .resources-redesign-scope .bg-primary {
  
    text-align: center;
  }

/* =========================
   MOBILE
   ========================= */
@media (max-width: 640px) {
  .resources-redesign-scope .rw-browse-all-link {
    flex-direction: column;
    align-items: flex-start;
  }

  .resources-redesign-scope .rw-browse-all-date {
    margin-left: 0;
    text-align: left;
    white-space: normal;
  }
}

@media (max-width: 900px) {
  .resources-redesign-scope .rw-layout {
   display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .resources-redesign-scope .rw-main-card {
    padding: 16px;
    border-radius: 18px;
    min-height: auto;
  }

  .resources-redesign-scope #rwMobileSearchResults {
    display: block !important;
    height: auto !important;
    min-height: 10px; /* forces visible area */
    overflow: visible !important;
  }
  .resources-redesign-scope #rwMobileSearchResults.is-visible {
    display: block !important;
  }
   .resources-redesign-scope #rwMobileSearchResults .rw-search-results {
    display: block !important;
  }
  .resources-redesign-scope .rw-result,
  .resources-redesign-scope .rw-browse-all-table .rw-parent-row td,
  .resources-redesign-scope .rw-browse-all-table .rw-article-row td {
    border-radius: 16px;
  }
  .resources-redesign-scope #rwMobileSearchResults .rw-result {
    display: block;
    width: 100%;
  }

  .resources-redesign-scope #rwSearchResults {
    display: none !important;
  }
  .resources-redesign-scope .rw-result-link,
  .resources-redesign-scope .rw-browse-all-table .rw-item-link,
  .resources-redesign-scope .rw-browse-all-table .rw-article-link,
  .resources-redesign-scope .rw-browse-all-table .rw-item-label {
    padding: 16px;
  }

  .resources-redesign-scope .rw-result-head {
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
  }

  .resources-redesign-scope .rw-result-date,
  .resources-redesign-scope .rw-item-date,
  .resources-redesign-scope .rw-article-date {
    margin-left: 0;
    text-align: left;
    white-space: normal;
    font-size: 14px;
  }

  .resources-redesign-scope .rw-search-input {
    width: 100%;
    height: 48px;
    padding: 0 42px 0 16px;

    border-radius: 14px;
    border: 1px solid #d6e5df;

    background: #ffffff;
    color: #17372c;

    font-size: 15px;
    font-weight: 500;

    box-shadow: 0 2px 6px rgba(16, 35, 28, 0.04);

    transition: all 0.2s ease;
  }

  .resources-redesign-scope .rw-search-btn,
  .resources-redesign-scope .rw-browse-all-btn {
    min-height: 44px;
    font-size: 14px;
  }

  .resources-redesign-scope .rw-leaf-link,
  .resources-redesign-scope .rw-leaf-btn,
  .resources-redesign-scope .rw-node-btn {
    min-height: 52px;
    padding: 14px 16px;
    font-size: 16px;
    border-radius: 12px;
  }

  .resources-redesign-scope .rw-section-title {
    font-size: 24px;
    text-align: left;
    margin: 0;
  }

  .resources-redesign-scope .rw-section-title-wrap {
    align-items: flex-start;
    gap: 10px;
    padding-bottom: 10px;
  }

  .resources-redesign-scope .rw-section-count-badge {
    margin-left: auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
    .resources-redesign-scope .rw-mobile-search-results.is-visible {
    display: block;
    margin: 12px 0;
  }

  .resources-redesign-scope .rw-mobile-search-results.is-visible {
    display: block;
    margin-bottom: 14px;
  }

  .resources-redesign-scope .rw-mobile-search-results .rw-search-results {
    display: block !important;
    margin-bottom: 0;
  }

  #rwSearchResults {
    display: none !important;
  }
  .resources-redesign-scope {
    padding: 14px 0 24px;
  }

  .resources-redesign-scope .rw-layout {
    grid-template-columns: 1fr;
    gap: 12px;
    padding: 0 10px;
  }

  .resources-redesign-scope .rw-sidebar {
    position: static;
    gap: 12px;
    top: auto;
    z-index: 9998;
    margin-bottom: 12px;
    order: 1;

  }

  .resources-redesign-scope .rw-mobile-search-results {
    display: none;
        width: 100%;

  }

  .resources-redesign-scope .rw-mobile-search-results.is-visible {
    display: block;
        margin-top: 12px;

  }

  .resources-redesign-scope .rw-search-results.is-visible {
    display: none !important;
  }
  .resources-redesign-scope .rw-main {
    order: 2;
        width: 100%;

  }
  .resources-redesign-scope .rw-search-card {
    position: sticky;
    top: 0;
    width: 100%;
    margin: 0;
    padding: 12px;
        z-index: 9999;

    border-radius: 16px;
    box-shadow: 0 8px 22px rgba(16, 35, 28, 0.08);
  }

  .resources-redesign-scope .rw-search-title {
    font-size: 15px;
    line-height: 1.2;
    margin-bottom: 10px;
    text-align: center;
  }

  .resources-redesign-scope .rw-search-row {
    gap: 10px;
  }
 .resources-redesign-scope .rw-mobile-search-results {
    position: relative;
    z-index: 1;
    margin-top: 0;
  }
  .resources-redesign-scope .rw-search-input {
    height: 46px;
    padding: 0 40px 0 14px;
    border-radius: 12px;
    font-size: 15px;
  }

  .resources-redesign-scope .rw-search-input::placeholder {
    font-size: 14px;
  }

  .resources-redesign-scope .rw-search-btn,
  .resources-redesign-scope .rw-browse-all-btn {
    min-height: 44px;
    border-radius: 12px;
    font-size: 15px;
  }

  .resources-redesign-scope .rw-sidebar-card {
    padding: 10px;
    border-radius: 16px;
  }

  .resources-redesign-scope .rw-tree.level-0 {
    gap: 10px;
  }

  .resources-redesign-scope .rw-leaf-link,
  .resources-redesign-scope .rw-leaf-btn,
  .resources-redesign-scope .rw-node-btn {
    min-height: 50px;
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 16px;
    justify-content: flex-start;
  }

  .resources-redesign-scope .rw-main-card {
    padding: 14px;
    border-radius: 16px;
    min-height: auto;
  }

  .resources-redesign-scope .rw-section-title-wrap {
    padding-bottom: 8px;
    margin-bottom: 6px;
    gap: 8px;
  }

  .resources-redesign-scope .rw-section-title {
    font-size: 22px;
    line-height: 1.15;
  }

  .resources-redesign-scope .rw-section-count-badge {
    min-height: 28px;
    padding: 0 10px;
    font-size: 12px;
  }

  .resources-redesign-scope .rw-result {
    margin-bottom: 10px;
    border-radius: 14px;
  }

  .resources-redesign-scope .rw-result-link {
    padding: 14px;
  }

  .resources-redesign-scope .rw-result-title-text {
    font-size: 16px;
  }

  .resources-redesign-scope .rw-result-meta {
    font-size: 11px;
  }

  .resources-redesign-scope .rw-result-date,
  .resources-redesign-scope .rw-item-date,
  .resources-redesign-scope .rw-article-date {
    font-size: 13px;
  }

  .resources-redesign-scope .bg-primary {
    width: calc(100% - 20px);
    margin: 0 auto 15px;
    padding: 11px 14px !important;
    border-radius: 12px;
    font-size: 12px;
    text-align: center;
  }
  .resources-redesign-scope .rw-subheader-label {
  text-align: center;
  padding: 12px 0;
}

.resources-redesign-scope .rw-subheader-label .rw-item-title {
  display: block !important;
  width: 100%;
  font-size: 20px !important;
  font-weight: 800;
  text-align: center !important;
  border-bottom: 0px solid var(--rw-border) !important;
  padding-bottom: 8px;
  border: none !important;
  color: var(--primary-blue-color) !important;
}
}

@media (max-width: 640px) {
  .resources-redesign-scope {
    padding: 18px 0 28px;
  }

  .resources-redesign-scope .rw-layout {
    padding: 0 10px;
  }

  .resources-redesign-scope .rw-search-card,
  .resources-redesign-scope .rw-main-card,
  .resources-redesign-scope .rw-sidebar-card {
    border-radius: 16px;
  }

  .resources-redesign-scope .rw-search-title {
    font-size: 15px;
    margin-bottom: 2px;
  }

  .resources-redesign-scope .rw-result-title-text {
    font-size: 16px;
  }

  .resources-redesign-scope .rw-result-meta {
    font-size: 11px;
  }

  .resources-redesign-scope .rw-browse-all-title {
    font-size: 22px;
  }

  .resources-redesign-scope .rw-browse-all-table {
    border-spacing: 0 12px;
  }

  .resources-redesign-scope .rw-browse-all-table .rw-item-link,
  .resources-redesign-scope .rw-browse-all-table .rw-article-link,
  .resources-redesign-scope .rw-browse-all-table .rw-item-label,
  .resources-redesign-scope .rw-result-link {
    padding: 14px;
  }
}
@media (max-width: 900px) {
  .resources-redesign-scope .rw-layout {
    display: block;
    padding: 0 12px;
  }

  .resources-redesign-scope .rw-sidebar {
    position: static;
    top: auto;
    display: block;
    z-index: auto;
    margin-bottom: 14px;
  }

  .resources-redesign-scope .rw-search-card {
    position: sticky;
    top: 0;
    z-index: 1002;
    margin-bottom: 12px;
    padding: 14px;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(16, 35, 28, 0.08);
  }

  .resources-redesign-scope .rw-search-title {
    font-size: 14px;
    text-align: center;
    margin-bottom: 4px;
  }

  .resources-redesign-scope .rw-search-input {
    height: 46px;
    font-size: 16px;
    border-radius: 14px;
    padding: 0 40px 0 14px;
  }

  .resources-redesign-scope .rw-search-btn,
  .resources-redesign-scope .rw-browse-all-btn {
    height: 44px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
  }

  /* Turn category list into horizontal mobile tabs */
  .resources-redesign-scope .rw-sidebar-card:has(#rwTree) {
    padding: 0;
    border: 0;
    box-shadow: none;
    background: transparent;
  }

  .resources-redesign-scope #rwTree.level-0 {
    flex-direction: row;
    gap: 10px;
    overflow-x: auto;
    padding: 4px 2px 8px;
    margin: 0;
    scrollbar-width: none;
  }

  .resources-redesign-scope #rwTree.level-0::-webkit-scrollbar {
    display: none;
  }

  .resources-redesign-scope #rwTree .rw-leaf {
    flex: 0 0 auto;
  }

  .resources-redesign-scope #rwTree .rw-leaf-link,
  .resources-redesign-scope #rwTree .rw-leaf-btn {
    min-height: 46px;
    padding: 0 16px;
    border-radius: 14px;
    border: 1px solid var(--rw-border);
    background: #ffffff;
    color: #17372c;
    font-size: 15px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(16, 35, 28, 0.05);
  }

  .resources-redesign-scope #rwTree .rw-leaf-link.is-active,
  .resources-redesign-scope #rwTree .rw-leaf-btn.is-active {
    background: #3BB54A !important;
    color: #fff !important;
    border-color: #3BB54A !important;
  }

  .resources-redesign-scope .rw-main {
    width: 100%;
  }

  .resources-redesign-scope .rw-main-card {
    padding: 14px;
    min-height: unset;
    border-radius: 18px;
    box-shadow: 0 8px 22px rgba(16, 35, 28, 0.07);
  }

  .resources-redesign-scope .rw-section-title-wrap {
    padding-bottom: 10px;
    margin-bottom: 6px;
    justify-content: center;
  }

  .resources-redesign-scope .rw-section-title {
    font-size: 24px;
    text-align: center;
    padding-bottom: 10px;
  }

  .resources-redesign-scope .rw-section-count-badge {
    display: none;
  }

  .resources-redesign-scope .rw-item-link,
  .resources-redesign-scope .rw-article-link,
  .resources-redesign-scope .rw-item-label {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    padding: 14px 12px;
    border-radius: 14px;
    background: #ffffff;
    border: 1px solid #e5efea;
  }

  .resources-redesign-scope .rw-item-title,
  .resources-redesign-scope .rw-article-title {
    font-size: 17px;
    line-height: 1.35;
    font-weight: 800;
  }

  .resources-redesign-scope .rw-item-date,
  .resources-redesign-scope .rw-article-date {
    margin-left: 0;
    font-size: 13px;
    font-weight: 700;
    color: var(--rw-text-soft);
    text-align: left;
    white-space: normal;
  }

  .resources-redesign-scope .rw-result {
    border-radius: 16px;
    margin-bottom: 10px;
    box-shadow: 0 5px 14px rgba(16, 35, 28, 0.06);
  }

  .resources-redesign-scope .rw-result-link {
    padding: 14px;
  }

  .resources-redesign-scope .rw-result-head {
    flex-direction: column;
    gap: 6px;
  }

  .resources-redesign-scope .rw-result-title-text {
    font-size: 18px;
    line-height: 1.3;
  }

  .resources-redesign-scope .rw-result-date {
    font-size: 14px;
    margin-left: 0;
    text-align: left;
    color: var(--rw-text-soft);
  }

  .resources-redesign-scope .rw-result-meta {
    display: block;
    font-size: 12px;
    margin-top: 4px;
  }

  .resources-redesign-scope .rw-special-item {
    grid-template-columns: 1fr;
    gap: 12px;
    padding: 14px;
    border-radius: 16px;
  }

  .resources-redesign-scope .rw-special-media img {
    max-width: 100%;
    width: 100%;
    border-radius: 12px;
  }

  .resources-redesign-scope .rw-special-title {
    font-size: 18px;
    text-align: left;
  }

  .resources-redesign-scope .rw-special-action {
  justify-content: flex-end;
  }

  .resources-redesign-scope .rw-mini-action {
    width: 100%;
    min-height: 44px;
    border-radius: 12px;
  }

  .resources-redesign-scope .rw-mobile-search-results {
    display: block;
    margin-top: 10px;
  }

  .resources-redesign-scope .rw-subheader-label .rw-item-title,
  .resources-redesign-scope .rw-subheader-link .rw-item-title,
  .resources-redesign-scope .rw-hardcoded-subheader-label .rw-item-title {
    font-size: 18px;
    text-align: left;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--rw-border);
  }
}
@media (max-width: 640px) {
  .resources-redesign-scope .rw-sidebar {
    display: block;
    gap: 0;
  }


  .resources-redesign-scope .rw-search-title {
    font-size: 14px;
  }

  .resources-redesign-scope .rw-search-btn,
  .resources-redesign-scope .rw-browse-all-btn,
  .resources-redesign-scope .rw-leaf-link,
  .resources-redesign-scope .rw-leaf-btn,
  .resources-redesign-scope .rw-node-btn {
    font-size: 13px;
  }

  .resources-redesign-scope .rw-sidebar > .rw-search-card,
  .resources-redesign-scope .rw-sidebar > .rw-sidebar-card:not(.rw-search-card) {
    padding: 12px;
  }
}

/* Tablet / larger mobile: keep horizontal scroll */
@media (max-width: 900px) and (min-width: 641px) {
  .resources-redesign-scope .rw-sidebar-card:has(#rwTree) {
    padding: 0 !important;
    border: 0 !important;
    box-shadow: none !important;
    background: transparent !important;
    overflow: visible !important;
  }

  .resources-redesign-scope #rwTree.level-0 {
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    gap: 10px !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    padding: 4px 0 10px !important;
    margin: 0 !important;
    scrollbar-width: thin;
    -webkit-overflow-scrolling: touch;
  }

  .resources-redesign-scope #rwTree .rw-leaf {
    flex: 0 0 auto !important;
    margin: 0 !important;
  }

  .resources-redesign-scope #rwTree .rw-leaf-link,
  .resources-redesign-scope #rwTree .rw-leaf-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    min-width: max-content !important;
    min-height: 46px !important;
    padding: 0 16px !important;
    border-radius: 14px !important;
    white-space: nowrap !important;
    font-size: 14px !important;
    font-weight: 800 !important;
  }
}

/* Small phones: switch to 2-column grid */
@media (max-width: 640px) and (min-width: 481px) {
  .resources-redesign-scope .rw-sidebar-card:has(#rwTree) {
    padding: 0 !important;
    border: 0 !important;
    box-shadow: none !important;
    background: transparent !important;
  }

  .resources-redesign-scope #rwTree.level-0 {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 10px !important;
    overflow: visible !important;
    padding: 0 !important;
    margin: 0 !important;
  }

  .resources-redesign-scope #rwTree .rw-leaf {
    margin: 0 !important;
    min-width: 0 !important;
  }

  .resources-redesign-scope #rwTree .rw-leaf-link,
  .resources-redesign-scope #rwTree .rw-leaf-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 52px !important;
    padding: 12px 10px !important;
    border-radius: 14px !important;
    white-space: normal !important;
    text-align: center !important;
    line-height: 1.2 !important;
    font-size: 14px !important;
    font-weight: 800 !important;
  }
}

@media (max-width: 480px) {

  /* Remove card styling so grid feels full-width */
  .resources-redesign-scope .rw-sidebar-card:has(#rwTree) {
    padding: 0 !important;
    border: 0 !important;
    box-shadow: none !important;
    background: transparent !important;
  }

  /* 🔥 2x2 GRID */
  .resources-redesign-scope #rwTree.level-0 {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 10px !important;
    padding: 0 !important;
    margin: 0 !important;
    overflow: visible !important;
  }

  /* Each item fits inside grid */
  .resources-redesign-scope #rwTree .rw-leaf {
    margin: 0 !important;
    min-width: 0 !important;
  }

  /* Button styling for grid */
  .resources-redesign-scope #rwTree .rw-leaf-link,
  .resources-redesign-scope #rwTree .rw-leaf-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;

    min-height: 56px !important;
    padding: 12px !important;

    border-radius: 14px !important;
    text-align: center !important;

    font-size: 14px !important;
    font-weight: 800 !important;

    white-space: normal !important;   /* allow wrap */
    line-height: 1.2 !important;
  }
}
/* ❌ RESET rows back to normal (LEFT) */
.resources-redesign-scope .rw-item-link,
.resources-redesign-scope .rw-article-link,
.resources-redesign-scope .rw-item-label {
  justify-content: flex-start !important;
  text-align: left !important;
}

/* ❌ make sure titles inside rows stay left */
.resources-redesign-scope .rw-item-title,
.resources-redesign-scope .rw-article-title {
  text-align: left !important;
  margin: 0;
}

/* ✅ ONLY center the BLUE SUBHEADER */
.resources-redesign-scope .rw-subheader-label .rw-item-title {
  text-align: center !important;
  margin: 0 auto;
  width: 100%;
}
/* remove border + background from blue header row */
.resources-redesign-scope .rw-subheader-row {
  border: none !important;
}

/* remove border from the inner container */
.resources-redesign-scope .rw-subheader-label {
  border: none !important;
  box-shadow: none !important;
  background: transparent !important;
}
.resources-redesign-scope .rw-subheader-row td {
  border: none !important;
  background: transparent !important;
}
.resources-redesign-scope .rw-subheader-label {
  padding: 10px 0;
}
    </style>
<script>
(function () {
  const root = document.getElementById("resourceWarehouse");
  if (!root) return;

  const defaultTop = <?php echo (int) $default_top_id; ?>;
  const OLIGO_SERIES_TOP_ID = "<?php echo (int)$RW_OLIGO_SERIES_TOP_ID; ?>";

  let activeTopId = String(defaultTop || "");
  let activeIsSpecialPanel = false;

const tree = root.querySelector("#rwTree");
const table = root.querySelector("#rwTable");
const resultsBox = root.querySelector("#rwSearchResults");
const searchInput = root.querySelector("#rwSearchInput");
const searchBtn = root.querySelector('[data-rw-action="runSearch"]');
const clearBtn = root.querySelector("#rwSearchClear");
const browseAllBtn = root.querySelector("#rwBrowseAllBtn");
const sidebar = root.querySelector(".rw-sidebar");
const mainCard = root.querySelector(".rw-main-card");
let mobileToggleBtn = null;
let mobileBackBtn = null;
  if (!tree || !table) return;

  const allRows = Array.from(table.querySelectorAll("tbody tr"));
  const specialPanels = Array.from(root.querySelectorAll(".rw-special-panel[data-rw-top-term]"));
  const specialItems = (window.RW_SPECIAL_ITEMS || {});
  const allArticles = Array.isArray(window.RW_ALL_ARTICLES) ? window.RW_ALL_ARTICLES : [];
const allTerms = Array.isArray(window.RW_ALL_TERMS)
  ? window.RW_ALL_TERMS.filter(item => item && item.redirect && String(item.redirect).trim() !== "")
  : [];


  const topNameById = {};
  allRows.forEach(tr => {
    if (tr.classList.contains("rw-section-row")) {
      const id = String(tr.getAttribute("data-rw-top-term") || "");
      const name = (tr.textContent || "").trim();
      if (id && name) topNameById[id] = name;
    }
  });

function getActiveSearchResultsContainer() {
  if (window.innerWidth <= 900) {
    return root.querySelector("#rwMobileSearchResults");
  }
  return root.querySelector("#rwSearchResults");
}

function setResults(html, show = true) {
  const desktopBox = root.querySelector("#rwSearchResults");
  const mobileBox = root.querySelector("#rwMobileSearchResults");
  const activeBox = getActiveSearchResultsContainer();

  if (desktopBox) {
    desktopBox.innerHTML = "";
    desktopBox.classList.remove("is-visible");
  }

  if (mobileBox) {
    mobileBox.innerHTML = "";
    mobileBox.classList.remove("is-visible");
  }

  if (!activeBox || !show || !html) return;

  activeBox.innerHTML = html;
  activeBox.classList.add("is-visible");
}

function clearAllSearchResultsContainers() {
  const desktopBox = document.getElementById("rwSearchResults");
  const mobileBox = document.getElementById("rwMobileSearchResults");

  if (desktopBox) {
    desktopBox.innerHTML = "";
    desktopBox.classList.remove("is-visible");
  }

  if (mobileBox) {
    mobileBox.innerHTML = "";
    mobileBox.classList.remove("is-visible");
  }
}
function normalizeText(s) {
  return String(s || "")
    .toLowerCase()
    .normalize("NFKD")
    .replace(/₀/g, "0")
    .replace(/₁/g, "1")
    .replace(/₂/g, "2")
    .replace(/₃/g, "3")
    .replace(/₄/g, "4")
    .replace(/₅/g, "5")
    .replace(/₆/g, "6")
    .replace(/₇/g, "7")
    .replace(/₈/g, "8")
    .replace(/₉/g, "9")
    .replace(/ₐ/g, "a")
    .replace(/ₑ/g, "e")
    .replace(/ₒ/g, "o")
    .replace(/ₛ/g, "s")
    .replace(/ₜ/g, "t")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/\s+/g, " ")
    .trim();
}
function scrollToContent() {
  if (!isMobileView()) return;

  const target =
    root.querySelector("#rwMobileSearchResults.is-visible") ||
    root.querySelector("#rwSearchResults.is-visible") ||
    root.querySelector(".rw-special-panel:not([style*='display:none'])") ||
    root.querySelector('.rw-section-row:not([style*="display: none"])');

  if (!target) return;

  const adminBar = document.getElementById("wpadminbar");
  const adminOffset = adminBar ? adminBar.offsetHeight : 0;
  const rect = target.getBoundingClientRect();
  const absoluteTop = window.pageYOffset + rect.top;

  window.scrollTo({
    top: Math.max(0, absoluteTop - adminOffset - 12),
    behavior: "smooth"
  });
}
function goToContentMobile() {
  if (window.innerWidth > 900) return;

  setTimeout(() => {
    scrollToContent();
  }, 50);
}
function setSearchStatus(message, state) {
  const statusEl = document.getElementById("rwSearchStatus");
  if (!statusEl) return;

  statusEl.textContent = message || "";
  statusEl.classList.remove("is-empty", "is-success");

  if (state === "empty") {
    statusEl.classList.add("is-empty");
  } else if (state === "success") {
    statusEl.classList.add("is-success");
  }
}
  function escapeHtml(s) {
    return String(s || "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }
function isMobileView() {
  return window.innerWidth <= 900;
}

function ensureMobileControls() {
  if (!sidebar || !mainCard) return;

  const existingToggle = root.querySelector(".rw-mobile-sidebar-toggle");
  if (existingToggle) {
    existingToggle.remove();
  }

  if (!mobileBackBtn) {
    mobileBackBtn = document.createElement("button");
    mobileBackBtn.type = "button";
    mobileBackBtn.className = "rw-mobile-back-to-menu";

    mobileBackBtn.addEventListener("click", function () {
      if (!sidebar) return;
      sidebar.classList.remove("is-collapsed");

      setTimeout(() => {
        sidebar.scrollIntoView({
          behavior: "smooth",
          block: "start"
        });
      }, 50);
    });

    mainCard.insertBefore(mobileBackBtn, mainCard.firstChild);
  }
}
function restoreDefaultRightPanel() {
  const outsideBox = document.getElementById("rwBrowseAllOutside");
  const browseBody = document.getElementById("rwBrowseAllBody");
  const mainWrap = document.getElementById("rwMainTableWrap");

  setResults("", false);

  if (outsideBox) {
    outsideBox.hidden = true;
    outsideBox.style.display = "none";
  }

  if (browseBody) {
    browseBody.innerHTML = "";
  }

  specialPanels.forEach(panel => {
    panel.style.display = "none";
  });

  if (mainWrap) {
    mainWrap.style.display = "";
  }

  if (table) {
    table.style.display = "";
  }

  if (browseAllBtn) {
    browseAllBtn.classList.remove("is-active");
  }

  const fallbackTopId =
    activeTopId ||
    window.RW_DEFAULT_TOP_ID ||
    (allRows.find(row => row.classList.contains("rw-section-row"))?.getAttribute("data-rw-top-term")) ||
    "";

  if (fallbackTopId) {
    activeTopId = String(fallbackTopId);
    showOnlyTop(activeTopId);
  } else {
    allRows.forEach(row => {
      row.style.display = "";
    });
  }
}
function updateMobileUiState() {
  ensureMobileControls();

  if (!sidebar) return;

  if (isMobileView()) {
    if (mobileToggleBtn) {
      if (sidebar.classList.contains("is-collapsed")) {
        mobileToggleBtn.classList.remove("is-hidden");
      } else {
        mobileToggleBtn.classList.add("is-hidden");
      }
    }

    if (mobileBackBtn) {
      mobileBackBtn.style.display = "inline-flex";
    }
  } else {
    sidebar.classList.remove("is-collapsed");

    if (mobileToggleBtn) {
      mobileToggleBtn.classList.add("is-hidden");
    }

    if (mobileBackBtn) {
      mobileBackBtn.style.display = "none";
    }
  }
}

function collapseSidebarOnMobile() {
  if (!isMobileView() || !sidebar) return;
  sidebar.classList.add("is-collapsed");
  updateMobileUiState();
}

function expandSidebarOnMobile() {
  if (!isMobileView() || !sidebar) return;
  sidebar.classList.remove("is-collapsed");
  updateMobileUiState();
}


function getActiveResultsContainer() {
  const mobileBox = document.getElementById("rwMobileSearchResults");
  const isMobile = window.innerWidth <= 900;

  if (isMobile && mobileBox) {
    return mobileBox;
  }

  return document.getElementById("rwSearchResults");
}
function setResults(html, hasResults = true) {
  const desktopBox = document.getElementById("rwSearchResults");
  const mobileBox = document.getElementById("rwMobileSearchResults");
  const targetBox = getActiveResultsContainer();

  // clear BOTH containers first
  if (desktopBox) {
    desktopBox.innerHTML = "";
    desktopBox.classList.remove("is-visible");
  }

  if (mobileBox) {
    mobileBox.innerHTML = "";
    mobileBox.classList.remove("is-visible");
  }

  if (!html) return;

  // inject into correct container
  targetBox.innerHTML = `
    <div class="rw-search-results is-visible">
      ${html}
    </div>
  `;

  targetBox.classList.add("is-visible");
}

  function ensureNoResultsRow(show) {
    let row = table.querySelector(".rw-no-results-row");
    if (!show) {
      if (row) row.remove();
      return;
    }

    if (!row) {
      row = document.createElement("tr");
      row.className = "rw-no-results-row";
      row.innerHTML = '<td><em>No articles found in this section.</em></td>';
      table.querySelector("tbody").appendChild(row);
    }

    row.style.display = "";
  }

  function toggleGroup(toggleKey) {
    const key = String(toggleKey || "");
    if (!key) return;

    const kids = allRows.filter(r => r.getAttribute("data-parent") === key);
    if (!kids.length) return;

    const anyVisible = kids.some(r => getComputedStyle(r).display !== "none");
    kids.forEach(r => {
      r.style.display = anyVisible ? "none" : "";
    });
  }

function setActiveTop(topId) {
  activeTopId = String(topId || "");

  const brochureTopId = String(<?php echo (int)$RW_BROCHURES_TOP_ID; ?> || "");
  const posterTopId = String(<?php echo (int)$RW_POSTERS_TOP_ID; ?> || "");

  activeIsSpecialPanel =
    activeTopId === brochureTopId ||
    activeTopId === posterTopId;

  // Clear all active states
  clearActiveSidebarState();

  // 🔥 Find ALL matching sidebar items (btns + links)
  const activeItems = tree.querySelectorAll(
    '[data-rw-top-term="' + CSS.escape(activeTopId) + '"]'
  );

  activeItems.forEach(el => {
    if (
      el.classList.contains("rw-leaf-btn") ||
      el.classList.contains("rw-leaf-link") ||
      el.classList.contains("rw-node-btn")
    ) {
      el.classList.add("is-active");
    }
  });

  // Remove browse all active
  if (browseAllBtn) {
    browseAllBtn.classList.remove("is-active");
  }
}

function showOnlyTop(topId) {
  const tid = String(topId || "");
  if (!tid) return;

  const resultsBox = document.getElementById("rwSearchResults");
  const searchInput = document.getElementById("rwSearchInput");
  const clearBtn = document.getElementById("rwSearchClear");
  const outsideBox = document.getElementById("rwBrowseAllOutside");
  const browseBody = document.getElementById("rwBrowseAllBody");
  const browseAllBtn = document.getElementById("rwBrowseAllBtn");
  const mainWrap = document.getElementById("rwMainTableWrap");
  const brochuresPanel = document.getElementById("rwBrochuresPanel");
  const postersPanel = document.getElementById("rwPostersPanel");

  const brochureTopId = String(<?php echo (int)$RW_BROCHURES_TOP_ID; ?> || "");
  const posterTopId = String(<?php echo (int)$RW_POSTERS_TOP_ID; ?> || "");

  if (!outsideBox || !browseBody) return;

  // reset other views
  if (resultsBox) {
    resultsBox.innerHTML = "";
    resultsBox.classList.remove("is-visible");
  }

  if (searchInput) searchInput.value = "";
  if (clearBtn) clearBtn.style.display = "none";

  if (mainWrap) {
    mainWrap.hidden = true;
    mainWrap.style.display = "none";
  }

  if (brochuresPanel) brochuresPanel.style.display = "none";
  if (postersPanel) postersPanel.style.display = "none";

  if (browseAllBtn) {
    browseAllBtn.classList.remove("is-active");
  }

  // special panels
  if (tid === brochureTopId) {
    if (outsideBox) outsideBox.hidden = true;
    if (brochuresPanel) brochuresPanel.style.display = "grid";
    return;
  }

  if (tid === posterTopId) {
    if (outsideBox) outsideBox.hidden = true;
    if (postersPanel) postersPanel.style.display = "grid";
    return;
  }

  // render category using the SAME browse-all style container
  outsideBox.hidden = false;
  outsideBox.style.display = "";
  browseBody.innerHTML = "";

  const allRows = Array.from(document.querySelectorAll("#rwTable tbody tr"));
  const matchingRows = [];
  let totalArticles = 0;

  allRows.forEach(row => {
    const rowTop = String(row.getAttribute("data-rw-top-term") || "");
    if (rowTop !== tid) return;

    const isSectionRow = row.classList.contains("rw-section-row");
    const isParentRow = row.classList.contains("rw-parent-row");
    const isArticleRow = row.classList.contains("rw-article-row");

    if (!isSectionRow && !isParentRow && !isArticleRow) return;

    const clone = row.cloneNode(true);
    clone.style.display = "";
    clone.removeAttribute("style");

    if (isParentRow && !clone.classList.contains("rw-article-row")) {
      clone.classList.add("rw-article-row");
    }

    if (isParentRow || isArticleRow) {
      totalArticles++;
    }

    matchingRows.push(clone.outerHTML);
  });

  if (!matchingRows.length) {
    browseBody.innerHTML = '<tr><td><div class="rw-no-results-box">No resources found.</div></td></tr>';
    return;
  }

  browseBody.innerHTML = matchingRows.join("");
}

function splitTitleAndDate(rawTitle) {
  if (!rawTitle) return { title: "", date: "" };

  const match = rawTitle.match(/^(.*?)(\d{1,2}\/\d{1,2}\/\d{4})$/);

  if (match) {
    return {
      title: match[1].trim(),
      date: match[2]
    };
  }

  return { title: rawTitle, date: "" };
}
function renderSearchResults(items, rawQuery) {
  if (!items.length) {
    setResults('<div class="rw-no-results-box">No results for "' + escapeHtml(rawQuery) + '".</div>', true);
    return;
  }

  const html = items.map(h => {
    const typeLabel =
      h.type === "brochures" ? "Brochure" :
      h.type === "posters" ? "Poster" :
      "Article";

    const parts = splitTitleAndDate(h.title);
    const cleanTitle = parts.title;
    const detectedDate = parts.date || h.date_posted;

    return (
      '<div class="rw-result">' +
        '<a class="rw-result-link" data-rw-type="' + escapeHtml(typeLabel) + '" href="' + escapeHtml(h.href) + '" target="_blank" rel="noopener">' +
          '<div class="rw-result-head">' +
            '<div class="rw-result-title">' +
              '<span class="rw-result-title-text">' + escapeHtml(cleanTitle) + '</span>' +
              (h.is_new ? '<span class="rw-new-badge">NEW</span>' : '') +
            '</div>' +
            (detectedDate
              ? '<div class="rw-result-date">' + escapeHtml(detectedDate) + '</div>'
              : '') +
          '</div>' +
          '<div class="rw-result-meta">' +
            escapeHtml(h.meta || "") +
          '</div>' +
        '</a>' +
      '</div>'
    );
  }).join("");

  setResults(html, true);
}

function parseDateToTimestamp(dateStr) {
  const raw = String(dateStr || "").trim();
  if (!raw) return 0;

  const direct = Date.parse(raw);
  if (!Number.isNaN(direct)) return direct;

  const parts = raw.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
  if (parts) {
    const month = parseInt(parts[1], 10) - 1;
    const day = parseInt(parts[2], 10);
    const year = parseInt(parts[3], 10);
    return new Date(year, month, day).getTime();
  }

  return 0;
}

function buildSearchableTitle(title) {
  const normalized = normalizeText(title);

  return [
    normalized,
    normalized.replace(/\b18o\b/g, "18"),
    normalized.replace(/\b34s\b/g, "34")
  ].join(" ");
}

function restoreActivePanel() {
  const outsideBox = document.getElementById("rwBrowseAllOutside");
  const browseBody = document.getElementById("rwBrowseAllBody");
  const mainWrap = document.getElementById("rwMainTableWrap");

  if (resultsBox) {
    resultsBox.innerHTML = "";
    resultsBox.classList.remove("is-visible");
    resultsBox.style.display = "none";
  }

  if (outsideBox) {
    outsideBox.hidden = true;
    outsideBox.style.display = "none";
  }

  if (browseBody) {
    browseBody.innerHTML = "";
  }

  specialPanels.forEach(panel => {
    panel.style.display = "none";
  });

  if (mainWrap) {
    mainWrap.style.display = "";
  }

  if (table) {
    table.style.display = "";
  }

  if (browseAllBtn) {
    browseAllBtn.classList.remove("is-active");
  }

  showOnlyTop(activeTopId);
}

function applySearch(rawQuery) {
  const q = normalizeText(rawQuery);

  if (!q) {
    restoreDefaultRightPanel();
    setSearchStatus("", "");
    return;
  }

  specialPanels.forEach(p => {
    p.style.display = "none";
  });

  const outsideBox = document.getElementById("rwBrowseAllOutside");
  if (outsideBox) {
    outsideBox.hidden = true;
    outsideBox.style.display = "none";
  }

  const mainWrap = document.getElementById("rwMainTableWrap");
  if (mainWrap) {
    mainWrap.style.display = "none";
  }


  const hits = [];

  const allArticles = Array.isArray(window.RW_ALL_ARTICLES) ? window.RW_ALL_ARTICLES : [];

  allArticles.forEach(item => {
    const title = String(item.title || "").trim();
    const href = String(item.href || "").trim();
    const meta = String(item.meta || "Articles").trim();
    const datePosted = String(item.date_posted || "").trim();
    const tags = String(item.tags || "").trim();
    const terms = String(item.terms || "").trim();

    if (!title || !href) return;

    const haystack = normalizeText(
      [title].filter(Boolean).join(" ")
    );

    if (!haystack.includes(q)) return;

    hits.push({
      type: "article",
      title,
      href,
      meta,
      date_posted: datePosted,
      is_new: !!item.is_new
    });
  });

  ["brochures", "posters"].forEach(kind => {
    const arr = Array.isArray(specialItems[kind]) ? specialItems[kind] : [];

    arr.forEach(item => {
      const title = String(item.title || "").trim();
      const href = String(item.href || "").trim();
      const meta = String(item.section || (kind === "brochures" ? "Brochures" : "Posters")).trim();
      const datePosted = String(item.date_posted || "").trim();

      if (!title || !href) return;

      const haystack = buildSearchableTitle(title);

      if (!haystack.includes(q)) return;

      hits.push({
        type: kind,
        title,
        href,
        meta,
        date_posted: datePosted
      });
    });
  });
const dedupedHits = new Map();

hits.forEach(item => {
  const key = String(item.title || "").trim().toLowerCase();
  if (!key) return;

  const existing = dedupedHits.get(key);

  if (!existing) {
    dedupedHits.set(key, item);
    return;
  }

  const existingHasDate = !!existing.date_posted;
  const currentHasDate = !!item.date_posted;

  const existingTs = existingHasDate ? parseDateToTimestamp(existing.date_posted) : 0;
  const currentTs = currentHasDate ? parseDateToTimestamp(item.date_posted) : 0;

  if (!existingHasDate && currentHasDate) {
    dedupedHits.set(key, item);
    return;
  }

  if (existingHasDate && currentHasDate && currentTs > existingTs) {
    dedupedHits.set(key, item);
  }
});

hits.length = 0;
hits.push(...dedupedHits.values());
  hits.sort((a, b) => {
    const aTs = parseDateToTimestamp(a.date_posted);
    const bTs = parseDateToTimestamp(b.date_posted);

    if (aTs === bTs) {
      return String(a.title || "").localeCompare(String(b.title || ""));
    }

    return bTs - aTs;
  });

  renderSearchResults(hits, rawQuery);

  if (hits.length === 0) {
    setSearchStatus('No results found for "' + rawQuery + '"', "empty");
  } else if (hits.length === 1) {
    setSearchStatus('1 result found for "' + rawQuery + '"', "success");
  } else {
    setSearchStatus(hits.length + ' results found for "' + rawQuery + '"', "success");
  }

  goToContentMobile();
}

function hideBrowseAll() {
  const outsideBox = document.getElementById("rwBrowseAllOutside");
  const browseBody = document.getElementById("rwBrowseAllBody");
  const mainTableWrap = document.getElementById("rwMainTableWrap");

  if (outsideBox) outsideBox.hidden = true;
  if (browseBody) browseBody.innerHTML = "";
  if (mainTableWrap) mainTableWrap.style.display = "";
}

function clearSearch() {
  if (!searchInput) return;

  searchInput.value = "";

  if (clearBtn) {
    clearBtn.style.display = "none";
  }

  if (browseAllBtn) {
    browseAllBtn.classList.remove("is-active");
  }

  setResults("", false);
  showOnlyTop(activeTopId);
}
function clearSearchForNavigation() {
  if (!searchInput) return;

  const outsideBox = document.getElementById("rwBrowseAllOutside");
  const mainWrap = document.getElementById("rwMainTableWrap");
  const mobileBox = document.getElementById("rwMobileSearchResults");

  searchInput.value = "";
  setResults("", false);
  setSearchStatus("", "");

  if (mobileBox) {
    mobileBox.innerHTML = "";
    mobileBox.classList.remove("is-visible");
  }

  table.style.display = "";
  specialPanels.forEach(p => {
    p.style.display = "none";
  });

  if (outsideBox) {
  const browseBody = document.getElementById("rwBrowseAllBody");
  if (browseBody) {
    browseBody.innerHTML = "";
  }
  outsideBox.hidden = true;
  outsideBox.style.display = "none";
}

  if (mainWrap) {
    mainWrap.style.display = "";
  }

  if (clearBtn) {
    clearBtn.style.display = "none";
  }
}

function normalizeSearchText(value) {
  return String(value || "")
    .toLowerCase()
    .normalize("NFKD")
    .replace(/[₀]/g, "0")
    .replace(/[₁]/g, "1")
    .replace(/[₂]/g, "2")
    .replace(/[₃]/g, "3")
    .replace(/[₄]/g, "4")
    .replace(/[₅]/g, "5")
    .replace(/[₆]/g, "6")
    .replace(/[₇]/g, "7")
    .replace(/[₈]/g, "8")
    .replace(/[₉]/g, "9")
    .replace(/[ₐ]/g, "a")
    .replace(/[ₑ]/g, "e")
    .replace(/[ₒ]/g, "o")
    .replace(/[ₛ]/g, "s")
    .replace(/[^\w\s-]/g, " ")
    .replace(/\s+/g, " ")
    .trim();
}
function setActiveSidebarItem(el) {
  document.querySelectorAll(".rw-leaf-link, .rw-leaf-btn").forEach(item => {
    item.classList.remove("is-active");
  });

  if (el) {
    el.classList.add("is-active");
  }
}
function runSearch() {
  if (!searchInput) return;

  clearActiveSidebarState();
  if (browseAllBtn) {
    browseAllBtn.classList.remove("is-active");
  }

  applySearch(searchInput.value);
  goToContentMobile();
}

tree.addEventListener("click", function (e) {
  const leafBtn = e.target.closest(".rw-leaf-btn");
  const leafLink = e.target.closest(".rw-leaf-link");
  const nodeBtn = e.target.closest(".rw-node-btn");

  if (nodeBtn) {
    const topId = nodeBtn.getAttribute("data-rw-top-term");
    if (topId) {
      clearSearchForNavigation();
      setActiveTop(topId);
      showOnlyTop(topId);
      goToContentMobile();
    }
    return;
  }

if (leafBtn) {
  const topId = leafBtn.getAttribute("data-rw-top-term");
  if (topId) {
    clearSearchForNavigation();
    showOnlyTop(topId);
    setActiveTop(topId);
    goToContentMobile();
  }
  return;
}

if (leafLink) {
  e.preventDefault();

  const topId = leafLink.getAttribute("data-rw-top-term");
  if (topId) {
    clearSearchForNavigation();
    setActiveTop(topId);
    showOnlyTop(topId);
    goToContentMobile();
  }
  return;
}
});

if (searchBtn) {
  searchBtn.addEventListener("click", runSearch);
}

if (searchInput) {
  searchInput.addEventListener("input", function () {
    if (browseAllBtn) {
      browseAllBtn.classList.remove("is-active");
    }

    applySearch(this.value);

    if (clearBtn) {
      clearBtn.style.display = this.value.trim() ? "inline-flex" : "none";
    }
  });

  searchInput.addEventListener("keydown", function (e) {
    if (e.key === "Enter") {
      e.preventDefault();
      runSearch();
    }

    if (e.key === "Escape") {
      e.preventDefault();
      clearSearch();
    }
  });
}

document.addEventListener("click", function (e) {
  const btn = e.target.closest("#rwBrowseAllBtn");
  if (!btn) return;

  clearActiveSidebarState();

  btn.classList.add("is-active");

  showBrowseAll();
  goToContentMobile();
});

let rwSearchTimer = null;

if (searchInput) {
  searchInput.addEventListener("input", function () {
    const value = searchInput.value.trim();

    if (clearBtn) {
      clearBtn.style.display = value ? "flex" : "none";
    }

    clearTimeout(rwSearchTimer);

    if (!value) {
      restoreDefaultRightPanel();
      setSearchStatus("", "");
      return;
    }

    rwSearchTimer = setTimeout(function () {
      applySearch(value);
    }, 250);
  });
}

const hash = (window.location.hash || "").replace("#", "").toLowerCase();
let opened = false;

if (hash === "brochures" && <?php echo (int)$RW_BROCHURES_TOP_ID; ?>) {
  const tid = String(<?php echo (int)$RW_BROCHURES_TOP_ID; ?>);
  showOnlyTop(tid);
  setActiveTop(tid);
  opened = true;
} else if (hash === "posters" && <?php echo (int)$RW_POSTERS_TOP_ID; ?>) {
  const tid = String(<?php echo (int)$RW_POSTERS_TOP_ID; ?>);
  showOnlyTop(tid);
  setActiveTop(tid);
  opened = true;
}

if (!opened && defaultTop) {
  const tid = String(defaultTop);
  showOnlyTop(tid);
  setActiveTop(tid);
}

if (clearBtn) {
  clearBtn.style.display = searchInput && searchInput.value.trim() ? "inline-flex" : "none";
}

ensureMobileControls();
updateMobileUiState();

window.addEventListener("resize", function () {
  updateMobileUiState();
});
})();
</script>
<script>
  window.RW_DEFAULT_TOP_ID = null;
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const browseBtn = document.getElementById("rwBrowseAllBtn");
  if (browseBtn) {
    browseBtn.click();
  }
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const isSubscribed = localStorage.getItem("rwSubscribed") === "true";

  const hash = (window.location.hash || "").toLowerCase();

  // Only run if user is subscribed
  if (!isSubscribed) return;

  if (hash === "#brochures") {
    openBrochures();
  }

  if (hash === "#posters") {
    openPosters();
  }

  function openBrochures() {
    const panel = document.getElementById("rwBrochuresPanel");
    const table = document.getElementById("rwMainTableWrap");

    if (panel) panel.style.display = "grid";
    if (table) table.style.display = "none";

    setActiveSidebar("brochures");
  }

  function openPosters() {
    const panel = document.getElementById("rwPostersPanel");
    const table = document.getElementById("rwMainTableWrap");

    if (panel) panel.style.display = "grid";
    if (table) table.style.display = "none";

    setActiveSidebar("posters");
  }

  function setActiveSidebar(type) {
    document.querySelectorAll(".rw-leaf-link, .rw-leaf-btn").forEach(el => {
      el.classList.remove("is-active");
    });

    const target = document.querySelector(`[data-rw-term][href*="${type}"]`);
    if (target) target.classList.add("is-active");
  }
});
</script>
<?php wp_footer(); ?>
</body>
</html>