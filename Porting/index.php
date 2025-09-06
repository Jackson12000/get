<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Portfolio — Jackson</title>
  <meta name="description" content="A clean, modern portfolio matching the provided CSS theme." />
  <!-- Link to your external stylesheet (paste the CSS you gave into styles.css) -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container nav">
      <a class="logo" href="#">Jackson<span class="accent">.</span></a>

      <nav>
        <button class="nav-toggle" aria-expanded="false" aria-label="Toggle navigation">
          <span class="bar"></span>
          <span class="bar"></span>
          <span class="bar"></span>
        </button>
        <div class="nav-links" id="navLinks">
          <a href="#home">Home</a>
          <a href="#about">About</a>
          <a href="#projects">Projects</a>
          <a href="#contact">Contact</a>
        </div>
      </nav>
    </div>
  </header>

  <main>
    <section id="home" class="section hero">
      <div class="container hero-content">
        <h1>Hi, I'm <span class="accent">Jackson</span></h1>
        <p class="subtitle">I build clean, accessible web experiences — HTML, CSS & JavaScript. Welcome to a compact snapshot of my work.</p>
        <div class="cta">
          <a class="btn primary" href="#projects">View Projects</a>
          <a class="btn outline" href="#contact">Get in Touch</a>
        </div>

        <div class="social">
          <a href="#">GitHub</a>
          <a href="https://www.linkedin.com/feed/">LinkedIn</a>
          <a href="#">Dribbble</a>
        </div>
      </div>

      <aside class="container" aria-hidden="false">
        <!-- Added personal picture here -->
        <img src="my-picture.jpg" alt="Picture of Jackson" style="max-width:220px; border-radius:50%; margin-bottom:1rem;" />
        <div class="card" style="margin-top:1rem;">
          <div class="card-media">Featured Project</div>
          <div class="card-body">
            <h3>Interactive Local Event Finder</h3>
            <p class="subtitle">A small demo exploring filtering and dynamic event details with vanilla JS.</p>
            <div class="card-actions">
              <a class="btn small" href="#projects">Open</a>
              <a class="btn small" href="#contact">Discuss</a>
            </div>
          </div>
        </div>
      </aside>
    </section>

    <section id="about" class="section">
      <div class="container">
        <h2 class="section-title">About</h2>
        <p class="subtitle">I study Business Information Technology and enjoy building web apps and learning backend development. I focus on crafting simple interfaces and clean code.</p>

        <div class="about-grid" style="margin-top:1rem;">
          <div>
            <h3 class="time">Skills</h3>
            <ul class="chip-list" style="margin-top:.5rem;">
              <li class="chip">HTML</li>
              <li class="chip">CSS</li>
              <li class="chip">JavaScript</li>
              <li class="chip">Git</li>
            </ul>
          </div>

          <div>
            <h3 class="time">Education</h3>
            <p class="subtitle">University of Rwanda — Business Information Technology</p>
          </div>
        </div>
      </div>
    </section>

    <section id="projects" class="section">
      <div class="container">
        <h2 class="section-title">Projects</h2>
        <p class="subtitle">A selection of projects showcasing web fundamentals and small product ideas.</p>

        <div class="projects-grid">
          <article class="card">
            <div class="card-media">Agri-Link</div>
            <div class="card-body">
              <h3>Agri-Link</h3>
              <p class="subtitle">A marketplace concept connecting cultivators and buyers.</p>
              <div class="card-actions">
                <a class="btn small" href="#">Demo</a>
                <a class="btn small" href="#">Code</a>
              </div>
            </div>
          </article>

          <article class="card">
            <div class="card-media">Citizen System</div>
            <div class="card-body">
              <h3>Citizen Engagement</h3>
              <p class="subtitle">MVP for citizens to submit and track complaints to public services.</p>
              <div class="card-actions">
                <a class="btn small" href="#">Demo</a>
                <a class="btn small" href="#">Code</a>
              </div>
            </div>
          </article>

          <article class="card">
            <div class="card-media">IRIBA</div>
            <div class="card-body">
              <h3>IRIBA Company Ltd</h3>
              <p class="subtitle">Project focused on clean water solutions.</p>
              <div class="card-actions">
                <a class="btn small" href="#">Read</a>
                <a class="btn small" href="#">Contact</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="timeline" class="section">
      <div class="container">
        <h2 class="section-title">Timeline</h2>
        <div class="timeline">
          <div class="timeline-item">
            <div class="time">2025 — Internship</div>
            <p class="subtitle">Internship in Muhanga District focused on web development tasks.</p>
          </div>

          <div class="timeline-item">
            <div class="time">2024 — University</div>
            <p class="subtitle">Ongoing studies in Business Information Technology.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="section">
      <div class="container">
        <h2 class="section-title">Contact</h2>
        <p class="subtitle">Want to collaborate or see the full code? Send a message.</p>

        <form class="contact-form" onsubmit="event.preventDefault(); alert('Message sent — demo only');">
          <div class="form-row">
            <label class="time">Name</label>
            <input type="text" placeholder="Your name" required>
          </div>

          <div class="form-row">
            <label class="time">Email</label>
            <input type="email" placeholder="you@example.com" required>
          </div>

          <div class="form-row">
            <label class="time">Message</label>
            <textarea rows="5" placeholder="Say hi..." required></textarea>
          </div>

          <div>
            <button class="btn primary" type="submit">Send Message</button>
          </div>
        </form>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div>© <span id="year"></span> Jackson</div>
      <a class="back-to-top" href="#home">Back to top</a>
    </div>
  </footer>

  <script>
    // small script for nav toggle and year
    (function(){
      const btn = document.querySelector('.nav-toggle');
      const links = document.getElementById('navLinks');
      btn && btn.addEventListener('click', () => {
        const open = links.classList.toggle('open');
        btn.setAttribute('aria-expanded', open);
      });

      document.getElementById('year').textContent = new Date().getFullYear();
    })();
  </script>
</body>
</html>
