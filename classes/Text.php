<?php

/**
 * Visitor-facing words of the two components, in English and German.
 *
 * The backend uses the plugin's lang/ files. The frontend language is a component property
 * ("auto" follows the application locale), because the backend language says nothing about
 * the website's language. Override any string with Text::set('de', 'key', '…'), for example
 * in the boot() method of your own plugin.
 *
 * @copyright (c) 2026 DIVELUX Inc. https://diveluxsaunahat.com
 * @license   MIT
 */

namespace Divelux\SaunaTools\Classes;

final class Text
{
    /** @var array<string, array<string, string>> */
    private static $s = [
        'en' => [
            'dec' => '.',
            'thousands' => ',',
            'form_label' => 'Sauna room details',
            'units' => 'Units',
            'unit_ft' => 'Feet and inches',
            'unit_m' => 'Meters',
            'room' => 'Inside size of the hot room',
            'length' => 'Length',
            'width' => 'Width',
            'height' => 'Ceiling height',
            'ft' => 'ft',
            'in' => 'in',
            'm' => 'm',
            'surfaces' => 'Surfaces with no insulation behind them',
            'glass' => 'Glass: door, window, wall',
            'masonry' => 'Stone, tile, brick, concrete',
            'area_ft' => 'sq ft',
            'area_m' => 'm²',
            'areahint_ft' => 'Area is width times height. A glass door 2 ft wide and 6 ft tall is 12 sq ft. Leave at 0 if there is none.',
            'areahint_m' => 'Area is width times height. A glass door 0.6 m wide and 1.9 m tall is 1.14 m². Leave at 0 if there is none.',
            'log' => 'The inside walls are bare log, with no insulation or paneling',
            'heater' => 'Heater',
            'heater_electric' => 'Electric',
            'heater_wood' => 'Wood-burning',
            'submit' => 'Work out the heater size',
            'result_kicker' => 'Heater size for this room',
            'result_empty' => 'Enter the room size and press the button.',
            'check_head' => 'Check the numbers',
            'check_sub' => 'One of the measurements is missing or outside what this calculator covers. Fix the marked field and try again.',
            'err_missing_length' => 'Enter the length.',
            'err_missing_width' => 'Enter the width.',
            'err_missing_height' => 'Enter the height.',
            'err_range_length' => 'Check the length: this calculator covers rooms from 3 ft to 19 ft 8 in (0.9 to 6 m) a side.',
            'err_range_width' => 'Check the width: this calculator covers rooms from 3 ft to 19 ft 8 in (0.9 to 6 m) a side.',
            'err_range_height' => 'Check the height: this calculator covers ceilings from 5 ft 7 in to 9 ft 10 in (1.7 to 3 m).',
            'err_range_glass' => 'Check the glass area.',
            'err_range_masonry' => 'Check the stone, tile or brick area.',
            'err_faces' => 'Glass plus stone is more than the whole surface of this room. Check the areas.',
            'kicker_electric' => 'Electric heater for this room',
            'headline_kw' => '%1$s to %2$s kW',
            'sub_electric_plain' => 'This room has a volume of %s. Shop for a heater whose rated room range includes that volume, ideally near the middle.',
            'sub_electric_log' => 'With the log walls counted, this room heats like one of %s. Shop for a heater whose rated room range includes that volume, ideally near the middle.',
            'sub_electric_cold' => 'With the cold surfaces counted, this room heats like one of %s. Shop for a heater whose rated room range includes that volume, ideally near the middle.',
            'sub_electric_both' => 'With the log walls and cold surfaces counted, this room heats like one of %s. Shop for a heater whose rated room range includes that volume, ideally near the middle.',
            'kicker_wood' => 'Wood-burning stove for this room',
            'headline_wood' => 'A stove for %s',
            'sub_wood' => 'Wood stoves are sold by the room volume they suit, not by kilowatts. Look for one whose rated range includes %s, ideally near the middle.',
            'cuft' => '%s cu ft',
            'm3' => '%s m³',
            'sqft' => '%s sq ft',
            'm2' => '%s m²',
            'stat_volume' => 'Room volume',
            'stat_surface' => 'Glass and stone',
            'stat_surface_adds' => 'counts as %s more',
            'stat_surface_none' => 'nothing to add',
            'stat_log' => 'Log walls',
            'stat_log_yes' => '× 1.5',
            'stat_log_no' => 'No',
            'stat_log_yes_sub' => 'room volume multiplied',
            'stat_log_no_sub' => 'no multiplier',
            'stat_calc' => 'Calculated volume',
            'note_surface' => 'Glass and stone make up %s%% of the calculated volume. With this much uninsulated surface, ask the manufacturer before you buy.',
            'note_log' => 'Bare log walls soak up heat, so the room volume is multiplied by 1.5 (Harvia).',
            'note_tall_ft' => 'A tall ceiling adds air to heat. Every extra foot of height adds %s cu ft to this room.',
            'note_tall_m' => 'A tall ceiling adds air to heat. Every extra 10 cm of height adds %s m³ to this room.',
            'warning' => '<strong>Always confirm with the heater manufacturer and a licensed electrician.</strong> This is a rule-of-thumb estimate. It cannot see your insulation, vents, climate or wiring. The manual of the heater you buy has the final say on room volume, clearances, breaker and wire size.',
            'use_heading' => 'How to use this number',
            'use_e1_strong' => '%s kW is the average rule.',
            'use_e1' => 'Harvia and HUUM both size at 1 kW for each cubic meter of calculated volume.',
            'use_e2_strong' => '%s kW is the low end.',
            'use_e2' => 'It is the 1 kW per 50 cu ft shortcut, which is also where Harvia\'s own worked example lands. Do not go below it.',
            'use_e3_strong' => 'The model\'s printed room range decides.',
            'use_e3' => 'Every heater lists a minimum and maximum room volume. Harvia\'s advice is to pick the model where your calculated volume sits near the middle, not at either end.',
            'use_e4_strong' => 'Too small wears out sooner.',
            'use_e4' => 'An undersized heater has to run longer and harder (Harvia). A bigger heater does not by itself give better steam (HUUM); stone mass matters too.',
            'use_e5_strong' => 'Wiring comes with the power.',
            'use_e5' => 'Breaker size, wire gauge and voltage are in the heater manual. A licensed electrician should confirm your panel can carry it.',
            'use_w1_strong' => 'Shop by volume.',
            'use_w1' => 'Each wood stove lists the room volume it suits as a range in cubic meters. In Harvia\'s example a calculated volume of about 14 m³ points to a stove rated for 10 to 20 m³.',
            'use_w2_strong' => 'Some reserve, not too much.',
            'use_w2' => 'HUUM suggests a little headroom so the stove is not fired flat out, and warns that a stove that is too powerful heats the room before the stones are hot enough for steam.',
            'use_w3_strong' => 'Clearances and chimney come first.',
            'use_w3' => 'Follow the safety distances in the stove manual and your local building and fire code. Have the installation inspected.',
            'rules_heading' => 'The same room by each published rule',
            'rules_col_rule' => 'Rule',
            'rules_col_surface' => 'Glass and stone count as',
            'rules_col_volume' => 'Calculated volume',
            'rule_harvia' => 'Harvia',
            'rule_huum' => 'HUUM',
            'rule_huumna' => 'HUUM, North American sheet',
            'per_ft' => '%s cu ft per sq ft',
            'per_m' => '%s m³ per m²',
            'rule_log_suffix' => '%s, log walls × 1.5',
            'rule_ask' => 'ask the maker',
            'rule_kw' => '%1$s, %2$s kW at 1 kW per m³',
            'rulesnote_log' => 'HUUM counts a log wall as uninsulated surface by its area instead of using a multiplier, so this calculator does not guess a HUUM figure for a log room.',
            'rulesnote_cold' => 'The makers disagree on how much a cold surface costs. The result above uses Harvia\'s figure, the middle one.',
            'rulesnote_none' => 'With no glass or stone to add, all three rules give the same volume.',
            'method_heading' => 'How the size is worked out',
            'method_1' => '<strong>Room volume.</strong> Length times width times ceiling height, measured inside the hot room.',
            'method_2' => '<strong>Add the cold surfaces.</strong> Glass, stone, tile, brick and concrete with no insulation behind them soak up heat. Harvia counts each square meter of such surface as 1.2 m³ of extra room (about 3.9 cu ft for each sq ft). HUUM counts 1 m³.',
            'method_3' => '<strong>Log walls.</strong> If the inside walls are bare log, Harvia multiplies the room volume by 1.5.',
            'method_4' => '<strong>Volume to power.</strong> Harvia and HUUM both put the average at 1 kW of heater power for each cubic meter of calculated volume. That is the top of the range shown.',
            'method_5' => '<strong>The bottom of the range.</strong> Harvia\'s own worked example sizes a calculated volume of about 8.5 m³ at a minimum of 6 kW. That is the same ratio as the shortcut many North American retailers quote, 1 kW per 50 cu ft.',
            'method_6' => '<strong>Wood-burning stoves</strong> are sold by the room volume they suit, not by kilowatts, so for a wood stove the result is the calculated volume alone.',
            'credit' => 'Calculator: <a href="%s">Sauna Tools by DIVELUX</a>',
            // Temperature converter
            't_form_label' => 'Sauna temperature converter',
            't_value' => 'Temperature',
            't_from' => 'Convert from',
            't_from_f' => '°F to °C',
            't_from_c' => '°C to °F',
            't_submit' => 'Convert',
            't_result' => '%1$s is %2$s',
            't_empty' => 'Type a temperature and press Convert.',
            't_err_missing' => 'Enter a temperature, for example 180 °F or 80 °C.',
            't_err_range' => 'Enter a temperature between -60 and 300.',
            't_formula_f' => 'Formula: °C = (°F − 32) × 5 ÷ 9',
            't_formula_c' => 'Formula: °F = °C × 9 ÷ 5 + 32',
            't_table_heading' => 'Common sauna thermometer readings',
            't_table_caption' => 'Fahrenheit and Celsius side by side, rounded to one decimal.',
            't_col_f' => '°F',
            't_col_c' => '°C',
            't_deg_f' => '%s °F',
            't_deg_c' => '%s °C',
        ],
        'de' => [
            'dec' => ',',
            'thousands' => '.',
            'form_label' => 'Angaben zur Saunakabine',
            'units' => 'Einheiten',
            'unit_ft' => 'Fuß und Zoll',
            'unit_m' => 'Meter',
            'room' => 'Innenmaße der Saunakabine',
            'length' => 'Länge',
            'width' => 'Breite',
            'height' => 'Deckenhöhe',
            'ft' => 'ft',
            'in' => 'in',
            'm' => 'm',
            'surfaces' => 'Flächen ohne Dämmung dahinter',
            'glass' => 'Glas: Tür, Fenster, Wand',
            'masonry' => 'Stein, Fliesen, Ziegel, Beton',
            'area_ft' => 'sq ft',
            'area_m' => 'm²',
            'areahint_ft' => 'Fläche = Breite mal Höhe. Eine Glastür von 2 ft Breite und 6 ft Höhe hat 12 sq ft. Gibt es keine, 0 stehen lassen.',
            'areahint_m' => 'Fläche = Breite mal Höhe. Eine Glastür von 0,6 m Breite und 1,9 m Höhe hat 1,14 m². Gibt es keine, 0 stehen lassen.',
            'log' => 'Die Innenwände sind nackte Massivholzbalken, ohne Dämmung oder Paneele',
            'heater' => 'Ofen',
            'heater_electric' => 'Elektroofen',
            'heater_wood' => 'Holzofen',
            'submit' => 'Ofengröße berechnen',
            'result_kicker' => 'Ofengröße für diese Kabine',
            'result_empty' => 'Maße eingeben und auf den Knopf drücken.',
            'check_head' => 'Bitte die Angaben prüfen',
            'check_sub' => 'Ein Maß fehlt oder liegt außerhalb dessen, was dieser Rechner abdeckt. Das markierte Feld korrigieren und neu berechnen.',
            'err_missing_length' => 'Bitte die Länge eingeben.',
            'err_missing_width' => 'Bitte die Breite eingeben.',
            'err_missing_height' => 'Bitte die Höhe eingeben.',
            'err_range_length' => 'Länge prüfen: Der Rechner deckt Kabinen von 0,9 bis 6 m (3 ft bis 19 ft 8 in) Seitenlänge ab.',
            'err_range_width' => 'Breite prüfen: Der Rechner deckt Kabinen von 0,9 bis 6 m (3 ft bis 19 ft 8 in) Seitenlänge ab.',
            'err_range_height' => 'Höhe prüfen: Der Rechner deckt Deckenhöhen von 1,7 bis 3 m (5 ft 7 in bis 9 ft 10 in) ab.',
            'err_range_glass' => 'Bitte die Glasfläche prüfen.',
            'err_range_masonry' => 'Bitte die Fläche aus Stein, Fliesen oder Ziegel prüfen.',
            'err_faces' => 'Glas und Stein zusammen sind größer als die gesamte Oberfläche dieser Kabine. Bitte die Flächen prüfen.',
            'kicker_electric' => 'Elektroofen für diese Kabine',
            'headline_kw' => '%1$s bis %2$s kW',
            'sub_electric_plain' => 'Diese Kabine hat ein Volumen von %s. Wählen Sie einen Ofen, dessen angegebener Raumbereich dieses Volumen enthält, am besten etwa in der Mitte.',
            'sub_electric_log' => 'Mit den Massivholzwänden gerechnet, heizt sich diese Kabine wie eine mit %s. Wählen Sie einen Ofen, dessen angegebener Raumbereich dieses Volumen enthält, am besten etwa in der Mitte.',
            'sub_electric_cold' => 'Mit den kalten Flächen gerechnet, heizt sich diese Kabine wie eine mit %s. Wählen Sie einen Ofen, dessen angegebener Raumbereich dieses Volumen enthält, am besten etwa in der Mitte.',
            'sub_electric_both' => 'Mit Massivholzwänden und kalten Flächen gerechnet, heizt sich diese Kabine wie eine mit %s. Wählen Sie einen Ofen, dessen angegebener Raumbereich dieses Volumen enthält, am besten etwa in der Mitte.',
            'kicker_wood' => 'Holzofen für diese Kabine',
            'headline_wood' => 'Ein Ofen für %s',
            'sub_wood' => 'Holzöfen werden nach dem passenden Raumvolumen verkauft, nicht nach Kilowatt. Suchen Sie einen, dessen angegebener Bereich %s enthält, am besten etwa in der Mitte.',
            'cuft' => '%s cu ft',
            'm3' => '%s m³',
            'sqft' => '%s sq ft',
            'm2' => '%s m²',
            'stat_volume' => 'Raumvolumen',
            'stat_surface' => 'Glas und Stein',
            'stat_surface_adds' => 'zählt als %s mehr',
            'stat_surface_none' => 'nichts hinzuzurechnen',
            'stat_log' => 'Massivholzwände',
            'stat_log_yes' => '× 1,5',
            'stat_log_no' => 'Nein',
            'stat_log_yes_sub' => 'Raumvolumen multipliziert',
            'stat_log_no_sub' => 'kein Faktor',
            'stat_calc' => 'Rechnerisches Volumen',
            'note_surface' => 'Glas und Stein machen %s %% des rechnerischen Volumens aus. Bei so viel ungedämmter Fläche vor dem Kauf beim Hersteller nachfragen.',
            'note_log' => 'Nackte Massivholzwände nehmen viel Wärme auf, daher wird das Raumvolumen mit 1,5 multipliziert (Harvia).',
            'note_tall_ft' => 'Eine hohe Decke bedeutet mehr Luft zum Heizen. Jeder zusätzliche Fuß Höhe bringt %s cu ft mehr.',
            'note_tall_m' => 'Eine hohe Decke bedeutet mehr Luft zum Heizen. Je 10 cm mehr Höhe kommen %s m³ hinzu.',
            'warning' => '<strong>Immer mit dem Ofenhersteller und einer Elektrofachkraft abklären.</strong> Das ist eine Faustregel. Sie kennt weder Ihre Dämmung noch Lüftung, Klima oder Elektroinstallation. Das letzte Wort zu Raumvolumen, Sicherheitsabständen, Absicherung und Leitungsquerschnitt hat die Anleitung des Ofens, den Sie kaufen.',
            'use_heading' => 'So nutzen Sie das Ergebnis',
            'use_e1_strong' => '%s kW entspricht der Durchschnittsregel.',
            'use_e1' => 'Harvia und HUUM rechnen beide mit 1 kW je Kubikmeter rechnerischem Volumen.',
            'use_e2_strong' => '%s kW ist das untere Ende.',
            'use_e2' => 'Das ist die nordamerikanische Faustregel 1 kW je 50 cu ft, bei der auch Harvias eigenes Rechenbeispiel landet. Nicht darunter gehen.',
            'use_e3_strong' => 'Entscheidend ist der angegebene Raumbereich des Modells.',
            'use_e3' => 'Jeder Ofen nennt ein minimales und maximales Raumvolumen. Harvia rät, das Modell zu wählen, bei dem Ihr rechnerisches Volumen etwa in der Mitte liegt, nicht an einem Ende.',
            'use_e4_strong' => 'Zu klein verschleißt schneller.',
            'use_e4' => 'Ein zu kleiner Ofen muss länger und stärker heizen (Harvia). Ein größerer Ofen allein sorgt nicht für besseren Aufguss (HUUM); auch die Steinmasse zählt.',
            'use_e5_strong' => 'Mit der Leistung kommt die Verkabelung.',
            'use_e5' => 'Absicherung, Leitungsquerschnitt und Spannung stehen in der Ofenanleitung. Eine Elektrofachkraft sollte prüfen, ob Ihr Anschluss das trägt.',
            'use_w1_strong' => 'Nach Volumen auswählen.',
            'use_w1' => 'Jeder Holzofen nennt das passende Raumvolumen als Bereich in Kubikmetern. In Harvias Beispiel führt ein rechnerisches Volumen von etwa 14 m³ zu einem Ofen für 10 bis 20 m³.',
            'use_w2_strong' => 'Etwas Reserve, nicht zu viel.',
            'use_w2' => 'HUUM empfiehlt etwas Spielraum, damit der Ofen nicht auf Volllast läuft, und warnt: Ein zu starker Ofen heizt den Raum, bevor die Steine heiß genug für den Aufguss sind.',
            'use_w3_strong' => 'Abstände und Schornstein zuerst.',
            'use_w3' => 'Halten Sie die Sicherheitsabstände aus der Ofenanleitung und die örtlichen Bau- und Brandschutzvorschriften ein. Lassen Sie die Anlage abnehmen.',
            'rules_heading' => 'Dieselbe Kabine nach jeder veröffentlichten Regel',
            'rules_col_rule' => 'Regel',
            'rules_col_surface' => 'Glas und Stein zählen als',
            'rules_col_volume' => 'Rechnerisches Volumen',
            'rule_harvia' => 'Harvia',
            'rule_huum' => 'HUUM',
            'rule_huumna' => 'HUUM, nordamerikanisches Datenblatt',
            'per_ft' => '%s cu ft je sq ft',
            'per_m' => '%s m³ je m²',
            'rule_log_suffix' => '%s, Massivholzwände × 1,5',
            'rule_ask' => 'beim Hersteller fragen',
            'rule_kw' => '%1$s, %2$s kW bei 1 kW je m³',
            'rulesnote_log' => 'HUUM rechnet eine Massivholzwand nach ihrer Fläche als ungedämmte Fläche statt mit einem Faktor. Daher schätzt dieser Rechner für eine Massivholzkabine keinen HUUM-Wert.',
            'rulesnote_cold' => 'Die Hersteller bewerten kalte Flächen unterschiedlich. Das Ergebnis oben nutzt den Harvia-Wert, den mittleren.',
            'rulesnote_none' => 'Ohne Glas oder Stein ergeben alle drei Regeln dasselbe Volumen.',
            'method_heading' => 'So wird die Größe berechnet',
            'method_1' => '<strong>Raumvolumen.</strong> Länge mal Breite mal Deckenhöhe, innen in der Saunakabine gemessen.',
            'method_2' => '<strong>Kalte Flächen hinzurechnen.</strong> Glas, Stein, Fliesen, Ziegel und Beton ohne Dämmung dahinter nehmen Wärme auf. Harvia rechnet je Quadratmeter solcher Fläche 1,2 m³ zusätzliches Volumen (etwa 3,9 cu ft je sq ft). HUUM rechnet 1 m³.',
            'method_3' => '<strong>Massivholzwände.</strong> Sind die Innenwände nackte Balken, multipliziert Harvia das Raumvolumen mit 1,5.',
            'method_4' => '<strong>Vom Volumen zur Leistung.</strong> Harvia und HUUM nennen beide im Durchschnitt 1 kW Ofenleistung je Kubikmeter rechnerischem Volumen. Das ist das obere Ende des angezeigten Bereichs.',
            'method_5' => '<strong>Das untere Ende.</strong> Harvias eigenes Rechenbeispiel legt ein rechnerisches Volumen von etwa 8,5 m³ auf mindestens 6 kW aus. Das ist dasselbe Verhältnis wie die in Nordamerika übliche Faustregel 1 kW je 50 cu ft.',
            'method_6' => '<strong>Holzöfen</strong> werden nach dem passenden Raumvolumen verkauft, nicht nach Kilowatt. Für einen Holzofen ist das Ergebnis daher nur das rechnerische Volumen.',
            'credit' => 'Rechner: <a href="%s">Sauna Tools von DIVELUX</a>',
            't_form_label' => 'Sauna-Temperaturumrechner',
            't_value' => 'Temperatur',
            't_from' => 'Umrechnen',
            't_from_f' => '°F in °C',
            't_from_c' => '°C in °F',
            't_submit' => 'Umrechnen',
            't_result' => '%1$s sind %2$s',
            't_empty' => 'Temperatur eingeben und auf Umrechnen drücken.',
            't_err_missing' => 'Bitte eine Temperatur eingeben, zum Beispiel 80 °C oder 180 °F.',
            't_err_range' => 'Bitte eine Temperatur zwischen -60 und 300 eingeben.',
            't_formula_f' => 'Formel: °C = (°F − 32) × 5 ÷ 9',
            't_formula_c' => 'Formel: °F = °C × 9 ÷ 5 + 32',
            't_table_heading' => 'Übliche Werte am Saunathermometer',
            't_table_caption' => 'Fahrenheit und Celsius nebeneinander, auf eine Nachkommastelle gerundet.',
            't_col_f' => '°F',
            't_col_c' => '°C',
            't_deg_f' => '%s °F',
            't_deg_c' => '%s °C',
        ],
    ];

