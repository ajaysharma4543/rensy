<?php

// Theme setup
add_action('after_setup_theme', 'momentdk_setup');
function momentdk_setup(): void {
    load_theme_textdomain('momentdk');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus([
        'primary' => __('Primary Menu', 'momentdk'),
        'footer'  => __('Footer Menu', 'momentdk'),
    ]);
}

// Enqueue styles and scripts
add_action('wp_enqueue_scripts', 'momentdk_enqueue_assets');
function momentdk_enqueue_assets(): void {
    wp_enqueue_style('momentdk-style', get_stylesheet_uri(), [], '1.0.0');
    wp_enqueue_script('momentdk-theme', get_template_directory_uri() . '/assets/js/theme.js', [], '1.0.0', true);
}

// Register CPT and taxonomies
add_action('init', 'momentdk_register_job_cpt_and_taxonomies');
function momentdk_register_job_cpt_and_taxonomies(): void {
    $labels = [
        'name'               => __('Jobs', 'momentdk'),
        'singular_name'      => __('Job', 'momentdk'),
        'add_new'            => __('Add New', 'momentdk'),
        'add_new_item'       => __('Add New Job', 'momentdk'),
        'edit_item'          => __('Edit Job', 'momentdk'),
        'new_item'           => __('New Job', 'momentdk'),
        'view_item'          => __('View Job', 'momentdk'),
        'search_items'       => __('Search Jobs', 'momentdk'),
        'not_found'          => __('No jobs found', 'momentdk'),
        'not_found_in_trash' => __('No jobs found in Trash', 'momentdk'),
        'all_items'          => __('All Jobs', 'momentdk'),
        'menu_name'          => __('Jobs', 'momentdk'),
    ];

    register_post_type('job', [
        'labels'        => $labels,
        'public'        => true,
        'show_in_rest'  => true,
        'menu_position' => 20,
        'menu_icon'     => 'dashicons-portfolio',
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive'   => true,
        'rewrite'       => ['slug' => 'jobs'],
    ]);

    // Allow editing Job posts with Elementor
    add_post_type_support('job', 'elementor');

    register_taxonomy('job_category', ['job'], [
        'labels'       => [
            'name'          => __('Job Categories', 'momentdk'),
            'singular_name' => __('Job Category', 'momentdk'),
        ],
        'public'       => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'job-category'],
    ]);

    register_taxonomy('job_location', ['job'], [
        'labels'       => [
            'name'          => __('Job Locations', 'momentdk'),
            'singular_name' => __('Job Location', 'momentdk'),
        ],
        'public'       => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'job-location'],
    ]);

    register_taxonomy('job_type', ['job'], [
        'labels'       => [
            'name'          => __('Job Types', 'momentdk'),
            'singular_name' => __('Job Type', 'momentdk'),
        ],
        'public'       => true,
        'hierarchical' => false,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'job-type'],
    ]);
}

// Job Meta Boxes
add_action('add_meta_boxes', 'momentdk_add_job_meta_boxes');
function momentdk_add_job_meta_boxes(): void {
    add_meta_box(
        'momentdk_job_details',
        __('Job details', 'momentdk'),
        'momentdk_render_job_details_meta_box',
        'job',
        'side',
        'default'
    );
}

function momentdk_render_job_details_meta_box(WP_Post $post): void { // phpcs:ignore
    wp_nonce_field('momentdk_save_job_meta', 'momentdk_job_meta_nonce');
    $company = get_post_meta($post->ID, 'company_name', true);
    $salary  = get_post_meta($post->ID, 'salary', true);
    $apply   = get_post_meta($post->ID, 'application_url', true);
    ?>
    <p>
        <label for="momentdk_company_name"><?php _e('Company name', 'momentdk'); ?></label>
        <input type="text" id="momentdk_company_name" name="momentdk_company_name" class="widefat" value="<?php echo esc_attr($company); ?>">
    </p>
    <p>
        <label for="momentdk_salary"><?php _e('Salary', 'momentdk'); ?></label>
        <input type="text" id="momentdk_salary" name="momentdk_salary" class="widefat" value="<?php echo esc_attr($salary); ?>">
    </p>
    <p>
        <label for="momentdk_application_url"><?php _e('Application URL', 'momentdk'); ?></label>
        <input type="url" id="momentdk_application_url" name="momentdk_application_url" class="widefat" value="<?php echo esc_url($apply); ?>">
    </p>
    <?php
}

