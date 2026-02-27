<?php
$profile = [
  "name" => "Akobir Jumaboyev",
  "role" => "Junior Web Developer (PHP / JS)",
  "location" => "Tashkent, Uzbekistan",
  "email" => "jumaboyevakobir719@gmail.com",

  "github_user" => "akobircs",
  "telegram_user" => "akobircs",

  "github" => "https://github.com/akobircs",
  "telegram" => "https://t.me/akobircs",
];

$projects = [
  [
    "title" => "Educational Website",
    "desc" => "Learning platform with lessons, quizzes, and admin panel.",
    "tags" => ["PHP", "MySQL", "JS"],
    "demo" => "#",
    "code" => $profile["github"],
  ],
  [
    "title" => "Sales Landing Page",
    "desc" => "Responsive landing page for product marketing with animations.",
    "tags" => ["HTML", "CSS", "JS"],
    "demo" => "#",
    "code" => $profile["github"],
  ],
  [
    "title" => "Portfolio Website",
    "desc" => "Portfolio template with contact form + dark mode.",
    "tags" => ["PHP", "CSS", "JS"],
    "demo" => "#",
    "code" => $profile["github"],
  ],
];

$startup = [
  "name" => "EduPilot",
  "tagline" => "A smart learning platform for students and teachers.",
  "problem" => "Students waste time searching materials, and teachers struggle to track progress in one place.",
  "solution" => "EduPilot brings lessons, tasks, quizzes, and progress tracking into one simple system.",
  "features" => [
    ["title" => "Personal Dashboard", "desc" => "Progress tracking, goals, daily plan."],
    ["title" => "Quizzes & Practice", "desc" => "Auto-graded tests + analytics."],
    ["title" => "Teacher Panel", "desc" => "Create lessons, assign tasks, monitor students."],
    ["title" => "Community", "desc" => "Groups, discussions, and resources."],
  ],
  "roadmap" => [
    ["title" => "MVP", "desc" => "Auth, lessons, quiz module, admin panel."],
    ["title" => "Beta", "desc" => "Analytics, teacher tools, student groups."],
    ["title" => "Launch", "desc" => "Payments, certificates, mobile-friendly experience."],
  ],
  "cta" => "Want to join this startup project? Message me and let's build it together.",
];

