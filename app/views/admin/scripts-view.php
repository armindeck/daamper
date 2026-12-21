<?php // It is part of https://github.com/armindeck/daamper

$data = Config::$scripts;
$formScripts = function ($section, $data, $input, $render) use ($Web) {
	$content = "<div class=\"flex flex-column gap-12 flex-1\">";
	$content .= $input->Textarea([
		"title" => Language("scripts") ?? Language("scripts"),
		"placeholder" => Language("scripts-for-google-analytics-google-fonts-google-adsense") . ", " . Language("font-awesome-scripts") . ", " . Language("use-freely"),
		"name" => "content",
		"value" => $data["content"],
		"rows" => 25
	]);

	$content .= $input->Select([
		"title" => Language("show-or-hide") ?? "show or hide",
		"name" => "enable",
		"selected" => !empty($data["enable"]) ? 1 : 0,
		"option" => [
			"" => Language("hide"),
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
		"title" => "javascript-scripts",
		"checked" => true,
		"content" => $content
	]);
};
?>
<form method="post" action="process/admin.php">
	<?= $formScripts("scripts", $data, $input, $render) ?>
</form>
