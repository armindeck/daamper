<?php // It is part of https://github.com/armindeck/daamper

$Web['directorio'] = '../'; $Web['ruta'] = 'process/comment.php';
require_once $Web['directorio'].'app/controller/admin.php';

$TIPO = isset($_POST['comentar']) && !empty($_POST['comentar']) ? 'comentar' : (isset($_POST['responder']) && !empty($_POST['responder']) ? 'responder' : '');

$get['ruta'] = !isset($_GET['ruta']) || empty($_GET['ruta']);

if (empty($TIPO) || $get['ruta']) {
    header("Location: {$Web['directorio']}error{$Web['phpex']}?e=".Language("incorrect-data", "alert"));
}

# RUTA
if (Daamper::$scripts->SimpleToken($_GET['ruta']) !== $_POST['token']) {
    header("Location: {$Web['directorio']}error{$Web['phpex']}?e=".Language("do-not-modify-hidden-fields", "alert"));
}

$get['ruta'] = secureString($_GET['ruta']);
$get['ruta_php'] = $Web['directorio'] . str_replace('.php', '', $get['ruta']) . $Web['phpex'];
if (isset($_GET['sub-ruta']) && $_GET['sub-ruta'] == 'admin-comments') {
    $get['ruta_php'] = $Web['directorio'] . 'admin'.$Web['phpex'].'?ap=comments';
}
$get['ruta_completa'] = $Web['directorio'] . $get['ruta'];

if (!file_exists($get['ruta_completa'])) {
    header("Location: {$Web['directorio']}error{$Web['phpex']}?e=".Language("do-not-modify-hidden-fields", "alert"));
}

$captcha = new Captcha(Config::$captcha["public"] ?? "", Config::$captcha["private"] ?? "");
if(!verify_captcha($captcha)){
	SendAlert::error(Language('captcha-failed'), $get['ruta_php']);
}

if(!isset($_POST['new-token'])){
    SendAlert::warning(Language("do-not-modify-hidden-fields", "alert"), $get['ruta_php']);
}

createFolders("database/comment/");

$db = Model::CommentRoute();
if (!file_exists($db)) { Model::Save(Model::CommentRoute(false, false), []); }

$comentarios = Model::Comment() ?? [];
$comentarios_ids = count($comentarios) + 1;
$cantidad_comentario = count($comentarios);

$post['id'] = $comentarios_ids;
$post['id_usuario'] = isset($_SESSION['id']) ? $_SESSION['id'] : '';
$post['id_comentario'] = '';
if ($TIPO == 'responder') {
    if (isset($_POST['token-responder']) && !empty($_POST['token-responder'])) {
        for ($i = 1; $i <= count($comentarios); $i++) {
            if (Daamper::$scripts->SimpleToken($i) == secureString($_POST['token-responder'])) { $post['id_comentario'] = $i; $encontro = true; break; }
        }
        if (!isset($encontro)) {
            SendAlert::warning(Language("do-not-modify-hidden-fields", "alert"), $get['ruta_php']);
        }
    }
}
$post['ruta'] = $get['ruta'];
$post['apodo'] = !isset($_SESSION['id']) ? secureString($_POST['apodo']) : '';
$post['comentario'] = isset($_POST['comentario']) && !empty($_POST['comentario']) ? secureString($_POST['comentario']) : '';
foreach (['enlace', 'enlace_imagen'] as $key => $value) {
    $post[$value] = isset($_POST[$value]) && !empty($_POST[$value]) && filter_var($_POST[$value], FILTER_VALIDATE_URL) ? secureString($_POST[$value]) : '';
}
$post['estado'] = 'publico';
$post['fecha'] = datetime();

if(isset($_SESSION["id"])){
    $token = $_SESSION["id"];
} else {
    $token = secureString($_POST['new-token']);
}

$post['hash'] = Daamper::$scripts->hash($post["ruta"], $post["comentario"] . "|" . $token);

foreach ($comentarios as $key => $value) {
    if(isset($value["hash"]) && $value["hash"] == $post["hash"]){
        SendAlert::error(Language("comment-already-sent", "alert"), $get['ruta_php']);
        break;
    }
}

$comentarios[$comentarios_ids] = $post;
$confirmar = Model::Save(Model::CommentRoute(false, false), $comentarios);

if (!$confirmar) {
    SendAlert::error(Language("data-not-saved", "alert"), $get['ruta_php']);
}

SendAlert::success(Language("thanks-for-commenting", "alert"), $get['ruta_php']);