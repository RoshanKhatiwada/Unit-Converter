<?php require_once __DIR__ . '/converter-ui.php';
ui_header('Measurement converter');
$categories = ui_categories(); ?>
<main id="main-content" class="home-main">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow"><span class="live-dot"></span> YOUR EVERYDAY MEASUREMENT TOOL</p>
            <h1>Different units.<br>One <span>simple tool.</span></h1>
            <p class="hero-desc">Convert length, mass, temperature, area, volume and speed in one place. A cleaner way to make sense of measurements.</p><a class="primary-btn hero-button" href="length.php">Start converting <?= ui_icon('arrow') ?></a>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="visual-grid"></div>
            <div class="visual-card visual-top"><span>METRIC</span><strong>1 <small>km</small></strong></div>
            <div class="visual-swap"><?= ui_icon('swap') ?></div>
            <div class="visual-card visual-bottom"><span>IMPERIAL</span><strong>0.621 <small>mi</small></strong></div><span class="visual-caption">MEASURE WITHOUT LIMITS</span>
        </div>
    </section>
    <section class="categories" aria-labelledby="category-heading">
        <div class="section-heading">
            <div>
                <p class="eyebrow">EXPLORE THE TOOLKIT</p>
                <h2 id="category-heading">What are you converting?</h2>
            </div><span class="count-label">6 categories · 44 units</span>
        </div>
        <div class="category-grid"><?php foreach ($categories as $key => $cat): ?><a class="category-card" href="<?= $key ?>.php">
                    <div class="card-top"><span class="category-icon <?= $key ?>"><?= ui_icon($key) ?></span><span class="unit-tag"><?= ui_escape($cat[6]) ?></span></div>
                    <h3><?= ui_escape($cat[0]) ?></h3>
                    <p><?= ui_escape($cat[2]) ?></p>
                    <div class="card-bottom"><span><?= count($cat[3]) ?> units available</span><span class="card-arrow"><?= ui_icon('arrow') ?></span></div>
                </a><?php endforeach; ?></div>
    </section>
</main>
<?php ui_footer(); ?>