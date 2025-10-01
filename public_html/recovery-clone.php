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

$current_user_id = $kodeClass->userGetId();
$current_user_role = $kodeClass->userGetGroup();

if ( !($current_user_role==1 || $current_user_role==2) ) {
    $kodeClass->redirect(kode_vars['base_url']);
}

//
// Global query
//

$id = $kodeClass->sanitize('get', 'id', 'int');

if($id){
    if ($current_user_role != 1) {
        $query = 'SELECT recovery_id, recovery_no, recovery_created, recovery_modified, recovery_owner, recovery_customer, recovery_lab, rif_interno, status_id, r.priority_id, contract_id, d.device_id, dfamily_id, type_id, recovery_size, recovery_manipulation, recovery_history, price_diagnosis_owner, price_recovery_owner, price_manumission_owner, price_priority_owner, price_discount_owner, price_total_owner, price_diagnosis_customer, price_recovery_customer, price_manumission_customer, price_priority_customer, price_discount_customer, price_total_customer, price_negative_recovery, price_public, raid, r.brand_id, recovery_sn, os_id, diskformat_id, issue_id, recovery_malfunction, recovery_attempts, recovery_important_data, recovery_other_info, owner_pdf_sent, owner_signed_by, owner_signed_on, customer_pdf_sent, customer_signed_by, customer_signed_on, customer_pdf_showprice, quote_pdf_showprice, quote_pdf_sent, quote_signed_by, quote_signed_on, brand_name, r.model_id, model_name, quote_analysis, quote_procedure, quote_conclusions, lab_pdf_sent, statuslab_id FROM sos_recovery r, sos_priority p, sos_device d, sos_brand b, sos_model m WHERE r.priority_id=p.priority_id AND r.device_id=d.device_id AND r.brand_id=b.brand_id AND r.model_id=m.model_id AND recovery_id=? AND recovery_owner=? LIMIT 1';
        $values = array($id, $current_user_id);
    } else {
        $query = 'SELECT recovery_id, recovery_no, recovery_created, recovery_modified, recovery_owner, recovery_customer, recovery_lab, rif_interno, status_id, r.priority_id, contract_id, d.device_id, dfamily_id, type_id, recovery_size, recovery_manipulation, recovery_history, price_diagnosis_owner, price_recovery_owner, price_manumission_owner, price_priority_owner, price_discount_owner, price_total_owner, price_diagnosis_customer, price_recovery_customer, price_manumission_customer, price_priority_customer, price_discount_customer, price_total_customer, price_negative_recovery, price_public, raid, r.brand_id, recovery_sn, os_id, diskformat_id, issue_id, recovery_malfunction, recovery_attempts, recovery_important_data, recovery_other_info, owner_pdf_sent, owner_signed_by, owner_signed_on, customer_pdf_sent, customer_signed_by, customer_signed_on, customer_pdf_showprice, quote_pdf_showprice, quote_pdf_sent, quote_signed_by, quote_signed_on, brand_name, r.model_id, model_name, quote_analysis, quote_procedure, quote_conclusions, lab_pdf_sent, statuslab_id FROM sos_recovery r, sos_priority p, sos_device d, sos_brand b, sos_model m WHERE r.priority_id=p.priority_id AND r.device_id=d.device_id AND r.brand_id=b.brand_id AND r.model_id=m.model_id AND recovery_id=? LIMIT 1';
        $values = array($id);
    }

    $recovery = $kodeClass->dbPreparedQuery($query, $values);
    if ($recovery->num_rows>0) {
        $recovery_arr = $kodeClass->fetchResults($recovery)[0];
    }
    else{
        $kodeClass->redirect(kode_vars['base_url']);
    }

    $data['recovery_history'] = serialize(array(
        array(
            'status_id' => $recovery_arr['status_id'],
            'date' => date('Y-m-d H:i:s'),
        )
    ));

    $data['recovery_created'] = $recovery_arr['recovery_created'];
    $data['recovery_modified'] = date('Y-m-d H:i:s');

    $data['recovery_owner'] = $recovery_arr['recovery_owner'];
    $data['recovery_customer'] = $recovery_arr['recovery_customer'];
    $data['recovery_lab'] = $recovery_arr['recovery_lab'];

    $data['rif_interno'] = $recovery_arr['rif_interno'];

    $data['status_id'] = $recovery_arr['status_id'];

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
    $data['brand_id'] = $recovery_arr['brand_id'];
    $data['brand_name'] = $recovery_arr['brand_name'];
    $data['model_id'] = $recovery_arr['model_id'];
    $data['model_name'] = $recovery_arr['model_name'];
    $data['recovery_sn'] = $recovery_arr['recovery_sn'];
    $data['os_id'] = $recovery_arr['os_id'];
    $data['diskformat_id'] = $recovery_arr['diskformat_id'];

    $data['issue_id'] = $recovery_arr['issue_id'];
    $data['recovery_malfunction'] = $recovery_arr['recovery_malfunction'];
    $data['recovery_attempts'] = $recovery_arr['recovery_attempts'];
    $data['recovery_important_data'] = $recovery_arr['recovery_important_data'];
    $data['recovery_other_info'] = $recovery_arr['recovery_other_info'];

    $data['owner_pdf_sent'] = $recovery_arr['owner_pdf_sent'];
    $data['owner_signed_by'] = $recovery_arr['owner_signed_by'];
    $data['owner_signed_on'] = $recovery_arr['owner_signed_on'];

    $data['customer_pdf_sent'] = $recovery_arr['customer_pdf_sent'];
    $data['customer_signed_by'] = $recovery_arr['customer_signed_by'];
    $data['customer_signed_on'] = $recovery_arr['customer_signed_on'];
    $data['customer_pdf_showprice'] = $recovery_arr['customer_pdf_showprice'];

    $data['quote_pdf_sent'] = $recovery_arr['quote_pdf_sent'];
    $data['quote_signed_by'] = $recovery_arr['quote_signed_by'];
    $data['quote_signed_on'] = $recovery_arr['quote_signed_on'];
    $data['quote_pdf_showprice'] = $recovery_arr['quote_pdf_showprice'];

    $data['quote_analysis'] = $recovery_arr['quote_analysis'];
    $data['quote_procedure'] = $recovery_arr['quote_procedure'];
    $data['quote_conclusions'] = $recovery_arr['quote_conclusions'];

    $data['statuslab_id'] = $recovery_arr['statuslab_id'];


    $pageMessages = $kodeClass->sosUpdateRecovery(0, $data);

    if($pageMessages[0]['success']) {
        $path = 'preventivi/';
        $pageMessages[0]['message'] = 'Preventivo duplicato con successo.';

        if($recovery_arr['status_id']!=1){
            $path = 'recuperi/';
            $pageMessages[0]['message'] = 'Recupero duplicato con successo.';
        }

        $_SESSION['page_messages'] = $pageMessages;
        $kodeClass->redirect(kode_vars['base_url'] . $path . 'modifica/' . $pageMessages[0]['id'] . '/');
    }
    else{
        $kodeClass->redirect(kode_vars['base_url']);
    }
}


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------
