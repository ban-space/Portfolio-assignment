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
    <link rel="stylesheet" href="assets/css/pages/projects.css">
    <script src="assets/js/main.js" defer></script>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <main id="main-content">
        <section class="hero">
            <img class=" hero__background" src="assets/images/hero-bg.jpg" alt="">
            <div class="hero__overlay"></div>
            <div class="hero__inner">
                <h1 id="hero-title">Building useful software. <span>Sharing</span> what I learn.</h1>
                <p class="hero__description">
                    Ban-Tech is where I put the apps and libraries I build as a Software Engineering student,
                    and the practical technology lessons I share on YouTube.
                </p>
                <div class="hero__actions">
                    <a class="hero__button hero__button--primary" href="projects.php">Explore projects</a>
                    <a class="hero__button hero__button--secondary" href="https://youtube.com/@ban_tech"
                        target="_blank">
                        <span>▶</span> Watch on YouTube
                    </a>
                </div>
                <p class="hero__meta"><strong>Biniyam Gebreselassie</strong> · Software Engineering, Bahir Dar
                    University · Year 3</p>
            </div>
        </section>
        <section class="home-overview">
            <div class="home-overview__container">
                <ul class="home-overview__list">
                    <?php
                    $overviewCards = [
                        [
                            "label" => "Projects",
                            "title" => "Software I’ve built.",
                            "description" => "A collection of apps and libraries I’ve built as a Software Engineering student.",
                            "link" => "projects.php"
                        ],
                        [
                            "label" => "Skills",
                            "title" => "Tools and technologies",
                            "description" => "Languages, mobile, data, design, and hardware tools I work with.",
                            "link" => "skills.php"
                        ],
                        [
                            "label" => "Learning",
                            "title" => "Teaching what I learn",
                            "description" => "Explore my technology lessons on YouTube.",
                            "link" => "learning.php"
                        ]
                    ];

                    foreach ($overviewCards as $card) {
                        $label = $card["label"];
                        $title = $card["title"];
                        $description = $card["description"];
                        $link = $card["link"];
                        include __DIR__ . "/includes/overview-card.php";
                    }
                    ?>
                </ul>
            </div>
        </section>
        <section class="featured-work">
            <div class="featured-work__container">
                <div class="featured-work__heading">
                    <div>
                        <h2 id="featured-work-title">A few things I’ve built.</h2>
                    </div>
                    <a class="featured-work__all-link" href="projects.php">See all six projects
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M7 17 17 7M8 7h9v9"></path>
                        </svg>
                    </a>
                </div>
                <div class="projects-list-container">
                    <ul class="projects-grid">
                        <?php
                        $projects = require __DIR__ . "/data/projects.php";
                        require_once __DIR__ . "/utils/project-icons.php";

                        for ($i = 0; $i < 3; $i++) {
                            $projectNumber = $projects[$i]["number"];
                            $projectName = $projects[$i]["name"];
                            $projectStatus = $projects[$i]["status"];
                            $projectKind = $projects[$i]["kind"];
                            $projectSummary = $projects[$i]["summary"];
                            $projectTag1 = $projects[$i]["tag1"];
                            $projectTag2 = $projects[$i]["tag2"];
                            $projectLink = $projects[$i]["link"];
                            $projectIcon = $projects[$i]["icon"];

                            include __DIR__ . "/includes/projectCard.php";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/js/footer.js" defer></script>
</body>

</html>