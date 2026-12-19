<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | Learning</title>
    <link rel="stylesheet" href="assets/css/pages/learning.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <script src="assets/js/main.js" defer></script>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <main id="main-content">
        <section class="learning-intro" aria-labelledby="learning-title">
            <div class="learning-intro__container">
                <div>
                    <p class="learning-intro__eyebrow"><span class="learning-intro__index">04</span><span
                            class="learning-intro__rule" aria-hidden="true"></span>Learning &amp; videos</p>
                    <h1 id="learning-title">Practical lessons on YouTube.</h1>
                </div>
                <div class="learning-intro__aside">
                    <p class="learning-intro__lede">On <strong>BanTech (@ban_tech)</strong> I teach what I’ve learned —
                        much of it in Amharic, aimed at beginners.</p>
                    <a class="learning-button learning-button--primary" href="https://youtube.com/@ban_tech"
                        target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path
                                d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z" />
                        </svg>
                        Visit the channel
                    </a>
                </div>
            </div>
        </section>

        <section class="recent-videos" aria-labelledby="recent-videos-title">
            <div class="recent-videos__container">
                <div class="recent-videos__heading">
                    <div>
                        <p class="recent-videos__eyebrow">From the channel</p>
                        <h2 id="recent-videos-title">Recent videos</h2>
                    </div>
                    <a class="recent-videos__channel-link" href="https://youtube.com/@ban_tech" target="_blank"
                        rel="noopener noreferrer">View all videos</a>
                </div>
                <p class="recent-videos__status" data-video-status role="status" aria-live="polite">Loading the latest
                    videos…</p>
                <ol class="recent-videos__grid" data-video-list aria-label="Latest five YouTube videos"></ol>
            </div>
        </section>

        <section class="learning-topics" aria-labelledby="topics-title">
            <div class="learning-topics__container">
                <h2 id="topics-title" class="learning-topics__title">What the channel covers</h2>
                <ol class="learning-topics__grid">
                    <li class="learning-topic-card">
                        <span class="learning-topic-card__number">1</span>
                        <h3>C++ lessons in Amharic</h3>
                        <p>Programming fundamentals explained in Amharic, alongside exam practice.</p>
                    </li>
                    <li class="learning-topic-card">
                        <span class="learning-topic-card__number">2</span>
                        <h3>AI &amp; ChatGPT for beginners</h3>
                        <p>Beginner-oriented guidance on using AI assistants in a practical way.</p>
                    </li>
                    <li class="learning-topic-card">
                        <span class="learning-topic-card__number">3</span>
                        <h3>AI tool tutorials</h3>
                        <p>Walkthroughs of AI tools and how to put them to everyday use.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section class="learning-next-step" aria-label="Suggest a lesson">
            <div class="learning-next-step__container">
                <p>Have a topic you’d like explained?</p>
                <a class="learning-button learning-button--secondary" href="contact.html">Suggest a lesson</a>
            </div>
        </section>
    </main>
    <?php include __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/js/youtube-config.local.js" defer></script>
    <script src="assets/js/learning.js" defer></script>
    <script src="assets/js/footer.js" defer></script>
</body>

</html>