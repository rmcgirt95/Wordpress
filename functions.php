
<?php
error_log('FUNCTIONS PHP LOADED 2026-04-09 12:00 PM');
// style and scripts
add_action('wp_enqueue_scripts', 'bootscore_child_enqueue_styles');


function bootscore_child_enqueue_styles() {

  // style.css
  wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

  // Compiled main.css
  $modified_bootscoreChildCss = date('YmdHi', filemtime(get_stylesheet_directory() . '/css/main.css'));
  wp_enqueue_style('main', get_stylesheet_directory_uri() . '/css/main.css', array('parent-style'), $modified_bootscoreChildCss);
  wp_enqueue_style('bootstrap-icon', get_theme_file_uri('/bootstrap-icons/bootstrap-icons.min.css') );
  wp_enqueue_style('owl-carousel', get_theme_file_uri('/css/owl.carousel.min.css') );
  wp_enqueue_style('owl-carousel-default', get_theme_file_uri('/css/owl.theme.default.min.css') );

  // custom.js
  wp_enqueue_script('owl-carousel-js', get_stylesheet_directory_uri() . '/js/owl.carousel.min.js', false, '', true);
  wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/js/custom.js', false, '6.8.2.1', true);
}

add_action('wp_enqueue_scripts', function () {
    // List all templates where you want this stylesheet loaded
    $templates = array(
        'therapeutic-oligo-page.php',
        'diagnostic-oligo-page.php',
        'research-oligo-page.php',
        'rare-disease-programs-page.php',
    );

    // Check if the current page uses any of those templates
    if (is_page_template($templates)) {
        $path = get_stylesheet_directory() . '/style-pages.css';
        $ver  = file_exists($path) ? filemtime($path) : null;

        wp_enqueue_style(
            'child-pages-style',
            get_stylesheet_directory_uri() . '/style-pages.css',
            array('bootscore-style'), // load after child theme style
            $ver
        );
    }
}, 9999);

