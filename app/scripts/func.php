<?php // It is part of https://github.com/armindeck/daamper

function pathInit(): string
{
  return __DIR__ . "/../..";
}

function pathInc(): string
{
  return pathInit() . "/app/";
}

function pathData(): string
{
  return pathInit() . "/database/";
}

function secureString(string $string): string
{
  return trim(htmlspecialchars($string));
}

function secureStringFile(string $string): string {
  $string = strtolower(secureString($string));
  $string = removeSymbolsNotSlashAndGuion($string);
  $string = slashToHyphenWithNoSpaces($string);
  $string = replaceAccents($string);
  $string = replaceEnye($string);
  return $string;
}

function filenameAccepted(string $string): string {
  $method = '---pu-nto---';
  $string = str_replace('.', $method, $string);
  $string = secureStringFile($string);
  return str_replace($method, '.', $string);
}

function stringConvertSymbols(string $string): string {
  return trim(convertSymbols($string));
}

function removeQuotationMarks(string $string): string {
  return $string = str_replace("'", '&#039;', $string);
}

function rmPHPextension(string $string): string {
  return str_replace(".php", "", $string);
}

function slashHyphen(string $string): string {
  $string = str_replace("/", "-", $string);
  return $string;
}

function slashToHyphenWithNoSpaces(string $string): string {
  $string = str_replace(["/", "\\", "-", "_"], " ", $string);
  $string = str_replace(" ", "-", $string);
  return $string;
}

function rmPhpAndJsonExtension(string $string): string {
  $string = str_replace(".php", "", $string);
  $string = str_replace(".json", "", $string);
  return $string;
}

function removeDotAndSlash(string $string): string {
  $string = str_replace('../', '', $string);
  return str_replace('./', '', $string);
}

function phpToJsonExtension(string $string): string {
  $string = str_replace(".php", ".json", $string);
  return $string;
}

function removeSymbols(string $string): string {
  return str_replace(["/", "-"], '', removeSymbolsNotSlashAndGuion($string));
};

function removeSymbolsNotSlashAndGuion(string $string): string {
  return str_replace([
    '☺', '☻', '♥', '♦', '♣', '♠', '•', '◘', '○', '◙',
    '♂', '♀', '♪', '♫', '☼', '►', '◄', '↕', '‼', '¶',
    '§', '▬', '↨', '↑', '↓', '→', '←', '∟', '↔', '▲',
    '▼', '!', '"', '#', '$', '%', '&', '(', ')', '*',
    '+', ',', ':', ';', '<', '=', '>', '?', '@', '[',
    ']', '^', '`', '{', '|', '}', '~', '⌂', 'ª', 'º',
    '¿', '®', '¬', '½', '¼', '¡', '«', '»', '░', '▒',
    '▓', '│', '┤', '©', '╣', '║', '╗', '╝', '¢', '¥',
    '┐', '└', '‼', '┴', '┬', '├', '─', '┼', '╚', '╔',
    '╩', '╦', '╠', '═', '╬', '¤', 'ð', '┘', '┌', '█',
    '▄', '¦', '▀', '¯', '´', '±', '³', '²', '¶', '§',
    '÷', '¸', '°', '¨', '·', '¹', '³', '²', '■', "'",
    '“', '”', '_'
  ], '', $string);
};

function convertSymbols(string $string): string {
  $string = str_replace('<', '&lt;', $string);
  $string = str_replace('>', '&gt;', $string);
  $string = str_replace('"', '&quot;', $string);
  $string = str_replace("'", '&#039;', $string);
  $string = str_replace('{', '&#123;', $string);
  $string = str_replace('}', '&#125;', $string);
  return $string;
}

function replaceAccents(string $string): string {
  foreach ([
    "á" => "a", "Á" => "A",
    "é" => "e", "É" => "E",
    "í" => "i", "Í" => "I",
    "ó" => "o", "Ó" => "O",
    "ú" => "u", "Ú" => "U",
  ] as $key => $value) {
    $string = str_replace($key, $value, $string);
  }
  return $string;
}

function replaceEnye(string $string): string {
  $string = str_replace('ñ', 'n', $string);
  $string = str_replace('Ñ', 'N', $string);
  return $string;
}

function jumpToBr (string $string): string {
  $string = preg_replace('/(\n{3,})/', "\n\n", $string);
  $string = str_replace("\n", "<br>", $string);
  $string = str_replace("<br>[/n]", '', $string);
  return $string;
}

