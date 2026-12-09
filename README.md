# Unit Studio — Measurement Converter

A responsive PHP web application for converting measurements across six categories: length, mass, temperature, area, volume and speed. The redesigned interface includes 44 unit options, clear input controls, a dedicated result panel, unit swapping and a copy-result action.

## Live demo

[Open Unit Studio](https://roshan-khatiwada.site.je/Conversion/)

The URL assumes the existing InfinityFree folder is `Conversion` (case-sensitive). PHP hosting is required for the conversion backend; GitHub Pages alone cannot execute it.

## Features

- Six conversion categories, covering metric and imperial units
- Responsive category cards and consistent navigation
- Server-side PHP calculations and input validation
- Decimal input, read-only result display and up to 12 significant digits
- Swap units, copy result and reset controls
- Escaped output and friendly validation messages
- No database, account or external frontend library required

## Technologies

HTML5, CSS3, vanilla JavaScript, PHP, Git and GitHub. The application is designed for PHP-enabled hosting such as InfinityFree.

## Local setup

Clone the repository and open its folder in VS Code:

```bash
git clone https://github.com/RoshanKhatiwada/Unit-Converter.git
cd Unit-Converter
php -S localhost:8000
```

Open `http://localhost:8000` and choose a category. Press Control+C to stop the server. PHP 8+ is recommended.

## Project structure

```text
index.php                 Main menu
length.php                Length converter
mass.php                  Mass converter
temperature.php           Temperature converter
area.php                  Area converter
volume.php                Volume converter
speed.php                 Speed converter
converter-ui.php          Shared UI and validation
conversion-fallback.php   Standalone conversion engine, used only if original is absent
styles.css                Responsive styles
script.js                 Swap and copy interactions
includes/functions.php    Original conversion engine (included)
```

The original project uses `includes/functions.php`, which is included unchanged in this package. The new UI prioritises the original conversion functions when present; otherwise it uses the included fallback. The fallback implements the same categories and options, with British imperial liquid measures (imperial fluid ounces, cups, etc.). US and Australian cooking measures are not interchangeable with these units. The fallback uses independently specified conversion factors, which may differ slightly in precision from the original.

## How it works

1. Choose a measurement category and enter a number.
2. Select the source and destination units.
3. Submit the form. PHP validates the numeric value and unit identifiers and calls the relevant conversion function.
4. Review the formatted result. Swap the units, reset the form or copy the numeric result.

## Deployment

Upload the PHP pages, shared UI, fallback engine, stylesheet and JavaScript into the same InfinityFree directory. Upload the included `includes/functions.php` file in its directory. Do not upload the `.git` directory. Verify the exact case of the hosting folder and test each category.

## Testing

The original conversion engine passed numeric-result and round-trip checks across all 392 ordered unit pairs using a sample input of 1.25, and one rendered POST submission per category. These checks are not an exhaustive accuracy certification.

## Limitations

Results use floating-point arithmetic and may be rounded. This is a general-purpose educational tool, not a certified instrument or a replacement for professional calculations. The application does not enforce physical bounds on every measurement (e.g., absolute zero).

## Author

[Roshan Khatiwada](https://github.com/RoshanKhatiwada)
