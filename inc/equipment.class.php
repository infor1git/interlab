<?php

class PluginInterlabEquipment extends CommonDBTM {

    static function getTypeName($nb = 0) {
        return 'Equipamentos INTERLAB';
    }

    function defineTabs($options = []) {

        $ong = [];

        $this->addStandardTab('PluginInterlabEquipment', $ong, $options);
        $this->addStandardTab('PluginInterlabLocation', $ong, $options);

        if ($this->fields['type'] == 'Servidor') {
            $count = PluginInterlabClient::countClients($this->fields['id']);
            $ong[2] = "Clientes ({$count})";
        }

        return $ong;
    }

    function showForm($ID, $options = []) {

        $this->initForm($ID, $options);
        $this->showFormHeader($options);

        echo "<tr>";
        echo "<td>Nome</td>";
        echo "<td><input type='text' name='name' value='".$this->fields['name']."'></td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td>Tipo</td>";
        echo "<td>";
        echo "<select name='type'>";
        echo "<option value='Cliente'>Cliente</option>";
        echo "<option value='Servidor'>Servidor</option>";
        echo "</select>";
        echo "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td>Integração</td>";
        echo "<td>";
        echo "<select name='integration'>";
        echo "<option value='KLISS'>KLISS</option>";
        echo "<option value='COMM'>COMM</option>";
        echo "</select>";
        echo "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td>IP</td>";
        echo "<td><input type='text' name='ip'></td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td>Setor</td>";
        echo "<td><input type='text' name='sector'></td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td>Unidade</td>";
        echo "<td>";
        echo "<select name='unit_name' id='unit_name'>";
        echo "<option value='Matriz'>Matriz</option>";
        echo "<option value='Filial'>Filial</option>";
        echo "</select>";
        echo "<button type='button' onclick='showNewUnit()'>Adicionar nova unidade</button>";
        echo "<div id='new_unit_div' style='display:none;'>";
        echo "<input type='text' name='new_unit'>";
        echo "</div>";
        echo "</td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td>Imagem</td>";
        echo "<td><input type='file' name='image'></td>";
        echo "</tr>";

        $this->showFormButtons($options);

        return true;
    }
}