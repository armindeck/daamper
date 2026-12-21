<?php // It is part of https://github.com/armindeck/daamper

if (!isset($_GET['view'])): ?>
<aside class="panel">
<form action="<?= $Web['directorio'] . 'process/comment.php?ruta=' . (isset($responder['ruta']) ? $responder['ruta'] . ($Web['ruta_completa'] == './admin.php' ? '&sub-ruta=admin-comments' : '') : $Web['ruta'] . ($Web['ruta_completa'] == './admin.php' ? '&sub-ruta=admin-comments' : '')); ?>" method="post" class="formulario">
    <?php # Anonimo
    if (!isset($_SESSION['id'])) { ?>
    <h2><?= !isset($responder) ? Language('leave-comment', 'form') : Language('reply-comment', 'form') ?></h2><hr>
    <p><?= Language('do-you-have-an-account', 'form') ?> <a target="_blank" href="<?= $Web['directorio'] . 'auth/iniciar' . $Web['phpex']; ?>"><?= Language('login') ?></a> <?= Language('or') ?> <a target="_blank" href="<?= $Web['directorio'] . 'auth/registrar' . $Web['phpex']; ?>"><?= Language('register') ?></a></p><hr>
    <strong style="opacity: .8;"><?= Language('comment-anonymously', 'form') ?></strong>
    <?php echo
    pInput(['type' => 'text', 'placeholder' => Language('nickname', 'form'), 'name' => 'apodo', 'minlength' => '4', 'maxlength' => 30, 'label' => false, 'texto' => Language('nickname', 'form'), 'required' => true])
        ;
    } else { $usu = Model::UserAll() ?? []; ?>
    <h2 style="display: flex; flex-wrap: wrap; align-items: center; gap: 4px">
        <a target="_blank" style="text-decoration: none; display: flex; flex-wrap: wrap; align-items: center; gap: 4px" href="<?= $Web['directorio'] . 'p/' . $usu[$_SESSION['id']]['usuario'] . $Web['phpex'] ?>">
            <img loading="lazy" width="30" style="border-radius: 50%;" src="<?= file_exists($Web['directorio'] . Daamper::imgPath("avatar/" . $usu[$_SESSION['id']]['usuario']).'.jpg') ? $Web['directorio'] . Daamper::imgPath("avatar/" . $usu[$_SESSION['id']]['usuario']).'.jpg' : $Web['directorio'] . Daamper::imgPath("avatar-profile").'.png' ?>" alt="Avatar de <?= $usu[$_SESSION['id']]['usuario'] ?>">
            <?= $usu[$_SESSION['id']]['nombre'] ?>
        </a> <?= !isset($responder) ? Language('leaves-comment', 'form') : Language('replies-comment', 'form') ?>
    </h2>
    <?php } ?>
    <details class="t-14"><summary><?= Language('emojis') ?></summary><section><?= Daamper::views('components/emojis') ?></section></details>
    <?=
    pTextarea(['placeholder' => Language('wow-message', 'form'), 'name' => 'comentario', 'value' => isset($responder['comentario']) ? $responder['comentario'].' ' : '', 'minlength' => '20', 'maxlength' => 5000, 'required' => true]).'<div class="flex flex-column">'.
    pInput(['type' => 'url', 'placeholder' => Language('link').' ('.Language('optional').')', 'name' => 'enlace', 'minlength' => '4', 'maxlength' => 400, 'label' => false, 'texto' => Language('link')]).' '.
    pInput(['type' => 'url', 'placeholder' => Language('image-link').' ('.Language('optional').')', 'name' => 'enlace_imagen', 'minlength' => '4', 'maxlength' => 400, 'label' => false, 'texto' => Language('image-link')]).'</div>'.
    pInput(['type' => 'hidden', 'placeholder' => 'Token', 'name' => 'token', 'value' =>  Daamper::$scripts->SimpleToken($Web['ruta']), 'minlength' => '4', 'maxlength' => 30, 'required' => true, 'des_session' => true]);
    if (isset($responder)) {
        echo pInput(['type' => 'hidden', 'placeholder' => 'Token', 'name' => 'token-responder', 'value' =>  Daamper::$scripts->SimpleToken($responder['id']), 'minlength' => '4', 'maxlength' => 30, 'required' => true, 'des_session' => true]);
    }
    ?>
    <div id="hcaptcha-container">
        <center>
            <!-- Agregar la clave publica aquí abajo -->
            <div class="h-captcha" data-sitekey="<?= Config::$captcha["public"] ?? "" ?>"></div>
        </center>
    </div>
    <input type="hidden" name="new-token" value="<?= Daamper::$scripts->GenerateToken() ?>" required>
    <input type="submit" name="<?= !isset($responder) ? 'comentar' : 'responder' ?>" value="<?= !isset($responder) ? Language('comment') : Language('reply') ?>" class="boton">
</form>
</aside>
<?php endif; ?>