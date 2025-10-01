<?php

//
// Include bootstrap
//

$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';

$id = $kodeClass->sanitize('get', 'id', 'int');
$filename = $kodeClass->sanitize('get', 'filename', 'string');
$filetype = $kodeClass->sanitize('get', 'filetype', 'string');

if(empty($id)){
    $kodeClass->redirect(kode_vars['base_url']);
}

//
// Access permissions
//

$recovery_id = $kodeClass->sanitize('get', 'id', 'int');
$current_user_id = $kodeClass->userGetId();
$current_user_role = $kodeClass->userGetGroup();

$query = 'SELECT user_id, user_email, user_active, usergroup_id, parent_id FROM sos_user WHERE user_id=? LIMIT 1';
$values = array( $id );
$user = $kodeClass->dbPreparedQuery($query, $values);
if($user->num_rows>0){
    $user_arr = $kodeClass->fetchResults($user);
}

if ($current_user_role!=1 || ($current_user_role==2 && $current_user_id!=$user_arr[0]['parent_id'])) {
    $kodeClass->redirect(kode_vars['base_url']);
}

$_customer['nicename']      = $kodeClass->userGetMeta($id,'nicename');
$_customer['address']       = $kodeClass->userGetMeta($id,'address');
$_customer['address_zip']   = $kodeClass->userGetMeta($id,'address_zip');
$_customer['address_city']  = $kodeClass->userGetMeta($id,'address_city');
$_customer['address_state'] = $kodeClass->userGetMeta($id,'address_state');
$_customer['telephone']     = $kodeClass->userGetMeta($id,'telephone');
$_customer['note']          = $kodeClass->userGetMeta($id,'note');
$_customer['vat']           = $kodeClass->userGetMeta($id,'vat') ? 'P.IVA ' . $kodeClass->userGetMeta($id,'vat') . '<br>' : '';
$_customer['fiscalcode']    = $kodeClass->userGetMeta($id,'fiscalcode') ? ' C.F. ' . $kodeClass->userGetMeta($id,'fiscalcode') : '';
$_customer['sdi']    = $kodeClass->userGetMeta($id,'sdi') ? ' SDI ' . $kodeClass->userGetMeta($id,'sdi') : '';


$body = '<strong>' . $_customer['nicename'] . '</strong><br>
    ' . $_customer['address'] . '<br>
    ' . $_customer['address_zip'] . ' ' . $_customer['address_city'] . ' (' . $_customer['address_state'] . ')<br>
    ' . $_customer['telephone'] . '<br>
    ' . $user_arr[0]['user_email'] . '<br>
    ' . $_customer['vat'] . '
    ' . $_customer['fiscalcode'] . '<br>
    ' . $_customer['sdi'] . '<br><br>
    ' . $_customer['note'];

$kodeClass->pdfGenerateBlank($body, $id . '.pdf');