function h($s) { return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= h($profile["name"]) ?> — Portfolio</title>
  <meta name="description" content="Portfolio website of <?= h($profile["name"]) ?>." />
<link rel="stylesheet" href="style.css">
</head>
<body>
  <div id="progress"></div>

  <header class="header" id="top">
    <nav class="nav container">
      <a class="logo" href="#top">
        <span class="logoMark">AJ</span>
        <span class="logoText"><?= h($profile["name"]) ?></span>
      </a>

      <button class="navBtn" id="navBtn" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>

      <div class="navLinks" id="navLinks">
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#startup">Startup</a>
        <a href="#contact">Contact</a>
        <button class="modeBtn" id="modeBtn" type="button" aria-label="Toggle dark mode">🌓</button>
      </div>
    </nav>
  </header>

  <main>
    <!-- HERO -->
    <section class="hero container">
      <div class="heroLeft reveal">
        <p class="pill">Open to internships • Junior roles • Remote opportunities</p>

        <h1>
          Hello, I'm <span class="accent"><?= h($profile["name"]) ?></span>
        </h1>

        <p class="subtitle">
          Computer Science student and aspiring full-stack developer focused on building scalable, responsive,
          performance-oriented web applications using PHP, JavaScript, and modern CSS.
        </p>

        <div class="heroMeta">
          <div class="metaItem">
            <span class="metaLabel">Location</span>
            <span class="metaValue"><?= h($profile["location"]) ?></span>
          </div>
          <div class="metaItem">
            <span class="metaLabel">Email</span>
            <a class="metaValue link" href="mailto:<?= h($profile["email"]) ?>"><?= h($profile["email"]) ?></a>
          </div>
        </div>

        <div class="ctaRow">
          <a class="btn primary" href="#projects">View Projects</a>
          <a class="btn ghost" href="#contact">Hire / Collaborate</a>
        </div>

        <div class="socialRow">
  <a class="chip" href="<?= h($profile["github"]) ?>" target="_blank" rel="noopener">
    GitHub: <?= h($profile["github_user"]) ?> ↗
  </a>

  <a class="chip" href="<?= h($profile["telegram"]) ?>" target="_blank" rel="noopener">
    Telegram: @<?= h($profile["telegram_user"]) ?> ↗
  </a>
</div>
      </div>

      <div class="heroRight reveal">
        <div class="avatarCard">
          <div class="avatar">
            <img src="assets/img/avatar.jpg" alt="Avatar" onerror="this.style.display='none'; this.parentElement.classList.add('avatarFallback')" />
            <div class="avatarFallbackText">AJ</div>
          </div>
          <div class="avatarInfo">
            <h3><?= h($profile["name"]) ?></h3>
            <p><?= h($profile["role"]) ?></p>
            <div class="badgeRow">
              <span class="badge">PHP</span>
              <span class="badge">JavaScript</span>
              <span class="badge">CSS</span>
            </div>
          </div>
        </div>

        <div class="statsGrid">
          <div class="stat">
            <div class="statNum" data-count="12">0</div>
            <div class="statLabel">Mini Projects</div>
          </div>
          <div class="stat">
            <div class="statNum" data-count="6">0</div>
            <div class="statLabel">Months Experience</div>
          </div>
          <div class="stat">
            <div class="statNum" data-count="100">0</div>
            <div class="statLabel">% Motivation</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section class="section container" id="about">
      <div class="sectionHead reveal">
        <h2>About</h2>
        <p>Who I am and what I focus on.</p>
      </div>

      <div class="grid2">
        <div class="card reveal">
          <h3>Quick intro</h3>
          <p>
            I am a dedicated Computer Science student with a strong interest in backend development, web technologies,
            and software systems. I focus on writing structured code and building solutions that are functional and user-friendly.
          </p>
          <ul class="list">
            <li>✔ Solid understanding of web development fundamentals</li>
            <li>✔ Actively improving technical + English communication skills</li>
            <li>✔ Sales experience — strong communication and client mindset</li>
          </ul>
        </div>

        <div class="card reveal">
          <h3>What I can build</h3>
          <p>I create structured, secure, and performance-focused web applications.</p>
          <div class="pills">
            <span class="pill2">Business websites</span>
            <span class="pill2">Admin dashboards</span>
            <span class="pill2">Dynamic PHP apps</span>
            <span class="pill2">API integrations</span>
            <span class="pill2">Responsive UI</span>
            <span class="pill2">Database projects</span>
          </div>
        </div>
      </div>
    </section>

    <!-- SKILLS -->
    <section class="section container" id="skills">
      <div class="sectionHead reveal">
        <h2>Skills</h2>
        <p>Tech stack and strengths.</p>
      </div>

      <div class="skillsGrid">
        <div class="skillCard reveal">
          <h3>Frontend</h3>
          <p class="muted">Responsive, interactive, user-friendly interfaces.</p>
          <div class="bars">
            <div class="bar"><span>HTML</span><i style="--w:88%"></i></div>
            <div class="bar"><span>CSS</span><i style="--w:82%"></i></div>
            <div class="bar"><span>JavaScript</span><i style="--w:78%"></i></div>
          </div>
        </div>

        <div class="skillCard reveal">
          <h3>Backend</h3>
          <p class="muted">Forms, server logic, basic security and databases.</p>
          <div class="bars">
            <div class="bar"><span>PHP</span><i style="--w:75%"></i></div>
            <div class="bar"><span>MySQL</span><i style="--w:60%"></i></div>
            <div class="bar"><span>APIs</span><i style="--w:55%"></i></div>
          </div>
        </div>

        <div class="skillCard reveal">
          <h3>Soft skills</h3>
          <p class="muted">Built through real sales + teamwork experience.</p>
          <div class="pills">
            <span class="pill2">Communication</span>
            <span class="pill2">Customer focus</span>
            <span class="pill2">Problem solving</span>
            <span class="pill2">Fast learning</span>
          </div>
        </div>
      </div>
    </section>

    <!-- PROJECTS -->
    <section class="section container" id="projects">
      <div class="sectionHead reveal">
        <h2>Projects</h2>
        <p>A selection of personal and academic projects demonstrating my growth.</p>
      </div>

      <div class="projectsGrid">
        <?php foreach ($projects as $p): ?>
          <article class="projectCard reveal">
            <div class="projectTop">
              <h3><?= h($p["title"]) ?></h3>
              <p class="muted"><?= h($p["desc"]) ?></p>
            </div>

            <div class="tagRow">
              <?php foreach ($p["tags"] as $t): ?>
                <span class="tag"><?= h($t) ?></span>
              <?php endforeach; ?>
            </div>

            <div class="projectActions">
              <a class="btn small" href="<?= h($p["demo"]) ?>" target="_blank" rel="noopener">Live Demo</a>
              <a class="btn small ghost" href="<?= h($p["code"]) ?>" target="_blank" rel="noopener">Source</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ✅ STARTUP SECTION -->
    <section class="section container" id="startup">
      <div class="sectionHead reveal">
        <h2>Startup</h2>
        <p><?= h($startup["tagline"]) ?></p>
      </div>

      <div class="grid2">
        <div class="card reveal">
          <h3><?= h($startup["name"]) ?></h3>
          <div class="startupGrid">
            <div class="startupBlock">
              <h4>Problem</h4>
              <p class="muted"><?= h($startup["problem"]) ?></p>
            </div>
            <div class="startupBlock">
              <h4>Solution</h4>
              <p class="muted"><?= h($startup["solution"]) ?></p>
            </div>
          </div>
          <div class="startupCta">
            <p class="muted"><?= h($startup["cta"]) ?></p>
            <a class="btn primary" href="#contact">Join / Contact</a>
          </div>
        </div>

        <div class="card reveal">
          <h3>Features</h3>
          <div class="featureGrid">
            <?php foreach ($startup["features"] as $f): ?>
              <div class="feature">
                <h4><?= h($f["title"]) ?></h4>
                <p class="muted"><?= h($f["desc"]) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="card reveal" style="margin-top:16px;">
        <h3>Roadmap</h3>
        <div class="roadmap" id="roadmap">
          <?php foreach ($startup["roadmap"] as $i => $r): ?>
            <div class="step <?= $i === 0 ? "active" : "" ?>">
              <div class="dot"></div>
              <div class="stepBody">
                <h4><?= h($r["title"]) ?></h4>
                <p class="muted"><?= h($r["desc"]) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="roadmapActions">
          <button class="btn small ghost" type="button" id="prevStep">← Prev</button>
          <button class="btn small" type="button" id="nextStep">Next →</button>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section class="section container" id="contact">
      <div class="sectionHead reveal">
        <h2>Contact</h2>
        <p>Send a message — it will be saved on your server.</p>
      </div>

      <div class="grid2">
        <div class="card reveal">
          <h3>Let’s work together</h3>
          <p class="muted">
            If you are looking for a motivated junior developer or intern, feel free to contact me.
            I am open to collaboration, internships, and entry-level opportunities.
          </p>
          <div class="contactBox">

  <div>
    <span class="k">Email:</span>
    <a class="link" href=":<?= h($profile["email"]) ?>">
      <?= h($profile["email"]) ?>
    </a>
  </div>

  <div>
    <span class="k">GitHub:</span>
    <a class="link" href="https://github.com/akobircs" target="_blank" rel="noopener">
      akobircs
    </a>
  </div>

  <div>
    <span class="k">Telegram:</span>
    <a class="link" href="https://t.me/akobircs" target="_blank" rel="noopener">
      @akobircs
    </a>
  </div>

</div>
        </div>

        <form class="form card reveal" method="post" action="contact.php" id="contactForm">
          <div class="row">
            <label>
              <span>Name</span>
              <input type="text" name="name" placeholder="Your name" required maxlength="80" />
            </label>

            <label>
              <span>Email</span>
              <input type="email" name="email" placeholder="you@example.com" required maxlength="120" />
            </label>
          </div>

          <label>
            <span>Subject</span>
            <input type="text" name="subject" placeholder="Project / Question" required maxlength="120" />
          </label>

          <label>
            <span>Message</span>
            <textarea name="message" rows="6" placeholder="Write your message..." required maxlength="2000"></textarea>
          </label>

          <input type="text" name="website" autocomplete="off" tabindex="-1" class="honeypot" aria-hidden="true" />

          <button class="btn primary" type="submit">Send Message</button>
          <p class="muted tiny">Works on any hosting with PHP enabled.</p>
        </form>
      </div>
    </section>

    <footer class="footer">
      <div class="container footerInner">
        <p>© <?= date("Y") ?> <?= h($profile["name"]) ?>. All rights reserved.</p>
        <a class="toTop" href="#top">Back to top ↑</a>
      </div>
    </footer>
  </main>

 <script src="script.js"></script>
</body>
</html>