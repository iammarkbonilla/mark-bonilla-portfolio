<?php
/**
 * Home Page - Mark Bonilla Portfolio
 * Engaging hero header with animations
 */
$current_page = 'home';
$page_title = 'Home';
$page_description = 'Mark Bonilla - Designer & Developer crafting digital experiences that convert and captivate.';
include __DIR__ . '/header.php';
?>

  <!-- ===== HERO SECTION ===== -->
  <section class="hero" id="hero">
    <div class="hero-bg"></div>
    <div class="hero-particles" id="heroParticles"></div>
    <div class="hero-grid"></div>

    <div class="hero-content">
      <div class="hero-eyebrow">
        <span class="pulse-dot"></span>
        Available for new projects
      </div>

      <h1 class="hero-heading">
        <span class="line">I build digital</span>
        <span class="line">experiences that</span>
        <span class="line"><span class="highlight gradient-text">hook &amp; convert.</span></span>
      </h1>

      <p class="hero-subheading">
        Hi, I'm Mark Bonilla &mdash; a designer and developer who turns bold ideas into 
        pixel-perfect, revenue-driving digital products. No fluff. Just results.
      </p>

      <div class="hero-cta">
        <a href="portfolio.php" class="btn btn-primary">View My Work &rarr;</a>
        <a href="contact.php" class="btn btn-outline">Let's Talk</a>
      </div>

      <div class="hero-stats">
        <div class="hero-stat">
          <div class="hero-stat-number gradient-text" data-count="50">0</div>
          <div class="hero-stat-label">Projects Shipped</div>
        </div>
        <div class="hero-stat-divider"></div>
        <div class="hero-stat">
          <div class="hero-stat-number gradient-text" data-count="8">0</div>
          <div class="hero-stat-label">Years Experience</div>
        </div>
        <div class="hero-stat-divider"></div>
        <div class="hero-stat">
          <div class="hero-stat-number gradient-text" data-count="30">0</div>
          <div class="hero-stat-label">Happy Clients</div>
        </div>
      </div>
    </div>

    <div class="scroll-indicator">
      <div class="scroll-mouse"></div>
      <span>Scroll</span>
    </div>
  </section>

  <!-- ===== ABOUT PREVIEW ===== -->
  <section class="about" id="about">
    <div class="container">
      <div class="about-grid">
        <div class="about-image-wrapper reveal-left">
          <div class="about-image">
            <div class="about-image-placeholder">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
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
          <h2 class="section-title">Crafting digital products that <span class="gradient-text">move the needle</span></h2>
          <p>
            I'm a <strong>designer and developer</strong> with over 8 years of experience building digital products 
            that don't just look great &mdash; they perform. From high-converting landing pages to complex web 
            applications, I focus on the intersection of aesthetics and functionality.
          </p>
          <p>
            My approach is simple: understand the business goal first, then design and build the most effective 
            solution. Every pixel, every interaction, every line of code serves a purpose. I believe great design 
            isn't just about making things pretty &mdash; it's about <strong>solving real problems</strong> and 
            creating measurable impact.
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
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SERVICES ===== -->
  <section class="services" id="services">
    <div class="container">
      <div class="services-header reveal">
        <span class="section-label">What I Do</span>
        <h2 class="section-title">Services that <span class="gradient-text">drive results</span></h2>
        <p class="section-subtitle">I combine design thinking with technical execution to deliver end-to-end digital solutions.</p>
      </div>

      <div class="services-grid">
        <div class="service-card reveal">
          <div class="service-icon">&#9670;</div>
          <h3>UI/UX Design</h3>
          <p>User-centered design that balances beauty with usability. From wireframes to polished prototypes, I create interfaces that users love and businesses rely on.</p>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">&#9001;/&#9002;</div>
          <h3>Web Development</h3>
          <p>Clean, performant code built to scale. Whether it's a marketing site or a complex application, I write code that's maintainable, fast, and accessible.</p>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">&#9733;</div>
          <h3>Brand & Strategy</h3>
          <p>Cohesive brand systems and strategic positioning that make you memorable. I help businesses articulate who they are and why it matters to their audience.</p>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">&#9651;</div>
          <h3>Conversion Optimization</h3>
          <p>Data-driven design improvements that turn visitors into customers. I analyze user behavior, identify friction, and implement changes that lift your metrics.</p>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">&#9741;</div>
          <h3>Design Systems</h3>
          <p>Scalable component libraries and design tokens that keep your team aligned. I build systems that accelerate development while ensuring visual consistency.</p>
        </div>

        <div class="service-card reveal">
          <div class="service-icon">&#9874;</div>
          <h3>Technical Consulting</h3>
          <p>Expert guidance on tech stacks, architecture decisions, and development workflows. I help teams make smart choices that save time and reduce risk.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== PORTFOLIO PREVIEW ===== -->
  <section class="portfolio" id="portfolio">
    <div class="container">
      <div class="portfolio-header reveal">
        <span class="section-label">Selected Work</span>
        <h2 class="section-title">Projects that <span class="gradient-text">speak for themselves</span></h2>
        <p class="section-subtitle">A curated selection of projects where design meets measurable business outcomes.</p>
      </div>

      <div class="portfolio-grid">
        <div class="project-card reveal">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Project</h4>
                <span>UI/UX Design</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>FinTech Dashboard</h3>
            <p>A real-time analytics dashboard that increased user engagement by 40% and reduced churn.</p>
            <div class="project-tags">
              <span class="project-tag">UI/UX</span>
              <span class="project-tag">React</span>
              <span class="project-tag">D3.js</span>
            </div>
          </div>
        </div>

        <div class="project-card reveal">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Project</h4>
                <span>Web Development</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>E-Commerce Platform</h3>
            <p>Custom WooCommerce build that drove a 65% increase in online revenue within 3 months of launch.</p>
            <div class="project-tags">
              <span class="project-tag">WordPress</span>
              <span class="project-tag">WooCommerce</span>
              <span class="project-tag">PHP</span>
            </div>
          </div>
        </div>

        <div class="project-card reveal">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Project</h4>
                <span>Brand Strategy</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>SaaS Brand Identity</h3>
            <p>Complete rebrand for a B2B SaaS startup that positioned them as a market leader in their niche.</p>
            <div class="project-tags">
              <span class="project-tag">Branding</span>
              <span class="project-tag">Figma</span>
              <span class="project-tag">Strategy</span>
            </div>
          </div>
        </div>

        <div class="project-card reveal">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Project</h4>
                <span>Conversion Design</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>Landing Page System</h3>
            <p>A template-driven landing page system that cut campaign launch time by 80% and boosted conversions.</p>
            <div class="project-tags">
              <span class="project-tag">Vue.js</span>
              <span class="project-tag">A/B Testing</span>
              <span class="project-tag">Analytics</span>
            </div>
          </div>
        </div>
      </div>

      <div style="text-align:center; margin-top:48px;" class="reveal">
        <a href="portfolio.php" class="btn btn-outline">See All Projects &rarr;</a>
      </div>
    </div>
  </section>

  <!-- ===== TESTIMONIALS ===== -->
  <section class="testimonials" id="testimonials">
    <div class="container">
      <div class="testimonials-header reveal">
        <span class="section-label">Client Love</span>
        <h2 class="section-title">What people <span class="gradient-text">say about me</span></h2>
        <p class="section-subtitle">Don't take my word for it &mdash; here's what my clients have to say.</p>
      </div>

      <div class="testimonials-grid">
        <div class="testimonial-card reveal">
          <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p class="testimonial-text">"Mark completely transformed our online presence. The new site not only looks incredible but our conversion rate doubled in the first month. He truly understands the business side of design."</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">SL</div>
            <div class="testimonial-author-info">
              <h4>Sarah Lancaster</h4>
              <span>CEO, TechFlow Inc.</span>
            </div>
          </div>
        </div>

        <div class="testimonial-card reveal">
          <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p class="testimonial-text">"Working with Mark was a game-changer. He didn't just build what we asked for &mdash; he challenged our assumptions and delivered something far better. Our users love the new experience."</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">JR</div>
            <div class="testimonial-author-info">
              <h4>James Rodriguez</h4>
              <span>Product Lead, Nexus Digital</span>
            </div>
          </div>
        </div>

        <div class="testimonial-card reveal">
          <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <p class="testimonial-text">"The design system Mark created for us has been a force multiplier. Our dev team ships twice as fast now, and everything looks consistent. Best investment we've made in our product."</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">AK</div>
            <div class="testimonial-author-info">
              <h4>Amanda Kim</h4>
              <span>CTO, ScaleUp Labs</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CONTACT CTA ===== -->
  <section class="contact" id="contact">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-info reveal-left">
          <span class="section-label">Get In Touch</span>
          <h2 class="section-title">Let's build something <span class="gradient-text">remarkable</span></h2>
          <p>Have a project in mind or just want to chat? I'm always open to discussing new opportunities, creative ideas, or ways to elevate your digital presence.</p>

          <div class="contact-detail">
            <div class="contact-detail-icon">&#9993;</div>
            <div class="contact-detail-text">
              <span>Email</span>
              <a href="mailto:hello@markbonilla.com">hello@markbonilla.com</a>
            </div>
          </div>

          <div class="contact-detail">
            <div class="contact-detail-icon">&#9742;</div>
            <div class="contact-detail-text">
              <span>Phone</span>
              <p>+1 (555) 123-4567</p>
            </div>
          </div>

          <div class="contact-socials">
            <a href="https://github.com/markbonilla" class="social-link" target="_blank" rel="noopener" title="GitHub">&#9901;</a>
            <a href="https://linkedin.com/in/markbonilla" class="social-link" target="_blank" rel="noopener" title="LinkedIn">&#9903;</a>
            <a href="https://twitter.com/markbonilla" class="social-link" target="_blank" rel="noopener" title="Twitter">&#9889;</a>
            <a href="https://dribbble.com/markbonilla" class="social-link" target="_blank" rel="noopener" title="Dribbble">&#9733;</a>
          </div>
        </div>

        <form class="contact-form reveal-right" id="contactForm" action="contact.php" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" placeholder="Your name" required>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" placeholder="you@company.com" required>
            </div>
          </div>
          <div class="form-group">
            <label for="subject">Subject</label>
            <select id="subject" name="subject">
              <option value="general">General Inquiry</option>
              <option value="project">New Project</option>
              <option value="consulting">Consulting</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Tell me about your project..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">Send Message &rarr;</button>
        </form>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/footer.php'; ?>
