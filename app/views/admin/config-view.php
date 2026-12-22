<?php // It is part of https://github.com/armindeck/daamper

$data = Config::all();
$formConfig = function ($section, $allData, $input, $render) use ($Web) {
	$data = $allData[$section] ?? [];
	$languages = Config::$language['global']['languages-options'][(isset($_SESSION['tmp']['language']) ? $_SESSION['tmp']['language'] : Config::$config['language'])] ?? [];
	$timezones = Config::$timezone ?? [];
	// Convert timezones to associative array with key => value (value and value)
	$timezones = !empty($timezones) ? array_combine(array_values($timezones), array_values($timezones)) : [];

	// Get templates
	$glob_templates_files = glob("{$Web['directorio']}assets/css/*.css");
	$glob_templates = [];
	foreach ($glob_templates_files as $template) {
		$base = basename($template); // with extension
		echo $base;
		if($base != "global.css"){
			$glob_templates[$base] = trim($base, ".css");
		}
	}

	// Get colors
	$colors_search = retrieveDataUsingDataTheme("{$Web['directorio']}assets/css/{$data["theme"]}");
	$colors = [];
	foreach ($colors_search as $color) {
		$base = basename($color); // with extension
		$colors[$base] = $base;
	}

	$content = "<div class=\"flex flex-column gap-10 flex-1\">";

	// Input page name
	$content .= $input->labelText([
		"label_content" => Language("page-name"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("page-name"),
		"placeholder" => Language("page-name"),
		"name" => "page_name",
		"value" => $data['page_name'] ?? "",
	]);

	// Input page link
	$content .= $input->labelText([
		"label_content" => Language("page-link"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("page-link"),
		"placeholder" => Language("page-link"),
		"name" => "page_link",
		"type" => "url",
		"value" => $data['page_link'] ?? ""
	]);

	// Input selected timezone
	$content .= $input->labelSelect([
		"label_content" => Language("time-zone"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("time-zone"),
		"name" => "timezone",
		"selected" => $data['timezone'] ?? "",
		"option" => $timezones ?? [],
	]);

	// Input year of page publication
	$content .= $input->labelText([
		"label_content" => Language("year-of-page-publication"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("year-of-page-publication"),
		"placeholder" => Language("year-of-page-publication"),
		"name" => "page_published",
		"type" => "number",
		"min" => 1969,
		"value" => $data['page_published'] ?? ""
	]);

	// Input selected language
	$content .= $input->labelSelect([
		"label_content" => Language("language"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("language"),
		"name" => "language",
		"selected" => $data['language'] ?? "",
		"option" => $languages ?? [],
	]);

	// Input selected template
	$content .= $input->labelSelect([
		"label_content" => Language("theme"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("theme"),
		"name" => "theme",
		"selected" => $data['theme'] ?? "",
		"option" => $glob_templates ?? [],
	]);

	// Input selected color
	$content .= $input->labelSelect([
		"label_content" => Language("default-color"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("default-color"),
		"name" => "color",
		"selected" => $data['color'] ?? "",
		"option" => $colors ?? [],
	]);
	
	// Input captcha key public
	$content .= $input->labelText([
		"label_content" => Language("captcha-key-public"),
		"label_class" => "flex flex-column gap-10",
		"title" => Language("captcha-key-public"),
		"placeholder" => Language("captcha-key-public"),
		"name" => "captcha_public",
		"value" => $data['captcha_public'] ?? "",
	]);
	
	// Input captcha key private
	$showCaptchaKey = htmlspecialchars(Language("show"), ENT_QUOTES, "UTF-8");
	$hideCaptchaKey = htmlspecialchars(Language("hide"), ENT_QUOTES, "UTF-8");
	$content .= '<div class="flex flex-between gap-4" style="align-items: end;">';
	$content .= $input->labelText([
		"label_content" => Language("captcha-key-private"),
		"label_class" => "flex flex-column gap-10 flex-1",
		"label_style" => "width: 100%;",
		"title" => Language("captcha-key-private"),
		"placeholder" => Language("captcha-key-private"),
		"name" => "captcha_private",
		"id" => "captcha_private",
		"label_for" => "captcha_private",
		"value" => $data['captcha_private'] ?? "",
		"type" => "password"
	]);
	$content .= '<button type="button" class="boton-2" id="toggle-captcha-private" aria-controls="captcha_private" aria-pressed="false" data-show-label="' . $showCaptchaKey . '" data-hide-label="' . $hideCaptchaKey . '">' . $showCaptchaKey . '</button>';
	$content .= "</div>";

	$content .= "<hr>";

	// Input enable php extension
	$content .= $input->labelSelect([
		"label_content" => Language("use-internal-php-extension"),
		"label_class" => "flex flex-between items-center flex-column-mobil",
		"title" => Language("use-internal-php-extension"),
		"name" => "php",
		"type" => "checkbox",
		"selected" => !empty($data['php']) ? true : false,
		"option" => [
			"" => Language("no"),
			1 => Language("yes"),
		],
	]);

	// Input show errors
	$content .= $input->labelSelect([
		"label_content" => Language("show-errors"),
		"label_class" => "flex flex-between items-center flex-column-mobil",
		"title" => Language("show-errors"),
		"name" => "errores",
		"type" => "checkbox",
		"selected" => !empty($data['errores']) ? true : false,
		"option" => [
			"" => Language("no"),
			1 => Language("yes"),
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
		"title" => "settings",
		"checked" => true,
		"content" => $content
	]);
};

$formHtaccess = function ($section, $allData, $input, $render) {
	$data = $allData[$section] ?? [];
	$lista_errores = [
		400 => "bad-request",
		401 => "unauthorized",
		403 => "forbidden",
		404 => "not-found",
		500 => "internal-server-error",
		503 => "service-unavailable"
	];

	$enable_list = ['todo_https' => 'ssl-https', 'errores' => 'errors'];

	$content = "<div class=\"flex flex-column gap-10 flex-1\">";

	foreach ($lista_errores as $key => $value) {
		// Input links
		$content .= $input->labelText([
			"label_content" => $key . " - " . Language($value),
			"label_class" => "flex flex-column gap-10",
			"title" => Language($value),
			"placeholder" => "https://.com/{$key}",
			"name" => "error_{$key}",
			"value" => $data["error_{$key}"] ?? "",
			"required" => true,
			"type" => "text"
		]);
	}

	$content .= "<hr>";

	foreach ($enable_list as $key => $value) {
		// Input enable
		$content .= $input->labelSelect([
			"label_content" => Language($value),
			"label_class" => "flex flex-between items-center flex-column-mobil",
			"title" => Language($value),
			"name" => $key,
			"selected" => !empty($data[$key]) ? true : false,
			"option" => [
				"" => Language("no"),
				1 => Language("yes"),
			],
		]);
	}

	$content .= "<hr>";

	// Input submit
	$content .= $input->submit([
		"class" => "boton",
		"name" => "procesa_" . $section,
		"value" => Language("update"),
	]);
    
	$content .= "</div>";

	// Print
	return $render->dropdown([
		"id" => "form-htaccess",
		"title" => "htaccess",
		"checked" => false,
		"content" => $content
	]);
};
?>

<form method="post" action="process/admin.php">
	<?= $formConfig("config", $data, $input, $render) ?>
</form>
<form method="post" action="process/admin.php">
	<?= $formHtaccess("htaccess", $data, $input, $render) ?>
</form>
<script>
document.getElementById("toggle-captcha-private").addEventListener("click", function () {
	const input = document.getElementById(this.getAttribute("aria-controls"));
	const showing = input.type === "password";
	input.type = showing ? "text" : "password";
	this.textContent = showing ? this.dataset.hideLabel : this.dataset.showLabel;
	this.setAttribute("aria-pressed", showing ? "true" : "false");
});
</script>
