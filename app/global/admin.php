<?php // It is part of https://github.com/armindeck/daamper

# ADMIN
Ruta(null, "./admin.php", function () use ($Web) {
	if(!isset($_SESSION['id']) || !isset($_SESSION['rol'])){
		SendAlert::error(Language('login-required', 'alert'), "{$Web['directorio']}auth/login{$Web['phpex']}");
	}

  if (strtolower($_SESSION['rol']) == 'usuario'){
  	SendAlert::warning(Language('higher-role-required', 'alert'), $Web['directorio']);
  }
});

if($Web['ruta_completa'] == './admin.php' && isset($_GET['ap'])){
	$rules_admin = Config::$admin["rules"];
	if (isset($rules_admin[strtolower($_SESSION["rol"])]) && in_array($_GET['ap'], $rules_admin[strtolower($_SESSION["rol"])])){
		if(in_array($_GET['ap'], ['creator', 'directory', 'editor', 'template'])){
			if(file_exists(__DIR__ . '/admin/' . secureString($_GET['ap']) . '.php')){
				require_once __DIR__ . '/admin/' . secureString($_GET['ap']) . '.php';
			}
		}
	} elseif(file_exists(RAIZ . "app/views/admin/" . $_GET["ap"] . "-view.php")) {
		SendAlert::error(Language(['dashboard', 'higher-role-required'], 'dashboard'), "admin.php");
	}
}
