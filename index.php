
<?php

$profile = $conn->query(
    "SELECT * FROM profile LIMIT 1"
)->fetch_assoc();

$skills = $conn->query(
    "SELECT * FROM skills ORDER BY sort_order ASC"
);

$projects = $conn->query(
    "SELECT * FROM projects ORDER BY id DESC"
);

$education = $conn->query(
    "SELECT * FROM education ORDER BY start_year DESC"
);
$social_media = $conn->query(
    "SELECT * FROM social_media ORDER BY sort_order ASC"
);

?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><— third year CS Student</title>

<meta name="description" content="<?= htmlspecialchars($profile['full_name']) ?> — third year student in wolayta sodo univerisity." />
<meta name="author" content="<?= htmlspecialchars($profile['full_name']) ?>" />
<meta property="og:type" content="website" />
<meta property="og:title" content="<?= htmlspecialchars($profile['full_name']) ?> - Computer Science student" />
<meta property="og:description" content="learning web development." />
<meta name="twitter:card" content="summary_large_image" />
<meta name="theme-color" content="#070a10" />
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>" />

<script>
  (function () {
    try {
      var t = localStorage.getItem('theme');
      if (!t) t = matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
      document.documentElement.dataset.theme = t;
    } catch (e) {}
  })();
</script>

<link rel="stylesheet" href="styles.css" />
</head>

<body>
<a class="skip-link" href="#main">Skip to content</a>

<div class="bg-aurora" aria-hidden="true"></div>
<canvas class="bg-canvas" id="bgCanvas" aria-hidden="true"></canvas>
<div class="cursor-glow" id="cursorGlow" aria-hidden="true"></div>
<div class="progress" id="progress" aria-hidden="true"></div>

<header class="nav" id="nav">
  <div class="nav-inner">
    <a href="#home" class="logo" aria-label="<?= htmlspecialchars($profile['full_name']) ?>— home">
      <span class="logo-mark" aria-hidden="true">MG</span>
      <span><?= htmlspecialchars($profile['full_name']) ?></span>
    </a>

    <nav aria-label="Primary">
      <ul class="nav-links" id="navLinks">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#work">Work</a></li>
        <li><a href="#experience">Educational History</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>

    <div class="nav-actions">
      <button class="icon-btn theme-toggle" id="themeToggle" aria-label="Toggle color theme" title="Toggle theme">
        <svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <circle cx="12" cy="12" r="4.5"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
        </svg>
        <svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>
        </svg>
      </button>

      <button class="icon-btn burger" id="burger" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
      </button>
    </div>
  </div>
</header>

<div class="mobile-menu" id="mobileMenu">
  <ul>
    <li><a href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#work">Work</a></li>
    <li><a href="#experience">Edu History</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</div>

<main id="main">

  <section class="hero" id="home">
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-badge reveal">
          <span class="pulse-dot" aria-hidden="true"></span>
          Available for new projects
        </div>

        <h1 class="reveal" data-delay="1">
          Hi, I'm <span class="grad-text"><?= htmlspecialchars($profile['full_name']) ?></span>.
        </h1>

        <div class="hero-role reveal" data-delay="1" aria-live="polite">
          <span class="prefix">&gt;</span>
          <span id="typed"></span><span class="caret" aria-hidden="true"></span>
        </div>

        <p class="lede reveal" data-delay="2">
         <?= htmlspecialchars($profile['bio']) ?>
        </p>

        <div class="hero-cta reveal" data-delay="2">
          <a href="#work" class="btn btn-primary">
            View my work
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
          <a href="#contact" class="btn">
            Get in touch
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
          </a>
        </div>

        <div class="socials reveal" data-delay="3">

    <?php while ($social = $social_media->fetch_assoc()): ?>

        <a
            href="<?= htmlspecialchars($social['url']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="<?= htmlspecialchars($social['platform']) ?>"
            title="<?= htmlspecialchars($social['platform']) ?>"
        >
            <?= $social['svg_code'] ?>
        </a>

    <?php endwhile; ?>
    </div>
</div>

    <div class="hero-visual reveal" data-delay="2">
        <div class="profile-frame">
    <img
      src="<?= htmlspecialchars($profile['profile_image']) ?>"
      alt="Portrait of <?= htmlspecialchars($profile['full_name']) ?>"
      class="profile-photo"
      loading="eager">
    </div>
  </div>
       <!-- <div class="code-card" aria-hidden="true">
 <div class="code-bar">
            <span class="dot r"></span><span class="dot y"></span><span class="dot g"></span>
            <span class="file">developer.js</span>
          </div>
         <div class="code-body">
