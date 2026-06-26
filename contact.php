<?php
/**
 * Contact Page - Mark Bonilla Portfolio
 */
$current_page = 'contact';
$page_title = 'Contact';
$page_description = 'Get in touch with Mark Bonilla for design, development, and consulting projects.';

// Handle form submission
$form_submitted = false;
$form_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? 'general');
  $message = trim($_POST['message'] ?? '');

  if (empty($name) || empty($email) || empty($message)) {
    $form_error = 'Please fill in all required fields.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $form_error = 'Please enter a valid email address.';
  } else {
    // In production, you would send an email or save to database here.
    // For now, we'll just show a success message.
    $form_submitted = true;
  }
}

include __DIR__ . '/header.php';
?>

  <!-- ===== CONTACT SECTION ===== -->
  <section class="contact" style="padding-top:160px;" id="contact">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-info reveal-left">
          <span class="section-label">Get In Touch</span>
          <h2 class="section-title">Let's build something <span class="gradient-text">remarkable</span></h2>
          <p>Have a project in mind or just want to chat? I'm always open to discussing new opportunities, creative ideas, or ways to elevate your digital presence. Fill out the form or reach out directly &mdash; I typically respond within 24 hours.</p>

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

          <div class="contact-detail">
            <div class="contact-detail-icon">&#9873;</div>
            <div class="contact-detail-text">
              <span>Location</span>
              <p>San Francisco, CA</p>
            </div>
          </div>

          <div class="contact-socials">
            <a href="https://github.com/markbonilla" class="social-link" target="_blank" rel="noopener" title="GitHub">&#9901;</a>
            <a href="https://linkedin.com/in/markbonilla" class="social-link" target="_blank" rel="noopener" title="LinkedIn">&#9903;</a>
            <a href="https://twitter.com/markbonilla" class="social-link" target="_blank" rel="noopener" title="Twitter">&#9889;</a>
            <a href="https://dribbble.com/markbonilla" class="social-link" target="_blank" rel="noopener" title="Dribbble">&#9733;</a>
          </div>
        </div>

        <div class="reveal-right">
          <?php if ($form_submitted): ?>
            <div class="contact-form" style="text-align:center; padding:60px 40px;">
              <div style="font-size:3rem; margin-bottom:16px;">&#10003;</div>
              <h3 style="margin-bottom:12px; color:var(--color-secondary);">Message Sent!</h3>
              <p style="color:var(--color-text-muted);">Thanks for reaching out, <?php echo htmlspecialchars($name); ?>. I'll get back to you within 24 hours.</p>
            </div>
          <?php else: ?>
            <form class="contact-form" id="contactForm" action="contact.php" method="POST">
              <?php if ($form_error): ?>
                <div style="padding:12px 16px; background:rgba(253,121,168,0.1); border:1px solid rgba(253,121,168,0.3); border-radius:8px; margin-bottom:20px; color:var(--color-danger); font-size:0.9rem;">
                  <?php echo htmlspecialchars($form_error); ?>
                </div>
              <?php endif; ?>

              <div class="form-row">
                <div class="form-group">
                  <label for="name">Name *</label>
                  <input type="text" id="name" name="name" placeholder="Your name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label for="email">Email *</label>
                  <input type="email" id="email" name="email" placeholder="you@company.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
              </div>
              <div class="form-group">
                <label for="subject">Subject</label>
                <select id="subject" name="subject">
                  <option value="general" <?php echo ($_POST['subject'] ?? 'general') === 'general' ? 'selected' : ''; ?>>General Inquiry</option>
                  <option value="project" <?php echo ($_POST['subject'] ?? '') === 'project' ? 'selected' : ''; ?>>New Project</option>
                  <option value="consulting" <?php echo ($_POST['subject'] ?? '') === 'consulting' ? 'selected' : ''; ?>>Consulting</option>
                  <option value="other" <?php echo ($_POST['subject'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
                </select>
              </div>
              <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" placeholder="Tell me about your project, timeline, and budget..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
              </div>
              <button type="submit" class="btn btn-primary" style="width:100%;">Send Message &rarr;</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/footer.php'; ?>
