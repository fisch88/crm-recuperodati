<?php

//
// Include bootstrap
//

// DEBUG
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
//

$currentFilename = __FILE__;
require_once __DIR__.'/lib/bootstrap.php';


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------

// discount-list.php, prima di qualsiasi uso di $discounts_arr
$discounts_arr = [];



//
// Access permissions
//

$usergroup = $kodeClass->sanitize('get', 'usergroup', 'int');
$user_role = $kodeClass->userGetGroup();

if ( $user_role!=1 ) {
    $kodeClass->redirect(kode_vars['base_url']);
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
// Global query
//

$page_no = $kodeClass->sanitize('get', 'page', 'int');

if(!$page_no){
    $page_no=1;
}

$total_records_per_page = kode_vars['total_records_per_page'];
$offset = ($page_no-1) * $total_records_per_page;
$previous_page = $page_no - 1;
$next_page = $page_no + 1;
$adjacents = "2";

$query = "SELECT discount_id AS id, discount_name AS name, discount_from AS dfrom, discount_to AS dto, discount_value AS dvalue
FROM sos_discount
ORDER BY discount_value ASC
LIMIT $offset, $total_records_per_page";
$values = array();

$paginationQuery = "SELECT COUNT(*) As total_records FROM sos_discount";
$paginationValues = array();

$totals = $kodeClass->dbPreparedQuery($paginationQuery, $paginationValues);
$totals_arr = $kodeClass->fetchResults($totals);

$total_records = $totals_arr[0]['total_records'];
$total_no_of_pages = ceil($total_records / $total_records_per_page);
$second_last = $total_no_of_pages - 1;

$discounts = $kodeClass->dbPreparedQuery($query, $values);

$discount_arr = $kodeClass->fetchResults($discount);

// Converti formato date per compatibilità con Twig
foreach ($discount_arr as &$row) {
    if (!empty($row['discount_from'])) {
        $row['discount_from'] = date('Y-m-d H:i:s', strtotime($row['discount_from']));
    }
    if (!empty($row['discount_to'])) {
        $row['discount_to'] = date('Y-m-d H:i:s', strtotime($row['discount_to']));
    }
}


$pageContent = array(
    'user_id' => $kodeClass->userGetId(),
    'user_group' => $usergroup,
    'discounts' => $discounts_arr,
    'page_no' => $page_no,
    'total_no_of_pages' => $total_no_of_pages,
    'form' => array(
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
