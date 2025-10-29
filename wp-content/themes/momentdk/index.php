<?php get_header(); ?>

<section class="hero">
  <div class="container">
    <h1><?php bloginfo('name'); ?></h1>
    <p><?php bloginfo('description'); ?></p>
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
  </div>
</section>

<section class="section">
  <div class="container">
    <h2><?php esc_html_e('Udvalgte job', 'momentdk'); ?></h2>
    <div class="grid grid-3">
    <?php
      $jobs = new WP_Query([
        'post_type'      => 'job',
        'posts_per_page' => 6,
      ]);
      if ($jobs->have_posts()):
        while ($jobs->have_posts()): $jobs->the_post();
          get_template_part('template-parts/job', 'card');
        endwhile;
        wp_reset_postdata();
      else:
        for ($i = 1; $i <= 6; $i++): ?>
          <article class="card">
            <h3><a href="#"><?php echo esc_html(sprintf(__('Eksempel job #%d', 'momentdk'), $i)); ?></a></h3>
            <div class="badge">Moment</div>
            <div class="badges">
              <span class="badge">København</span>
              <span class="badge">Vikariat</span>
            </div>
            <p><?php esc_html_e('Kort beskrivelse af jobbet. Dette er en pladsholdertekst.', 'momentdk'); ?></p>
            <div><a class="btn btn-primary" href="#"><?php esc_html_e('Se mere', 'momentdk'); ?></a></div>
          </article>
        <?php endfor;
      endif;
    ?>
    </div>
  </div>
</section>

<section class="section bg-light">
  <div class="container">
    <h2><?php esc_html_e('Karriereråd', 'momentdk'); ?></h2>
    <div class="grid grid-3">
      <?php
        $advices = [
          __('Skriv et stærkt CV', 'momentdk'),
          __('Forbered dig til samtalen', 'momentdk'),
          __('Tips til ansøgningen', 'momentdk'),
          __('Brug LinkedIn effektivt', 'momentdk'),
          __('Skil dig ud med dine kompetencer', 'momentdk'),
          __('God start i det nye job', 'momentdk'),
        ];
        foreach ($advices as $title): ?>
          <div class="card">
            <h3><?php echo esc_html($title); ?></h3>
            <p><?php esc_html_e('Se vores video og få konkrete råd.', 'momentdk'); ?></p>
            <a class="btn" href="#"><?php esc_html_e('Se mere', 'momentdk'); ?></a>
          </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid-2">
    <div class="card">
      <h2><?php esc_html_e('Vikar', 'momentdk'); ?></h2>
      <p><?php esc_html_e('Fleksible muligheder og hurtig adgang til spændende opgaver.', 'momentdk'); ?></p>
      <ul>
        <li><?php esc_html_e('Mulighed for erfaring på tværs af brancher', 'momentdk'); ?></li>
        <li><?php esc_html_e('Hurtig onboarding og support', 'momentdk'); ?></li>
        <li><?php esc_html_e('Fastansættelse som mulighed', 'momentdk'); ?></li>
      </ul>
    </div>
    <div class="card">
      <h2><?php esc_html_e('Konsulent', 'momentdk'); ?></h2>
      <p><?php esc_html_e('Fokus på projekter, expertiser og resultater.', 'momentdk'); ?></p>
      <ul>
        <li><?php esc_html_e('Lange projekter med høj værdi', 'momentdk'); ?></li>
        <li><?php esc_html_e('Skræddersyede udviklingsplaner', 'momentdk'); ?></li>
        <li><?php esc_html_e('Netværk blandt førende virksomheder', 'momentdk'); ?></li>
      </ul>
    </div>
  </div>
</section>

<section class="section bg-light">
  <div class="container">
    <h2><?php esc_html_e('Serviceområder', 'momentdk'); ?></h2>
    <div class="grid grid-5">
      <?php
        $areas = [
          ['slug' => 'office', 'name' => __('Office', 'momentdk'), 'class' => 'service-office'],
          ['slug' => 'it', 'name' => __('IT', 'momentdk'), 'class' => 'service-it'],
          ['slug' => 'finance', 'name' => __('Finance', 'momentdk'), 'class' => 'service-finance'],
          ['slug' => 'logistics', 'name' => __('Logistics', 'momentdk'), 'class' => 'service-logistics'],
          ['slug' => 'construction', 'name' => __('Construction', 'momentdk'), 'class' => 'service-construction'],
        ];
        foreach ($areas as $area):
          $term = get_term_by('slug', $area['slug'], 'job_category');
          $link = $term ? get_term_link($term) : '#';
          ?>
          <a class="service-card <?php echo esc_attr($area['class']); ?>" href="<?php echo esc_url($link); ?>">
            <strong><?php echo esc_html($area['name']); ?></strong>
            <span><?php esc_html_e('Se mere', 'momentdk'); ?> →</span>
          </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" style="text-align:center;">
    <a class="btn btn-primary" href="<?php echo esc_url(get_post_type_archive_link('job')); ?>"><?php esc_html_e('Se alle jobs', 'momentdk'); ?></a>
  </div>
</section>

<?php get_footer(); ?>
