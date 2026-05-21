<?php

include ('../../../inc/includes.php');

Session::checkRight('config', READ);

$equipment = new PluginInterlabEquipment();

Html::header('Equipamentos', $_SERVER['PHP_SELF'], 'assets', 'plugininterlabmenu');

echo "<div class='center'>";

echo "<form method='GET'>";

echo "<table class='tab_cadre_fixe'>";

echo "<tr>";
echo "<td>Setor</td>";
echo "<td><input type='text' name='sector'></td>";
echo "<td>Integração</td>";
echo "<td>
<select name='integration'>
<option value=''>Todos</option>
<option value='KLISS'>KLISS</option>
<option value='COMM'>COMM</option>
</select>
</td>";
echo "<td>Status</td>";
echo "<td>
<select name='status'>
<option value=''>Todos</option>
<option value='Ativo'>Ativo</option>
<option value='Inativo'>Inativo</option>
</select>
</td>";
echo "<td><input type='submit' value='Filtrar'></td>";
echo "</tr>";
echo "</table>";
echo "</form>";

$criteria = [];

if (!empty($_GET['sector'])) {
    $criteria['sector'] = $_GET['sector'];
}

if (!empty($_GET['integration'])) {
    $criteria['integration'] = $_GET['integration'];
}

if (!empty($_GET['status'])) {
    $criteria['status'] = $_GET['status'];
}

$equipments = $equipment->find($criteria);

echo "<table class='tab_cadre_fixehov'>";

echo "<tr>";
echo "<th>ID</th>";
echo "<th>Nome</th>";
echo "<th>Tipo</th>";
echo "<th>Integração</th>";
echo "<th>IP</th>";
echo "<th>Setor</th>";
echo "<th>Unidade</th>";
echo "<th>Status</th>";
echo "<th>Ações</th>";
echo "</tr>";

foreach ($equipments as $item) {

    echo "<tr>";
    echo "<td>{$item['id']}</td>";
    echo "<td>{$item['name']}</td>";
    echo "<td>{$item['type']}</td>";
    echo "<td>{$item['integration']}</td>";
    echo "<td>{$item['ip']}</td>";
    echo "<td>{$item['sector']}</td>";
    echo "<td>{$item['unit_name']}</td>";
    echo "<td>{$item['status']}</td>";
    echo "<td>
        <a href='equipment.form.php?id={$item['id']}'>Editar</a>
        |
        <a href='delete.php?id={$item['id']}'>Excluir</a>
    </td>";
    echo "</tr>";
}

echo "</table>";

echo "</div>";

Html::footer();