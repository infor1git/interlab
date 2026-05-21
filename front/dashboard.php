<?php

include('../../../inc/includes.php');

Html::header('Dashboard INTERLAB', '', 'assets', 'plugininterlabmenu');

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

echo "<div class='dashboard'>";
echo "<div class='card'>Total Equipamentos: {$total}</div>";
echo "<div class='card'>Servidores: {$servers}</div>";
echo "<div class='card'>Clientes: {$clients}</div>";
echo "</div>";

Html::footer();