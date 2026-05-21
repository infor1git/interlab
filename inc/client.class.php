<?php

class PluginInterlabClient extends CommonDBTM {

    static function countClients($equipment_id) {
        global $DB;

        $result = $DB->request([
            'FROM' => 'glpi_plugin_interlab_clients',
            'WHERE' => [
                'equipment_id' => $equipment_id
            ]
        ]);

        return count($result);
    }
}