<span class="ln"><span class="k">const</span> <span class="p">dev</span> = {</span>
<span class="ln">  <span class="f">Name</span>: <span class="s">'Mulu Gezae'</span>,</span>
<span class="ln">  <span class="f">Role</span>: <span class="s">'Frontend developer'</span>,</span>
<span class="ln">  <span class="f">Location</span>: <span class="s">'Soddo, Ethiopia'</span>,</span>
<span class="ln">  <span class="f">Stack</span>: [<span class="s">'html'</span>, <span class="s">'css'</span>, <span class="s">'js'</span>],</span>
<span class="ln">  <span class="f">focus</span>: <span class="s">'DX &amp; a11y'</span>,</span>
<span class="ln">  <span class="f">shipping</span>: <span class="k">true</span>,</span>
<span class="ln">};</span>
<span class="ln"></span>
<span class="ln"><span class="c">// always learning something new</span></span>
<span class="ln"><span class="k">export default</span> <span class="p">dev</span>;</span>
          </div>
        </div>
        <div class="float-chip one">⚡ 98 Lighthouse</div>
        <div class="float-chip two">♿ WCAG AA</div>
      </div>
    </div>

    <div class="scroll-hint" aria-hidden="true">
      <span class="mouse"></span>
      Scroll
    </div>-->
  </section>

  <section id="about">
    <div class="container">
      <div class="about-grid">
        <div class="about-copy">
          <div class="section-head reveal" style="margin-bottom:22px">
            <span class="eyebrow">About me</span>
            <h2 class="section-title">Be <span class="grad-text">Curious</span> and keep trying</h2>
          </div>
          <p class="reveal" data-delay="1">
             I have strong passion for problem-solving especially math. My passion for mathematics began at age six when a simple challenge from 
            my father sparked my curiosity and love for problem-solving. 
            Despite starting school at eight, I quickly excelled academically and earned a merit-based scholarship to Kallamino Special High School.
          </p>
          <p class="reveal" data-delay="1">
            Although I initially struggled with English-medium instruction, perseverance and self-directed learning helped me overcome the barrier
            and excel in national competitions. Even the COVID-19 pandemic and the devastating war in Tigray could not extinguish my ambition..
          </p>
          <p class="reveal" data-delay="2">
            After returning to school, I achieved 662/700 in the Grade 12 national examination, the second-highest score in my region, and became
            a finalist in the National Mathematics Olympiad. These experiences taught me resilience, determination, and the importance of remaining
            hopeful in the face of adversity.
        </div>

        <div class="stats reveal" data-delay="2">
          <div class="stat"><div class="num" data-count="662" data-suffix="">0</div><div class="label">ESSLCE result</div></div>
          <div class="stat"><div class="num" data-count="3.96" data-suffix="">0</div><div class="label">CGPA past two years</div></div>
          <div class="stat"><div class="num" data-count="12" data-suffix="k">0</div><div class="label">GitHub stars</div></div>
          <div class="stat"><div class="num" data-count="99" data-suffix="%">0</div><div class="label">Uptime maintained</div></div>
        </div>
      </div>
    </div>
  </section>
<section id="skills">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Toolkit</span>
            <h2 class="section-title">What I work with</h2>
            <p class="section-sub">
                A pragmatic stack — chosen for longevity, not hype cycles.
            </p>
        </div>

        <?php
        $groupedSkills = [];

        while ($skill = $skills->fetch_assoc()) {
            $groupedSkills[$skill['category']][] = $skill;
        }

        // Keep the category order from your original design.
        $categoryIcons = [
            'Frontend' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 6-6 6 6 6M16 6l6 6-6 6"/></svg>',

            'Video editing' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg>',

            'Platform & Ops' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 3 7v10l9 5 9-5V7l-9-5Z"/><path d="m3 7 9 5 9-5M12 12v10"/></svg>'
        ];
        ?>

        <div class="skills-grid">

            <?php foreach ($groupedSkills as $category => $categorySkills): ?>
                <article class="skill-card reveal"
                    <?php if ($category === 'Video editing'): ?>
                        data-delay="1"
                    <?php elseif ($category === 'Platform & Ops'): ?>
                        data-delay="2"
                    <?php endif; ?>>
                    <h3>
                        <span class="ico" aria-hidden="true">
                            <?= $categoryIcons[$category] ?? '' ?>
                        </span>
                        <?= htmlspecialchars($category) ?>
                    </h3>
                    <?php foreach ($categorySkills as $skill): ?>
                        <div class="skill">
                            <div class="skill-top">
                                <span>
                                    <?= htmlspecialchars($skill['skill_name']) ?>
                                </span>

                                <span class="val">
                                    <?= (int)$skill['proficiency'] ?>%
                                </span>
                            </div>

                            <div class="bar">
                                <span style="--w:<?= (int)$skill['proficiency'] ?>%"></span>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </article>

            <?php endforeach; ?>

        </div>
    </div>
