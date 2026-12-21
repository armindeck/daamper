<?php // It is part of https://github.com/armindeck/daamper

if(isset($_POST["save_tiny"])){
	$id_template = $_POST["id_template"] ?? "";
	$content = $_POST["content"] ?? "";
	echo "<pre>";
	echo secureString($id_template);
	echo(secureString($content));
	echo "</pre>";
	die();
}

$cantidad_contenedores = secureString($_POST['cantidad_contenedores']);
$cargar_scripts = secureString($_POST['cargar_scripts']);
$archivo_plantilla = isset($_POST['archivo_plantilla']) && !empty($_POST['archivo_plantilla']) ? filenameAccepted(str_replace(['.php', '.json'], '', $_POST['archivo_plantilla']) . '.json') : false;

$_POST['cargar_scripts_errores'] = '';

$pos['archivo_plantilla'] = $archivo_plantilla;
$pos['cantidad_contenedores'] = $cantidad_contenedores;
$pos['cargar_scripts'] = $cargar_scripts;
$pos['cargar_scripts_errores'] = $_POST['cargar_scripts_errores'];

$lista_contenedores = []; $lista_contenedores_elementos = [];
$lista_enteros = []; $lista_post_oficial = ['procesa_plantilla', 'procesa_template', 'cargar_scripts', 'archivo_plantilla', 'cantidad_contenedores'];

for ($i = 1; $i <= $cantidad_contenedores; $i++){
	$lista_contenedores[$i]=[
		'mostrar_contenedor_'.$i,
		'tipo_contenedor_'.$i,
		'cantidad_elementos_contenedor_'.$i,
		'nombre_contenedor_'.$i,
		'div_abrir_contenedor_'.$i,
		'div_cerrar_contenedor_'.$i,
		"mostrar_campos_para_los_elementos_contenedor_{$i}"
	];

	foreach ($lista_contenedores[$i] as $key => $value) {
		$lista_post_oficial[] = $value;
		if($value == 'mostrar_contenedor_'.$i){
			$lista_enteros[$i]='mostrar_contenedor_'.$i;
		}
		if($value == "mostrar_campos_para_los_elementos_contenedor_{$i}"){
			$_POST[$value] = implode(",", $_POST["mostrar_campos_para_los_elementos_contenedor_{$i}"] ?? []);
		}
		$pos[$value] = isset($_POST[$value]) ? removeQuotationMarks($_POST[$value]) : '';
	}

	for ($ii=1; $ii<=$pos['cantidad_elementos_contenedor_'.$i]; $ii++){
		$lista_contenedores_elementos[$i]=[
			'mostrar_elemento_'.$ii.'_contenedor_'.$i,
			"nombre_elemento_{$ii}_contenedor_{$i}",
			'titulo_campos_default_elemento_'.$ii.'_contenedor_'.$i,
			'contenido_campos_default_elemento_'.$ii.'_contenedor_'.$i,
			'div_abrir_campos_default_elemento_'.$ii.'_contenedor_'.$i,
			'div_cerrar_campos_default_elemento_'.$ii.'_contenedor_'.$i,
			'ocultar_etiquetas_contenedor_campos_default_elemento_'.$ii.'_contenedor_'.$i,
			'estilos_campos_default_elemento_'.$ii.'_contenedor_'.$i,
			'comandos_campos_default_elemento_'.$ii.'_contenedor_'.$i,
			"mostrar_campos_para_el_elemento_{$ii}_contenedor_{$i}"
		];
		foreach ($lista_contenedores_elementos[$i] as $key => $value) {
			$lista_post_oficial[] = $value;
			if($value == "mostrar_campos_para_el_elemento_{$ii}_contenedor_{$i}"){
				$vv = implode(",", $_POST["mostrar_campos_para_el_elemento_{$ii}_contenedor_{$i}"] ?? []);
				if($vv != $pos["mostrar_campos_para_los_elementos_contenedor_{$i}"]){
					$_POST[$value] = $vv;
					$pos[$value] = isset($_POST[$value]) ? removeQuotationMarks($_POST[$value]) : '';
				}
			} else {
				$pos[$value] = isset($_POST[$value]) ? removeQuotationMarks($_POST[$value]) : '';
			}
		}
	}	

}

$post = [];
foreach ($pos as $key => $value) {
	if (!empty($value)){ $post[$key] = $value; }
}

# CONVERTIR PLANTILLAS Y TRANSFERIRLAS A DATABASE/PLANTILLA/
if(file_exists("../app/plantilla/plantillas/")){
	$files_conver = glob(__DIR__."/plantillas/*", GLOB_BRACE);
	foreach ($files_conver as $key => $value) {
		Model::Save("template/" . basename($value), require $value);
	}
}

$template_data = $post;

$post = null; $pos = null;

if(!empty($cargar_scripts)){
	$post = [];
    foreach ($_POST as $key => $value) {
	    if (!empty($value) && !in_array($key, $lista_post_oficial)) {
		    $post[secureString($key)] = trim(removeQuotationMarks($value));
	    }
    }
    $template_data["scr"] = $post;
}

Model::Save("template/template", $template_data);
if ($archivo_plantilla) {
  Model::Save("template/$archivo_plantilla", $template_data);
}

SendAlert::success(Language('data-save'), $Web['directorio']."admin.php?ap=template");