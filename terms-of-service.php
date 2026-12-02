<?php include('include/header.php') ?>

<main id="elev-main">
  <section class="elev-legal section-padding-top">
    <div class="container">
      <nav class="elev-legal-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span>Terms of Service</span>
      </nav>

      <article class="elev-legal-body">
        <header>
          <h1>Terms of Service</h1>
          <p class="elev-legal-updated">Last updated: <?php echo date('F j, Y'); ?></p>
          <p>
            These Terms of Service ("Terms") govern your use of the
            <?php echo elev_e(ELEV_SITE_NAME); ?> website and services. By accessing or using
            our website, you agree to be bound by these Terms.
          </p>
        </header>

        <h2>Use of Our Website</h2>
        <p>
          You agree to use our website lawfully and not to misuse, disrupt, or attempt to gain
          unauthorized access to any part of the site or its systems.
        </p>

        <h2>Our Services</h2>
        <p>
          We provide systems, consulting, and support services for nonprofit organizations.
          Specific deliverables, timelines, and pricing are agreed separately for each engagement.
        </p>

        <h2>Intellectual Property</h2>
        <p>
          All content on this website, including text, graphics, logos, and software, is the
          property of <?php echo elev_e(ELEV_SITE_NAME); ?> or its licensors and is protected by
          applicable intellectual property laws.
        </p>

        <h2>Third-Party Links and Tools</h2>
        <p>
          Our website may link to third-party websites or embed third-party tools. We are not
          responsible for the content, policies, or practices of those third parties.
        </p>

        <h2>Disclaimer and Limitation of Liability</h2>
        <p>
          Our website and content are provided "as is" without warranties of any kind. To the
          fullest extent permitted by law, we are not liable for any indirect or consequential
          damages arising from your use of the website or services.
        </p>

        <h2>Changes to These Terms</h2>
        <p>
          We may update these Terms from time to time. Continued use of the website after changes
          take effect constitutes acceptance of the revised Terms.
        </p>

        <h2>Contact Us</h2>
        <p>
          Questions about these Terms? Email
          <a href="mailto:<?php echo elev_e(ELEV_EMAIL); ?>"><?php echo elev_e(ELEV_EMAIL); ?></a>
          or call <a href="tel:<?php echo elev_e(str_replace(array(' ', '(', ')', '-'), '', ELEV_PHONE)); ?>"><?php echo elev_e(ELEV_PHONE_HUMAN); ?></a>.
        </p>
      </article>
    </div>
  </section>
</main>

<?php include('include/footer.php') ?>
