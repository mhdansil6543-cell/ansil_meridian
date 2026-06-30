<?php get_header(); ?>
<main class="journal-single">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article <?php post_class( 'article' ); ?> itemscope itemtype="http://schema.org/Article">
      <header class="article-header">
        <div class="container-narrow">
          <?php
            $category = get_the_category();
            $cat_label = ! empty( $category ) ? strtoupper( $category[0]->name ) : 'JOURNAL';
            $minutes = max( 1, round( str_word_count( strip_tags( get_the_content() ) ) / 200 ) );
          ?>
          <span class="eyebrow article-meta" itemprop="articleSection">
            <?php echo esc_html( $cat_label ); ?> · <?php echo esc_html( get_the_date( 'M Y' ) ); ?> · <?php echo esc_html( $minutes ); ?> min read
          </span>
          <h1 class="h1" itemprop="headline"><?php the_title(); ?></h1>
          <div class="article-author" itemprop="author">By <?php echo esc_html( get_the_author() ); ?> — Strategy Lead</div>
        </div>
      </header>

      <div class="article-hero">
        <div class="container">
          <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'full', array( 'class' => 'article-hero-image', 'itemprop' => 'image' ) ); ?>
          <?php else : ?>
            <div class="article-hero-placeholder">1240×540 · article-hero.jpg</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="article-body">
        <div class="container-narrow" itemprop="articleBody">
          <?php the_content(); ?>
        </div>
      </div>
    </article>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>

