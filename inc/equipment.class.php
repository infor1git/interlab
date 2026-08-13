<?php

class PluginInterlabEquipment extends CommonDBTM {

    static $rightname = 'computer';
    public $dohistory = true;

    static function canCreate() { return Session::haveRight(self::$rightname, CREATE); }
    static function canView() { return Session::haveRight(self::$rightname, READ); }
    static function canUpdate() { return Session::haveRight(self::$rightname, UPDATE); }
    static function canDelete() { return Session::haveRight(self::$rightname, DELETE); }

    static function getTypeName($nb = 0) {
        return _n('Equipamento Laboratorial', 'Equipamentos Laboratoriais', $nb, 'interlab');
    }

    static function getIcon() {
        return "fas fa-microscope";
    }

    public function prepareInputForAdd($input) {
        $input = parent::prepareInputForAdd($input);
        return $this->handlePictureUpload($input);
    }

    public function prepareInputForUpdate($input) {
        $input = parent::prepareInputForUpdate($input);
        return $this->handlePictureUpload($input);
    }

    private function handlePictureUpload($input) {
        if (isset($_FILES['picture_file']) && $_FILES['picture_file']['error'] === UPLOAD_ERR_OK) {
            $mime = mime_content_type($_FILES['picture_file']['tmp_name']);
            if (strpos($mime, 'image/') === 0) {
                $b64 = base64_encode(file_get_contents($_FILES['picture_file']['tmp_name']));
                $input['picture'] = 'data:' . $mime . ';base64,' . $b64;
            }
        }
        return $input;
    }

