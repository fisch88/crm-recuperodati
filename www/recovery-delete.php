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
$reason = $kodeClass->sanitize('post', 'delete_reason', 'string');

if($id && $reason){
    $query = 'SELECT recovery_id, recovery_no, status_id FROM sos_recovery WHERE recovery_id=?';
    $values = array(
        $id
    );
    $recovery = $kodeClass->dbPreparedQuery($query, $values);
    $recovery_arr = $kodeClass->fetchResults($recovery);

    if($recovery->num_rows>0) {
        // sos_attachment
        $query = 'DELETE FROM sos_attachment WHERE recovery_id=?;';
        $values = array(
            $recovery_arr[0]['recovery_id']
        );
        $kodeClass->dbPreparedQuery($query, $values);

        // sos_statushistory
        $query = 'DELETE FROM sos_statushistory WHERE recovery_id=?;';
        $values = array(
            $recovery_arr[0]['recovery_id']
        );
        $kodeClass->dbPreparedQuery($query, $values);

        // sos_recovery
        $query = 'DELETE FROM sos_recovery WHERE recovery_id=?;';
        $values = array(
            $recovery_arr[0]['recovery_id']
        );
        $kodeClass->dbPreparedQuery($query, $values);

        // files
        $targetdir = 'uploads/' . $kodeClass->makeSlugs($recovery_arr[0]['recovery_no']) . '/';

        $files = array_diff(scandir($targetdir), array('.','..'));
        foreach ($files as $file) {
            (is_dir("$targetdir/$file")) ? delTree("$targetdir/$file") : unlink("$targetdir/$file");
        }
        rmdir($targetdir);

        // log
        $kodeClass->logAdd('<strong>CANCELLAZIONE</strong> ' . $recovery_arr[0]['recovery_no'] . '<br> ' . $reason);

        if($recovery_arr[0]['status_id']!=1){
            $kodeClass->redirect(kode_vars['base_url'].'recuperi/');
        }
        else{
            $kodeClass->redirect(kode_vars['base_url'].'preventivi/');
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
