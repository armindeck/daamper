<?php // It is part of https://github.com/armindeck/daamper

return [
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
	"page_favicon" => $Web["directorio"] . Daamper::imgPath('logo.png'),
	"page_keywords" => ($AX['meta_etiquetas'] ?? '') . ', '.(Config::$config["page_name"] ?? '').', '.str_replace(["https://", "http://"], "", Config::$config["page_link"] ?? '').', '.(Config::$config["page_link"] ?? ''),
	"page_css" => '<style type="text/css">' . "\n" . readFilePath('assets/css/global.css">') . "\n" . readFilePath('assets/css/'.($Web["config"]["theme"] ?? '').'">') . "\n</style>\n",
	"page_scripts" => !empty(Config::$scripts["enable"]) ? (Config::$scripts["content"] ?? "") . "\n" : "",
	"body_data_theme" => $_SESSION['tmp']['color'] ?? Config::$config["color"] ?? "dark",
	"render_main" => function () use ($Web) {
		$r = view('privado-error', ["Web" => $Web], true); // Pagina de error
		$template = new Template($Web["template"] ?? [], $Web);
		return $r . $template->render(return_string: true); // Cargar todas las vistas automaticamente
	},
	"post_title" => $AX["titulo"] ?? "",
	"post_fragment" => $AX["descripcion"] ?? "",
	"post_slug" => str_replace(".php", "", ($AX["ruta"] ?? "") . ($AX["archivo"] ?? "")),
	"post_thumbnail" => ImagenesACX($AX, false, ['miniatura', 'miniatura_url'])
];
