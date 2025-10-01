<?php
//
// Include bootstrap
//

$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';

//
// Access permissions
//

$current_user_role = $kodeClass->userGetGroup();
$current_user_id = $kodeClass->userGetId();

$action = $kodeClass->sanitize('post', 'action', 'string');

switch( $action ){
    case 'get_reseller_customers':
        if ($current_user_role==1 || $current_user_role==2){

            $user_id = $kodeClass->sanitize('post', 'user_id', 'int');
            $selected_id = $kodeClass->sanitize('post', 'selected_id', 'int');

            if($user_id){
                $customer = $kodeClass->dbQuery("SELECT u.user_id, m1.meta_value AS nicename FROM sos_user u LEFT JOIN sos_usermeta as m1 ON u.user_id = m1.user_id WHERE usergroup_id IN (3) AND user_active=1 AND m1.meta_key = 'nicename' AND parent_id=$user_id ORDER BY usergroup_id ASC, m1.meta_value ASC");
                $customer_arr = $kodeClass->fetchResults($customer);

                $customerSelect = array(array(
                    'value' => '',
                    'label' => 'Seleziona'
                ));

                foreach($customer_arr as $item){
                    if( $item['user_id']==$selected_id ){
                        $selected = true;
                    }
                    else{
                        $selected = false;
                    }

                    array_push(
                        $customerSelect,
                        array(
                            'value' => $item['user_id'],
                            'label' => $item['nicename'],
                            'selected' => $selected
                        )
                    );
                }

                $kodeClass->sendJsonSuccess( $customerSelect );
            }
            else {
                $kodeClass->sendJsonError();
            }
        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'get_customer_data':
        if ($current_user_role==1 || $current_user_role==2){

            $user_id = $kodeClass->sanitize('post', 'user_id', 'int');

            if($user_id){
                if($current_user_role!=1){
                    $query = 'SELECT user_id FROM sos_user WHERE user_id=? AND parent_id=? LIMIT 1';
                    $values = array( $user_id, $current_user_id );
                    $user = $kodeClass->dbPreparedQuery($query, $values);

                    if($user->num_rows==0){
                        $kodeClass->sendJsonError();
                    }
                }

                $query = 'SELECT user_id, user_email FROM sos_user WHERE user_id=? LIMIT 1';
                $values = array( $user_id );
                $customer = $kodeClass->dbPreparedQuery($query, $values);
                $customer_arr = $kodeClass->fetchResults($customer);

                $customer_arr[0]['id']              = $user_id;
                $customer_arr[0]['nicename']        = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'nicename');
                $customer_arr[0]['company_name']    = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'company_name');
                $customer_arr[0]['firstname']       = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'firstname');
                $customer_arr[0]['lastname']        = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'lastname');
                $customer_arr[0]['telephone']       = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'telephone');
                $customer_arr[0]['address']         = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'address');
                $customer_arr[0]['address_zip']     = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'address_zip');
                $customer_arr[0]['address_city']    = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'address_city');
                $customer_arr[0]['address_state']   = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'address_state');
                $customer_arr[0]['address_country'] = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'address_country');
                $customer_arr[0]['vat']             = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'vat');
                $customer_arr[0]['sdi']             = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'sdi');
                $customer_arr[0]['fiscalcode']      = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'fiscalcode');
                $customer_arr[0]['note']            = $kodeClass->userGetMeta($customer_arr[0]['user_id'], 'note');

                if($customer_arr[0]['address_country']) {
                    $query = 'SELECT name, native_name FROM sos_country WHERE id=? LIMIT 1';
                    $values = array($customer_arr[0]['address_country']);
                    $country = $kodeClass->dbPreparedQuery($query, $values);
                    $country_arr = $kodeClass->fetchResults($country);

                    $customer_arr[0]['address_country'] = $country_arr[0]['name'];
                }

                $kodeClass->sendJsonSuccess( $customer_arr[0] );
            }
            else{
                $kodeClass->sendJsonError();
            }
        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'get_contract_priorities':
        if ($current_user_role==1 || $current_user_role==2){

            $contract_id = $kodeClass->sanitize('post', 'contract_id', 'int');
            $selected_id = $kodeClass->sanitize('post', 'selected_id', 'int');

            if($contract_id){
                $priority = $kodeClass->dbQuery("SELECT priority_id, priority_name FROM sos_priority WHERE contract_id=$contract_id ORDER BY priority_name ASC");
                $priority_arr = $kodeClass->fetchResults($priority);

                $prioritySelect = array(array(
                    'value' => '',
                    'label' => 'Seleziona'
                ));

                foreach($priority_arr as $item){
                    if( $item['priority_id']==$selected_id ){
                        $selected = true;
                    }
                    else{
                        $selected = false;
                    }

                    array_push(
                        $prioritySelect,
                        array(
                            'value' => $item['priority_id'],
                            'label' => $item['priority_name'],
                            'selected' => $selected
                        )
                    );
                }

                $kodeClass->sendJsonSuccess( $prioritySelect );
            }
            else {
                $kodeClass->sendJsonError();
            }
        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'get_devices':
        if ($current_user_role==1 || $current_user_role==2){

            $dfamily_id = $kodeClass->sanitize('post', 'dfamily_id', 'int');
            $selected_id = $kodeClass->sanitize('post', 'selected_id', 'int');

            if($dfamily_id){
                $device = $kodeClass->dbQuery("SELECT device_id, device_name FROM sos_device WHERE dfamily_id=$dfamily_id ORDER BY device_name ASC");
                $device_arr = $kodeClass->fetchResults($device);

                $deviceSelect = array(array(
                    'value' => '',
                    'label' => 'Seleziona'
                ));

                foreach($device_arr as $item){
                    if( $item['device_id']==$selected_id ){
                        $selected = true;
                    }
                    else{
                        $selected = false;
                    }

                    array_push(
                        $deviceSelect,
                        array(
                            'value' => $item['device_id'],
                            'label' => $item['device_name'],
                            'selected' => $selected
                        )
                    );
                }

                $kodeClass->sendJsonSuccess( $deviceSelect );
            }
            else {
                $kodeClass->sendJsonError();
            }
        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'get_prices':
        if ($current_user_role==1 || $current_user_role==2){

            $device_id = $kodeClass->sanitize('post', 'device_id', 'int');
            $priority_id = $kodeClass->sanitize('post', 'priority_id', 'int');
            $type_id = $kodeClass->sanitize('post', 'type_id', 'int');
            $recovery_size = $kodeClass->sanitize('post', 'recovery_size', 'string');
            $reseller_id = $kodeClass->sanitize('post', 'reseller_id', 'int');

            if($device_id && $priority_id && $type_id && $recovery_size){
                $price['customer'] = $kodeClass->sosGetPrice($device_id, $priority_id, $type_id, $recovery_size) * 100;
                $price['reseller'] = $kodeClass->sosGetResellerPrice($price['customer'], $reseller_id);

                $price['customer'] = $kodeClass->formatPrice($price['customer'], null, 2, '.','');
                $price['reseller'] = $kodeClass->formatPrice($price['reseller'], null, 2, '.','');

                $kodeClass->sendJsonSuccess( $price );
            }
            else {
                $kodeClass->sendJsonError();
            }
        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'get_recreate_pdf':
        if ($current_user_role==1 || $current_user_role==2){

            $attachment_id = $kodeClass->sanitize('post', 'attachment_id', 'int');
            $attachment_type = $kodeClass->sanitize('post', 'attachment_type', 'string');

            if ( $current_user_role==1 ) {
                $query = 'SELECT a.recovery_id FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND attachment_id=?';
                $values = array(
                    $attachment_id
                );
            }
            elseif ( $current_user_role==2 ){
                $query = 'SELECT a.recovery_id FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND attachment_id=? AND recovery_owner=?';
                $values = array(
                    $attachment_id,
                    $current_user_id
                );
            }

            $attachment = $kodeClass->dbPreparedQuery($query, $values);
            if ($attachment->num_rows==0) {
                $kodeClass->sendJsonError();
            }
            else{
                $attachment_arr = $kodeClass->fetchResults($attachment);

                $kodeClass->sosRecoveryPDF($attachment_arr[0]['recovery_id'], $attachment_type);
                $kodeClass->sendJsonSuccess();
            }
        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'get_send_pdf':
        if ($current_user_role==1 || $current_user_role==2){

            $recovery_id = $kodeClass->sanitize('post', 'recovery_id', 'int');
            $send = $kodeClass->sanitize('post', 'send', 'string');

            if ($send=='customer_pdf'){
                $attachment_type = 'customer_pdf';
            }
            elseif ($send=='owner_pdf'){
                $attachment_type = 'owner_pdf';
            }
            elseif ($send=='quote_pdf'){
                $attachment_type = 'quote_pdf';
            }
            elseif ($send=='lab_pdf'){
                $attachment_type = 'lab_pdf';
            }

            if ( $current_user_role==1 ) {
                if ($send=='quote_pdf'){
                    $query = 'SELECT a.recovery_id, attachment_id, attachment_filename, attachment_type, recovery_customer, recovery_owner, recovery_no FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND attachment_type IN ("quote_pdf", "attachment_report")';
                    $values = array(
                        $recovery_id
                    );
                }
                elseif($send=='lab_pdf'){
                    $query = 'SELECT a.recovery_id, attachment_id, attachment_filename, attachment_type, recovery_customer, recovery_lab, recovery_owner, recovery_no FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND attachment_type IN ("lab_pdf", "attachment_shipping_lab")';
                    $values = array(
                        $recovery_id
                    );
                }
                else{
                    $query = 'SELECT a.recovery_id, attachment_id, attachment_filename, attachment_type, recovery_customer, recovery_owner, recovery_no FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND attachment_type=?';
                    $values = array(
                        $recovery_id,
                        $attachment_type
                    );
                }
            }
            elseif ( $current_user_role==2 ){
                if ($send=='quote_pdf') {
                    $query = 'SELECT a.recovery_id, attachment_id, attachment_filename, recovery_customer, recovery_owner, recovery_no FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND recovery_owner=? AND attachment_type IN ("quote_pdf", "attachment_report")';
                    $values = array(
                        $recovery_id,
                        $current_user_id
                    );
                }
                elseif ($send=='lab_pdf') {
                    $query = 'SELECT a.recovery_id, attachment_id, attachment_filename, recovery_customer, recovery_owner, recovery_lab, recovery_no FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND recovery_owner=? AND attachment_type IN ("lab_pdf", "attachment_shipping_lab")';
                    $values = array(
                        $recovery_id,
                        $current_user_id
                    );
                }
                else{
                    $query = 'SELECT a.recovery_id, attachment_id, attachment_filename, attachment_type, recovery_customer, recovery_owner, recovery_no FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND r.recovery_id=? AND recovery_owner=? AND attachment_type=?';
                    $values = array(
                        $recovery_id,
                        $current_user_id,
                        $attachment_type
                    );
                }
            }

            $attachment = $kodeClass->dbPreparedQuery($query, $values);
            if ($attachment->num_rows==0) {
                if ( $current_user_role==1 ) {
                    $query_check = 'SELECT r.recovery_id FROM sos_recovery r WHERE r.recovery_id=?';
                    $values_check = array(
                        $recovery_id
                    );
                }
                elseif ( $current_user_role==2 ){
                    $query_check = 'SELECT r.recovery_id FROM sos_recovery r WHERE r.recovery_id=? AND recovery_owner=?';
                    $values_check = array(
                        $recovery_id,
                        $current_user_id
                    );
                }

                $attachment_check = $kodeClass->dbPreparedQuery($query_check, $values_check);
                if ($attachment_check->num_rows>0) {
                    $kodeClass->sosRecoveryPDF($recovery_id, $attachment_type);
                }
                else{
                    $kodeClass->sendJsonError();
                }

                $attachment = $kodeClass->dbPreparedQuery($query, $values);
            }

            $attachment_arr = $kodeClass->fetchResults($attachment);

            if ($send=='quote_pdf' && count($attachment_arr)!=2){
                $kodeClass->sosRecoveryPDF($recovery_id, $attachment_type);
                $kodeClass->sendJsonError('Caricare report');
            }
            if ($send=='lab_pdf' && count($attachment_arr)!=2){
                $kodeClass->sosRecoveryPDF($recovery_id, $attachment_type);
                $kodeClass->sendJsonError('Caricare DDT');
            }

            if ($send=='customer_pdf'){
                $user_id = $attachment_arr[0]['recovery_customer'];
            }
            elseif ($send=='owner_pdf'){
                $user_id = $attachment_arr[0]['recovery_owner'];
            }
            elseif ($send=='quote_pdf'){
                $user_id = $attachment_arr[0]['recovery_customer'];
            }
            elseif ($send=='lab_pdf'){
                $user_id = $attachment_arr[0]['recovery_lab'];
            }

            $query = 'SELECT user_email, meta_value AS nicename FROM sos_user, sos_usermeta WHERE sos_user.user_id=? AND sos_user.user_id=sos_usermeta.user_id AND meta_key="nicename"';
            $values = array(
                $user_id
            );
            $user = $kodeClass->dbPreparedQuery($query, $values);
            if ($user->num_rows==0) {
                $kodeClass->sendJsonError();
            }
            $user_arr = $kodeClass->fetchResults($user);

            $recipients = array(array('email' => $user_arr[0]['user_email']));

            $attachments = array();
            foreach($attachment_arr as $item) {
                if($item['attachment_type']!='attachment_report' && $item['attachment_type']!='attachment_shipping_lab'){
                    $path = __DIR__ . '/uploads/' . $kodeClass->makeSlugs($item['recovery_no']) . '/' . $item['attachment_filename'];
                }
                else{
                    $filename = pathinfo($item['attachment_filename'], PATHINFO_FILENAME);
                    $extension = pathinfo($item['attachment_filename'], PATHINFO_EXTENSION);

                    $path = __DIR__ . '/uploads/' . $kodeClass->makeSlugs($item['recovery_no']) . '/' . $item['attachment_id'] . '-' . $kodeClass->makeSlugs($filename). '.' . $extension;;
                }

                array_push($attachments, array(
                    'path' => $path,
                    'filename' => $item['attachment_filename'],
                ));
            }

            if ($send=='customer_pdf' || $send=='owner_pdf'){
                $subject = 'Contratto - Data recovery ' . $attachment_arr[0]['recovery_no'];
                $body = 'Buongiorno,<br> in allegato il contratto relativo al suo data recovery ' . $attachment_arr[0]['recovery_no'] . ' da sottoscrivere e restituire.<br><br>Cordiali saluti.';
            }
            elseif ($send=='quote_pdf'){
                $subject = 'Preventivo - Data recovery ' . $attachment_arr[0]['recovery_no'];
                $body = 'Buongiorno,<br> siamo lieti di informarla che l\'analisi del dispositivo ha avuto esito positivo.<br> In allegato troverà:<br>- lista dei file recuperabili<br>- preventivo da restituire firmato<br><br>Cordiali saluti.';
            }
            elseif ($send=='lab_pdf'){
                $subject = 'Richiesta recupero ' . $attachment_arr[0]['recovery_no'];
                $body = 'Gentile ' . $user_arr[0]['nicename'] . ', vi inoltriamo la documentazione relativa al recupero da gestire.<br><br>Cordiali saluti.';
            }

            array_push($recipients, array(array('name' => $kodeClass->configGet('site_name')), 'email' => $kodeClass->configGet('site_email')));

            if ($kodeClass->mailSend($subject, $body, $recipients, $attachments, $recovery_id)){
                $date = date("Y-m-d H:i:s");

                if ($send=='customer_pdf'){
                    $query = 'UPDATE sos_recovery SET customer_pdf_sent=? WHERE recovery_id=?';
                }
                elseif ($send=='owner_pdf'){
                    $query = 'UPDATE sos_recovery SET owner_pdf_sent=? WHERE recovery_id=?';
                }
                elseif ($send=='quote_pdf'){
                    $query = 'UPDATE sos_recovery SET quote_pdf_sent=? WHERE recovery_id=?';
                }
                elseif ($send=='lab_pdf'){
                    $query = 'UPDATE sos_recovery SET lab_pdf_sent=? WHERE recovery_id=?';
                }
                $values = array(
                    $date,
                    $attachment_arr[0]['recovery_id']
                );
                $kodeClass->dbPreparedQuery($query, $values);

                $kodeClass->sendJsonSuccess( array($date) );
            }
            else{
                $kodeClass->sendJsonError();
            }
        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'set_multiselect':
        if ($current_user_role==1 || $current_user_role==2){

            $field = $kodeClass->sanitize('post', 'field', 'string');
            $value = $kodeClass->sanitize('post', 'value', 'string');

            if($field=='issue_id' && !empty($value)) {
                $query = "INSERT INTO sos_issue (issue_name) VALUES (?)";
                $values = array($value);
                $kodeClass->dbPreparedQuery($query, $values);

                $query = 'SELECT issue_name AS label, issue_id AS value FROM sos_issue ORDER BY issue_name DESC';
                $values = array();
                $issues = $kodeClass->dbPreparedQuery($query, $values);
                $issues_arr = $kodeClass->fetchResults($issues);

                $kodeClass->sendJsonSuccess( $issues_arr );
            }
            else{
                $kodeClass->sendJsonError();
            }


        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'delete_multiselect':
        if ($current_user_role==1 || $current_user_role==2){

            $field = $kodeClass->sanitize('post', 'field', 'string');
            $id = $kodeClass->sanitize('post', 'id', 'string');

            if($field=='issue_id' && !empty($id)) {
                $query = "DELETE FROM sos_issue WHERE issue_id=?";
                $values = array($id);
                $kodeClass->dbPreparedQuery($query, $values);

                $query = 'SELECT issue_name AS label, issue_id AS value FROM sos_issue ORDER BY issue_name DESC';
                $values = array();
                $issues = $kodeClass->dbPreparedQuery($query, $values);
                $issues_arr = $kodeClass->fetchResults($issues);

                $kodeClass->sendJsonSuccess( $issues_arr );
            }
            else{
                $kodeClass->sendJsonError();
            }


        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    case 'get_stats':
        if ($current_user_role==1 || $current_user_role==2){

            $dateFrom = $kodeClass->sanitize('post', 'date_from', 'string');
            $dateTo = $kodeClass->sanitize('post', 'date_to', 'string');

            $dateFrom = str_replace('/', '-', $dateFrom);
            $dateTo = str_replace('/', '-', $dateTo);

            $dateFrom = $dateFrom . ' 01:00:00';
            $dateTo = $dateTo . ' 01:00:00';

            if(!empty($dateFrom) && !empty($dateTo)) {
                $stats = $kodeClass->sosGetStats($dateFrom, $dateTo);

                $kodeClass->sendJsonSuccess( $stats );
            }
            else{
                $kodeClass->sendJsonError();
            }

        }
        else{
            $kodeClass->sendJsonError();
        }

        break;
    default:
        $kodeClass->sendJsonError();

        break;
}