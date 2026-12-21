<?php // It is part of https://github.com/armindeck/daamper

use Core\Render;

class Template {
	public function __construct(
		private array $template = [],
		private array $web = []
	){
		$this->web = $web;
	}
		
	private function getCommands(){ return readJson("config/template-commands") ?? []; }
	public function render(string $section = "", bool $show_view = false, bool $return_string = false): string {
		$template = $this->template;
		$r = "";
		// Encontrar el contenedor main
		if(!empty($template["cantidad_contenedores"])){
			for ($i = 1; $i <= ($template["cantidad_contenedores"] ?? 1); $i++){
				if (!empty($template["tipo_contenedor_{$i}"]) && $template["tipo_contenedor_{$i}"] == "main") {
					$main_encontrado = true;
				}
			}
		}

		// Si no se encuentra el contenedor main, mostrara la vista main
		if (empty($template["cantidad_contenedores"]) || isset($_GET["view"]) || !isset($main_encontrado)) {
			return view("main", ["Web" => $this->web], $return_string);
		}

		// Cargar todo el contenido
		for ($i = 1; $i <= ($template["cantidad_contenedores"] ?? 0); $i++){
			if (empty($section)) {
				$r .= $this->content($show_view, $i, $section, $return_string);
			} else {
				if (!empty($template["tipo_contenedor_{$i}"]) && $template["tipo_contenedor_{$i}"] == $section) {
					return $this->content($show_view, $i, $section, false);
				}
			}
		}
		return $r;
	}

	private function content(bool $show_view = false, int $parent, string $section = "", bool $return_string = false): string {
		$template = $this->template;
		$r = "";
		if(!empty($template["tipo_contenedor_{$parent}"]) && $template["tipo_contenedor_{$parent}"] == "main" && empty($template["mostrar_contenedor_{$parent}"])){
			$template["mostrar_contenedor_{$parent}"] = "on";
		}

		if (!empty($template["mostrar_contenedor_{$parent}"])){
			
			// Mostrar contenedor de apertura
			$r .= !empty($template["div_abrir_contenedor_{$parent}"]) ? $this->commands($template["div_abrir_contenedor_{$parent}"], $parent) : "";
			
			// Mostrar contenedor con elementos
			if (!empty($template["tipo_contenedor_{$parent}"]) && $template["tipo_contenedor_{$parent}"] == "main") {
				$r .= view("main", ["Web" => $this->web], $return_string);
			} elseif (!empty($section)) {
				if(!empty($template["tipo_contenedor_{$parent}"]) && $template["tipo_contenedor_{$parent}"] == $section){
					if ($show_view){ view($template["tipo_contenedor_{$parent}"], ["Web" => $this->web], $return_string); } else {
						$r .= $this->elements($parent);
					}
				}
			} else {
				if ($show_view){ view($template["tipo_contenedor_{$parent}"], ["Web" => $this->web], $return_string); } else {
					$r .= $this->elements($parent);
				}
			}

			// Mostrar contenedor de cierre
			$r .= !empty($template["div_cerrar_contenedor_{$parent}"]) ? $this->commands($template["div_cerrar_contenedor_{$parent}"], $parent) : "";
		}

		return $r;
	}

