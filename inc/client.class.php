<?php

class PluginInterlabClient extends CommonDBTM {

    static $rightname = 'computer';
    public function isEntityAssign() { return false; }

    static function getTypeName($nb = 0) {
        return _n('Vínculo de Equipamento', 'Vínculos de Equipamentos', $nb, 'interlab');
    }

    static function showForServer(PluginInterlabEquipment $equipment) {
        global $DB;
        $equipID = $equipment->getField('id');
        if (!$equipment->can($equipID, READ)) return false;
        $canedit = $equipment->can($equipID, UPDATE);

        echo "<div class='center' style='margin-top: 20px;'>";
        
        if ($canedit) {
            echo "<table class='tab_cadre_fixe mb-4' style='box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
            echo "<tr class='tab_bg_2'><th style='padding: 15px; font-size: 15px; text-align: left;'><i class='fas fa-network-wired'></i> " . __('Adicionar novo Cliente a este Servidor', 'interlab') . "</th></tr>";
            
            echo "<tr class='tab_bg_1'><td style='padding: 25px;'>";
            echo "<form method='post' action='".Toolbox::getItemTypeFormURL(__CLASS__)."'>";
            echo "<h4 style='margin-top: 0; margin-bottom: 15px; color: #0f4c81;'><i class='fas fa-desktop'></i> Opção 1: Vincular equipamento registrado</h4>";
            echo "<div style='display: flex; gap: 15px; align-items: center;'>";
            PluginInterlabEquipment::dropdown(['name' => 'linked_equipment_id', 'condition' => ['glpi_plugin_interlab_equipments.type' => 'Cliente']]);
            echo "<input type='hidden' name='plugin_interlab_equipments_id' value='$equipID'>";
            echo "<input type='hidden' name='redirect_id' value='$equipID'>";
            echo "<input type='hidden' name='tab_num' value='PluginInterlabClient'>";
            echo Html::hidden('_glpi_csrf_token', ['value' => Session::getNewCSRFToken()]);
            echo "<button type='submit' name='add' class='btn btn-primary'><i class='fas fa-link me-2'></i>Vincular Equipamento</button>";
            echo "</div>";
            Html::closeForm();
            echo "</td></tr>";

            echo "<tr class='tab_bg_2'><td style='height: 1px; padding: 0; background-color: #d2d6de;'></td></tr>";

            echo "<tr class='tab_bg_1'><td style='padding: 25px;'>";
            echo "<form method='post' action='".Toolbox::getItemTypeFormURL(__CLASS__)."'>";
            echo "<h4 style='margin-top: 0; margin-bottom: 15px; color: #0f4c81;'><i class='fas fa-keyboard'></i> Opção 2: Cadastro Manual</h4>";
            echo "<div style='display: flex; gap: 15px; align-items: center;'>";
            echo "<input type='text' name='client_name' placeholder='Nome da Estação' class='form-control' required style='width: 300px;'>";
            echo "<input type='text' name='client_ip' placeholder='Endereço IP' class='form-control' required style='width: 200px;'>";
            echo "<input type='hidden' name='plugin_interlab_equipments_id' value='$equipID'>";
            echo "<input type='hidden' name='redirect_id' value='$equipID'>";
            echo "<input type='hidden' name='tab_num' value='PluginInterlabClient'>";
            echo Html::hidden('_glpi_csrf_token', ['value' => Session::getNewCSRFToken()]);
            echo "<button type='submit' name='add' class='btn btn-success'><i class='fas fa-plus me-2'></i>Adicionar Manualmente</button>";
            echo "</div>";
            Html::closeForm();
            echo "</td></tr>";
            echo "</table>";
        }

        echo "<table class='tab_cadre_fixehov'>";
        echo "<tr class='tab_bg_2'><th>#</th><th>Tipo de Vínculo</th><th>Nome do Cliente</th><th>IP do Cliente</th>";
        if ($canedit) echo "<th>Ação</th>";
        echo "</tr>";

        $iterator = $DB->request(['FROM' => 'glpi_plugin_interlab_clients', 'WHERE' => ['plugin_interlab_equipments_id' => $equipID]]);
        $total = 0;
        foreach ($iterator as $data) {
            $total++;
            $nome = $data['client_name'];
            $ip = $data['client_ip'];
            $origem = "<span class='badge bg-warning text-dark'>Manual</span>";

            if ($data['linked_equipment_id'] > 0) {
                $linkedEq = new PluginInterlabEquipment();
                if ($linkedEq->getFromDB($data['linked_equipment_id'])) {
                    $nome = "<a href='equipment.form.php?id={$linkedEq->fields['id']}' target='_blank'><b>{$linkedEq->fields['name']}</b></a>";
                    $ip = $linkedEq->fields['ip'];
                    $origem = "<span class='badge bg-info text-white'>Equipamento GLPI</span>";
                } else {
                    $origem = "<span class='badge bg-danger'>Equip. Excluído</span>";
                }
            }

            echo "<tr class='tab_bg_1'>";
            echo "<td class='center'>{$total}</td>";
            echo "<td class='center'>{$origem}</td>";
            echo "<td class='center'>{$nome}</td>";
            echo "<td class='center'>{$ip}</td>";
            if ($canedit) {
                echo "<td class='center'>";
                echo "<form method='post' action='".Toolbox::getItemTypeFormURL(__CLASS__)."'>";
                echo "<input type='hidden' name='id' value='{$data['id']}'>";
                echo "<input type='hidden' name='redirect_id' value='$equipID'>";
                echo "<input type='hidden' name='tab_num' value='PluginInterlabClient'>";
                echo Html::hidden('_glpi_csrf_token', ['value' => Session::getNewCSRFToken()]);
                echo "<button type='submit' name='purge' class='btn btn-danger btn-sm' title='Remover Vínculo'><i class='fas fa-trash'></i></button>";
                Html::closeForm();
                echo "</td>";
            }
            echo "</tr>";
        }
        if ($total == 0) { echo "<tr class='tab_bg_1'><td colspan='5' class='center text-muted' style='padding: 20px;'>Nenhuma estação vinculada a este servidor até o momento.</td></tr>"; }
        echo "</table></div>";
    }

