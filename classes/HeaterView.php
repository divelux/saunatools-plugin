<?php

namespace Divelux\SaunaTools\Classes;

/**
 * Builds everything the heater calculator partial shows: the form values, the error messages
 * and the formatted result. All strings are plain text (the partial escapes them), except the
 * keys ending in "Html", which hold the few fixed strings with <strong> or a link.
 *
 * Kept free of October CMS classes so it can be tested with plain PHP.
 *
 * @copyright (c) 2026 DIVELUX Inc. https://diveluxsaunahat.com
 * @license   MIT
 */
final class HeaterView
{
    public const HUB = 'https://diveluxsaunahat.com/pages/sauna-tools';

    private const DIMS = ['l' => 'length', 'w' => 'width', 'h' => 'height'];
    private const AREAS = ['g' => 'glass', 's' => 'masonry'];

    /**
     * @param string               $id      unique id on the page; also the name of the GET array
     * @param array<string, mixed> $query   the request's $_GET[$id] (null or anything else = form not sent)
     * @param array<string, mixed> $options lang, unit, heater, showRules, showMethod, credit
     * @return array<string, mixed>
     */
    public static function build(string $id, $query, array $options = []): array
    {
        $lang = Text::lang((string) ($options['lang'] ?? 'en'));
        $defUnit = 'm' === ($options['unit'] ?? 'ft') ? 'm' : 'ft';
        $defHeater = 'wood' === ($options['heater'] ?? 'electric') ? 'wood' : 'electric';

        $raw = static fn (string $key, ...$a): string => Text::raw($lang, $key, ...$a);
        $fmt = static fn (float $n, int $d, bool $trim = false): string => Text::fmt($lang, $n, $d, $trim);

        /* ---- Read the request (GET, so a result can be bookmarked and shared). ---- */
        $q = is_array($query) ? array_map(static fn ($v) => is_string($v) ? substr($v, 0, 32) : '', $query) : [];
        $sent = isset($q['go']);
        $unit = $sent ? ('m' === ($q['u'] ?? '') ? 'm' : 'ft') : $defUnit;
        $heater = $sent ? ('wood' === ($q['ht'] ?? '') ? 'wood' : 'electric') : $defHeater;

        $val = [];
        if ($sent) {
            $state = ['heater' => $heater, 'log' => isset($q['log'])];
            foreach (self::DIMS as $k => $name) {
                if ('ft' === $unit) {
                    $a = $q[$k . 'f'] ?? '';
                    $b = $q[$k . 'i'] ?? '';
                    $state[$name] = ('' === $a && '' === $b) ? NAN : Heater::ftInToM($a, $b);
                } else {
                    $state[$name] = Heater::num($q[$k . 'm'] ?? '');
                }
            }
            foreach (self::AREAS as $k => $name) {
                $typed = $q[$k . ('ft' === $unit ? 'ft' : 'm')] ?? '';
                $v = '' === $typed ? 0.0 : Heater::num($typed);
                $state[$name] = 'ft' === $unit ? Heater::sqftToM2($v) : $v;
            }
            foreach ($q as $k => $v) {
                $val[$k] = $v;
            }
        } else {
            $state = Heater::DEFAULTS;
            $state['heater'] = $heater;
        }

        /* Fill the unit group the visitor did not use, so switching units keeps the room. */
        $fillFt = !$sent || 'm' === $unit;
        $fillM = !$sent || 'ft' === $unit;
        foreach (self::DIMS as $k => $name) {
            $v = $state[$name];
            if (!is_finite((float) $v)) {
                continue;
            }
            if ($fillFt) {
                $fi = Heater::mToFtIn((float) $v);
                $val[$k . 'f'] = (string) $fi['ft'];
                $val[$k . 'i'] = (string) $fi['in'];
            }
            if ($fillM) {
                $val[$k . 'm'] = $fmt((float) $v, 2, true);
            }
        }
        foreach (self::AREAS as $k => $name) {
            $v = (float) $state[$name];
            if (!is_finite($v)) {
                continue;
            }
            if ($fillFt) {
                $val[$k . 'ft'] = $fmt(Heater::m2ToSqft($v), 1, true);
            }
            if ($fillM) {
                $val[$k . 'm'] = $fmt($v, 2, true);
            }
        }

        $r = Heater::calc($state);
        $ft = 'ft' === $unit;

        /* ---- Errors, in the page language ---- */
        $errors = [];
        foreach ($r['ok'] ? [] : $r['errors'] as $field => $msg) {
            if (0 === strpos($msg, 'Glass plus stone')) {
                $errors[$field] = $raw('err_faces');
            } else {
                $errors[$field] = $raw('err_' . (0 === strpos($msg, 'Enter') ? 'missing_' : 'range_') . $field);
            }
        }
        $describedBy = static function (string $field, string $more = '') use ($errors, $id): string {
            return trim((isset($errors[$field]) ? $id . '-e-' . $field : '') . ' ' . $more);
        };

        $dims = [];
        foreach (self::DIMS as $k => $field) {
            $dims[] = [
                'key' => $k,
                'field' => $field,
                'label' => $raw($field),
                'invalid' => isset($errors[$field]),
                'describedBy' => $describedBy($field),
            ];
        }
        $areaGroups = [];
        foreach (['ft' => 'area_ft', 'm' => 'area_m'] as $u => $areaKey) {
            $items = [];
            foreach (self::AREAS as $k => $field) {
                $items[] = [
                    'name' => $k . $u,
                    'field' => $field,
                    'label' => $raw($field),
                    'invalid' => isset($errors[$field]),
                    'describedBy' => $describedBy($field, $id . '-hint-' . $u),
                ];
            }
            $areaGroups[] = ['unit' => $u, 'unitLabel' => $raw($areaKey), 'hint' => $raw('areahint_' . $u), 'items' => $items];
        }

        $view = [
            'id' => $id,
            'lang' => $lang,
            'sent' => $sent,
            'unit' => $unit,
            'heater' => $heater,
            'log' => !empty($state['log']),
            'values' => $val,
            'errors' => $errors,
            'dims' => $dims,
            'areaGroups' => $areaGroups,
            'result' => null,
            'showRules' => (bool) ($options['showRules'] ?? true),
            'showMethod' => (bool) ($options['showMethod'] ?? true),
            'credit' => (bool) ($options['credit'] ?? false),
            'warningHtml' => $raw('warning'),
            'methodHtml' => array_map(static fn ($i) => $raw('method_' . $i), range(1, 6)),
            'creditHtml' => $raw('credit', self::HUB),
            's' => [],
        ];
        foreach ([
            'form_label', 'units', 'unit_ft', 'unit_m', 'room', 'ft', 'in', 'm', 'surfaces', 'log', 'heater',
            'heater_electric', 'heater_wood', 'submit', 'result_kicker', 'check_head', 'check_sub', 'use_heading',
            'rules_heading', 'rules_col_rule', 'rules_col_surface', 'rules_col_volume', 'method_heading',
        ] as $key) {
            $view['s'][$key] = $raw($key);
        }

        if (!$r['ok']) {
            return $view;
        }

        /* ---- The result ---- */
        $vol = static fn (float $m3): string => $raw('m3', $fmt($m3, 1));
        $cuft = static fn (float $n): string => $raw('cuft', $fmt($n, 0));
        $both = static fn (float $m3, float $ft3): string => $ft ? $cuft($ft3) . ' (' . $vol($m3) . ')' : $vol($m3) . ' (' . $cuft($ft3) . ')';
        $electric = 'electric' === $r['input']['heater'];
        $hasLog = $r['input']['log'];
        $hasCold = $r['surfaceM2'] > 0;

        $res = ['electric' => $electric];
        if ($electric) {
            $res['kicker'] = $raw('kicker_electric');
            $res['headline'] = $raw('headline_kw', $fmt($r['kw']['low'], 1), $fmt($r['kw']['high'], 1));
            $res['sub'] = $raw('sub_electric_' . ($hasLog && $hasCold ? 'both' : ($hasLog ? 'log' : ($hasCold ? 'cold' : 'plain'))), $both($r['calcVolumeM3'], $r['calcVolumeCuFt']));
        } else {
            $res['kicker'] = $raw('kicker_wood');
            $res['headline'] = $raw('headline_wood', $ft ? $cuft($r['calcVolumeCuFt']) : $vol($r['calcVolumeM3']));
            $res['sub'] = $raw('sub_wood', $both($r['calcVolumeM3'], $r['calcVolumeCuFt']));
        }

        $res['stats'] = [
            [$raw('stat_volume'), $ft ? $cuft($r['volumeCuFt']) : $vol($r['volumeM3']), $ft ? $vol($r['volumeM3']) : $cuft($r['volumeCuFt'])],
            [$raw('stat_surface'), $ft ? $raw('sqft', $fmt($r['surfaceSqFt'], 1, true)) : $raw('m2', $fmt($r['surfaceM2'], 2, true)),
                $hasCold ? $raw('stat_surface_adds', $ft ? $cuft($r['extraCuFt']) : $vol($r['extraM3'])) : $raw('stat_surface_none')],
            [$raw('stat_log'), $hasLog ? $raw('stat_log_yes') : $raw('stat_log_no'), $hasLog ? $raw('stat_log_yes_sub') : $raw('stat_log_no_sub')],
            [$raw('stat_calc'), $ft ? $cuft($r['calcVolumeCuFt']) : $vol($r['calcVolumeM3']), $ft ? $vol($r['calcVolumeM3']) : $cuft($r['calcVolumeCuFt'])],
        ];

        // heater.js writes its notes in English; the same three cases are rebuilt here in the page language.
        $notes = [];
        $in = $r['input'];
        $surface = $in['glass'] + $in['masonry'];
        foreach ($r['notes'] as $note) {
            if (0 === strpos($note, 'Glass and stone')) {
                $calc = $in['length'] * $in['width'] * $in['height'] * ($in['log'] ? Heater::LOG_FACTOR : 1) + $surface * Heater::SURFACE_M3_PER_M2['harvia'];
                $notes[] = $raw('note_surface', (string) (int) Heater::jsRound($surface * Heater::SURFACE_M3_PER_M2['harvia'] / $calc * 100));
            } elseif (0 === strpos($note, 'Bare log')) {
                $notes[] = $raw('note_log');
            } elseif ($ft) {
                $notes[] = $raw('note_tall_ft', $fmt(Heater::round(Heater::m3ToCuft($in['length'] * $in['width'] * Heater::M_PER_FT), 0), 0));
            } else {
                $notes[] = $raw('note_tall_m', $fmt(Heater::round($in['length'] * $in['width'] * 0.1, 2), 2));
            }
        }
        $res['notes'] = $notes;

        $res['use'] = $electric
            ? [[$raw('use_e1_strong', $fmt($r['kw']['high'], 1)), $raw('use_e1')], [$raw('use_e2_strong', $fmt($r['kw']['low'], 1)), $raw('use_e2')],
                [$raw('use_e3_strong'), $raw('use_e3')], [$raw('use_e4_strong'), $raw('use_e4')], [$raw('use_e5_strong'), $raw('use_e5')]]
            : [[$raw('use_w1_strong'), $raw('use_w1')], [$raw('use_w2_strong'), $raw('use_w2')], [$raw('use_w3_strong'), $raw('use_w3')]];

        $per = static fn (float $k): string => $ft ? $raw('per_ft', $fmt($k * Heater::CUFT_PER_M3 / Heater::SQFT_PER_M2, 2)) : $raw('per_m', $fmt($k, 1));
        $shown = static function (string $k) use ($r, $ft, $cuft, $vol, $raw, $fmt, $electric): string {
            $v = $r['byRule'][$k];
            if (null === $v) {
                return $raw('rule_ask');
            }
            $base = $ft ? $cuft($r['byRuleCuFt'][$k]) : $vol($v);
            return $electric ? $raw('rule_kw', $base, $fmt($v, 1)) : $base;
        };
        $res['rules'] = [
            [$raw('rule_harvia'), $hasLog ? $raw('rule_log_suffix', $per(Heater::SURFACE_M3_PER_M2['harvia'])) : $per(Heater::SURFACE_M3_PER_M2['harvia']), $shown('harvia')],
            [$raw('rule_huum'), $per(Heater::SURFACE_M3_PER_M2['huum']), $shown('huum')],
            [$raw('rule_huumna'), $per(Heater::SURFACE_M3_PER_M2['huumNA']), $shown('huumNA')],
        ];
        $res['rulesNote'] = $raw($hasLog ? 'rulesnote_log' : ($hasCold ? 'rulesnote_cold' : 'rulesnote_none'));
        $res['raw'] = $r;

        $view['result'] = $res;
        return $view;
    }
}
