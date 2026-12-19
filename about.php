<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | About</title>
    <link rel="stylesheet" href="assets/css/pages/about.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <link rel="stylesheet" href="assets/css/global.css">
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
    <?php include __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/js/footer.js" defer></script>
</body>

</html>