    public static function lang(?string $lang): string
    {
        $lang = strtolower(substr((string) $lang, 0, 2));
        return isset(self::$s[$lang]) ? $lang : 'en';
    }

    /** Translated string with sprintf arguments, NOT escaped (some strings contain markup). */
    public static function raw(string $lang, string $key, ...$args): string
    {
        $lang = self::lang($lang);
        $str = self::$s[$lang][$key] ?? self::$s['en'][$key] ?? $key;
        return $args ? vsprintf($str, $args) : $str;
    }

    /** Translated string, HTML-escaped. Arguments are escaped too. */
    public static function esc(string $lang, string $key, ...$args): string
    {
        $args = array_map(static fn ($a) => htmlspecialchars((string) $a, ENT_QUOTES, 'UTF-8'), $args);
        $str = htmlspecialchars(self::raw($lang, $key), ENT_QUOTES, 'UTF-8');
        return $args ? vsprintf($str, $args) : $str;
    }

    public static function set(string $lang, string $key, string $value): void
    {
        self::$s[self::lang($lang)][$key] = $value;
    }

    /** Number with fixed decimals in the language's format. $trim drops a trailing ",0"/".0". */
    public static function fmt(string $lang, float $n, int $decimals, bool $trim = false): string
    {
        $out = number_format($n, $decimals, self::raw($lang, 'dec'), self::raw($lang, 'thousands'));
        if ($trim && $decimals > 0) {
            $dec = preg_quote(self::raw($lang, 'dec'), '/');
            $out = preg_replace('/' . $dec . '0+$/', '', $out);
        }
        return $out;
    }
}