    static function showForClient(PluginInterlabEquipment $equipment) {
        global $DB;
        $equipID = $equipment->getField('id');
        if (!$equipment->can($equipID, READ)) return false;
        $canedit = $equipment->can($equipID, UPDATE);

        echo "<div class='center' style='margin-top: 20px;'>";
        
        $iterator = $DB->request(['FROM' => 'glpi_plugin_interlab_clients', 'WHERE' => ['linked_equipment_id' => $equipID]]);
        $hasServer = false;
        
        foreach ($iterator as $data) {
            $hasServer = true;
            $server = new PluginInterlabEquipment();
            $server->getFromDB($data['plugin_interlab_equipments_id']);
            
            echo "<table class='tab_cadre_fixe mb-4' style='box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
            echo "<tr class='tab_bg_2'><th style='padding: 15px; font-size: 15px; text-align: left;'><i class='fas fa-server'></i> " . __('Servidor Vinculado', 'interlab') . "</th></tr>";
            echo "<tr class='tab_bg_1'>";
            echo "<td style='padding: 25px;'>";
            echo "<div style='display: flex; justify-content: space-between; align-items: center;'>";
            echo "<div>";
            echo "<h3 style='margin-top: 0; margin-bottom: 10px; color: #0f4c81;'><a href='equipment.form.php?id={$server->fields['id']}' target='_blank'>{$server->fields['name']}</a></h3>";
            echo "<span class='badge bg-secondary' style='font-size: 13px; padding: 8px;'><i class='fas fa-network-wired'></i> IP de Comunicação: {$server->fields['ip']}</span>";
            echo "</div>";
            
            if ($canedit) {
                echo "<form method='post' action='".Toolbox::getItemTypeFormURL(__CLASS__)."'>";
                echo "<input type='hidden' name='id' value='{$data['id']}'>";
                echo "<input type='hidden' name='redirect_id' value='$equipID'>";
                echo "<input type='hidden' name='tab_num' value='PluginInterlabClient'>";
                echo Html::hidden('_glpi_csrf_token', ['value' => Session::getNewCSRFToken()]);
                echo "<button type='submit' name='purge' class='btn btn-warning' style='font-weight: bold;'><i class='fas fa-unlink me-2'></i>Desfazer Vínculo</button>";
                Html::closeForm();
            }
            echo "</div>";
            echo "</td></tr></table>";
        }

        if (!$hasServer && $canedit) {
            echo "<table class='tab_cadre_fixe mb-4' style='box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
            echo "<tr class='tab_bg_2'><th style='padding: 15px; font-size: 15px; text-align: left;'><i class='fas fa-link'></i> " . __('Vincular a um Servidor', 'interlab') . "</th></tr>";
            echo "<tr class='tab_bg_1'>";
            
            echo "<td style='padding: 25px;'>";
            echo "<form method='post' action='".Toolbox::getItemTypeFormURL(__CLASS__)."'>";
            echo "<h4 style='margin-top: 0; margin-bottom: 15px; color: #0f4c81;'><i class='fas fa-desktop'></i> Selecione o Servidor</h4>";
            echo "<div style='display: flex; gap: 15px; align-items: center;'>";
            PluginInterlabEquipment::dropdown(['name' => 'plugin_interlab_equipments_id', 'condition' => ['glpi_plugin_interlab_equipments.type' => 'Servidor']]);
            echo "<input type='hidden' name='linked_equipment_id' value='$equipID'>";
            echo "<input type='hidden' name='redirect_id' value='$equipID'>";
            echo "<input type='hidden' name='tab_num' value='PluginInterlabClient'>";
            echo Html::hidden('_glpi_csrf_token', ['value' => Session::getNewCSRFToken()]);
            echo "<button type='submit' name='add' class='btn btn-primary' style='font-weight: bold;'><i class='fas fa-link me-2'></i>Vincular Servidor</button>";
            echo "</div>";
            Html::closeForm();
            echo "</td></tr></table>";
        }
        echo "</div>";
    }
}