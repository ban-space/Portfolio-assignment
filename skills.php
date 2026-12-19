<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | Skills</title>
    <link rel="stylesheet" href="assets/css/pages/skills.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <link rel="stylesheet" href="assets/css/global.css">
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
    <?php include __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/js/footer.js" defer></script>
</body>

</html>