add_action('save_post_job', 'momentdk_save_job_meta');
function momentdk_save_job_meta(int $post_id): void {
    if (!isset($_POST['momentdk_job_meta_nonce']) || !wp_verify_nonce(sanitize_text_field((string) $_POST['momentdk_job_meta_nonce']), 'momentdk_save_job_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $company = isset($_POST['momentdk_company_name']) ? sanitize_text_field((string) $_POST['momentdk_company_name']) : '';
    $salary  = isset($_POST['momentdk_salary']) ? sanitize_text_field((string) $_POST['momentdk_salary']) : '';
    $apply   = isset($_POST['momentdk_application_url']) ? esc_url_raw((string) $_POST['momentdk_application_url']) : '';

    update_post_meta($post_id, 'company_name', $company);
    update_post_meta($post_id, 'salary', $salary);
    update_post_meta($post_id, 'application_url', $apply);
}

// Filtering logic for job archives
add_action('pre_get_posts', 'momentdk_filter_job_archive');
function momentdk_filter_job_archive(WP_Query $query): void { // phpcs:ignore
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    $is_job_archive = $query->is_post_type_archive('job');
    $is_job_search  = $query->is_search() && ($query->get('post_type') === 'job');

    if (!$is_job_archive && !$is_job_search) {
        return;
    }

    $tax_query = [];
    $map       = [
        'job_category' => 'job_category',
        'job_location' => 'job_location',
        'job_type'     => 'job_type',
    ];

    foreach ($map as $param => $taxonomy) {
        if (!empty($_GET[$param])) { // phpcs:ignore
            $termsParam = $_GET[$param]; // phpcs:ignore
            $terms      = array_map('sanitize_text_field', (array) $termsParam);
            $tax_query[] = [
                'taxonomy' => $taxonomy,
                'field'    => 'slug',
                'terms'    => $terms,
            ];
        }
    }

    if (!empty($tax_query)) {
        if (count($tax_query) > 1) {
            $tax_query['relation'] = 'AND';
        }
        $query->set('tax_query', $tax_query);
    }

    $query->set('post_type', 'job');
}

// Flush rewrite rules on theme switch to register CPT routes
add_action('after_switch_theme', function (): void {
    momentdk_register_job_cpt_and_taxonomies();
    flush_rewrite_rules();
});

// Shortcodes
// [momentdk_job_filter] - Outputs the jobs filter form
add_shortcode('momentdk_job_filter', 'momentdk_job_filter_shortcode');
function momentdk_job_filter_shortcode(): string {
    $categories = get_terms(['taxonomy' => 'job_category', 'hide_empty' => false]);
    $locations  = get_terms(['taxonomy' => 'job_location', 'hide_empty' => false]);
    $types      = get_terms(['taxonomy' => 'job_type', 'hide_empty' => false]);
    $selected_category = isset($_GET['job_category']) ? sanitize_text_field((string) $_GET['job_category']) : '';
    $selected_location = isset($_GET['job_location']) ? sanitize_text_field((string) $_GET['job_location']) : '';
    $selected_type     = isset($_GET['job_type']) ? sanitize_text_field((string) $_GET['job_type']) : '';
    $keywords          = isset($_GET['s']) ? sanitize_text_field((string) $_GET['s']) : '';

    ob_start();
    ?>
    <form id="job-filter-form" class="search-filters" method="get" action="<?php echo esc_url(get_post_type_archive_link('job')); ?>">
      <input type="text" name="s" value="<?php echo esc_attr($keywords); ?>" placeholder="<?php echo esc_attr__('Søg efter stilling eller virksomhed', 'momentdk'); ?>" />
      <select name="job_category">
        <option value=""><?php esc_html_e('Branche', 'momentdk'); ?></option>
        <?php foreach ($categories as $term): ?>
          <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected_category, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
        <?php endforeach; ?>
      </select>
      <select name="job_location">
        <option value=""><?php esc_html_e('Område', 'momentdk'); ?></option>
        <?php foreach ($locations as $term): ?>
          <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected_location, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
        <?php endforeach; ?>
      </select>
      <select name="job_type">
        <option value=""><?php esc_html_e('Jobtype', 'momentdk'); ?></option>
        <?php foreach ($types as $term): ?>
          <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected_type, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn"><?php esc_html_e('Søg job', 'momentdk'); ?></button>
    </form>
    <?php
    return (string) ob_get_clean();
}

// [momentdk_related_jobs posts_per_page="6" category="office"]
add_shortcode('momentdk_related_jobs', 'momentdk_related_jobs_shortcode');
function momentdk_related_jobs_shortcode(array $atts = []): string {
    $attributes = shortcode_atts([
        'posts_per_page' => 6,
        'category'       => '', // job_category slug override
    ], $atts, 'momentdk_related_jobs');

    $term = null;
    if (!empty($attributes['category'])) {
        $term = get_term_by('slug', sanitize_title((string) $attributes['category']), 'job_category');
    }
    if (!$term) {
        global $post;
        if ($post) {
            $term = get_term_by('slug', $post->post_name, 'job_category');
            if (!$term) {
                $slug_guess = sanitize_title(get_the_title($post));
                $term = get_term_by('slug', $slug_guess, 'job_category');
            }
        }
    }

    ob_start();
    if ($term && !is_wp_error($term)) {
        $related = new WP_Query([
            'post_type'      => 'job',
            'posts_per_page' => (int) $attributes['posts_per_page'],
            'tax_query'      => [[
                'taxonomy' => 'job_category',
                'field'    => 'term_id',
                'terms'    => [$term->term_id],
            ]],
        ]);
        echo '<div class="grid grid-3">';
        if ($related->have_posts()) {
            while ($related->have_posts()) {
                $related->the_post();
                get_template_part('template-parts/job', 'card');
            }
            wp_reset_postdata();
        } else {
            echo '<p>' . esc_html__('Ingen relaterede jobs fundet.', 'momentdk') . '</p>';
        }
        echo '</div>';
    }
    return (string) ob_get_clean();
}
