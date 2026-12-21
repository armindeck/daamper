<?php // It is part of https://github.com/armindeck/daamper

$data = Model::Config();
$formAds = function ($section, $allData, $input, $render) use ($Web) {
	$data = $allData[$section] ?? [];
	
	// Files accept
	$support = Config::$default["admin"]["upload-image"]["support"] ?? [];
	$accept  = implode(",", $support); // Array to string
	$accept  = str_replace("image/", "", $accept); // Replace

	// Search images
	$images = Daamper::$scripts->readDirectory("assets/img/", ["files" => $accept ?? "", "show" => "route|basename", "extension" => "true|true"]);

	$content = "<div class=\"flex flex-column gap-4 flex-1\">";

	// Textarea moving message
	$content .= $input->textarea([
		"title" => Language("moving-message"),
		"placeholder" => Language("moving-message"),
		"name" => "anuncio_mensaje_movimiento_texto",
		"value" => $data['anuncio_mensaje_movimiento_texto'] ?? "",
		"rows" => 4
	]);

	// Input link
	$content .= $input->Text([
		"title" => Language("link"),
		"placeholder" => "https://.com",
		"name" => "enlace_anuncio_mensaje_movimiento",
		"value" => $data["enlace_anuncio_mensaje_movimiento"] ?? "",
		"type" => "url",
	]);

	// Show or hidden
	$content .= $input->Select([
		"title" => Language("show-or-hide"),
		"name" => "mostrar_anuncio_mensaje_movimiento",
		"selected" => !empty($data["mostrar_anuncio_mensaje_movimiento"]) ? 1 : 0,
		"option" => [
			"" => Language("hidden"),
			1 => Language("show"),
		],
	]);

	$content .= "<hr>";

	// Banner
	$content .= "<strong>" . Language("banner") . "</strong>";

	// Select image
	$content .= $input->Select([
		"title" => Language("banner"),
		"name" => "imagen_anuncio_mini_banner",
		"selected" => $data["imagen_anuncio_mini_banner"] ?? "",
		"option" => $images ?? [],
	]);

	// Input link
	$content .= $input->Text([
		"title" => Language("link"),
		"placeholder" => "https://.com",
		"name" => "enlace_anuncio_mini_banner",
		"value" => $data["enlace_anuncio_mini_banner"] ?? "",
		"type" => "url",
	]);

	// Show or hidden
	$content .= $input->Select([
		"title" => Language("show-or-hide"),
		"name" => "mostrar_anuncio_mini_banner",
		"selected" => !empty($data["mostrar_anuncio_mini_banner"]) ? 1 : 0,
		"option" => [
			"" => Language("hidden"),
			1 => Language("show"),
		],
	]);

	$content .= "<hr>";

	// Thumbnail
	$content .= "<strong>" . Language("thumbnail") . "</strong>";

	// Select image
	$content .= $input->Select([
		"title" => Language("banner"),
		"name" => "imagen_anuncio_miniatura_article",
		"selected" => $data["imagen_anuncio_miniatura_article"] ?? "",
		"option" => $images ?? [],
	]);

	// Input link
	$content .= $input->Text([
		"title" => Language("link"),
		"placeholder" => "https://.com",
		"name" => "enlace_anuncio_miniatura_article",
		"value" => $data["enlace_anuncio_miniatura_article"] ?? "",
		"type" => "url",
	]);

	// Show or hidden
	$content .= $input->Select([
		"title" => Language("show-or-hide"),
		"name" => "mostrar_anuncio_miniatura_article",
		"selected" => !empty($data["mostrar_anuncio_miniatura_article"]) ? 1 : 0,
		"option" => [
			"" => Language("hidden"),
			1 => Language("show"),
		],
	]);

	// Input submit
	$content .= $input->submit([
		"class" => "boton",
		"name" => "procesa_" . $section,
		"value" => Language("update"),
	]);

	$content .= "</div>";

	// Print
	return $render->dropdown([
		"id" => "form-config",
		"title" => $section,
		"checked" => true,
		"content" => $content
	]);
};
?>
<form method="post" action="process/admin.php">
	<?= $formAds("ads", $data, $input, $render) ?>
</form>
