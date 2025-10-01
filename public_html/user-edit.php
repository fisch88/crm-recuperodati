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

$user_id = $kodeClass->sanitize('get', 'id', 'int');
$user_group = $kodeClass->sanitize('get', 'usergroup', 'int');

if ( $current_user_role!=1 && $current_user_role!=2 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}

if( $current_user_role!=1 && $user_id){
    $query = 'SELECT user_id FROM sos_user WHERE user_id=? AND parent_id=? LIMIT 1';
    $values = array( $user_id, $current_user_id );
    $user = $kodeClass->dbPreparedQuery($query, $values);

    if($user->num_rows==0){
        $kodeClass->redirect(kode_vars['base_url']);
    }
}


//
// Get user data
//

$query = 'SELECT user_id, user_email, user_active, usergroup_id, parent_id FROM sos_user WHERE user_id=? LIMIT 1';
$values = array( $user_id );
$user = $kodeClass->dbPreparedQuery($query, $values);
if($user->num_rows>0){
    $user_arr = $kodeClass->fetchResults($user);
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

    if ($current_user_role==1){
        $user_data['parent_id']        = $kodeClass->sanitize('post', 'parent_id', 'int');
        $user_data['usergroup_id']     = $kodeClass->sanitize('post', 'usergroup_id', 'int');
        $user_data['discount']         = $kodeClass->sanitize('post', 'discount', 'string');
        $user_data['discount_program'] = $kodeClass->sanitize('post', 'discount_program', 'int');
    }
    else{
        $user_data['parent_id']      = $current_user_id;
        $user_data['usergroup_id']   = 3;
    }

    $user_data['user_active']        = $kodeClass->sanitize('post', 'user_active', 'int');
    $user_data['company_name']       = $kodeClass->sanitize('post', 'company_name', 'string');
    $user_data['firstname']          = $kodeClass->sanitize('post', 'firstname', 'string');
    $user_data['lastname']           = $kodeClass->sanitize('post', 'lastname', 'string');
    $user_data['vat']                = $kodeClass->sanitize('post', 'vat', 'string');
    $user_data['sdi']                = $kodeClass->sanitize('post', 'sdi', 'string');
    $user_data['fiscalcode']         = $kodeClass->sanitize('post', 'fiscalcode', 'string');
    $user_data['user_email']         = $kodeClass->sanitize('post', 'user_email', 'email');
    $user_data['telephone']          = $kodeClass->sanitize('post', 'telephone', 'string');
    $user_data['note']               = $kodeClass->sanitize('post', 'note', 'string');

    if($user_data['usergroup_id']!=3) {
        $user_data['current_password'] = $kodeClass->sanitize('post', 'current_password', 'string');
        $user_data['password'] = $kodeClass->sanitize('post', 'password', 'string');
        $user_data['password_repeat'] = $kodeClass->sanitize('post', 'password_repeat', 'string');
    }
    else{
        $user_data['current_password'] = '';
        $user_data['password'] = '';
        $user_data['password_repeat'] = '';
    }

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

$user_country = $user_id ? $kodeClass->userGetMeta($user_arr[0]['user_id'], 'address_country') : '';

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


// admin additional fields
$adminFields = array();
$discounts = array();

if( $current_user_role==1 ) {

    // usergroup
    $usergroup = $kodeClass->dbQuery('SELECT usergroup_id, usergroup_name FROM sos_usergroup ORDER BY usergroup_id ASC');
    $usergroup_arr = $kodeClass->fetchResults($usergroup);
    $usergroupSelect = array(array(
        'value' => '',
        'label' => 'Seleziona'
    ));
    if($user_id) {
        $selectedUsergroup = $user_arr[0]['usergroup_id'];
    }
    else{
        $selectedUsergroup = $user_group;
    }
    foreach ($usergroup_arr as $item) {
        if ($item['usergroup_id'] == $selectedUsergroup) {
            $selected = true;
        } else {
            $selected = false;
        }

        array_push(
            $usergroupSelect,
            array(
                'value' => $item['usergroup_id'],
                'label' => $item['usergroup_name'],
                'selected' => $selected
            )
        );
    }
    $adminFields['usergroup_id'] = array(
        'type' => 'select',
        'label' => 'Tipologia utente',
        'name' => 'usergroup_id',
        'row_css_class' => !$user_id ? 'col-12 col-lg-4' : ' d-none',
        'options' => $usergroupSelect,
        'required' => true
    );

    // parent
    $parent = $kodeClass->dbQuery("SELECT u.user_id, m1.meta_value AS nicename
FROM sos_user u
    LEFT JOIN sos_usermeta as m1 ON u.user_id = m1.user_id
WHERE usergroup_id IN (1,2) 
    AND user_active=1
    AND m1.meta_key = 'nicename'
ORDER BY usergroup_id ASC, m1.meta_value ASC");
    $parent_arr = $kodeClass->fetchResults($parent);
    $parentSelect = array(array(
        'value' => '',
        'label' => 'Seleziona'
    ));
    if($user_id) {
        $selectedParent = $user_arr[0]['parent_id'];
    }
    else{
        $selectedParent = 1;
    }
    foreach($parent_arr as $item){
        if( $item['user_id']==$selectedParent ){
            $selected = true;
        }
        else{
            $selected = false;
        }

        array_push(
            $parentSelect,
            array(
                'value' => $item['user_id'],
                'label' => $item['nicename'],
                'selected' => $selected
            )
        );
    }
    $adminFields['parent_id'] = array(
        'type' => 'select',
        'label' => 'Partner',
        'name' => 'parent_id',
        'row_css_class' => 'col-12 col-lg-4',
        'options' => $parentSelect,
        'required' => true
    );

    $discounts = array(
        'id' => 'fieldset_discount',
        'legend' => 'Scontistica',
        'fields' => array(
            array(
                'type' => 'select',
                'label' => 'Partner program',
                'name' => 'discount_program',
                'value' => $kodeClass->userGetMeta($user_id, 'discount_program'),
                'required' => true,
                'options' => array(
                    array('label' => 'Seleziona', 'value' => '' ),
                    array('label' => 'Si', 'value' => 1, 'selected' => $kodeClass->userGetMeta($user_id, 'discount_program')==1 ),
                    array('label' => 'No', 'value' => 0, 'selected' => $kodeClass->userGetMeta($user_id, 'discount_program')==0 )
                )
            ),
            array(
                'type' => 'input',
                'label' => 'Scontistica flat',
                'name' => 'discount',
                'value' => $kodeClass->userGetMeta($user_id, 'discount'),
                'append' => '%',
                'html_type' => 'number'
            ),
        )
    );
}

if($user_id){
    $form_action = kode_vars['base_url'] . 'utenti/modifica/' . $user_id . '/';
    $form_label = 'Modifica';
}
else{
    $form_action = kode_vars['base_url'] . 'utenti/nuovo/';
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
                        'type' => 'select',
                        'label' => 'Attivo',
                        'name' => 'user_active',
                        'row_css_class' => 'col-12 col-lg-4',
                        'options' => array(
                            array('label' => 'Seleziona', 'value' => '' ),
                            array('label' => 'Si', 'value' => 1, 'selected' => !$user_id || (isset($user_arr[0]['user_active']) && $user_arr[0]['user_active']) ? true : false ),
                            array('label' => 'No', 'value' => 0, 'selected' => isset($user_arr[0]['user_active']) && !$user_arr[0]['user_active'] ? true : false  )
                        ),
                        'required' => true
                    ),
                    isset($adminFields['usergroup_id']) ? $adminFields['usergroup_id'] : '',
                    isset($adminFields['parent_id']) ? $adminFields['parent_id'] : array('type' => 'break'),

                    array(
                        'type' => 'input',
                        'label' => 'Ragione sociale',
                        'name' => 'company_name',
                        'value' => $kodeClass->userGetMeta($user_id, 'company_name')
                    ),
                    array(
                        'type' => 'break'
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Nome',
                        'name' => 'firstname',
                        'value' => $kodeClass->userGetMeta($user_id, 'firstname'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Cognome',
                        'name' => 'lastname',
                        'value' => $kodeClass->userGetMeta($user_id, 'lastname'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'P.IVA',
                        'name' => 'vat',
                        'value' => $kodeClass->userGetMeta($user_id, 'vat')
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'SDI',
                        'name' => 'sdi',
                        'value' => $kodeClass->userGetMeta($user_id, 'sdi'),
                        'required' => false
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Codice Fiscale',
                        'name' => 'fiscalcode',
                        'value' => $kodeClass->userGetMeta($user_id, 'fiscalcode'),
                        'required' => true
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Email',
                        'name' => 'user_email',
                        'value' => isset($user_arr[0]['user_email']) &&  $user_arr[0]['user_email'] ? $user_arr[0]['user_email'] : '',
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

                    array(
                        'type' => 'textarea',
                        'label' => 'Note',
                        'name' => 'note',
                        'value' => $kodeClass->userGetMeta($user_id, 'note'),
                        'required' => false,
                        'row_css_class' => 'col-12'
                    ),
                )
            ),
            $discounts,
            array(
                'id' => 'fieldset_password',
                'legend' => $user_id ? 'Cambia password' : 'Password',
                'fields' => array(
                    array(
                        'type' => 'input',
                        'label' => 'Password',
                        'name' => 'password',
                        'html_type' => 'password',
                        'help_text' => 'Deve contenere almeno 8 caratteri, una maiuscola, un numero e un carattere speciale.',
                        'css_class' => 'edit_password'
                    ),
                    array(
                        'type' => 'input',
                        'label' => 'Ripeti password',
                        'name' => 'password_repeat',
                        'html_type' => 'password',
                        'css_class' => 'edit_password'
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
