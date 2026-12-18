<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | About</title>
    <link rel="stylesheet" href="assets/css/pages/about.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <script src="assets/js/main.js" defer></script>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <main id="main-content">
        <section class="page-intro" aria-labelledby="about-title">
            <div class="page-intro__container">
                <div>
                    <p class="page-intro__eyebrow"><span class="page-intro__index">01</span><span
                            class="page-intro__rule" aria-hidden="true"></span>About</p>
                    <h1 id="about-title" class="page-intro__title">From circuits to code.</h1>
                </div>
                <p class="page-intro__lede">A student, a builder, and someone who likes explaining how things work.</p>
            </div>
        </section>

        <section class="about-content" aria-label="About Biniyam">
            <div class="about-content__container">
                <figure class="about-portrait">
                    <img class="about-portrait__image" src="assets/images/biniyam-portrait.png"
                        alt="Portrait of Biniyam Gebreselassie">
                    <figcaption><strong>Biniyam Gebreselassie</strong> · Ban-Tech</figcaption>
                </figure>

                <div class="about-story">
                    <p class="about-story__intro">
                        I’m Biniyam Gebreselassie, a third-year Software Engineering student at Bahir Dar University and
                        the person behind Ban-Tech. My interest in technology began with hardware and robotics, then
                        grew into software. I build projects and share practical technology lessons.
                    </p>

                    <dl class="about-facts">
                        <div>
                            <dt>Education</dt>
                            <dd>BSc Software Engineering, Bahir Dar University — third year</dd>
                        </div>
                        <div>
                            <dt>Path</dt>
                            <dd class="about-facts__path">Hardware <span aria-hidden="true">→</span> Robotics <span
                                    aria-hidden="true">→</span> Software</dd>
                        </div>
                        <div class="about-facts__wide">
                            <dt>What I do</dt>
                            <dd>Build apps and libraries, and teach practical technology on YouTube.</dd>
                        </div>
                    </dl>

                    <p class="about-learning"><span aria-hidden="true"></span>Currently learning HTML, CSS, JavaScript,
                        and PHP.</p>

                    <div class="about-actions">
                        <a class="about-button about-button--primary" href="projects.html">See my projects</a>
                        <a class="about-button about-button--secondary" href="skills.html">View skills</a>
                    </div>
                </div>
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
                        <li><a href="about.html" aria-current="page">About</a></li>
                        <li><a href="projects.html">Projects</a></li>
                        <li><a href="skills.html">Skills</a></li>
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