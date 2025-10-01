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

$usergroup = $kodeClass->sanitize('get', 'usergroup', 'int');
$user_role = $kodeClass->userGetGroup();

if( $usergroup==1 || $usergroup==2 ){ // can see admins and resellers
    if ( $user_role!=1 ) {
        $kodeClass->redirect(kode_vars['base_url']);
    }
}
elseif( $usergroup==3 ){ // can see customers
    if ( $user_role!=1 && $user_role!=2 ) {
        $kodeClass->redirect(kode_vars['base_url']);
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
// Global query
//

$search = $kodeClass->sanitize('get', 's', 'string');
$reseller = $kodeClass->sanitize('get', 'r', 'string');
$page_no = $kodeClass->sanitize('get', 'page', 'int');

if(!$page_no){
    $page_no=1;
}

$total_records_per_page = kode_vars['total_records_per_page'];
$offset = ($page_no-1) * $total_records_per_page;
$previous_page = $page_no - 1;
$next_page = $page_no + 1;
$adjacents = "2";

$parentQuery = '';
if( $user_role!=1 ){
    $parentQuery = 'AND u.parent_id = ' . $kodeClass->userGetId();
}
else {
    if($reseller){
        $parentQuery = 'AND u.parent_id = ' . $reseller;
    }
}

if($search){
    $querySearch = '%' . $search . '%';
    $query = "SELECT u.user_id AS id, u.user_logdate AS logdate, u.user_active AS active, m1.meta_value AS nicename, u.parent_id, pm1.meta_value AS parent_nicename
FROM sos_user u 
	LEFT JOIN sos_usermeta as m1 ON u.user_id = m1.user_id
	LEFT JOIN sos_user as p ON u.parent_id = p.user_id	
		LEFT JOIN sos_usermeta as pm1 ON p.user_id = pm1.user_id
WHERE (m1.meta_key = 'nicename')
	AND (pm1.meta_key = 'nicename' OR ISNULL(pm1.meta_key))
	AND (m1.meta_value LIKE ?)
	AND u.usergroup_id=?
	$parentQuery
ORDER BY m1.meta_value ASC
LIMIT $offset, $total_records_per_page";
    $values = array( $querySearch, $usergroup );

    $paginationQuery = "SELECT COUNT(*) AS total_records FROM sos_user u LEFT JOIN sos_usermeta as m1 ON sos_user.user_id = m1.user_id WHERE m1.meta_key = 'nicename' AND usergroup_id=? AND (m1.meta_value LIKE ?) $parentQuery";
    $paginationValues = array( $usergroup, $querySearch );
}
else{
    $query = "SELECT u.user_id AS id, u.user_logdate AS logdate, u.user_active AS active, m1.meta_value AS nicename, u.parent_id, pm1.meta_value AS parent_nicename
FROM sos_user u 
	LEFT JOIN sos_usermeta as m1 ON u.user_id = m1.user_id
	LEFT JOIN sos_user as p ON u.parent_id = p.user_id	
		LEFT JOIN sos_usermeta as pm1 ON p.user_id = pm1.user_id
WHERE (m1.meta_key = 'nicename')
	AND (pm1.meta_key = 'nicename' OR ISNULL(pm1.meta_key))
	AND u.usergroup_id=?
	$parentQuery
ORDER BY m1.meta_value ASC
LIMIT $offset, $total_records_per_page";
    $values = array( $usergroup );

    $paginationQuery = "SELECT COUNT(*) As total_records FROM sos_user u WHERE usergroup_id=? $parentQuery";
    $paginationValues = array( $usergroup );
}

$totals = $kodeClass->dbPreparedQuery($paginationQuery, $paginationValues);
$totals_arr = $kodeClass->fetchResults($totals);

$total_records = $totals_arr[0]['total_records'];
$total_no_of_pages = ceil($total_records / $total_records_per_page);
$second_last = $total_no_of_pages - 1;

$users = $kodeClass->dbPreparedQuery($query, $values);
$users_arr = $kodeClass->fetchResults($users);


$resellers = $kodeClass->dbQuery("SELECT u.user_id AS id, m1.meta_value AS nicename
FROM sos_user u
    LEFT JOIN sos_usermeta as m1 ON u.user_id = m1.user_id
WHERE (m1.meta_key = 'nicename')
	AND u.usergroup_id IN (1,2)
ORDER BY m1.meta_value ASC");
$resellers_arr = $kodeClass->fetchResults($resellers);

$pageContent = array(
    'user_id' => $kodeClass->userGetId(),
    'user_group' => $usergroup,
    'search' => $search,
    'reseller' => $reseller,
    'users' => $users_arr,
    'resellers' => $resellers_arr,
    'page_no' => $page_no,
    'total_no_of_pages' => $total_no_of_pages,
    'form' => array(
        'messages' => $pageMessages
    ),
    'timestamp' => time()
);


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
