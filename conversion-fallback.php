<?php
// Standalone fallback only. Existing includes/functions.php is not replaced.
function optionize($unit) { return strtolower(str_replace(' ', '_', $unit)); }
function fallback_convert($value, $from, $to, $factors) { return $from === $to ? $value : $value * ($factors[$from] / $factors[$to]); }
function convert_length($v,$f,$t) { return fallback_convert($v,$f,$t,['inches'=>0.0254,'feet'=>0.3048,'yards'=>0.9144,'miles'=>1609.344,'millimeters'=>0.001,'centimeters'=>0.01,'meters'=>1,'kilometers'=>1000]); }
function convert_mass($v,$f,$t) { return fallback_convert($v,$f,$t,['pounds'=>0.45359237,'milligrams'=>0.000001,'grams'=>0.001,'kilograms'=>1,'metric_tonnes'=>1000]); }
function convert_area($v,$f,$t) { return fallback_convert($v,$f,$t,['square_inches'=>0.00064516,'square_feet'=>0.09290304,'square_yards'=>0.83612736,'square_miles'=>2589988.110336,'square_millimeters'=>0.000001,'square_centimeters'=>0.0001,'square_meters'=>1,'square_kilometers'=>1000000,'acres'=>4046.8564224,'hectares'=>10000]); }
function convert_volume($v,$f,$t) { $g=4.54609; return fallback_convert($v,$f,$t,['cubic_inches'=>0.016387064,'cubic_feet'=>28.316846592,'imperial_gallons'=>$g,'imperial_quarts'=>$g/4,'imperial_pints'=>$g/8,'imperial_cups'=>$g/16,'imperial_ounces'=>$g/160,'imperial_tablespoons'=>$g/256,'imperial_teaspoons'=>$g/768,'cubic_centimeters'=>0.001,'cubic_meters'=>1000,'liters'=>1,'milliliters'=>0.001]); }
function convert_speed($v,$f,$t) { return fallback_convert($v,$f,$t,['feet_per_second'=>0.3048,'miles_per_hour'=>0.44704,'meters_per_second'=>1,'kilometers_per_hour'=>1/3.6,'knots'=>1852/3600]); }
function convert_temperature($v,$f,$t) {
    if ($f===$t) return $v;
    $c = $f==='fahrenheit' ? ($v-32)*5/9 : ($f==='kelvin' ? $v-273.15 : $v);
    return $t==='fahrenheit' ? $c*9/5+32 : ($t==='kelvin' ? $c+273.15 : $c);
}
