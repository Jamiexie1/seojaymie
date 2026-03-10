<?php
/**
 * Front page template.
 *
 * @package jaymie-clone
 */

get_header();
?>
<main>
  <section class="hero">
    <div class="container">
      <div class="eyebrow">Creative Developer</div>
      <h1>Build bold digital experiences with clean code and clear design.</h1>
      <p>
        This theme is intentionally static so the frontend stays complete immediately after activation,
        without importing demo content. You can directly edit this template HTML for your second-phase customization.
      </p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="#projects">View Projects</a>
        <a class="btn" href="#contact">Get in Touch</a>
      </div>
    </div>
  </section>

  <section id="about" class="section">
    <div class="container">
      <h2 class="section-title">About</h2>
      <div class="card">
        <p>
          Hi, I'm Jaymie — focused on design systems, web interactions, and practical product engineering.
          I collaborate with brands and teams to create performant, elegant web products.
        </p>
      </div>
    </div>
  </section>

  <section id="projects" class="section">
    <div class="container">
      <h2 class="section-title">Featured Projects</h2>
      <div class="grid grid-3">
        <article class="card">
          <h3>Studio Website</h3>
          <p>Modern visual identity and conversion-focused landing architecture.</p>
        </article>
        <article class="card">
          <h3>SaaS Dashboard</h3>
          <p>Data-heavy interface optimized for speed, readability, and scalability.</p>
        </article>
        <article class="card">
          <h3>E-commerce Rebuild</h3>
          <p>End-to-end redesign with improved checkout completion and SEO structure.</p>
        </article>
      </div>
    </div>
  </section>

  <section id="experience" class="section">
    <div class="container">
      <h2 class="section-title">Experience</h2>
      <div class="timeline">
        <div class="timeline-item">
          <h4>Senior Frontend Engineer · Independent</h4>
          <small>2022 — Present</small>
        </div>
        <div class="timeline-item">
          <h4>Product Engineer · Creative Tech Studio</h4>
          <small>2019 — 2022</small>
        </div>
        <div class="timeline-item">
          <h4>Web Developer · Digital Agency</h4>
          <small>2016 — 2019</small>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="section">
    <div class="container">
      <h2 class="section-title">Contact</h2>
      <div class="card">
        <p>Email: hello@example.com</p>
      </div>
    </div>
  </section>
</main>
<?php
get_footer();
