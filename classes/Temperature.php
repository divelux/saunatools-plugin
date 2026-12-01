<?php

/**
 * Fahrenheit / Celsius conversion for the temperature converter component.
 *
 * °C = (°F − 32) × 5 / 9 and °F = °C × 9 / 5 + 32, shown to one decimal.
 *
 * @copyright (c) 2026 DIVELUX Inc. https://diveluxsaunahat.com
 * @license   MIT
 */

namespace Divelux\SaunaTools\Classes;

final class Temperature
{
    /** Lowest and highest value the converter accepts, in the unit typed (covers ice baths to steam). */
    public const MIN = -60;
    public const MAX = 300;

    public static function fToC(float $f): float
    {
        return ($f - 32) * 5 / 9;
    }

    public static function cToF(float $c): float
    {
        return $c * 9 / 5 + 32;
    }

    /**
     * Converts a typed value. $from is 'f' or 'c'.
     *
     * @param mixed $value
     * @return array{ok: bool, error?: string, from?: string, to?: string, value?: float, result?: float}
     */
    public static function convert($value, string $from): array
    {
        $from = 'c' === $from ? 'c' : 'f';
        $v = Heater::num($value);
        if (is_nan($v)) {
            return ['ok' => false, 'error' => 'missing'];
        }
        if ($v < self::MIN || $v > self::MAX) {
            return ['ok' => false, 'error' => 'range'];
        }
        $out = 'f' === $from ? self::fToC($v) : self::cToF($v);
        return [
            'ok' => true,
            'from' => $from,
            'to' => 'f' === $from ? 'c' : 'f',
            'value' => $v,
            'result' => Heater::round($out, 1),
        ];
    }
}
