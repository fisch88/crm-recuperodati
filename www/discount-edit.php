<?php

//
// Include bootstrap
//

// DEBUG
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);


$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Access permissions
//

$current_user_role = $kodeClass->userGetGroup();
$current_user_id = $kodeClass->userGetId();

$discount_id = $kodeClass->sanitize('get', 'id', 'int');

if ( $current_user_role!=1 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}


//
// Get user data
//

$query = 'SELECT discount_id, discount_name, discount_from, discount_to, discount_value FROM sos_discount WHERE discount_id=? LIMIT 1';
$values = array( $discount_id );
$discount = $kodeClass->dbPreparedQuery($query, $values);

if($discount->num_rows > 0){
    $discount_arr = $kodeClass->fetchResults($discount);

    // Formatta le date per renderle compatibili con Twig
    if (!empty($discount_arr[0]['discount_from'])) {
        $discount_arr[0]['discount_from'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $discount_arr[0]['discount_from'])));
    }
    if (!empty($discount_arr[0]['discount_to'])) {
        $discount_arr[0]['discount_to'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $discount_arr[0]['discount_to'])));
    }
}


if (!empty($discount_arr[0]['discount_from'])) {
    $discount_arr[0]['discount_from'] = date('Y-m-d H:i:s', strtotime($discount_arr[0]['discount_from']));
}

if (!empty($discount_arr[0]['discount_to'])) {
    $discount_arr[0]['discount_to'] = date('Y-m-d H:i:s', strtotime($discount_arr[0]['discount_to']));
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

    $discount_data['discount_name']        = $kodeClass->sanitize('post', 'discount_name', 'string');
    $discount_data['discount_from']        = $kodeClass->sanitize('post', 'discount_from', 'int');
    $discount_data['discount_to']          = $kodeClass->sanitize('post', 'discount_to', 'int');
    $discount_data['discount_value']       = $kodeClass->sanitize('post', 'discount_value', 'string') * 100;

    $discount_data['current_time']       = date('Y-m-d H:i:s');

    $pageMessages = $kodeClass->sosUpdateDiscount($discount_id, $discount_data);

    if($pageMessages[0]['success']) {
        $_SESSION['page_messages'] = $pageMessages;
        $kodeClass->redirect(kode_vars['base_url'] . 'scontistica/modifica/' . $pageMessages[0]['id'] . '/');
    }

}


//
// Create form
//

if($discount_id){
    $form_action = kode_vars['base_url'] . 'scontistica/modifica/' . $discount_id . '/';
    $form_label = 'Modifica';
}
else{
    $form_action = kode_vars['base_url'] . 'scontistica/nuovo/';
    $form_label = 'Salva';
}

$pageContent = array(
    'form' => array(
        'action' => $form_action,
        'submit_label' => $form_label,
        'fieldset' => array(
            array(
                'legend' => 'Informazioni Account',
                'fields' => array(
                    array(
                        'type' => 'input',
                        'label' => 'Nome',
                        'name' => 'discount_name',
                        'value' => !empty($discount_id) ? $discount_arr[0]['discount_name'] : ''
                    ),
                    array(
                        'type' => 'break'
                    ),
                    array(
                        'type' => 'input',
                        'html_type' => 'number',
                        'label' => 'Da',
                        'name' => 'discount_from',
                        'value' => !empty($discount_id) ? $discount_arr[0]['discount_from'] : ''
                    ),
                    array(
                        'type' => 'input',
                        'html_type' => 'number',
                        'label' => 'A',
                        'name' => 'discount_to',
                        'value' => !empty($discount_id) ? $discount_arr[0]['discount_to'] : ''
                    ),
                    array(
                        'type' => 'input',
                        'html_type' => 'number',
                        'label' => 'Valore',
                        'name' => 'discount_value',
                        'append' => '%',
                        'value' => !empty($discount_id) ? $discount_arr[0]['discount_value'] / 100 : ''
                    ),
                )
            )
        ),
        'messages' => $pageMessages
    )
);


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
