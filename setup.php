<?php

function plugin_init_interlab() {
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['interlab'] = true;

    Plugin::registerClass('PluginInterlabEquipment');
    Plugin::registerClass('PluginInterlabClient');
    Plugin::registerClass('PluginInterlabLocation');

    $PLUGIN_HOOKS['menu_toadd']['interlab'] = [
        'assets' => 'PluginInterlabEquipment'
    ];
}

function plugin_version_interlab() {
    return [
        'name'           => 'INTERLAB',
        'version'        => '1.0.0',
        'author'         => 'TI LAB',
        'license'        => 'GPLv2+',
        'homepage'       => '',
        'requirements'   => [
            'glpi' => [
                'min' => '10.0'
            ]
        ]
    ];
}

function plugin_interlab_check_prerequisites() {
    return true;
}

function plugin_interlab_check_config() {
    return true;
}