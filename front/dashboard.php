<?php

include('../../../inc/includes.php');

Session::checkLoginUser();
Session::checkRight('computer', READ); // CORREÇÃO

Html::header('Dashboard INTERLAB', '', 'assets', 'plugininterlabmenu');

global $DB;

$total = countElementsInTable('glpi_plugin_interlab_equipments');
$servers = countElementsInTable('glpi_plugin_interlab_equipments', ['type' => 'Servidor']);
$clients = countElementsInTable('glpi_plugin_interlab_equipments', ['type' => 'Cliente']);

// BARRA DE NAVEGAÇÃO
echo "<div class='center' style='margin-top: 20px; margin-bottom: 20px;'>";
echo "<a href='equipment.php' class='btn btn-secondary'><i class='fas fa-list me-2'></i> " . __('Voltar para a Lista de Equipamentos', 'interlab') . "</a>";
echo "</div>";

?>

<div class="container-fluid mb-4">
    <div class="row row-cards">
        <div class="col-md-4 col-xl-4">
            <div class="card card-sm bg-blue-lt">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-blue text-white avatar"><i class="fas fa-microscope fa-2x"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium" style="font-size: 1.1rem;">Total de Equipamentos</div>
                            <div class="text-muted" style="font-size: 1.5rem; font-weight: bold;"><?php echo $total; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xl-4">
            <div class="card card-sm bg-green-lt">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-green text-white avatar"><i class="fas fa-server fa-2x"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium" style="font-size: 1.1rem;">Servidores Laboratoriais</div>
                            <div class="text-muted" style="font-size: 1.5rem; font-weight: bold;"><?php echo $servers; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xl-4">
            <div class="card card-sm bg-orange-lt">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-orange text-white avatar"><i class="fas fa-desktop fa-2x"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium" style="font-size: 1.1rem;">Estações Clientes</div>
                            <div class="text-muted" style="font-size: 1.5rem; font-weight: bold;"><?php echo $clients; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
Html::footer();