function get_location_from_ip($ip) {
    $url = "http://ip-api.com/json/{$ip}?fields=status,country,regionName,city";

    $response = wp_remote_get($url);

    if (is_wp_error($response)) {
        return '';
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if ($data && $data['status'] === 'success') {
        return $data['city'] . ', ' . $data['regionName'] . ', ' . $data['country'];
    }

    return '';
}

function format_phone_number($phone) {
    // Remove everything except numbers
    $digits = preg_replace('/\D/', '', $phone);

    // Format if 10 digits
    if (strlen($digits) === 10) {
        return sprintf('(%s) %s-%s',
            substr($digits, 0, 3),
            substr($digits, 3, 3),
            substr($digits, 6)
        );
    }

    // Fallback (return original if not 10 digits)
    return $phone;
}
function get_location_data_from_ip($ip) {
    $url = "http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,timezone";

    $response = wp_remote_get($url, array(
        'timeout' => 5,
    ));

    if (is_wp_error($response)) {
        return array(
            'location' => '',
            'timezone' => '',
        );
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (is_array($data) && isset($data['status']) && $data['status'] === 'success') {
        $location_parts = array_filter(array(
            $data['city'] ?? '',
            $data['regionName'] ?? '',
            $data['country'] ?? '',
        ));

        return array(
            'location' => implode(', ', $location_parts),
            'timezone' => $data['timezone'] ?? '',
        );
    }

    return array(
        'location' => '',
        'timezone' => '',
    );
}

function get_time_based_greeting($timezone_string = '') {
    try {
        $timezone = $timezone_string ? new DateTimeZone($timezone_string) : new DateTimeZone('America/New_York');
        $now = new DateTime('now', $timezone);
        $hour = (int) $now->format('G');

        if ($hour < 12) {
            return 'Good morning';
        }

        if ($hour < 17) {
            return 'Good afternoon';
        }

        return 'Good evening';
    } catch (Exception $e) {
        return 'Hello';
    }
}
function synoligo_modlist_assets() {



    // pass JSON URL into JS
    wp_localize_script(
        'modlist-js',
        'modlistData',
        array(
            'jsonUrl' => get_stylesheet_directory_uri() . '/assets/mods.json'
        )
    );
}
add_action('wp_enqueue_scripts', 'synoligo_modlist_assets');
function allow_authors_manage_categories() {
  $role = get_role('author');
  if ($role) {
      $role->add_cap('manage_categories'); // Allows managing categories
  }
}
add_action('init', 'allow_authors_manage_categories');

// Add a custom column to the category list table
add_filter('manage_edit-category_columns', 'add_acf_column_to_category_table');
function add_acf_column_to_category_table($columns) {
    $columns['acf_custom_field'] = 'Order Number'; // Replace with your column label
    return $columns;
}

// Populate the custom column with ACF field data
add_filter('manage_category_custom_column', 'display_acf_column_in_category_table', 10, 3);
function display_acf_column_in_category_table($content, $column_name, $term_id) {
    if ($column_name === 'acf_custom_field') {
        // Replace 'your_custom_field' with the ACF field name
        $custom_field_value = get_field('resources_categories_order', 'category_' . $term_id); 
        $content = esc_html($custom_field_value); // Output the field value
    }
    return $content;
}

// Add a custom column to the post list table
add_filter('manage_post_posts_columns', 'add_acf_column_to_post_table');
function add_acf_column_to_post_table($columns) {
    $columns['acf_custom_field'] = 'Order Number'; // Replace with your column label
    return $columns;
}

// Populate the custom column with ACF field data
add_action('manage_post_posts_custom_column', 'display_acf_column_data', 10, 2);
function display_acf_column_data($column, $post_id) {
    if ($column === 'acf_custom_field') {
        // Replace 'your_custom_field' with the ACF field name
        $custom_field_value = get_field('resources_post_order', $post_id);
        echo esc_html($custom_field_value); // Output the field value
    }
}

function capture_user_ip_on_form_submission($post_id) {
    // Check if this is a form submission
    if (get_post_type($post_id) == 'contact-entries') { // Replace 'your_post_type' with the post type of your form
        // Get the user's IP address
        $user_ip = $_SERVER['REMOTE_ADDR'];

        // Save the IP address to a custom field
        update_field('user_ip_address', $user_ip, $post_id); // Replace 'user_ip_address' with your ACF field name
    }
}
add_action('acf/save_post', 'capture_user_ip_on_form_submission', 20);


function block_multiple_ip_addresses() {
    // List of IP addresses to block
    $blocked_ips = array(
       '27.61.86.183',
		'196.188.188.92',
		'105.116.12.204',
		'197.211.58.215',
		'102.218.51.104',
		'196.191.33.33',
		'49.35.192.140',
		'42.107.224.37',
		'102.208.97.72',
		'119.155.214.128',
		'154.198.104.22',
		'202.51.69.38',
		'102.91.105.50',
		'105.120.7.33',
		'103.165.191.240',
		'103.62.144.9',
		'196.191.221.145',
		'27.34.73.21',
		'49.35.192.140',
      ///  '987.654.321.0',
        // Add more IPs as needed
    );

    // Get the user's IP address
    $user_ip = $_SERVER['REMOTE_ADDR'];

    // Check if the user's IP is in the blocked list
    if (in_array($user_ip, $blocked_ips)) {
        // Display a message or redirect the user
        wp_die('Access denied. You do not have permission to access our website.');
        exit;
    }
}
add_action('init', 'block_multiple_ip_addresses');


function synoligo_handle_application() {

  // ✅ Collect fields
  $name   = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
  $email  = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
  $position = isset($_POST['position']) ? sanitize_text_field($_POST['position']) : '';
$work_auth = isset($_POST['work_auth']) ? sanitize_text_field($_POST['work_auth']) : '';
$sponsorship = isset($_POST['sponsorship']) ? sanitize_text_field($_POST['sponsorship']) : '';
  // ✅ THIS is where cover letter goes:
  $cover_letter = isset($_POST['cover_letter']) ? sanitize_textarea_field($_POST['cover_letter']) : '';

  // ✅ Server-side “resume required” check (don’t rely only on HTML required)
  if (empty($name) || empty($email) || empty($position)) {
    wp_redirect(add_query_arg(['app_error' => 'missing_fields'], wp_get_referer()));
    exit;
  }

  if (empty($_FILES['resume']['name'])) {
    wp_redirect(add_query_arg(['app_error' => 'missing_file'], wp_get_referer()));
    exit;
  }

  // ✅ Upload resume to Media Library
  require_once ABSPATH . 'wp-admin/includes/file.php';
  require_once ABSPATH . 'wp-admin/includes/media.php';
  require_once ABSPATH . 'wp-admin/includes/image.php';

  $allowed = ['pdf','doc','docx'];
  $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $allowed, true)) {
    wp_redirect(add_query_arg(['app_error' => 'invalid_file_type'], wp_get_referer()));
    exit;
  }

  $attachment_id = media_handle_upload('resume', 0);
  if (is_wp_error($attachment_id)) {
    wp_redirect(add_query_arg(['app_error' => 'insert_attachment_failed'], wp_get_referer()));
    exit;
  }

  $resume_url = wp_get_attachment_url($attachment_id);

  // ✅ Email HR
  $to = 'hr@synoligo.com';
$subject = 'New Application: ' . $name . ' — ' . $position;

$message =
  "Name: {$name}\n" .
  "Email: {$email}\n" .
  "Position: {$position}\n\n" .

  "Work Authorization: {$work_auth}\n" .
  "Requires Sponsorship: {$sponsorship}\n\n" .

  "Cover Letter:\n{$cover_letter}\n\n" .
  "Resume: {$resume_url}\n";

  wp_mail($to, $subject, $message);

  // ✅ Back to apply page with success flag
  $redirect = add_query_arg(
    ['app_success' => '1', 'media_id' => (string)$attachment_id],
    wp_get_referer()
  );
  wp_redirect($redirect);
  exit;
}

