<?php // It is part of https://github.com/armindeck/daamper

$Web = ['directorio' => '../', 'ruta' => 'process/admin.php'];
require_once $Web['directorio'] . 'app/controller/admin.php';

foreach (['scripts', 'htaccess', 'ads', 'config', 'upload-image', 'users', 'template', 'comments'] as $key => $value) {
	if (isset($_POST['procesa_' . $value]) && !empty($_POST['procesa_' . $value])) {
		$Apartado = $value;
		break;
	}
}

if (!isset($Apartado)) {
	SendAlert::warning(Language('no-access-file'), "../admin.php");
}

$rules_admin = Config::$admin["rules"];
if (!isset($rules_admin[strtolower($_SESSION["rol"])]) || !in_array($Apartado, $rules_admin[strtolower($_SESSION["rol"])])) {
	SendAlert::success(Language(['dashboard', 'higher-role-required'], 'dashboard'), "../admin.php");
}

if ($Apartado == "upload-image") {
	$tipo_de_seccion = "admin";
	require __DIR__ . "/../components/upload-image.php";
} elseif (file_exists(__DIR__ . "/content/$Apartado.php")) {
	require __DIR__ . "/content/$Apartado.php";
} else {
	$Apartado = $Apartado == "htaccess" ? "config" : $Apartado;
	SendAlert::warning(Language('file-not-exist-section'), "../admin.php?ap=$Apartado");
}

if (isset($DATOS_DEFAULT) && $DATOS_DEFAULT) {
	if (!isset($LISTA_DATOS_POST)) {
		$Apartado = $Apartado == "htaccess" ? "config" : $Apartado;
		SendAlert::error(Language('data-list-not-exist'), "../admin.php?ap=$Apartado");
	}

	unset($post);
	unset($guardar);
	$post = [];
	foreach ($LISTA_DATOS_POST as $key => $value) {
		if (!isset($_POST[$value])) {
			$_POST[$value] = '';
		}
		if (!empty($LISTA_DATOS_POST_ESCAPE_CONVERT) && in_array($value, $LISTA_DATOS_POST_ESCAPE_CONVERT)) {
			$post[$value] = $_POST[$value];
		} else {
			$post[$value] = secureString($_POST[$value]);
		}
	}

	if ($Apartado == 'config') {
		if (!isset($post['language']) || empty($post['language'])) {
			$post['language'] = 'es';
		}
	}
	if (in_array($Apartado, ["scripts", "htaccess", "ads", "config"])) {
		$final = Model::Config();
		$final[$Apartado] = $post;
		$confirmar = Model::Save("config/config", $final);
	} else {
		$confirmar = Model::Save("$Apartado/$Apartado", $post);
	}
	$Apartado = $Apartado == "htaccess" ? "config" : $Apartado;
	if ($confirmar) {
		SendAlert::success(Language('data-save'), "../admin.php?ap=$Apartado");
	} else {
		SendAlert::error(Language('data-no-save'), "../admin.php?ap=$Apartado");
	}
}
$Apartado = $Apartado == "htaccess" ? "config" : $Apartado;
SendAlert::warning(Language('cannot-stay-here'), "../admin.php?ap=$Apartado");