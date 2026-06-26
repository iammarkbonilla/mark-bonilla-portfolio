<?php
/**
 * About Page - Mark Bonilla Portfolio
 */
$current_page = 'about';
$page_title = 'About';
$page_description = 'Learn more about Mark Bonilla - a designer and developer with 8+ years of experience building digital products.';
include __DIR__ . '/header.php';
?>

  <!-- ===== ABOUT HERO ===== -->
  <section class="about" style="padding-top:160px;" id="about">
    <div class="container">
      <div class="about-grid">
        <div class="about-image-wrapper reveal-left">
          <div class="about-image">
            <div class="about-image-placeholder">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:64px;height:64px;margin-bottom:12px;opacity:0.3;">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
              <span>Your photo here</span>
            </div>
          </div>
          <div class="about-image-glow"></div>
        </div>

        <div class="about-text reveal-right">
          <span class="section-label">About Me</span>
          <h2 class="section-title">I'm Mark Bonilla, a <span class="gradient-text">designer &amp; developer</span> who delivers results</h2>
          <p>
            With over 8 years of hands-on experience in the digital product space, I've developed a sharp focus on 
            what actually matters: <strong>creating experiences that convert visitors into customers</strong>. My work 
            sits at the intersection of design, development, and business strategy &mdash; because beautiful design 
            that doesn't drive results is just decoration.
          </p>
          <p>
            I've worked with startups racing to launch their MVP, established companies needing a digital refresh, 
            and agencies looking for a reliable partner. Across all of these, the pattern is the same: I listen first, 
            understand the business goals, and then craft solutions that are both visually compelling and functionally 
            bulletproof.
          </p>
          <p>
            My toolkit spans from <strong>Figma to PHP</strong>, from design systems to conversion optimization. I'm not 
            just a designer who codes, or a developer who designs &mdash; I'm someone who understands the full picture 
            and can execute at every level. That means fewer handoff problems, faster iterations, and better outcomes.
          </p>

          <div class="skills-grid">
            <div class="skill-tag"><span class="dot"></span>UI/UX Design</div>
            <div class="skill-tag"><span class="dot"></span>Frontend Development</div>
            <div class="skill-tag"><span class="dot"></span>React / Vue.js</div>
            <div class="skill-tag"><span class="dot"></span>PHP / WordPress</div>
            <div class="skill-tag"><span class="dot"></span>Figma / Sketch</div>
            <div class="skill-tag"><span class="dot"></span>Brand Strategy</div>
            <div class="skill-tag"><span class="dot"></span>SEO Optimization</div>
            <div class="skill-tag"><span class="dot"></span>Conversion Design</div>
            <div class="skill-tag"><span class="dot"></span>JavaScript / TypeScript</div>
            <div class="skill-tag"><span class="dot"></span>Node.js</div>
            <div class="skill-tag"><span class="dot"></span>MySQL / PostgreSQL</div>
            <div class="skill-tag"><span class="dot"></span>Git / CI/CD</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== EXPERIENCE TIMELINE ===== -->
  <section class="services" id="experience">
    <div class="container">
      <div class="services-header reveal">
        <span class="section-label">Experience</span>
        <h2 class="section-title">My professional <span class="gradient-text">journey</span></h2>
        <p class="section-subtitle">Key roles and milestones that have shaped my approach to design and development.</p>
      </div>

      <div class="services-grid">
        <div class="service-card reveal">
          <div class="service-icon">&#9733;</div>
          <h3>Senior Product Designer</h3>
          <p>Led design for a SaaS platform serving 100K+ users. Established the design system, mentored junior designers, and increased user satisfaction scores by 35%.</p>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">&#9001;/&#9002;</div>
          <h3>Frontend Developer</h3>
          <p>Built responsive, accessible web applications for enterprise clients. Specialized in React, performance optimization, and component architecture at scale.</p>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">&#9670;</div>
          <h3>Freelance Consultant</h3>
          <p>Worked directly with founders and C-level execs to transform their digital presence. Delivered projects across fintech, e-commerce, and healthcare verticals.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CTA ===== -->
  <section class="contact" id="cta" style="text-align:center; padding:100px 0;">
    <div class="container reveal">
      <span class="section-label">Ready?</span>
      <h2 class="section-title">Let's create something <span class="gradient-text">extraordinary</span></h2>
      <p class="section-subtitle" style="margin:0 auto 32px;">I'm currently accepting new projects. Let's discuss how I can help you achieve your goals.</p>
      <a href="contact.php" class="btn btn-primary">Start a Project &rarr;</a>
    </div>
  </section>

<?php include __DIR__ . '/footer.php'; ?>
