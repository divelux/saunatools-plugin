<?php

return [
    'plugin' => [
        'name' => 'Sauna Tools',
        'description' => 'Saunaofen-Rechner und °F/°C-Umrechner für Saunathermometer.',
    ],
    'heater' => [
        'name' => 'Saunaofen-Rechner',
        'description' => 'Berechnet die Ofengröße für eine Saunakabine aus Innenmaßen, Glas, Stein und Massivholzwänden.',
    ],
    'temperature' => [
        'name' => 'Sauna-Temperaturumrechner',
        'description' => 'Rechnet Thermometerwerte zwischen °F und °C um und zeigt eine Tabelle üblicher Saunatemperaturen.',
    ],
    'props' => [
        'language' => 'Sprache',
        'language_description' => 'Sprache der Texte für Besucher. Automatisch folgt der Sprache der Website (Deutsch für de, sonst Englisch).',
        'language_auto' => 'Automatisch',
        'unit' => 'Einheiten beim Öffnen',
        'unit_ft' => 'Fuß und Zoll',
        'unit_m' => 'Meter',
        'heater' => 'Ofenart beim Öffnen',
        'heater_electric' => 'Elektroofen',
        'heater_wood' => 'Holzofen',
        'show_rules' => 'Regeltabelle anzeigen',
        'show_rules_description' => 'Vergleicht das Ergebnis nach den Regeln von Harvia und HUUM.',
        'show_method' => 'Rechenweg anzeigen',
        'show_method_description' => 'Eine zugeklappte Liste mit den sechs Schritten der Berechnung.',
        'load_css' => 'Styles laden',
        'load_css_description' => 'Bindet das Stylesheet des Plugins ein. Ausschalten, um das Markup selbst zu gestalten.',
        'credit' => 'Hinweislink anzeigen',
        'credit_description' => 'Ein kleiner Link „Sauna Tools von DIVELUX“ unter dem Werkzeug. Standardmäßig aus.',
        'from' => 'Richtung beim Öffnen',
        'from_f' => '°F nach °C',
        'from_c' => '°C nach °F',
        'show_table' => 'Tabelle üblicher Werte anzeigen',
        'show_table_description' => 'Fünfzehn übliche Saunatemperaturen in °F und °C.',
    ],
];