    // ==========================================
    // ABAS BLINDADAS (Sem IDs numéricos que quebram o AJAX)
    // ==========================================
    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0) {
        if ($item->getType() == __CLASS__) {
            $tabs = [];
            if ($item->fields['type'] == 'Servidor') {
                $tabs['PluginInterlabClient'] = __('Clientes Vinculados', 'interlab');
            } elseif ($item->fields['type'] == 'Cliente') {
                $tabs['PluginInterlabClient'] = __('Servidor Vinculado', 'interlab');
            }
            return $tabs;
        }
        return '';
    }

    static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0) {
        if ($tabnum === 'PluginInterlabClient') {
            if ($item->fields['type'] == 'Servidor') {
                PluginInterlabClient::showForServer($item);
            } else if ($item->fields['type'] == 'Cliente') {
                PluginInterlabClient::showForClient($item);
            }
        }
        return true;
    }

    public function showForm($ID, $options = []) {
        $this->initForm($ID, $options);
        $options['formoptions'] = " enctype='multipart/form-data'";
        $this->showFormHeader($options);

        $name = $this->fields['name'] ?? '';
        $picture = $this->fields['picture'] ?? '';
        $type = $this->fields['type'] ?? '';
        $integration = $this->fields['integration'] ?? '';
        $ip = $this->fields['ip'] ?? '';
        $status = $this->fields['status'] ?? 'Ativo';
        $groups_id = $this->fields['groups_id'] ?? 0;
        $locations_id = $this->fields['locations_id'] ?? 0;
        $location = $this->fields['location'] ?? '';
        $observations = $this->fields['observations'] ?? '';

        echo "<tr class='tab_bg_2'>";
        echo "<th colspan='2' style='font-size: 14px; padding: 12px;'>" . __('Especificações Técnicas', 'interlab') . "</th>";
        echo "<th colspan='2' style='font-size: 14px; padding: 12px; text-align: center; border-left: 1px solid #d2d6de;'></th>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td width='20%'><b>" . __('Nome', 'interlab') . "</b></td>";
        echo "<td width='35%'><input type='text' name='name' value='".Html::cleanInputText($name)."' class='form-control' required></td>";

        echo "<td rowspan='5' colspan='2' class='center middle' style='background-color: #fcfcfc; border-left: 1px solid #d2d6de;'>";
        if (!empty($picture) && strpos($picture, 'data:image') === 0) {
            echo "<img src='".$picture."' style='max-width: 220px; max-height: 220px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 15px; border: 3px solid #fff;'><br>";
        } else {
            echo "<div style='width: 180px; height: 180px; background: #f0f2f5; border: 2px dashed #c1c9d0; border-radius: 12px; margin: 0 auto 15px auto; display: flex; align-items: center; justify-content: center; color: #a5b1c2;'><i class='fas fa-microscope fa-4x'></i></div>";
        }
        echo "<div style='width: 80%; margin: 0 auto;'>";
        echo "<input type='file' name='picture_file' class='form-control mt-2' accept='image/*'>";
        echo "<small class='text-muted'>JPG, PNG</small>";
        echo "</div>";
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Tipo', 'interlab') . "</td>";
        echo "<td>";
        Dropdown::showFromArray('type', [
            'Cliente' => __('Cliente', 'interlab'),
            'Servidor' => __('Servidor', 'interlab')
        ], ['value' => $type, 'display_emptychoice' => true]);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Integração', 'interlab') . "</td>";
        echo "<td>";
        Dropdown::showFromArray('integration', [
            'KLISS' => 'KLISS',
            'COMM' => 'COMM'
        ], ['value' => $integration, 'display_emptychoice' => true]);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Endereço IP', 'interlab') . "</td>";
        echo "<td><input type='text' name='ip' value='".Html::cleanInputText($ip)."' class='form-control'></td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Status', 'interlab') . "</td>";
        echo "<td>";
        Dropdown::showFromArray('status', [
            'Ativo' => __('🟢 Em Operação', 'interlab'),
            'Inativo' => __('🔴 Desativado', 'interlab'),
            'Manutenção' => __('🟡 Em Manutenção', 'interlab')
        ], ['value' => $status]);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_2'>";
        echo "<th colspan='4' style='font-size: 14px; padding: 12px; margin-top: 10px; border-top: 2px solid #d2d6de;'>" . __('Pertencimento e Localização', 'interlab') . "</th>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td><b>" . __('Setor', 'interlab') . "</b></td>";
        echo "<td>";
        Group::dropdown(['name' => 'groups_id', 'value' => $groups_id, 'condition' => ['glpi_groups.level' => 2]]);
        echo "</td>";
        
        echo "<td><b>" . __('Unidade', 'interlab') . "</b></td>";
        echo "<td>";
        Location::dropdown(['name' => 'locations_id', 'value' => $locations_id]);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Ponto Físico', 'interlab') . "</td>";
        echo "<td><input type='text' name='location' value='".Html::cleanInputText($location)."' class='form-control'></td>";
        echo "<td>" . __('Observações', 'interlab') . "</td>";
        echo "<td><textarea name='observations' class='form-control' rows='2'>".Html::cleanInputText($observations)."</textarea></td>";
        echo "</tr>";

        $this->showFormButtons($options);
        return true;
    }

    public function rawSearchOptions() {
        $tab = [];
        $tab[] = ['id' => 'common', 'name' => __('Características', 'interlab')];
        $tab[] = ['id' => '1', 'table' => $this->getTable(), 'field' => 'name', 'name' => __('Nome', 'interlab'), 'datatype' => 'itemlink'];
        $tab[] = ['id' => '2', 'table' => $this->getTable(), 'field' => 'type', 'name' => __('Tipo', 'interlab'), 'datatype' => 'string'];
        $tab[] = ['id' => '3', 'table' => $this->getTable(), 'field' => 'integration', 'name' => __('Integração', 'interlab'), 'datatype' => 'string'];
        $tab[] = ['id' => '4', 'table' => $this->getTable(), 'field' => 'ip', 'name' => __('IP', 'interlab'), 'datatype' => 'string'];
        $tab[] = ['id' => '5', 'table' => 'glpi_groups', 'field' => 'completename', 'name' => __('Setor', 'interlab'), 'datatype' => 'dropdown'];
        $tab[] = ['id' => '6', 'table' => 'glpi_locations', 'field' => 'completename', 'name' => __('Unidade', 'interlab'), 'datatype' => 'dropdown'];
        $tab[] = ['id' => '7', 'table' => $this->getTable(), 'field' => 'status', 'name' => __('Status', 'interlab'), 'datatype' => 'string'];
        return $tab;
    }

    public function getDefaultSearchOptionsToDisplay() {
        return [1, 2, 4, 5, 6, 7];
    }
}