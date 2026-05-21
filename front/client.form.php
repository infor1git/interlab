<?php

include ('../../../inc/includes.php');

Session::checkRight('config', UPDATE);

$client = new PluginInterlabClient();

if (isset($_POST['add'])) {

    $client->add([
        'equipment_id' => $_POST['equipment_id'],
        'client_name'  => $_POST['client_name'],
        'client_ip'    => $_POST['client_ip']
    ]);

    Html::back();
}