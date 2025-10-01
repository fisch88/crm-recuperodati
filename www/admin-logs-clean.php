<?php

//
// Include bootstrap
//

$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Access permissions
//

$user_role = $kodeClass->userGetGroup();
if ( $user_role!=1 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}


//
// Global query
//

$kodeClass->logClean();


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------
