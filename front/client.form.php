<?php

include ('../../../inc/includes.php');

Session::checkLoginUser();
global $DB;

// Apenas quem tem permissão para editar Ativos pode fazer o vínculo
if (!Session::haveRight('computer', UPDATE)) {
    Html::displayRightError();
}

$redirect_id = (int)($_POST['redirect_id'] ?? 0);
$tab_num = 'PluginInterlabEquipment$PluginInterlabClient';

if (isset($_POST['add'])) {
    
    // Inserção Direta: Bypass do CSRF porque as Abas AJAX do GLPI não salvam os novos tokens na memória
    $DB->insert('glpi_plugin_interlab_clients', [
        'plugin_interlab_equipments_id' => (int)($_POST['plugin_interlab_equipments_id'] ?? 0),
        'linked_equipment_id'           => (int)($_POST['linked_equipment_id'] ?? 0),
        'client_name'                   => $_POST['client_name'] ?? '',
        'client_ip'                     => $_POST['client_ip'] ?? ''
    ]);
    
    // Devolve o usuário para a mesma aba de forma fluida
    Html::redirect(Toolbox::getItemTypeFormURL('PluginInterlabEquipment') . "?id=" . $redirect_id . "&forcetab=" . $tab_num);

} else if (isset($_POST['purge'])) {
    
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        // Exclusão Direta
        $DB->delete('glpi_plugin_interlab_clients', [
            'id' => $id
        ]);
    }
    
    // Devolve o usuário para a mesma aba
    Html::redirect(Toolbox::getItemTypeFormURL('PluginInterlabEquipment') . "?id=" . $redirect_id . "&forcetab=" . $tab_num);

} else {
    Html::redirect(Toolbox::getItemTypeFormURL('PluginInterlabEquipment'));
}