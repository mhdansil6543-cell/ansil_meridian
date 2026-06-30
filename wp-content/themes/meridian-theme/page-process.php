<?php get_header(); ?>
<main class="container page page-journal page-process">
  <section class="page-hero page-hero--journal animate">
    <div class="section-heading">
      <h1>Process</h1>
    </div>
    <div class="journal-filter">
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('journal') ) ); ?>" class="filter">All</a>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('strategy') ) ); ?>" class="filter">Strategy</a>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('process') ) ); ?>" class="filter filter-active">Process</a>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('build') ) ); ?>" class="filter">Build</a>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path('craft') ) ); ?>" class="filter">Craft</a>
    </div>
  </section>

  <section class="journal-feature animate">
    <div class="journal-feature-image">760×460 · featured.jpg</div>
    <div class="journal-feature-copy">
      <span class="eyebrow">FEATURED · PROCESS</span>
      <h2>Design systems that actually scale</h2>
      <p>Why the brands that endure are rarely the ones in the biggest hurry — and how to build for the long game.</p>
      <div class="meta">Apr 2026 · 9 min read</div>
    </div>
  </section>

  <section class="journal-grid animate">
    <article class="journal-card">
      <div class="journal-card-image"></div>
      <span class="eyebrow">Process</span>
      <h3>Design systems that actually scale</h3>
      <div class="meta">Apr 2026 · 9 min</div>
    </article>
    <article class="journal-card">
      <div class="journal-card-image"></div>
      <span class="eyebrow">Process</span>
      <h3>What we learned shipping 40 sites</h3>
      <div class="meta">Mar 2026 · 5 min</div>
    </article>
    <article class="journal-card">
      <div class="journal-card-image"></div>
      <span class="eyebrow">Process</span>
      <h3>Why the brands that endure are rarely the ones in the biggest hurry</h3>
      <div class="meta">Feb 2026 · 7 min</div>
    </article>
  </section>
</main>
<?php get_footer(); ?>
