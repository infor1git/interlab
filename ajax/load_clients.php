<?php

include ('../../../inc/includes.php');

global $DB;

$equipment_id = $_GET['equipment_id'];

$result = $DB->request([
    'FROM' => 'glpi_plugin_interlab_clients',
    'WHERE' => [
        'equipment_id' => $equipment_id
    ]
]);

echo "<table class='tab_cadre_fixehov'>";
echo "<tr><th>Cliente</th><th>IP</th></tr>";

foreach ($result as $row) {

    echo "<tr>";
    echo "<td>{$row['client_name']}</td>";
    echo "<td>{$row['client_ip']}</td>";
    echo "</tr>";
}

echo "</table>";