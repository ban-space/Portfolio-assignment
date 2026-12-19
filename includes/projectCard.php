<article class="project-card">
    <div class="project-card__top">
        <span class="project-card__number"><?= $projectNumber ?></span>
        <div class="project-card__badges"><span class="project-card__status"><?= $projectStatus ?></span><span
                class="project-card__kind">
                <?= $projectKind ?>
            </span></div>
    </div>
    <h2><?= $projectName ?></h2>
    <p class="project-card__summary">
        <?= $projectSummary ?>
    </p>
    <div class="project-card__bottom">
        <ul class="project-card__tags">
            <li>
                <?= $projectTag1 ?>
            </li>
            <li>
                <?= $projectTag2 ?>
            </li>
        </ul>
        <a class="project-card__external-link" href="<?= $projectLink ?>" target="_blank">
            <?= getProjectIcon($projectIcon) ?>
        </a>
    </div>
</article>