	private function elements(int $parent): string {
		$template = $this->template;
		$r = "";
		if(!empty($template["cantidad_elementos_contenedor_{$parent}"])) {
			for($i = 1; $i <= $template["cantidad_elementos_contenedor_{$parent}"]; $i++){
				if(!empty($template["mostrar_elemento_{$i}_contenedor_{$parent}"])) {
					
					// Mostrar estilos css
					$r .= !empty($template["estilos_campos_default_elemento_{$i}_contenedor_{$parent}"]) ?
						"<style type=\"text/css\">\n{$template["estilos_campos_default_elemento_{$i}_contenedor_{$parent}"]}\n</style>" : "";
					
					// Abrir etiqueta, por defecto <div>
					$r .= !empty($template["div_abrir_campos_default_elemento_{$i}_contenedor_{$parent}"]) &&
						empty($template["ocultar_etiquetas_contenedor_campos_default_elemento_{$i}_contenedor_{$parent}"]) ?
							$this->commands($template["div_abrir_campos_default_elemento_{$i}_contenedor_{$parent}"], $parent, $i)
						: (empty($template["ocultar_etiquetas_contenedor_campos_default_elemento_{$i}_contenedor_{$parent}"]) ?
							"<div>" : "");

					// Mostrar titulo y contenido
					foreach (["titulo", "contenido"] as $key => $value) {
						if(!empty($template["{$value}_campos_default_elemento_{$i}_contenedor_{$parent}"])){
							$r .= $value == "titulo" ? "<strong>" : "";
							$r .= $this->commands(
								$value == "titulo" ? (
									Language(
										str_replace(
											[" ", "_"],
											"-",
											strtolower(
												$template["{$value}_campos_default_elemento_{$i}_contenedor_{$parent}"]
											)
										)
									) ??
									$template["{$value}_campos_default_elemento_{$i}_contenedor_{$parent}"]
								) : $template["{$value}_campos_default_elemento_{$i}_contenedor_{$parent}"],
								$parent, $i);
							$r .= $value == "titulo" ? "</strong><hr>" : "";
						}
					}

					// Cerrar etiqueta, por defecto </div>
					$r .= !empty($template["div_cerrar_campos_default_elemento_{$i}_contenedor_{$parent}"]) &&
						empty($template["ocultar_etiquetas_contenedor_campos_default_elemento_{$i}_contenedor_{$parent}"]) ?
							$this->commands($template["div_cerrar_campos_default_elemento_{$i}_contenedor_{$parent}"], $parent, $i)
						: (empty($template["ocultar_etiquetas_contenedor_campos_default_elemento_{$i}_contenedor_{$parent}"]) ?
							"</div>" : "");
				}
			}
		}
		return $r;
	}

	public function commands(string $string, $contenedor, $elemento = 1, $render = new Render): string {
		$patron = '/\[(Form|View|Return)=([^>]+)(?:\s+(name|placeholder|required|value|type)="([^"]+)")*\]/';
	
		preg_match_all($patron, $string, $coincidencias);
		$datos = $string;
		#print_r($coincidencias[0]);
		foreach ($coincidencias[1] as $i => $cadena) {
			$comando = explode(' ', $cadena);
			$comando = $comando[0];
			$comando_valor = explode(' ', $coincidencias[2][$i]);
			$comando_valor = trim($comando_valor[0]);
				#echo "<strong><font color='yellow'>$comando: $comando_valor ~ ".strlen($comando_valor)."</font></strong><br>";
			$comando_elementos = trim(substr($coincidencias[2][$i], strpos($comando_valor, $coincidencias[2][$i]) + strlen($comando_valor)));
				#echo !empty($comando_elementos) ? "<font color='orangered'>$comando_elementos</font><br>" : "";
			
			$comando_atributos = [];
			if (!empty($comando_elementos)) {
				$atributos = explode(' ', $comando_elementos);
				foreach ($atributos as $atributo) {
					if (!empty($atributo)) {
						list($clave, $valor) = explode('=', $atributo);
						$comando_atributos[trim($clave)] = trim(trim($valor, '"'), "'");
					}
				}
			}
			
			$datos = str_ireplace("[$comando=$comando_valor". (!empty($comando_elementos) ? ' '.$comando_elementos : ""). "]", $this->commandsReplace($comando, $comando_valor, $comando_atributos, $contenedor, $elemento, $render), $datos);
		}
		
		return !empty($datos) ? $datos : $string;
	}