</section>

  <section id="work">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">Selected work</span>
        <h2 class="section-title">Things I've built</h2>
        <p class="section-sub">A few projects that show my skills on web dev't and video editing</p>
      </div>

      <div class="filters reveal" role="group" aria-label="Filter projects">
        <button class="filter active" data-filter="all">All</button>
        <button class="filter" data-filter="web">Web dev't</button>
        <button class="filter" data-filter="oss">Video editing</button>
        <button class="filter" data-filter="tool">Tools</button>
      </div>

      <div class="projects" id="projects">
        <?php while ($project = $projects->fetch_assoc()): ?>

    <div class="project reveal">

        <img
            src="<?= htmlspecialchars($project['image']) ?>"
            alt="<?= htmlspecialchars($project['project_name']) ?>"
        >

        <h3><?= htmlspecialchars($project['project_name']) ?></h3>

        <p><?= htmlspecialchars($project['description']) ?></p>

        <p><?= htmlspecialchars($project['technologies']) ?></p>

        <a href="<?= htmlspecialchars($project['project_url']) ?>"
           target="_blank"
           rel="noopener noreferrer">
            View Project
        </a>

    </div>

<?php endwhile; ?>
      </div>
    </div>
  </section>

  <section id="experience">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">Educational History</span>
        <h2 class="section-title">Where I've been</h2>
      </div>

      <div class="timeline">
        <div class="tl-item reveal">
          <div class="tl-date">oct 2026 — Present</div>
          <h3>third year computer science</h3>
          <div class="tl-company">Wolayta soddo University</div>
          <p>learning computer languages with special focus on website development and application development</p>
        </div>

        <div class="tl-item reveal" data-delay="1">
         <?php while ($edu = $education->fetch_assoc()): ?>

    <div class="tl-item reveal">

        <h3><?= htmlspecialchars($edu['qualification']) ?></h3>

        <h4><?= htmlspecialchars($edu['institution']) ?></h4>

        <p><?= htmlspecialchars($edu['field_of_study']) ?></p>

        <span>
            <?= htmlspecialchars($edu['start_year']) ?> -
            <?= $edu['end_year'] ? htmlspecialchars($edu['end_year']) : 'Present' ?>
        </span>

        <p><?= htmlspecialchars($edu['description']) ?></p>

    </div>

<?php endwhile; ?>
          <div class="tl-date">2009 — 2017</div>
          <h3>Primary School student</h3>
          <div class="tl-company">Mayenkurkuar primary school</div>
          <p>where I begun my educational journey.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="contact">
    <div class="container">
      <div class="contact-wrap">
        <div class="contact-info reveal">
          <span class="eyebrow">Contact</span>
          <h2 class="section-title">Let's build something <span class="grad-text">good</span>.</h2>
          <p>If you have any suggestion, opinion or question feel free to contact me. I'm open for that and I will reply as fast as I can.</p>

          <a class="contact-line" href="mailto:hello@alexrivera.dev">
            <span class="ico" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            </span>
            <span class="meta"><small>Email</small><span>mulugezae321@gmail.com</span></span>
          </a>

          <a class="contact-line" href="#" rel="noopener">
            <span class="ico" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <span class="meta"><small>Location</small><span>Soddo, Ethiopia · UTC+3</span></span>
          </a>

          <a class="contact-line" href="#" rel="noopener">
            <span class="ico" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg>
            </span>
            <span class="meta"><small>Phone Number</small><span>+251952224245</span></span>
          </a>
        </div>

        <form action="send_messege.php" method="post" class="contact-form reveal" data-delay="1" id="contactForm" novalidate>
          <div class="form-row">
            <div class="field">
              <label for="name">Your name</label>
              <input id="name" name="name" type="text" placeholder="abebe" autocomplete="name" required />
              <span class="err-msg">Please enter your name.</span>
            </div>
            <div class="field">
              <label for="email">Email</label>
              <input id="email" name="email" type="email" placeholder="abebe@example.com" autocomplete="email" required />
              <span class="err-msg">Please enter a valid email address.</span>
            </div>
          </div>

          <div class="field">
            <label for="subject">Subject</label>
            <input id="subject" name="subject" type="text" placeholder="an opinion, a question, a greeting" />
          </div>

          <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Tell me what you are thinking..." required></textarea>
            <span class="err-msg">Please write at least 10 characters.</span>
          </div>

          <button type="submit" class="btn btn-primary">
            Send message
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4 20-7Z"/></svg>
          </button>

          <p class="form-note"> Your message will get me and and I will reply as fast as possible.</p>
        </form>
      </div>
    </div>
  </section>

</main>

<footer>
  <div class="container footer-inner">
    <span>© <span id="year">2026</span> Mulu Gezae. Built with HTML, CSS &amp; JS.</span>
    <span>Designed &amp; coded with care · <a href="#home">Back to top ↑</a></span>
  </div>
</footer>
  
<button class="to-top" id="toTop" aria-label="Back to top">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>

<div class="toast" id="toast" role="status" aria-live="polite">
  <span class="ok-ico" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg>
  </span>
  <span id="toastMsg">Message sent — thank you!</span>
</div>

<script src="script.js"></script>
</body>
</html>