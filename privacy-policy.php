<?php include('include/header.php') ?>

<main id="elev-main">
  <section class="elev-legal section-padding-top">
    <div class="container">
      <nav class="elev-legal-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span>Privacy Policy</span>
      </nav>

      <article class="elev-legal-body">
        <header>
          <h1>Privacy Policy</h1>
          <p class="elev-legal-updated">Last updated: <?php echo date('F j, Y'); ?></p>
          <p>
            This Privacy Policy explains how <?php echo elev_e(ELEV_SITE_NAME); ?> ("we", "us", or "our")
            collects, uses, and protects information when you visit our website or use our services.
            We are committed to safeguarding your privacy and handling your data transparently.
          </p>
        </header>

        <h2>Information We Collect</h2>
        <p>We may collect the following types of information:</p>
        <ul>
          <li><strong>Contact information</strong> you provide through forms, such as your name, organization, email address, and phone number.</li>
          <li><strong>Message content</strong> you share when requesting a consultation or contacting us.</li>
          <li><strong>Usage data</strong> such as pages viewed, browser type, and device information collected automatically.</li>
        </ul>

        <h2>How We Use Your Information</h2>
        <p>We use the information we collect to:</p>
        <ul>
          <li>Respond to inquiries and provide requested services.</li>
          <li>Schedule and manage consultations and follow-ups.</li>
          <li>Improve our website, content, and user experience.</li>
          <li>Send relevant updates where you have consented to receive them.</li>
        </ul>

        <h2>How We Protect Your Information</h2>
        <p>
          We apply reasonable technical and organizational measures to protect your personal
          information against unauthorized access, loss, or misuse. No method of transmission
          over the internet is fully secure, but we work to keep your data safe.
        </p>

        <h2>Sharing of Information</h2>
        <p>
          We do not sell your personal information. We may share data with trusted service
          providers who help us operate our website and deliver services, and only as needed
          to perform those functions.
        </p>

        <h2>Your Choices and Rights</h2>
        <p>
          You may request access to, correction of, or deletion of your personal information.
          To exercise any of these rights, contact us using the details below.
        </p>

        <h2>Contact Us</h2>
        <p>
          If you have questions about this Privacy Policy, email us at
          <a href="mailto:<?php echo elev_e(ELEV_EMAIL); ?>"><?php echo elev_e(ELEV_EMAIL); ?></a>
          or call <a href="tel:<?php echo elev_e(str_replace(array(' ', '(', ')', '-'), '', ELEV_PHONE)); ?>"><?php echo elev_e(ELEV_PHONE_HUMAN); ?></a>.
        </p>
      </article>
    </div>
  </section>
</main>

<?php include('include/footer.php') ?>
