<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | Home</title>
    <link rel="stylesheet" href="assets/css/pages/home.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <script src="assets/js/main.js" defer></script>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <main id="main-content">
        <section class="hero" aria-labelledby="hero-title">
            <img class="hero__background" src="assets/images/hero-bg.jpg" alt="" aria-hidden="true">
            <div class="hero__overlay" aria-hidden="true"></div>
            <div class="hero__inner">
                <p class="hero__badge"><span aria-hidden="true"></span>Student · Builder · Educator</p>
                <h1 id="hero-title">Building useful software. <span>Sharing</span> what I learn.</h1>
                <p class="hero__description">
                    Ban-Tech is where I put the apps and libraries I build as a Software Engineering student,
                    and the practical technology lessons I share on YouTube.
                </p>
                <div class="hero__actions">
                    <a class="hero__button hero__button--primary" href="projects.html">Explore projects</a>
                    <a class="hero__button hero__button--secondary" href="https://youtube.com/@ban_tech" target="_blank"
                        rel="noopener noreferrer">
                        <span aria-hidden="true">▶</span> Watch on YouTube
                    </a>
                </div>
                <p class="hero__meta"><strong>Biniyam Gebreselassie</strong> · Software Engineering, Bahir Dar
                    University · Year 3</p>
            </div>
        </section>
        <section class="home-overview" aria-label="Explore Ban-Tech">
            <div class="home-overview__container">
                <ul class="home-overview__list">
                    <li>
                        <a class="home-overview__card" href="about.html">
                            <span class="home-overview__label">About</span>
                            <span class="home-overview__title">From circuits to code</span>
                            <span class="home-overview__description">Software Engineering student at Bahir Dar
                                University with an interest that started in hardware and robotics.</span>
                            <span class="home-overview__link">Go to About
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M7 17 17 7M8 7h9v9"></path>
                                </svg>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="home-overview__card" href="skills.html">
                            <span class="home-overview__label">Skills</span>
                            <span class="home-overview__title">Tools and technologies</span>
                            <span class="home-overview__description">Languages, mobile, data, design, and hardware tools
                                I work with—plus what I’m learning now.</span>
                            <span class="home-overview__link">Go to Skills
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M7 17 17 7M8 7h9v9"></path>
                                </svg>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="home-overview__card" href="learning.html">
                            <span class="home-overview__label">Learning</span>
                            <span class="home-overview__title">Lessons on YouTube</span>
                            <span class="home-overview__description">Amharic C++ lessons, beginner AI guidance, and AI
                                tool tutorials on BanTech.</span>
                            <span class="home-overview__link">Go to Learning
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M7 17 17 7M8 7h9v9"></path>
                                </svg>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </section>
        <section class="featured-work" aria-labelledby="featured-work-title">
            <div class="featured-work__container">
                <div class="featured-work__heading">
                    <div>
                        <p class="featured-work__eyebrow"><span aria-hidden="true"></span>Featured work</p>
                        <h2 id="featured-work-title">A few things I’ve built.</h2>
                    </div>
                    <a class="featured-work__all-link" href="projects.html">See all six projects
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M7 17 17 7M8 7h9v9"></path>
                        </svg>
                    </a>
                </div>
                <ul class="featured-work__list">
                    <li>
                        <article class="project-card">
                            <div class="project-card__top">
                                <span class="project-card__number">01</span>
                                <span class="project-card__kind">App</span>
                            </div>
                            <h3>FocusForage</h3>
                            <p class="project-card__summary">A local-first study planner with weekly schedules, focus
                                timer sessions, and progress tracking.</p>
                            <div class="project-card__bottom">
                                <ul class="project-card__tags" aria-label="Project tags">
                                    <li>Study planner</li>
                                    <li>Local-first</li>
                                </ul>
                                <a class="project-store-link"
                                    href="https://play.google.com/store/apps/details?id=com.banspace.focusforage"
                                    target="_blank" rel="noopener noreferrer"
                                    aria-label="Open FocusForage on Google Play">
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                            d="M3.5 2.6 13 12 3.5 21.4c-.3-.3-.5-.7-.5-1.2V3.8c0-.5.2-.9.5-1.2Z" />
                                        <path fill="currentColor" d="m3.5 2.6 12.2 6.6L13 12 3.5 2.6Z" />
                                        <path fill="currentColor" d="M3.5 21.4 13 12l2.7 2.8-12.2 6.6Z" />
                                        <path fill="currentColor"
                                            d="m15.7 9.2 4.8 2.6c1 .5 1 1.3 0 1.8l-4.8 2.6L13 12l2.7-2.8Z" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    </li>
                    <li>
                        <article class="project-card">
                            <div class="project-card__top">
                                <span class="project-card__number">02</span>
                                <span class="project-card__kind">App</span>
                            </div>
                            <h3>EthioStudy</h3>
                            <p class="project-card__summary">A learning app organized by subject and chapter, with
                                practice questions and related video lessons.</p>
                            <div class="project-card__bottom">
                                <ul class="project-card__tags" aria-label="Project tags">
                                    <li>Education</li>
                                    <li>Practice</li>
                                </ul>
                                <a class="project-store-link"
                                    href="https://play.google.com/store/apps/details?id=com.banspace.ethiostudy&amp;pcampaignid=web_share"
                                    target="_blank" rel="noopener noreferrer"
                                    aria-label="Open EthioStudy on Google Play">
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                            d="M3.5 2.6 13 12 3.5 21.4c-.3-.3-.5-.7-.5-1.2V3.8c0-.5.2-.9.5-1.2Z" />
                                        <path fill="currentColor" d="m3.5 2.6 12.2 6.6L13 12 3.5 2.6Z" />
                                        <path fill="currentColor" d="M3.5 21.4 13 12l2.7 2.8-12.2 6.6Z" />
                                        <path fill="currentColor"
                                            d="m15.7 9.2 4.8 2.6c1 .5 1 1.3 0 1.8l-4.8 2.6L13 12l2.7-2.8Z" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    </li>
                    <li>
                        <article class="project-card">
                            <div class="project-card__top">
                                <span class="project-card__number">03</span>
                                <span class="project-card__kind">App</span>
                            </div>
                            <h3>Mezmur <span lang="am">(መዝሙር)</span></h3>
                            <p class="project-card__summary">An app for discovering Ethiopian Christian hymns, reading
                                lyrics, listening to audio, and saving songs for offline access.</p>
                            <div class="project-card__bottom">
                                <ul class="project-card__tags" aria-label="Project tags">
                                    <li>Audio</li>
                                    <li>Offline</li>
                                </ul>
                                <a class="project-store-link"
                                    href="https://play.google.com/store/apps/details?id=com.banspace.mezmurapp&amp;pcampaignid=web_share"
                                    target="_blank" rel="noopener noreferrer" aria-label="Open Mezmur on Google Play">
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                            d="M3.5 2.6 13 12 3.5 21.4c-.3-.3-.5-.7-.5-1.2V3.8c0-.5.2-.9.5-1.2Z" />
                                        <path fill="currentColor" d="m3.5 2.6 12.2 6.6L13 12 3.5 2.6Z" />
                                        <path fill="currentColor" d="M3.5 21.4 13 12l2.7 2.8-12.2 6.6Z" />
                                        <path fill="currentColor"
                                            d="m15.7 9.2 4.8 2.6c1 .5 1 1.3 0 1.8l-4.8 2.6L13 12l2.7-2.8Z" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    </li>
                </ul>
            </div>
        </section>
    </main>
    <?php include __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/js/footer.js" defer></script>
</body>

</html>