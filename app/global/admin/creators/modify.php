<?php // It is part of https://github.com/armindeck/daamper

// ----- Normal -----
if ($ACR["creador"] == "normal") {
  $NewTitleLanguage = str_replace("/", "-", str_replace(".php", "", $AC['ruta'] . $AC['archivo']));
  if (in_array($NewTitleLanguage, Model::Read("creator/default")["titles"])) {
    $MOD = ['titulo'];
    if (strtolower($AC['titulo']) == 'undefined') {
      $AC['titulo'] = Language([$NewTitleLanguage, 'title'], 'posts') ?? $AC['titulo'];
    }
  }
  if ($AC["ruta"] == "p/") {
    $AC['titulo'] = Language(["p-profile", 'title'], 'posts') ?? $AC['titulo'];
  }
}

// ----- Anime Entrada -----
if ($ACR["creador"] == "anime_entrada") {
  $MOD = [
    'titulo_normal',
    'descripcion',
    'meta_descripcion',
    'meta_etiquetas',
    'comentar',
    'comentarios',
    'anuncio'
  ];
  $AC['titulo_normal'] = $AC['titulo'];
  $AC['descripcion'] = $AC['sinopsis'];
  $AC['meta_descripcion'] = $AC['sinopsis'];
  $AC['meta_etiquetas'] = Language(['creator', 'other', 'anime_entrada', 'tags'], 'dashboard', ['value' => $AC['titulo']]);
  $AC['comentar'] = 'on';
  $AC['comentarios'] = 'on';
  $AC['anuncio'] = '';
}

// ----- Anime Mirando -----
if ($ACR["creador"] == "anime_mirando") {
  $AC2 = $AC;
  $ACR2 = $ACR;
  if (!file_exists(RAIZ . 'database/post/' . $AC['referencia'])) {
    die(Language(['creator', 'reference-does-not-exist'], 'dashboard'));
  }

  $ACR = Model::Post($AC['referencia'])["ACR"];
  $AC = Model::Post($AC['referencia'])["AC"];

  require __DIR__ . '/anime_entrada.php'; // ---------------------
  $MOD = [
    'titulo',
    'descripcion',
    'meta_descripcion',
    'meta_etiquetas'
  ];

  foreach ($MOD as $key => $value) {
    $AC2[$value] = $AC[$value];
  }

  $AC2['ruta_referencia'] = $AC['ruta'];
  $AC2['archivo_referencia'] = $AC['archivo'];
  unset($AC);
  unset($ACR);

  $ACR = $ACR2;
  $AC = $AC2;
  unset($AC2);
  unset($ACR2);

  $AC['titulo_normal'] = $AC['titulo'];
  $AC['titulo'] = Language(['creator', 'other', 'anime_mirando', 'title'], 'dashboard', ['value' => $AC['titulo_normal'], 'episode' => $AC['episodio']]);
  $AC['descripcion'] = Language(['creator', 'other', 'anime_mirando', 'description'], 'dashboard', ['name' => $AC['titulo_normal'], 'episode' => $AC['episodio'], 'webname' => $Web['config']['page_name']]);
  $AC['meta_descripcion'] = $AC['descripcion'];
  $AC['meta_etiquetas'] = Language(['creator', 'other', 'anime_mirando', 'tags'], 'dashboard', ['name' => $AC['titulo_normal'], 'title' => $AC['titulo'], 'episode' => $AC['episodio']]);
  $AC['comentar'] = 'on';
  $AC['comentarios'] = 'on';
  $AC['anuncio'] = 'on';
}


// ----- Juego -----

if ($ACR["creador"] == "juego") {
  $MOD = ['titulo_normal', 'descripcion', 'meta_descripcion', 'meta_etiquetas', 'comentar', 'comentarios', 'anuncio', 'catalogo'];
  $AC['titulo_normal'] = $AC['titulo'];
  $AC['descripcion'] = $AC['sinopsis'];
  $AC['meta_descripcion'] = $AC['sinopsis'];
  require __DIR__ . '/../script/juego.php';
  $descarga_para = '';
  $descarga_para_solo = '';
  foreach ($lista_os  as $os) {
    $os_name = filenameAccepted($os);
    if (isset($AC["os_{$os_name}"]) && !empty($AC["os_{$os_name}"])) {
      $descarga_para .= Language(['creator', 'other', 'juego', 'title'], 'dashboard', ['name' => $AC['titulo'], 'os' => $os]) . ", ";
      $descarga_para_solo .= "$os - ";
    }
  }
  $descarga_para_solo = substr($descarga_para_solo, 0, strlen($descarga_para_solo) - 3);
  $AC['titulo'] = Language(['creator', 'other', 'juego', 'title'], 'dashboard', ['name' => $AC['titulo'], 'os' => $descarga_para_solo]);
  $AC['meta_etiquetas'] = $descarga_para . ($AC['otros_nombres'] ?? '') . ", " . $AC['titulo'];
  $AC['comentar'] = 'on';
  $AC['comentarios'] = 'on';
  $AC['anuncio'] = '';
  $AC['catalogo'] = 'Juego';
}
