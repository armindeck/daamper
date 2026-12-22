<?php // It is part of https://github.com/armindeck/daamper

// ----- Juego -----
if ($ACR_FORM["creador"] == "Juego") {
  $AC_FORM_POST = ['directorio'=>'../'];
}

// ----- Anime Entrada -----
if ($ACR_FORM["creador"] == "anime_entrada") {
  $AC_FORM_POST = ['mostrar_en_index' => true, 'directorio'=>'../'];
}

// ----- Anime Mirando -----
if ($ACR_FORM["creador"] == "anime_mirando") {
  $Post['existe_el_archivo_creador']=false;
  if(!empty($ACR_FORMULARIO['pubo'])){
    $Post['existe_el_archivo_creador']=true;
  }
  if (empty($AC_FORMULARIO['referencia'])) {
    if(!$Post['existe_el_archivo_creador']){
      SendAlert::error(Language(['creator', 'please-select-a-reference'], 'dashboard'), "../admin.php?ap=creator&creador={$AC_FORMULARIO['creador']}");
    } else {
      SendAlert::error(Language(['creator', 'please-select-a-reference'], 'dashboard'), "../admin.php?ap=creator&creador={$ACR_FORMULARIO['creador']}&tipo={$ACR_FORMULARIO['pubo']}&archivo={$ACR_FORMULARIO['db_archivo']}");
    }
  }


  if(file_exists(RAIZ . 'database/post/'.$AC_FORMULARIO['referencia'])){
    $ACR = Model::Post($AC_FORMULARIO['referencia'])["ACR"];
    $AC = Model::Post($AC_FORMULARIO['referencia'])["AC"];
  } else {
    if(!$Post['existe_el_archivo_creador']){
      SendAlert::error(Language(['creator', 'reference-does-not-exist'], 'dashboard'), "../admin.php?ap=creator&creador={$AC_FORMULARIO['creador']}");
    } else {
      SendAlert::error(Language(['creator', 'reference-does-not-exist'], 'dashboard'), "../admin.php?ap=creator&creador={$ACR_FORMULARIO['creador']}&tipo={$ACR_FORMULARIO['pubo']}&archivo={$ACR_FORMULARIO['db_archivo']}");
    }
  }

  $AC_FORM_POST = [
    'mostrar_en_index'=>true,
    'directorio'=>'../',
    'ruta'=>'ver/',
    'archivo'=>str_replace('.php', '', Daamper::$scripts->quitarEPHP($AC['archivo'])).'-'.$AC_FORMULARIO['episodio'].'.php'
  ];

  // Se eliminan los datos cargados
  unset($AC); unset($ACR);
  unset($Post);
}