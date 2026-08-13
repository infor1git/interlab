<?php

function plugin_interlab_install() {
    global $DB;

    if (!$DB->tableExists('glpi_plugin_interlab_equipments')) {
        $query = "CREATE TABLE `glpi_plugin_interlab_equipments` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `entities_id` INT UNSIGNED NOT NULL DEFAULT '0',
            `is_recursive` TINYINT(1) NOT NULL DEFAULT '0',
            `name` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
            `type` VARCHAR(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
            `integration` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
            `ip` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
            `groups_id` INT UNSIGNED NOT NULL DEFAULT '0',
            `locations_id` INT UNSIGNED NOT NULL DEFAULT '0',
            `location` TEXT COLLATE utf8mb4_unicode_ci,
            `observations` TEXT COLLATE utf8mb4_unicode_ci,
            `status` VARCHAR(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
            `picture` LONGTEXT COLLATE utf8mb4_unicode_ci, 
            `date_mod` TIMESTAMP NULL DEFAULT NULL,
            `date_creation` TIMESTAMP NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `entities_id` (`entities_id`),
            KEY `groups_id` (`groups_id`),
            KEY `locations_id` (`locations_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        
        $DB->queryOrDie($query, $DB->error());
    }

    if (!$DB->tableExists('glpi_plugin_interlab_clients')) {
        $query = "CREATE TABLE `glpi_plugin_interlab_clients` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `plugin_interlab_equipments_id` INT UNSIGNED NOT NULL DEFAULT '0', 
            `linked_equipment_id` INT UNSIGNED NOT NULL DEFAULT '0',
            `client_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
            `client_ip` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `plugin_interlab_equipments_id` (`plugin_interlab_equipments_id`),
            KEY `linked_equipment_id` (`linked_equipment_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        
        $DB->queryOrDie($query, $DB->error());
    }

    return true;
}

function plugin_interlab_uninstall() {
    global $DB;
    $tables = ['glpi_plugin_interlab_equipments', 'glpi_plugin_interlab_clients'];
    foreach ($tables as $table) {
        if ($DB->tableExists($table)) {
            $DB->dropTable($table);
        }
    }
    return true;
}