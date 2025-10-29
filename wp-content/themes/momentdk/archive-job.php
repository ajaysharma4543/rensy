<?php get_header(); ?>

<?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('archive')): ?>
  <?php // Elementor Archive template handles the content area ?>
<?php else: ?>
  <section class="section">
    <div class="container">
      <h1><?php post_type_archive_title(); ?></h1>
      <?php
        $categories = get_terms(['taxonomy' => 'job_category', 'hide_empty' => false]);
        $locations  = get_terms(['taxonomy' => 'job_location', 'hide_empty' => false]);
        $types      = get_terms(['taxonomy' => 'job_type', 'hide_empty' => false]);
        $selected_category = isset($_GET['job_category']) ? sanitize_text_field((string) $_GET['job_category']) : '';
        $selected_location = isset($_GET['job_location']) ? sanitize_text_field((string) $_GET['job_location']) : '';
        $selected_type     = isset($_GET['job_type']) ? sanitize_text_field((string) $_GET['job_type']) : '';
        $keywords          = isset($_GET['s']) ? sanitize_text_field((string) $_GET['s']) : '';
      ?>
      <form id="job-filter-form" class="search-filters" method="get" action="<?php echo esc_url(get_post_type_archive_link('job')); ?>">
        <input type="text" name="s" value="<?php echo esc_attr($keywords); ?>" placeholder="Søg efter stilling eller virksomhed" />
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

      <div class="grid grid-3" style="margin-top:24px;">
        <?php if (have_posts()): while (have_posts()): the_post();
          get_template_part('template-parts/job', 'card');
        endwhile; else: ?>
          <p><?php esc_html_e('Ingen jobs fundet.', 'momentdk'); ?></p>
        <?php endif; ?>
      </div>

      <div style="margin-top:24px;">
        <?php the_posts_pagination([
          'mid_size' => 2,
          'prev_text' => __('Forrige', 'momentdk'),
          'next_text' => __('Næste', 'momentdk'),
        ]); ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php get_footer(); ?>
