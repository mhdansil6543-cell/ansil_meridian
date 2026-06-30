<?php get_header(); ?>

<main class="container home-page">

  <section class="hero hero-home">
    <div class="hero-copy">
      <span class="hero-label">BRAND & DIGITAL STUDIO — EST. 2018</span>
      <h1>We build brands<br>that <i>move.</i></h1>
      <p>Strategy, identity and websites for companies with momentum — designed and built under one roof.</p>
      <div class="hero-actions">
        <?php get_template_part('template-parts/components/button', null, array('href' => esc_url( home_url('/contact') ), 'class' => 'btn-primary', 'text' => 'Start a project')); ?>
        <?php get_template_part('template-parts/components/button', null, array('href' => '#work', 'class' => 'btn-secondary', 'text' => 'View our work')); ?>
      </div>
      <div class="hero-brands">
        <span>Northwind</span>
        <span>Atlas</span>
        <span>Lumen</span>
        <span>Field Notes</span>
      </div>
    </div>

    <div class="hero-image">
      <span class="hero-image-placeholder">1440×980 · hero.jpg</span>
      <div class="hero-stats-card">
        <strong>120+</strong>
        <span>brands shaped since 2018</span>
      </div>
    </div>
  </section>

  <section class="section section-services">
    <div class="section-heading">
      <h2>What we do</h2>
    </div>
    <div class="service-grid">
      <article class="service-card">
        <small>01</small>
        <h3>Brand Strategy</h3>
        <p>Positioning, naming, messaging and the story that holds it together.</p>
      </article>
      <article class="service-card">
        <small>02</small>
        <h3>Identity Design</h3>
        <p>Logo systems, type, colour and the rules that keep them consistent.</p>
      </article>
      <article class="service-card">
        <small>03</small>
        <h3>Web Design & Build</h3>
        <p>Sites that load fast, read clearly and convert — designed and built in-house.</p>
      </article>
      <article class="service-card">
        <small>04</small>
        <h3>Content & Motion</h3>
        <p>Art direction, photography and motion that gives the brand a pulse.</p>
      </article>
    </div>
  </section>

  <section id="work" class="section section-work">
    <div class="work-grid">
      <article class="work-card">
        <div class="work-card-image">640×440</div>
        <div class="work-card-copy">
          <h3>Northwind</h3>
          <small>Identity · Web</small>
        </div>
      </article>
      <article class="work-card">
        <div class="work-card-image">640×440</div>
        <div class="work-card-copy">
          <h3>Atlas Coffee</h3>
          <small>Brand · Packaging</small>
        </div>
      </article>
      <article class="work-card">
        <div class="work-card-image">640×440</div>
        <div class="work-card-copy">
          <h3>Lumen Health</h3>
          <small>Strategy · Web</small>
        </div>
      </article>
    </div>
  </section>

  <section class="section section-cta-band">
    <div class="cta-copy">
      <h2>Have a project in mind?</h2>
    </div>
    <?php get_template_part('template-parts/components/button', null, array('href' => esc_url( home_url('/contact') ), 'class' => 'btn-primary btn-wide', 'text' => 'Start a project →')); ?>
  </section>

</main>

<?php get_footer(); ?>
