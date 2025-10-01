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

$user_role = $kodeClass->userGetGroup();
if ( $user_role!=1 && $user_role!=2 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}


//
// Get user data
//

$user_id = $kodeClass->userGetId();

$query = 'SELECT user_id, user_email, usergroup_id, parent_id, user_active FROM sos_user WHERE user_id=? AND user_active=1 LIMIT 1';
$values = array( $user_id );
$user = $kodeClass->dbPreparedQuery($query, $values);
if($user->num_rows>0){
    $user_arr = $kodeClass->fetchResults($user);
}
else{
    exit();
}


//
// Form messages
//

$pageMessages = array();


//
// Save _POST data
//

if( $kodeClass->sanitize('post', 'save_data', 'string') ){

    $user_data['usergroup_id']       = $user_arr[0]['usergroup_id'];
    $user_data['parent_id']          = $user_arr[0]['parent_id'];
    $user_data['user_active']        = $user_arr[0]['user_active'];
    $user_data['company_name']       = $kodeClass->sanitize('post', 'company_name', 'string');
    $user_data['firstname']          = $kodeClass->sanitize('post', 'firstname', 'string');
    $user_data['lastname']           = $kodeClass->sanitize('post', 'lastname', 'string');
    $user_data['vat']                = $kodeClass->sanitize('post', 'vat', 'string');
    $user_data['sdi']                = $kodeClass->sanitize('post', 'sdi', 'string');
    $user_data['fiscalcode']         = $kodeClass->sanitize('post', 'fiscalcode', 'string');
    $user_data['user_email']         = $kodeClass->sanitize('post', 'user_email', 'email');
    $user_data['telephone']          = $kodeClass->sanitize('post', 'telephone', 'string');
    $user_data['current_password']   = $kodeClass->sanitize('post', 'current_password', 'string');
    $user_data['password']           = $kodeClass->sanitize('post', 'password', 'string');
    $user_data['password_repeat']    = $kodeClass->sanitize('post', 'password_repeat', 'string');

    $user_data['address']            = $kodeClass->sanitize('post', 'address', 'string');
    $user_data['address_zip']        = $kodeClass->sanitize('post', 'address_zip', 'string');
    $user_data['address_city']       = $kodeClass->sanitize('post', 'address_city', 'string');
    $user_data['address_state']      = $kodeClass->sanitize('post', 'address_state', 'string');
    $user_data['address_country']    = $kodeClass->sanitize('post', 'address_country', 'string');

    $user_data['current_time']       = date('Y-m-d H:i:s');

    $pageMessages = $kodeClass->userUpdateProfile($user_id, $user_data);

    if($pageMessages[0]['success']) {
        $_SESSION['page_messages'] = $pageMessages;
        $kodeClass->redirect(kode_vars['base_url'] . 'utenti/modifica/' . $pageMessages[0]['user_id'] . '/');
    }

}


//
// Create form
//

// Countries

$user_country = $kodeClass->userGetMeta($user_arr[0]['user_id'], 'address_country');

$countries = $kodeClass->dbQuery('SELECT id, name FROM sos_country ORDER BY name ASC');
$countries_arr = $kodeClass->fetchResults($countries);
$countriesSelect = array(
    array(
        'value' => '',
        'label' => 'Seleziona'
    )
);
$selectedCountry = $user_country;
foreach($countries_arr as $country){
    if( $country['id']==$selectedCountry ){
        $selected = true;
    }
    else{
        $selected = false;
    }

    array_push(
        $countriesSelect,
        array(
            'value' => $country['id'],
            'label' => $country['name'],
            'selected' => $selected
        )
    );
}

$pageContent = array(
    'form' => array(
        'action' => kode_vars['base_url'] . 'account/modifica/',
        'submit_label' => 'Modifica',
        'fieldset' => array(
            array(
                'legend' => 'Informazioni Account',
                'fields' => array(
                    array(
                        'type' => 'input',
                        'label' => 'Ragione sociale',
                        'name' => 'company_name',
                        'value' => $kodeClass->userGetMeta($user_id, 'company_name'),
                        'row_css_class' => 'col-12',
                        //'required' => true,
                        'readonly' => $user_role!=1 ? true : false
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Nome',
                        'name' => 'firstname',
                        'value' => $kodeClass->userGetMeta($user_id, 'firstname'),
                        'required' => true,
                        'readonly' => $user_role!=1 ? true : false
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Cognome',
                        'name' => 'lastname',
                        'value' => $kodeClass->userGetMeta($user_id, 'lastname'),
                        'required' => true,
                        'readonly' => $user_role!=1 ? true : false
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'P.IVA',
                        'name' => 'vat',
                        'value' => $kodeClass->userGetMeta($user_id, 'vat'),
                        //'required' => true,
                        'readonly' => $user_role!=1 ? true : false
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'SDI',
                        'name' => 'sdi',
                        'value' => $kodeClass->userGetMeta($user_id, 'sdi'),
                        'required' => true,
                        'readonly' => $user_role!=1 ? true : false
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Codice Fiscale',
                        'name' => 'fiscalcode',
                        'value' => $kodeClass->userGetMeta($user_id, 'fiscalcode'),
                        'required' => true,
                        'readonly' => $user_role!=1 ? true : false
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Email',
                        'name' => 'user_email',
                        'value' => $user_arr[0]['user_email'],
                        'required' => true,
                        'html_type' => 'email'
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Telefono',
                        'name' => 'telephone',
                        'value' => $kodeClass->userGetMeta($user_id, 'telephone'),
                        'required' => true
                    ),

                    array(
                        'type' => 'input',
                        'label' => 'Indirizzo',
                        'name' => 'address',
                        'value' => $kodeClass->userGetMeta($user_id, 'address'),
                        'required' => true,
                        'row_css_class' => 'col-12',
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'CAP',
                        'name' => 'address_zip',
                        'value' => $kodeClass->userGetMeta($user_id, 'address_zip'),
                        'required' => true,
                        'row_css_class' => 'col-12 col-lg-2',
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Città',
                        'name' => 'address_city',
                        'value' => $kodeClass->userGetMeta($user_id, 'address_city'),
                        'required' => true,
                        'row_css_class' => 'col-12 col-lg-4',
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Provincia',
                        'name' => 'address_state',
                        'value' => $kodeClass->userGetMeta($user_id, 'address_state'),
                        'required' => true,
                        'row_css_class' => 'col-12 col-lg-2',
                    ),
                    array(
                        'type' => 'select',
                        'label' => 'Nazione',
                        'name' => 'address_country',
                        'value' => $kodeClass->userGetMeta($user_id, 'address_country'),
                        'required' => true,
                        'options' => $countriesSelect,
                        'row_css_class' => 'col-12 col-lg-4'
                    ),
                )
            ),
            array(
                'legend' => 'Cambia password',
                'fields' => array(
                    array(
                        'type' => 'input',
                        'label' => 'Password attuale',
                        'name' => 'current_password',
                        'html_type' => 'password'
                    ),
                    array(
                        'type' => 'break',
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Password',
                        'name' => 'password',
                        'html_type' => 'password',
                        'help_text' => 'Deve contenere almeno 8 caratteri, una maiuscola, un numero e un carattere speciale.'
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Ripeti password',
                        'name' => 'password_repeat',
                        'html_type' => 'password'
                    )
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
