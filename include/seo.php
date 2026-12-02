<?php
/**
 * ============================================================================
 *  Non Profits Elevate — Central SEO / AEO / GEO / LLMO engine
 * ----------------------------------------------------------------------------
 *  Single source of truth for: site identity, per-page metadata, entity
 *  definitions, structured data (Schema.org JSON-LD), FAQ/AEO content,
 *  Open Graph + Twitter cards, canonical URLs, and robots directives.
 *
 *  Edit ELEV_SITE_URL + ELEV_SOCIAL below to match the production domain and
 *  verified social profiles. Everything else is generated automatically.
 * ============================================================================
 */

if (!defined('ELEV_SEO_LOADED')) {
    define('ELEV_SEO_LOADED', true);

    /* -----------------------------------------------------------------
     *  1. SITE-WIDE IDENTITY  (Knowledge Graph / Entity Optimization)
     * ----------------------------------------------------------------- */
    define('ELEV_SITE_NAME',   'Non Profits Elevate');
    define('ELEV_SITE_ALT',    'Nonprofits Elevate');
    define('ELEV_LEGAL_NAME',  'Non Profits Elevate');
    // Production domain — change this one line when the site goes live.
    define('ELEV_SITE_URL',    'https://nonprofitselevate.org');
    define('ELEV_LOCALE',      'en_US');
    define('ELEV_LANG',        'en');
    define('ELEV_THEME_COLOR', '#0875e9');
    define('ELEV_TWITTER',     '@elevatesnp');

    // Contact (NAP) — used in LocalBusiness / ContactPoint schema + footer.
    define('ELEV_EMAIL',       'info@elevatesnp.org');
    define('ELEV_EMAIL_GRANTS','grants@elevatesnp.org');
    define('ELEV_PHONE',       '+1-123-456-7890');
    define('ELEV_PHONE_HUMAN', '(123) 456-7890');
    define('ELEV_AREA_SERVED', 'United States');

    define('ELEV_FOUNDING_YEAR', '2018');
    define('ELEV_LOGO_PATH',   'assets/images/non_profit_logos-01-01.png');

    // Verified social / sameAs profiles — UPDATE to your real profile URLs.
    $GLOBALS['ELEV_SOCIAL'] = array(
        'LinkedIn'  => 'https://www.linkedin.com/company/elevatesnp',
        'Facebook'  => 'https://www.facebook.com/elevatesnp',
        'Instagram' => 'https://www.instagram.com/elevatesnp',
        'X'         => 'https://twitter.com/elevatesnp',
        'YouTube'   => 'https://www.youtube.com/@elevatesnp',
    );

    /* -----------------------------------------------------------------
     *  2. SMALL HELPERS
     * ----------------------------------------------------------------- */

    /** HTML-escape for attribute/text output. */
    function elev_e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /** Build an absolute URL from a site-relative path. */
    function elev_url($path = '') {
        $path = ltrim((string) $path, '/');
        return rtrim(ELEV_SITE_URL, '/') . ($path !== '' ? '/' . $path : '/');
    }

    /** Absolute logo URL. */
    function elev_logo() {
        return elev_url(ELEV_LOGO_PATH);
    }

    /** Current page filename, e.g. "about-us.php" (defaults to index.php). */
    function elev_current_page() {
        $script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : 'index.php';
        $base   = basename(parse_url($script, PHP_URL_PATH));
        return $base !== '' ? $base : 'index.php';
    }

    /** Encode a PHP array as embeddable JSON-LD. */
    function elev_json($data) {
        return json_encode(
            $data,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
    }

    /* -----------------------------------------------------------------
     *  3. PER-PAGE METADATA  (unique title/description/intent per page)
     * ----------------------------------------------------------------- */
    $GLOBALS['ELEV_PAGES'] = array(

        'index.php' => array(
            'path'        => '/',
            'title'       => 'Nonprofit Systems, CRM & Automation Support | Non Profits Elevate',
            'description' => 'Non Profits Elevate equips nonprofits with the systems, CRM, automation, training, and people they need to grow, engage volunteers, raise funds, and expand their impact.',
            'keywords'    => 'nonprofit support, nonprofit CRM, nonprofit automation, volunteer management, fundraising systems, nonprofit consulting',
            'breadcrumb'  => 'Home',
            'schema_type' => 'WebPage',
            'takeaways'   => array(
                'Non Profits Elevate provides end-to-end systems, CRM, and automation built specifically for nonprofit organizations.',
                'Services include consultation, volunteer management, CRM & automation, events, courses, speaking engagements, internships, board recruitment, grants, and fundraising.',
                'The team has supported 250+ nonprofits, mobilized 1M+ volunteers, and managed 500+ programs with a 98% client satisfaction rate.',
                'Free consultations help nonprofits identify the right systems to save time and grow their mission.',
            ),
            'faqs'        => array(
                array('q' => 'What does Non Profits Elevate do?',
                      'a' => 'Non Profits Elevate helps nonprofit organizations operate efficiently and grow their impact by providing CRM systems, automation, volunteer and donor management, training, events support, and strategic consulting tailored to mission-driven teams.'),
                array('q' => 'Who does Non Profits Elevate work with?',
                      'a' => 'We support nonprofits and charities, community organizations, foundations and associations, faith-based organizations, and educational and youth programs of every size.'),
                array('q' => 'How can a nonprofit get started?',
                      'a' => 'Book a free consultation. We review your goals and current operations, then recommend the right systems, automation, and support to help you save time and expand your impact.'),
                array('q' => 'Which services does Non Profits Elevate offer?',
                      'a' => 'Core services include Consultation & Lead Engine, Volunteer Engine, CRM & Automation, Events & Program Engine, Courses & Learning Engine, Speaking Engagements, Internship Management, Board Member Recruitment, Grant Management, and Donor & Fundraising.'),
            ),
        ),

        'about-us.php' => array(
            'path'        => '/about-us.php',
            'title'       => 'About Non Profits Elevate | Our Mission, Vision & Values',
            'description' => 'Learn how Non Profits Elevate empowers mission-driven organizations with tools, training, people, and technology to operate efficiently, grow sustainably, and create lasting community impact.',
            'keywords'    => 'about nonprofit consulting, nonprofit mission, nonprofit capacity building, nonprofit support team',
            'breadcrumb'  => 'About Us',
            'schema_type' => 'AboutPage',
            'takeaways'   => array(
                'Non Profits Elevate was founded on the belief that nonprofits deserve the systems, support, and strategy to do their work even better.',
                'Our mission is to equip nonprofits with the tools, training, people, and technology to operate efficiently and grow sustainably.',
                'Core values: Collaboration, Service, Growth, Trust, Impact, and Community.',
            ),
            'faqs'        => array(
                array('q' => 'What is the mission of Non Profits Elevate?',
                      'a' => 'Our mission is to equip and empower nonprofit organizations with the tools, training, people, and technology they need to operate efficiently, grow sustainably, and create lasting impact in their communities.'),
                array('q' => 'What makes Non Profits Elevate different?',
                      'a' => 'We do more than advise — we become a trusted extension of your team, providing hands-on support, customized solutions, technology that empowers, and people who genuinely care about your success.'),
            ),
        ),

        'consultation.php' => array(
            'path'        => '/consultation.php',
            'title'       => 'Consultation & Lead Opportunity Engine for Nonprofits | Elevates',
            'description' => 'Turn nonprofit interest into booked consultations. Capture inquiries, automate follow-ups, schedule calls, and manage every opportunity in one simple CRM built for nonprofits.',
            'keywords'    => 'nonprofit consultation, lead management, nonprofit CRM, automated follow-up, consultation booking',
            'breadcrumb'  => 'Consultation',
            'is_service'  => true,
            'service'     => 'Consultation & Lead Opportunity Engine',
            'image'       => 'assets/images/consultation-hero.png',
            'takeaways'   => array(
                'The Consultation & Lead Opportunity Engine captures every inquiry from forms, events, and email into one CRM.',
                'Automated first responses, booking links, and follow-ups help nonprofits book more consultations.',
                'Every lead is tracked through a clear pipeline from inquiry to converted opportunity.',
            ),
            'faqs'        => array(
                array('q' => 'How does the Consultation & Lead Engine capture leads?',
                      'a' => 'Website forms, event signups, email requests, and partner inquiries all flow automatically into your CRM, so no opportunity is ever lost.'),
                array('q' => 'Can prospects book consultations automatically?',
                      'a' => 'Yes. Prospects receive a scheduling link and can choose a time that works for them, while your team is instantly notified of every new inquiry.'),
            ),
        ),

        'volunteer.php' => array(
            'path'        => '/volunteer.php',
            'title'       => 'Volunteer Engine — Recruit, Engage & Retain Volunteers | Elevates',
            'description' => 'Build, engage, and retain a volunteer community that powers your mission. A complete system to recruit the right volunteers, onboard smoothly, communicate, and keep them engaged.',
            'keywords'    => 'volunteer management system, recruit volunteers, volunteer engagement, volunteer retention, nonprofit volunteers',
            'breadcrumb'  => 'Volunteer Engine',
            'is_service'  => true,
            'service'     => 'Volunteer Engine',
            'takeaways'   => array(
                'The Volunteer Engine helps nonprofits recruit the right volunteers, onboard them smoothly, and keep them engaged long term.',
                'Features include smart scheduling, automated communication, recognition, and impact tracking.',
                'Result: a reliable volunteer community, saved time, and higher retention.',
            ),
            'faqs'        => array(
                array('q' => 'What is a Volunteer Engine?',
                      'a' => 'It is a complete volunteer management system that handles recruitment, onboarding, scheduling, communication, engagement, and impact tracking in one place.'),
                array('q' => 'How does it improve volunteer retention?',
                      'a' => 'Automated welcome messages, clear communication, recognition, and easy scheduling keep volunteers motivated, appreciated, and connected to your mission.'),
            ),
        ),

        'crm-automations.php' => array(
            'path'        => '/crm-automations.php',
            'title'       => 'Nonprofit CRM & Automation Support | Non Profits Elevate',
            'description' => 'Automate your nonprofit operations with a smarter CRM. Replace scattered spreadsheets and manual tasks with one system to manage leads, volunteers, donors, events, and programs.',
            'keywords'    => 'nonprofit CRM, nonprofit automation, workflow automation, email automation, nonprofit operations software',
            'breadcrumb'  => 'CRM & Automation',
            'is_service'  => true,
            'service'     => 'CRM & Automation Support',
            'image'       => 'assets/images/crm-automations.png',
            'takeaways'   => array(
                'CRM & Automation Support replaces spreadsheets and manual tasks with one connected system.',
                'It automates lead capture, consultation booking, volunteer signups, donor follow-ups, event registrations, course enrollments, and email/SMS.',
                'Nonprofits save 15+ hours per week and make better, data-driven decisions.',
            ),
            'faqs'        => array(
                array('q' => 'What can a nonprofit CRM automate?',
                      'a' => 'It can automate lead capture, consultation booking, volunteer signups, donor and prospect follow-ups, event registrations, course enrollments, intern onboarding, and email and SMS communication.'),
                array('q' => 'How much time does automation save?',
                      'a' => 'Most nonprofits save 15 or more hours every week by automating repetitive tasks, improving response times and freeing the team to focus on their mission.'),
            ),
        ),

        'events.php' => array(
            'path'        => '/events.php',
            'title'       => 'Events & Program Engine for Nonprofits | Non Profits Elevate',
            'description' => 'Plan powerful events and run seamless programs that create lasting impact. Manage planning, promotion, registration, communication, day-of execution, and reporting in one system.',
            'keywords'    => 'nonprofit event management, program management, event registration, event promotion, nonprofit events',
            'breadcrumb'  => 'Events & Program Engine',
            'is_service'  => true,
            'service'     => 'Events & Program Engine',
            'image'       => 'assets/images/event-banner.png',
            'takeaways'   => array(
                'The Events & Program Engine handles planning, promotion, registration, communication, execution, and reporting.',
                'It helps nonprofits increase attendance, streamline planning, and measure impact.',
                'Proven results: 500+ events supported and 50K+ people impacted.',
            ),
            'faqs'        => array(
                array('q' => 'What does the Events & Program Engine include?',
                      'a' => 'It includes event planning, promotion and outreach, registration management, automated communication, day-of execution support, and reporting on attendance and impact.'),
                array('q' => 'Can it manage both online and in-person events?',
                      'a' => 'Yes. The system supports online and in-person events and programs, from registrations and reminders to check-ins, feedback, and outcome reporting.'),
            ),
        ),

        'courses.php' => array(
            'path'        => '/courses.php',
            'title'       => 'Courses & Learning Engine for Nonprofits | Non Profits Elevate',
            'description' => 'Build, launch, and manage nonprofit courses with ease. Create structured trainings, manage learners, automate registrations, track progress, and issue certificates from one dashboard.',
            'keywords'    => 'nonprofit courses, nonprofit training, learning management, online courses, nonprofit education',
            'breadcrumb'  => 'Courses & Learning Engine',
            'is_service'  => true,
            'service'     => 'Courses & Learning Engine',
            'image'       => 'assets/images/courses-banner.png',
            'takeaways'   => array(
                'The Courses & Learning Engine helps nonprofits create, manage, and grow training programs from one dashboard.',
                'It covers course structure, landing pages, registration, learner dashboards, automated communication, and completion tracking.',
                'Ready-made workshops include Fundraising Essentials, Volunteer Management, Grant Writing Basics, and Nonprofit Leadership.',
            ),
            'faqs'        => array(
                array('q' => 'Can nonprofits create their own courses?',
                      'a' => 'Yes. We help you design course structure and modules, build branded landing pages, set up registration and enrollment, and deliver lessons through a learner dashboard.'),
                array('q' => 'What ready-made training is available?',
                      'a' => 'We offer selected courses and workshops for nonprofit teams, including Fundraising Essentials, Volunteer Management, Grant Writing Basics, and Nonprofit Leadership.'),
            ),
        ),

        'speaker.php' => array(
            'path'        => '/speaker.php',
            'title'       => 'Speaking Engagements for Nonprofit Leaders | Non Profits Elevate',
            'description' => 'Get booked for the right stages. We help nonprofits and changemakers find speaking opportunities, build speaker profiles, pitch organizers, prepare talks, and amplify their impact.',
            'keywords'    => 'nonprofit speaking engagements, speaker booking, thought leadership, conference speaking, speaker profile',
            'breadcrumb'  => 'Speaking Engagements',
            'is_service'  => true,
            'service'     => 'Speaking Engagements',
            'image'       => 'assets/images/speaking-hero.png',
            'takeaways'   => array(
                'Speaking Engagements helps nonprofit leaders get booked, prepare powerful talks, and maximize impact on stage.',
                'The service covers opportunity discovery, speaker profile development, outreach, engagement management, and impact tracking.',
                'Results: 150+ speakers supported, 300+ events secured, and reach across 25+ countries.',
            ),
            'faqs'        => array(
                array('q' => 'How do you find speaking opportunities?',
                      'a' => 'We research and match you with events, conferences, panels, and podcasts that align with your mission and expertise, then pitch organizers on your behalf.'),
                array('q' => 'Do you help prepare the presentation?',
                      'a' => 'Yes. We help craft your speaker profile and media kit, and support you with talking points, visuals, and preparation so you deliver with confidence.'),
            ),
        ),

        'interns.php' => array(
            'path'        => '/interns.php',
            'title'       => 'Internship Management Engine for Nonprofits | Non Profits Elevate',
            'description' => 'Recruit, onboard, assign, mentor, and track interns through one structured system. Create meaningful experiences, build future leaders, and amplify your nonprofit\'s impact.',
            'keywords'    => 'nonprofit internship management, intern recruitment, intern onboarding, internship program, future leaders',
            'breadcrumb'  => 'Internship Management',
            'is_service'  => true,
            'service'     => 'Internship Management',
            'image'       => 'assets/images/internship_banner.png',
            'takeaways'   => array(
                'The Internship Management Engine helps nonprofits recruit, onboard, assign, mentor, and track interns in one system.',
                'Features include recruitment, smart onboarding, task management, learning, evaluation, and certificates.',
                'Outcomes: 120+ interns placed, 92% intern satisfaction, and an 80% completion rate.',
            ),
            'faqs'        => array(
                array('q' => 'What does the Internship Management Engine do?',
                      'a' => 'It manages the full intern lifecycle — recruitment, onboarding, task and project management, learning and training, feedback and evaluation, and certificates and recognition.'),
                array('q' => 'How does it help build future leaders?',
                      'a' => 'By pairing interns with mentors, tracking progress, and recognizing achievements, the program develops skills and builds a sustainable pipeline of future leaders.'),
            ),
        ),

        'board-recruitment.php' => array(
            'path'        => '/board-recruitment.php',
            'title'       => 'Board Member Recruitment Engine for Nonprofits | Elevates',
            'description' => 'Recruit stronger, mission-aligned board members. Attract, screen, organize, and onboard leaders through a proven recruitment system, CRM pipeline, and automated follow-up.',
            'keywords'    => 'board member recruitment, nonprofit board, board diversity, board candidate pipeline, nonprofit governance',
            'breadcrumb'  => 'Board Member Recruitment',
            'is_service'  => true,
            'service'     => 'Board Member Recruitment Engine',
            'image'       => 'assets/images/board-recruitment.png',
            'takeaways'   => array(
                'The Board Member Recruitment Engine helps nonprofits attract, screen, and onboard mission-aligned leaders.',
                'It includes role planning, candidate outreach, application forms, a CRM pipeline, screening, interview scheduling, and onboarding.',
                'Result: stronger, more diverse boards and a sustainable leadership pipeline.',
            ),
            'faqs'        => array(
                array('q' => 'How do you recruit nonprofit board members?',
                      'a' => 'We define your board needs and roles, run targeted candidate outreach, capture applications, track every candidate in a CRM pipeline, and support screening, interviews, and onboarding.'),
                array('q' => 'Can it improve board diversity?',
                      'a' => 'Yes. By planning for the skills and diversity you need and reaching the right people through targeted outreach, the system helps build stronger, more diverse boards.'),
            ),
        ),

        'grant.php' => array(
            'path'        => '/grant.php',
            'title'       => 'Grant Readiness & Management Engine for Nonprofits | Elevates',
            'description' => 'Manage grant opportunities with clarity and confidence. Organize documents, track opportunities, manage deadlines, streamline applications, and stay ready for reporting.',
            'keywords'    => 'grant management, grant readiness, grant tracking, grant applications, nonprofit funding',
            'breadcrumb'  => 'Grant Management',
            'is_service'  => true,
            'service'     => 'Grant Readiness & Management Engine',
            'image'       => 'assets/images/grant-hero.png',
            'takeaways'   => array(
                'The Grant Readiness & Management Engine organizes documents, opportunities, deadlines, applications, and reporting in one system.',
                'It includes readiness review, opportunity tracking, document organization, application workflow, deadline reminders, and renewal tracking.',
                'Result: never miss a deadline, submit stronger applications, and manage reporting with less stress.',
            ),
            'faqs'        => array(
                array('q' => 'What is grant readiness?',
                      'a' => 'Grant readiness means having the essential documents, organizational profiles, and information funders look for prepared in advance so you can apply quickly and confidently.'),
                array('q' => 'How does the system prevent missed deadlines?',
                      'a' => 'Automated alerts and reminders track every deadline, while a centralized pipeline keeps opportunities, documents, and team tasks organized from discovery to reporting.'),
            ),
        ),

        'donation.php' => array(
            'path'        => '/donation.php',
            'title'       => 'Donor & Fundraising Engine for Nonprofits | Non Profits Elevate',
            'description' => 'Build stronger donor relationships and increase giving. Attract, steward, and retain donors with smart automation, personalized communication, and powerful fundraising insights.',
            'keywords'    => 'nonprofit fundraising, donor management, donor retention, recurring giving, fundraising automation',
            'breadcrumb'  => 'Donor & Fundraising Engine',
            'is_service'  => true,
            'service'     => 'Donor & Fundraising Engine',
            'image'       => 'assets/images/donor-dashboard.png',
            'takeaways'   => array(
                'The Donor & Fundraising Engine helps nonprofits attract, steward, and retain donors and raise more funds.',
                'It includes donor management, donation forms and campaigns, automated communication, segmentation, recurring giving, and analytics.',
                'Proven impact: 1,800+ active donors, $2.4M+ raised, 68% donor retention, and 3.6x more donations.',
            ),
            'faqs'        => array(
                array('q' => 'How does the Donor & Fundraising Engine increase giving?',
                      'a' => 'It combines donor management, branded donation forms, automated thank-you and appeal communication, segmentation, and recurring giving to build lasting relationships and raise more funds.'),
                array('q' => 'Does it support recurring donations?',
                      'a' => 'Yes. The system supports one-time, recurring, and pledge-based donations, and encourages monthly giving to build sustainable, predictable support.'),
            ),
        ),

        'contact.php' => array(
            'path'        => '/contact.php',
            'title'       => 'Contact Non Profits Elevate | Book a Free Nonprofit Consultation',
            'description' => 'Contact Non Profits Elevate to discuss your goals. Email, call, or book a free consultation to get the systems, CRM, and support your nonprofit mission needs.',
            'breadcrumb'  => 'Contact',
            'schema_type' => 'ContactPage',
            'takeaways'   => array(
                'Email info@elevatesnp.org or call (123) 456-7890 to reach the Non Profits Elevate team.',
                'Book a free consultation to discuss your nonprofit\'s goals and the right systems to support them.',
                'We serve nonprofits and communities across the United States.',
            ),
            'faqs'        => array(
                array('q' => 'How do I contact Non Profits Elevate?',
                      'a' => 'You can email info@elevatesnp.org, call (123) 456-7890, or book a free consultation directly from any page on this website.'),
                array('q' => 'Does Non Profits Elevate offer a free consultation?',
                      'a' => 'Yes. We offer a free initial consultation to understand your nonprofit\'s goals and recommend the right systems, automation, and support.'),
                array('q' => 'What areas does Non Profits Elevate serve?',
                      'a' => 'We support nonprofit organizations and communities nationwide across the United States, working remotely with teams of every size.'),
            ),
        ),

        'privacy-policy.php' => array(
            'path'        => '/privacy-policy.php',
            'title'       => 'Privacy Policy | Non Profits Elevate',
            'description' => 'Read the Non Profits Elevate privacy policy to understand what information we collect, how we use and protect it, and the choices you have regarding your personal data.',
            'keywords'    => 'privacy policy, data protection, personal information',
            'breadcrumb'  => 'Privacy Policy',
            'schema_type' => 'WebPage',
            'robots'      => 'index,follow',
        ),

        'terms-of-service.php' => array(
            'path'        => '/terms-of-service.php',
            'title'       => 'Terms of Service | Non Profits Elevate',
            'description' => 'Review the terms and conditions that govern your use of the Non Profits Elevate website and services.',
            'keywords'    => 'terms of service, terms and conditions, website terms',
            'breadcrumb'  => 'Terms of Service',
            'schema_type' => 'WebPage',
            'robots'      => 'index,follow',
        ),
    );

    /** Return the metadata array for the current page (with safe defaults). */
    function elev_page_meta() {
        $pages = $GLOBALS['ELEV_PAGES'];
        $key   = elev_current_page();

        $defaults = array(
            'path'        => '/' . ($key === 'index.php' ? '' : $key),
            'title'       => ELEV_SITE_NAME . ' — Nonprofit Systems, CRM & Automation',
            'description' => 'Non Profits Elevate equips mission-driven organizations with the systems, support, and resources they need to grow, engage, and create lasting community impact.',
            'keywords'    => 'nonprofit support, nonprofit CRM, nonprofit automation, volunteer management',
            'breadcrumb'  => ELEV_SITE_NAME,
            'schema_type' => 'WebPage',
            'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'image'       => ELEV_LOGO_PATH,
            'is_service'  => false,
        );

        $meta = isset($pages[$key]) ? array_merge($defaults, $pages[$key]) : $defaults;

        if (empty($meta['robots'])) {
            $meta['robots'] = $defaults['robots'];
        }
        if (empty($meta['image'])) {
            $meta['image'] = ELEV_LOGO_PATH;
        }
        // Normalise image to absolute URL.
        if (strpos($meta['image'], 'http') !== 0) {
            $meta['image'] = elev_url($meta['image']);
        }
        $meta['canonical'] = elev_url(ltrim($meta['path'], '/'));
        $meta['key']       = $key;

        return $meta;
    }

    /** Current page FAQs (or empty array). */
    function elev_page_faqs() {
        $meta = elev_page_meta();
        return isset($meta['faqs']) && is_array($meta['faqs']) ? $meta['faqs'] : array();
    }

    /** Current page key takeaways (or empty array). */
    function elev_page_takeaways() {
        $meta = elev_page_meta();
        return isset($meta['takeaways']) && is_array($meta['takeaways']) ? $meta['takeaways'] : array();
    }

    /* -----------------------------------------------------------------
     *  4. <head> META TAGS  (Technical SEO + SMO + AISEO)
     * ----------------------------------------------------------------- */
    function elev_render_head_meta() {
        $m = elev_page_meta();
        $out  = '';

        $out .= '  <meta charset="utf-8">' . "\n";
        $out .= '  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">' . "\n";
        $out .= '  <title>' . elev_e($m['title']) . '</title>' . "\n";
        $out .= '  <meta name="description" content="' . elev_e($m['description']) . '">' . "\n";
        $out .= '  <link rel="canonical" href="' . elev_e($m['canonical']) . '">' . "\n";

        // Preload the above-the-fold hero image on service pages (LCP / Core Web Vitals).
        if (!empty($m['is_service']) && !empty($m['image'])) {
            $out .= '  <link rel="preload" as="image" href="' . elev_e($m['image']) . '" fetchpriority="high">' . "\n";
        }

        $out .= '  <meta name="robots" content="' . elev_e($m['robots']) . '">' . "\n";
        $out .= '  <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">' . "\n";
        $out .= '  <meta name="bingbot" content="index, follow">' . "\n";

        // Authorship / publisher / identity
        $out .= '  <meta name="author" content="' . elev_e(ELEV_SITE_NAME) . '">' . "\n";
        $out .= '  <meta name="publisher" content="' . elev_e(ELEV_SITE_NAME) . '">' . "\n";
        $out .= '  <meta name="application-name" content="' . elev_e(ELEV_SITE_NAME) . '">' . "\n";
        $out .= '  <meta name="theme-color" content="' . elev_e(ELEV_THEME_COLOR) . '">' . "\n";
        $out .= '  <meta name="color-scheme" content="light">' . "\n";
        $out .= '  <meta name="referrer" content="strict-origin-when-cross-origin">' . "\n";
        $out .= '  <meta name="format-detection" content="telephone=no">' . "\n";
        $out .= '  <meta name="rating" content="general">' . "\n";
        $out .= '  <meta http-equiv="content-language" content="' . elev_e(ELEV_LANG) . '">' . "\n";
        $out .= '  <meta name="geo.region" content="US">' . "\n";
        $out .= '  <meta name="geo.placename" content="United States">' . "\n";

        // Internationalization
        $out .= '  <link rel="alternate" hreflang="en" href="' . elev_e($m['canonical']) . '">' . "\n";
        $out .= '  <link rel="alternate" hreflang="x-default" href="' . elev_e($m['canonical']) . '">' . "\n";

        // Open Graph (SMO)
        $ogType = ($m['key'] === 'index.php') ? 'website' : 'article';
        $out .= '  <meta property="og:type" content="' . $ogType . '">' . "\n";
        $out .= '  <meta property="og:site_name" content="' . elev_e(ELEV_SITE_NAME) . '">' . "\n";
        $out .= '  <meta property="og:title" content="' . elev_e($m['title']) . '">' . "\n";
        $out .= '  <meta property="og:description" content="' . elev_e($m['description']) . '">' . "\n";
        $out .= '  <meta property="og:url" content="' . elev_e($m['canonical']) . '">' . "\n";
        $out .= '  <meta property="og:image" content="' . elev_e($m['image']) . '">' . "\n";
        $out .= '  <meta property="og:image:alt" content="' . elev_e($m['title']) . '">' . "\n";
        $out .= '  <meta property="og:locale" content="' . elev_e(ELEV_LOCALE) . '">' . "\n";

        // Twitter / X Cards (SMO)
        $out .= '  <meta name="twitter:card" content="summary_large_image">' . "\n";
        $out .= '  <meta name="twitter:site" content="' . elev_e(ELEV_TWITTER) . '">' . "\n";
        $out .= '  <meta name="twitter:creator" content="' . elev_e(ELEV_TWITTER) . '">' . "\n";
        $out .= '  <meta name="twitter:title" content="' . elev_e($m['title']) . '">' . "\n";
        $out .= '  <meta name="twitter:description" content="' . elev_e($m['description']) . '">' . "\n";
        $out .= '  <meta name="twitter:image" content="' . elev_e($m['image']) . '">' . "\n";
        $out .= '  <meta name="twitter:image:alt" content="' . elev_e($m['title']) . '">' . "\n";

        // Icons + manifest (ASO / PWA)
        $out .= '  <link rel="icon" href="' . elev_e(elev_url('favicon.ico')) . '" sizes="any">' . "\n";
        $out .= '  <link rel="icon" type="image/png" href="' . elev_e(elev_logo()) . '">' . "\n";
        $out .= '  <link rel="apple-touch-icon" href="' . elev_e(elev_logo()) . '">' . "\n";
        $out .= '  <link rel="manifest" href="' . elev_e(elev_url('site.webmanifest')) . '">' . "\n";

        // Discovery
        $out .= '  <link rel="sitemap" type="application/xml" title="Sitemap" href="' . elev_e(elev_url('sitemap.xml')) . '">' . "\n";

        return $out;
    }

    /* -----------------------------------------------------------------
     *  5. JSON-LD STRUCTURED DATA  (Schema.org @graph)
     *     Organization + WebSite + WebPage + Breadcrumbs + Service + FAQ
     * ----------------------------------------------------------------- */
    function elev_render_json_ld() {
        $m       = elev_page_meta();
        $orgId   = elev_url() . '#organization';
        $siteId  = elev_url() . '#website';
        $pageId  = $m['canonical'] . '#webpage';
        $social  = array_values($GLOBALS['ELEV_SOCIAL']);

        /* Organization (NGO) — the central entity. */
        $organization = array(
            '@type'       => array('NGO', 'Organization'),
            '@id'         => $orgId,
            'name'        => ELEV_SITE_NAME,
            'legalName'   => ELEV_LEGAL_NAME,
            'alternateName' => ELEV_SITE_ALT,
            'url'         => elev_url(),
            'logo'        => array(
                '@type'  => 'ImageObject',
                '@id'    => elev_url() . '#logo',
                'url'    => elev_logo(),
                'caption'=> ELEV_SITE_NAME,
            ),
            'image'       => array('@id' => elev_url() . '#logo'),
            'description' => 'Non Profits Elevate equips nonprofit organizations with the systems, CRM, automation, training, and people they need to operate efficiently, grow sustainably, and create lasting community impact.',
            'foundingDate'=> ELEV_FOUNDING_YEAR,
            'email'       => ELEV_EMAIL,
            'telephone'   => ELEV_PHONE,
            'slogan'      => 'Elevating Nonprofits. Strengthening Impact. Building Better Futures.',
            'areaServed'  => array('@type' => 'Country', 'name' => ELEV_AREA_SERVED),
            'knowsAbout'  => array(
                'Nonprofit management', 'Nonprofit CRM', 'Marketing automation',
                'Volunteer management', 'Fundraising', 'Donor management',
                'Grant management', 'Board recruitment', 'Event management',
                'Nonprofit training', 'Internship programs',
            ),
            'contactPoint'=> array(
                '@type'       => 'ContactPoint',
                'contactType' => 'customer support',
                'email'       => ELEV_EMAIL,
                'telephone'   => ELEV_PHONE,
                'areaServed'  => 'US',
                'availableLanguage' => array('English'),
            ),
            'sameAs'      => $social,
        );

        /* WebSite — enables Sitelinks Search Box (SearchAction). */
        $website = array(
            '@type'       => 'WebSite',
            '@id'         => $siteId,
            'url'         => elev_url(),
            'name'        => ELEV_SITE_NAME,
            'description' => 'Systems, CRM, automation, and support for nonprofit organizations.',
            'publisher'   => array('@id' => $orgId),
            'inLanguage'  => 'en-US',
            'potentialAction' => array(
                '@type'       => 'SearchAction',
                'target'      => array(
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => elev_url() . '?s={search_term_string}',
                ),
                'query-input' => 'required name=search_term_string',
            ),
        );

        /* WebPage / AboutPage / etc. */
        $pageType = isset($m['schema_type']) ? $m['schema_type'] : 'WebPage';
        if (!empty($m['is_service'])) {
            $pageType = 'WebPage';
        }
        $webpage = array(
            '@type'       => $pageType,
            '@id'         => $pageId,
            'url'         => $m['canonical'],
            'name'        => $m['title'],
            'description' => $m['description'],
            'isPartOf'    => array('@id' => $siteId),
            'about'       => array('@id' => $orgId),
            'inLanguage'  => 'en-US',
            'primaryImageOfPage' => array(
                '@type' => 'ImageObject',
                'url'   => $m['image'],
            ),
        );

        /* BreadcrumbList */
        $breadcrumb = elev_build_breadcrumb($m);
        $webpage['breadcrumb'] = array('@id' => $m['canonical'] . '#breadcrumb');

        $graph = array($organization, $website, $webpage, $breadcrumb);

        /* Service entity for service pages. */
        if (!empty($m['is_service'])) {
            $graph[] = array(
                '@type'       => 'Service',
                '@id'         => $m['canonical'] . '#service',
                'name'        => isset($m['service']) ? $m['service'] : $m['breadcrumb'],
                'description' => $m['description'],
                'serviceType' => isset($m['service']) ? $m['service'] : $m['breadcrumb'],
                'provider'    => array('@id' => $orgId),
                'areaServed'  => array('@type' => 'Country', 'name' => ELEV_AREA_SERVED),
                'audience'    => array('@type' => 'Audience', 'audienceType' => 'Nonprofit organizations'),
                'url'         => $m['canonical'],
            );
        }

        /* FAQPage — Answer Engine Optimization. */
        $faqs = elev_page_faqs();
        if (!empty($faqs)) {
            $faqItems = array();
            foreach ($faqs as $faq) {
                $faqItems[] = array(
                    '@type'          => 'Question',
                    'name'           => $faq['q'],
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => $faq['a'],
                    ),
                );
            }
            $graph[] = array(
                '@type'      => 'FAQPage',
                '@id'        => $m['canonical'] . '#faq',
                'mainEntity' => $faqItems,
            );
        }

        $jsonld = array(
            '@context' => 'https://schema.org',
            '@graph'   => $graph,
        );

        return '  <script type="application/ld+json">' . "\n"
             . elev_json($jsonld) . "\n"
             . '  </script>' . "\n";
    }

    /** Build the BreadcrumbList node for the current page. */
    function elev_build_breadcrumb($m) {
        $items = array();
        $position = 1;

        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => 'Home',
            'item'     => elev_url(),
        );

        // Service pages sit under a "Services" segment.
        if (!empty($m['is_service'])) {
            $items[] = array(
                '@type'    => 'ListItem',
                'position' => $position++,
                'name'     => 'Services',
                'item'     => elev_url() . '#services',
            );
        }

        if ($m['key'] !== 'index.php') {
            $items[] = array(
                '@type'    => 'ListItem',
                'position' => $position++,
                'name'     => $m['breadcrumb'],
                'item'     => $m['canonical'],
            );
        }

        return array(
            '@type'           => 'BreadcrumbList',
            '@id'             => $m['canonical'] . '#breadcrumb',
            'itemListElement' => $items,
        );
    }
}
