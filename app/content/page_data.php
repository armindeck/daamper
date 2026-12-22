<?php // It is part of https://github.com/armindeck/daamper

$page_data = [
	"page_init_copyright" => "<!-- daamper core v". Core::$version_state ." (Copyright © 2024 Armin Deck – Licencia de Uso No Transferible) – https://github.com/armindeck/daamper -->",
	"page_name" => Config::$config["page_name"] ?? Core::$project_name,
	"page_link" => Config::$config["page_link"] ?? Core::$project_link,
	"page_lang" => Config::$config["language"] ?? "es",
	"page_title" => ($AX['titulo'] ?? '') . " ~ " . (Config::$config["page_name"] ?? Core::$project_name),
	"page_route" => function() use ($Web, $AX): string {
		$ruta = (!empty(Config::$config["page_link"]) ? Config::$config["page_link"].'/' : '') . $Web["ruta"]; // Mostrar enlace o no y agregar la ruta
		$ruta = $AX['archivo'] == "index.php" ? str_replace('index.php', '', $ruta) : $ruta; // Quitar index.php o no
		$ruta = empty($Web['phpex']) ? str_replace('.php', '', $ruta) : $ruta; // Quitar .php o no
		return $ruta;
	},
	"page_favicon" => $Web["directorio"] . imgPath('favicon.png'),
	"page_keywords" => ($AX['meta_etiquetas'] ?? '') . ', '.(Config::$config["page_name"] ?? '').', '.str_replace(["https://", "http://"], "", Config::$config["page_link"] ?? '').', '.(Config::$config["page_link"] ?? ''),
	"page_css" => '<style type="text/css">' . "\n" . readFilePath('assets/css/global.css">') . "\n" . readFilePath('assets/css/'.($Web["config"]["theme"] ?? '').'">') . "\n</style>\n",
	"page_scripts" => !empty(Config::$scripts["enable"]) ? (Config::$scripts["content"] ?? "") . "\n" : "",
	"body_data_theme" => $_SESSION['tmp']['color'] ?? Config::$config["color"] ?? "dark",
	"render_main" => "",
	"post_title" => $AX["titulo"] ?? "",
	"post_fragment" => $AX["descripcion"] ?? "",
	"post_slug" => str_replace(".php", "", ($AX["ruta"] ?? "") . ($AX["archivo"] ?? "")),
	"post_thumbnail" => ImagenesACX($AX, false, ['miniatura', 'miniatura_url']),
	"post_content" => $AX["contenido"] ?? ""
];

$page_data["render_main"] = function () use ($Web, $AX, $page_data) {
	if(isset($AX['privado']) && !empty($AX['privado']) && !isset($Web['ruta_borrador']) ||
		$Web['ruta_completa'] == './error.php' && !isset($Web['ruta_borrador'])){
		echo commands(view('privado-error', ["Web" => $Web, "content" => $AX["contenido"]], true), $page_data); // Pagina de error
		exit;
	}
	return (new Template($Web["template"] ?? [], $Web))->render(return_string: true); // Cargar todas las vistas automaticamente
};

	return $page_data;