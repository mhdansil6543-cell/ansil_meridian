<!DOCTYPE html>
<html <?php language_attributes();?>>
<head>
  <meta charset="<?php bloginfo('charset');?>">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <?php if ( function_exists('is_singular') && is_singular() ) : ?>
    <meta name="description" content="<?php echo esc_attr( wp_strip_all_tags( get_the_excerpt() ?: get_bloginfo('description', 'display') ) ); ?>">
  <?php else : ?>
    <meta name="description" content="Meridian Studio is a brand and digital studio that builds fast, thoughtful websites and identities for companies with momentum.">
  <?php endif; ?>
  <?php wp_head();?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part('template-parts/header/site', 'header'); ?>
