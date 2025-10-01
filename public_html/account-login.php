<?php

//
// Include bootstrap
//

$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


$pageContent = array();

$code = $kodeClass->sanitize('post', 'code', 'string');
$email = $kodeClass->sanitize('post', 'email', 'email');
$token = $kodeClass->sanitize('post', 'g-recaptcha-response', 'string');


if( $code && $email ){
    $pageContent['login_response'] = $kodeClass->userTryLogin($code, $email, $token);

    if ($pageContent['login_response']['success']){
        $kodeClass->redirect(kode_vars['base_url']);
    }
}


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
