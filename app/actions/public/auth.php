<?php // It is part of https://github.com/armindeck/daamper

$Web = ['directorio' => '../', 'ruta' => 'process/auth.php'];
if (isset($_SESSION['tmpForm'])) {
	unset($_SESSION['tmpForm']);
}
$list['procesa'] = ['iniciar', 'registrar', 'olvide_contrasena', 'cambiar_contrasena', 'no_cambiar_contrasena', 'configuracion'];
foreach ($list['procesa'] as $key => $value) {
	if (isset($_POST[$value]) && !empty($_POST[$value])) {
		$TIPO = $value;
		break;
	}
}
require_once $Web['directorio'] . 'app/controller/admin.php';

if (file_exists(Model::UserRoute()) && empty(Model::User())) { unlink(Model::UserRoute()); }
if (!file_exists(Model::UserRoute()) && file_exists(Model::UserRoute(true))) { unlink(Model::UserRoute(true)); }

if (!isset($TIPO)) {
	SendAlert::warning(Language('no-access-file', 'auth'), "{$Web['directorio']}auth/login{$Web['phpex']}");
}

$DIRECCION = $TIPO . $Web['phpex'];
if (in_array($DIRECCION, ['olvide_contrasena', 'cambiar_contrasena'])) {
	$DIRECCION = str_replace('_', '-', $DIRECCION);
}

if ($TIPO == 'iniciar') {
	$list['datos_procesa'] = ['usuario', 'contrasena'];
	$DIRECCION = 'login' . $Web['phpex'];
}

if ($TIPO == 'registrar') {
	$list['datos_procesa'] = ['nombre', 'usuario', 'email', 'contrasena', 'contrasena_confirmar'];
	$DIRECCION = 'register' . $Web['phpex'];
}

if ($TIPO == 'olvide_contrasena') {
	$list['datos_procesa'] = ['user-or-email', 'pin'];
	$DIRECCION = 'forgot-password' . $Web['phpex'];
}

if ($TIPO == 'cambiar_contrasena') {
	if (!isset($_SESSION['cambiar_contrasena'])) {
		$list['datos_procesa'] = ['contrasena', 'nueva_contrasena', 'nueva_contrasena_confirmar'];
	} else {
		$list['datos_procesa'] = ['nueva_contrasena', 'nueva_contrasena_confirmar'];
	}
	$DIRECCION = 'change-password' . $Web['phpex'];
}

if ($TIPO == 'no_cambiar_contrasena') {
	$list['datos_procesa'] = ['no_cambiar_contrasena'];
	$DIRECCION = 'login' . $Web['phpex'];
}

if ($TIPO == 'configuracion') {
	if (isset($_POST['tipo'])) {
		switch ($_POST['tipo']) {
			case 'actualizar_datos_configuracion':
				$list['datos_procesa'] = ['nombre', 'descripcion', 'email', 'red_social_nombre', 'red_social_enlace', 'contrasena'];
				$DIRECCION = 'config' . $Web['phpex'] . '?up=update-data';
				break;
			case 'actualizar_datos_configuracion_pin':
				$list['datos_procesa'] = ['contrasena'];
				$DIRECCION = 'config' . $Web['phpex'] . '?up=pin';
				break;
			case 'actualizar_datos_avatar':
				$list['datos_procesa'] = ['contrasena'];
				$DIRECCION = 'config' . $Web['phpex'] . '?up=change-avatar';
				break;
			case 'eliminar_cuenta':
				$list['datos_procesa'] = ['motivos', 'confirmar', 'motivos_texto', 'contrasena'];
				$DIRECCION = 'config' . $Web['phpex'] . '?up=delete-account';
				break;
			default:
				SendAlert::error(Language('do-not-modify-hidden-fields', 'auth'), "{$Web['directorio']}auth/config" . $Web['phpex']);
				break;
		}
	} else {
		SendAlert::error(Language('something-went-wrong', 'auth'), "{$Web['directorio']}auth/config" . $Web['phpex']);
	}
}


foreach ($list['datos_procesa'] as $key => $value) {
	if ($value == 'usuario') {
		$pos[$value] = isset($_POST[$value]) ? secureStringFile($_POST[$value]) : '';
	} else {
		$pos[$value] = isset($_POST[$value]) ? secureString($_POST[$value]) : '';
	}
}

