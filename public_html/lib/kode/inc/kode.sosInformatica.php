<?php

trait kodeSos{
    public function sosGetPrice($device_id, $priority_id, $type_id, $recovery_size){
        $hardDisks = array(1,2,3,5,6);
        $ssdDisks = array(4,7,8,9,10,11,12);

        $price = 0;

        if( in_array($device_id, $hardDisks) ){
            if( $priority_id==1 ){ // Privato - Standard
                if( $recovery_size<=500 ){
                    if( $type_id==1 ){  
                        $price = 280; // logico - standard
                    }
                    elseif( $type_id==2 ){
                        $price = 540; // fisico - standard
                    }
                }
                elseif( $recovery_size>500 && $recovery_size<=1000 ){
                    if( $type_id==1 ){
                        $price = 290; // logico - standard
                    }
                    elseif( $type_id==2 ){
                        $price = 750; // fisico - standard
                    }
                }
                elseif( $recovery_size>1000 && $recovery_size<=2000 ){
                    if( $type_id==1 ){
                        $price = 320;
                    }
                    elseif( $type_id==2 ){
                        $price = 1000;
                    }
                }
                elseif( $recovery_size>2000 ){
                    if( $type_id==1 ){
                        $price = 340;
                    }
                    elseif( $type_id==2 ){
                        $price = 1350;
                    }
                }
            }
            elseif( $priority_id==2 ){ // Privato Family
                if( $recovery_size<=500 ){
                    if( $type_id==1 ){
                        $price = 280; // logico, family
                    }
                    elseif( $type_id==2 ){
                        $price = 540; // fisico, family
                    }
                }
                elseif( $recovery_size>500 && $recovery_size<=1000 ){
                    if( $type_id==1 ){
                        $price = 290;
                    }
                    elseif( $type_id==2 ){
                        $price = 750;
                    }
                }
                elseif( $recovery_size>1000 && $recovery_size<=2000 ){
                    if( $type_id==1 ){
                        $price = 320;
                    }
                    elseif( $type_id==2 ){
                        $price = 1000;
                    }
                }
                elseif( $recovery_size>2000 ){
                    if( $type_id==1 ){
                        $price = 340;
                    }
                    elseif( $type_id==2 ){
                        $price = 1350;
                    }
                }
            }
            elseif( $priority_id==3 ){ // Aziende - Standard
                if( $recovery_size<=500 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>500 && $recovery_size<=1000 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>1000 && $recovery_size<=2000 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>2000 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
            }
            elseif( $priority_id==4 ){ // Aziende - Urgente
                if( $recovery_size<=500 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>500 && $recovery_size<=1000 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>1000 && $recovery_size<=2000 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>2000 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
            }
        }
        else if( in_array($device_id, $ssdDisks) ){
            if( $priority_id==1 ){ // Privato - Standard
                if( $recovery_size<=128 ){
                    if( $type_id==1 ){
                        $price = 180;
                    }
                    elseif( $type_id==2 ){
                        $price = 350;
                    }
                }
                elseif( $recovery_size>128 && $recovery_size<=400 ){
                    if( $type_id==1 ){
                        $price = 190;
                    }
                    elseif( $type_id==2 ){
                        $price = 500;
                    }
                }
                elseif( $recovery_size>400 ){
                    if( $type_id==1 ){
                        $price = 200;
                    }
                    elseif( $type_id==2 ){
                        $price = 750;
                    }
                }
            }
            elseif( $priority_id==2 ){ // Privato Family
                if( $recovery_size<=128 ){
                    if( $type_id==1 ){
                        $price = 350;
                    }
                    elseif( $type_id==2 ){
                        $price = 420;
                    }
                }
                elseif( $recovery_size>128 && $recovery_size<=400 ){
                    if( $type_id==1 ){
                        $price = 160;
                    }
                    elseif( $type_id==2 ){
                        $price = 500;
                    }
                }
                elseif( $recovery_size>400 ){
                    if( $type_id==1 ){
                        $price = 180;
                    }
                    elseif( $type_id==2 ){
                        $price = 750;
                    }
                }
            }
            elseif( $priority_id==3 ){ // Aziende - Standard
                if( $recovery_size<=128 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>128 && $recovery_size<=400 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>400 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
            }
            elseif( $priority_id==4 ){ // Aziende - Urgente
                if( $recovery_size<=128 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>128 && $recovery_size<=400 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
                elseif( $recovery_size>400 ){
                    if( $type_id==1 ){
                    }
                    elseif( $type_id==2 ){
                    }
                }
            }
        }

        return $price;
    }

    public function sosGetResellerPrice($price, $resellerId){
        if ($resellerId) {
            $discount = $this->userGetMeta($resellerId, 'discount');
            $discount_program = $this->userGetMeta($resellerId, 'discount_program');

            if ($discount > 0) {
                $price = $price - ($price * ($discount / 100));
            }
            elseif ($discount_program) {
                $query = 'SELECT recovery_id FROM sos_recovery WHERE recovery_owner=? AND status_id NOT IN (11)';
                $values = array($resellerId);
                $checkRecoveries = $this->dbPreparedQuery($query, $values);

                if ($checkRecoveries->num_rows>0) {
                    $query = 'SELECT discount_id, discount_value FROM sos_discount WHERE discount_from<=? AND discount_to>=?';
                    $values = array($checkRecoveries->num_rows, $checkRecoveries->num_rows);
                    $discount = $this->dbPreparedQuery($query, $values);

                    if ($discount->num_rows>0) {
                        $discount_arr = $this->fetchResults($discount);
                        $discount = $discount_arr[0]['discount_value'] / 100;
                    }
                }

                $price = $price - ($price * ($discount / 100));
            }
        }

        return $price;
    }

    public function sosUpdateRecovery($id=0, $data){
        //var_dump($id);
        //print_r($data);
        //exit();

        $pageMessages = array();
        $error = false;

        foreach($data as $key=>$item){
            if($data['status_id']==1){
                $mandatoryFields = array('rif_interno', 'note_interne', 'raid', 'price_public', 'recovery_other_info', 'recovery_modified', 'owner_pdf', 'owner_pdf_sent', 'owner_signed', 'owner_signed_by', 'owner_signed_on', 'customer_pdf', 'customer_pdf_sent', 'customer_signed', 'customer_signed_by', 'customer_signed_on', 'customer_pdf_showprice', 'quote_pdf_showprice', 'quote_pdf', 'quote_pdf_sent', 'quote_signed', 'quote_signed_by', 'quote_signed_on', 'quote_analysis', 'quote_procedure', 'quote_conclusions', 'recovery_lab', 'statuslab_id');
                if($data['dfamily_id']==2 || $data['dfamily_id']==3) {
                    array_push($mandatoryFields, 'diskformat_id');
                    $data['diskformat_id'] = null;
                }

                if( !in_array($key, $mandatoryFields) && $item==='' ){
                    // echo $key . ' - ' . $item;
                    array_push($pageMessages, array(
                        'success' => false,
                        'message' => 'Si prega di compilare tutti i campi.'
                    ));
                    $error = true;
                    break;
                }
            }
        }

        if(!$error){
            $query = 'SELECT brand_id FROM sos_brand WHERE brand_name=? LIMIT 1';
            $values = array($data['brand_name']);
            $checkBrand = $this->dbPreparedQuery($query, $values);
            if ($checkBrand->num_rows==0) {
                $query = 'INSERT INTO sos_brand (brand_name) VALUES (?)';
                $values = array($data['brand_name']);
                $this->dbPreparedQuery($query, $values);

                $query = 'SELECT brand_id FROM sos_brand WHERE brand_name=? LIMIT 1';
                $values = array($data['brand_name']);
                $checkBrand = $this->dbPreparedQuery($query, $values);
            }
            $checkBrand_arr = $this->fetchResults($checkBrand);
            $data['brand_id'] = $checkBrand_arr[0]['brand_id'];

            $query = 'SELECT model_id FROM sos_model WHERE model_name=? LIMIT 1';
            $values = array($data['model_name']);
            $checkModel = $this->dbPreparedQuery($query, $values);
            if ($checkModel->num_rows==0) {
                $query = 'INSERT INTO sos_model (model_name) VALUES (?)';
                $values = array($data['model_name']);
                $this->dbPreparedQuery($query, $values);

                $query = 'SELECT model_id FROM sos_model WHERE model_name=? LIMIT 1';
                $values = array($data['model_name']);
                $checkModel = $this->dbPreparedQuery($query, $values);
            }
            $checkModel_arr = $this->fetchResults($checkModel);
            $data['model_id'] = $checkModel_arr[0]['model_id'];

            $data['price_total_owner'] = $data['price_diagnosis_customer'] + $data['price_recovery_owner'] + $data['price_manumission_owner'] + $data['price_priority_owner'] - $data['price_discount_owner'];
            $data['price_total_owner'] = $data['price_total_owner'];

            $data['price_total_customer'] = $data['price_diagnosis_customer'] + $data['price_recovery_customer'] + $data['price_manumission_customer'] + $data['price_priority_customer'] - $data['price_discount_customer'];
            $data['price_total_customer'] = $data['price_total_customer'];

            if (is_array($data['issue_id'])) {
                $data['issue_id'] = implode(',', $data['issue_id']);
            }

            if($data['owner_signed_on']){
                $date = explode('/',$data['owner_signed_on']);
                $data['owner_signed_on'] = $date[2].'/'.$date[1].'/'.$date[0];
            }
            else{
                $data['owner_signed_on'] = null;
            }

            if($data['customer_signed_on']){
                $date = explode('/',$data['customer_signed_on']);
                $data['customer_signed_on'] = $date[2].'/'.$date[1].'/'.$date[0];
            }
            else{
                $data['customer_signed_on'] = null;
            }

            if($data['quote_signed_on']){
                $date = explode('/',$data['quote_signed_on']);
                $data['quote_signed_on'] = $date[2].'/'.$date[1].'/'.$date[0];
            }
            else{
                $data['quote_signed_on'] = null;
            }

            if(!$data['price_public']){
                $data['price_public'] = 0;
            }

            if(!$data['customer_pdf_showprice']){
                $data['customer_pdf_showprice'] = 0;
            }

            if(!$data['quote_pdf_showprice']){
                $data['quote_pdf_showprice'] = 0;
            }

            if(!$data['raid']){
                $data['raid'] = 0;
            }

            if(!$data['recovery_lab']){
                $data['recovery_lab'] = null;
            }

            if(!$data['statuslab_id']){
                $data['statuslab_id'] = null;
            }

            if($id) {
                // file upload
                $this->sosAddAttachment($id, 'owner_signed', $data['owner_signed']);
                $this->sosAddAttachment($id, 'customer_signed', $data['customer_signed']);
                $this->sosAddAttachment($id, 'quote_signed', $data['quote_signed']);
                $this->sosAddAttachment($id, 'attachment_shipping_1', $data['attachment_shipping_1']);
                $this->sosAddAttachment($id, 'attachment_shipping_2', $data['attachment_shipping_2']);
                $this->sosAddAttachment($id, 'attachment_shipping_lab', $data['attachment_shipping_lab']);
                $this->sosAddAttachment($id, 'attachment_report', $data['attachment_report']);
                $this->sosAddAttachment($id, 'attachment_other', $data['attachment_other']);
                $this->sosAddAttachment($id, 'attachment_filelist', $data['attachment_filelist']);


                // file delete
                $attachment = $this->dbQuery("SELECT attachment_id, attachment_type, attachment_filename FROM sos_attachment WHERE recovery_id=$id ORDER BY attachment_id ASC");
                $attachment_arr = $this->fetchResults($attachment);
                foreach ($attachment_arr as $item) {
                    if(isset($_POST['file_' . $item['attachment_id'] . '_cancel']) && $_POST['file_' . $item['attachment_id'] . '_cancel']){
                        $this->sosRemoveAttachment($item['attachment_id']);
                    }
                }

                $query = 'UPDATE sos_recovery SET recovery_modified=?, recovery_owner=?, recovery_customer=?, recovery_lab=?, rif_interno=?, note_interne=?, status_id=?, priority_id=?, device_id=?, type_id=?, recovery_size=?, recovery_manipulation=?, price_diagnosis_owner=?, price_diagnosis_customer=?, price_recovery_owner=?, price_recovery_customer=?, price_manumission_owner=?, price_manumission_customer=?, price_priority_owner=?, price_priority_customer=?, price_discount_owner=?, price_discount_customer=?, price_total_owner=?, price_total_customer=?, price_negative_recovery=?, price_public=?, raid=?, brand_id=?, model_id=?, recovery_sn=?, os_id=?, diskformat_id=?, issue_id=?, recovery_malfunction=?, recovery_attempts=?, recovery_important_data=?, recovery_other_info=?, owner_signed_by=?, owner_signed_on=?, customer_signed_by=?, customer_signed_on=?, customer_pdf_showprice=?, quote_pdf_showprice=?, quote_signed_by=?, quote_signed_on=?, quote_analysis=?, quote_procedure=?, quote_conclusions=?, statuslab_id=? WHERE recovery_id=?';
                $values = array(
                    $data['recovery_modified'],

                    $data['recovery_owner'],
                    $data['recovery_customer'],
                    $data['recovery_lab'],

                    $data['rif_interno'],
                    $data['note_interne'],

                    $data['status_id'],
                    $data['priority_id'],
                    $data['device_id'],
                    $data['type_id'],
                    $data['recovery_size'],
                    $data['recovery_manipulation'],

                    $data['price_diagnosis_owner'],
                    $data['price_diagnosis_customer'],
                    $data['price_recovery_owner'],
                    $data['price_recovery_customer'],
                    $data['price_manumission_owner'],
                    $data['price_manumission_customer'],
                    $data['price_priority_owner'],
                    $data['price_priority_customer'],
                    $data['price_discount_owner'],
                    $data['price_discount_customer'],
                    $data['price_total_owner'],
                    $data['price_total_customer'],
                    $data['price_negative_recovery'],
                    $data['price_public'],

                    $data['raid'],
                    $data['brand_id'],
                    $data['model_id'],
                    $data['recovery_sn'],
                    $data['os_id'],
                    $data['diskformat_id'],

                    $data['issue_id'],
                    $data['recovery_malfunction'],
                    $data['recovery_attempts'],
                    $data['recovery_important_data'],
                    $data['recovery_other_info'],

                    $data['owner_signed_by'],
                    $data['owner_signed_on'],

                    $data['customer_signed_by'],
                    $data['customer_signed_on'],
                    $data['customer_pdf_showprice'],

                    $data['quote_pdf_showprice'],
                    $data['quote_signed_by'],
                    $data['quote_signed_on'],

                    $data['quote_analysis'],
                    $data['quote_procedure'],
                    $data['quote_conclusions'],

                    $data['statuslab_id'],

                    $id
                );
                $this->dbPreparedQuery($query, $values);

                $status_id = $data['status_id'];
            }
            else {
                $data['recovery_no'] = $this->sosGetRecoveryNo();

                if(!$data['recovery_lab']){
                    $data['recovery_lab'] = null;
                }

                if(!$data['statuslab_id']){
                    $data['statuslab_id'] = null;
                }

                $query = 'INSERT INTO sos_recovery (recovery_no, recovery_created, recovery_owner, recovery_customer, recovery_lab, rif_interno, note_interne, status_id, priority_id, device_id, type_id, recovery_size, recovery_manipulation, recovery_history, price_diagnosis_owner, price_diagnosis_customer, price_recovery_owner, price_recovery_customer, price_manumission_owner, price_manumission_customer, price_priority_owner, price_priority_customer, price_discount_owner, price_discount_customer, price_total_owner, price_total_customer, price_negative_recovery, price_public, raid, brand_id, model_id, recovery_sn, os_id, diskformat_id, issue_id, recovery_malfunction, recovery_attempts, recovery_important_data, recovery_other_info, statuslab_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
                $values = array(
                    $data['recovery_no'],
                    $data['recovery_created'],

                    $data['recovery_owner'],
                    $data['recovery_customer'],
                    $data['recovery_lab'],

                    $data['rif_interno'],
                    $data['note_interne'],

                    $data['status_id'],
                    $data['priority_id'],
                    $data['device_id'],
                    $data['type_id'],
                    $data['recovery_size'],
                    $data['recovery_manipulation'],

                    $data['recovery_history'],

                    $data['price_diagnosis_owner'],
                    $data['price_diagnosis_customer'],
                    $data['price_recovery_owner'],
                    $data['price_recovery_customer'],
                    $data['price_manumission_owner'],
                    $data['price_manumission_customer'],
                    $data['price_priority_owner'],
                    $data['price_priority_customer'],
                    $data['price_discount_owner'],
                    $data['price_discount_customer'],
                    $data['price_total_owner'],
                    $data['price_total_customer'],
                    $data['price_negative_recovery'],
                    $data['price_public'],

                    $data['raid'],
                    $data['brand_id'],
                    $data['model_id'],
                    $data['recovery_sn'],
                    $data['os_id'],
                    $data['diskformat_id'],

                    $data['issue_id'],
                    $data['recovery_malfunction'],
                    $data['recovery_attempts'],
                    $data['recovery_important_data'],
                    $data['recovery_other_info'],

                    $data['statuslab_id']
                );
                $this->dbPreparedQuery($query, $values);

                $query = 'SELECT recovery_id, status_id FROM sos_recovery WHERE recovery_no=? LIMIT 1';
                $values = array($data['recovery_no']);
                $recovery = $this->dbPreparedQuery($query, $values);
                $recovery_arr = $this->fetchResults($recovery);

                $id = $recovery_arr[0]['recovery_id'];
                $status_id = $recovery_arr[0]['status_id'];

                $query = 'INSERT INTO sos_statushistory (recovery_id, status_id, statushistory_date) VALUES (?,?,?)';
                $values = array(
                    $id,
                    $data['status_id'],
                    $data['recovery_created'],
                );
                $this->dbPreparedQuery($query, $values);

                if ($this->userGetGroup()==1) {
                    $resellerNicename = $this->userGetMeta($data['recovery_owner'],'nicename');
                    $editLink = kode_vars['app_url'] . 'preventivi/modifica/' . $recovery_arr[0]['recovery_id'] . '/';

                    $subject = 'Nuova richiesta di recupero da ' . $resellerNicename;
                    $body = '<strong>Partner:</strong> ' . $resellerNicename . '<br><strong>Recupero:</strong> <a href="' . $editLink . '">' . $data['recovery_no'] . '</a>';

                    $recipients = array();
                    array_push($recipients, array( 'email' => $this->configGet('site_email_replyto')));

                    $this->mailSend($subject, $body, $recipients, null, $recovery_arr[0]['recovery_id']);
                }

                //$this->sosRecoveryPDF($id);
            }

            if ($status_id==1){
                $message = 'Preventivo salvato con successo.';
            }
            else{
                $message = 'Recupero salvato con successo.';
            }

            array_push($pageMessages, array(
                'success' => true,
                'message' => $message,
                'id' => $id
            ));
        }

        return $pageMessages;
    }

    public function sosGetRecoveryNo($id=false){
        if($id){
            $query = 'SELECT recovery_no FROM sos_recovery WHERE recovery_id=? LIMIT 1';
            $values = array($id);
            $lastRecovery = $this->dbPreparedQuery($query, $values);

            if ($lastRecovery->num_rows > 0) {
                $lastRecovery_arr = $this->fetchResults($lastRecovery);
                $recovery_no =  $lastRecovery_arr[0]['recovery_no'];
            }
            else{
                $recovery_no = 0;
            }
        }
        else{
            //
            // - NOME RECUPERO: [anno][mese][giorno][Rx] con x riparte da 1 ogni giorno e cresce in modo progressivo (2 cifre).
            //

            $query = 'SELECT recovery_no FROM sos_recovery WHERE DATE(recovery_created) = DATE(NOW()) ORDER BY recovery_id DESC LIMIT 1';
            $values = array();
            $lastRecovery = $this->dbPreparedQuery($query, $values);
            if ($lastRecovery->num_rows > 0) {
                $lastRecovery_arr = $this->fetchResults($lastRecovery);
                $newNo = preg_replace('/^.+R/', '', $lastRecovery_arr[0]['recovery_no']);
                $newNo = intval($newNo) + 1;
                $newNo = sprintf("%02d", $newNo);
                $recovery_no = date('Ymd') . 'R' . $newNo;
            }  
            else{
                $recovery_no = date('Ymd') . 'R01';
            }
        }

        return $recovery_no;
    }

/*    public function sosUpdateRecoveryStatus($id, $post_data, $sendMail_customer=false, $sendMail_owner=false){

        //var_dump($post_data);

        $query = 'SELECT recovery_id, status_id, recovery_history, recovery_no, u1.user_email AS owner_email, u2.user_email AS customer_email FROM sos_recovery r LEFT JOIN sos_user u1 ON r.recovery_owner=u1.user_id LEFT JOIN sos_user u2 ON r.recovery_customer=u2.user_id  WHERE recovery_id=? LIMIT 1';
        $values = array($id);
        $recovery = $this->dbPreparedQuery($query, $values);
        $recovery_arr = $this->fetchResults($recovery)[0];

        $query = 'SELECT status_id, status_name FROM sos_status ORDER BY status_order ASC';
        $values = array();
        $status = $this->dbPreparedQuery($query, $values);
        $status_arr = $this->fetchResults($status);

        $oldHistory = unserialize($recovery_arr['recovery_history']);
        $newHistory = array();

        $query = 'DELETE FROM sos_statushistory WHERE recovery_id=?;';
        $values = array(
            $recovery_arr['recovery_id']
        );
        $this->dbPreparedQuery($query, $values);

        foreach($status_arr as $status){
            if(isset($post_data[$status['status_id']]) && $post_data[$status['status_id']]){
                // present in _POST
                $check = false;
                foreach($oldHistory as $historyItem){
                    if($status['status_id']==$historyItem['status_id']){
                        $check = true;

                        // present in old history: mantain
                        array_push($newHistory, array(
                            'status_id' => $historyItem['status_id'],
                            'date' => $historyItem['date']
                        ));
                    }
                }

                if(!$check){
                    // not present in old history: add
                    array_push($newHistory, array(
                        'status_id' => $status['status_id'],
                        'date' => date('Y-m-d H:i:s')
                    ));

                    $this->logAdd('<strong>CAMBIO STATO</strong><br> ' . $status['status_name'], $recovery_arr['recovery_id']);
                }

                $newStatus_id = $status['status_id'];
                $newStatus_name = $status['status_name'];
            }
        }

        foreach($newHistory as $item){
            $query = 'INSERT INTO sos_statushistory (recovery_id, status_id, statushistory_date) VALUES (?,?,?)';
            $values = array(
                $recovery_arr['recovery_id'],
                $item['status_id'],
                $item['date'],
            );
            $this->dbPreparedQuery($query, $values);
        }

        $newHistory = serialize($newHistory);

        if ($newStatus_id!=$recovery_arr['status_id']) {
            $query = 'UPDATE sos_recovery SET status_id=?, recovery_history=? WHERE recovery_id=?';
            $values = array(
                $newStatus_id,
                $newHistory,
                $id
            );
            $this->dbPreparedQuery($query, $values);
        }

        $recipients = array();
        if ($sendMail_customer) {
            array_push($recipients, array( 'email' => $recovery_arr['customer_email']));
        }
        if ($sendMail_owner) {
            array_push($recipients, array( 'email' => $recovery_arr['owner_email']));
        }

        if ($sendMail_customer || $sendMail_owner) {
            $subject = 'Aggiornamento di stato - Data Recovery ' . $recovery_arr['recovery_no'];

            if($newStatus_id==10){
                //$body = 'Buongiorno,<br>siamo spiacenti di informarla che a causa dei gravi danni riscontrati nel supporto consegnato non ci è stato possibile recuperarne il contenuto.<br><br>Cordiali saluti';
                $body = '
    <html>
    <head>
        <style>
            body {
                font-family: Arial, sans-serif;
                color: #333;
                line-height: 1.6;
            }
        </style>
    </head>
    <body>
        <p>Gentile Cliente,</p>
        <p>Siamo spiacenti di informarla che, a causa dei gravi danni riscontrati nel supporto consegnato, non ci è stato possibile recuperarne il contenuto.</p>
        <p>Il nostro team ha fatto tutto il possibile per intervenire, ma purtroppo il livello di danneggiamento ha compromesso irreparabilmente i dati.</p>
        <p>Restiamo a sua disposizione per ulteriori chiarimenti o necessità di assistenza.</p>
        <p>Cordiali saluti,</p>
    </body>
    </html>
';
            }
            else {
                //$body = 'Buongiorno,<br> il suo data recovery ' . $recovery_arr['recovery_no'] . ' è passato al seguente stato: <strong>' . $newStatus_name . '</strong>.<br><br>Puoi verificare lo stato del tuo recupero inserendo il tuo indirizzo email ed il codice del recupero (' . $recovery_arr['recovery_no'] . ') al seguente link: <a href="' . kode_vars['app_url'] . '">' . kode_vars['app_url'] . '</a><br><br>Cordiali saluti';
                $body = '
    <html>
    <head>
        <style>
            body {
                font-family: Arial, sans-serif;
                color: #333;
                line-height: 1.6;
            }
        </style>
    </head>
    <body>
        <p>Gentile Cliente,</p>
        <p>Il suo recupero dati <strong>' . $recovery_arr['recovery_no'] . '</strong> è stato aggiornato al seguente stato: <strong>' . $newStatus_name . '</strong>.</p>
        <p>Può verificare lo stato del recupero inserendo il suo indirizzo email e il codice di recupero (<strong>' . $recovery_arr['recovery_no'] . '</strong>) al seguente link: <a href="' . kode_vars['app_url'] . '">' . kode_vars['app_url'] . '</a>.</p>
        <p>Restiamo a disposizione per qualsiasi necessità o chiarimento.</p>
        <p>Cordiali saluti,</p>
    </body>
    </html>
';

            }

            array_push($recipients, array(array('name' => $this->configGet('site_name')), 'email' => $this->configGet('site_email')));

            $this->mailSend($subject, $body, $recipients, null, $recovery_arr['recovery_id']);
        }

        return $newStatus_id;
    }
*/
public function sosUpdateRecoveryStatus($id, $post_data, $sendMail_customer=false, $sendMail_owner=false){

    

    $query = 'SELECT recovery_id, status_id, recovery_history, recovery_no, u1.user_email AS owner_email, u2.user_email AS customer_email 
              FROM sos_recovery r 
              LEFT JOIN sos_user u1 ON r.recovery_owner=u1.user_id 
              LEFT JOIN sos_user u2 ON r.recovery_customer=u2.user_id  
              WHERE recovery_id=? LIMIT 1';
    $values = array($id);
    $recovery = $this->dbPreparedQuery($query, $values);
    $recovery_arr = $this->fetchResults($recovery)[0];

    $query = 'SELECT status_id, status_name FROM sos_status ORDER BY status_order ASC';
    $status = $this->dbPreparedQuery($query, []);
    $status_arr = $this->fetchResults($status);

    $oldHistory = @unserialize($recovery_arr['recovery_history']);
    if (!is_array($oldHistory)) $oldHistory = [];

    $newHistory = [];
    $now = date('Y-m-d H:i:s');

    // Rimuovi cronologia esistente da tabella
    $this->dbPreparedQuery('DELETE FROM sos_statushistory WHERE recovery_id=?;', [$recovery_arr['recovery_id']]);

    // Mappa status_id => date dalla vecchia history
    $historyMap = [];
    foreach ($oldHistory as $entry) {
        $historyMap[$entry['status_id']] = $entry['date'];
    }

    // Scorri i checkbox inviati via POST e aggiorna history
    foreach ($status_arr as $status) {
        $sid = $status['status_id'];
        if (isset($post_data[$sid]) && $post_data[$sid]) {
            if (isset($historyMap[$sid])) {
                // già presente: mantieni la data originale
                $date = $historyMap[$sid];
            } else {
                // nuovo stato: aggiungi con data corrente
                $date = $now;
                $this->logAdd('<strong>CAMBIO STATO</strong><br> ' . $status['status_name'], $recovery_arr['recovery_id']);
            }

            $newHistory[] = [
                'status_id' => $sid,
                'date' => $date
            ];

            // imposta l’ultimo stato "attivo"
            if (!isset($newStatus_id) || strtotime($date) > strtotime($newHistory[array_search($newStatus_id, array_column($newHistory, 'status_id'))]['date'] ?? '1970-01-01')) {
                $newStatus_id = $sid;
                $newStatus_name = $status['status_name'];
            }
        }
    }

    // Inserisci nel DB la nuova history tabellare
    foreach($newHistory as $item){
        $this->dbPreparedQuery(
            'INSERT INTO sos_statushistory (recovery_id, status_id, statushistory_date) VALUES (?,?,?)',
            [$recovery_arr['recovery_id'], $item['status_id'], $item['date']]
        );
    }

    $serializedHistory = serialize($newHistory);

    // Aggiorna solo se cambia lo stato attivo
    if ($newStatus_id != $recovery_arr['status_id']) {
        $this->dbPreparedQuery(
            'UPDATE sos_recovery SET status_id=?, recovery_history=? WHERE recovery_id=?',
            [$newStatus_id, $serializedHistory, $id]
        );
    }

    // EMAIL
    $recipients = [];
    if ($sendMail_customer) $recipients[] = ['email' => $recovery_arr['customer_email']];
    if ($sendMail_owner) $recipients[] = ['email' => $recovery_arr['owner_email']];

    if (!empty($recipients)) {
        $subject = 'Aggiornamento di stato - Data Recovery ' . $recovery_arr['recovery_no'];

        if($newStatus_id == 10){
            $body = '
            <html><body>
                <p>Gentile Cliente,</p>
                <p>Siamo spiacenti di informarla che, a causa dei gravi danni riscontrati nel supporto consegnato, non ci è stato possibile recuperarne il contenuto.</p>
                <p>Il nostro team ha fatto tutto il possibile per intervenire, ma purtroppo il livello di danneggiamento ha compromesso irreparabilmente i dati.</p>
                <p>Restiamo a sua disposizione per ulteriori chiarimenti o necessità di assistenza.</p>
                <p>Cordiali saluti,</p>
            </body></html>';
        } else {
            $body = '
            <html><body>
                <p>Gentile Cliente,</p>
                <p>Il suo recupero dati <strong>' . $recovery_arr['recovery_no'] . '</strong> è stato aggiornato al seguente stato: <strong>' . $newStatus_name . '</strong>.</p>
                <p>Può verificare lo stato del recupero inserendo il suo indirizzo email e il codice di recupero (<strong>' . $recovery_arr['recovery_no'] . '</strong>) al seguente link: <a href="' . kode_vars['app_url'] . '">' . kode_vars['app_url'] . '</a>.</p>
                <p>Restiamo a disposizione per qualsiasi necessità o chiarimento.</p>
                <p>Cordiali saluti,</p>
            </body></html>';
        }

        $recipients[] = [['name' => $this->configGet('site_name')], 'email' => $this->configGet('site_email')];
        $this->mailSend($subject, $body, $recipients, null, $recovery_arr['recovery_id']);
    }

    return $newStatus_id;
}

    public function sosAddAttachment($recovery_id, $attachment_type, $data){

        if ( isset($data['name']) && (!empty($data['name'] && !empty($data['name'][0]))) ) {
            $file = array();
            if (is_array($data['name'])) {
                $tmp_file = array();

                foreach ($data['name'] as $key => $value){
                    $tmp_file[$key]['name'] = $value;
                }
                foreach ($data['tmp_name'] as $key => $value){
                    $tmp_file[$key]['tmp_name'] = $value;
                }
                foreach ($data['size'] as $key => $value){
                    $tmp_file[$key]['size'] = $value;
                }

                foreach ($tmp_file as $value){
                    array_push($file, $value);
                }
            }
            else {
                array_push($file, array(
                    'name' => $data['name'],
                    'tmp_name' => $data['tmp_name'],
                    'size' => $data['size'],
                ));
            }

            foreach ($file as $item){
                if ($item['size']<$this->file_upload_max_size(false)) {
                    $query = 'INSERT INTO sos_attachment (recovery_id, attachment_type, attachment_filename) VALUES (?,?,?)';
                    $values = array(
                        $recovery_id,
                        $attachment_type,
                        $item['name']
                    );
                    $this->dbPreparedQuery($query, $values);

                    $query = 'SELECT attachment_id, recovery_no FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND a.recovery_id=? AND attachment_type=? AND attachment_filename=? ORDER BY attachment_id DESC LIMIT 1';
                    $values = array(
                        $recovery_id,
                        $attachment_type,
                        $item['name'],
                    );
                    $attachment = $this->dbPreparedQuery($query, $values);
                    $attachment_arr = $this->fetchResults($attachment);

                    $attachment_id = $attachment_arr[0]['attachment_id'];
                    $filename = pathinfo($item['name'], PATHINFO_FILENAME);
                    $extension = pathinfo($item['name'], PATHINFO_EXTENSION);

                    $targetdir = dirname(__DIR__, 3) . '/uploads/' . $this->makeSlugs($attachment_arr[0]['recovery_no']) . '/';
                    $targetfile = $targetdir . $attachment_id . '-' . $this->makeSlugs($filename) . '.' . $extension;

                    if (!file_exists($targetdir)) {
                        mkdir($targetdir);
                    }

                    move_uploaded_file($item['tmp_name'], $targetfile);
                }
            }
        }
    }

    public function sosRemoveAttachment($attachment_id){
        $query = 'SELECT attachment_id, recovery_no, attachment_filename FROM sos_attachment a, sos_recovery r WHERE a.recovery_id=r.recovery_id AND attachment_id=?';
        $values = array(
            $attachment_id
        );
        $attachment = $this->dbPreparedQuery($query, $values);
        $attachment_arr = $this->fetchResults($attachment);

        $attachment_id = $attachment_arr[0]['attachment_id'];
        $filename = pathinfo($attachment_arr[0]['attachment_filename'], PATHINFO_FILENAME);
        $extension = pathinfo($attachment_arr[0]['attachment_filename'], PATHINFO_EXTENSION);

        $targetdir = dirname(__DIR__, 3) . '/uploads/' . $this->makeSlugs($attachment_arr[0]['recovery_no']) . '/';
        $targetfile = $targetdir . $attachment_id . '-' . $this->makeSlugs($filename) . '.' . $extension;

        unlink($targetfile);

        $query = 'DELETE FROM sos_attachment WHERE attachment_id=?;';
        $values = array(
            $attachment_id
        );
        $this->dbPreparedQuery($query, $values);
    }

    public function sosRecoveryPDF($recovery_id, $type){

        $query = 'SELECT recovery_no, recovery_created, contract_name, priority_name, dfamily_name, device_name, recovery_size, recovery_manipulation, type_name, price_diagnosis_owner, price_recovery_owner, price_manumission_owner, price_priority_owner, price_discount_owner, price_total_owner, price_diagnosis_customer, price_recovery_customer, price_manumission_customer, price_priority_customer, price_discount_customer, price_total_customer, price_negative_recovery, recovery_owner, recovery_customer, usergroup_id, quote_analysis, quote_procedure, quote_conclusions, customer_pdf_showprice, quote_pdf_showprice, brand_name, model_name, os_name, recovery_malfunction, recovery_attempts, recovery_important_data, recovery_other_info, recovery_sn, issue_id, recovery_history, diskformat_id
        FROM sos_recovery r, sos_priority p, sos_contract c, sos_device d, sos_devicefamily df, sos_type t, sos_user u, sos_brand b, sos_model m, sos_os o
        WHERE r.priority_id = p.priority_id 
            AND p.contract_id = c.contract_id
            AND r.device_id = d.device_id
            AND d.dfamily_id = df.dfamily_id
            AND r.type_id = t.type_id
            AND r.recovery_owner = u.user_id
            AND r.brand_id = b.brand_id
            AND r.model_id = m.model_id
            AND r.os_id = o.os_id
            AND recovery_id=?';
        $values = array( $recovery_id );
        $recovery = $this->dbPreparedQuery($query, $values);

        if ($recovery->num_rows>0) {
            $recovery_arr = $this->fetchResults($recovery);

            if ($recovery_arr[0]['diskformat_id']) {
                $query = 'SELECT diskformat_name
                FROM sos_diskformat
                WHERE diskformat_id=?';
                $values = array( $recovery_arr[0]['diskformat_id'] );
                $diskFormat = $this->dbPreparedQuery($query, $values);

                if ($diskFormat->num_rows>0) {
                    $diskFormat_arr = $this->fetchResults($diskFormat);
                    $recovery_arr[0]['diskformat_name'] = $diskFormat_arr[0]['diskformat_name'];
                }
                else {
                    $recovery_arr[0]['diskformat_name'] = null;
                }
            }
            else {
                $recovery_arr[0]['diskformat_name'] = null;
            }

            $_recovery['recovery_no'] = $recovery_arr[0]['recovery_no'];
            $_recovery['recovery_date'] = date('d/m/Y', strtotime($recovery_arr[0]['recovery_created']));
            $_recovery['contract_type'] = $recovery_arr[0]['contract_name'];
            $_recovery['contract_priority'] = $recovery_arr[0]['priority_name'];
            $_recovery['device_family'] = $recovery_arr[0]['dfamily_name'];
            $_recovery['device_type'] = $recovery_arr[0]['device_name'];
            $_recovery['recovery_size'] = ($recovery_arr[0]['recovery_size']*1).' GB';
            $_recovery['recovery_manipulation'] = $recovery_arr[0]['recovery_manipulation'] ? 'Si' : 'No';
            $_recovery['recovery_type'] = $recovery_arr[0]['type_name'];

            $_recovery['brand_name'] = $recovery_arr[0]['brand_name'];
            $_recovery['model_name'] = $recovery_arr[0]['model_name'];
            $_recovery['recovery_sn'] = $recovery_arr[0]['recovery_sn'];
            $_recovery['os_name'] = $recovery_arr[0]['os_name'];
            $_recovery['diskformat_name'] = $recovery_arr[0]['diskformat_name'];
            $_recovery['recovery_malfunction'] = $recovery_arr[0]['recovery_malfunction'];
            $_recovery['recovery_attempts'] = $recovery_arr[0]['recovery_attempts'];
            $_recovery['recovery_important_data'] = $recovery_arr[0]['recovery_important_data'];
            $_recovery['recovery_other_info'] = $recovery_arr[0]['recovery_other_info'];

            $issue = $this->dbQuery('SELECT issue_name FROM sos_issue WHERE issue_id IN (' . $recovery_arr[0]['issue_id'] . ') ORDER BY issue_name ASC');
            $issue_arr = $this->fetchResults($issue);
            $_recovery['issues'] = '';
            foreach($issue_arr as $index => $item){
                $_recovery['issues'] .= $item['issue_name'];

                if($index<count($issue_arr)-1){
                    $_recovery['issues'] .= ', ';
                }
            }

            $_recovery['customer_pdf_showprice'] = $recovery_arr[0]['customer_pdf_showprice'];
            $_recovery['quote_pdf_showprice'] = $recovery_arr[0]['quote_pdf_showprice'];
            $_recovery['price_diagnosis_customer'] = $this->formatPrice($recovery_arr[0]['price_diagnosis_customer'], 'EUR');
            $_recovery['price_recovery_customer'] = $this->formatPrice($recovery_arr[0]['price_recovery_customer'], 'EUR');
            $_recovery['price_manumission_customer'] = $this->formatPrice($recovery_arr[0]['price_manumission_customer'], 'EUR');
            $_recovery['price_priority_customer'] = $this->formatPrice($recovery_arr[0]['price_priority_customer'], 'EUR');
            $_recovery['price_discount_customer'] = $this->formatPrice($recovery_arr[0]['price_discount_customer'], 'EUR');
            $_recovery['price_total_customer'] = $this->formatPrice($recovery_arr[0]['price_total_customer'], 'EUR');
            $_recovery['price_total_customer_without_discount'] = $this->formatPrice($recovery_arr[0]['price_total_customer'] + $recovery_arr[0]['price_discount_customer'], 'EUR');
            $_recovery['price_diagnosis_owner'] = $this->formatPrice($recovery_arr[0]['price_diagnosis_owner'], 'EUR');
            $_recovery['price_recovery_owner'] = $this->formatPrice($recovery_arr[0]['price_recovery_owner'], 'EUR');
            $_recovery['price_manumission_owner'] = $this->formatPrice($recovery_arr[0]['price_manumission_owner'], 'EUR');
            $_recovery['price_priority_owner'] = $this->formatPrice($recovery_arr[0]['price_priority_owner'], 'EUR');
            $_recovery['price_discount_owner'] = $this->formatPrice($recovery_arr[0]['price_discount_owner'], 'EUR');
            $_recovery['price_total_owner'] = $this->formatPrice($recovery_arr[0]['price_total_owner'], 'EUR');
            $_recovery['price_negative_recovery'] = $this->formatPrice($recovery_arr[0]['price_negative_recovery'], 'EUR');

            $_recovery['quote_analysis'] = $recovery_arr[0]['quote_analysis'];
            $_recovery['quote_procedure'] = $recovery_arr[0]['quote_procedure'];
            $_recovery['quote_conclusions'] = $recovery_arr[0]['quote_conclusions'];

            $_recovery['recovery_history'] = $recovery_arr[0]['recovery_history'];

            $_admin['nicename'] = $this->configGet('company_nicename');
            $_admin['address'] = $this->configGet('company_address');
            $_admin['address_zip'] = $this->configGet('company_zip');
            $_admin['address_city'] = $this->configGet('company_city') . ' (' . $this->configGet('company_state').')';
            $_admin['address_state'] = $this->configGet('company_country');
            $_admin['telephone'] = $this->configGet('company_phone');
            $_admin['vat'] = 'P.IVA ' . $this->configGet('company_vat');
            $_admin['fiscalcode'] = ' C.F. ' . $this->configGet('company_fiscalcode');

            $_reseller['nicename'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'], 'nicename');
            $_reseller['address'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'address');
            $_reseller['address_zip'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'address_zip');
            $_reseller['address_city'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'address_city');
            $_reseller['address_state'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'address_state');
            $_reseller['telephone'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'telephone');
            $_reseller['vat'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'vat') ? 'P.IVA ' . $this->userGetMeta($recovery_arr[0]['recovery_owner'],'vat') : '';
            $_reseller['sdi'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'sdi') ? ' SDI ' . $this->userGetMeta($recovery_arr[0]['recovery_owner'],'sdi') : '';
            $_reseller['fiscalcode'] = $this->userGetMeta($recovery_arr[0]['recovery_owner'],'fiscalcode') ? ' C.F. ' . $this->userGetMeta($recovery_arr[0]['recovery_owner'],'fiscalcode') : '';
            $_reseller['is_admin'] = $recovery_arr[0]['usergroup_id']==1 ? true : false;

            $_customer['nicename'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'nicename');
            $_customer['address'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'address');
            $_customer['address_zip'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'address_zip');
            $_customer['address_city'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'address_city');
            $_customer['address_state'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'address_state');
            $_customer['telephone'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'telephone');
            $_customer['vat'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'vat') ? 'P.IVA ' . $this->userGetMeta($recovery_arr[0]['recovery_customer'],'vat') : '';
            $_customer['sdi'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'sdi') ? ' SDI ' . $this->userGetMeta($recovery_arr[0]['recovery_customer'],'sdi') : '';
            $_customer['fiscalcode'] = $this->userGetMeta($recovery_arr[0]['recovery_customer'],'fiscalcode') ? ' C.F. ' . $this->userGetMeta($recovery_arr[0]['recovery_customer'],'fiscalcode') : '';

            $path = dirname(__DIR__, 3) . '/uploads/' . $this->makeSlugs($recovery_arr[0]['recovery_no']) . '/';


            //
            // Customer
            //

            if ($type == 'customer_pdf') {
                $body = '
                <h1 style="font-size: 11pt; color: #18AEC7">CONTRATTO DI DIAGNOSI E RECUPERO DATI INFORMATICI</h1>
                <p>Contratto N°' . $_recovery['recovery_no'] . ' del ' . $_recovery['recovery_date'] . ' stipulato per via telematica tra:</p>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="width: 50%; font-size: 8pt; vertical-align: top;">
                            <strong>' . $_reseller['nicename'] . '</strong><br>
                            ' . $_reseller['address'] . '<br>
                            ' . $_reseller['address_zip'] . ' ' . $_reseller['address_city'] . ' (' . $_reseller['address_state'] . ')<br>
                            ' . $_reseller['telephone'] . '
                        </td>
                        <td style="width: 50%; font-size: 8pt; vertical-align: top;">
                            <strong>' . $_customer['nicename'] . '</strong><br>
                            ' . $_customer['address'] . '<br>
                            ' . $_customer['address_zip'] . ' ' . $_customer['address_city'] . ' (' . $_customer['address_state'] . ')<br>
                            ' . $_customer['telephone'] . '<br>
                            <em style="color: #999">(da ora in poi denominato Cliente)</em>
                        </td>
                    </tr>
                </table>
                <br><br>
                
                <h2 style="font-size: 10pt; color: #18AEC7; text-align: center;">CONDIZIONI GENERALI PER IL RECUPERO DATI DA SUPPORTO INFORMATICO ("Condizioni")</h2>
                
                <h3 style="font-size: 9pt; color: #18AEC7">1. ANALISI</h3>
                
                <h4 style="font-size: 8pt; color: #18AEC7">a. Ordine di analisi</h4>
                <p>' . $_admin['nicename'] . ', su incarico del Cliente, provvederà all\'analisi del supporto danneggiato, dopo aver ricevuto e preso visione degli allegati alle presenti Condizioni, debitamente compilati e firmati, ed aver ricevuto conferma dell\'avvenuto incasso integrale della somma richiesta sulla base di quanto pattuito per le spese di analisi.</p>
                <p>La fase di analisi è finalizzata a stabilire:</p>
                <ol style="list-style: lower-roman">
                    <li>la natura della problematica rilevata,</li>
                    <li>il livello di integrità fisica del supporto,</li>
                    <li>la consistenza dei dati,</li>
                    <li>La modalità di intervento più opportuna, ove un intervento sia reputato possibile.</li>
                </ol>
                <p>' . $_admin['nicename'] . ' rilascerà un rapporto tecnico con l\'esito della fase di analisi, comprensivo dell\'analisi qualitativa e quantitativa relativa ai dati accessibili, unitamente a un preventivo di spesa che avrà una validità massima di 10 (dieci) giorni. ' . $_admin['nicename'] . ', in caso di rifiuto del preventivo di recupero dati e in considerazione della specificità e complessità delle procedure di analisi, delle quali il Cliente dichiara di essere stato informato e di aver compreso ed accettato, non fornisce alcuna garanzia che i dati potranno essere accessibili nuovamente in tempi successivi, anche in seguito ad una nuova procedura di analisi. In caso di apertura di supporti a stato solido, gli stessi potrebbero essere restituiti aperti e disassemblati, senza che ciò comporti alcun diritto del Cliente a riduzioni di prezzo o indennizzi o altre pretese di sorta.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">b. Durata dell\'analisi</h4>
                <p>Il tempo occorrente per la fase di analisi può variare in base alle problematiche tecniche riscontrate ed al livello di priorità richiesta dal Cliente. Eventuali indicazioni relative al tempo di analisi dovranno pertanto ritenersi esclusivamente indicative e non vincolanti nei confronti di ' . $_admin['nicename'] . '. ' . $_admin['nicename'] . ' non si assume nessuna responsabilità per eventuali danni, diretti o indiretti, legati ad un eventuale ritardo nella fase di analisi rispetto alla tempistica indicativa preventivata, né tale eventuale ritardo potrà costituire inadempimento o causa di risoluzione del contratto o dare alcun diritto o facoltà al Cliente, incluso a titolo meramente esemplificativo la restituzione o la riduzione del costo dell\'analisi.</p>
        
                <h4 style="font-size: 8pt; color: #18AEC7">c. Monitoraggio e Comunicazioni</h4>
                <p>' . $_admin['nicename'] . ' metterà a disposizione del Cliente un\'area sul proprio portale web, nella quale sarà possibile seguire, mediante accesso protetto da username e password, lo stato di avanzamento della lavorazione e l\'esito finale. La fruibilità di tale servizio e strettamente legata all\'accesso ad internet e ad ulteriori condizioni esterne; pertanto, non può essere garantito il suo funzionamento continuo. Al termine della fase di analisi sarà comunque comunicato, attraverso i riferimenti indicati dal Cliente, l\'esito della lavorazione.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">d. Supporti Manomessi</h4>
                <p>I supporti fatti pervenire a ' . $_admin['nicename'] . ' privi dei sigilli di fabbrica, o con evidenti segni di manomissione in qualsiasi punto, saranno considerati supporti manomessi, e pertanto verrà applicato un sovrapprezzo per la lavorazione, debitamente indicato in anticipo.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">2. RECUPERO DATI</h3>
                
                <h4 style="font-size: 8pt; color: #18AEC7">a. Ordine per il recupero dati</h4>
                <p>' . $_admin['nicename'] . ' inizierà la fase di riversamento dei dati eventualmente recuperati su altri supporti idonei, indicati nel preventivo di spesa ed il cui acquisto sarà concordato anticipatamente con il Cliente, solo a seguito del ricevimento del modulo di accettazione del preventivo di spesa, debitamente timbrato e firmato dal Cliente per integrale accettazione. Il Cliente ha facoltà di inviare unitamente al dispositivo danneggiato un supporto idoneo al riversamento dei dati, che ' . $_admin['nicename'] . ' si riserva di valutare ed accettare o rifiutare.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">b. Verifica consistenza dei dati</h4>
                <p>' . $_admin['nicename'] . ' esaminerà la consistenza dei dati mediante appositi applicativi. Tuttavia, in considerazione dell\'impossibilità di aprire i documenti mediante i rispettivi programmi per ragioni sia di eccessiva diversità e varietà degli stessi che di privacy, non può essere data alcuna garanzia sulla loro integrità.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">c. Durata del recupero dati</h4>
                <p>Il tempo necessario per la fase di recupero dati e riversamento su altri supporti idonei potrà variare in base alla complessità del recupero stesso ed alla difficoltà di lettura dei dati. Sebbene ' . $_admin['nicename'] . ' utilizzi strumenti, metodologie e procedure collaudate, durante la fase di recupero potrebbero comunque essere riscontrate o verificarsi circostanze inusuali che potrebbero portare ad un allungamento dei tempi indicativi preventivati. Pertanto, il tempo di recupero e riversamento dati stimato deve sempre considerarsi esclusivamente indicativo e non vincolante nei confronti di ' . $_admin['nicename'] . '. ' . $_admin['nicename'] . ' non si assume nessuna responsabilità per eventuali danni, diretti o indiretti, riconducibili ad un eventuale ritardo nella consegna dei dati recuperati rispetto alla tempistica indicativa preventivata, né tale eventuale ritardo potrà costituire inadempimento o causa di risoluzione del contratto o dare alcun diritto o facoltà al Cliente, incluso a titolo meramente esemplificativo la restituzione o la riduzione del costo del recupero dati.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">3. SOSPENSIONE DELL\'ORDINE DI ANALISI O RECUPERO DATI</h3>
                <p>Il Cliente, in qualsiasi momento, può richiedere la sospensione della fase di analisi o recupero dati senza aggravio di spese, attraverso una comunicazione scritta. Tale richiesta non dà comunque diritto, in nessun modo e in nessuna forma, al rimborso dei costi sostenuti fino al momento della comunicazione né degli anticipi versati. Il Cliente e comunque tenuto al pagamento integrale dell\'attività svolta da ' . $_admin['nicename'] . ' fino al momento della ricezione della richiesta di sospensione, indipendentemente dai risultati raggiunti. In considerazione delle particolari procedure di recupero dati, il supporto potrà essere restituito al Cliente in condizioni diverse da come consegnato, ovvero aperto o parzialmente disassemblato, senza che da ciò derivi alcun diritto o pretesa del Cliente a rimborsi o indennizzi di sorta.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">4. LIVELLI DEL SERVIZIO</h3>
                <p>' . $_admin['nicename'] . ' mette a disposizione del Cliente due tempistiche di lavorazione:</p>
                <ul>
                    <li><strong>Normale:</strong> prevede l\'avvio del processo di analisi secondo una lista di attesa, che in media varia tra i 7/10 giorni lavorativi, dal lunedì al venerdì a partire dalla data di ricezione del supporto a seguito dell\'accettazione dell\'ordine.</li>
                    <li><strong>Emergenza:</strong> garantisce al Cliente l\'immediato inizio della procedura di analisi, evitando la lista di attesa della tempistica Normale, e l\'impegno continuativo dei tecnici sul supporto dal lunedì al venerdì a partire dalla data di ricezione del supporto a seguito dell\'accettazione dell\'ordine.</li>
                </ul>
                
                <h3 style="font-size: 9pt; color: #18AEC7">5. RESTITUZIONE DEL SUPPORTO</h3>
                <p>In caso di esito negativo delle operazioni di recupero dati, ove il Cliente abbia prestato il suo consenso alla cessione gratuita del supporto mediante sottoscrizione della specifica clausola in calce all\'ordine, il supporto verrà trattenuto da ' . $_admin['nicename'] . ' senza ulteriore conferme o autorizzazioni una volta trascorsi 30 (trenta) giorni dalla data di accettazione dell\'ordine. Ove il Cliente non abbia prestato il consenso alla cessione gratuita del supporto, lo stesso resterà a disposizione del Cliente per il ritiro per 60 (sessanta) giorni dalla data di accettazione dell\'ordine, trascorsi i quali il supporto si intenderà comunque ceduto gratuitamente ad ' . $_admin['nicename'] . ' per fatti concludenti. In caso di esito positivo delle operazioni di recupero dati, il Cliente ha l\'obbligo di provvedere al ritiro del supporto entro 20 (venti) giorni dalla data di accettazione dell\'ordine, sia in caso di accettazione che di rifiuto. Decorso tale termine senza che il Cliente abbia provveduto al ritiro del supporto o a comunicare per iscritto le sue richieste a ' . $_admin['nicename'] . ', si intenderà che il Cliente abbia esercitato il recesso dal contratto, accettando fin d\'ora il pagamento integrale di tutte le attività svolte da ' . $_admin['nicename'] . ' e con consenso alla cessione gratuita del supporto. In tal caso si provvederà alla rimozione sicura di tutti i dati presenti sul supporto e a smaltirlo secondo le disposizioni di legge.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">6. TRASPORTO E RESPONSABILITÀ</h3>
                <p>I supporti e la merce fatta pervenire a ' . $_admin['nicename'] . ' viaggiano sempre a carico e sotto la responsabilità del Cliente. ' . $_admin['nicename'] . ' non si assume nessuna responsabilità per danni diretti o indiretti che potessero derivare dalla perdita, danneggiamento o furto del supporto in caso di ritiri e consegne effettuate tramite corriere. Il Cliente dichiara di essere a conoscenza e di accettare tale rischio e dichiara sin da ora di rinunciare a rivalersi su ' . $_admin['nicename'] . ', in caso di perdita, danneggiamento o furto del supporto spedito mediante corriere o altro servizio.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">7. TRATTAMENTO DEI DATI</h3>
                <p>In conformità alla normativa in materia di protezione dei dati personali (Legge n.196/2003, Codice Privacy), ' . $_admin['nicename'] . ' raccoglierà e conserverà i dati anagrafici e commerciali relativi alle presenti Condizioni e agli ordini contratto, solo ed esclusivamente per adempiere agli obblighi fiscali e tributari. Le informazioni relative al recupero dati informatici, potenzialmente residenti sul supporto danneggiato, verranno trattate per le sole finalità strettamente collegate allo svolgimento dell\'attività tecnica di recupero. Tale trattamento è limitato al periodo di tempo necessario per il completamento del lavoro. Potrà comunque manifestarsi la necessità di avvalersi di collaborazioni di società esterne specialistiche, accuratamente selezionate da ' . $_admin['nicename'] . '. Il Cliente pertanto, dichiarando di avere ricevuto l\'informativa di cui all\'art. 13 Codice Privacy, presta il consenso e autorizza ' . $_admin['nicename'] . ' al trattamento dei dati informatici in conformità alla normativa di cui alla Legge n.196/2003 e, in caso di collaborazioni esterne attivate da ' . $_admin['nicename'] . ', anche al trasferimento delle informazioni strettamente necessarie all\'espletamento dell\'attività di recupero dati.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">8. RESPONSABILITÀ</h3>
                <p>' . $_admin['nicename'] . ' non si assume alcuna responsabilità per la perdita di profitti da parte del Cliente sia in modo diretto che indiretto. Altresì non si assume alcuna responsabilità per i ritardi nel rilascio dell\'analisi o del recupero dovuti a corrieri o a mancata reperibilità di parti di ricambio e/o software, perché introvabili, obsoleti o fuori produzione, che dovessero rendersi necessari per il processo di analisi e/o recupero. ' . $_admin['nicename'] . ' non si assume alcuna responsabilità per difetti verificatisi dopo la fase di copia che richiedano ulteriore lavorazione. Resta inteso ed accettato dal Cliente che, per portare a buon fine le operazioni di recupero dati, potrà essere necessario rimuovere sigilli di garanzia, utilizzare tecnologie anche sperimentali ed avvalersi della collaborazione di soggetti terzi, sia in Italia che all\'estero. Eventuali riparazioni dei supporti danneggiati effettuate da ' . $_admin['nicename'] . ' vanno considerate come meramente provvisorie, non definitive e finalizzate esclusivamente al recupero dei dati e non al riutilizzo del supporto. Il Cliente dichiara di essere a conoscenza e di accettare che ' . $_admin['nicename'] . ', pur utilizzando specifici know-how e le migliori tecnologie, non dà alcuna garanzia di successo e non si assume alcuna responsabilità, per quanto consentito dalle norme inderogabili di legge, qualora, nel corso della fase di analisi e/o di recupero, dovesse verificarsi la perdita e/o la distruzione di dati dichiarati dal Cliente residenti e/o potenzialmente accessibili. Poiché l\'intervento di analisi e recupero dati è effettuato su un supporto danneggiato, è sempre esclusa qualsiasi responsabilità per qualsiasi danno ad esso eventualmente arrecato. Il Cliente è sempre obbligato ad eseguire, ove possibile, il backup dei dati prima dell\'invio del supporto danneggiato per l\'analisi.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">9. INVIO DATI RECUPERATI</h3>
                <p>' . $_admin['nicename'] . ' consegnerà al Cliente una copia dei dati recuperati, conservandone una copia per il tempo strettamente necessario, in base alle norme di legge, al buon fine del trasporto e per l\'effettivo riscontro della regolarità dei dati da parte del Cliente. In assenza di contestazioni scritte da parte del Cliente entro 7 (sette) giorni dalla data della ricezione della copia dei dati recuperati, il servizio di recupero dati si riterrà perfezionato ed accettato dal Cliente. La copia detenuta da ' . $_admin['nicename'] . ' verrà distrutta secondo le disposizioni di legge.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">10. FORZA MAGGIORE</h3>
                <p>Le seguenti circostanze costituiscono motivi di esenzione per ' . $_admin['nicename'] . ' dalle proprie obbligazioni contrattuali ove ne impediscano l\'adempimento o lo rendano irragionevolmente oneroso: controversie sindacali e altre circostanze al di fuori della sfera di controllo di ' . $_admin['nicename'] . ' come a titolo esemplificativo incendio, guerra, mobilitazioni o operazioni militari, requisizioni, confische, sequestri, interruzioni di energia o di connettività di rete informatica, sommovimenti popolari ed altresì inadempimenti o ritardi nelle consegne di terzi causate da motivi di esenzione del tipo di quelli qui elencati. I medesimi motivi di esenzione valgono allo stesso modo nel caso di soggetti terzi incaricati da ' . $_admin['nicename'] . ' nell\'ambito dell\'analisi e/o recupero dati.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">11. LEGGE E FORO COMPETENTE</h3>
                <p>Le presenti Condizioni, così come ogni contratto ad esse relativo, sono regolate esclusivamente dalla legge italiana. Per qualsiasi controversia dovesse insorgere in relazione alle presenti Condizioni e/o ad contratto ad esse relativo, sarà esclusivamente competente il tribunale nella cui circoscrizione ha sede ' . $_admin['nicename'] . ', salva la facoltà di quest\'ultima di agire anche presso il tribunale del luogo del Cliente.</p>
                
                <br><br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="width: 33.3333%; font-size: 8pt; vertical-align: top; padding: 0 15px;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="width: 33.3333%; font-size: 8pt; vertical-align: top; padding: 0 15px;">';

                if(!$_reseller['is_admin']) {
                    $body .= '<strong>Partner</strong><br><br><br>
                            _________________________________________________';
                }
                else{
                    $body .= '&nbsp;';
                }

                $body .= '</td>
                        <td style="width: 33.3333%; font-size: 8pt; vertical-align: top; padding: 0 15px;">
                            <strong>Cliente</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                <br><br>
                
                <p>Ai sensi e per gli effetti degli artt. 1341 e 1342 del codice civile, si dichiara di aver compreso e accettato specificamente gli artt.: 1 (Analisi); 2 (Recupero); 3 (Sospensione dell\'ordine di analisi o recupero dati); 5 (Restituzione del supporto); 6 (Trasporto e responsabilità); 7 (Trattamento dei dati); 8 (Responsabilità); 9 (Invio dati recuperati); 10 (Forza maggiore); 11 (Legge e Foro competente) delle presenti Condizioni Generali.</p>
                
                <br><br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="width: 33.3333%; font-size: 8pt; vertical-align: top; padding: 0 15px;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="width: 33.3333%; font-size: 8pt; vertical-align: top; padding: 0 15px;">
                            &nbsp;
                        </td>
                        <td style="width: 33.3333%; font-size: 8pt; vertical-align: top; padding: 0 15px;">
                            <strong>Cliente</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                <pagebreak>
                
                <h1 style="font-size: 11pt; color: #18AEC7">AUTORIZZAZIONE E ACCETTAZIONE</h1>
                <table cellspacing="0" cellpadding="0" style="width: 50%;">
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Contratto N°:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_no'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Data stipula:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_date'] . '
                        </td>
                    </tr>
                </table><br>
                <table cellspacing="0" cellpadding="0" style="width: 55%;">
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo contratto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['contract_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Priorità contratto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['contract_priority'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Famiglia supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['device_family'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo di supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['device_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Dimensione Supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_size'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Supporto manomesso:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_manipulation'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo di recupero:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_type'] . '
                        </td>
                    </tr>';

                if($_recovery['customer_pdf_showprice']){
                    if ($_recovery['price_discount_customer']===0) {
                        $body .= '<tr>
                            <td style="font-size: 8pt;">
                                <strong>Preventivo stimato:</strong>
                            </td>
                            <td style="font-size: 8pt;">
                                ' . $_recovery['price_total_customer'] . ' + IVA
                            </td>
                        </tr>';
                    }
                    else {
                        $body .= '<tr>
                            <td style="font-size: 8pt;">
                                <strong>Preventivo stimato:</strong>
                            </td>
                            <td style="font-size: 8pt;">
                                ' . $_recovery['price_total_customer_without_discount'] . ' + IVA
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 8pt;">
                                <strong>Sconto:</strong>
                            </td>
                            <td style="font-size: 8pt;">
                                ' . $_recovery['price_discount_customer'] . '
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 8pt;">
                                <strong>Totale:</strong>
                            </td>
                            <td style="font-size: 8pt;">
                                <strong>' . $_recovery['price_total_customer'] . ' + IVA</strong>
                            </td>
                        </tr>';
                    }
                }

                $body .= '</table><br>';

                if(!$_reseller['is_admin']) {
                    $body .= '<p>Con la presente il/la sig.re/ra ' . $_reseller['nicename'] . ', ' . $_reseller['vat'] . $_reseller['fiscalcode']  . ' in qualità di Tecnico, consapevole delle responsabilità penali e civili a cui va incontro in caso di dichiarazioni false e mendaci, dichiara di essere stata autorizzata /o dal Cliente a dare l’ordine a ' . $_admin['nicename'] . ' di effettuare la diagnosi del supporto guasto, accettando ed attenendosi ai termini ed alle condizioni generali del contratto N°  ' . $_recovery['recovery_no'] . ', autorizzando al trattamento dei dati ai sensi della Legge 196/2003. Il firmatario del contratto è considerato come ordinante, anche se non è il proprietario dei dati o se il supporto guasto viene spedito da un terzo. Il firmatario conferma che ha preso visione e avuto una copia delle Condizioni Generali che regolano l’attività di recupero dati informatici svolta da ' . $_admin['nicename'] . ', comprensiva di allegati ed eventuale appendice.</p>';
                }
                else{
                    $body .= '<p>Con la presente il/la sig.re/ra ' . $_customer['nicename'] . ', ' . $_customer['vat'] . $_customer['fiscalcode'] . ', consapevole delle responsabilità penali e civili a cui va incontro in caso di dichiarazioni false e mendaci, dichiara di dare l’ordine a ' . $_admin['nicename'] . ' di effettuare la diagnosi del supporto guasto, accettando ed attenendosi ai termini ed alle condizioni generali del contratto N°  ' . $_recovery['recovery_no'] . ', autorizzando al trattamento dei dati ai sensi della Legge 196/2003. Il firmatario del contratto è considerato come ordinante, anche se non è il proprietario dei dati o se il supporto guasto viene spedito da un terzo. Il firmatario conferma che ha preso visione e avuto una copia delle Condizioni Generali che regolano l’attività di recupero dati informatici svolta da ' . $_admin['nicename'] . ', comprensiva di allegati ed eventuale appendice.</p>';
                }

                $body .= '<br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Cliente</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                <br><br>
                
                <h3 style="font-size: 9pt; color: #18AEC7">CESSIONE GRATUITA DEI SUPPORTI</h3>
                <p>Con la presente scrittura privata, il firmatario, consapevole delle responsabilità penali e civili a cui va incontro in caso di dichiarazioni false e mendaci, dichiara di:<br>
                [&nbsp;&nbsp;] Rivolere indietro il supporto, anche se disassemblato, in tutti i casi.<br>
                [&nbsp;&nbsp;] Autorizzare ' . $_admin['nicename'] . ' a trattenere il supporto in tutti i casi a titolo gratuito.</p>
                <br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Cliente</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                ';
                $filename = $this->makeSlugs($recovery_arr[0]['recovery_no'] . '-' . $this->configGet('site_name')) . '.pdf';

                $query = "SELECT attachment_id FROM sos_attachment WHERE attachment_filename=? AND recovery_id=? AND attachment_type='customer_pdf'";
                $values = array(
                    $filename,
                    $recovery_id
                );
                $attachment = $this->dbPreparedQuery($query, $values);
                if ($attachment->num_rows == 0) {
                    $query = "INSERT INTO sos_attachment (recovery_id, attachment_type, attachment_filename) VALUES (?,'customer_pdf',?)";
                    $values = array(
                        $recovery_id,
                        $filename
                    );
                    $this->dbPreparedQuery($query, $values);
                }

                $this->pdfGenerate($body, $path, $filename);
            }

            //
            // Reseller
            //

            if ($type == 'owner_pdf') {
                $body = '
                <h1 style="font-size: 11pt; color: #18AEC7">CONTRATTO DI DIAGNOSI E RECUPERO DATI INFORMATICI</h1>
                <p>Contratto N°' . $_recovery['recovery_no'] . ' del ' . $_recovery['recovery_date'] . ' stipulato per via telematica tra:</p>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="width: 50%; font-size: 8pt; vertical-align: top;">
                            <strong>' . $_admin['nicename'] . '</strong><br>
                            ' . $_admin['address'] . '<br>
                            ' . $_admin['address_zip'] . ' ' . $_admin['address_city'] . ' (' . $_admin['address_state'] . ')<br>
                            ' . $_admin['telephone'] . '
                        </td>
                        <td style="width: 50%; font-size: 8pt; vertical-align: top;">
                            <strong>' . $_reseller['nicename'] . '</strong><br>
                            ' . $_reseller['address'] . '<br>
                            ' . $_reseller['address_zip'] . ' ' . $_reseller['address_city'] . ' (' . $_reseller['address_state'] . ')<br>
                            ' . $_reseller['telephone'] . '<br>
                            <em style="color: #999">(da ora in poi denominato Partner)</em>
                        </td>
                    </tr>
                </table>
                <br><br>
                
                <h2 style="font-size: 10pt; color: #18AEC7; text-align: center;">CONDIZIONI GENERALI PER IL RECUPERO DATI DA SUPPORTO INFORMATICO ("Condizioni")</h2>
                
                <h3 style="font-size: 9pt; color: #18AEC7">1. ANALISI</h3>
                
                <h4 style="font-size: 8pt; color: #18AEC7">a. Ordine di analisi</h4>
                <p>' . $_admin['nicename'] . ', su incarico del Partner, provvederà all\'analisi del supporto danneggiato, dopo aver ricevuto e preso visione degli allegati alle presenti Condizioni, debitamente compilati e firmati, ed aver ricevuto conferma dell\'avvenuto incasso integrale della somma richiesta sulla base di quanto pattuito per le spese di analisi.</p>
                <p>La fase di analisi è finalizzata a stabilire:</p>
                <ol style="list-style: lower-roman">
                    <li>la natura della problematica rilevata,</li>
                    <li>il livello di integrità fisica del supporto,</li>
                    <li>la consistenza dei dati,</li>
                    <li>La modalità di intervento più opportuna, ove un intervento sia reputato possibile.</li>
                </ol>
                <p>' . $_admin['nicename'] . ' rilascerà un rapporto tecnico con l\'esito della fase di analisi, comprensivo dell\'analisi qualitativa e quantitativa relativa ai dati accessibili, unitamente a un preventivo di spesa che avrà una validità massima di 10 (dieci) giorni. ' . $_admin['nicename'] . ', in caso di rifiuto del preventivo di recupero dati e in considerazione della specificità e complessità delle procedure di analisi, delle quali il Partner dichiara di essere stato informato e di aver compreso ed accettato, non fornisce alcuna garanzia che i dati potranno essere accessibili nuovamente in tempi successivi, anche in seguito ad una nuova procedura di analisi. In caso di apertura di supporti a stato solido, gli stessi potrebbero essere restituiti aperti e disassemblati, senza che ciò comporti alcun diritto del Partner a riduzioni di prezzo o indennizzi o altre pretese di sorta.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">b. Durata dell\'analisi</h4>
                <p>Il tempo occorrente per la fase di analisi può variare in base alle problematiche tecniche riscontrate e al livello di priorità richiesta dal Partner. Eventuali indicazioni relative al tempo di analisi dovranno pertanto ritenersi esclusivamente indicative e non vincolanti nei confronti di ' . $_admin['nicename'] . '. ' . $_admin['nicename'] . ' non si assume nessuna responsabilità per eventuali danni, diretti o indiretti, legati ad un eventuale ritardo nella fase di analisi rispetto alla tempistica indicativa preventivata, né tale eventuale ritardo potrà costituire inadempimento o causa di risoluzione del contratto o dare alcun diritto o facoltà al Partner, incluso a titolo meramente esemplificativo la restituzione o la riduzione del costo dell\'analisi.</p>
        
                <h4 style="font-size: 8pt; color: #18AEC7">c. Monitoraggio e Comunicazioni</h4>
                <p>' . $_admin['nicename'] . ' metterà a disposizione del Partner un\'area sul proprio portale web, nella quale sarà possibile seguire, mediante accesso protetto da username e password, lo stato di avanzamento della lavorazione e l\'esito finale. La fruibilità di tale servizio e strettamente legata all\'accesso ad internet e ad ulteriori condizioni esterne; pertanto, non può essere garantito il suo funzionamento continuo. Al termine della fase di analisi sarà comunque comunicato, attraverso i riferimenti indicati dal Partner, l\'esito della lavorazione.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">d. Supporti Manomessi</h4>
                <p>I supporti fatti pervenire a ' . $_admin['nicename'] . ' privi dei sigilli di fabbrica, o con evidenti segni di manomissione in qualsiasi punto, saranno considerati supporti manomessi, e pertanto verrà applicato un sovrapprezzo per la lavorazione, debitamente indicato in anticipo.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">2. RECUPERO DATI</h3>
                
                <h4 style="font-size: 8pt; color: #18AEC7">a. Ordine per il recupero dati</h4>
                <p>' . $_admin['nicename'] . ' inizierà la fase di riversamento dei dati eventualmente recuperati su altri supporti idonei, indicati nel preventivo di spesa ed il cui acquisto sarà concordato anticipatamente con il Partner, solo a seguito del ricevimento del modulo di accettazione del preventivo di spesa, debitamente timbrato e firmato dal Partner per integrale accettazione. Il Partner ha facoltà di inviare unitamente al dispositivo danneggiato un supporto idoneo al riversamento dei dati, che ' . $_admin['nicename'] . ' si riserva di valutare ed accettare o rifiutare.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">b. Verifica consistenza dei dati</h4>
                <p>' . $_admin['nicename'] . ' esaminerà la consistenza dei dati mediante appositi applicativi. Tuttavia, in considerazione dell\'impossibilità di aprire i documenti mediante i rispettivi programmi per ragioni sia di eccessiva diversità e varietà degli stessi che di privacy, non può essere data alcuna garanzia sulla loro integrità.</p>
                
                <h4 style="font-size: 8pt; color: #18AEC7">c. Durata del recupero dati</h4>
                <p>Il tempo necessario per la fase di recupero dati e riversamento su altri supporti idonei potrà variare in base alla complessità del recupero stesso e alla difficoltà di lettura dei dati. Sebbene ' . $_admin['nicename'] . ' utilizzi strumenti, metodologie e procedure collaudate, durante la fase di recupero potrebbero comunque essere riscontrate o verificarsi circostanze inusuali che potrebbero portare ad un allungamento dei tempi indicativi preventivati. Pertanto, il tempo di recupero e riversamento dati stimato deve sempre considerarsi esclusivamente indicativo e non vincolante nei confronti di ' . $_admin['nicename'] . '. ' . $_admin['nicename'] . ' non si assume nessuna responsabilità per eventuali danni, diretti o indiretti, riconducibili ad un eventuale ritardo nella consegna dei dati recuperati rispetto alla tempistica indicativa preventivata, né tale eventuale ritardo potrà costituire inadempimento o causa di risoluzione del contratto o dare alcun diritto o facoltà al Partner, incluso a titolo meramente esemplificativo la restituzione o la riduzione del costo del recupero dati.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">3. SOSPENSIONE DELL\'ORDINE DI ANALISI O RECUPERO DATI</h3>
                <p>Il Partner, in qualsiasi momento, può richiedere la sospensione della fase di analisi o recupero dati senza aggravio di spese, attraverso una comunicazione scritta. Tale richiesta non dà comunque diritto, in nessun modo e in nessuna forma, al rimborso dei costi sostenuti fino al momento della comunicazione né degli anticipi versati. Il Partner e comunque tenuto al pagamento integrale dell\'attività svolta da ' . $_admin['nicename'] . ' fino al momento della ricezione della richiesta di sospensione, indipendentemente dai risultati raggiunti. In considerazione delle particolari procedure di recupero dati, il supporto potrà essere restituito al Partner in condizioni diverse da come consegnato, ovvero aperto o parzialmente disassemblato, senza che da ciò derivi alcun diritto o pretesa del Partner a rimborsi o indennizzi di sorta.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">4. LIVELLI DEL SERVIZIO</h3>
                <p>' . $_admin['nicename'] . ' mette a disposizione del Partner due tempistiche di lavorazione:</p>
                <ul>
                    <li><strong>Normale:</strong> prevede l\'avvio del processo di analisi secondo una lista di attesa, che in media varia tra i 7/10 giorni lavorativi, dal lunedì al venerdì a partire dalla data di ricezione del supporto a seguito dell\'accettazione
        dell\'ordine.</li>
                    <li><strong>Emergenza:</strong> garantisce al Partner l\'immediato inizio della procedura di analisi, evitando la lista di attesa della
        tempistica Normale, e l\'impegno continuativo dei tecnici sul supporto dal lunedì al venerdì a partire dalla data di ricezione del supporto a seguito dell\'accettazione dell\'ordine.</li>
                </ul>
                
                <h3 style="font-size: 9pt; color: #18AEC7">5. RESTITUZIONE DEL SUPPORTO</h3>
                <p>In caso di esito negativo delle operazioni di recupero dati, ove il Partner abbia prestato il suo consenso alla cessione gratuita del supporto mediante sottoscrizione della specifica clausola in calce all\'ordine, il supporto verrà trattenuto da ' . $_admin['nicename'] . ' senza ulteriore conferme o autorizzazioni una volta trascorsi 30 (trenta) giorni dalla data di accettazione dell\'ordine. Ove il Partner non abbia prestato il consenso alla cessione gratuita del supporto, lo stesso resterà a disposizione del Partner per il ritiro per 60 (sessanta) giorni dalla data di accettazione dell\'ordine, trascorsi i quali il supporto si intenderà comunque ceduto gratuitamente ad ' . $_admin['nicename'] . ' per fatti concludenti. In caso di esito positivo delle operazioni di recupero dati, il Partner ha l\'obbligo di provvedere al ritiro del supporto entro 20 (venti) giorni dalla data di accettazione dell\'ordine, sia in caso di accettazione che di rifiuto. Decorso tale termine senza che il Partner abbia provveduto al ritiro del supporto o a comunicare per iscritto le sue richieste a ' . $_admin['nicename'] . ', si intenderà che il Partner abbia esercitato il recesso dal contratto, accettando fin d\'ora il pagamento integrale di tutte le attività svolte da ' . $_admin['nicename'] . ' e con consenso alla cessione gratuita del supporto. In tal caso si provvederà alla rimozione sicura di tutti i dati presenti sul supporto e a smaltirlo secondo le disposizioni di legge.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">6. TRASPORTO E RESPONSABILITÀ</h3>
                <p>I supporti e la merce fatta pervenire a ' . $_admin['nicename'] . ' viaggiano sempre a carico e sotto la responsabilità del Partner. ' . $_admin['nicename'] . ' non si assume nessuna responsabilità per danni diretti o indiretti che potessero derivare dalla perdita, danneggiamento o furto del supporto in caso di ritiri e consegne effettuate tramite corriere. Il Partner dichiara di essere a conoscenza e di accettare tale rischio e dichiara sin da ora di rinunciare a rivalersi su ' . $_admin['nicename'] . ', in caso di perdita, danneggiamento o furto del supporto spedito mediante corriere o altro servizio.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">7. TRATTAMENTO DEI DATI</h3>
                <p>In conformità alla normativa in materia di protezione dei dati personali (Legge n.196/2003, Codice Privacy), ' . $_admin['nicename'] . ' raccoglierà e conserverà i dati anagrafici e commerciali relativi alle presenti Condizioni e agli ordini contratto, solo ed esclusivamente per adempiere agli obblighi fiscali e tributari. Le informazioni relative al recupero dati informatici, potenzialmente residenti sul supporto danneggiato, verranno trattate per le sole finalità strettamente collegate allo svolgimento dell\'attività tecnica di recupero. Tale trattamento è limitato al periodo di tempo necessario per il completamento del lavoro. Potrà comunque manifestarsi la necessità di avvalersi di collaborazioni di società esterne specialistiche, accuratamente selezionate da ' . $_admin['nicename'] . '. Il Partner pertanto, dichiarando di avere ricevuto l\'informativa di cui all\'art. 13 Codice Privacy, presta il consenso e autorizza ' . $_admin['nicename'] . ' al trattamento dei dati informatici in conformità alla normativa di cui alla Legge n.196/2003 e, in caso di collaborazioni esterne attivate da ' . $_admin['nicename'] . ', anche al trasferimento delle informazioni strettamente necessarie all\'espletamento dell\'attività di recupero dati.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">8. RESPONSABILITÀ</h3>
                <p>' . $_admin['nicename'] . ' non si assume alcuna responsabilità per la perdita di profitti da parte del Partner sia in modo diretto che indiretto. Altresì non si assume alcuna responsabilità per i ritardi nel rilascio dell\'analisi o del recupero dovuti a corrieri o a mancata reperibilità di parti di ricambio e/o software, perché introvabili, obsoleti o fuori produzione, che dovessero rendersi necessari per il processo di analisi e/o recupero. ' . $_admin['nicename'] . ' non si assume alcuna responsabilità per difetti verificatisi dopo la fase di copia che richiedano ulteriore lavorazione. Resta inteso e accettato dal Partner che, per portare a buon fine le operazioni di recupero dati, potrà essere necessario rimuovere sigilli di garanzia, utilizzare tecnologie anche sperimentali ed avvalersi della collaborazione di soggetti terzi, sia in Italia che all\'estero. Eventuali riparazioni dei supporti danneggiati effettuate da ' . $_admin['nicename'] . ' vanno considerate come meramente provvisorie, non definitive e finalizzate esclusivamente al recupero dei dati e non al riutilizzo del supporto. Il Partner dichiara di essere a conoscenza e di accettare che ' . $_admin['nicename'] . ', pur utilizzando specifici know-how e le migliori tecnologie, non dà alcuna garanzia di successo e non si assume alcuna responsabilità, per quanto consentito dalle norme inderogabili di legge, qualora, nel corso della fase di analisi e/o di recupero, dovesse verificarsi la perdita e/o la distruzione di dati dichiarati dal Partner residenti e/o potenzialmente accessibili. Poiché l\'intervento di analisi e recupero dati è effettuato su un supporto danneggiato, è sempre esclusa qualsiasi responsabilità per qualsiasi danno ad esso eventualmente arrecato. Il Partner e sempre obbligato ad eseguire, ove possibile, il backup dei dati prima dell\'invio del supporto danneggiato per l\'analisi.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">9. INVIO DATI RECUPERATI</h3>
                <p>' . $_admin['nicename'] . ' consegnerà al Partner una copia dei dati recuperati, conservandone una copia per il tempo strettamente necessario, in base alle norme di legge, al buon fine del trasporto e per l\'effettivo riscontro della regolarità dei dati da parte del Partner. In assenza di contestazioni scritte da parte del Partner entro 7 (sette) giorni dalla data della ricezione della copia dei dati recuperati, il servizio di recupero dati si riterrà perfezionato ed accettato dal Partner. La copia detenuta da ' . $_admin['nicename'] . ' verrà distrutta secondo le disposizioni di legge.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">10. FORZA MAGGIORE</h3>
                <p>Le seguenti circostanze costituiscono motivi di esenzione per ' . $_admin['nicename'] . ' dalle proprie obbligazioni contrattuali ove ne impediscano l\'adempimento o lo rendano irragionevolmente oneroso: controversie sindacali e altre circostanze al di fuori della sfera di controllo di ' . $_admin['nicename'] . ' come a titolo esemplificativo incendio, guerra, mobilitazioni o operazioni militari, requisizioni, confische, sequestri, interruzioni di energia o di connettività di rete informatica, sommovimenti popolari ed altresì inadempimenti o ritardi nelle consegne di terzi causate da motivi di esenzione del tipo di quelli qui elencati. I medesimi motivi di esenzione valgono allo stesso modo nel caso di soggetti terzi incaricati da ' . $_admin['nicename'] . ' nell\'ambito dell\'analisi e/o recupero dati.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">11. LEGGE E FORO COMPETENTE</h3>
                <p>Le presenti Condizioni, così come ogni contratto ad esse relativo, sono regolate esclusivamente dalla legge italiana. Per qualsiasi controversia dovesse insorgere in relazione alle presenti Condizioni e/o ad contratto ad esse relativo, sarà esclusivamente competente il tribunale nella cui circoscrizione ha sede ' . $_admin['nicename'] . ', salva la facoltà di quest\'ultima di agire anche presso il tribunale del luogo del Partner.</p>
                
                <br><br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Partner</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                <br><br>
                
                <p>Ai sensi e per gli effetti degli artt. 1341 e 1342 del codice civile, si dichiara di aver compreso e accettato specificamente gli artt.: 1 (Analisi); 2 (Recupero); 3 (Sospensione dell\'ordine di analisi o recupero dati); 5 (Restituzione del supporto); 6 (Trasporto e responsabilità); 7 (Trattamento dei dati); 8 (Responsabilità); 9 (Invio dati recuperati); 10 (Forza maggiore); 11 (Legge e Foro competente) delle presenti Condizioni Generali.</p>
                
                <br><br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Partner</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                <pagebreak>
                
                <h1 style="font-size: 11pt; color: #18AEC7">AUTORIZZAZIONE E ACCETTAZIONE</h1>
                <table cellspacing="0" cellpadding="0" style="width: 50%;">
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Contratto N°:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_no'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Data stipula:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_date'] . '
                        </td>
                    </tr>
                </table><br>
                <table cellspacing="0" cellpadding="0" style="width: 50%;">
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo contratto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['contract_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Priorità contratto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['contract_priority'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Famiglia supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['device_family'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo di supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['device_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Dimensione Supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_size'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Supporto manomesso:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_manipulation'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo di recupero:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_type'] . '
                        </td>
                    </tr>
                </table><br>
                
                <h2 style="font-size: 10pt; color: #18AEC7;">Prezzo cliente</h2>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Analisi*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Recupero*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Manomissione*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Priorità*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Totale*</strong>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_diagnosis_customer'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_recovery_customer'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_manumission_customer'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_priority_customer'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_total_customer'] . '
                        </td>
                    </tr>
                </table>
                <p style="font-size: 7pt;">* IVA esclusa</p><br>
                <p style="font-size: 7pt;">In caso di recupero negativo il prezzo addebitato sarà di ' . $_recovery['price_diagnosis_customer'] . '</p><br>
                
                <h2 style="font-size: 10pt; color: #18AEC7;">Prezzo partner</h2>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Analisi*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Recupero*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Manomissione*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Priorità*</strong>
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            <strong>Totale*</strong>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_diagnosis_owner'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_recovery_owner'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_manumission_owner'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_priority_owner'] . '
                        </td>
                        <td style="font-size: 8pt; text-align: center;">
                            ' . $_recovery['price_total_owner'] . '
                        </td>
                    </tr>
                </table>
                <p style="font-size: 7pt;">* IVA esclusa</p><br>
                <p style="font-size: 7pt;">In caso di recupero negativo il prezzo addebitato sarà di ' . $_recovery['price_diagnosis_owner'] . '</p><br>
                <p>Con la presente il/la sig.re/ra ' . $_reseller['nicename'] . ', ' . $_reseller['vat'] . $_reseller['fiscalcode'] .  ' in qualità di Tecnico, consapevole delle responsabilità penali e civili a cui va incontro in caso di dichiarazioni false e mendaci, dichiara di essere stata autorizzata /o dal Cliente a dare l’ordine a ' . $_admin['nicename'] . ' di effettuare la diagnosi del supporto guasto, accettando ed attenendosi ai termini ed alle condizioni generali del contratto N° ' . $_recovery['recovery_no'] . ', autorizzando al trattamento dei dati ai sensi della Legge 196/2003. Il firmatario del contratto è considerato come ordinante, anche se non è il proprietario dei dati o se il supporto guasto viene spedito da un terzo. Il firmatario conferma che ha preso visione e avuto una copia delle Condizioni Generali che regolano l’attività di recupero dati informatici svolta da ' . $_admin['nicename'] . ', comprensiva di allegati ed eventuale appendice.</p>
                <br><br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Partner</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                <br><br>
                
                <h3 style="font-size: 9pt; color: #18AEC7">CESSIONE GRATUITA DEI SUPPORTI</h3>
                <p>Con la presente scrittura privata, il firmatario, consapevole delle responsabilità penali e civili a cui va incontro in caso di dichiarazioni false e mendaci, dichiara di:<br>
                [&nbsp;&nbsp;] Rivolere indietro il supporto, anche se disassemblato, in tutti i casi.<br>
                [X] Autorizzare ' . $_admin['nicename'] . ' a trattenere il supporto in tutti i casi a titolo gratuito.</p>
                
                <h3 style="font-size: 9pt; color: #18AEC7">RICHIESTA PREVENTIVO RIPARAZIONE</h3>
                <p>[&nbsp;&nbsp;] Si richiede preventivo per eventuale riparazione del supporto dopo la fase di recupero.<br>
                [&nbsp;&nbsp;] Non si richiede preventivo per eventuale riparazione del supporto dopo la fase di recupero.</p>
                <br><br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Partner</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                ';

                $filename = $this->makeSlugs($recovery_arr[0]['recovery_no']) . '.pdf';

                $query = "SELECT attachment_id FROM sos_attachment WHERE attachment_filename=? AND recovery_id=? AND attachment_type='owner_pdf'";
                $values = array(
                    $filename,
                    $recovery_id
                );
                $attachment = $this->dbPreparedQuery($query, $values);
                if ($attachment->num_rows == 0) {
                    $query = "INSERT INTO sos_attachment (recovery_id, attachment_type, attachment_filename) VALUES (?,'owner_pdf',?)";
                    $values = array(
                        $recovery_id,
                        $filename
                    );
                    $this->dbPreparedQuery($query, $values);
                }

                $this->pdfGenerate($body, $path, $filename);
            }

            //
            // Quote
            //

            if ($type == 'quote_pdf') {
                $body = '
                <p>Cliente ' . $_customer['nicename'] . '<br>Riferimento n° ' . $_recovery['recovery_no'] . '</p>
                <h1 style="font-size: 11pt; color: #18AEC7">INTERVENTO DI RECUPERO DATI</h1>
                <p>Il dispositivo pervenutoci è stato esaminato secondo la procedura standard, impiegando software e strumentazione dedicata.</p><br>';

                if($_recovery['quote_analysis']) {
                    $body .= '<h2 style="font-size: 10pt; color: #18AEC7;">ANALISI PRELIMINARE</h2>' . html_entity_decode($_recovery['quote_analysis']);
                }
                if($_recovery['quote_procedure']) {
                    $body .= '<h2 style="font-size: 10pt; color: #18AEC7;">PROCEDURA UTILIZZATA</h2>' . html_entity_decode($_recovery['quote_procedure']);
                }
                if($_recovery['quote_conclusions']) {
                    $body .= '<h2 style="font-size: 10pt; color: #18AEC7;">CONCLUSIONI</h2>' . html_entity_decode($_recovery['quote_conclusions']);
                }
                if($_recovery['quote_analysis'] || $_recovery['quote_procedure'] || $_recovery['quote_conclusions']) {
                    $body .= '<pagebreak>';
                }

                $body .= '<h1 style="font-size: 11pt; color: #18AEC7">AUTORIZZAZIONE E ACCETTAZIONE</h1>
                <table cellspacing="0" cellpadding="0" style="width: 50%;">
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Intervento N°:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_no'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Data stipula:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_date'] . '
                        </td>
                    </tr>
                </table><br>
                <table cellspacing="0" cellpadding="0" style="width: 50%;">
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo contratto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['contract_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Priorità contratto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['contract_priority'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Famiglia supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['device_family'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo di supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['device_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Dimensione Supporto:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_size'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Supporto manomesso:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_manipulation'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt;">
                            <strong>Tipo di recupero:</strong>
                        </td>
                        <td style="font-size: 8pt;">
                            ' . $_recovery['recovery_type'] . '
                        </td>
                    </tr>
                </table><br>';


                if($_recovery['quote_pdf_showprice']) {
                    $body .= '<h2 style="font-size: 10pt; color: #18AEC7;">Prezzo</h2>
                    <table cellspacing="0" cellpadding="0" style="width: 100%;">
                        <tr>
                            <td style="font-size: 8pt; text-align: center;">
                                <strong>Analisi*</strong>
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                <strong>Recupero*</strong>
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                <strong>Manomissione*</strong>
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                <strong>Priorità*</strong>
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                <strong>Sconto*</strong>
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                <strong>Totale* **</strong>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 8pt; text-align: center;">
                                ' . $_recovery['price_diagnosis_customer'] . '
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                ' . $_recovery['price_recovery_customer'] . '
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                ' . $_recovery['price_manumission_customer'] . '
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                ' . $_recovery['price_priority_customer'] . '
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                ' . $_recovery['price_discount_customer'] . '
                            </td>
                            <td style="font-size: 8pt; text-align: center;">
                                ' . $_recovery['price_total_customer'] . '
                            </td>
                        </tr>
                    </table>
                    <p style="font-size: 7pt;">* IVA esclusa</p><br>
                    <p style="font-size: 7pt;">In caso di recupero negativo il prezzo addebitato sarà di ' . $_recovery['price_diagnosis_customer'] . '</p><br>';
                }

                $body .= '
                <h3 style="font-size: 9pt; color: #18AEC7">Condizioni</h3>
                <p>IVA: Vostro Carico<br>Pagamento: Bonifico Bancario Anticipato</p><br><br>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Data</strong><br><br><br>
                            _________________________________________________
                        </td>
                        <td style="font-size: 8pt; vertical-align: top;">
                            <strong>Cliente</strong><br><br><br>
                            _________________________________________________
                        </td>
                    </tr>
                </table>
                ';

                $filename = $this->makeSlugs($recovery_arr[0]['recovery_no']  . '-preventivo-' . $this->configGet('site_name')) . '.pdf';

                $query = "SELECT attachment_id FROM sos_attachment WHERE attachment_filename=? AND recovery_id=? AND attachment_type='quote_pdf'";
                $values = array(
                    $filename,
                    $recovery_id
                );
                $attachment = $this->dbPreparedQuery($query, $values);
                if ($attachment->num_rows == 0) {
                    $query = "INSERT INTO sos_attachment (recovery_id, attachment_type, attachment_filename) VALUES (?,'quote_pdf',?)";
                    $values = array(
                        $recovery_id,
                        $filename
                    );
                    $this->dbPreparedQuery($query, $values);
                }

                $this->pdfGenerate($body, $path, $filename);
            }

            //
            // Lab
            //

            if ($type == 'lab_pdf') {

                $recovery_history = unserialize($_recovery['recovery_history']);
                $_recovery['lab_date'] = date('d/m/Y');
                foreach($recovery_history as $history_item){
                    if($history_item['status_id']==12){
                        $_recovery['lab_date'] = date( 'd/m/Y', strtotime( $history_item['date'] ) );
                    }
                }

                //  numero recupero, questionario, data creazione stato
                $body = '<h1 style="font-size: 11pt; color: #18AEC7">Riferimento n° ' . $_recovery['recovery_no'] . '</h1>
                <table cellspacing="0" cellpadding="0" style="width: 100%;">
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Data richiesta:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['lab_date'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Famiglia supporto:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['device_family'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Tipo di supporto:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['device_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Dimensione Supporto:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_size'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Supporto manomesso:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_manipulation'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Tipo di recupero:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_type'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Produttore:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['brand_name'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Modello:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['model_name'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>S/N:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_sn'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Sistema operativo:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['os_name'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Formato disco:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['diskformat_name'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Tipo di malfunzionamento:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['issues'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Descrivi il malfunzionamento (quando e in che circostanze):</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_malfunction'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Descrivi eventuali tentativi già effettuati:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_attempts'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Descrivi i dati più importanti da recuperare:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_important_data'] . '
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            <strong>Ulteriori informazioni:</strong>
                        </td>
                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                            ' . $_recovery['recovery_other_info'] . '
                        </td>
                    </tr>
                </table>';

                $filename = $this->makeSlugs($recovery_arr[0]['recovery_no']  . '-lab-' . $this->configGet('site_name')) . '.pdf';

                $query = "SELECT attachment_id FROM sos_attachment WHERE attachment_filename=? AND recovery_id=? AND attachment_type='lab_pdf'";
                $values = array(
                    $filename,
                    $recovery_id
                );
                $attachment = $this->dbPreparedQuery($query, $values);
                if ($attachment->num_rows == 0) {
                    $query = "INSERT INTO sos_attachment (recovery_id, attachment_type, attachment_filename) VALUES (?,'lab_pdf',?)";
                    $values = array(
                        $recovery_id,
                        $filename
                    );
                    $this->dbPreparedQuery($query, $values);
                }

                $this->pdfGenerate($body, $path, $filename);
            }

            //
            // Summary
            //

            if ($type == 'summary') {

                $query = 'SELECT user_id, user_email FROM sos_user WHERE user_id=? LIMIT 1';
                $values = array( $recovery_arr[0]['recovery_customer'] );
                $user = $this->dbPreparedQuery($query, $values);
                if($user->num_rows>0){
                    $user_arr = $this->fetchResults($user);
                }

                $_customer['email'] = $user_arr[0]['user_email'];

                $body = '<h1 style="font-size: 11pt; color: #000000; text-align: right;">Riferimento N°' . $_recovery['recovery_no'] . '<br>del ' . $_recovery['recovery_date'] . '</h1>
                    <h1 style="font-size: 11pt; color: #18AEC7; padding-top: 10mm; padding-bottom: 1mm;">Dettagli cliente</h1>
                    <div style="padding-bottom: 2mm;">
                        <strong>' . $_customer['nicename'] . '</strong><br>
                        ' . $_customer['address'] . '<br>
                        ' . $_customer['address_zip'] . ' ' . $_customer['address_city'] . ' (' . $_customer['address_state'] . ')<br>
                        ' . $_customer['telephone'] . '<br>
                        ' . $_customer['email'] . '<br>
                        ' . $_customer['vat'] . $_customer['fiscalcode'] . '<br>
                        ' . $_customer['sdi'] . '
                    </div>
                    
                    <table cellspacing="0" cellpadding="0" style="width: 100%; padding-top: 2mm; padding-bottom: 2mm;">
                        <tr>
                            <td style="width: 50%; vertical-align: top; padding-right: 1mm;">
                                <h1 style="font-size: 11pt; color: #18AEC7">Dispositivo</h1>
                                <table cellspacing="0" cellpadding="0" style="padding-top: 2mm;">
                                    <tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>Produttore:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                            ' . $_recovery['brand_name'] . '
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>Modello:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 1mm; width: 50%;">
                                            ' . $_recovery['model_name'] . '
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>S/N:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                            ' . $_recovery['recovery_sn'] . '
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>Sistema operativo:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                            ' . $_recovery['os_name'] . '
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>Formato disco:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                            ' . $_recovery['diskformat_name'] . '
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 50%; vertical-align: top; padding-left: 1mm;">
                                <h1 style="font-size: 11pt; color: #18AEC7">Preventivo di massima</h1>
                                <table cellspacing="0" cellpadding="0" style="padding-top: 2mm;">
                                    <tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>Preventivo stimato:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                            ' . $_recovery['price_total_customer_without_discount'] . ' + IVA
                                        </td>
                                    </tr>';
                if ($recovery_arr[0]['price_discount_customer']>0) {
                    $body .= '<tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>Sconto:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                            ' . $_recovery['price_discount_customer'] . '
                                        </td>
                                    </tr>';
                }

                $body .= '<tr>
                                        <td style="font-size: 8pt; padding-right: 2mm; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>Totale:</strong>
                                        </td>
                                        <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                            <strong>' . $_recovery['price_total_customer'] . ' + IVA</strong>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                    
                    <h1 style="font-size: 11pt; color: #18AEC7">Malfunzionamento</h1>
                    <table cellspacing="0" cellpadding="0" style="padding-bottom: 2mm;">
                        <tr>
                            <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                <strong>Tipo di malfunzionamento:</strong><br>
                                ' . $_recovery['issues'] . '
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                <strong>Descrivi il malfunzionamento (quando e in che circostanze):</strong><br>
                                ' . $_recovery['recovery_malfunction'] . '
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                <strong>Descrivi eventuali tentativi già effettuati:</strong><br>
                                ' . $_recovery['recovery_attempts'] . '
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                <strong>Descrivi i dati più importanti da recuperare:</strong><br>
                                ' . $_recovery['recovery_important_data'] . '
                            </td>
                        </tr>';

                if ($_recovery['recovery_other_info']) {
                    $body .= '<tr>
                            <td style="font-size: 8pt; padding-bottom: 2mm; vertical-align: top;">
                                <strong>Ulteriori informazioni:</strong><br>
                                ' . $_recovery['recovery_other_info'] . '
                            </td>
                        </tr>';
                }

                $body .= '</table>
                    
                    <p style="font-size: 8pt;">Puoi verificare lo stato del recupero al seguente link: <span style="color: #18AEC7; text-decoration: underline;">' . kode_vars['app_url'] . '</span></p><br><br><br><br>
                    
                    <div style="text-align: right">
                        <strong>Firma per conferma della correttezza dei dati e consegna del supporto</strong><br><br><br>
                        _________________________________________________
                    </div>';

                $filename = $this->makeSlugs($recovery_arr[0]['recovery_no']  . '-summary-' . $this->configGet('site_name')) . '.pdf';

                $query = "SELECT attachment_id FROM sos_attachment WHERE attachment_filename=? AND recovery_id=? AND attachment_type='summary'";
                $values = array(
                    $filename,
                    $recovery_id
                );
                $attachment = $this->dbPreparedQuery($query, $values);
                if ($attachment->num_rows == 0) {
                    $query = "INSERT INTO sos_attachment (recovery_id, attachment_type, attachment_filename) VALUES (?,'summary',?)";
                    $values = array(
                        $recovery_id,
                        $filename
                    );
                    $this->dbPreparedQuery($query, $values);
                }

                $this->pdfGenerate($body, $path, $filename);
            }
        }

        return true;
    }

    public function sosGetStats($dateFrom, $dateTo){

        $stats = array();
        $current_user_role = $this->userGetGroup();
        $current_user_id = $this->userGetId();

        $ownerQuery = '';
        if( $current_user_role!=1 ){
            $ownerQuery = 'AND r.recovery_owner = ' . $current_user_id;
        }

        //
        // opened
        //

        $query = 'SELECT COUNT(r.recovery_id) AS count
FROM sos_recovery r 
WHERE (r.status_id!=1 AND r.status_id!=9 AND r.status_id!=10 AND r.status_id!=11)
    AND DATE(recovery_created)>=? 
    AND DATE(recovery_created)<=?
    '.$ownerQuery;
        $values = array(
            date("Y-m-d", strtotime($dateFrom)),
            date("Y-m-d", strtotime($dateTo))
        );
        $recovery = $this->dbPreparedQuery($query, $values);

        if ($recovery->num_rows>0) {
            $recovery_arr = $this->fetchResults($recovery);
            $stats['opened'] = $recovery_arr[0]['count'];
        }
        else{
            $stats['opened'] = 0;
        }


        //
        // closed_positive
        //

        $query = 'SELECT COUNT(h.recovery_id) AS count
FROM sos_statushistory h, sos_recovery r 
WHERE h.recovery_id=r.recovery_id 
    AND (h.status_id=9 OR h.status_id=11) 
    AND DATE(statushistory_date)>=? 
    AND DATE(statushistory_date)<=?
    '.$ownerQuery;
        $values = array(
            date("Y-m-d", strtotime($dateFrom)),
            date("Y-m-d", strtotime($dateTo))
        );
        $recovery = $this->dbPreparedQuery($query, $values);

        if ($recovery->num_rows>0) {
            $recovery_arr = $this->fetchResults($recovery);
            $stats['closed_positive'] = $recovery_arr[0]['count'];
        }
        else{
            $stats['closed_positive'] = 0;
        }


        //
        // closed_negative
        //

        $query = 'SELECT COUNT(h.recovery_id) AS count
FROM sos_statushistory h, sos_recovery r 
WHERE h.recovery_id=r.recovery_id 
    AND h.status_id=10
    AND DATE(statushistory_date)>=? 
    AND DATE(statushistory_date)<=?
    '.$ownerQuery;
        $values = array(
            date("Y-m-d", strtotime($dateFrom)),
            date("Y-m-d", strtotime($dateTo))
        );
        $recovery = $this->dbPreparedQuery($query, $values);

        if ($recovery->num_rows>0) {
            $recovery_arr = $this->fetchResults($recovery);
            $stats['closed_negative'] = $recovery_arr[0]['count'];
        }
        else{
            $stats['closed_negative'] = 0;
        }

        return $stats;
    }

    public function sosUpdateDiscount($discount_id, $discount_data){
        $pageMessages = array();

        if( !(empty($discount_data['discount_name']) || empty($discount_data['discount_from']) || empty($discount_data['discount_to']) || empty($discount_data['discount_value'])) ) {
            if ($discount_id) {
                $query = 'UPDATE sos_discount SET discount_name=?, discount_from=?, discount_to=?, discount_value=? WHERE discount_id=?';
                $values = array(
                    $discount_data['discount_name'],
                    $discount_data['discount_from'],
                    $discount_data['discount_to'],
                    $discount_data['discount_value'],
                    $discount_id
                );
                $this->dbPreparedQuery($query, $values);
            }
            else{
                $query = 'INSERT INTO sos_discount (discount_name, discount_from, discount_to, discount_value) VALUES (?, ?, ?, ?)';
                $values = array(
                    $discount_data['discount_name'],
                    $discount_data['discount_from'],
                    $discount_data['discount_to'],
                    $discount_data['discount_value']
                );
                $this->dbPreparedQuery($query, $values);

                $query = 'SELECT discount_id FROM sos_discount WHERE discount_name=? AND discount_from=? AND discount_to=? AND discount_value=? LIMIT 1';
                $values = array(
                    $discount_data['discount_name'],
                    $discount_data['discount_from'],
                    $discount_data['discount_to'],
                    $discount_data['discount_value']
                );
                $_discount = $this->dbPreparedQuery($query, $values);
                $_discount_arr = $this->fetchResults($_discount);

                $discount_id = $_discount_arr[0]['discount_id'];
            }

            array_push($pageMessages, array(
                'success' => true,
                'message' => 'Scontistica salvata con successo.',
                'id' => $discount_id
            ));
        }
        else{
            $error = true;
            array_push($pageMessages, array(
                'success' => false,
                'message' => 'Si prega di compilare tutti i campi obbligatori.'
            ));
        }

        return $pageMessages;
    }
}
