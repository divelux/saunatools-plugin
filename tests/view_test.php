<?php

/**
 * Checks the view models behind the two component partials, without October CMS:
 *   php tests/view_test.php
 */

declare(strict_types=1);

foreach (['Heater', 'Temperature', 'Text', 'HeaterView', 'TemperatureView'] as $c) {
    require __DIR__ . '/../classes/' . $c . '.php';
}

use Divelux\SaunaTools\Classes\HeaterView;
use Divelux\SaunaTools\Classes\TemperatureView;

$fail = 0;
$n = 0;
function check(bool $ok, string $label): void
{
    global $fail, $n;
    $n++;
    if (!$ok) {
        $fail++;
        fwrite(STDERR, "FAIL $label\n");
    }
}

// Not sent: the default room, 6 x 5 x 7 ft with a 12 sq ft glass door.
$v = HeaterView::build('h', null, ['lang' => 'en']);
check(false === $v['sent'] && 'ft' === $v['unit'], 'opens in feet');
check('6' === $v['values']['lf'] && '0' === $v['values']['li'] && '1.83' === $v['values']['lm'], 'default length 6 ft = 1.83 m');
check('12' === $v['values']['gft'], 'default glass 12 sq ft');
check(null !== $v['result'] && 'Electric heater for this room' === $v['result']['kicker'], 'default result shown');
check('5.1 to 7.3 kW' === $v['result']['headline'], 'default room 210 cu ft + 12 sq ft glass: 5.1 to 7.3 kW, got ' . $v['result']['headline']);

// Sent in meters: Harvia's worked example, 2.5 x 2 x 2 m with 1.6 m² of glass = 11.9 m³.
$v = HeaterView::build('h', ['go' => '1', 'u' => 'm', 'lm' => '2,5', 'wm' => '2', 'hm' => '2', 'gm' => '1.6', 'sm' => '', 'ht' => 'electric'], ['lang' => 'de']);
check('m' === $v['unit'] && 'de' === $v['lang'], 'meters, German');
check('8,4 bis 11,9 kW' === $v['result']['headline'], 'Harvia example in German: ' . $v['result']['headline']);
check('8' === $v['values']['lf'] && '2' === $v['values']['li'], 'feet group filled from meters (2.5 m = 8 ft 2 in)');

// Wood stove: no kW, volume headline.
$v = HeaterView::build('h', ['go' => '1', 'u' => 'ft', 'lf' => '7', 'li' => '', 'wf' => '6', 'wi' => '', 'hf' => '7', 'hi' => '', 'gft' => '', 'sft' => '', 'ht' => 'wood'], []);
check(false === $v['result']['electric'] && 0 === strpos($v['result']['headline'], 'A stove for '), 'wood stove headline: ' . $v['result']['headline']);
check(3 === count($v['result']['use']), 'wood stove has three tips');

// Errors in the page language, linked to the fields.
$v = HeaterView::build('h', ['go' => '1', 'u' => 'ft', 'lf' => '', 'li' => '', 'wf' => '30', 'wi' => '', 'hf' => '7', 'hi' => ''], ['lang' => 'en']);
check(null === $v['result'], 'no result with errors');
check('Enter the length.' === $v['errors']['length'], 'missing length message');
check(0 === strpos($v['errors']['width'], 'Check the width'), 'width out of range message');
check('h-e-width' === $v['dims'][1]['describedBy'] && true === $v['dims'][1]['invalid'], 'width field points at its error');

// Log walls and a tall ceiling produce the notes.
$v = HeaterView::build('h', ['go' => '1', 'u' => 'm', 'lm' => '2', 'wm' => '2', 'hm' => '2.4', 'gm' => '0', 'sm' => '0', 'log' => '1', 'ht' => 'electric'], []);
check(2 === count($v['result']['notes']) && 'ask the maker' === $v['result']['rules'][1][2], 'log room: two notes, no HUUM guess');

// Something that is not an array in the query is treated as "not sent".
$v = HeaterView::build('h', 'junk', []);
check(false === $v['sent'] && null !== $v['result'], 'junk query ignored');

// Temperature converter.
$t = TemperatureView::build('t', ['go' => '1', 'from' => 'f', 'v' => '194'], ['lang' => 'en']);
check('194 °F is 90 °C' === $t['headline'], '194 °F is 90 °C: ' . $t['headline']);
$t = TemperatureView::build('t', ['go' => '1', 'from' => 'c', 'v' => '80,5'], ['lang' => 'de']);
check('80,5 °C sind 176,9 °F' === $t['headline'] || false !== strpos((string) $t['headline'], '176,9 °F'), 'German converter: ' . $t['headline']);
$t = TemperatureView::build('t', ['go' => '1', 'from' => 'f', 'v' => '400'], []);
check(null !== $t['error'] && null === $t['headline'], 'out-of-range temperature refused');
$t = TemperatureView::build('t', null, ['from' => 'c']);
check('c' === $t['from'] && null === $t['headline'] && 15 === count($t['table']), 'not sent: empty state and table');
check(['194', '90.0'] === $t['table'][11], 'table row 194 °F = 90.0 °C');

echo "$n view checks\n";
if ($fail) {
    echo "$fail FAILED\n";
    exit(1);
}
echo "all passed\n";
