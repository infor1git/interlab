<?php

include ('../../../inc/includes.php');

Session::checkRight('config', UPDATE);

$equipment = new PluginInterlabEquipment();

if (isset($_POST['add'])) {

    if (!empty($_FILES['image']['name'])) {

        $uploadDir = GLPI_ROOT . "/files/_plugins/interlab/";

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName);

        $_POST['image'] = $fileName;
    }

    if (!empty($_POST['new_unit'])) {
        $_POST['unit_name'] = $_POST['new_unit'];
    }

    $newID = $equipment->add($_POST);

    Html::redirect("equipment.php?id={$newID}");
}

Html::header('Novo Equipamento', $_SERVER['PHP_SELF'], 'assets', 'plugininterlabmenu');

$equipment->showForm(0);

Html::footer();