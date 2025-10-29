<?php get_header(); ?>

<?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single')): ?>
  <?php // Elementor Single template handles the content area for pages ?>
<?php else: ?>
  <section class="section">
    <div class="container">
      <?php if (have_posts()): while (have_posts()): the_post(); ?>
        <article>
          <h1><?php the_title(); ?></h1>
          <div class="content">
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile; endif; ?>
    </div>
  </section>
<?php endif; ?>

<?php get_footer(); ?>
