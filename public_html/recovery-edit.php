<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

$recovery_id = $kodeClass->sanitize('get', 'id', 'int');
$current_user_id = $kodeClass->userGetId();
$current_user_role = $kodeClass->userGetGroup();

if ( $current_user_role!=1 && $current_user_role!=2 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}


//
// Get recovery data
//

if ($recovery_id) {
    if ($current_user_role != 1) {
        $query = 'SELECT recovery_id, recovery_no, recovery_created, recovery_modified, recovery_owner, recovery_customer, recovery_lab, rif_interno, note_interne, status_id, r.priority_id, contract_id, d.device_id, dfamily_id, type_id, recovery_size, recovery_manipulation, recovery_history, price_diagnosis_owner, price_recovery_owner, price_manumission_owner, price_priority_owner, price_discount_owner, price_total_owner, price_diagnosis_customer, price_recovery_customer, price_manumission_customer, price_priority_customer, price_discount_customer, price_total_customer, price_negative_recovery, price_public, raid, r.brand_id, recovery_sn, os_id, diskformat_id, issue_id, recovery_malfunction, recovery_attempts, recovery_important_data, recovery_other_info, owner_pdf_sent, owner_signed_by, owner_signed_on, customer_pdf_sent, customer_signed_by, customer_signed_on, customer_pdf_showprice, quote_pdf_showprice, quote_pdf_sent, quote_signed_by, quote_signed_on, brand_name, r.model_id, model_name, quote_analysis, quote_procedure, quote_conclusions, lab_pdf_sent, statuslab_id FROM sos_recovery r, sos_priority p, sos_device d, sos_brand b, sos_model m WHERE r.priority_id=p.priority_id AND r.device_id=d.device_id AND r.brand_id=b.brand_id AND r.model_id=m.model_id AND recovery_id=? AND recovery_owner=? LIMIT 1';
        $values = array($recovery_id, $current_user_id);
    } else {
        $query = 'SELECT recovery_id, recovery_no, recovery_created, recovery_modified, recovery_owner, recovery_customer, recovery_lab, rif_interno, note_interne, status_id, r.priority_id, contract_id, d.device_id, dfamily_id, type_id, recovery_size, recovery_manipulation, recovery_history, price_diagnosis_owner, price_recovery_owner, price_manumission_owner, price_priority_owner, price_discount_owner, price_total_owner, price_diagnosis_customer, price_recovery_customer, price_manumission_customer, price_priority_customer, price_discount_customer, price_total_customer, price_negative_recovery, price_public, raid, r.brand_id, recovery_sn, os_id, diskformat_id, issue_id, recovery_malfunction, recovery_attempts, recovery_important_data, recovery_other_info, owner_pdf_sent, owner_signed_by, owner_signed_on, customer_pdf_sent, customer_signed_by, customer_signed_on, customer_pdf_showprice, quote_pdf_showprice, quote_pdf_sent, quote_signed_by, quote_signed_on, brand_name, r.model_id, model_name, quote_analysis, quote_procedure, quote_conclusions, lab_pdf_sent, statuslab_id FROM sos_recovery r, sos_priority p, sos_device d, sos_brand b, sos_model m WHERE r.priority_id=p.priority_id AND r.device_id=d.device_id AND r.brand_id=b.brand_id AND r.model_id=m.model_id AND recovery_id=? LIMIT 1';
        $values = array($recovery_id);
    }

    $recovery = $kodeClass->dbPreparedQuery($query, $values);
    if ($recovery->num_rows>0) {
        $recovery_arr = $kodeClass->fetchResults($recovery)[0];
    }
    else{
        $kodeClass->redirect(kode_vars['base_url']);
    }

    $query = 'SELECT status_id, status_name FROM sos_status  ORDER BY status_order ASC';
    $values = array();
    $status = $kodeClass->dbPreparedQuery($query, $values);
    $status_arr = $kodeClass->fetchResults($status);

    $recovery_history = unserialize($recovery_arr['recovery_history']);
    $recovery_arr['status_list'] = array();

    // Trova l'ultima voce per data
    $last_entry = array_reduce($recovery_history, function($latest, $current) {
        return strtotime($current['date']) > strtotime($latest['date']) ? $current : $latest;
    }, ['status_id' => null, 'date' => '1970-01-01 00:00:00']);

    foreach($status_arr as $item){
        $date = '';
        $isActive = false;

        foreach($recovery_history as $history_item){
            if($history_item['status_id'] == $item['status_id']){
                $date = $history_item['date'];
                $isActive = ($last_entry['status_id'] == $item['status_id']);
                break;
            }
        }

        array_push($recovery_arr['status_list'], array(
            'id' => $item['status_id'],
            'label' => $item['status_name'],
            'date' => (!empty($date) && strtotime($date)) ? date('Y-m-d H:i:s', strtotime($date)) : '',
            'active' => $isActive
        ));

    }

    // Ordina per data (più recenti in alto)
    usort($recovery_arr['status_list'], function($a, $b) {
        return strtotime($a['date']) <=> strtotime($a['date']);
    });

    
}
else{
    $recovery_arr = array();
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


//
// Save _POST data
//

if( $kodeClass->sanitize('post', 'save_data', 'string') ){

    //echo '<pre>';
    //var_dump($_FILES['attachment_filelist']);
    //echo '</pre>';
    //exit;

    if($recovery_id) {
        $data['status_id'] = $recovery_arr['status_id'];
        $data['recovery_modified'] = date('Y-m-d H:i:s');
    }
    else{
        $data['status_id'] = 1;
        $data['recovery_history'] = serialize(array(
            array(
                'status_id' => 1,
                'date' => date('Y-m-d H:i:s'),
            )
        ));
    }

    $allowSave = array(1,2,3,4,5,7,8,12,13,14);

    if( in_array($data['status_id'], $allowSave) ) {

        $data['recovery_created'] = date('Y-m-d H:i:s');

        $data['recovery_owner'] = $current_user_role == 1 ? $kodeClass->sanitize('post', 'recovery_owner', 'int') : $current_user_id;
        $data['recovery_customer'] = $kodeClass->sanitize('post', 'recovery_customer', 'int');
        $data['recovery_lab'] = $kodeClass->sanitize('post', 'recovery_lab', 'int');

        $data['contract_id'] = $kodeClass->sanitize('post', 'contract_id', 'int');
        $data['priority_id'] = $kodeClass->sanitize('post', 'priority_id', 'int');
        $data['dfamily_id'] = $kodeClass->sanitize('post', 'dfamily_id', 'int');
        $data['device_id'] = $kodeClass->sanitize('post', 'device_id', 'int');
        $data['recovery_size'] = $kodeClass->sanitize('post', 'recovery_size', 'string');
        $data['recovery_manipulation'] = $kodeClass->sanitize('post', 'recovery_manipulation', 'int');
        $data['type_id'] = $kodeClass->sanitize('post', 'type_id', 'int');

        $data['price_diagnosis_owner'] = $kodeClass->sanitize('post', 'price_diagnosis_owner', 'string') * 100;
        $data['price_diagnosis_customer'] = $kodeClass->sanitize('post', 'price_diagnosis_customer', 'string') * 100;
        $data['price_recovery_owner'] = $kodeClass->sanitize('post', 'price_recovery_owner', 'string') * 100;
        $data['price_recovery_customer'] = $kodeClass->sanitize('post', 'price_recovery_customer', 'string') * 100;
        $data['price_manumission_owner'] = $kodeClass->sanitize('post', 'price_manumission_owner', 'string') * 100;
        $data['price_manumission_customer'] = $kodeClass->sanitize('post', 'price_manumission_customer', 'string') * 100;
        $data['price_priority_owner'] = $kodeClass->sanitize('post', 'price_priority_owner', 'string') * 100;
        $data['price_priority_customer'] = $kodeClass->sanitize('post', 'price_priority_customer', 'string') * 100;
        $data['price_discount_owner'] = $kodeClass->sanitize('post', 'price_discount_owner', 'string') * 100;
        $data['price_discount_customer'] = $kodeClass->sanitize('post', 'price_discount_customer', 'string') * 100;
        $data['price_negative_recovery'] = 0; // $kodeClass->sanitize('post', 'price_negative_recovery', 'string') * 100;
        $data['price_public'] = $kodeClass->sanitize('post', 'price_public', 'string');

        $data['raid'] = $kodeClass->sanitize('post', 'raid', 'string');
        $data['brand_name'] = $kodeClass->sanitize('post', 'brand_name', 'string');
        $data['model_name'] = $kodeClass->sanitize('post', 'model_name', 'string');
        $data['recovery_sn'] = $kodeClass->sanitize('post', 'recovery_sn', 'string');
        $data['os_id'] = $kodeClass->sanitize('post', 'os_id', 'int');
        $data['diskformat_id'] = $kodeClass->sanitize('post', 'diskformat_id', 'int');

        $data['issue_id'] = $kodeClass->sanitize('post', 'issue_id', 'int');
        $data['recovery_malfunction'] = $kodeClass->sanitize('post', 'recovery_malfunction', 'string');
        $data['recovery_attempts'] = $kodeClass->sanitize('post', 'recovery_attempts', 'string');
        $data['recovery_important_data'] = $kodeClass->sanitize('post', 'recovery_important_data', 'string');
        $data['recovery_other_info'] = $kodeClass->sanitize('post', 'recovery_other_info', 'string');

        $data['owner_pdf_sent'] = $kodeClass->sanitize('post', 'owner_pdf_sent', 'string');
        $data['owner_signed_by'] = $kodeClass->sanitize('post', 'owner_signed_by', 'string');
        $data['owner_signed_on'] = $kodeClass->sanitize('post', 'owner_signed_on', 'string');

        $data['customer_pdf_sent'] = $kodeClass->sanitize('post', 'customer_pdf_sent', 'string');
        $data['customer_signed_by'] = $kodeClass->sanitize('post', 'customer_signed_by', 'string');
        $data['customer_signed_on'] = $kodeClass->sanitize('post', 'customer_signed_on', 'string');
        $data['customer_pdf_showprice'] = $kodeClass->sanitize('post', 'customer_pdf_showprice', 'string');

        $data['quote_pdf_sent'] = $kodeClass->sanitize('post', 'quote_pdf_sent', 'string');
        $data['quote_signed_by'] = $kodeClass->sanitize('post', 'quote_signed_by', 'string');
        $data['quote_signed_on'] = $kodeClass->sanitize('post', 'quote_signed_on', 'string');
        $data['quote_pdf_showprice'] = $kodeClass->sanitize('post', 'quote_pdf_showprice', 'string');

        $data['quote_analysis'] = $kodeClass->sanitize('post', 'quote_analysis', 'html');
        $data['quote_procedure'] = $kodeClass->sanitize('post', 'quote_procedure', 'html');
        $data['quote_conclusions'] = $kodeClass->sanitize('post', 'quote_conclusions', 'html');

        $data['statuslab_id'] = $kodeClass->sanitize('post', 'statuslab_id', 'int');
    }
    else{
        $data['recovery_no'] = $recovery_arr['recovery_no'];
        $data['recovery_created'] = $recovery_arr['recovery_created'];
        $data['recovery_modified'] = date('Y-m-d H:i:s');

        if ($current_user_role!=1) {
            $data['recovery_owner'] = $recovery_arr['recovery_owner'];
            $data['recovery_customer'] = $recovery_arr['recovery_customer'];
            $data['recovery_lab'] = $kodeClass->sanitize('post', 'recovery_lab', 'int');

            $data['contract_id'] = $recovery_arr['contract_id'];
            $data['priority_id'] = $recovery_arr['priority_id'];
            $data['dfamily_id'] = $recovery_arr['dfamily_id'];
            $data['device_id'] = $recovery_arr['device_id'];
            $data['recovery_size'] = $recovery_arr['recovery_size'];
            $data['recovery_manipulation'] = $recovery_arr['recovery_manipulation'];

            $data['type_id'] = $recovery_arr['type_id'];
            $data['price_diagnosis_owner'] = $recovery_arr['price_diagnosis_owner'];
            $data['price_diagnosis_customer'] = $recovery_arr['price_diagnosis_customer'];
            $data['price_recovery_owner'] = $recovery_arr['price_recovery_owner'];
            $data['price_recovery_customer'] = $recovery_arr['price_recovery_customer'];
            $data['price_manumission_owner'] = $recovery_arr['price_manumission_owner'];
            $data['price_manumission_customer'] = $recovery_arr['price_manumission_customer'];
            $data['price_priority_owner'] = $recovery_arr['price_priority_owner'];
            $data['price_priority_customer'] = $recovery_arr['price_priority_customer'];
            $data['price_discount_owner'] = $recovery_arr['price_discount_owner'];
            $data['price_discount_customer'] = $recovery_arr['price_discount_customer'];
            $data['price_negative_recovery'] = 0; // $recovery_arr['price_negative_recovery'];
            $data['price_public'] = $recovery_arr['price_public'];

            $data['raid'] = $recovery_arr['raid'];
            $data['brand_name'] = $recovery_arr['brand_name'];
            $data['model_name'] = $recovery_arr['model_name'];
            $data['recovery_sn'] = $recovery_arr['recovery_sn'];
            $data['os_id'] = $recovery_arr['os_id'];
            $data['diskformat_id'] = $recovery_arr['diskformat_id'];

            $data['issue_id'] = $recovery_arr['issue_id'];
            $data['recovery_malfunction'] = $recovery_arr['recovery_malfunction'];
            $data['recovery_attempts'] = $recovery_arr['recovery_attempts'];
            $data['recovery_important_data'] = $recovery_arr['recovery_important_data'];
            $data['recovery_other_info'] = $recovery_arr['recovery_other_info'];
        }
        else {
            $data['recovery_owner'] = $kodeClass->sanitize('post', 'recovery_owner', 'int');
            $data['recovery_customer'] = $kodeClass->sanitize('post', 'recovery_customer', 'int');
            $data['recovery_lab'] = $kodeClass->sanitize('post', 'recovery_lab', 'int');

            $data['contract_id'] = $kodeClass->sanitize('post', 'contract_id', 'int');
            $data['priority_id'] = $kodeClass->sanitize('post', 'priority_id', 'int');
            $data['dfamily_id'] = $kodeClass->sanitize('post', 'dfamily_id', 'int');
            $data['device_id'] = $kodeClass->sanitize('post', 'device_id', 'int');
            $data['recovery_size'] = $kodeClass->sanitize('post', 'recovery_size', 'string');
            $data['recovery_manipulation'] = $kodeClass->sanitize('post', 'recovery_manipulation', 'string');

            $data['type_id'] = $kodeClass->sanitize('post', 'type_id', 'int');
            $data['price_diagnosis_owner'] = $kodeClass->sanitize('post', 'price_diagnosis_owner', 'string') * 100;
            $data['price_diagnosis_customer'] = $kodeClass->sanitize('post', 'price_diagnosis_customer', 'string') * 100;
            $data['price_recovery_owner'] = $kodeClass->sanitize('post', 'price_recovery_owner', 'string') * 100;
            $data['price_recovery_customer'] = $kodeClass->sanitize('post', 'price_recovery_customer', 'string') * 100;
            $data['price_manumission_owner'] = $kodeClass->sanitize('post', 'price_manumission_owner', 'string') * 100;
            $data['price_manumission_customer'] = $kodeClass->sanitize('post', 'price_manumission_customer', 'string') * 100;
            $data['price_priority_owner'] = $kodeClass->sanitize('post', 'price_priority_owner', 'string') * 100;
            $data['price_priority_customer'] = $kodeClass->sanitize('post', 'price_priority_customer', 'string') * 100;
            $data['price_discount_owner'] = $kodeClass->sanitize('post', 'price_discount_owner', 'string') * 100;
            $data['price_discount_customer'] = $kodeClass->sanitize('post', 'price_discount_customer', 'string') * 100;
            $data['price_negative_recovery'] = 0; // $kodeClass->sanitize('post', 'price_negative_recovery', 'string') * 100;
            $data['price_public'] = $kodeClass->sanitize('post', 'price_public', 'string');

            $data['raid'] = $kodeClass->sanitize('post', 'raid', 'string');
            $data['brand_name'] = $kodeClass->sanitize('post', 'brand_name', 'string');
            $data['model_name'] = $kodeClass->sanitize('post', 'model_name', 'string');
            $data['recovery_sn'] = $kodeClass->sanitize('post', 'recovery_sn', 'string');
            $data['os_id'] = $kodeClass->sanitize('post', 'os_id', 'string');
            $data['diskformat_id'] = $kodeClass->sanitize('post', 'diskformat_id', 'string');

            $data['issue_id'] = $kodeClass->sanitize('post', 'issue_id', 'int');
            $data['recovery_malfunction'] = $kodeClass->sanitize('post', 'recovery_malfunction', 'string');
            $data['recovery_attempts'] = $kodeClass->sanitize('post', 'recovery_attempts', 'string');
            $data['recovery_important_data'] = $kodeClass->sanitize('post', 'recovery_important_data', 'string');
            $data['recovery_other_info'] = $kodeClass->sanitize('post', 'recovery_other_info', 'string');
        }

        $data['owner_pdf_sent'] = $kodeClass->sanitize('post', 'owner_pdf_sent', 'string');
        $data['owner_signed_by'] = $kodeClass->sanitize('post', 'owner_signed_by', 'string');
        $data['owner_signed_on'] = $kodeClass->sanitize('post', 'owner_signed_on', 'string');

        $data['customer_pdf_sent'] = $kodeClass->sanitize('post', 'customer_pdf_sent', 'string');
        $data['customer_signed_by'] = $kodeClass->sanitize('post', 'customer_signed_by', 'string');
        $data['customer_signed_on'] = $kodeClass->sanitize('post', 'customer_signed_on', 'string');
        $data['customer_pdf_showprice'] = $kodeClass->sanitize('post', 'customer_pdf_showprice', 'string');

        $data['quote_pdf_sent'] = $kodeClass->sanitize('post', 'quote_pdf_sent', 'string');
        $data['quote_signed_by'] = $kodeClass->sanitize('post', 'quote_signed_by', 'string');
        $data['quote_signed_on'] = $kodeClass->sanitize('post', 'quote_signed_on', 'string');
        $data['quote_pdf_showprice'] = $kodeClass->sanitize('post', 'quote_pdf_showprice', 'string');

        if($current_user_role==1) {
            $data['quote_analysis'] = $kodeClass->sanitize('post', 'quote_analysis', 'html');
            $data['quote_procedure'] = $kodeClass->sanitize('post', 'quote_procedure', 'html');
            $data['quote_conclusions'] = $kodeClass->sanitize('post', 'quote_conclusions', 'html');
        }
        else{
            $data['quote_analysis'] = $recovery_arr['quote_analysis'];
            $data['quote_procedure'] = $recovery_arr['quote_procedure'];
            $data['quote_conclusions'] = $recovery_arr['quote_conclusions'];
        }

        $data['statuslab_id'] = $kodeClass->sanitize('post', 'statuslab_id', 'int');
    }

    if($current_user_role==1) {
        $data['rif_interno'] = $kodeClass->sanitize('post', 'rif_interno', 'string');
        $data['note_interne'] = $kodeClass->sanitize('post', 'note_interne', 'string');
    }
    else{
        $data['rif_interno'] = $recovery_id ? $recovery_arr['rif_interno'] : null;
        $data['note_interne'] = $recovery_id ? $recovery_arr['note_interne'] : null;
    }

       if( $recovery_id ){
        // mappo tutti gli upload
        $data['owner_signed']           = $_FILES['owner_signed']           ?? null;
        $data['customer_signed']        = $_FILES['customer_signed']        ?? null;
        $data['quote_signed']           = $_FILES['quote_signed']           ?? null;
        $data['attachment_shipping_1']  = $_FILES['attachment_shipping_1']  ?? null;
        $data['attachment_shipping_2']  = $_FILES['attachment_shipping_2']  ?? null;
        $data['attachment_shipping_lab']= $_FILES['attachment_shipping_lab']?? null;
        $data['attachment_report']      = $_FILES['attachment_report']      ?? null;
        $data['attachment_other']       = $_FILES['attachment_other']       ?? null;
        $data['attachment_filelist']    = $_FILES['attachment_filelist']    ?? null;
    }

    /*    
    // -- DEBUG POINT --
    echo '<p>⏱ entro in sosUpdateRecovery</p>';
    var_dump(
      isset($_FILES['attachment_filelist']),
      $_FILES['attachment_filelist']
    );
    exit;
    // ----------------- */

    // qui chiamo davvero l’update
    $pageMessages = $kodeClass->sosUpdateRecovery($recovery_id, $data);

    if($recovery_id && $current_user_role==1) {
        $newStatus = $kodeClass->sosUpdateRecoveryStatus(
            $recovery_id,
            $_POST['recovery_status'] ?? [],
            !empty($_POST['status_sendmail_customer']),
            !empty($_POST['status_sendmail_owner'])
        );
    }

// --- Ricalcolo $path per il redirect ---
if ($recovery_id) {
    // se lo status è diverso da “1” usa la rotta recovery, altrimenti preventivi
    if (isset($newStatus) && $newStatus != 1) {
        $path = 'recuperi/';
    } elseif ($recovery_arr['status_id'] != 1) {
        $path = 'recuperi/';
    } else {
        $path = 'preventivi/';
    }
} else {
    $path = 'preventivi/';
}



        $kodeClass->redirect(kode_vars['base_url'] . $path . 'modifica/' . $pageMessages[0]['id'] . '/');
    

}


//
// Create form
//

if($recovery_id){
    $path = 'preventivi/';
    if ($recovery_arr['status_id']!=1){
        $path = 'recuperi/';
    }

    $form_action = kode_vars['base_url'] . $path . 'modifica/' . $recovery_id . '/';
    $form_label = 'Modifica';
}
else{
    $form_action = kode_vars['base_url'] . 'preventivi/nuovo/';
    $form_label = 'Salva';
}

// admin additional fields
$adminFields = array();

if ($current_user_role==1) {
    $owner = $kodeClass->dbQuery("SELECT u.user_id, m1.meta_value AS nicename
FROM sos_user u
    LEFT JOIN sos_usermeta as m1 ON u.user_id = m1.user_id
WHERE usergroup_id IN (1,2) 
    AND user_active=1
    AND m1.meta_key = 'nicename'
ORDER BY usergroup_id ASC, m1.meta_value ASC");
    $owner_arr = $kodeClass->fetchResults($owner);
    $ownerSelect = array(array(
        'value' => '',
        'label' => 'Seleziona'
    ));
    if($recovery_id) {
        $selectedOwner = $recovery_arr['recovery_owner'];
    }
    else{
        $selectedOwner = '';
    }
    foreach($owner_arr as $item){
        if( $item['user_id']==$selectedOwner ){
            $selected = true;
        }
        else{
            $selected = false;
        }

        array_push(
            $ownerSelect,
            array(
                'value' => $item['user_id'],
                'label' => $item['nicename'],
                'selected' => $selected
            )
        );
    }
    $adminFields['recovery_owner'] = array(
        'type' => 'select',
        'label' => 'Partner',
        'name' => 'recovery_owner',
        'options' => $ownerSelect,
        'required' => true,
        'readonly' => $current_user_role!=1 ? true : false
    );

    $lab = $kodeClass->dbQuery("SELECT u.user_id, m1.meta_value AS nicename
FROM sos_user u
    LEFT JOIN sos_usermeta as m1 ON u.user_id = m1.user_id
WHERE usergroup_id IN (4) 
    AND user_active=1
    AND m1.meta_key = 'nicename'
ORDER BY usergroup_id ASC, m1.meta_value ASC");
    $lab_arr = $kodeClass->fetchResults($lab);
    $labSelect = array(array(
        'value' => '0',
        'label' => 'Seleziona'
    ));
    if($recovery_id) {
        $selectedLab = $recovery_arr['recovery_lab'];
    }
    else{
        $selectedLab = '';
    }
    foreach($lab_arr as $item){
        if( $item['user_id']==$selectedLab ){
            $selected = true;
        }
        else{
            $selected = false;
        }

        array_push(
            $labSelect,
            array(
                'value' => $item['user_id'],
                'label' => $item['nicename'],
                'selected' => $selected
            )
        );
    }

    $labStatus = $kodeClass->dbQuery("SELECT status_id, status_name FROM sos_statuslab  ORDER BY status_order ASC");
    $labStatus_arr = $kodeClass->fetchResults($labStatus);
    $labStatusSelect = array(array(
        'value' => '0',
        'label' => 'Seleziona'
    ));
    if($recovery_id) {
        $selectedLabStatus = $recovery_arr['statuslab_id'];
    }
    else{
        $selectedLabStatus = '';
    }
    foreach($labStatus_arr as $item){
        if( $item['status_id']==$selectedLabStatus ){
            $selected = true;
        }
        else{
            $selected = false;
        }

        array_push(
            $labStatusSelect,
            array(
                'value' => $item['status_id'],
                'label' => $item['status_name'],
                'selected' => $selected
            )
        );
    }
}


$contracts = $kodeClass->dbQuery('SELECT contract_id, contract_name FROM sos_contract ORDER BY contract_name ASC');
$contracts_arr = $kodeClass->fetchResults($contracts);
$contractsSelect = array(
    array(
        'value' => '',
        'label' => 'Seleziona'
    )
);
if($recovery_id) {
    $selectedContract = $recovery_arr['contract_id'];
}
else{
    $selectedContract = '';
}
foreach($contracts_arr as $contract){
    if( $contract['contract_id']==$selectedContract ){
        $selected = true;
    }
    else{
        $selected = false;
    }

    array_push(
        $contractsSelect,
        array(
            'value' => $contract['contract_id'],
            'label' => $contract['contract_name'],
            'selected' => $selected
        )
    );
}


$dfamily = $kodeClass->dbQuery('SELECT dfamily_id, dfamily_name FROM sos_devicefamily ORDER BY dfamily_name ASC');
$dfamily_arr = $kodeClass->fetchResults($dfamily);
$dfamilySelect = array(
    array(
        'value' => '',
        'label' => 'Seleziona'
    )
);
if($recovery_id) {
    $selectedDfamily = $recovery_arr['dfamily_id'];
}
else{
    $selectedDfamily = '';
}
foreach($dfamily_arr as $family){
    if( $family['dfamily_id']==$selectedDfamily ){
        $selected = true;
    }
    else{
        $selected = false;
    }

    array_push(
        $dfamilySelect,
        array(
            'value' => $family['dfamily_id'],
            'label' => $family['dfamily_name'],
            'selected' => $selected
        )
    );
}


$type = $kodeClass->dbQuery('SELECT type_id, type_name FROM sos_type ORDER BY type_name ASC');
$type_arr = $kodeClass->fetchResults($type);
$typeSelect = array(
    array(
        'value' => '',
        'label' => 'Seleziona'
    )
);
if($recovery_id) {
    $selectedType = $recovery_arr['type_id'];
}
else{
    $selectedType = '';
}
foreach($type_arr as $family){
    if( $family['type_id']==$selectedType ){
        $selected = true;
    }
    else{
        $selected = false;
    }

    array_push(
        $typeSelect,
        array(
            'value' => $family['type_id'],
            'label' => $family['type_name'],
            'selected' => $selected
        )
    );
}

$brand = $kodeClass->dbQuery('SELECT brand_id, brand_name AS name FROM sos_brand ORDER BY brand_name ASC');
$brand_arr = $kodeClass->fetchResults($brand);

$model = $kodeClass->dbQuery('SELECT model_id, model_name AS name FROM sos_model ORDER BY model_name ASC');
$model_arr = $kodeClass->fetchResults($model);

$os = $kodeClass->dbQuery('SELECT os_id, os_name FROM sos_os ORDER BY os_name ASC');
$os_arr = $kodeClass->fetchResults($os);
$osSelect = array(
    array(
        'value' => '',
        'label' => 'Seleziona'
    )
);
if($recovery_id) {
    $selectedOs = $recovery_arr['os_id'];
}
else{
    $selectedOs = '';
}
foreach($os_arr as $family){
    if( $family['os_id']==$selectedOs ){
        $selected = true;
    }
    else{
        $selected = false;
    }

    array_push(
        $osSelect,
        array(
            'value' => $family['os_id'],
            'label' => $family['os_name'],
            'selected' => $selected
        )
    );
}

$diskformat = $kodeClass->dbQuery('SELECT diskformat_id, diskformat_name FROM sos_diskformat ORDER BY diskformat_name ASC');
$diskformat_arr = $kodeClass->fetchResults($diskformat);
$diskformatSelect = array(
    array(
        'value' => '',
        'label' => 'Seleziona'
    )
);
if($recovery_id) {
    $selectedDiskformat = $recovery_arr['diskformat_id'];
}
else{
    $selectedDiskformat = '';
}
foreach($diskformat_arr as $family){
    if( $family['diskformat_id']==$selectedDiskformat ){
        $selected = true;
    }
    else{
        $selected = false;
    }

    array_push(
        $diskformatSelect,
        array(
            'value' => $family['diskformat_id'],
            'label' => $family['diskformat_name'],
            'selected' => $selected
        )
    );
}

$issue = $kodeClass->dbQuery('SELECT issue_id, issue_name FROM sos_issue ORDER BY issue_name ASC');
$issue_arr = $kodeClass->fetchResults($issue);
$issueSelect = array();
if($recovery_id) {
    $selectedIssue = explode(',', $recovery_arr['issue_id']);
}
else{
    $selectedIssue = array();
}
foreach($issue_arr as $family){
    if( in_array($family['issue_id'], $selectedIssue) ){
        $selected = true;
    }
    else{
        $selected = false;
    }

    array_push(
        $issueSelect,
        array(
            'value' => $family['issue_id'],
            'label' => $family['issue_name'],
            'selected' => $selected
        )
    );
}

$attachments['owner_signed'] = array();
$attachments['customer_signed'] = array();
$attachments['quote_signed'] = array();
$attachments['attachment_shipping_1'] = array();
$attachments['attachment_shipping_2'] = array();
$attachments['attachment_shipping_lab'] = array();
$attachments['attachment_report'] = array();
$attachments['attachment_other'] = array();
$attachments['owner_pdf'] = array();
$attachments['customer_pdf'] = array();
$attachments['quote_pdf'] = array();
$attachments['lab_pdf'] = array();
$attachments['attachment_filelist'] = array();

if($recovery_id) {
    $attachment = $kodeClass->dbQuery("SELECT attachment_id, attachment_type, attachment_filename FROM sos_attachment WHERE recovery_id=$recovery_id ORDER BY attachment_id ASC");
    $attachment_arr = $kodeClass->fetchResults($attachment);

    foreach ($attachment_arr as $item) {
        if ($item['attachment_type'] && array_key_exists($item['attachment_type'], $attachments)) {
            array_push($attachments[$item['attachment_type']], array(
                'id' => $item['attachment_id'],
                'name' => $item['attachment_filename'],
                'type' => $item['attachment_type']
            ));
        }
    }
}

if ($current_user_role==1) {
    $adminFields['lab'] = array(
        'label' => 'Laboratorio esterno',
        'fields' => array(
            array(
                'type' => 'select',
                'label' => 'Laboratorio',
                'name' => 'recovery_lab',
                'options' => $labSelect,
                'required' => false
            ),
            array(
                'type' => 'select',
                'label' => 'Stato',
                'name' => 'statuslab_id',
                'options' => $labStatusSelect,
                'required' => true
            ),
        ),
        'sendto' => 'lab',
        'sent_date' => $recovery_id ? $recovery_arr['lab_pdf_sent'] : '',
        'attachment_type' => 'lab_pdf',
        'attachment' => isset($attachments['lab_pdf']) && !empty($attachments['lab_pdf']) ? $attachments['lab_pdf'][0] : ''
    );

    $adminFields['rif_interno'] = array(
        'label' => 'Riferimento intervento interno',
        'fields' => array(
            array(
                'type' => 'input',
                'label' => 'Riferimento intervento interno',
                'name' => 'rif_interno',
                'value' => $recovery_id ? $recovery_arr['rif_interno'] : '',
                'required' => false,
                'readonly' => $current_user_role!=1 ? true : false
            ),
            array(
                'type' => 'textarea',
                'label' => 'Note per uso interno',
                'name' => 'note_interne',
                'value' => $recovery_id ? $recovery_arr['note_interne'] : '',
                'required' => false,
                'row_css_class' => 'col-12'
            )
        )
    );
}

$logs_arr = array();
if($recovery_id && $current_user_role==1) {
    $query = 'SELECT log_created AS created, log_content as content, recovery_no FROM sos_log, sos_recovery WHERE sos_log.recovery_id = sos_recovery.recovery_id AND sos_recovery.recovery_id=? ORDER BY log_id DESC';
    $logs = $kodeClass->dbPreparedQuery($query, array(
        $recovery_id
    ));
    if ($logs->num_rows>0) {
        $logs_arr = $kodeClass->fetchResults($logs);
    }
}

$editPricesFor = array(1,2,3,4,5);
$roleCanEdit = array(1,2);

// ORDINA GLI STATI: PRIMA I DATATI (per data), POI GLI INDATATI (per id)
if (!empty($recovery_arr['status_list'])) {
    // 1) separa
    $withDate = array_filter(
        $recovery_arr['status_list'],
        fn($s) => !empty($s['date'])
    );
    $noDate = array_filter(
        $recovery_arr['status_list'],
        fn($s) => empty($s['date'])
    );

    // 2) ordina i datati per data crescente
    usort($withDate, function($a, $b) {
        return strtotime($a['date']) <=> strtotime($b['date']);
    });

    // 3) ordina gli indatati per id
    usort($noDate, function($a, $b) {
        return $a['id'] <=> $b['id'];
    });

    // 4) ricongiunge: prima i datati, poi gli indatati
    $recovery_arr['status_list'] = array_merge($withDate, $noDate);
}



$pageContent = array(
    'current_user' => array(
        'user_id' => $current_user_id,
        'usergroup_id' => $current_user_role
    ),
    'recovery' => $recovery_arr,
    'logs' => $logs_arr,
    'form' => array(
        'action' => $form_action,
        'submit_label' => $form_label,
        'fieldset_associazione' => array(
            'legend' => 'Associazione',
            'card' => array(
                isset($adminFields['rif_interno']) ? $adminFields['rif_interno'] : array('type' => 'break', 'row_css_class' => 'd-none'),
                array(
                    'label' => 'Utenti',
                    'fields' => array(
                        isset($adminFields['recovery_owner']) ? $adminFields['recovery_owner'] : array('type' => 'break', 'row_css_class' => 'd-none'),
                        array(
                            'type' => 'select',
                            'label' => 'Cliente',
                            'name' => 'recovery_customer',
                            'options' => array(
                                array(
                                    'value' => '',
                                    'label' => 'Seleziona'
                                )
                            ),
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                    )
                ),
            )
        ),
        'fieldset_laboratorio_esterno' => array(
            'legend' => 'Laboratorio esterno',
            'card' => array(
                isset($adminFields['lab']) ? $adminFields['lab'] : '',
            )
        ),
        'fieldset_composizione' => array(
            'legend' => 'Composizione',
            'card' => array(
                array(
                    'label' => 'Contratto',
                    'fields' => array(
                        array(
                            'type' => 'select',
                            'label' => 'Tipo contratto',
                            'name' => 'contract_id',
                            'options' => $contractsSelect,
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'select',
                            'label' => 'Priorità contratto',
                            'name' => 'priority_id',
                            'options' => array(
                                array(
                                    'value' => '',
                                    'label' => 'Seleziona'
                                )
                            ),
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                    )
                ),
                array(
                    'label' => 'Supporto',
                    'fields' => array(
                        array(
                            'type' => 'select',
                            'label' => 'Famiglia supporto',
                            'name' => 'dfamily_id',
                            'options' => $dfamilySelect,
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'select',
                            'label' => 'Tipo supporto',
                            'name' => 'device_id',
                            'options' => array(
                                array(
                                    'value' => '',
                                    'label' => 'Seleziona'
                                )
                            ),
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Dimensione supporto',
                            'name' => 'recovery_size',
                            'value' => $recovery_id ? $recovery_arr['recovery_size']*1 : '',
                            'required' => true,
                            'append' => 'GB',
                            'css_class' => 'text-right',
                            'html_type' => 'number',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'select',
                            'label' => 'Supporto manomesso',
                            'name' => 'recovery_manipulation',
                            'options' => array(
                                array(
                                    'value' => '',
                                    'label' => 'Seleziona'
                                ),
                                array(
                                    'value' => '1',
                                    'label' => 'Sì',
                                    'selected' => $recovery_id && $recovery_arr['recovery_manipulation']==1 ? true : false,
                                ),
                                array(
                                    'value' => '0',
                                    'label' => 'No',
                                    'selected' => $recovery_id && $recovery_arr['recovery_manipulation']==0 ? true : false,
                                ),
                            ),
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                    )
                ),
                array(
                    'label' => 'Recupero',
                    'fields' => array(
                        array(
                            'type' => 'select',
                            'label' => 'Tipo di recupero',
                            'name' => 'type_id',
                            'options' => $typeSelect,
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                    )
                )
            )
        ),
        'fieldset_prezzi' => array(
            'legend' => 'Prezzi',
            'card' => array(
                array(
                    'label' => 'Tabella prezzi',
                    'fields' => array(
                        array(
                            'label' => 'Diagnosi',
                            'subfields' => array(
                                array(
                                    'type' => 'input',
                                    'label' => 'Diagnosi',
                                    'name' => 'price_diagnosis_owner',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_diagnosis_owner'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => ($recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor)) || $current_user_role!=1 ? true : false
                                ),
                                array(
                                    'type' => 'input',
                                    'label' => 'Diagnosi',
                                    'name' => 'price_diagnosis_customer',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_diagnosis_customer'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => $recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor) ? true : false
                                )
                            )
                        ),
                        array(
                            'label' => 'Recupero',
                            'subfields' => array(
                                array(
                                    'type' => 'input',
                                    'label' => 'Recupero',
                                    'name' => 'price_recovery_owner',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_recovery_owner'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => ($recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor)) || $current_user_role!=1 ? true : false
                                ),
                                array(
                                    'type' => 'input',
                                    'label' => 'Recupero',
                                    'name' => 'price_recovery_customer',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_recovery_customer'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => $recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor) ? true : false
                                )
                            )
                        ),
                        array(
                            'label' => 'Manomissione',
                            'subfields' => array(
                                array(
                                    'type' => 'input',
                                    'label' => 'Manomissione',
                                    'name' => 'price_manumission_owner',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_manumission_owner'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => ($recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor)) || $current_user_role!=1 ? true : false
                                ),
                                array(
                                    'type' => 'input',
                                    'label' => 'Manomissione',
                                    'name' => 'price_manumission_customer',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_manumission_customer'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => $recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor) ? true : false
                                )
                            )
                        ),
                        array(
                            'label' => 'Priorità',
                            'subfields' => array(
                                array(
                                    'type' => 'input',
                                    'label' => 'Priorità',
                                    'name' => 'price_priority_owner',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_priority_owner'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => ($recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor)) || $current_user_role!=1 ? true : false
                                ),
                                array(
                                    'type' => 'input',
                                    'label' => 'Priorità',
                                    'name' => 'price_priority_customer',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_priority_customer'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => $recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor) ? true : false
                                )
                            )
                        ),
                        array(
                            'label' => 'Sconto',
                            'subfields' => array(
                                array(
                                    'type' => 'input',
                                    'label' => 'Sconto',
                                    'name' => 'price_discount_owner',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_discount_owner'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => ($recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor)) || $current_user_role!=1 ? true : false
                                ),
                                array(
                                    'type' => 'input',
                                    'label' => 'Sconto',
                                    'name' => 'price_discount_customer',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_discount_customer'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => $recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor) ? true : false
                                )
                            )
                        ),
                        array(
                            'label' => 'Totale',
                            'subfields' => array(
                                array(
                                    'type' => 'input',
                                    'label' => 'Totale',
                                    'name' => 'price_total_owner',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_total_owner'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => true
                                ),
                                array(
                                    'type' => 'input',
                                    'label' => 'Totale',
                                    'name' => 'price_total_customer',
                                    'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_total_customer'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                                    'required' => true,
                                    'append' => '€',
                                    'css_class' => 'text-right',
                                    'html_type' => 'number',
                                    'row_css_class' => 'col-12',
                                    'readonly' => true
                                )
                            )
                        ),
                    ),/*
                    'extra_fields_1' => array(
                        'type' => 'input',
                        'label' => 'Totale',
                        'name' => 'price_negative_recovery',
                        'value' => $recovery_id ? $kodeClass->formatPrice($recovery_arr['price_negative_recovery'], null, 2, '.','') : $kodeClass->formatPrice(0, null, 2, '.',''),
                        'required' => true,
                        'append' => '€',
                        'css_class' => 'text-right',
                        'html_type' => 'number',
                        'row_css_class' => 'col-12',
                        'readonly' => $recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor) ? true : false
                    ),*/
                    'extra_fields_2' => array(
                        'type' => 'checkbox',
                        'label' => 'Prezzi visibili al cliente',
                        'name' => 'price_public',
                        'value' => 1,
                        'checked' => $recovery_id ? $recovery_arr['price_public'] : true,
                        'required' => false,
                        'readonly' => $recovery_id && !in_array($recovery_arr['status_id'], $editPricesFor) ? true : false
                    )
                )
            )
        ),
        'fieldset_questionario' => array(
            'legend' => 'Questionario',
            'card' => array(
                array(
                    'label' => 'Dispositivo',
                    'fields' => array(
                        array(
                            'type' => 'checkbox',
                            'label' => 'Raid',
                            'name' => 'raid',
                            'value' => 1,
                            'checked' => $recovery_id ? $recovery_arr['raid'] : false,
                            'row_css_class' => 'col-12 col-lg-4',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'break'
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Produttore',
                            'name' => 'brand_name',
                            'value' => $recovery_id ? $recovery_arr['brand_name'] : '',
                            'required' => true,
                            'autocomplete' => $brand_arr,
                            'row_css_class' => 'col-12 col-lg-4',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Modello',
                            'name' => 'model_name',
                            'value' => $recovery_id ? $recovery_arr['model_name'] : '',
                            'required' => true,
                            'autocomplete' => $model_arr,
                            'row_css_class' => 'col-12 col-lg-4',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'S/N',
                            'name' => 'recovery_sn',
                            'value' => $recovery_id ? $recovery_arr['recovery_sn'] : '',
                            'required' => true,
                            'row_css_class' => 'col-12 col-lg-4',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'select',
                            'label' => 'Sistema operativo',
                            'name' => 'os_id',
                            'options' => $osSelect,
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'select',
                            'label' => 'Formato disco',
                            'name' => 'diskformat_id',
                            'options' => $diskformatSelect,
                            'required' => true,
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                    )
                ),
                array(
                    'label' => 'Malfunzionamento',
                    'fields' => array(
                        array(
                            'type' => 'multiselect',
                            'label' => 'Tipo di malfunzionamento',
                            'name' => 'issue_id',
                            'required' => true,
                            'options' => $issueSelect,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false,
                            'input_type' => 'checkbox'
                        ),
                        array(
                            'type' => 'textarea',
                            'label' => 'Descrivi il malfunzionamento (quando e in che circostanze)',
                            'name' => 'recovery_malfunction',
                            'value' => $recovery_id ? $recovery_arr['recovery_malfunction'] : '',
                            'required' => true,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'textarea',
                            'label' => 'Descrivi eventuali tentativi già effettuati',
                            'name' => 'recovery_attempts',
                            'value' => $recovery_id ? $recovery_arr['recovery_attempts'] : '',
                            'required' => true,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'textarea',
                            'label' => 'Descrivi i dati più importanti da recuperare',
                            'name' => 'recovery_important_data',
                            'value' => $recovery_id ? $recovery_arr['recovery_important_data'] : '',
                            'required' => true,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'textarea',
                            'label' => 'Ulteriori informazioni',
                            'name' => 'recovery_other_info',
                            'value' => $recovery_id ? $recovery_arr['recovery_other_info'] : '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                    )
                )
            )
        ),
        'fieldset_contratti' => array(
            'legend' => 'Preventivo e contratti',
            'card' => array(
                array(
                    'label' => 'Contratto partner',
                    'fields' => array(
                        array(
                            'type' => 'file',
                            'label' => 'Upload contratto firmato',
                            'name' => 'owner_signed',
                            'value' => '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'PDF, JPG, PNG, GIF. Max ' . $kodeClass->file_upload_max_size(),
                            'accept' => 'application/pdf,image/*',
                            'file_limit' => 1,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files' => $attachments['owner_signed']
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Firmato da',
                            'name' => 'owner_signed_by',
                            'value' => $recovery_id ? $recovery_arr['owner_signed_by'] : '',
                            'required' => false
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Firmato il',
                            'name' => 'owner_signed_on',
                            'value' => $recovery_id ? $recovery_arr['owner_signed_on'] : '',
                            'required' => false,
                            'datepicker' => true
                        ),
                    ),
                    'attachment_type' => 'owner_pdf',
                    'attachments' => $attachments['owner_pdf'],
                    'sendto' => 'owner',
                    'sent_date' => $recovery_id ? $recovery_arr['owner_pdf_sent'] : '',
                    'css_class' => $current_user_role==1 ? 'd-none' : ''
                ),
                array(
                    'label' => 'Contratto cliente',
                    'fields' => array(
                        array(
                            'type' => 'checkbox',
                            'label' => 'Visualizza preventivo stimato',
                            'name' => 'customer_pdf_showprice',
                            'value' => 1,
                            'checked' => $recovery_id ? $recovery_arr['customer_pdf_showprice'] : true,
                            'required' => false,
                            'readonly' => false
                        ),
                        array(
                            'type' => 'file',
                            'label' => 'Upload contratto firmato',
                            'name' => 'customer_signed',
                            'value' => '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'PDF, JPG, PNG, GIF. Max ' . $kodeClass->file_upload_max_size(),
                            'accept' => 'application/pdf,image/*',
                            'file_limit' => 1,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files' => $attachments['customer_signed']
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Firmato da',
                            'name' => 'customer_signed_by',
                            'value' => $recovery_id ? $recovery_arr['customer_signed_by'] : '',
                            'required' => false
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Firmato il',
                            'name' => 'customer_signed_on',
                            'value' => $recovery_id ? $recovery_arr['customer_signed_on'] : '',
                            'required' => false,
                            'datepicker' => true
                        ),
                    ),
                    'attachment_type' => 'customer_pdf',
                    'attachments' => $attachments['customer_pdf'],
                    'sendto' => 'customer',
                    'sent_date' => $recovery_id ? $recovery_arr['customer_pdf_sent'] : ''
                ),
                array(
                    'label' => 'Preventivo',
                    'fields' => array(
                        array(
                            'type' => 'checkbox',
                            'label' => 'Visualizza preventivo stimato',
                            'name' => 'quote_pdf_showprice',
                            'value' => 1,
                            'checked' => $recovery_id ? $recovery_arr['quote_pdf_showprice'] : true,
                            'required' => false,
                            'readonly' => false
                        ),
                        array(
                            'type' => 'file',
                            'label' => 'Upload preventivo firmato',
                            'name' => 'quote_signed',
                            'value' => '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'PDF, JPG, PNG, GIF. Max ' . $kodeClass->file_upload_max_size(),
                            'accept' => 'application/pdf,image/*',
                            'file_limit' => 1,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files' => $attachments['quote_signed']
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Firmato da',
                            'name' => 'quote_signed_by',
                            'value' => $recovery_id ? $recovery_arr['quote_signed_by'] : '',
                            'required' => false
                        ),
                        array(
                            'type' => 'input',
                            'label' => 'Firmato il',
                            'name' => 'quote_signed_on',
                            'value' => $recovery_id ? $recovery_arr['quote_signed_on'] : '',
                            'required' => false,
                            'datepicker' => true
                        ),
                        array(
                            'type' => 'wysiwyg',
                            'label' => 'Analisi preliminare',
                            'name' => 'quote_analysis',
                            'value' => $recovery_id ? html_entity_decode($recovery_arr['quote_analysis']) : '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'wysiwyg',
                            'label' => 'Procedura utilizzata',
                            'name' => 'quote_procedure',
                            'value' => $recovery_id ? html_entity_decode($recovery_arr['quote_procedure']) : '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                        array(
                            'type' => 'wysiwyg',
                            'label' => 'Conclusioni',
                            'name' => 'quote_conclusions',
                            'value' => $recovery_id ? html_entity_decode($recovery_arr['quote_conclusions']) : '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'readonly' => !in_array($current_user_role, $roleCanEdit) ? true : false
                        ),
                    ),
                    'attachment_type' => 'quote_pdf',
                    'attachments' => $attachments['quote_pdf'],
                    'sendto' => 'quote',
                    'sent_date' => $recovery_id ? $recovery_arr['quote_pdf_sent'] : '',
                ),
            )
        ),
        'fieldset_file' => array(
            'legend' => 'File',
            'card' => array(
                array(
                    'label' => 'Documenti logistici',
                    'fields' => array(
                        array(
                            'type' => 'file',
                            'label' => 'DDT di ritiro',
                            'name' => 'attachment_shipping_1',
                            'value' => '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'PDF, JPG, PNG, GIF. Max ' . $kodeClass->file_upload_max_size(),
                            'accept' => 'application/pdf,image/*',
                            'file_limit' => 1,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files' => $attachments['attachment_shipping_1']
                        ),
                        array(
                            'type' => 'file',
                            'label' => 'DDT di consegna',
                            'name' => 'attachment_shipping_2',
                            'value' => '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'PDF, JPG, PNG, GIF. Max ' . $kodeClass->file_upload_max_size(),
                            'accept' => 'application/pdf,image/*',
                            'file_limit' => 1,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files' => $attachments['attachment_shipping_2']
                        ),
                        array(
                            'type' => 'file',
                            'label' => 'DDT di invio a laboratorio',
                            'name' => 'attachment_shipping_lab',
                            'value' => '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'PDF, JPG, PNG, GIF. Max ' . $kodeClass->file_upload_max_size(),
                            'accept' => 'application/pdf,image/*',
                            'file_limit' => 1,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files' => $attachments['attachment_shipping_lab']
                        ),
                    ),
                ),
                array(
                    'label' => 'Altro',
                    'fields' => array(
                        array(
                            'type' => 'file',
                            'label' => 'Rapporto',
                            'name' => 'attachment_report',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'Max ' . $kodeClass->file_upload_max_size(),
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'file_limit' => 1,
                            'files' => $attachments['attachment_report']
                        ),
                        array(
                            'type' => 'file',
                            'label' => 'Altro',
                            'name' => 'attachment_other',
                            'value' => '',
                            'required' => false,
                            'row_css_class' => 'col-12',
                            'help_text' => 'Max ' . $kodeClass->file_upload_max_size(),
                            'multiple' => true,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files' => $attachments['attachment_other']
                        ),
                        array(
                            'type'            => 'file',
                            'label'           => 'Filelist',
                            'name'            => 'attachment_filelist',
                            'required'        => false,
                            'row_css_class'   => 'col-12',
                            'help_text'       => 'Max ' . $kodeClass->file_upload_max_size(),
                            'accept'          => 'application/pdf,image/*,text/html',
                            'file_limit'      => 1,
                            'upload_max_size' => $kodeClass->file_upload_max_size(false),
                            'files'           => $attachments['attachment_filelist']
                        ),
                    ),
                ),
            )
        ),
        'messages' => $pageMessages
    ),
    'timestamp' => time()
);

// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//






require_once __DIR__.'/lib/render.php';
