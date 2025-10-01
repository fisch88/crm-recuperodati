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
$current_user_id = $kodeClass->userGetId();

if ( $current_user_role!=1 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}


//
// Save _POST data
//

if( $kodeClass->sanitize('post', 'save_data', 'string') ){

    $pageMessages = array();

    $user_data['site_name']             = $kodeClass->sanitize('post', 'site_name', 'string');
    $user_data['site_email']            = $kodeClass->sanitize('post', 'site_email', 'email');
    $user_data['site_email_replyto']    = $kodeClass->sanitize('post', 'site_email_replyto', 'email');

    $user_data['company_nicename']      = $kodeClass->sanitize('post', 'company_nicename', 'string');
    $user_data['company_address']       = $kodeClass->sanitize('post', 'company_address', 'string');
    $user_data['company_zip']           = $kodeClass->sanitize('post', 'company_zip', 'string');
    $user_data['company_city']          = $kodeClass->sanitize('post', 'company_city', 'string');
    $user_data['company_state']         = $kodeClass->sanitize('post', 'company_state', 'string');
    $user_data['company_country']       = $kodeClass->sanitize('post', 'company_country', 'string');
    $user_data['company_phone']         = $kodeClass->sanitize('post', 'company_phone', 'string');
    $user_data['company_vat']           = $kodeClass->sanitize('post', 'company_vat', 'string');
    $user_data['company_fiscalcode']    = $kodeClass->sanitize('post', 'company_fiscalcode', 'string');
    $user_data['company_whatsapp']      = $kodeClass->sanitize('post', 'company_whatsapp', 'string');
    $user_data['company_website']       = $kodeClass->sanitize('post', 'company_website', 'string');
    $user_data['company_rea']       = $kodeClass->sanitize('post', 'company_rea', 'string');

    $error = false;

    foreach($user_data as $key=>$item){
        $mandatoryFields = array();
        if( !in_array($key, $mandatoryFields) && $item==='' ){
            echo $key;
            array_push($pageMessages, array(
                'success' => false,
                'message' => 'Si prega di compilare tutti i campi.'
            ));
            $error = true;
            break;
        }
    }

    if(!$error){
        $kodeClass->configSet('site_name', $user_data['site_name']);
        $kodeClass->configSet('site_email', $user_data['site_email']);
        $kodeClass->configSet('site_email_replyto', $user_data['site_email_replyto']);

        $kodeClass->configSet('company_nicename', $user_data['company_nicename']);
        $kodeClass->configSet('company_address', $user_data['company_address']);
        $kodeClass->configSet('company_zip', $user_data['company_zip']);
        $kodeClass->configSet('company_city', $user_data['company_city']);
        $kodeClass->configSet('company_state', $user_data['company_state']);
        $kodeClass->configSet('company_country', $user_data['company_country']);
        $kodeClass->configSet('company_phone', $user_data['company_phone']);
        $kodeClass->configSet('company_vat', $user_data['company_vat']);
        $kodeClass->configSet('company_fiscalcode', $user_data['company_fiscalcode']);
        $kodeClass->configSet('company_whatsapp', $user_data['company_whatsapp']);
        $kodeClass->configSet('company_website', $user_data['company_website']);
        $kodeClass->configSet('company_rea', $user_data['company_rea']);

        array_push($pageMessages, array(
            'success' => true,
            'message' => 'Campi salvati correttamente'
        ));

        $_SESSION['page_messages'] = $pageMessages;
    }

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
// Create form
//


$pageContent = array(
    'form' => array(
        'action' => kode_vars['base_url'] . 'admin/config/',
        'submit_label' => 'Salva',
        'fieldset' => array(
            array(
                'legend' => 'Generali',
                'fields' => array(
                    array(
                        'type' => 'input',
                        'label' => 'Nome applicativo',
                        'name' => 'site_name',
                        'value' => $kodeClass->configGet('site_name'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Email mittente',
                        'name' => 'site_email',
                        'value' => $kodeClass->configGet('site_email'),
                        'required' => true,
                        'html_type' => 'email'
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Email risposta',
                        'name' => 'site_email_replyto',
                        'value' => $kodeClass->configGet('site_email_replyto'),
                        'required' => true,
                        'html_type' => 'email'
                    ),
                )
            ),
            array(
                'legend' => 'Azienda',
                'fields' => array(
                    array(
                        'type' => 'input',
                        'label' => 'Ragione sociale',
                        'name' => 'company_nicename',
                        'value' => $kodeClass->configGet('company_nicename'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Indirizzo',
                        'name' => 'company_address',
                        'value' => $kodeClass->configGet('company_address'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'CAP',
                        'name' => 'company_zip',
                        'value' => $kodeClass->configGet('company_zip'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Città',
                        'name' => 'company_city',
                        'value' => $kodeClass->configGet('company_city'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Provincia',
                        'name' => 'company_state',
                        'value' => $kodeClass->configGet('company_state'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Nazione',
                        'name' => 'company_country',
                        'value' => $kodeClass->configGet('company_country'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Telefono',
                        'name' => 'company_phone',
                        'value' => $kodeClass->configGet('company_phone'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Whatsapp',
                        'name' => 'company_whatsapp',
                        'value' => $kodeClass->configGet('company_whatsapp'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Sito web',
                        'name' => 'company_website',
                        'value' => $kodeClass->configGet('company_website'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'P.IVA',
                        'name' => 'company_vat',
                        'value' => $kodeClass->configGet('company_vat'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'C.F.',
                        'name' => 'company_fiscalcode',
                        'value' => $kodeClass->configGet('company_fiscalcode'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'REA',
                        'name' => 'company_rea',
                        'value' => $kodeClass->configGet('company_rea'),
                        'required' => true
                    ),
                )
            ),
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
