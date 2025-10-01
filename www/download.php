<?php

//
// Include bootstrap
//

$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';

$id = $kodeClass->sanitize('get', 'id', 'int');
$filename = $kodeClass->sanitize('get', 'filename', 'string');
$filetype = $kodeClass->sanitize('get', 'filetype', 'string');

if(empty($id) || !(empty($filename) xor empty($filetype))){
    $kodeClass->redirect(kode_vars['base_url']);
}

//
// Access permissions
//

$recovery_id = $kodeClass->sanitize('get', 'id', 'int');
$current_user_id = $kodeClass->userGetId();
$current_user_role = $kodeClass->userGetGroup();

//
// File generation
//

if($filetype){
    $query = 'SELECT attachment_id, attachment_filename FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND attachment_type=? AND attachment_type IN("owner_pdf", "customer_pdf", "quote_pdf", "lab_pdf", "summary")';
    $values = array(
        $id,
        $filetype
    );

    $check_attachment = $kodeClass->dbPreparedQuery($query, $values);

    if ($filetype=='summary' || $check_attachment->num_rows==0) {
        $kodeClass->sosRecoveryPDF($id, $filetype);

        $query = 'SELECT attachment_id, attachment_filename FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND attachment_type=? AND attachment_type IN("owner_pdf", "customer_pdf", "quote_pdf", "lab_pdf", "summary")';
        $values = array(
            $id,
            $filetype
        );

        $check_attachment = $kodeClass->dbPreparedQuery($query, $values);
    }

    $check_attachment_arr = $kodeClass->fetchResults($check_attachment);

    $id = $check_attachment_arr[0]['attachment_id'];
    $filename = $check_attachment_arr[0]['attachment_filename'];
}


//
// Get file
//

if ( $current_user_role==1 ) {
    $query = 'SELECT attachment_id, recovery_no, attachment_filename, attachment_type FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND attachment_id=? AND attachment_filename=?';
    $values = array(
        $id,
        $filename
    );
}
elseif ( $current_user_role==2 ){
    $query = 'SELECT attachment_id, recovery_no, attachment_filename, attachment_type FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND attachment_id=? AND attachment_filename=? AND recovery_owner=?';
    $values = array(
        $id,
        $filename,
        $current_user_id
    );
}
elseif ( $current_user_role==3 ){
    $query = 'SELECT attachment_id, recovery_no, attachment_filename, attachment_type FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND attachment_id=? AND attachment_filename=? AND recovery_customer=? AND attachment_type NOT IN("owner_signed", "owner_pdf", "summary")';
    $values = array(
        $id,
        $filename,
        $current_user_id
    );
}

$attachment = $kodeClass->dbPreparedQuery($query, $values);

if ($attachment->num_rows==0) {
    $kodeClass->redirect(kode_vars['base_url']);
}

$attachment_arr = $kodeClass->fetchResults($attachment);

$attachment_id = $attachment_arr[0]['attachment_id'];
$filename = pathinfo($attachment_arr[0]['attachment_filename'], PATHINFO_FILENAME);
$extension = pathinfo($attachment_arr[0]['attachment_filename'], PATHINFO_EXTENSION);
$ext = strtolower($extension);


$targetdir = __DIR__ . '/uploads/' . $kodeClass->makeSlugs($attachment_arr[0]['recovery_no']) . '/';
if ($attachment_arr[0]['attachment_type']!='owner_pdf' && $attachment_arr[0]['attachment_type']!='customer_pdf' && $attachment_arr[0]['attachment_type']!='quote_pdf' && $attachment_arr[0]['attachment_type']!='lab_pdf' && $attachment_arr[0]['attachment_type']!='summary') {
    $targetfile = $targetdir . $attachment_id . '-' . $kodeClass->makeSlugs($filename) . '.' . $extension;
}
else{
    $targetfile = $targetdir . $kodeClass->makeSlugs($filename) . '.' . $extension;
}

//
// Print file
//

//
// Print file
//

// se è HTML, aprilo inline, altrimenti forzalo in download


if ($ext === 'html' || $ext === 'htm') {
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: inline; filename="' . $attachment_arr[0]['attachment_filename'] . '"');
} else {
    header('Content-Type: ' . mime_content_type($targetfile));
    header('Content-Disposition: attachment; filename="' . $attachment_arr[0]['attachment_filename'] . '"');
}

// cache-busting
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

readfile($targetfile);
exit;
