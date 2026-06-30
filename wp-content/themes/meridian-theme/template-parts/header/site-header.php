<header class="container site-header">
  <div class="logo"><span>●</span> Meridian</div>
  <nav class="primary-nav" aria-label="Primary navigation">
    <a href="<?php echo esc_url( home_url('/') ); ?>" <?php if ( is_front_page() ) echo 'aria-current="page"'; ?>>Work</a>
    <a href="<?php echo esc_url( home_url('/services') ); ?>" <?php if ( is_page('services') ) echo 'aria-current="page"'; ?>>Services</a>
    <a href="<?php echo esc_url( home_url('/studio') ); ?>" <?php if ( is_page('studio') ) echo 'aria-current="page"'; ?>>Studio</a>
    <a href="<?php echo esc_url( home_url('/journal') ); ?>" <?php if ( is_page( array( 'journal', 'strategy', 'process', 'build', 'craft' ) ) || is_singular( 'post' ) ) echo 'aria-current="page"'; ?>>Journal</a>
    <a href="<?php echo esc_url( home_url('/contact') ); ?>" <?php if ( is_page('contact') ) echo 'aria-current="page"'; ?>>Contact</a>
  </nav>
  <?php get_template_part('template-parts/components/button', null, array('href' => esc_url( home_url('/contact') ), 'class' => 'btn-primary', 'text' => 'Start a project')); ?>
</header>
