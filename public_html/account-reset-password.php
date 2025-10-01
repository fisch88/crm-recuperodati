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

$hash = $kodeClass->sanitize('get', 'hash', 'string');
$password = $kodeClass->sanitize('post', 'password', 'string');
$password_repeat = $kodeClass->sanitize('post', 'password_repeat', 'string');
$token = $kodeClass->sanitize('post', 'g-recaptcha-response', 'string');


if( $password && $password_repeat && $token ){
    $pageContent['response'] = $kodeClass->userTryResetPassword($hash, $password, $password_repeat, $token);

    $_SESSION['page_messages'] = $pageContent['response'];

    if($pageContent['response'][0]['success']){
        $kodeClass->redirect(kode_vars['base_url'] . 'account/login/reseller/');
        exit();
    }
}


//
// Form messages
//

if( isset($_SESSION['page_messages']) && !empty($_SESSION['page_messages']) ) {
    $pageMessages = $_SESSION['page_messages'];
    $_SESSION['page_messages'] = null;
}
else{
    $pageMessages = array();
}


$pageContent = array(
    'form' => array(
        'messages' => $pageMessages
    )
);


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
