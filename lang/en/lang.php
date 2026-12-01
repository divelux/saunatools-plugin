<?php

return [
    'plugin' => [
        'name' => 'Sauna Tools',
        'description' => 'Sauna heater size calculator and °F/°C converter for sauna thermometers.',
    ],
    'heater' => [
        'name' => 'Sauna Heater Calculator',
        'description' => 'Works out the heater size for a sauna room from its size, glass, stone and log walls.',
    ],
    'temperature' => [
        'name' => 'Sauna Temperature Converter',
        'description' => 'Converts sauna thermometer readings between °F and °C and shows a table of common readings.',
    ],
    'props' => [
        'language' => 'Language',
        'language_description' => 'Language of the visitor-facing text. Auto follows the site locale (German for de, English otherwise).',
        'language_auto' => 'Auto',
        'unit' => 'Units the form opens with',
        'unit_ft' => 'Feet and inches',
        'unit_m' => 'Meters',
        'heater' => 'Heater the form opens with',
        'heater_electric' => 'Electric',
        'heater_wood' => 'Wood-burning',
        'show_rules' => 'Show the rules table',
        'show_rules_description' => 'Compares the result by the Harvia and HUUM sizing rules.',
        'show_method' => 'Show how it is worked out',
        'show_method_description' => 'A collapsed list with the six steps of the calculation.',
        'load_css' => 'Load styles',
        'load_css_description' => 'Adds the plugin stylesheet to the page. Turn off to style the markup yourself.',
        'credit' => 'Show credit link',
        'credit_description' => 'A small "Sauna Tools by DIVELUX" link under the tool. Off by default.',
        'from' => 'Direction the form opens with',
        'from_f' => '°F to °C',
        'from_c' => '°C to °F',
        'show_table' => 'Show the table of common readings',
        'show_table_description' => 'Fifteen common sauna thermometer readings in °F and °C.',
    ],
];
