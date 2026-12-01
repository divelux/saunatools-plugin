<?php

namespace Divelux\SaunaTools\Components;

use Cms\Classes\ComponentBase;
use Divelux\SaunaTools\Classes\TemperatureView;
use Request;

/**
 * °F / °C converter for sauna thermometers, with a table of common readings.
 * Works without JavaScript (GET form, converted in PHP).
 *
 * @copyright (c) 2026 DIVELUX Inc. https://diveluxsaunahat.com
 * @license   MIT
 */
class TemperatureConverter extends ComponentBase
{
    /** @var array<string, mixed> What the partial shows, see TemperatureView::build(). */
    public $view;

    public function componentDetails()
    {
        return [
            'name' => 'divelux.saunatools::lang.temperature.name',
            'description' => 'divelux.saunatools::lang.temperature.description',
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
            'from' => [
                'title' => 'divelux.saunatools::lang.props.from',
                'type' => 'dropdown',
                'default' => 'f',
                'options' => [
                    'f' => 'divelux.saunatools::lang.props.from_f',
                    'c' => 'divelux.saunatools::lang.props.from_c',
                ],
            ],
            'showTable' => [
                'title' => 'divelux.saunatools::lang.props.show_table',
                'description' => 'divelux.saunatools::lang.props.show_table_description',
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
        $id = HeaterCalculator::cleanId($this->alias, 'sauna-temp');
        $this->view = TemperatureView::build($id, Request::query($id), [
            'lang' => HeaterCalculator::language($this->property('language')),
            'from' => $this->property('from'),
            'showTable' => (bool) $this->property('showTable'),
            'credit' => (bool) $this->property('credit'),
        ]);
        $this->view['action'] = Request::url();
        $this->view['keep'] = HeaterCalculator::keepQuery(Request::query(), $id);
    }
}
