<a class="online-card" href="<?= $socialLink ?>" target="_blank">
    <span class="online-card__icon">
        <?= getProjectIcon($socialIcon) ?>
    </span>
    <span class="online-card__details">
        <strong><?= $socialName ?></strong>
        <span><?= $socialHandle ?></span>
    </span>
    <span class="online-card__arrow">
        <svg viewBox="0 0 24 24">
            <path d="M7 17 17 7M8 7h9v9"></path>
        </svg>
    </span>
</a>