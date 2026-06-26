<?php
/**
 * Portfolio Page - Mark Bonilla Portfolio
 */
$current_page = 'portfolio';
$page_title = 'Portfolio';
$page_description = 'Browse selected projects by Mark Bonilla - UI/UX design, web development, and brand strategy.';
include __DIR__ . '/header.php';
?>

  <!-- ===== PORTFOLIO HERO ===== -->
  <section class="portfolio" style="padding-top:160px;" id="portfolio">
    <div class="container">
      <div class="portfolio-header reveal">
        <span class="section-label">My Work</span>
        <h2 class="section-title">Projects that <span class="gradient-text">deliver impact</span></h2>
        <p class="section-subtitle">Every project below solved a real business problem. Click through to see the strategy, process, and results behind each one.</p>
      </div>

      <div class="portfolio-filters reveal">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="uiux">UI/UX Design</button>
        <button class="filter-btn" data-filter="webdev">Web Development</button>
        <button class="filter-btn" data-filter="brand">Brand & Strategy</button>
        <button class="filter-btn" data-filter="conversion">Conversion</button>
      </div>

      <div class="portfolio-grid" id="portfolioGrid">
        <!-- Project 1 -->
        <div class="project-card reveal" data-category="uiux">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Case Study</h4>
                <span>UI/UX Design</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>FinTech Dashboard</h3>
            <p>A real-time analytics dashboard that increased user engagement by 40% and reduced churn. Designed for data-heavy workflows with an intuitive, clean interface.</p>
            <div class="project-tags">
              <span class="project-tag">UI/UX</span>
              <span class="project-tag">React</span>
              <span class="project-tag">D3.js</span>
            </div>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="project-card reveal" data-category="webdev">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Case Study</h4>
                <span>Web Development</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>E-Commerce Platform</h3>
            <p>Custom WooCommerce build that drove a 65% increase in online revenue within 3 months. Integrated payment gateway, inventory management, and analytics.</p>
            <div class="project-tags">
              <span class="project-tag">WordPress</span>
              <span class="project-tag">WooCommerce</span>
              <span class="project-tag">PHP</span>
            </div>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="project-card reveal" data-category="brand">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Case Study</h4>
                <span>Brand Strategy</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>SaaS Brand Identity</h3>
            <p>Complete rebrand for a B2B SaaS startup that positioned them as a market leader. Included logo, color system, typography, and comprehensive brand guidelines.</p>
            <div class="project-tags">
              <span class="project-tag">Branding</span>
              <span class="project-tag">Figma</span>
              <span class="project-tag">Strategy</span>
            </div>
          </div>
        </div>

        <!-- Project 4 -->
        <div class="project-card reveal" data-category="conversion">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Case Study</h4>
                <span>Conversion Design</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>Landing Page System</h3>
            <p>A template-driven landing page system that cut campaign launch time by 80% and boosted conversions by 25%. Built for speed and A/B testability.</p>
            <div class="project-tags">
              <span class="project-tag">Vue.js</span>
              <span class="project-tag">A/B Testing</span>
              <span class="project-tag">Analytics</span>
            </div>
          </div>
        </div>

        <!-- Project 5 -->
        <div class="project-card reveal" data-category="uiux">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Case Study</h4>
                <span>UI/UX Design</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>Healthcare Patient Portal</h3>
            <p>A HIPAA-compliant patient portal that simplified appointment scheduling, reduced no-shows by 30%, and improved patient satisfaction scores dramatically.</p>
            <div class="project-tags">
              <span class="project-tag">UI/UX</span>
              <span class="project-tag">Accessibility</span>
              <span class="project-tag">React</span>
            </div>
          </div>
        </div>

        <!-- Project 6 -->
        <div class="project-card reveal" data-category="webdev">
          <div class="project-thumbnail">
            <span class="project-thumbnail-placeholder">Project Image</span>
            <div class="project-overlay">
              <div class="project-overlay-content">
                <h4>View Case Study</h4>
                <span>Web Development</span>
              </div>
            </div>
          </div>
          <div class="project-info">
            <h3>Real Estate Platform</h3>
            <p>A property listing platform with advanced search, map integration, and lead capture that generated 200+ qualified leads per month for the client.</p>
            <div class="project-tags">
              <span class="project-tag">PHP</span>
              <span class="project-tag">MySQL</span>
              <span class="project-tag">Google Maps</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CTA ===== -->
  <section class="services" id="cta" style="text-align:center; padding:100px 0;">
    <div class="container reveal">
      <span class="section-label">Like What You See?</span>
      <h2 class="section-title">Let's build your next <span class="gradient-text">success story</span></h2>
      <p class="section-subtitle" style="margin:0 auto 32px;">Every great project starts with a conversation. Tell me about your vision and let's make it happen.</p>
      <a href="contact.php" class="btn btn-primary">Start a Project &rarr;</a>
    </div>
  </section>

<?php include __DIR__ . '/footer.php'; ?>
