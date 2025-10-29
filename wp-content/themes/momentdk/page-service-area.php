<?php /*
Template Name: Service Area Page
*/
get_header(); ?>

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

    <?php
      global $post;
      $term = null;
      if ($post) {
        $term = get_term_by('slug', $post->post_name, 'job_category');
        if (!$term) {
          $slug_guess = sanitize_title(get_the_title($post));
          $term = get_term_by('slug', $slug_guess, 'job_category');
        }
      }

      if ($term && !is_wp_error($term)) {
        echo '<h2>' . esc_html__('Relaterede jobs', 'momentdk') . '</h2>';
        $related = new WP_Query([
          'post_type'      => 'job',
          'posts_per_page' => 6,
          'tax_query'      => [[
            'taxonomy' => 'job_category',
            'field'    => 'term_id',
            'terms'    => [$term->term_id],
          ]],
        ]);
        echo '<div class="grid grid-3">';
        if ($related->have_posts()) {
          while ($related->have_posts()) { $related->the_post();
            get_template_part('template-parts/job', 'card');
          }
          wp_reset_postdata();
        } else {
          echo '<p>' . esc_html__('Ingen relaterede jobs fundet.', 'momentdk') . '</p>';
        }
        echo '</div>';
      }
    ?>
  </div>
</section>

<?php get_footer(); ?>
