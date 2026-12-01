<?php

namespace Divelux\SaunaTools\Components;

use App;
use Cms\Classes\ComponentBase;
use Divelux\SaunaTools\Classes\HeaterView;
use Request;

/**
 * Sauna heater size calculator. The form is sent with GET and worked out in PHP,
 * so it needs no JavaScript and every result has its own shareable URL.
 *
 * @copyright (c) 2026 DIVELUX Inc. https://diveluxsaunahat.com
 * @license   MIT
 */
class HeaterCalculator extends ComponentBase
{
    /** @var array<string, mixed> What the partial shows, see HeaterView::build(). */
    public $view;

    public function componentDetails()
    {
        return [
            'name' => 'divelux.saunatools::lang.heater.name',
            'description' => 'divelux.saunatools::lang.heater.description',
        ];
    }

    public function defineProperties()
    {
        return [
            'language' => [
                'title' => 'divelux.saunatools::lang.props.language',
                'description' => 'divelux.saunatools::lang.props.language_description',
                'type' => 'dropdown',
                'default' => 'auto',
                'options' => [
                    'auto' => 'divelux.saunatools::lang.props.language_auto',
                    'en' => 'English',
                    'de' => 'Deutsch',
                ],
            ],
            'unit' => [
                'title' => 'divelux.saunatools::lang.props.unit',
                'type' => 'dropdown',
                'default' => 'ft',
                'options' => [
                    'ft' => 'divelux.saunatools::lang.props.unit_ft',
                    'm' => 'divelux.saunatools::lang.props.unit_m',
                ],
            ],
            'heater' => [
                'title' => 'divelux.saunatools::lang.props.heater',
                'type' => 'dropdown',
                'default' => 'electric',
                'options' => [
                    'electric' => 'divelux.saunatools::lang.props.heater_electric',
                    'wood' => 'divelux.saunatools::lang.props.heater_wood',
                ],
            ],
            'showRules' => [
                'title' => 'divelux.saunatools::lang.props.show_rules',
                'description' => 'divelux.saunatools::lang.props.show_rules_description',
                'type' => 'checkbox',
                'default' => true,
            ],
            'showMethod' => [
                'title' => 'divelux.saunatools::lang.props.show_method',
                'description' => 'divelux.saunatools::lang.props.show_method_description',
                'type' => 'checkbox',
                'default' => true,
            ],
            'loadCss' => [
                'title' => 'divelux.saunatools::lang.props.load_css',
                'description' => 'divelux.saunatools::lang.props.load_css_description',
                'type' => 'checkbox',
                'default' => true,
            ],
            'credit' => [
                'title' => 'divelux.saunatools::lang.props.credit',
                'description' => 'divelux.saunatools::lang.props.credit_description',
                'type' => 'checkbox',
                'default' => false,
            ],
        ];
    }

    public function onRun()
    {
        if ($this->property('loadCss')) {
            $this->addCss('/plugins/divelux/saunatools/assets/css/saunatools.css');
        }
    }

    public function onRender()
    {
        $id = static::cleanId($this->alias, 'sauna-heater');
        $this->view = HeaterView::build($id, Request::query($id), [
            'lang' => static::language($this->property('language')),
            'unit' => $this->property('unit'),
            'heater' => $this->property('heater'),
            'showRules' => (bool) $this->property('showRules'),
            'showMethod' => (bool) $this->property('showMethod'),
            'credit' => (bool) $this->property('credit'),
        ]);
        $this->view['action'] = Request::url();
        $this->view['keep'] = static::keepQuery(Request::query(), $id);
    }

    /** "auto" follows the application locale (German for de, de-CH and so on, English for anything else). */
    public static function language($setting): string
    {
        $setting = (string) $setting;
        if ('' === $setting || 'auto' === $setting) {
            $setting = (string) App::getLocale();
        }
        return 0 === strpos(strtolower($setting), 'de') ? 'de' : 'en';
    }

    /** The component alias, safe for an HTML id and a GET parameter name. */
    public static function cleanId($alias, string $fallback): string
    {
        return preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $alias) ?: $fallback;
    }

    /**
     * The page's other query parameters as hidden fields, so that sending the form
     * keeps them (for example a second calculator's result on the same page).
     *
     * @param array<string, mixed> $query
     * @return array<int, array{0: string, 1: string}>
     */
    public static function keepQuery(array $query, string $id): array
    {
        $out = [];
        $flat = static function ($v, string $k) use (&$flat, &$out): void {
            if (is_array($v)) {
                foreach ($v as $kk => $vv) {
                    $flat($vv, $k . '[' . $kk . ']');
                }
            } else {
                $out[] = [$k, (string) $v];
            }
        };
        foreach ($query as $k => $v) {
            if ((string) $k !== $id) {
                $flat($v, (string) $k);
            }
        }
        return $out;
    }
}
