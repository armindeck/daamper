<?php
/**************************************************************************/
/*  Licencia de Uso No Transferible - daamper                             */
/**************************************************************************/
/*  scripts.php                                                           */
/**************************************************************************/
/*                        This file is part of:                           */
/*                              daamper                                   */
/*                 https://github.com/armindeck/daamper                   */
/**************************************************************************/
/* Copyright (c) 2025 DBHS / daamper                                      */
/*                                                                        */
/* Se concede permiso, de forma gratuita, a cualquier persona para usar,  */
/* modificar y ejecutar el código fuente de este software, incluyendo su  */
/* uso en proyectos comerciales (como monetización por publicidad o       */
/* donaciones).                                                           */
/*                                                                        */
/* Restricciones estrictas:                                               */
/* - No está permitido vender, sublicenciar o distribuir el código        */
/*   fuente —total o parcialmente— con fines de lucro.                    */
/* - No está permitido convertir el código en privativo ni eliminar       */
/*   esta licencia.                                                       */
/* - No está permitido reclamar la autoría del código original.           */
/*                                                                        */
/* Uso permitido:                                                         */
/* - Se permite modificar y usar el código con fines personales,          */
/*   educativos y/o comerciales, siempre que no se venda.                 */
/* - Se permite usar este software como base para otros proyectos,        */
/*   siempre que esta licencia se mantenga.                               */
/*                                                                        */
/* El autor (DBHS / daamper) se reserva el derecho de modificar esta      */
/* licencia en futuras versiones del software.                            */
/*                                                                        */
/* EL SOFTWARE SE ENTREGA "TAL CUAL", SIN GARANTÍAS DE NINGÚN TIPO,       */
/* EXPRESAS O IMPLÍCITAS, INCLUYENDO, SIN LIMITACIÓN, GARANTÍAS DE        */
/* COMERCIABILIDAD, IDONEIDAD PARA UN PROPÓSITO PARTICULAR Y NO           */
/* INFRACCIÓN. EN NINGÚN CASO LOS AUTORES SERÁN RESPONSABLES POR          */
/* RECLAMACIONES, DAÑOS U OTRAS RESPONSABILIDADES, YA SEA EN UNA ACCIÓN   */
/* CONTRACTUAL, EXTRACONTRACTUAL O DE OTRO TIPO, DERIVADAS DE O EN        */
/* CONEXIÓN CON EL SOFTWARE, SU USO O OTRO TIPO DE MANEJO.                */
/**************************************************************************/

class Scripts
{
    public function Commands($string)
    {
        require __DIR__ . '/commands.php';
        return $string;
    }

    public function is_par_letras($numero){
        $letras = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "K", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"];
        //$letras = ['A','E','I','O','U'];
        return ($numero % 2 == 0) ? $letras[rand(0, count($letras)-1)] : $numero;
    }
    public function GenerarPin(array $cantidad = [4, 5, 7]){
        $numeros = '';
        foreach ($cantidad as $key => $valor) {
            $numeros .= $key >= 1 ? '-' : '';
            for($i=0; $i < $valor; $i++){
                $numeros .= $this->is_par_letras(rand(0,9));
            }
        }
        return $numeros;
    }
    function limpiarTextoPlano(string $string) {
        $string = trim($string);
        $string = strtolower($string);
        $string = preg_replace('/[^\p{L}\p{N}\s]/u', '', $string); // sin signos, emojis
        return preg_replace('/\s+/', ' ', $string);
    }
    public function SimpleToken(string $string){
        return md5('R+_'. $string . '-W');
    }
    public function GenerateToken(){
        return bin2hex(random_bytes(16));
    }
    public function hash(string $route, string $text = null, int $id_user = null){
        return md5($route . ($text != null ? "|" . $this->limpiarTextoPlano($text) : "") . ($id_user != null ? "|" . $id_user : ""));
    }
    
    public function optenerTemas(string $urlCss, bool $all = false) : array {
        $css = file_get_contents($urlCss);
        preg_match_all('/\[data-theme="([^"]+)"\]/', $css, $matches);

        if(!$all && !empty($matches)){
            $matches = $matches[1];
        }

        return $matches ?? [];
    }

    public function readDirectory(string $directory = "", array $list = ["files" => "php,js,json,css,html,png,jpg,jpeg,gif,ico,txt,md", "show" => "route|basename", "extension" => "true|true", "type" => false]): array {
        $dir = RAIZ . $directory;

        $show = $list["show"] ?? "route|basename"; // route|basename - route|route - basename|basename
        $extension = $list["extension"] ?? "true|true"; // true|true - false|false - true|false - false|true

        $files = glob("{$dir}*". (!empty($list["files"]) ? ".{{$list['files']}}" : ""), GLOB_BRACE);
	    sort($files, SORT_NATURAL | SORT_FLAG_CASE);

        $return = (array) [];

        foreach ($files as $file) {
            $is_dir = is_dir($file);
            $file = str_replace(RAIZ, "", $file);
            $file .= $is_dir ? "/" : "";
            $value = [];

            $type = $is_dir ? "folder" : pathinfo($file, PATHINFO_EXTENSION);

            switch ($show) {
                case 'route|basename': $value[0] = $file; $value[1] = basename($file); break;
                case 'route|route': $value[0] = $file; $value[1] = $file; break;
                case 'basename|basename': $value[0] = basename($file); $value[1] = basename($file); break;
                default: return ["Error: show incorrecto" => "Error: show incorrecto"]; break;
            }

            switch ($extension) {
                case 'false|false': $value[0] = substr($value[0], 0, strrpos($value[0], ".")); $value[1] = substr($value[1], 0, strrpos($value[1], ".")); break;
                case 'false|true': $value[0] = substr($value[0], 0, strrpos($value[0], ".")); break;
                case 'true|false': $value[1] = substr($value[1], 0, strrpos($value[1], ".")); break;
                case 'true|true': break;
                default: return ["Error: valor de mostrar extencion incorrecta" => "Error: valor de mostrar extencion incorrecta"]; break;
            }

            if(!empty($list["type"])){
                $return[$value[0]] = [0 => $value[1], "type" => $type];
            } else {
                $return[$value[0]] = $value[1];
            }
        }

        return $return;
    }

    public static function views(string $file = 'main', ...$Var) { global $Web;
        $file = $Web['directorio'] . self::viewsPath($file);
        if (!file_exists($file)) { die("El archivo {$file}, no existe!"); }
        require $file;
    }

    public static function view(string $file, array $data = []) : void {
        global $Web;
        $file = $Web['directorio'] . self::viewsPath($file);
        if (!file_exists($file)) { die("El archivo {$file}, no existe!"); }
        if (!empty($data)) {
            extract($data, EXTR_SKIP);
        }
        require $file;
    }

    // Paths
    public static function globalPath(string $file = "global"): string { return "app/global/{$file}.php"; }
    public static function contentPath(string $file = "content"): string { return "app/content/{$file}.php"; }
    public static function viewsPath(string $file = "layout"): string { return "app/views/{$file}-view.php"; }
    public static function cssPath(string $file = "styles"): string { return "assets/css/{$file}.css"; }
    public static function imgPath(string $file = ""): string { return "assets/img/{$file}"; }
}
Daamper::$scripts = new Scripts;

foreach (
    [
        'input',
        'function'
    ] as $key => $value
) {
    require_once __DIR__ . "/$value.php";
}
