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

$email = $kodeClass->sanitize('post', 'email', 'email');
$password = $kodeClass->sanitize('post', 'password', 'string');
$token = $kodeClass->sanitize('post', 'g-recaptcha-response', 'string');


if( $email && $password ){
    $pageContent['login_response'] = $kodeClass->userTryLoginAdmin($email, $password, $token);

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
