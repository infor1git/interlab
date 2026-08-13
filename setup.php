<?php

define('PLUGIN_INTERLAB_VERSION', '1.0.3');

function plugin_init_interlab() {
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['interlab'] = true;

    Plugin::registerClass('PluginInterlabEquipment', [
        'addtabon' => ['PluginInterlabEquipment']
    ]);
    Plugin::registerClass('PluginInterlabClient');

    // Adiciona o menu em "Ativos" (Assets)
    $PLUGIN_HOOKS['menu_toadd']['interlab'] = [
        'assets' => 'PluginInterlabEquipment'
    ];
}

function plugin_version_interlab() {
    return [
        'name'           => 'INTERLAB',
        'version'        => PLUGIN_INTERLAB_VERSION,
        'author'         => 'Labchecap',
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
    if (version_compare(GLPI_VERSION, '10.0', '<')) {
        echo "Este plugin requer GLPI 10.0 ou superior";
        return false;
    }
    return true;
}

function plugin_interlab_check_config() {
    return true;
}