<?php

include ("../../../inc/includes.php");

Session::checkLoginUser();
Session::checkRight('computer', READ); 

Html::header(PluginInterlabEquipment::getTypeName(Session::getPluralNumber()), $_SERVER['PHP_SELF'], "assets", "PluginInterlabEquipment");

// Barra superior de ações
echo "<div class='center' style='margin-bottom: 20px; display: flex; justify-content: center; gap: 15px;'>";
echo "<a href='dashboard.php' class='btn btn-primary'><i class='fas fa-chart-pie me-2'></i> " . __('Acessar Dashboard', 'interlab') . "</a>";
echo "<a href='equipment.form.php' class='btn btn-success'><i class='fas fa-plus me-2'></i> " . __('Adicionar Novo Equipamento', 'interlab') . "</a>";
echo "</div>";

// Renderiza a listagem oficial do GLPI (que respeita o getDefaultSearchOptionsToDisplay da classe)
Search::show('PluginInterlabEquipment');

Html::footer();