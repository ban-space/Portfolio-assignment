<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | Contact</title>
    <link rel="stylesheet" href="assets/css/pages/contact.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <script src="assets/js/main.js" defer></script>

    <script src="assets/js/footer.js" defer></script>
</head>

<body>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <main id="main-content">
        <section class="contact-intro">
            <div class="contact-intro__container">
                <div>
                    <p class="contact-intro__eyebrow">Contact</p>
                    <h1>Let’s talk.</h1>
                </div>
                <p class="contact-intro__lede">Questions about a project, a lesson idea, or something you’re building?
                    Send a note or reach me on any of these.</p>
            </div>
        </section>

        <section class="contact-content">
            <div class="contact-content__container">
                <form class="contact-form">
                    <h2>Send a message</h2>
                    <div class="contact-form__fields">
                        <div class="contact-form__row">
                            <div class="contact-field">
                                <label for="name">Name</label>
                                <input id="name" name="name" placeholder="Your name">
                            </div>
                            <div class="contact-field">
                                <label for="email">Email</label>
                                <input id="email" name="email" type="email" placeholder="you@example.com">
                            </div>
                        </div>
                        <div class="contact-field">
                            <label for="subject">Subject</label>
                            <input id="subject" name="subject" placeholder="What’s it about?">
                        </div>
                        <div class="contact-field">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="6" placeholder="Write your message…"></textarea>
                        </div>
                    </div>
                    <button class="contact-form__button" type="button">Send message</button>
                </form>

                <div class="contact-online">
                    <h2>Find me online</h2>
                    <?php
                    require_once __DIR__ . "/utils/project-icons.php";
                    $socialLinks = [
                        ["github", "GitHub", "ban-space", "https://github.com/ban-space"],
                        ["linkedin", "LinkedIn", "ban-tech", "https://www.linkedin.com/in/ban-tech"],
                        ["youtube", "YouTube", "@ban_tech", "https://youtube.com/@ban_tech"],
                        ["telegram", "Telegram", "@ban_devs", "https://t.me/ban_devs"]
                    ];
                    ?>
                    <ul class="contact-online__list">
                        <?php foreach ($socialLinks as $social): ?>
                            <li>
                                <?php
                                $socialIcon = $social[0];
                                $socialName = $social[1];
                                $socialHandle = $social[2];
                                $socialLink = $social[3];
                                include __DIR__ . "/includes/online-card.php";
                                ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . "/includes/footer.php"; ?>
</body>

</html>