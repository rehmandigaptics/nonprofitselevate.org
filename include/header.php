
<?php require_once(__DIR__ . '/seo.php'); ?>
<!doctype html>
<html lang="<?php echo elev_e(ELEV_LANG); ?>" prefix="og: https://ogp.me/ns#">
<head>
<?php echo elev_render_head_meta(); ?>

  <!-- Resource hints (Core Web Vitals) -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/elev-tokens.css">
  <link rel="stylesheet" href="assets/css/elev-enhance.css">

<?php echo elev_render_json_ld(); ?>
</head>
<body>

  <!-- Accessibility: skip to main content -->
  <a class="elev-skip-link" href="#elev-main">Skip to main content</a>

  <!-- Header -->
  <header class="site-header bg-white elev-rsp-header">
    <nav class="navbar elev-rsp-navbar navbar-light" aria-label="Primary navigation">
      <div class="container elev-rsp-header-container">
        <a class="navbar-brand elev-rsp-navbar-brand" href="index.php">
          <img src="assets/images/non_profit_logos-01-01.png" alt="Non Profits Elevate" class="site-logo elev-rsp-site-logo">
        </a>

        <button class="navbar-toggler elev-rsp-navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse elev-rsp-navbar-collapse" id="mainNavbar">
<ul class="navbar-nav elev-rsp-nav-menu mx-auto">
    <li class="nav-item">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about-us.php' ? 'active' : ''; ?>" href="about-us.php">About Us</a>
    </li>

    <?php 
    $services_pages = ['consultation.php','volunteer.php','crm-automations.php','grant.php','donation.php'];
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>

    <li class="nav-item dropdown elev-rsp-nav-dropdown">
        <a class="nav-link dropdown-toggle <?php echo in_array($current_page, $services_pages) ? 'active' : ''; ?>" href="#" role="button" aria-expanded="false">
            Services
        </a>

        <ul class="dropdown-menu elev-rsp-dropdown-menu border-0 shadow-sm rounded-4">
            <li><a class="dropdown-item <?php echo $current_page == 'consultation.php' ? 'active' : ''; ?>" href="consultation.php">Consultation</a></li>
            <li><a class="dropdown-item <?php echo $current_page == 'volunteer.php' ? 'active' : ''; ?>" href="volunteer.php">Volunteer Engine</a></li>
            <li><a class="dropdown-item <?php echo $current_page == 'crm-automations.php' ? 'active' : ''; ?>" href="crm-automations.php">CRM &amp; Automation</a></li>
            <li><a class="dropdown-item <?php echo $current_page == 'grant.php' ? 'active' : ''; ?>" href="grant.php">Grant Management</a></li>
            <li><a class="dropdown-item <?php echo $current_page == 'donation.php' ? 'active' : ''; ?>" href="donation.php">Donor &amp; Fundraising</a></li>
        </ul>
    </li>

    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'events.php' ? 'active' : ''; ?>" href="events.php">Events</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'courses.php' ? 'active' : ''; ?>" href="courses.php">Courses</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'speaker.php' ? 'active' : ''; ?>" href="speaker.php">Speaking Engagement</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'interns.php' ? 'active' : ''; ?>" href="interns.php">Interns</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'board-recruitment.php' ? 'active' : ''; ?>" href="board-recruitment.php">Board member</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a></li>
</ul>

          <a href="#" class="btn btn-primary custom-btn nav-btn elev-rsp-nav-cta js-book-consultation">Book a Consultation</a>
        </div>
      </div>
    </nav>
  </header>

  <?php include(__DIR__ . '/consultation-modal.php'); ?>