//-----MENU
// Strip any 'dropdown-menu*' classes from <li> items (sitewide-safe).
add_filter('nav_menu_css_class', function ($classes) {
  if (!is_array($classes)) return $classes;

  foreach ($classes as $i => $c) {
    if (!is_string($c)) continue;
    if ($c === 'dropdown-menu' || strpos($c, 'dropdown-menu') === 0) {
      unset($classes[$i]);
    }
  }
  return $classes;
}, 20, 1);

// Resource Warehouse template assets (only load on redesign.php template)
add_action('wp_enqueue_scripts', function () {

  if (is_page_template('redesign.php')) {

    $css_path = get_stylesheet_directory() . '/css/resource-warehouse.css';
    $js_path  = get_stylesheet_directory() . '/js/resource-warehouse.js';

    if (file_exists($css_path)) {
      wp_enqueue_style(
        'resource-warehouse',
        get_stylesheet_directory_uri() . '/css/resource-warehouse.css',
        array('main'),
        filemtime($css_path)
      );
    }

    if (file_exists($js_path)) {
      wp_enqueue_script(
        'resource-warehouse',
        get_stylesheet_directory_uri() . '/js/resource-warehouse.js',
        array(),
        filemtime($js_path),
        true
      );
    }
  }
}, 20);

add_filter('nav_menu_submenu_css_class', function ($classes, $args, $depth) {
  // Clean defaults WP adds
  $classes = array_diff((array)$classes, ['sub-menu', 'menu']);
  // Bootstrap needs dropdown-menu on submenus
  $classes[] = 'dropdown-menu';
  // Optional: mark deeper levels, useful for positioning
  if ($depth > 0) $classes[] = 'dropdown-submenu';
  return array_unique($classes);
}, 10, 3);
add_action('init', function () {

  // CPT: Resources
  register_post_type('rw_resource', [
    'labels' => [
      'name' => 'Resources',
      'singular_name' => 'Resource',
      'add_new' => 'Add Resource',
      'add_new_item' => 'Add New Resource',
      'edit_item' => 'Edit Resource',
      'new_item' => 'New Resource',
      'view_item' => 'View Resource',
      'search_items' => 'Search Resources',
    ],
    'public' => true,
    'show_in_rest' => true,
    'menu_icon' => 'dashicons-media-document',
    'supports' => ['title', 'editor', 'excerpt', 'thumbnail'],
    'has_archive' => false,
    'rewrite' => ['slug' => 'resources'],
  ]);

  // Taxonomy: Resource Categories (hierarchical tree)
  register_taxonomy('rw_category', ['rw_resource'], [
    'labels' => [
      'name' => 'Resource Categories',
      'singular_name' => 'Resource Category',
      'search_items' => 'Search Categories',
      'all_items' => 'All Categories',
      'parent_item' => 'Parent Category',
      'parent_item_colon' => 'Parent Category:',
      'edit_item' => 'Edit Category',
      'update_item' => 'Update Category',
      'add_new_item' => 'Add New Category',
      'new_item_name' => 'New Category Name',
    ],
    'public' => true,
    'hierarchical' => true,
    'show_in_rest' => true,
    'show_admin_column' => true,
    'rewrite' => ['slug' => 'resource-category'],
  ]);

});
add_action('admin_post_nopriv_submit_application', 'syn_handle_application_submission');
add_action('admin_post_submit_application', 'syn_handle_application_submission');

