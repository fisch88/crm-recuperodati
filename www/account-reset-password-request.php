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
$token = $kodeClass->sanitize('post', 'g-recaptcha-response', 'string');


if( $email ){
    $pageContent['response'] = $kodeClass->userTryResetPasswordRequest($email, $token);
}


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
