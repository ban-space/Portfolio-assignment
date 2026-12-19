<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ban-Tech | Projects</title>
    <link rel="stylesheet" href="assets/css/pages/projects.css">
    <link rel="stylesheet" href="assets/css/shared/header.css">
    <link rel="stylesheet" href="assets/css/shared/footer.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <script src="assets/js/main.js" defer></script>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <?php include __DIR__ . "/includes/header.php"; ?>
    <main id="main-content">
        <section class="projects-intro" aria-labelledby="projects-title">
            <div class="projects-intro__container">
                <div>
                    <p class="projects-intro__eyebrow">Selected projects</p>
                    <h1 id="projects-title">Things I’ve built.</h1>
                </div>
                <p class="projects-intro__lede">Five apps and libraries in production, and one campus project currently
                    under development.</p>
            </div>
        </section>
        <section class="projects-list-section">
            <div class="projects-list-container">
                <ul class="projects-grid">
                    <?php
                    $projects = require __DIR__ . "/data/projects.php";
                    require_once __DIR__ . "/utils/project-icons.php";

                    foreach ($projects as $project) {
                        $projectNumber = $project["number"];
                        $projectName = $project["name"];
                        $projectStatus = $project["status"];
                        $projectKind = $project["kind"];
                        $projectSummary = $project["summary"];
                        $projectTag1 = $project["tag1"];
                        $projectTag2 = $project["tag2"];
                        $projectLink = $project["link"];
                        $projectIcon = $project["icon"];

                        include __DIR__ . "/includes/projectCard.php";
                    }
                    ?>
                </ul>
            </div>
        </section>
        <section class="projects-next-step">
            <div class="projects-next-step__container">
                <p>Curious about the tools behind these projects?</p>
                <a href="skills.php">View tools and technologies</a>
            </div>
        </section>
    </main>
    <?php include __DIR__ . "/includes/footer.php"; ?>
    <script src="assets/js/footer.js" defer></script>
</body>

</html>