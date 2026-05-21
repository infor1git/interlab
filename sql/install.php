<?php

global $DB;

$query = "CREATE TABLE IF NOT EXISTS glpi_plugin_interlab_equipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    type VARCHAR(50),
    integration VARCHAR(100),
    ip VARCHAR(100),
    sector VARCHAR(255),
    unit_name VARCHAR(255),
    location TEXT,
    observations TEXT,
    image VARCHAR(255),
    status VARCHAR(50),
    date_mod DATETIME,
    date_creation DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$DB->query($query);

$query2 = "CREATE TABLE IF NOT EXISTS glpi_plugin_interlab_clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipment_id INT,
    client_name VARCHAR(255),
    client_ip VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$DB->query($query2);