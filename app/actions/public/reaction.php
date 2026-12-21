<?php // It is part of https://github.com/armindeck/daamper

$Web['directorio'] = '../'; $Web['ruta'] = 'process/reaction.php';
require_once $Web['directorio'].'app/controller/admin.php';

if (!isset($_POST['me_gusta']) && !isset($_POST['no_me_gusta']) || !isset($_SESSION['id'])) {
    SendAlert::warning(Language("login-or-do-not-modify-hidden-fields", "alert"), $Web['directorio']);
}

if (isset($_POST['me_gusta'])) { $TIPO = 'me_gusta'; } elseif (isset($_POST['no_me_gusta'])) { $TIPO = 'no_me_gusta'; }

$lista = ['token-comentario'];
foreach ($lista as $key => $value) {
    if (!isset($_POST[$value]) || empty($_POST[$value])) {
        SendAlert::error(Language("fill-all-fields", "alert"), $Web['directorio']);
    }
    $post[$value] = secureString($_POST[$value]);
}

$file_comentarios = Model::CommentRoute();
$comentarios = [];
if (file_exists($file_comentarios)){ $comentarios = Model::CommentAll(); }
if (count($comentarios) <= 0) {
    SendAlert::error(Language("no-comments-yet", "alert"), $Web['directorio']);
}
for ($i = 1; $i <= count($comentarios); $i++) {
    if (Daamper::$scripts->SimpleToken($i) == $post['token-comentario']) { $id = $i; $encontro = true; break; }
}
if (!isset($encontro)) {
    SendAlert::error(Language("comment-to-react-not-exist", "alert"), $Web['directorio']);
}

if ($comentarios[$id]['estado'] != 'publico') {
    header("Location: {$Web['directorio']}");
}

$ruta = $Web['directorio'] . str_replace(".php", "", $comentarios[$id]['ruta']) . $Web['phpex'];

$post['me_gusta'] = '';
$post['no_me_gusta'] = '';

if ($TIPO == 'me_gusta') {
    $post['me_gusta'] = 1;
} else {
    $post['no_me_gusta'] = 1;
}

$post['fecha'] = datetime();

if (!file_exists(Model::CommentRoute(true))) { Model::Save(Model::CommentRoute(true, false), []); }
$file_comentarios_extras_leer = Model::Comment("extras");

$reacciones = 1;
$conteo = 1;
if (isset($comentarios[$id]['reacciones'])) { $reacciones = count($comentarios[$id]['reacciones']) + 1;
    foreach ($comentarios[$id]['reacciones'] as $key => $value) {
        if ($value['id_usuario'] == $_SESSION['id']) { $reacciones = $conteo;
            if ($TIPO == 'me_gusta') {
                $post['no_me_gusta'] = '';
                if (!empty($comentarios[$id]['reacciones'][$conteo]['me_gusta'])) { $post['me_gusta'] = ''; } else { $post['me_gusta'] = 1; }
            } else {
                $post['me_gusta'] = '';
                if (!empty($comentarios[$id]['reacciones'][$conteo]['no_me_gusta'])) { $post['no_me_gusta'] = ''; } else { $post['no_me_gusta'] = 1; }
            }
            break;
        }
        $conteo++;
    }
}
$file_comentarios_extras_leer[$id]['reacciones'][$reacciones] = ['id_usuario' => $_SESSION['id'], 'me_gusta' => $post['me_gusta'], 'no_me_gusta' => $post['no_me_gusta'], 'fecha' => $post['fecha']];
$resultado = Model::UpdateComment($file_comentarios_extras_leer, true);
$usu = Model::UserAll();

$nombre = '<strong>' . (!empty($comentarios[$id]['apodo']) ? $comentarios[$id]['apodo'] : $usu[($comentarios[$id]['id_usuario'])]['nombre']) . '</strong>';

if (isset($_GET['sub-ruta']) && $_GET['sub-ruta'] == 'admin-comments') {
    $ruta = $Web['directorio'] . 'admin'.$Web['phpex'].'?ap=comments';
}

if (!$resultado) {
    SendAlert::error(Language("failed-to-react-comment", "alert", ['value' => $nombre]), $ruta);
}

SendAlert::success(Language("reacted-to-comment", "alert", ['value' => $nombre]), $ruta);