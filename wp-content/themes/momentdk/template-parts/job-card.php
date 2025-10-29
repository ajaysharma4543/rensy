<?php
$company   = get_post_meta(get_the_ID(), 'company_name', true);
$salary    = get_post_meta(get_the_ID(), 'salary', true);
$locations = wp_get_post_terms(get_the_ID(), 'job_location', ['fields' => 'names']);
$types     = wp_get_post_terms(get_the_ID(), 'job_type', ['fields' => 'names']);
?>
<article class="card">
  <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
  <?php if ($company): ?>
    <div class="badge"><?php echo esc_html($company); ?></div>
  <?php endif; ?>
  <div class="badges">
    <?php foreach ($locations as $loc): ?>
      <span class="badge"><?php echo esc_html($loc); ?></span>
    <?php endforeach; ?>
    <?php foreach ($types as $type): ?>
      <span class="badge"><?php echo esc_html($type); ?></span>
    <?php endforeach; ?>
  </div>
  <p><?php echo esc_html(wp_trim_words(get_the_excerpt() ?: wp_strip_all_tags(get_the_content()), 24)); ?></p>
  <div>
    <a class="btn btn-primary" href="<?php the_permalink(); ?>"><?php esc_html_e('Se mere', 'momentdk'); ?></a>
  </div>
</article>
