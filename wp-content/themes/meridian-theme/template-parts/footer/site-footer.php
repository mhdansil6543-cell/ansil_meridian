<footer class="site-footer">
  <div class="footer-brand">● Meridian</div>
  <nav class="footer-nav" aria-label="Footer navigation">
    <a href="<?php echo esc_url( home_url('/') ); ?>">Work</a>
    <a href="<?php echo esc_url( home_url('/services') ); ?>">Services</a>
    <a href="<?php echo esc_url( home_url('/studio') ); ?>">Studio</a>
    <a href="<?php echo esc_url( home_url('/journal') ); ?>">Journal</a>
    <a href="<?php echo esc_url( home_url('/contact') ); ?>">Contact</a>
  </nav>
  <div class="footer-copy">&copy; <?php echo date('Y'); ?></div>
</footer>
<?php wp_footer(); ?>