$captcha = new Captcha(Config::$captcha["public"] ?? "", Config::$captcha["private"] ?? "");
if(!verify_captcha($captcha)){
	SendAlert::error(Language('captcha-failed'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
}

if ($TIPO == 'no_cambiar_contrasena') {
	if (isset($_SESSION['id'])) {
		unset($_SESSION['cambiar_contrasena']);
		SendAlert::error(Language('recommend-password-change', 'auth'), "{$Web['directorio']}p/".(Model::User()[$_SESSION["id"]]["usuario"])."{$Web['phpex']}");
	}
}

foreach ($list['datos_procesa'] as $key => $value) {
	if (!isset($_POST[$value])) {
		SendAlert::error(Language('fill-required-fields', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
		break;
	}
}

if ($TIPO == 'iniciar') {
	$verificar = strlen($pos['usuario']) > 3 && strlen($pos['usuario']) < 21 &&
		strlen($pos['contrasena']) > 7 && strlen($pos['contrasena']) < 51;
}

if ($TIPO == 'registrar') {
	$verificar = strlen($pos['usuario']) > 3 && strlen($pos['usuario']) < 21 &&
		strlen($pos['contrasena']) > 7 && strlen($pos['contrasena']) < 51 &&
		strlen($pos['contrasena_confirmar']) > 7 && strlen($pos['contrasena_confirmar']) < 51 &&
		strlen($pos['nombre']) > 3 && strlen($pos['nombre']) < 51 &&
		strlen($pos['email']) > 3 && strlen($pos['email']) < 51 &&
		filter_var($pos['email'], FILTER_VALIDATE_EMAIL);
}

if ($TIPO == 'configuracion') {

	if ($_POST['tipo'] == 'actualizar_datos_configuracion') {
		$verificar = strlen($pos['descripcion']) > 3 && strlen($pos['descripcion']) < 51 &&
			strlen($pos['red_social_nombre']) > 0 && strlen($pos['red_social_nombre']) < 51 &&
			strlen($pos['red_social_enlace']) > 4 && strlen($pos['red_social_enlace']) < 101 &&
			filter_var($pos['red_social_enlace'], FILTER_VALIDATE_URL) &&
			strlen($pos['contrasena']) > 7 && strlen($pos['contrasena']) < 51 &&
			strlen($pos['nombre']) > 3 && strlen($pos['nombre']) < 51 &&
			strlen($pos['email']) > 3 && strlen($pos['email']) < 51 &&
			filter_var($pos['email'], FILTER_VALIDATE_EMAIL);
	}

	if ($_POST['tipo'] == 'actualizar_datos_avatar') {
		$verificar =
			strlen($pos['contrasena']) > 7 && strlen($pos['contrasena']) < 51;
	}

	if ($_POST['tipo'] == 'actualizar_datos_configuracion_pin') {
		$verificar =
			strlen($pos['contrasena']) > 7 && strlen($pos['contrasena']) < 51;
	}

	if ($_POST['tipo'] == 'eliminar_cuenta') {
		$verificar = strlen($pos['motivos']) > 3 && strlen($pos['motivos']) < 51 &&
			strlen($pos['confirmar']) > 3 && strlen($pos['confirmar']) < 51 &&
			strlen($pos['contrasena']) > 7 && strlen($pos['contrasena']) < 51;
	}
}

if ($TIPO == 'olvide_contrasena') {
	$verificar =
		strlen($pos['user-or-email']) > 3 && strlen($pos['user-or-email']) < 51 &&
		strlen($pos['pin']) > 3 && strlen($pos['pin']) < 51;
}

if ($TIPO == 'cambiar_contrasena') {
	$verificar = true;
	if (!isset($_SESSION['cambiar_contrasena'])) {
		$verificar = strlen($pos['contrasena']) > 7 && strlen($pos['contrasena']) < 51;
	}
	if ($verificar) {
		$verificar = strlen($pos['nueva_contrasena']) > 7 && strlen($pos['nueva_contrasena']) < 51 &&
			strlen($pos['nueva_contrasena_confirmar']) > 7 && strlen($pos['nueva_contrasena_confirmar']) < 51;
	}
}


if (!$verificar) {
	SendAlert::error(Language('fill-fields-with-data', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
}

if ($TIPO == 'registrar') {
	if ($pos['contrasena'] != $pos['contrasena_confirmar']) {
		SendAlert::error(Language('password-mismatch', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
	}
}

if ($TIPO == 'cambiar_contrasena') {
	if ($pos['nueva_contrasena'] != $pos['nueva_contrasena_confirmar']) {
		SendAlert::error(Language('password-mismatch', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}");
	}
}

createFolders("database/user/");
createFolders("p/");

if (file_exists(Model::UserRoute())) {
	$usu = Model::Read("user/user");
	if (file_exists(Model::UserRoute(true)) && !empty($usu)) {
		$usu = mergeLists($usu, Model::Read("user/extras"));
	}
}

if ($TIPO != 'registrar') {
	if (!isset($usu)) {
		SendAlert::error(Language('no-users-or-database', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
	}
}

if ($TIPO == 'iniciar') {
	foreach ($usu as $key => $value) {
		if (strtolower($pos['usuario']) == strtolower($value['usuario']) && md5($pos['contrasena']) == $value['contrasena']) {
			if ($value['estado'] != 'publico') {
				SendAlert::error(Language('profile-suspended-or-deleted', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
			}
			$id_usuario = $value['id'];
			break;
		}
	}
}

if ($TIPO == 'configuracion') {
	if ($_POST['tipo'] == 'actualizar_datos_configuracion') {
		foreach ($usu as $key => $value) {
			if ($pos['email'] == $value['email']) {
				if ($_SESSION['id'] != $value['id']) {
					SendAlert::error(Language('email-already-used', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
				}
			}
		}
	}
}

if ($TIPO == 'olvide_contrasena') {
	$is_email = filter_var($pos['user-or-email'], FILTER_VALIDATE_EMAIL);
	foreach ($usu as $key => $value) {
		if (strtolower($pos["user-or-email"]) == strtolower($value[$is_email ? "email" : "usuario"])){
			if ($value['estado'] == 'publico') {
				$id_usuario = $value['id'];
			}
			break;
		}
	}
}


if ($TIPO == 'cambiar_contrasena') {
	if (!isset($_SESSION['cambiar_contrasena'])) {
		if (md5($pos['contrasena']) != $usu[$_SESSION['id']]['contrasena']) {
			SendAlert::error(Language('incorrect-password', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}");
		}
	}
	if (md5($pos['nueva_contrasena']) == $usu[$_SESSION['id']]['contrasena']) {
		SendAlert::error(Language('use-another-password', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}");
	}
	$pos['nueva_contrasena'] = md5($pos['nueva_contrasena']);
}


if ($TIPO == 'configuracion') {
	if (md5($pos['contrasena']) != $usu[$_SESSION['id']]['contrasena']) {
		SendAlert::error(Language('incorrect-password', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
	} else {
		unset($pos['contrasena']);
	}

	if ($_POST['tipo'] == 'eliminar_cuenta') {
		if ($pos['confirmar'] != 'Si eliminar') {
			SendAlert::error(Language('confirm-deletion', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
		}

		unset($pos['confirmar']);
		$pos['fecha_eliminado'] = datetime();
	} else {
		$pos['fecha_modificado'] = datetime();
	}
}


if ($TIPO == 'iniciar') {
	if (!isset($id_usuario)) {
		SendAlert::error(Language('incorrect-user-or-password', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
	}
	$pos['fecha_inicio_sesion'] = datetime();
}

if ($TIPO == 'olvide_contrasena') {
	if (!isset($id_usuario)) {
		SendAlert::error(Language('incorrect-user-or-email', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
	}
	if ($pos["pin"] != $usu[$id_usuario]["pin"]) {
		SendAlert::error(Language('pin-incorrect', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
	}
}


#PROCESA ->>>>>>>>>>>>>>>

if ($TIPO == 'registrar') {
	if (!isset($usu)) {
		$usu_idr = 1;
	} else {
		foreach ($usu as $key => $value) {
			if (strtolower($pos['usuario']) == strtolower($value['usuario'])) {
				if ($value['estado'] == 'publico') {
					SendAlert::error(Language('user-already-in-use', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
					break;
				} else {
					SendAlert::error(Language('selected-user-suspended-or-deleted', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
					break;
				}
			}
			if ($pos['email'] == $value['email']) {
				if ($value['estado'] == 'publico') {
					SendAlert::error(Language('email-already-in-use', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
					break;
				} else {
					SendAlert::error(Language('selected-email-suspended-or-deleted', 'auth'), "{$Web['directorio']}auth/{$DIRECCION}", $pos);
					break;
				}
			}
		}
		$usu_idr = count($usu) + 1;
	}
}

if ($TIPO == 'registrar') {
	$pos['id'] = $usu_idr;
	$pos['estado'] = 'publico';
	$pos['rol'] = 'Usuario';
	$pos['fecha_registrado'] = datetime();
	unset($pos['contrasena_confirmar']);
	$pos['contrasena'] = md5($pos['contrasena']);
	$pos['pin'] = Daamper::$scripts->GenerarPin();
}


if ($TIPO == 'registrar') {
	Model::InsertUser($pos);
	Model::CreateEntry("p/" . $pos['usuario'], "../");
}

if ($TIPO == 'iniciar' || $TIPO == 'cambiar_contrasena' || $TIPO == 'configuracion') {
	if (!file_exists(Model::UserRoute(true))) { Model::Save(Model::UserRoute(true, false), []); }

	$leer = Model::User("extras") ?? [];
}

if (in_array($TIPO, ['iniciar', 'registrar'])) {
	$leer[($TIPO == "iniciar" ? $id_usuario : $pos['id'])]['fecha_inicio_sesion'] = datetime();
	Model::UpdateUser($leer, true);
}

if ($TIPO == 'cambiar_contrasena') {
	$leer[$_SESSION['id']]['contrasena'] = $pos['nueva_contrasena'];
	$leer[$_SESSION['id']]['fecha_contrasena_modificada'] = datetime();
}


if ($TIPO == 'configuracion') {
	if ($_POST['tipo'] == 'actualizar_datos_avatar') {
		$tipo_de_seccion = "auth";
		require __DIR__ . '/../components/upload-image.php';
	}
	$POS = [];
	if ($_POST['tipo'] == 'eliminar_cuenta') {
		foreach ($pos as $key => $value) {
			$POS['eliminacion'][$key] = $value;
		}
		$POS['estado'] = 'eliminado';
	} elseif ($_POST['tipo'] != "actualizar_datos_configuracion_pin") {
		foreach ($pos as $key => $value) {
			if (!isset($usu[$_SESSION["id"]][$key])) {
				$POS[$key] = $value;
			} else {
				if ($usu[$_SESSION["id"]][$key] != $value) {
					$POS[$key] = $value;
				}
			}
		}
	} else {
		$POS["pin"] = Daamper::$scripts->GenerarPin();
	}
	$leer = mergeLists(Model::User("extras"), [$_SESSION["id"] => $POS]);
}

if (in_array($TIPO, ['olvide_contrasena'])) {
	$POS = [];
	$POS['fechas'][datetime()] = "Forgot password";
	$POS['fecha_inicio_sesion'] = datetime();
	$leer = mergeLists(Model::User("extras"), [$id_usuario => $POS]);
}

if (in_array($TIPO, ['cambiar_contrasena', 'configuracion', 'olvide_contrasena'])) {
	Model::UpdateUser($leer, true);
}

if (!in_array($TIPO, ['cambiar_contrasena', 'configuracion'])) {
	$_SESSION['id'] = $TIPO == "registrar" ? $pos['id'] : $id_usuario;
	if($TIPO == "registrar"){
		$usu = Model::UserAll();
	}
	$_SESSION['rol'] = $usu[($TIPO == "registrar" ? $pos['id'] : $id_usuario)]['rol'];
}

# DIRECCIONES EXITO

if (in_array($TIPO, ['iniciar', 'registrar'])) {
	SendAlert::success(Language($TIPO == 'iniciar' ? 'welcome-back' : 'user-registered-success', 'auth'), "{$Web['directorio']}p/".($usu[($TIPO == 'iniciar' ? $id_usuario : $pos["id"])]['usuario'])."{$Web['phpex']}");
}

if ($TIPO == 'cambiar_contrasena') {
	if(isset($_SESSION['cambiar_contrasena'])){ unset($_SESSION['cambiar_contrasena']); }
	SendAlert::success(Language('password-changed-success', 'auth'), "{$Web['directorio']}p/{$usu[$_SESSION['id']]['usuario']}{$Web['phpex']}");
}
if ($TIPO == 'olvide_contrasena') {
	$_SESSION['cambiar_contrasena'] = true;
	SendAlert::success(Language('want-to-change-password', 'auth'), "{$Web['directorio']}p/{$usu[$id_usuario]['usuario']}{$Web['phpex']}");
}

if ($TIPO == 'configuracion') {
	SendAlert::success(Language('data-save'), "{$Web['directorio']}auth/{$DIRECCION}");
}