function writeJson(string $file_path, array $data): bool
{
  $file_path = str_replace(["../", ".json"], "", $file_path);
  $file_path = pathData() . str_replace("./", "", $file_path) . ".json";
  $json_data = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  if ($json_data === false) {
    throw new \Exception("Failed to encode data to JSON.");
  }
  return file_put_contents($file_path, $json_data) !== false;
}

function readJson(string $file_path): array
{
  $file_path = str_replace(["../", ".json"], "", $file_path);
  $file_path = pathData() . str_replace("./", "", $file_path) . ".json";
  
  if (!file_exists($file_path)) {
    throw new \Exception("File not found: " . $file_path);
  }
  $content = file_get_contents($file_path);
  return json_decode($content, true) ?? [];
}

function writeFilePath(string $file_path, string $data): bool
{
  $file_path = str_replace("../", "", $file_path);
  $file_path = pathInit() . "/" . str_replace("./", "", $file_path);
  
  return file_put_contents($file_path, $data) ? true : false;
}

function readFilePath(string $file_path): string
{
  $file_path = str_replace("../", "", $file_path);
  $file_path = pathInit() . "/" . str_replace("./", "", $file_path);
  
  if (!file_exists($file_path)) {
    throw new \Exception("File not found: " . $file_path);
  }
  return file_get_contents($file_path) ?? "";
}

function year(): int
{
  return (int) date("Y");
}

function datetime(): string
{
  return date("Y-m-d H:i:s");
}

function view(string $file, array $data = [], ?bool $return = false) {
  $views_path = pathInc() . "views/{$file}-view.php";
  if (!file_exists($views_path)) { die("El archivo {$views_path}, no existe!"); }
  if (!empty($data)) {
    extract($data, EXTR_SKIP);
  }

  if($return){
    ob_start();
    require $views_path;
    return ob_get_clean();
  } else {
    require $views_path;
  }
}

function mergeLists(array $primary, array $secundary) {
  foreach ($secundary as $key => $value) {
    $primary[$key] = array_merge($primary[$key], $value);
  }
  return $primary;
}

function createFolders(string $ruta, bool $raiz = true)
{
  if ($ruta[-1] != '/') {
    $ruta .= '/';
  }
  $ruta = $raiz ? pathInit() . "/$ruta" : $ruta;
  if (!file_exists($ruta)) {
    if (mkdir($ruta, 0777, true));
  }
}

function createEntryClassic(string $route, string $directorio = "./"){
  $dir = pathInit() . "/";
  $directorios = dirname($route) . "/";
  $explode = explode("/", $route);
  if (in_array($explode[0], ["app", "database", "assets", "process"])){
    return;
  }
  if(isset($explode[1])){
    if($explode[0] . "/" . $explode[1] == "admin/process"){ die("noooo"); return; }
  }
  if (!file_exists($dir.$directorios)){
    createFolders($directorios);
  }
  $route = str_replace(".php", "", $route) . ".php";

  $guardar = '<?php # ' . datetime() . "\n";
  $guardar .= '$Web'." = ['directorio'=>'$directorio','ruta'=>'$route'];\n";
  $guardar .= "require_once ".'$Web'."['directorio'].'app/controller/controller.php';";
  return file_put_contents($dir.$route, $guardar);
}

function verify_captcha($captcha): bool {
	$h_captcha_response = $_POST["h-captcha-response"];

	return $captcha->checkCaptcha($h_captcha_response) ? true : false;
}

function commands(string $string, array $data): string {
  $st = $string;
  foreach ($data as $key => $value) {
    $st = str_replace("{{ $key }}", is_callable($value) ? $value() : $value, $st);
  }
  return $st;
}

function retrieveDataUsingDataTheme(string $urlCss, bool $all = false) : array {
  $css = file_get_contents($urlCss);
  preg_match_all('/\[data-theme="([^"]+)"\]/', $css, $matches);

  if(!$all && !empty($matches)){
    $matches = $matches[1];
  }

  return $matches ?? [];
}

// Paths
function globalPath(string $file = "global"): string { return "app/global/{$file}.php"; }
function contentPath(string $file = "content"): string { return "app/content/{$file}.php"; }
function viewsPath(string $file = "layout"): string { return "app/views/{$file}-view.php"; }
function cssPath(string $file = "styles"): string { return "assets/css/{$file}.css"; }
function imgPath(string $file = ""): string { return "assets/img/{$file}"; }
function dataPath(string $file = ""): string { return "database/{$file}"; }