add_action('rest_api_init', function () {
  register_rest_route('synoligo/v1', '/apply', array(
    'methods'  => 'POST',
    'callback' => 'syn_handle_application_rest_submission',
    'permission_callback' => '__return_true',
  ));
});

function syn_handle_application_rest_submission(WP_REST_Request $request) {
  try {

    $files = $request->get_file_params();
    $params = $request->get_params();

    $name     = isset($params['name']) ? sanitize_text_field(wp_unslash($params['name'])) : '';
    $email    = isset($params['email']) ? sanitize_email(wp_unslash($params['email'])) : '';
    $position = isset($params['position']) ? sanitize_text_field(wp_unslash($params['position'])) : '';
$work_auth = isset($params['work_auth']) ? sanitize_text_field(wp_unslash($params['work_auth'])) : '';
$sponsorship = isset($params['sponsorship']) ? sanitize_text_field(wp_unslash($params['sponsorship'])) : '';
    if ($name === '' || $email === '' || $position === '') {
      return new WP_REST_Response(array(
        'success' => false,
        'code'    => 'missing_fields'
      ), 400);
    }

    if (empty($files['resume'])) {
      return new WP_REST_Response(array(
        'success' => false,
        'code'    => 'missing_file'
      ), 400);
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $allowed_mimes = array(
      'pdf'  => 'application/pdf',
      'doc'  => 'application/msword',
      'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    );

    $uploaded = wp_handle_upload($files['resume'], array(
      'test_form' => false,
      'mimes'     => $allowed_mimes,
    ));

    if (!is_array($uploaded) || !empty($uploaded['error'])) {
      return new WP_REST_Response(array(
        'success' => false,
        'code'    => 'upload_failed',
        'debug'   => $uploaded,
      ), 400);
    }

    $file_path = $uploaded['file'];
    $file_url  = $uploaded['url'];

    /*
    -------------------------
    EMAIL TO HR
    -------------------------
    */

  $hr_to = 'hr@synoligo.com';
  $hr_subject = 'New Job Application - ' . $position . ' - ' . $name;
  $hr_message =
  "A new job application has been submitted.\n\n" .
  "Name: {$name}\n" .
  "Email: {$email}\n" .
  "Position: {$position}\n\n" .

  "Work Authorization: {$work_auth}\n" .
  "Requires Sponsorship: {$sponsorship}\n\n" .

  "Resume attached.";

    $hr_headers = array(
      'Content-Type: text/plain; charset=UTF-8',
      'Reply-To: ' . $name . ' <' . $email . '>'
    );

    $attachments = array($file_path);

    $hr_mail_sent = wp_mail($hr_to, $hr_subject, $hr_message, $hr_headers, $attachments);


    /*
    -------------------------
    CONFIRMATION EMAIL TO USER
    -------------------------
    */

    $user_subject = 'Application Received - Synoligo';

    $user_message =
      "Hi {$name},\n\n" .
      "Thank you for applying to Synoligo.\n\n" .
      "We have received your application for the position of:\n" .
      "{$position}\n\n" .
      "Our team will review your submission and contact you if there is a fit.\n\n" .
      "Best regards,\n" .
      "Synoligo HR";

    $user_headers = array(
      'Content-Type: text/plain; charset=UTF-8'
    );

    $user_mail_sent = wp_mail($email, $user_subject, $user_message, $user_headers);


    return new WP_REST_Response(array(
      'success' => true,
      'hr_email_sent' => $hr_mail_sent,
      'user_email_sent' => $user_mail_sent,
      'file_url' => $file_url
    ), 200);

  } catch (Throwable $e) {

    return new WP_REST_Response(array(
      'success' => false,
      'code'    => 'server_error',
      'message' => $e->getMessage()
    ), 500);

  }
}
/**
 * Filename-safe slug (keeps it readable, strips weird chars)
 */
function syn_slugify_filename($s) {
  $s = (string) $s;
  $s = wp_strip_all_tags($s);
  $s = preg_replace('/[^\pL\pN]+/u', '-', $s);
  $s = trim($s, '-');
  $s = strtolower($s);
  $s = preg_replace('/-+/', '-', $s);
  if ($s === '') $s = 'unknown';
  return $s;
}

add_action('init', function () {

  $labels = [
    'name'               => 'Jobs',
    'singular_name'      => 'Job',
    'menu_name'          => 'Jobs',
    'add_new'            => 'Add New',
    'add_new_item'       => 'Add New Job',
    'edit_item'          => 'Edit Job',
    'new_item'           => 'New Job',
    'view_item'          => 'View Job',
    'search_items'       => 'Search Jobs',
    'not_found'          => 'No jobs found',
    'not_found_in_trash' => 'No jobs found in Trash',
  ];

  register_post_type('job', [
    'labels'       => $labels,
    'public'       => true,
    'has_archive'  => 'jobs',
    'rewrite'      => ['slug' => 'jobs'],
    'menu_icon'    => 'dashicons-id',
    'supports'     => ['title', 'editor', 'excerpt', 'thumbnail'],
    'show_in_rest' => true,
  ]);
});
//add_action('acfe/form/render_submit/form=contact-us', function($form) {
add_action('acfe/form/render_after_fields/form=contact-us', function($form) {
    ?>
    <div class="contact-extra" style="margin-top:20px; margin-bottom: 15px; font-size:14px; line-height:1.4;">
        <label style="display:flex; align-items:flex-start; gap:10px; margin-bottom:10px;">
            <input type="checkbox" name="sms_consent" style="margin-top:4px;">
            <span>
                Optional: By checking this box, you consent to receive project and order updates from SynOligo by SMS at the number provided. 
                Message and Data rates may apply. Message frequency varies. To unsubscribe from our messages at any time, reply with STOP 
                or reach out to us at info@synoligo.com and request us to remove you from our subscription. Reply HELP for help information.
                <br>
                <a href="https://synoligo.com/privacy-policy/" target="_blank" rel="noopener noreferrer">Privacy Policy</a> & 
                <a href="https://synoligo.com/terms-and-conditions/" target="_blank" rel="noopener noreferrer">Terms</a>
            </span>
        </label>
    </div>
    <?php
}, 20);

add_action('acfe/form/submit_form/form=contact-us', function ($form) {

    error_log('FINAL CONTACT HOOK START');

    $acf = isset($_POST['acf']) ? $_POST['acf'] : [];
$referee_name = isset($_POST['custom_referee_name']) 
  ? sanitize_text_field($_POST['custom_referee_name']) 
  : '';
    $first_name = isset($acf['field_65e96187d4dab']) ? sanitize_text_field($acf['field_65e96187d4dab']) : '';
    $last_name  = isset($acf['field_65e961a0d4dac']) ? sanitize_text_field($acf['field_65e961a0d4dac']) : '';
    $email      = isset($acf['field_65e961b5d4dad']) ? sanitize_email($acf['field_65e961b5d4dad']) : '';
$raw_phone = isset($acf['field_65e961f3d4dae']) ? sanitize_text_field($acf['field_65e961f3d4dae']) : '';
$phone = format_phone_number($raw_phone);    $company    = isset($acf['field_65e96222d4daf']) ? sanitize_text_field($acf['field_65e96222d4daf']) : '';
    $how_found  = isset($acf['field_65f1f131f882e']) ? sanitize_text_field($acf['field_65f1f131f882e']) : '';
    $message    = isset($acf['field_65e96232d4db0']) ? sanitize_textarea_field($acf['field_65e96232d4db0']) : '';
    $user_ip    = !empty($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : '';
    $geo_data = get_location_data_from_ip($user_ip);
$location = $geo_data['location'];
$timezone = $geo_data['timezone'];
$greeting = get_time_based_greeting($timezone);
    $location = get_location_from_ip($user_ip);
    error_log('EMAIL DATA: ' . print_r([
        'first_name' => $first_name,
        'email' => $email
    ], true));

    /*
    -------------------------
    INTERNAL EMAIL
    -------------------------
    */

$internal_to = 'richard.mcgirt@synoligo.com';
$internal_subject = 'Contact form [' 
  . esc_html($first_name . ' ' . $last_name) 
  . ']';

$internal_headers = array(
    'Content-Type: text/html; charset=UTF-8',
    'From: Synoligo <no-reply@synoligo.com>',
);

if (!empty($email) && is_email($email)) {
    $internal_headers[] = 'Reply-To: ' . $email;
}

$internal_body = '
<table width="100%" cellpadding="0" cellspacing="0" style="font-family: Arial, sans-serif; background:#f5f7fa; padding:20px;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border:1px solid #ddd;">
        
        <tr>
          <td style="background:#0b3d91; color:#ffffff; padding:16px 20px; font-size:18px; font-weight:bold;">
            New Contact Form Submission
          </td>
        </tr>

        <tr>
          <td style="padding:20px; font-size:14px; color:#333;">
            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
              
              <tr>
                <td style="font-weight:bold; width:180px; border-bottom:1px solid #eee;">Name</td>
                <td style="border-bottom:1px solid #eee;">' . esc_html($first_name . ' ' . $last_name) . '</td>
              </tr>

              <tr>
                <td style="font-weight:bold; border-bottom:1px solid #eee;">Email</td>
                <td style="border-bottom:1px solid #eee;">
                  <a href="mailto:' . esc_html($email) . '">' . esc_html($email) . '</a>
                </td>
              </tr>

              <tr>
                <td style="font-weight:bold; border-bottom:1px solid #eee;">Phone</td>
                <td style="border-bottom:1px solid #eee;">' . esc_html($phone) . '</td>
              </tr>

              <tr>
                <td style="font-weight:bold; border-bottom:1px solid #eee;">Company</td>
                <td style="border-bottom:1px solid #eee;">' . esc_html($company) . '</td>
              </tr>

              <tr>
                <td style="font-weight:bold; border-bottom:1px solid #eee;">How did you hear about us?:</td>
                <td style="border-bottom:1px solid #eee;">' . esc_html($how_found) . '</td>
              </tr>

              ' . (
                !empty($referee_name) && strtolower(trim($how_found)) === 'referral' ? '
                <tr>
                  <td style="font-weight:bold; border-bottom:1px solid #eee;">Referee\'s Name</td>
                  <td style="border-bottom:1px solid #eee;">' . esc_html($referee_name) . '</td>
                </tr>
                ' : ''
              ) . '

              <tr>
                <td style="font-weight:bold; vertical-align:top;">Additional Information, Special Instruction or Notes:</td>
                <td>' . nl2br(esc_html($message)) . '</td>
              </tr>

            </table>

            <p style="margin-top:20px; font-size:12px; color:#777; line-height:1.5;">
              ' . esc_html($user_ip) . '<br><br>
              ' . esc_html($location) . '
            </p>

          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>
';

error_log('INTERNAL TO: [' . $internal_to . ']');
error_log('INTERNAL SUBJECT: ' . $internal_subject);

$internal_sent = wp_mail($internal_to, $internal_subject, $internal_body, $internal_headers);
error_log('INTERNAL EMAIL SENT: ' . ($internal_sent ? 'YES' : 'NO'));

    /*
    -------------------------
    CONFIRMATION EMAIL
    -------------------------
    */

    if (!empty($email) && is_email($email)) {

       $subject = 'We Have Received Your Message';

$headers = array(
    'Content-Type: text/html; charset=UTF-8',
    'From: Synoligo <no-reply@synoligo.com>',
);


$logo_url = 'https://synoligo.com/wp-content/uploads/2026/04/synoligo.png';

$body = '
<table width="100%" cellpadding="0" cellspacing="0" style="margin:0; padding:0; background-color:#f5f7fa; font-family:Arial, Helvetica, sans-serif;">
  <tr>
    <td align="center" style="padding:30px 15px;">

      <table width="600" cellpadding="0" cellspacing="0" style="width:600px; max-width:600px; background-color:#ffffff; border:1px solid #d9e2ec;">

        <tr>
          <td style="background-color:#0b3d91; color:#ffffff; font-size:20px; font-weight:bold; text-align:center; padding:16px 24px;">
            Message Received
          </td>
        </tr>

        <tr>
          <td style="padding:32px 30px 20px 30px; color:#333333; font-size:15px; line-height:1.7;">
<p style="margin:0 0 16px 0;">
  ' . esc_html($greeting . ' ' . trim($first_name . ' ' . $last_name)) . ',
</p>
            <p style="margin:0 0 16px 0;">
              Thank you for contacting Synoligo. We have received your message and a member of our team will review it shortly.
            </p>

            <p style="margin:0 0 16px 0;">
              We appreciate your interest and will respond as soon as possible.
            </p>

              <tr>
      
        </tr>
      </table>

    </td>
  </tr>
</table>
';

$confirmation_sent = wp_mail($email, $subject, $body, $headers);
error_log('CONFIRMATION EMAIL SENT: ' . ($confirmation_sent ? 'YES' : 'NO'));
    }

    error_log('FINAL CONTACT HOOK END');

}, 1);
add_action('init', function () {
    error_log('INIT FIRED');
});

add_action('acfe/form/submit_form', function ($form) {
    error_log('ACFE GENERIC SUBMIT FIRED');
    error_log('ACFE FORM DATA: ' . print_r($form, true));
}, 5);

function hide_custom_menus() {
    // Resources
    remove_menu_page('edit.php?post_type=rw_resource');
    remove_submenu_page(
        'edit.php?post_type=rw_resource',
        'edit-tags.php?taxonomy=rw_category&post_type=rw_resource'
    );

    // Jobs
    remove_menu_page('edit.php?post_type=job');

    // WPForms
    remove_menu_page('wpforms-overview');

    // Snippets
    remove_menu_page('snippets');

    // Tools (WordPress core)
    remove_menu_page('tools.php');
}
add_action('admin_menu', 'hide_custom_menus', 999);