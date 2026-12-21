<?php // It is part of https://github.com/armindeck/daamper

# CERRAR SESIÓN
if (isset($_GET['cerrar-sesion']) && $_GET['cerrar-sesion'] === "true" && isset($_SESSION['id'])) {
	unset($_SESSION['id']);
	unset($_SESSION['rol']);
	unset($_SESSION['cambiar_contrasena']);
	SendAlert::success(Language('farewell', 'alert'), "{$Web['directorio']}auth/login{$Web['phpex']}");
}

# Color del tema
if (!empty($_GET['tema'])) {
	$_SESSION['tmp']['color'] = secureStringFile($_GET['tema']);
}

# IDIOMAS
if (isset($_GET['language']) && !empty($_GET['language'])) {
	if (isset(Config::$language['global']['languages-options'][htmlspecialchars($_GET['language'])])) {
		$_SESSION['tmp']['language'] = htmlspecialchars($_GET['language']);
	}
}

require_once __DIR__ . "/usuario.php";
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/admin.php";

if ($Web['ruta_completa'] == '../p/perfil.php') {
	header("Location: ../auth/login.php");
}

Ruta(
	null,
	$Web['ruta_completa'] != './admin.php' &&
		$Web['ruta_completa'] != '../process/admin-creator.php',
	function () use ($Web) {
		if (!isset($_SESSION['rol']) or isset($_SESSION['rol']) && strtolower($_SESSION['rol']) != 'ceo founder') {
			CrearCarpetas('database/other/');
			$file = $Web['directorio'] . 'database/other/visits.json';
			$leer = Model::Read("other/visits");
			$leer['total'] = AumentarJSON($leer, 'total');
			$leer[$Web['ruta']] = AumentarJSON($leer, $Web['ruta']);

			Model::Save("other/visits", $leer);
		}
	}
);
