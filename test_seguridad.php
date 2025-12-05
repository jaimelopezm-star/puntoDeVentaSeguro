<?php
session_start();
$_SESSION['id'] = 1;
$_SESSION['perfil'] = 'Administrador';
$_POST['action'] = 'listarBloqueados';

require 'ajaxcall/seguridad.ajax.php';
