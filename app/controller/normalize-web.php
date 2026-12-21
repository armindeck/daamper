<?php // It is part of https://github.com/armindeck/daamper

$Web['ruta_completa'] = $Web['directorio'].$Web['ruta'];
$Web["config"] = Config::$config ?? [];
$Web["config"]["page_name"] = $Web["config"]["nombre_web"] ?? $Web["config"]["page_name"] ?? "";
$Web["ads"] = Config::$ads ?? [];
$Web["scripts"] = Config::$scripts ?? [];
$Web["template"] = readJson("template/template") ?? [];
if(empty($Web['template']['cargar_scripts'])){
  unset($Web['template']['scr']);
}

$Web["config"]["theme"] = $Web["config"]["theme"] ?? "daamper.css";
$Web["config"]["color"] = $Web["config"]["color"] ?? "dark";

$Web["config"]["php"] = !empty($Web["config"]["php"]) ? ".php" : "";
$Web['phpex'] = $Web["config"]["php"];

// Deprecated
if(
	!isset($Web['template']['scr']) &&
	file_exists(RAIZ . 'database/template/scr-template.json') &&
	isset($Web['template']['cargar_scripts']) && !empty($Web['template']['cargar_scripts'])
	){
	if(isset($Web['template']['cargar_scripts_errores']) &&
		empty($Web['template']['cargar_scripts_errores']) or
		!isset($Web['template']['cargar_scripts_errores'])){
		$Web['template']['scr'] = readJson('template/scr-template') ?? [];
	}
}