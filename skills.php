<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | Skills</title>
    <link rel="stylesheet" href="assets/css/pages/skills.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <script src="assets/js/main.js" defer></script>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <main id="main-content">
        <section class="skills-intro" aria-labelledby="skills-title">
            <div class="skills-intro__container">
                <div>
                    <p class="skills-intro__eyebrow"><span class="skills-intro__index">03</span><span
                            class="skills-intro__rule" aria-hidden="true"></span>Skills &amp; tools</p>
                    <h1 id="skills-title">Tools I use to build and explore.</h1>
                </div>
                <p class="skills-intro__lede">A growing set of technologies across software development, design, and
                    hardware.</p>
            </div>
        </section>

        <section class="skills-content" aria-label="Tools and technologies">
            <div class="skills-content__container">
                <ul class="skills-grid">
                    <li>
                        <article class="skill-card">
                            <div class="skill-card__top"><span class="skill-card__number">01</span><span
                                    class="skill-card__mark" aria-hidden="true">&lt;/&gt;</span></div>
                            <h2>Programming</h2>
                            <p>Languages and web technologies I work with.</p>
                            <ul class="skill-tags" aria-label="Programming technologies">
                                <li>TypeScript</li>
                                <li>Python</li>
                                <li>C++</li>
                                <li>Java</li>
                                <li>JS</li>
                            </ul>
                        </article>
                    </li>
                    <li>
                        <article class="skill-card">
                            <div class="skill-card__top"><span class="skill-card__number">02</span><span
                                    class="skill-card__mark" aria-hidden="true">◇</span></div>
                            <h2>Mobile development</h2>
                            <p>Tools for building mobile applications.</p>
                            <ul class="skill-tags" aria-label="Mobile development technologies">
                                <li>React Native</li>
                                <li>Expo</li>
                            </ul>
                        </article>
                    </li>
                    <li>
                        <article class="skill-card">
                            <div class="skill-card__top"><span class="skill-card__number">03</span><span
                                    class="skill-card__mark" aria-hidden="true">▦</span></div>
                            <h2>Data</h2>
                            <p>A relational database technology.</p>
                            <ul class="skill-tags" aria-label="Data technologies">
                                <li>PostgreSQL</li>
                                <li>Convex</li>
                            </ul>
                        </article>
                    </li>
                    <li>
                        <article class="skill-card">
                            <div class="skill-card__top"><span class="skill-card__number">04</span><span
                                    class="skill-card__mark" aria-hidden="true">✳</span></div>
                            <h2>Design &amp; media</h2>
                            <p>Tools for interface design and image editing.</p>
                            <ul class="skill-tags" aria-label="Design and media tools">
                                <li>Figma</li>
                                <li>Photoshop</li>
                                <li>Lightroom</li>
                            </ul>
                        </article>
                    </li>
                    <li>
                        <article class="skill-card">
                            <div class="skill-card__top"><span class="skill-card__number">05</span><span
                                    class="skill-card__mark" aria-hidden="true">⌘</span></div>
                            <h2>Tools &amp; hardware</h2>
                            <p>Version control and physical computing.</p>
                            <ul class="skill-tags" aria-label="Tools and hardware">
                                <li>Git/GitHub</li>
                                <li>Arduino</li>
                            </ul>
                        </article>
                    </li>
                </ul>
            </div>
        </section>

        <section class="skills-learning" aria-labelledby="skills-learning-title">
            <div class="skills-learning__container">
                <div class="skills-learning__copy">
                    <p class="skills-learning__eyebrow">In my current course</p>
                    <h2 id="skills-learning-title">Learning by building.</h2>
                    <p>This semester, I’m learning the foundations of web design and programming.</p>
                </div>
                <ul class="skills-learning__tags" aria-label="Current course topics">
                    <li>HTML</li>
                    <li>CSS</li>
                    <li>JavaScript</li>
                    <li>PHP</li>
                </ul>
            </div>
        </section>

        <section class="skills-next-step" aria-label="Explore projects">
            <div class="skills-next-step__container">
                <p>See how I put these tools to use.</p>
                <a href="projects.html">Explore projects</a>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-top">
                <div class="footer-brand-block">
                    <a class="footer-brand" href="index.html">Ban-Tech<span>.</span></a>
                    <p>Building useful software. Sharing what I learn.</p>
                </div>
                <nav class="footer-nav" aria-label="Footer navigation">
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="projects.html">Projects</a></li>
                        <li><a href="skills.html" aria-current="page">Skills</a></li>
                        <li><a href="learning.html">Learning</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </nav>
            </div>
            <div class="footer-bottom">
                <p class="footer-copyright">&copy; <span data-current-year>2026</span> Ban-Tech. All rights reserved.
                </p>
                <ul class="footer-socials">
                    <li><a href="https://github.com/ban-space" target="_blank" rel="noopener noreferrer"
                            aria-label="GitHub">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path
                                    d="M12 .5a11.5 11.5 0 0 0-3.64 22.41c.58.1.79-.25.79-.56v-2c-3.2.7-3.88-1.37-3.88-1.37-.52-1.33-1.28-1.69-1.28-1.69-1.05-.71.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.68 0-1.26.45-2.28 1.19-3.09-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.17 1.18a11 11 0 0 1 5.77 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.59.23 2.76.11 3.05.74.81 1.19 1.83 1.19 3.09 0 4.41-2.69 5.38-5.26 5.67.41.36.78 1.06.78 2.14v3.17c0 .31.21.67.8.56A11.5 11.5 0 0 0 12 .5Z" />
                            </svg>
                        </a></li>
                    <li><a href="https://www.linkedin.com/in/ban-tech" target="_blank" rel="noopener noreferrer"
                            aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path
                                    d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z" />
                            </svg>
                        </a></li>
                    <li><a href="https://youtube.com/@ban_tech" target="_blank" rel="noopener noreferrer"
                            aria-label="YouTube">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path
                                    d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z" />
                            </svg>
                        </a></li>
                    <li><a href="https://t.me/ban_devs" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path
                                    d="M9.78 15.27 9.4 20.6c.54 0 .78-.23 1.06-.51l2.54-2.43 5.27 3.86c.97.53 1.65.25 1.91-.89l3.46-16.2c.31-1.43-.52-1.99-1.46-1.64L1.8 10.62c-1.39.54-1.37 1.32-.24 1.67l5.2 1.62L18.84 6.3c.57-.38 1.09-.17.66.21L9.78 15.27Z" />
                            </svg>
                        </a></li>
                </ul>
            </div>
        </div>
    </footer>
    <script src="assets/js/footer.js" defer></script>
</body>

</html>