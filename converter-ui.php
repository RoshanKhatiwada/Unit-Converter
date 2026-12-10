<?php
// Shared presentation and request handling. The original conversion engine is preferred.
function ui_categories()
{
    return [
        'length' => ['Length', 'Distance & dimensions', 'Convert metric and imperial distances, from millimetres to miles.', ['Inches', 'Feet', 'Yards', 'Miles', 'Millimeters', 'Centimeters', 'Meters', 'Kilometers'], 'meters', 'feet', 'm ↔ ft'],
        'mass' => ['Mass', 'Weight & mass', 'Switch between everyday and metric mass measurements.', ['Pounds', 'Milligrams', 'Grams', 'Kilograms', 'Metric tonnes'], 'kilograms', 'pounds', 'kg ↔ lb'],
        'temperature' => ['Temperature', 'Heat & weather', 'Convert between Celsius, Fahrenheit and Kelvin.', ['Celsius', 'Fahrenheit', 'Kelvin'], 'celsius', 'fahrenheit', '°C ↔ °F'],
        'area' => ['Area', 'Land & surfaces', 'Calculate equivalent areas for land, rooms and surfaces.', ['square inches', 'square feet', 'square yards', 'square miles', 'square millimeters', 'square centimeters', 'square meters', 'square kilometers', 'acres', 'hectares'], 'square_meters', 'square_feet', 'm² ↔ ft²'],
        'volume' => ['Volume', 'Capacity & liquids', 'Convert metric volumes and British imperial measurements.', ['cubic inches', 'cubic feet', 'Imperial gallons', 'Imperial quarts', 'Imperial pints', 'Imperial cups', 'Imperial ounces', 'Imperial tablespoons', 'Imperial teaspoons', 'cubic centimeters', 'cubic meters', 'liters', 'milliliters'], 'liters', 'milliliters', 'L ↔ mL'],
        'speed' => ['Speed', 'Motion & travel', 'Switch between road, scientific and nautical speed units.', ['feet per second', 'miles per hour', 'meters per second', 'kilometers per hour', 'knots'], 'kilometers_per_hour', 'miles_per_hour', 'km/h ↔ mph'],
    ];
}
function ui_escape($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function ui_icon($name)
{
    $paths = [
        'brand' => '<rect x="3" y="4" width="18" height="16" rx="4"/><path d="M7 9h10m-3-3 3 3-3 3M17 15H7m3-3-3 3 3 3"/>',
        'length' => '<rect x="3" y="7" width="18" height="10" rx="2"/><path d="M7 7v4m5-4v3m5-3v4"/>',
        'mass' => '<path d="M5 20h14l-2-12H7L5 20Z"/><circle cx="12" cy="5" r="3"/>',
        'temperature' => '<path d="M9 14.5V5a3 3 0 0 1 6 0v9.5a5 5 0 1 1-6 0Z"/><path d="M12 8v9"/><circle cx="12" cy="18" r="1"/>',
        'area' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 12h16M12 4v16" stroke-dasharray="2 3"/>',
        'volume' => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12 4 7.5M12 12v9"/>',
        'speed' => '<path d="M4 18a9 9 0 1 1 16 0H4Zm8-3 4-5M7 12l1 1m4-5v2m5 3 1-1"/>',
        'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'back' => '<path d="M19 12H5m6 6-6-6 6-6"/>',
        'swap' => '<path d="M4 8h16l-4-4M20 16H4l4 4"/>',
        'copy' => '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'code' => '<path d="m8 6-6 6 6 6m8-12 6 6-6 6m-3-14-2 16"/>',
    ];
    return '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . ($paths[$name] ?? '') . '</svg>';
}
function ui_header($title, $active = '')
{
    $cats = ui_categories();
?>
    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f4f7fa">
        <title><?= ui_escape($title) ?> | Unit Studio</title>
        <link rel="stylesheet" href="styles.css?v=2">
        <script src="script.js?v=2" defer></script>
    </head>

    <body>
        <div class="site-shell">
            <header class="site-header"><a class="brand" href="index.php"><span class="brand-icon"><?= ui_icon('brand') ?></span><span>unit<span class="brand-accent">studio.</span><small>MEASUREMENT CONVERTER</small></span></a><a class="source-link" href="https://github.com/RoshanKhatiwada/Unit-Converter" target="_blank" rel="noopener noreferrer"><?= ui_icon('code') ?><span>View source</span><span aria-hidden="true">↗</span></a></header>
            <?php if ($active): ?><nav class="category-nav" aria-label="Conversion categories"><?php foreach ($cats as $key => $cat): ?><a href="<?= $key ?>.php" <?= $key === $active ? ' class="active" aria-current="page"' : '' ?>><?= ui_icon($key) ?><?= ui_escape($cat[0]) ?></a><?php endforeach; ?></nav><?php endif; ?>
        <?php
    }
    function ui_footer()
    { ?>
            <footer class="site-footer"><span>Unit Studio <span class="footer-dot">·</span> Built with PHP & JavaScript</span><span>Personal development project <span class="footer-dot">·</span> <a href="https://github.com/RoshanKhatiwada" target="_blank" rel="noopener noreferrer">Roshan Khatiwada</a></span></footer>
        </div>
    </body>

    </html>
<?php }
    function ui_unit_keys($category, $labels)
    {
        $units = [];
        foreach ($labels as $label) {
            // Preserve the original option IDs and original optionize() conventions.
            $key = in_array($category, ['length', 'area'], true) ? strtolower(str_replace(' ', '_', $label)) : optionize($label);
            $units[$key] = ucfirst($label);
        }
        return $units;
    }
    function ui_format($value)
    {
        // 12 significant digits, including very small results. Never round to a fixed zero.
        return $value == 0.0 ? '0' : sprintf('%.12g', $value);
    }
    function ui_render_converter($category)
    {
        $cats = ui_categories();
        $cat = $cats[$category];
        $original = __DIR__ . '/includes/functions.php';
        $units = ui_unit_keys($category, $cat[3]);
        $keys = array_keys($units);
        $from = isset($units[$cat[4]]) ? $cat[4] : $keys[0];
        $to = isset($units[$cat[5]]) ? $cat[5] : $keys[1];
        $value = '';
        $result = null;
        $error = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $raw = $_POST['from_value'] ?? '';
            $value = is_string($raw) ? trim($raw) : '';
            $postedFrom = $_POST['from_unit'] ?? '';
            $postedTo = $_POST['to_unit'] ?? '';
            $validUnits = is_string($postedFrom) && is_string($postedTo) && isset($units[$postedFrom], $units[$postedTo]);
            if ($validUnits) {
                $from = $postedFrom;
                $to = $postedTo;
            }
            if (!$validUnits) {
                $error = 'Please choose two valid units.';
            } elseif ($value === '' || strlen($value) > 100 || !is_numeric($value) || !is_finite((float)$value)) {
                $error = 'Enter a valid, finite number to convert.';
            } else {
                try {
                    $fn = 'convert_' . $category;
                    $converted = $fn((float)$value, $from, $to);
                    if (!is_numeric($converted) || !is_finite((float)$converted)) {
                        throw new RuntimeException('Invalid conversion result');
                    }
                    $result = ui_format((float)$converted);
                } catch (Throwable $ex) {
                    error_log('Unit Studio conversion: ' . $ex->getMessage());
                    $error = 'This conversion could not be completed. Check the value and try again.';
                }
            }
        }
        ui_header($cat[0] . ' converter', $category);
?>
    <main class="converter-main" id="main-content"><a href="index.php" class="back-link"><?= ui_icon('back') ?> All converters</a>
        <div class="page-heading"><span class="category-icon <?= $category ?>"><?= ui_icon($category) ?></span>
            <div>
                <p class="eyebrow"><?= ui_escape($cat[1]) ?></p>
                <h1><?= ui_escape($cat[0]) ?> converter<span class="heading-dot">.</span></h1>
                <p class="intro"><?= ui_escape($cat[2]) ?></p>
            </div>
        </div>
        <div class="converter-grid">
            <section class="panel form-panel">
                <div class="panel-heading">
                    <h2>Make a conversion</h2><span>01 / INPUT</span>
                </div>
                <form method="post" action="<?= $category ?>.php" id="conversion-form">
                    <div class="field"><label for="from_value">Value to convert</label><input id="from_value" name="from_value" type="number" step="any" required placeholder="Enter a number" value="<?= ui_escape($value) ?>" aria-describedby="value-help"><small id="value-help">Enter any finite number, including decimals.</small></div>
                    <div class="unit-grid">
                        <div class="field"><label for="from_unit">From</label><select id="from_unit" name="from_unit"><?php foreach ($units as $key => $label): ?><option value="<?= ui_escape($key) ?>" <?= $key === $from ? ' selected' : '' ?>><?= ui_escape($label) ?></option><?php endforeach; ?></select></div><button type="button" id="swap-units" class="swap-btn" aria-label="Swap units" title="Swap units"><?= ui_icon('swap') ?></button>
                        <div class="field"><label for="to_unit">To</label><select id="to_unit" name="to_unit"><?php foreach ($units as $key => $label): ?><option value="<?= ui_escape($key) ?>" <?= $key === $to ? ' selected' : '' ?>><?= ui_escape($label) ?></option><?php endforeach; ?></select></div>
                    </div>
                    <?php if ($error): ?><div class="error-message" role="alert"><?= ui_escape($error) ?></div><?php endif; ?>
                    <div class="form-actions"><button type="submit" name="submit" value="1" class="primary-btn">Convert now <?= ui_icon('arrow') ?></button><a class="reset-link" href="<?= $category ?>.php">Reset</a></div>
                </form>
            </section>
            <section class="panel result-panel" aria-labelledby="result-heading">
                <div class="panel-heading">
                    <h2 id="result-heading">Your result</h2><span>02 / OUTPUT</span>
                </div>
                <div class="result-content" id="result-content" aria-live="polite"><span class="result-label" id="result-label"><?= $result !== null ? 'CONVERTED VALUE' : 'READY TO CONVERT' ?></span><output class="result-number<?= $result !== null && strlen($result) > 10 ? ' long' : '' ?>" id="result-number" for="from_value from_unit to_unit"><?= $result !== null ? ui_escape($result) : '—' ?></output><span class="result-unit" id="result-unit"><?= $result !== null ? ui_escape($units[$to]) : 'Your result will appear here' ?></span></div>
                <div class="result-bottom">
                    <p class="equation" id="equation"><?= $result !== null ? ui_escape($value . ' ' . $units[$from] . ' = ' . $result . ' ' . $units[$to]) : 'Choose your units and enter a value to begin.' ?></p><button type="button" class="copy-btn" id="copy-result" data-result="<?= ui_escape($result ?? '') ?>" <?= $result === null ? ' disabled' : '' ?>><?= ui_icon('copy') ?><span>Copy result</span></button><span class="sr-only" id="copy-status" role="status"></span>
                </div>
            </section>
        </div>
        <section class="note"><span class="note-icon"><?= ui_icon('check') ?></span>
            <div><strong>Built for everyday conversions.</strong>
                <p>Results are calculated on the server using PHP and displayed to up to 12 significant digits. Small rounding differences are possible. Volume units marked Imperial are British imperial units.</p>
            </div>
        </section>
    </main>
<?php ui_footer();
    }
