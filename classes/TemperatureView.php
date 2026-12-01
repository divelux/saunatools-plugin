<?php

namespace Divelux\SaunaTools\Classes;

/**
 * Builds everything the temperature converter partial shows. Plain text strings (the partial
 * escapes them), except creditHtml. Free of October CMS classes so it can be tested with plain PHP.
 *
 * @copyright (c) 2026 DIVELUX Inc. https://diveluxsaunahat.com
 * @license   MIT
 */
final class TemperatureView
{
    /** Round Fahrenheit readings plus the Fahrenheit values of round Celsius readings (60 to 100 °C in fives). */
    public const TABLE_F = [140, 149, 150, 158, 160, 167, 170, 176, 180, 185, 190, 194, 200, 203, 212];

    /**
     * @param string               $id      unique id on the page; also the name of the GET array
     * @param mixed                $query   the request's $_GET[$id]
     * @param array<string, mixed> $options lang, from ('f'|'c'), showTable, credit
     * @return array<string, mixed>
     */
    public static function build(string $id, $query, array $options = []): array
    {
        $lang = Text::lang((string) ($options['lang'] ?? 'en'));
        $raw = static fn (string $key, ...$a): string => Text::raw($lang, $key, ...$a);
        $fmt = static fn (float $n, int $d, bool $trim = false): string => Text::fmt($lang, $n, $d, $trim);
        $deg = static fn (float $v, string $u): string => $raw('t_deg_' . $u, $fmt($v, 1, true));

        $q = is_array($query) ? array_map(static fn ($v) => is_string($v) ? substr($v, 0, 32) : '', $query) : [];
        $sent = isset($q['go']);
        $from = $sent ? ('c' === ($q['from'] ?? '') ? 'c' : 'f') : ('c' === ($options['from'] ?? 'f') ? 'c' : 'f');
        $typed = $sent ? ($q['v'] ?? '') : '';
        $res = $sent ? Temperature::convert($typed, $from) : null;

        $view = [
            'id' => $id,
            'lang' => $lang,
            'sent' => $sent,
            'from' => $from,
            'typed' => $typed,
            'error' => null,
            'headline' => null,
            'formula' => null,
            'showTable' => (bool) ($options['showTable'] ?? true),
            'credit' => (bool) ($options['credit'] ?? false),
            'creditHtml' => $raw('credit', HeaterView::HUB),
            'table' => [],
            's' => [],
        ];
        foreach (['t_form_label', 't_value', 't_from', 't_from_f', 't_from_c', 't_submit', 't_empty', 't_table_heading', 't_table_caption', 't_col_f', 't_col_c'] as $key) {
            $view['s'][$key] = $raw($key);
        }
        if ($res && !$res['ok']) {
            $view['error'] = $raw('t_err_' . $res['error']);
        } elseif ($res) {
            $view['headline'] = $raw('t_result', $deg($res['value'], $res['from']), $deg($res['result'], $res['to']));
            $view['formula'] = $raw('t_formula_' . $res['from']);
            $view['result'] = $res;
        }
        foreach (self::TABLE_F as $f) {
            $view['table'][] = [$fmt($f, 0), $fmt(Temperature::convert($f, 'f')['result'], 1)];
        }
        return $view;
    }
}
