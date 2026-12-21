<?php # 21/06/2024 ~ 10:39pm ~ Create file

/**************************************************************************/
/*  Licencia de Uso No Transferible - daamper                             */
/**************************************************************************/
/*  controller.php                                                        */
/**************************************************************************/
/*                        This file is part of:                           */
/*                              daamper                                   */
/*                 https://github.com/armindeck/daamper                   */
/**************************************************************************/
/* Copyright (c) 2025 DBHS / daamper                                      */
/*                                                                        */
/* Se concede permiso, de forma gratuita, a cualquier persona para usar,  */
/* modificar y ejecutar el código fuente de este software, incluyendo su  */
/* uso en proyectos comerciales (como monetización por publicidad o       */
/* donaciones).                                                           */
/*                                                                        */
/* Restricciones estrictas:                                               */
/* - No está permitido vender, sublicenciar o distribuir el código        */
/*   fuente —total o parcialmente— con fines de lucro.                    */
/* - No está permitido convertir el código en privativo ni eliminar       */
/*   esta licencia.                                                       */
/* - No está permitido reclamar la autoría del código original.           */
/*                                                                        */
/* Uso permitido:                                                         */
/* - Se permite modificar y usar el código con fines personales,          */
/*   educativos y/o comerciales, siempre que no se venda.                 */
/* - Se permite usar este software como base para otros proyectos,        */
/*   siempre que esta licencia se mantenga.                               */
/*                                                                        */
/* El autor (DBHS / daamper) se reserva el derecho de modificar esta      */
/* licencia en futuras versiones del software.                            */
/*                                                                        */
/* EL SOFTWARE SE ENTREGA "TAL CUAL", SIN GARANTÍAS DE NINGÚN TIPO,       */
/* EXPRESAS O IMPLÍCITAS, INCLUYENDO, SIN LIMITACIÓN, GARANTÍAS DE        */
/* COMERCIABILIDAD, IDONEIDAD PARA UN PROPÓSITO PARTICULAR Y NO           */
/* INFRACCIÓN. EN NINGÚN CASO LOS AUTORES SERÁN RESPONSABLES POR          */
/* RECLAMACIONES, DAÑOS U OTRAS RESPONSABILIDADES, YA SEA EN UNA ACCIÓN   */
/* CONTRACTUAL, EXTRACONTRACTUAL O DE OTRO TIPO, DERIVADAS DE O EN        */
/* CONEXIÓN CON EL SOFTWARE, SU USO O OTRO TIPO DE MANEJO.                */
/**************************************************************************/

// Inicia la sesión con configuraciones de seguridad
session_start([
  "cookie_secure" => true, // Solo HTTPS
  "cookie_httponly" => true, // No accesible desde JS
  "cookie_samesite" => "lax", // Protección CSRF
  "use_strict_mode" => true // Evita session fixation
]);

require_once __DIR__.'/../scripts/func.php';

// Crea las carpetas necesarias si no existen
foreach (["template", "post/entries", "user", "draft", "other"] as $value) {
  createFolders("database/$value/");
}

require_once __DIR__.'/../core/Core.php';
require_once __DIR__.'/../core/Config.php';
require_once __DIR__.'/../core/SendAlert.php';

// Inicializa el núcleo del sistema, licencia y registro de cambios
Core::init(
  core: readJson("config/core"),
  license: readFilePath("LICENSE.txt"),
  changelog: readFilePath("CHANGELOG.md"),
  info: readJson("config/info")
);

// Inicializa la configuración
Config::init(
  config: readJson("config/config"),
  admin: readJson("config/admin"),
  language: readJson("config/language"),
  default: readJson("config/default"),
  commands: readJson("config/commands"),
  timezone: readJson("config/timezone"),
  template_commands: readJson("config/template-commands")
);

// Inicializa la clase SendAlert con los tipos de alertas definidos en la configuración
SendAlert::init(Config::$default["other"]["alert-types"] ?? []);

// Establece la zona horaria predeterminada según la configuración
date_default_timezone_set(Config::$config["timezone"] ?? "");

require_once __DIR__.'/daamper.php';
//require_once __DIR__.'/../core/Local.php';
require_once __DIR__.'/../core/Template.php';
require_once __DIR__.'/../core/Render.php';
require_once __DIR__.'/../helper/Form.php';
require_once __DIR__.'/../scripts/scripts.php';
require_once __DIR__.'/../model/Model.php';
require_once __DIR__.'/normalize-web.php';
require_once __DIR__.'/../core/Captcha.php';
require_once __DIR__.'/../global/global.php';

if (!isset($PROCESS_ADMIN)) {
	require_once RAIZ . Daamper::contentPath();
	echo commands(view("layout", return: true), $page_data);
  unset($_SESSION["sendAlert"]);
}