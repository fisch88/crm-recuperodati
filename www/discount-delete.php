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

$current_user_role = $kodeClass->userGetGroup();

if ( $current_user_role!=1 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}


//
// Global query
//

$id = $kodeClass->sanitize('get', 'id', 'int');

if($id){
    $query = 'DELETE FROM sos_discount WHERE discount_id=?;';
    $values = array(
        $id
    );
    $kodeClass->dbPreparedQuery($query, $values);

    $kodeClass->redirect(kode_vars['base_url'].'scontistica/');
}
else{
    $kodeClass->redirect(kode_vars['base_url']);
}


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------
