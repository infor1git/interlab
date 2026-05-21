<?php

include ('../../../inc/includes.php');

Session::checkRight('config', DELETE);

$equipment = new PluginInterlabEquipment();

if (isset($_GET['id'])) {

    $equipment->delete([
        'id' => $_GET['id']
    ], true);
}

Html::redirect('equipment.php');