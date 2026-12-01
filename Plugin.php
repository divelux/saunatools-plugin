<?php

namespace Divelux\SaunaTools;

use System\Classes\PluginBase;

/**
 * Sauna Tools: a sauna heater size calculator and a °F/°C converter as CMS components.
 *
 * @copyright (c) 2026 DIVELUX Inc. https://diveluxsaunahat.com
 * @license   MIT
 */
class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name' => 'Sauna Tools',
            'description' => 'Sauna heater size calculator and °F/°C converter for sauna thermometers.',
            'author' => 'DIVELUX',
            'icon' => 'icon-fire',
            'homepage' => 'https://diveluxsaunahat.com/pages/sauna-tools',
        ];
    }

    public function registerComponents()
    {
        return [
            \Divelux\SaunaTools\Components\HeaterCalculator::class => 'saunaHeaterCalculator',
            \Divelux\SaunaTools\Components\TemperatureConverter::class => 'saunaTemperatureConverter',
        ];
    }
}
