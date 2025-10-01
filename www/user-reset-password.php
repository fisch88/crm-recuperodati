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
    $query = 'SELECT user_id, usergroup_id FROM sos_user WHERE user_id=?';
    $values = array(
        $id
    );
    $user = $kodeClass->dbPreparedQuery($query, $values);
    $user_arr = $kodeClass->fetchResults($user);

    if($user->num_rows>0) {
        $resetPassword = $kodeClass->userResetPasswordRequest($user_arr[0]['user_id']);

        $pageMessages = array();

        if($resetPassword){
            array_push($pageMessages, array(
                'success' => true,
                'message' => 'Mail di reset inviata correttamente'
            ));
        }
        else{
            array_push($pageMessages, array(
                'success' => false,
                'message' => 'Errore. Si prega di riprovare.'
            ));
        }

        $_SESSION['page_messages'] = $pageMessages;

        if($user_arr[0]['usergroup_id']==1){
            $kodeClass->redirect(kode_vars['base_url'].'utenti/amministratori/');
        }
        elseif($user_arr[0]['usergroup_id']==2){
            $kodeClass->redirect(kode_vars['base_url'].'utenti/rivenditori/');
        }
        else{
            $kodeClass->redirect(kode_vars['base_url'].'utenti/');
        }
    }
    else{
        $kodeClass->redirect(kode_vars['base_url']);
    }
}
else{
    $kodeClass->redirect(kode_vars['base_url']);
}


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------
