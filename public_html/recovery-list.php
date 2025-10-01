<?php

//
// Include bootstrap
//

$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';


$list_url = kode_vars['base_url'] . 'recuperi/';
// ---------------------------------------
// ---------------------------------------
// ---------------------------------------

//
// Access permissions
//

$status = $kodeClass->sanitize('get', 'status', 'int');

$current_user_id = $kodeClass->userGetId();
$current_user_role = $kodeClass->userGetGroup();

if ( $current_user_role!=1 && $current_user_role!=2 ) {
    $kodeClass->redirect(kode_vars['base_url']);
}

//
// Global query
//

$getParams = '?';

$search = $kodeClass->sanitize('get', 's', 'string');
$page_no = $kodeClass->sanitize('get', 'page', 'int');
$status_filter = $kodeClass->sanitize('get', 'status_id', 'string');
$reseller_filter = $kodeClass->sanitize('get', 'reseller_id', 'string');
$customer_filter = $kodeClass->sanitize('get', 'customer_id', 'string');
$lab_filter = $kodeClass->sanitize('get', 'lab_id', 'string');

if ($search) {
    $getParams .= 's=' . $search . '&';
}

if ($status_filter) {
    foreach ($status_filter as $filter) {
        $getParams .= 'status_id%5B%5D=' . $filter . '&';
    }
}

if ($reseller_filter) {
    foreach ($reseller_filter as $filter) {
        $getParams .= 'reseller_id%5B%5D=' . $filter . '&';
    }
}

if ($customer_filter) {
    foreach ($customer_filter as $filter) {
        $getParams .= 'customer_id%5B%5D=' . $filter . '&';
    }
}

if ($lab_filter) {
    foreach ($lab_filter as $filter) {
        $getParams .= 'lab_filter%5B%5D=' . $filter . '&';
    }
}

if(!$page_no){
    $page_no=1;
}

$total_records_per_page = kode_vars['total_records_per_page'];
$offset = ($page_no-1) * $total_records_per_page;
$previous_page = $page_no - 1;
$next_page = $page_no + 1;
$adjacents = "2";

$statusQuery = '';
if( $status ){
    $list_url = kode_vars['base_url'] . 'preventivi/';
    $statusQuery = 'AND r.status_id = ' . $status;
}
else{
    //$list_url = kode_vars['base_url'] . 'recuperi/';
    //$statusQuery = 'AND r.status_id NOT IN (1, 4, 6, 9, 10, 11)'; // Escludi "Chiuso Positivo", "Chiuso Negativo", "Rifiuto o Mancato Ritiro"
}

$ownerQuery = '';
if( $current_user_role!=1 ){
    $ownerQuery = 'AND r.recovery_owner = ' . $current_user_id;
}
elseif($reseller_filter) {
    $ownerQuery = 'AND r.recovery_owner IN (' . implode(",", $reseller_filter) . ')';
}

$statusFilterQuery = '';
if($status_filter){
    $statusFilterQuery = 'AND r.status_id IN (' . implode(",", $status_filter) . ')';
}

$customerFilterQuery = '';
if($customer_filter){
    $customerFilterQuery = 'AND r.recovery_customer IN (' . implode(",", $customer_filter) . ')';
}

$labFilterQuery = '';
if($lab_filter){
    $labFilterQuery = 'AND r.recovery_lab IN (' . implode(",", $lab_filter) . ')';
}

if($search){
    $querySearch = '%' . $search . '%';
    $query = "SELECT r.recovery_id AS id, r.recovery_no AS code, r.recovery_created AS date_created, r.recovery_owner, cm1.meta_value AS nicename, om1.meta_value AS reseller_nicename, df.dfamily_name AS device_family, d.device_name AS device, s.status_id, s.status_name AS status, statuslab_id AS statuslab_id, raid
FROM sos_recovery r
    LEFT JOIN sos_usermeta as cm1 ON r.recovery_customer = cm1.user_id
    LEFT JOIN sos_usermeta as om1 ON r.recovery_owner = om1.user_id
    LEFT JOIN sos_device as d ON r.device_id = d.device_id
    LEFT JOIN sos_devicefamily as df ON d.dfamily_id = df.dfamily_id
    LEFT JOIN sos_status as s ON r.status_id = s.status_id
WHERE (cm1.meta_key = 'nicename')
    AND (om1.meta_key = 'nicename' OR ISNULL(om1.meta_key))
    AND ( r.recovery_no LIKE ? OR cm1.meta_value LIKE ? OR om1.meta_value LIKE ? )
    $statusQuery
    $ownerQuery
    $statusFilterQuery
    $customerFilterQuery
    $labFilterQuery
ORDER BY r.recovery_id DESC
LIMIT $offset, $total_records_per_page";
    $values = array( $querySearch, $querySearch, $querySearch );

    $paginationQuery = "SELECT COUNT(*) AS total_records FROM sos_recovery WHERE r.recovery_no LIKE ? $statusQuery $ownerQuery $statusFilterQuery $customerFilterQuery $labFilterQuery";
    $paginationValues = array( $querySearch );
}
else{
    $query = "SELECT r.recovery_id AS id, r.recovery_no AS code, r.recovery_created AS date_created, r.recovery_owner, cm1.meta_value AS nicename, om1.meta_value AS reseller_nicename, df.dfamily_name AS device_family, d.device_name AS device, s.status_id, s.status_name AS status, statuslab_id AS statuslab_id, raid
FROM sos_recovery r
    LEFT JOIN sos_usermeta as cm1 ON r.recovery_customer = cm1.user_id
    LEFT JOIN sos_usermeta as om1 ON r.recovery_owner = om1.user_id
    LEFT JOIN sos_device as d ON r.device_id = d.device_id
    LEFT JOIN sos_devicefamily as df ON d.dfamily_id = df.dfamily_id
    LEFT JOIN sos_status as s ON r.status_id = s.status_id
WHERE (cm1.meta_key = 'nicename')
    AND (om1.meta_key = 'nicename' OR ISNULL(om1.meta_key))
    $statusQuery
    $ownerQuery
    $statusFilterQuery
    $customerFilterQuery
    $labFilterQuery
ORDER BY r.recovery_id DESC
LIMIT $offset, $total_records_per_page";
    $values = array();

    $paginationQuery = "SELECT COUNT(*) AS total_records FROM sos_recovery r WHERE recovery_id IS NOT NULL $statusQuery $ownerQuery $statusFilterQuery $customerFilterQuery $labFilterQuery";
    $paginationValues = array();
}

