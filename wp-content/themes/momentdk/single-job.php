<?php get_header(); ?>

<?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single')): ?>
  <?php // Elementor Single template handles the content area ?>
<?php else: ?>
  <section class="section">
    <div class="container">
      <?php if (have_posts()): while (have_posts()): the_post();
        $company   = get_post_meta(get_the_ID(), 'company_name', true);
        $salary    = get_post_meta(get_the_ID(), 'salary', true);
        $apply     = get_post_meta(get_the_ID(), 'application_url', true);
        $locations = wp_get_post_terms(get_the_ID(), 'job_location', ['fields' => 'names']);
        $types     = wp_get_post_terms(get_the_ID(), 'job_type', ['fields' => 'names']);
      ?>
        <article>
          <h1><?php the_title(); ?></h1>
          <div class="badges">
            <?php if ($company): ?><span class="badge"><?php echo esc_html($company); ?></span><?php endif; ?>
            <?php foreach ($locations as $loc): ?><span class="badge"><?php echo esc_html($loc); ?></span><?php endforeach; ?>
            <?php foreach ($types as $type): ?><span class="badge"><?php echo esc_html($type); ?></span><?php endforeach; ?>
          </div>
          <?php if ($salary): ?>
            <p><strong><?php esc_html_e('Løn', 'momentdk'); ?>:</strong> <?php echo esc_html($salary); ?></p>
          <?php endif; ?>
          <div class="content">
            <?php the_content(); ?>
          </div>
          <?php if ($apply): ?>
            <p>
              <a class="btn btn-primary" target="_blank" rel="noopener" href="<?php echo esc_url($apply); ?>"><?php esc_html_e('Søg stillingen', 'momentdk'); ?></a>
            </p>
          <?php endif; ?>
          <p><a class="btn" href="<?php echo esc_url(get_post_type_archive_link('job')); ?>">← <?php esc_html_e('Tilbage til alle jobs', 'momentdk'); ?></a></p>
        </article>
      <?php endwhile; endif; ?>
    </div>
  </section>
<?php endif; ?>

<?php get_footer(); ?>
