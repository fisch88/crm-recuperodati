<?php

//
// Include bootstrap
//


// DEBUG

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// FINE DEBUG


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

if ( $current_user_role!=3 || $recovery_id!=$_SESSION['user']['recovery_id'] ) {
    $kodeClass->redirect(kode_vars['base_url'].'account/logout/');
}

//
// Get recovery data
//

if ($recovery_id) {
    $query = 'SELECT recovery_id, recovery_no, recovery_created, recovery_modified, recovery_owner, status_id, recovery_history, contract_name, priority_name, dfamily_name, device_name, recovery_size, recovery_manipulation, type_name, price_diagnosis_customer, price_recovery_customer, price_manumission_customer, price_priority_customer, price_discount_customer, price_total_customer, price_negative_recovery, price_public, brand_name, model_name, recovery_sn, os_name, diskformat_name, issue_id, recovery_malfunction, recovery_attempts, recovery_important_data, recovery_other_info, customer_pdf_sent, customer_signed_by, customer_signed_on, customer_pdf_sent, customer_signed_by, customer_signed_on, quote_pdf_sent, quote_signed_by, quote_signed_on 
FROM sos_recovery AS r
    LEFT JOIN sos_priority AS p ON r.priority_id=p.priority_id
    LEFT JOIN sos_contract AS c ON p.contract_id=c.contract_id
    LEFT JOIN sos_device AS d ON r.device_id=d.device_id
    LEFT JOIN sos_devicefamily AS df ON d.dfamily_id=df.dfamily_id
    LEFT JOIN sos_type AS t ON r.type_id=t.type_id
    LEFT JOIN sos_brand AS b ON r.brand_id=b.brand_id
    LEFT JOIN sos_model AS m ON r.model_id=m.model_id
    LEFT JOIN sos_os AS o ON r.os_id=o.os_id
    LEFT JOIN sos_diskformat AS dif ON r.diskformat_id=dif.diskformat_id
WHERE recovery_id=?
    AND recovery_customer=?';
    $values = array($recovery_id, $current_user_id);
    $recovery = $kodeClass->dbPreparedQuery($query, $values);

    if ($recovery->num_rows>0) {
        $recovery_arr = $kodeClass->fetchResults($recovery)[0];
    }
    else{
        $kodeClass->redirect(kode_vars['base_url'].'account/logout/');
    }

    $query = 'SELECT status_id, status_name FROM sos_status  ORDER BY status_order ASC';
    $values = array();
    $status = $kodeClass->dbPreparedQuery($query, $values);
    $status_arr = $kodeClass->fetchResults($status);

    $recovery_history = unserialize($recovery_arr['recovery_history']);
    $recovery_arr['status_list'] = array();
    foreach($status_arr as $item){
        $date = '';
        $isActive = false;
        $notFound = true;

        $index = 0;
        foreach($recovery_history as $history_item){
            if($history_item['status_id']==$item['status_id']){
                $date = $history_item['date'];
                if($index==count($recovery_history)-1){
                    $isActive = true;
                };
                $notFound = false;
            }
            $index++;
        }

        if ($notFound){
            continue;
        }

        array_push($recovery_arr['status_list'], array(
            'id' => $item['status_id'],
            'label' => $item['status_name'],
            'date' => (!empty($date) && strtotime($date)) ? date('Y-m-d H:i:s', strtotime($date)) : '',
            'active' => $isActive
        ));

        if($isActive){
            break;
        }
    }

    $query = 'SELECT user_id, user_email FROM sos_user WHERE user_id=? LIMIT 1';
    $values = array( $recovery_arr['recovery_owner'] );
    $reseller = $kodeClass->dbPreparedQuery($query, $values);
    $reseller_arr = $kodeClass->fetchResults($reseller);

    $reseller_arr[0]['nicename']        = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'nicename');
    $reseller_arr[0]['company_name']    = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'company_name');
    $reseller_arr[0]['firstname']       = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'firstname');
    $reseller_arr[0]['lastname']        = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'lastname');
    $reseller_arr[0]['telephone']       = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'telephone');
    $reseller_arr[0]['address']         = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'address');
    $reseller_arr[0]['address_zip']     = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'address_zip');
    $reseller_arr[0]['address_city']    = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'address_city');
    $reseller_arr[0]['address_state']   = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'address_state');
    $reseller_arr[0]['address_country'] = $kodeClass->userGetMeta($reseller_arr[0]['user_id'], 'address_country');

    if($reseller_arr[0]['address_country']) {
        $query = 'SELECT name, native_name FROM sos_country WHERE id=? LIMIT 1';
        $values = array($reseller_arr[0]['address_country']);
        $country = $kodeClass->dbPreparedQuery($query, $values);
        $country_arr = $kodeClass->fetchResults($country);

        $reseller_arr[0]['address_country'] = $country_arr[0]['name'];
    }
    $recovery_arr['reseller'] = $reseller_arr[0];

    $recovery_arr['price_diagnosis_customer'] = $kodeClass->formatPrice($recovery_arr['price_diagnosis_customer']);
    $recovery_arr['price_recovery_customer'] = $kodeClass->formatPrice($recovery_arr['price_recovery_customer']);
    $recovery_arr['price_manumission_customer'] = $kodeClass->formatPrice($recovery_arr['price_manumission_customer']);
    $recovery_arr['price_priority_customer'] = $kodeClass->formatPrice($recovery_arr['price_priority_customer']);
    $recovery_arr['price_discount_customer'] = $kodeClass->formatPrice($recovery_arr['price_discount_customer']);
    $recovery_arr['price_total_customer'] = $kodeClass->formatPrice($recovery_arr['price_total_customer']);
    $recovery_arr['price_negative_recovery'] = $kodeClass->formatPrice($recovery_arr['price_negative_recovery']);

    if($recovery_arr['issue_id']){
        $query = "SELECT issue_id, issue_name FROM sos_issue WHERE issue_id IN(".$recovery_arr['issue_id'].")";
        $values = array();
        $issues = $kodeClass->dbPreparedQuery($query, $values);
        $issues_arr = $kodeClass->fetchResults($issues);

        $recovery_arr['issues'] = $issues_arr;
    }

    $query = "SELECT attachment_id, attachment_type, attachment_filename FROM sos_attachment WHERE recovery_id=? AND attachment_type IN('customer_pdf','customer_signed','attachment_shipping_1','attachment_shipping_2', 'attachment_report', 'attachment_report', 'attachment_other','attachment_filelist','quote_pdf', 'quote_signed')";
    $values = array($recovery_id);
    $attachments = $kodeClass->dbPreparedQuery($query, $values);
    $attachments_arr = $kodeClass->fetchResults($attachments);

    $recovery_arr['customer_pdf'] = array();
    $recovery_arr['customer_signed'] = array();
    $recovery_arr['quote_pdf'] = array();
    $recovery_arr['quote_signed'] = array();
    $recovery_arr['attachment_shipping_1'] = array();
    $recovery_arr['attachment_shipping_2'] = array();
    $recovery_arr['attachment_report'] = array();
    $recovery_arr['attachment_other'] = array();
    $recovery_arr['attachment_filelist'] = array(); 



    foreach($attachments_arr as $file){
        array_push($recovery_arr[$file['attachment_type']], array(
            'id' => $file['attachment_id'],
            'name' => $file['attachment_filename'],
        ));
    }
}
else{
    $kodeClass->redirect(kode_vars['base_url'].'account/logout/');
}

// Normalizza status.date per Twig
if (isset($recovery_arr['status_list'])) {
    foreach ($recovery_arr['status_list'] as &$statusItem) {
        if (!empty($statusItem['date']) && preg_match('/^\d{2}\/\d{2}\/\d{4} \d{2}:\d{2}$/', $statusItem['date'])) {
            $dateObj = DateTime::createFromFormat('d/m/Y H:i', $statusItem['date']);
            if ($dateObj) {
                $statusItem['date'] = $dateObj->format('Y-m-d H:i:s');
            }
        }
    }
}

$pageContent = array(
    'recovery' => $recovery_arr,
);


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