$totals = $kodeClass->dbPreparedQuery($paginationQuery, $paginationValues);
$totals_arr = $kodeClass->fetchResults($totals);

$total_records = $totals_arr[0]['total_records'];
$total_no_of_pages = ceil($total_records / $total_records_per_page);
$second_last = $total_no_of_pages - 1;

$recoveries = $kodeClass->dbPreparedQuery($query, $values);
$recoveries_arr = $kodeClass->fetchResults($recoveries);

foreach($recoveries_arr as $key => $item) {
    $attachment = $kodeClass->dbPreparedQuery("SELECT attachment_id FROM sos_attachment WHERE recovery_id=? AND attachment_type='customer_signed'", array( $item['id'] ));
    if( $attachment->num_rows>0 ) {
        $recoveries_arr[$key]['customer_signed'] = true;
    }

    if ($item['status_id']==12) {
        $attachment = $kodeClass->dbPreparedQuery("SELECT status_name FROM sos_statuslab WHERE status_id=?", array( $item['statuslab_id'] ));
        if( $attachment->num_rows>0 ) {
            $attachment_arr = $kodeClass->fetchResults($attachment);
            $recoveries_arr[$key]['statuslab'] = $attachment_arr[0]['status_name'];
        }
    }
    
    // Calcolo dei giorni trascorsi
    $recovery_date = new DateTime($item['date_created']); // Assumi che 'date_created' contenga la data di recupero
    $current_date = new DateTime();
    $days_elapsed = $current_date->diff($recovery_date)->days;

    // Determina il colore in base ai giorni trascorsi
    $color = "#10B981"; // Verde per meno di 10 giorni
    if ($days_elapsed > 30) {
        $color = "#EF4444"; // Rosso per più di 30 giorni
    } elseif ($days_elapsed > 10) {
        $color = "#F59E0B"; // Giallo per 10-30 giorni
    }

    // Aggiungi il numero di giorni e il colore ai dati del recupero
    $item['days_elapsed'] = $days_elapsed;
    $item['color'] = $color;

    // Restituisci l'array aggiornato
    $recoveries_arr[$key] = $item;
     
}

$query = "SELECT status_id AS id, status_name AS name FROM sos_status WHERE status_id!=1 ORDER BY status_order ASC";
$values = array();
$statuses = $kodeClass->dbPreparedQuery($query, $values);
$statuses_arr = $kodeClass->fetchResults($statuses);

if ($current_user_role==1) {
    $query = "SELECT u.user_id AS id, um.meta_value AS name FROM sos_user u, sos_usermeta um WHERE u.user_id = um.user_id AND u.usergroup_id IN (1,2) AND um.meta_key='nicename' ORDER BY um.meta_value ASC";
    $values = array();
    $resellers = $kodeClass->dbPreparedQuery($query, $values);
    $resellers_arr = $kodeClass->fetchResults($resellers);
}
else {
    $resellers_arr = array();
}

if ($current_user_role!=1) {
    $query = "SELECT u.user_id AS id, um.meta_value AS name FROM sos_user u, sos_usermeta um WHERE u.user_id = um.user_id AND u.usergroup_id=3 AND um.meta_key='nicename' AND u.parent_id=? ORDER BY um.meta_value ASC";
    $values = array($current_user_id);
}
else {
    $query = "SELECT u.user_id AS id, um.meta_value AS name FROM sos_user u, sos_usermeta um WHERE u.user_id = um.user_id AND u.usergroup_id=3 AND um.meta_key='nicename' ORDER BY um.meta_value ASC";
    $values = array();
}
$customers = $kodeClass->dbPreparedQuery($query, $values);
$customers_arr = $kodeClass->fetchResults($customers);

if ($current_user_role!=1) {
    $labs_arr = [];
}
else {
    $query = "SELECT u.user_id AS id, um.meta_value AS name FROM sos_user u, sos_usermeta um WHERE u.user_id = um.user_id AND u.usergroup_id=4 AND um.meta_key='nicename' ORDER BY um.meta_value ASC";
    $values = array();
    $labs = $kodeClass->dbPreparedQuery($query, $values);
    $labs_arr = $kodeClass->fetchResults($labs);
}

$pageContent = array(
    'search' => $search,
    'status' => $status,
    'status_selected' => $status_filter,
    'statuses' => $statuses_arr,
    'reseller_selected' => $reseller_filter,
    'resellers' => $resellers_arr,
    'customer_selected' => $customer_filter,
    'customers' => $customers_arr,
    'labs' => $labs_arr,
    'lab_selected' => $lab_filter,
    'user_id' => $current_user_id,
    'user_role' => $current_user_role,
    'list_url' => $list_url,
    'recoveries' => $recoveries_arr,
    'page_no' => $page_no,
    'total_no_of_pages' => $total_no_of_pages,
    'get_params' => $getParams
);

// ---------------------------------------
// ---------------------------------------
// ---------------------------------------

//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';

