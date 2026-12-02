<?php include('include/header.php') ?>

<main id="elev-main">
  <section class="elev-contact-hero section-padding-top">
    <div class="container">
      <nav class="elev-legal-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span>Contact</span>
      </nav>

      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="eyebrow blue-eyebrow">CONTACT US</span>
          <h1>Let's Build Stronger Systems for Your Nonprofit</h1>
          <div class="title-line"></div>
          <p class="elev-contact-intro">
            Have a question or ready to get started? Reach the Non Profits Elevate team by
            email or phone, or book a free consultation and we'll help you find the right
            systems, CRM, and support for your mission.
          </p>
          <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
            <a href="#" class="btn btn-primary custom-btn js-book-consultation">
              Book a Free Consultation <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
            </a>
            <a href="about-us.php" class="btn btn-outline-primary custom-outline-btn">Learn About Us</a>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="row g-4">
            <div class="col-sm-6">
              <article class="elev-contact-card">
                <div class="elev-contact-icon"><i class="bi bi-envelope-fill" aria-hidden="true"></i></div>
                <h2>Email Us</h2>
                <p>General inquiries</p>
                <a href="mailto:<?php echo elev_e(ELEV_EMAIL); ?>"><?php echo elev_e(ELEV_EMAIL); ?></a>
              </article>
            </div>
            <div class="col-sm-6">
              <article class="elev-contact-card">
                <div class="elev-contact-icon-blue"><i class="bi bi-telephone-fill" aria-hidden="true"></i></div>
                <h2>Call Us</h2>
                <p>Mon–Fri, 9am–5pm</p>
                <a href="tel:<?php echo elev_e(str_replace(array(' ', '(', ')', '-'), '', ELEV_PHONE)); ?>"><?php echo elev_e(ELEV_PHONE_HUMAN); ?></a>
              </article>
            </div>
            <div class="col-sm-6">
              <article class="elev-contact-card">
                <div class="elev-contact-icon"><i class="bi bi-file-earmark-text-fill" aria-hidden="true"></i></div>
                <h2>Grants</h2>
                <p>Grant program inquiries</p>
                <a href="mailto:<?php echo elev_e(ELEV_EMAIL_GRANTS); ?>"><?php echo elev_e(ELEV_EMAIL_GRANTS); ?></a>
              </article>
            </div>
            <div class="col-sm-6">
              <article class="elev-contact-card">
                <div class="elev-contact-icon-blue"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></div>
                <h2>Service Area</h2>
                <p>Working remotely with teams</p>
                <span class="elev-contact-area">Nonprofits &amp; communities nationwide (USA)</span>
              </article>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include('include/footer.php') ?>
