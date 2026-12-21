<?php // It is part of https://github.com/armindeck/daamper ?>

<div class="flex flex-column gap-12">
<?php foreach (['about', 'core', 'license', 'social-networks', 'changelog'] as $opcion):
	$content = "";

	if($opcion == "about"){ $content = "<small style=\"line-height: 22px;\">" .(Language(['info', 'about'], 'dashboard')) . "</small>"; }

	if($opcion == "license"){
		$content = "<p class=\"t-small\" style=\"line-height: 22px;\">" . nl2br(htmlspecialchars(file_exists(RAIZ . "LICENSE.txt") ? file_get_contents(RAIZ . "LICENSE.txt") : (Language("license-extra", "core")))) . "</p>";
	}

	if ($opcion == 'core') {
		$string_show = fn($core, $value, $link = false) => "<a " . ($link ? "href=\"$link\" target=\"_blank\"" : "") . " class=\"boton-3\"><div class=\"flex flex-between t-small\"><span>" . (Language($core)) . ":</span> <span>$value</span></div></a>";
		$content .= $string_show("creator", Core::$creator_name, Core::$creator_link);
		$content .= $string_show("name", Core::$project_name, Core::$project_link);
		$content .= $string_show("version", Core::$version_state);
		$content .= $string_show("date", Core::$created . " ~ " . Core::$updated);
	}

	if ($opcion == 'social-networks') {
		foreach (Core::$info['social-networks'] as $red => $valor) {
			$content .= "<a class=\"boton-3 flex flex-between t-small\" href=\"{$valor["link"]}\" target=\"_blank\"><span>{$red}:</span> <span>{$valor['name']}</span></a>";
		}
	}

	if ($opcion == 'changelog') {
		$content .= "<style type='text/css'>ul, ol { margin-left: 20px; }</style>";
		$content .= Michelf\MarkdownExtra::defaultTransform(readFilePath("CHANGELOG.md"));
	}

	echo $render->dropdown([
		"id" => "info-container-{$opcion}",
		"title" => $opcion,
		"checked" => true,
		"content" => "<nav class=\"flex flex-column\">". ($content ?? "") ."</nav>"
	]);
endforeach; ?>

<p class="mr-y-16 t-center"><small class="t-center" style="margin-top: 15px;">&copy; <?= substr(Core::$created, 0, 4) ?> - <?= year() ?> <?= Core::$creator_name ?></small></p>
</div>