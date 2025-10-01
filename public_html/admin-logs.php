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
if ( $user_role!=1 ) {
    $kodeClass->redirect(kode_vars['base_url']);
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


$query = "SELECT log_created AS created, log_content as content, recovery_no
FROM sos_log, sos_recovery
WHERE sos_log.recovery_id = sos_recovery.recovery_id
ORDER BY log_id DESC
LIMIT $offset, $total_records_per_page";
$values = array();

$paginationQuery = "SELECT COUNT(*) As total_records FROM sos_log, sos_recovery WHERE sos_log.recovery_id = sos_recovery.recovery_id";
$paginationValues = array();

$totals = $kodeClass->dbPreparedQuery($paginationQuery, $paginationValues);
$totals_arr = $kodeClass->fetchResults($totals);

$total_records = $totals_arr[0]['total_records'];
$total_no_of_pages = ceil($total_records / $total_records_per_page);
$second_last = $total_no_of_pages - 1;

$logs = $kodeClass->dbPreparedQuery($query, $values);
$logs_arr = $kodeClass->fetchResults($logs);

$pageContent = array(
    'user_id' => $kodeClass->userGetId(),
    'logs' => $logs_arr,
    'page_no' => $page_no,
    'total_no_of_pages' => $total_no_of_pages
);


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
