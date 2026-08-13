<?php

include ('../../../inc/includes.php');

Session::checkLoginUser();

$equipment = new PluginInterlabEquipment();

if (isset($_POST['add'])) {
    $equipment->check(-1, CREATE, $_POST);
    
    $newID = $equipment->add($_POST);
    Html::redirect(Toolbox::getItemTypeFormURL('PluginInterlabEquipment') . "?id=" . $newID);

} else if (isset($_POST['update'])) {
    $equipment->check($_POST['id'], UPDATE);
    
    $equipment->update($_POST);
    Html::back();

} else if (isset($_POST['purge'])) {
    $equipment->check($_POST['id'], PURGE);
    $equipment->delete($_POST, 1);
    $equipment->redirectToList();

} else {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) { 
        $equipment->check($id, READ); 
    } else { 
        $equipment->check(-1, CREATE); 
    }

    Html::header(PluginInterlabEquipment::getTypeName(1), $_SERVER['PHP_SELF'], "assets", "PluginInterlabEquipment");
    $equipment->display(['id' => $id]);
    Html::footer();
}