<?php

//** Conectarse a la BD */

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Model\ActiveRecord;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

require 'funciones.php';
require 'database.php'; 


ActiveRecord::setDB($db);
