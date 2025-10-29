<?php
?>
</main>
<?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('footer')): ?>
  <?php // Elementor Footer template rendered ?>
<?php else: ?>
  <footer class="footer">
    <div class="container">
      <div>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?></div>
    </div>
  </footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
