<?php
/* SEO engine is loaded in header.php; guard in case footer is used standalone. */
if (!defined('ELEV_SEO_LOADED')) { require_once(__DIR__ . '/seo.php'); }

$elev_takeaways = elev_page_takeaways();
$elev_faqs      = elev_page_faqs();
?>

<?php if (!empty($elev_takeaways) || !empty($elev_faqs)): ?>
<!-- Answer Engine Optimization: key takeaways + FAQ (citation-friendly) -->
<section class="elev-answers" aria-labelledby="elev-answers-heading">
  <div class="container">
    <h2 id="elev-answers-heading" class="elev-answers-title">Quick Answers &amp; Key Takeaways</h2>

    <?php if (!empty($elev_takeaways)): ?>
    <div class="elev-takeaways" role="note" aria-label="Key takeaways">
      <h3 class="elev-takeaways-title"><i class="bi bi-stars" aria-hidden="true"></i> Key Takeaways</h3>
      <ul class="elev-takeaways-list">
        <?php foreach ($elev_takeaways as $point): ?>
        <li><?php echo elev_e($point); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <?php if (!empty($elev_faqs)): ?>
    <div class="elev-faq">
      <h3 class="elev-faq-title">Frequently Asked Questions</h3>
      <div class="accordion elev-faq-accordion" id="elevFaqAccordion">
        <?php foreach ($elev_faqs as $i => $faq): $cid = 'elevFaq' . $i; ?>
        <div class="accordion-item">
          <h4 class="accordion-header" id="<?php echo $cid; ?>Heading">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#<?php echo $cid; ?>" aria-expanded="false"
                    aria-controls="<?php echo $cid; ?>">
              <?php echo elev_e($faq['q']); ?>
            </button>
          </h4>
          <div id="<?php echo $cid; ?>" class="accordion-collapse collapse"
               aria-labelledby="<?php echo $cid; ?>Heading" data-bs-parent="#elevFaqAccordion">
            <div class="accordion-body">
              <?php echo elev_e($faq['a']); ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- Site footer (EEAT, NAP, internal linking, social) -->
<footer class="elev-footer" role="contentinfo">
  <div class="container">
    <div class="row g-4 elev-footer-top">
      <div class="col-lg-4">
        <a href="index.php" class="elev-footer-brand" aria-label="<?php echo elev_e(ELEV_SITE_NAME); ?> home">
          <img src="<?php echo elev_e(ELEV_LOGO_PATH); ?>" alt="<?php echo elev_e(ELEV_SITE_NAME); ?> logo" class="elev-footer-logo" width="120" height="36" loading="lazy" decoding="async">
        </a>
        <p class="elev-footer-tagline">
          We equip nonprofits with the systems, support, and resources they need to grow,
          engage their communities, and create lasting impact.
        </p>
        <ul class="elev-footer-social list-unstyled">
          <?php
          $elev_social_icons = array(
            'LinkedIn' => 'bi-linkedin', 'Facebook' => 'bi-facebook',
            'Instagram' => 'bi-instagram', 'X' => 'bi-twitter-x', 'YouTube' => 'bi-youtube',
          );
          foreach ($GLOBALS['ELEV_SOCIAL'] as $name => $url):
            $icon = isset($elev_social_icons[$name]) ? $elev_social_icons[$name] : 'bi-link-45deg';
          ?>
          <li>
            <a href="<?php echo elev_e($url); ?>" target="_blank" rel="noopener noreferrer me"
               aria-label="<?php echo elev_e(ELEV_SITE_NAME . ' on ' . $name); ?>">
              <i class="bi <?php echo $icon; ?>" aria-hidden="true"></i>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="col-6 col-lg-3">
        <h2 class="elev-footer-heading">Services</h2>
        <ul class="elev-footer-links list-unstyled">
          <li><a href="consultation.php">Consultation &amp; Lead Engine</a></li>
          <li><a href="volunteer.php">Volunteer Engine</a></li>
          <li><a href="crm-automations.php">CRM &amp; Automation</a></li>
          <li><a href="events.php">Events &amp; Program Engine</a></li>
          <li><a href="courses.php">Courses &amp; Learning</a></li>
          <li><a href="speaker.php">Speaking Engagements</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-2">
        <h2 class="elev-footer-heading">More</h2>
        <ul class="elev-footer-links list-unstyled">
          <li><a href="interns.php">Internship Management</a></li>
          <li><a href="board-recruitment.php">Board Recruitment</a></li>
          <li><a href="grant.php">Grant Management</a></li>
          <li><a href="donation.php">Donor &amp; Fundraising</a></li>
          <li><a href="about-us.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

      <div class="col-lg-3">
        <h2 class="elev-footer-heading">Contact</h2>
        <address class="elev-footer-contact">
          <p>
            <i class="bi bi-envelope-fill" aria-hidden="true"></i>
            <a href="mailto:<?php echo elev_e(ELEV_EMAIL); ?>"><?php echo elev_e(ELEV_EMAIL); ?></a>
          </p>
          <p>
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
            <a href="tel:<?php echo elev_e(str_replace(array(' ', '(', ')', '-'), '', ELEV_PHONE)); ?>"><?php echo elev_e(ELEV_PHONE_HUMAN); ?></a>
          </p>
          <p>
            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
            Serving nonprofits &amp; communities nationwide
          </p>
        </address>
        <a href="#" class="btn btn-primary custom-btn js-book-consultation elev-footer-cta">
          Book a Consultation <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
        </a>
      </div>
    </div>

    <div class="elev-footer-bottom">
      <p class="elev-footer-copy">
        &copy; <?php echo date('Y'); ?> <?php echo elev_e(ELEV_SITE_NAME); ?>. All rights reserved.
      </p>
      <ul class="elev-footer-legal list-unstyled">
        <li><a href="index.php">Home</a></li>
        <li><a href="about-us.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="privacy-policy.php">Privacy Policy</a></li>
        <li><a href="terms-of-service.php">Terms of Service</a></li>
      </ul>
    </div>
  </div>
</footer>

  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script defer src="assets/js/elev-perf.js"></script>
  <script defer src="assets/js/main.js"></script>
  <script defer src="assets/js/elev-animations.js"></script>
</body>
</html>
