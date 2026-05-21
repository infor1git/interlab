<?php

class PluginInterlabDashboard {

    static function show() {

        global $DB;

        $total = countElementsInTable('glpi_plugin_interlab_equipments');

        $servers = countElementsInTable(
            'glpi_plugin_interlab_equipments',
            ['type' => 'Servidor']
        );

        $clients = countElementsInTable(
            'glpi_plugin_interlab_equipments',
            ['type' => 'Cliente']
        );

        echo "<div class='dashboard-container'>";

        echo "<div class='dashboard-card'>";
        echo "<h2>Total Equipamentos</h2>";
        echo "<span>{$total}</span>";
        echo "</div>";

        echo "<div class='dashboard-card'>";
        echo "<h2>Servidores</h2>";
        echo "<span>{$servers}</span>";
        echo "</div>";

        echo "<div class='dashboard-card'>";
        echo "<h2>Clientes</h2>";
        echo "<span>{$clients}</span>";
        echo "</div>";

        echo "</div>";
    }
}