<?php
require 'config/Database.php';       // define $pdo
require 'models/Usuario.php';
require 'repositories/UsuarioRepositoryInterface.php';
require 'repositories/MySQLUsuarioRepository.php';
require 'services/UsuarioService.php';

$repo = new MySQLUsuarioRepository($pdo);
$service = new UsuarioService($repo);
$service->registrar($_POST['nombre']);

echo "Guardado con éxito";
