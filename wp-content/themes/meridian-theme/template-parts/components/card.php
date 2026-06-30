<article class="card <?php echo esc_attr( $args['class'] ?? '' ); ?>">
  <?php if ( ! empty( $args['image'] ) ) : ?>
    <div class="card-image" style="background-image:url('<?php echo esc_url( $args['image'] ); ?>')" aria-hidden="true"></div>
  <?php endif; ?>
  <div class="card-copy">
    <?php if ( ! empty( $args['eyebrow'] ) ) : ?>
      <span class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></span>
    <?php endif; ?>
    <h3><?php echo esc_html( $args['title'] ?? 'Card title' ); ?></h3>
    <?php if ( ! empty( $args['subtitle'] ) ) : ?>
      <p class="card-subtitle"><?php echo esc_html( $args['subtitle'] ); ?></p>
    <?php endif; ?>
  </div>
</article>
