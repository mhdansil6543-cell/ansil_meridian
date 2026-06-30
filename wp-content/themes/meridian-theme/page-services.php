<?php get_header(); ?>
<main class="container page page-services">
  <section class="page-hero animate">
    <div class="section-heading">
      <span class="eyebrow">WHAT WE DO</span>
      <h1>Four ways we help brands grow</h1>
    </div>
  </section>
  <section class="services-detail animate">
    <article class="service-row">
      <div class="service-number">01</div>
      <div class="service-copy">
        <h2>Brand Strategy</h2>
        <p>Positioning, naming, messaging and the story that holds it together.</p>
      </div>
      <div class="service-media">640×440 · service.jpg</div>
    </article>
    <article class="service-row">
      <div class="service-number">02</div>
      <div class="service-copy">
        <h2>Identity Design</h2>
        <p>Logo systems, type, colour and the rules that keep them consistent.</p>
      </div>
      <div class="service-media">640×440 · service.jpg</div>
    </article>
    <article class="service-row">
      <div class="service-number">03</div>
      <div class="service-copy">
        <h2>Web Design & Build</h2>
        <p>Sites that load fast, read clearly and convert — designed and built in-house.</p>
      </div>
      <div class="service-media">640×440 · service.jpg</div>
    </article>
    <article class="service-row">
      <div class="service-number">04</div>
      <div class="service-copy">
        <h2>Content & Motion</h2>
        <p>Art direction, photography and motion that gives the brand a pulse.</p>
      </div>
      <div class="service-media">640×440 · service.jpg</div>
    </article>
  </section>
  <section class="page-band page-band--dark animate">
    <div>
      <h2>Not sure where to start?</h2>
    </div>
    <?php get_template_part('template-parts/components/button', null, array('href' => esc_url( home_url('/contact') ), 'class' => 'btn-primary btn-wide', 'text' => 'Book a call →')); ?>
  </section>
</main>
<?php get_footer(); ?>