	private function commandsReplace(string $comando, string $comando_valor, array|string $comando_atributos, int $contenedor, int $elemento, $render): string {
		$commands = $this->getCommands();

		$search = !empty($commands[$comando][$comando_valor]) ? $commands[$comando][$comando_valor] : "";
		$type = !empty($search) ? explode(".", $search) : "";
		$valor = !empty($type[1]) && is_string($type[1]) ? $type[1] : $search;

		if(is_array($type) && in_array($type[0], ["form", "link"])){
			if (in_array($valor, ["input"])) {
				$comando_atributos["name"] = ($comando_atributos["name"] ?? "empty") . "_elemento_{$elemento}_contenedor_{$contenedor}";
			}
			
			if (in_array($valor, ["link", "input_modal", "input_modal_quantity", "link_new"])) {
				$comando_atributos["name"] = $comando_atributos["name"] ?? "empty";
			}

			if (in_array($valor, ["input", "link"])) {
				$comando_atributos["value"] = $this->web["template"]["scr"][$comando_atributos["name"]] ?? "";
			}
		}

		$copy = function($config) {
			$anio_published = !empty($config['page_published']) && $config['page_published'] != date("Y") ?
					$config['page_published'] . ' -' : "";

			return "&copy; {$anio_published} ". date("Y") . ' ' . ($config['page_name'] ?? "") . '.';
		};

		$iframe = function ($directorio, $comando_atributos) {
			$comando_atributos['get'] = isset($comando_atributos['get']) ? '?' . str_replace('~', '=', $comando_atributos['get']) : '';
				if (substr($comando_atributos['src'], 0, 4) != 'http') {
					$comando_atributos['src'] = $directorio . $comando_atributos['src'];
					if (!file_exists($comando_atributos['src'])) { return ""; }
				}
				return '<iframe style="width: 100%; height: '.($comando_atributos['height'] ?? '100%').';" src="'.$comando_atributos['src'].$comando_atributos['get'].'" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>';
		};

		if ($comando == 'View') {
			$r = "";
			if (file_exists($this->web["directorio"] . Daamper::viewsPath($comando_valor))) {
				$r .= view($comando_valor, ["Web" => $this->web], true);
			} else {
				return "no se encontro la vista <strong>$comando_valor</strong>.";
			}
			return $r . "<i hidden></i>";
		}

		if(is_array($type) && $type[0] == "link"){
			if($valor == "link" || $valor == "session" || $valor == "non_session" || $valor == "non_dashboard"){
				$link_extruct = EnlaceExtructura($this->web, ["template","scr"], ["name" => $comando_atributos["name"] ?? "", 'solo' => $comando_atributos['solo'] ?? "", 'class' => $comando_atributos['class'] ?? ""], isset($comando_atributos['contenedor']) ? $comando_atributos['contenedor'] : $contenedor, isset($comando_atributos['elemento']) ? $comando_atributos['elemento'] : $elemento);
			}
			if($valor == "link_new" || $valor == "link_new_session" || $valor == "link_new_non_session" || $valor == "link_new_non_dashboard"){
				$link_new = $render->linkRenderSearchAutomatic($comando_atributos["name"] ?? "", $this->web["template"]["scr"] ?? [], ["container" => $comando_atributos['contenedor'] ?? $contenedor, "element" => $comando_atributos['elemento'] ?? $elemento, "Template" => $this, "directory" => $this->web["directorio"], "unique" => $comando_atributos['unique'] ?? ""]);
			}
			if($valor == "link_new_all" || $valor == "link_new_all_session" || $valor == "link_new_all_non_session" || $valor == "link_new_all_non_dashboard"){
				$link_new_all = $render->linkRenderSearchAutomaticAll($comando_atributos["name"] ?? "", $this->web["template"]["scr"] ?? [], ["container" => $comando_atributos['contenedor'] ?? $contenedor, "element" => $comando_atributos['elemento'] ?? $elemento, "Template" => $this, "directory" => $this->web["directorio"], "unique" => $comando_atributos['unique'] ?? ""]);
			}
		}

		if(is_array($type) && $type[0] == "form"){
			if($valor == "input_modal"){
				$render_modalInputLinkSearchAutomatic = $render->modalInputLinkSearchAutomatic(null, $comando_atributos["name"] ?? "", $this->web["template"]["scr"] ?? [], ["container" => $contenedor, "element" => $elemento]);
			}
			if($valor == "input_modal_quantity"){
				$render_input_model_quantity = $render->modalInputLinkSearchAutomaticQuantity(null, $comando_atributos["name"] ?? "", $this->web["template"]["scr"] ?? [], ["container" => $contenedor, "element" => $elemento]);
			}
		}


		$noencontro = fn($comando) => "No se encontro el comando <strong>{$comando}</strong>.";
		
		return is_array($type) ? match ($type[0]) {
			"info"   => match ($valor) {
				"copyright_clasic"	=> Daamper::$projectInfo->render(),
				"copyright_classic"	=> Daamper::$projectInfo->render(),
				"developed_by"		=> Daamper::$projectInfo->developedBy(),
				default				=> Daamper::$projectInfo->$valor ?? $noencontro($search)
			},
			"config" 				=> $this->web["config"][$valor] ?? $noencontro($search),
			"other"					=> match ($valor) {
				"copy"				=> $copy($this->web["config"]),
				"directory"			=> $this->web["directorio"],
				"base_image"		=> "assets/img/",
				"directory_and_base_image"		=> $this->web["directorio"] . "assets/img/",
				"visits"			=> readJson("other/visits")["total"] ?? 0,
				"element_content"	=> "_elemento_{$elemento}_contenedor_{$contenedor}" ?? "",
				default				=> $noencontro($search)
			},
			"iframe" => match ($valor) {
				"iframe"			=> $iframe($this->web["directorio"], $comando_atributos),
				"dbproject_pages_version" => '<iframe frameborder="0" width="100%" style="min-height: 250px;" src="https://dbproject.rf.gd/main_external.php?tema='.($_SESSION['tmp']['color'] ?? $this->web["config"]["color"] ?? 'dark').'&cantidad=7&background=none&contenido=daamper-actualizaciones&font-size=14px&max-width=100%"></iframe>',
				default				=> $noencontro($search),
			},
			"link" => match ($valor) {
				"link"				=> $link_extruct ?? "",
				"session"			=> !empty($_SESSION["id"]) ? ($link_extruct ?? "") : "",
				"non_session"		=> empty($_SESSION["id"]) ? ($link_extruct ?? "") : "",
				"non_dashboard"		=> $this->web['ruta_completa'] != './admin.php' ? ($link_extruct ?? "") : "",
				"link_new"			=> $link_new ?? "",
				"link_new_session"			=> !empty($_SESSION["id"]) ? ($link_new ?? "") : "",
				"link_new_non_session"		=> empty($_SESSION["id"]) ? ($link_new ?? "") : "",
				"link_new_non_dashboard"	=> $this->web['ruta_completa'] != './admin.php' ? ($link_new ?? "") : "",
				"link_new_all"		=> $link_new_all ?? "",
				"link_new_all_session"			=> !empty($_SESSION["id"]) ? ($link_new_all ?? "") : "",
				"link_new_all_non_session"		=> empty($_SESSION["id"]) ? ($link_new_all ?? "") : "",
				"link_new_all_non_dashboard"	=> $this->web['ruta_completa'] != './admin.php' ? ($link_new_all ?? "") : "",
				default				=> $noencontro($search)
			},
			"form" => match ($valor) {
				"input"				=> pInput($comando_atributos),
				"link"				=> pInputEnlace($this->web, ["template","scr"], ["name" => $comando_atributos["name"]], $contenedor, $elemento),
				"input_modal"		=> $render_modalInputLinkSearchAutomatic ?? "",
				"input_modal_quantity"		=>  $render_input_model_quantity ?? "",
				default				=> $noencontro($search)
			},
			default					=> $noencontro($search)
		} : $search;
	}
}