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

$current_user_role = $kodeClass->userGetGroup();

if ($current_user_role==1 || $current_user_role==2){
    $current_user_id = $kodeClass->userGetId();
    $current_user_role = $kodeClass->userGetGroup();

    $ownerQuery = '';
    if( $current_user_role!=1 ){
        $ownerQuery = 'AND r.recovery_owner = ' . $current_user_id;
    }

    $query = "SELECT r.recovery_id AS id, r.recovery_no AS code, r.recovery_created AS date_created, r.recovery_owner, cm1.meta_value AS nicename, om1.meta_value AS reseller_nicename, df.dfamily_name AS device_family, d.device_name AS device, s.status_id, s.status_name AS status
FROM sos_recovery r
	LEFT JOIN sos_usermeta as cm1 ON r.recovery_customer = cm1.user_id
	LEFT JOIN sos_usermeta as om1 ON r.recovery_owner = om1.user_id
	LEFT JOIN sos_device as d ON r.device_id = d.device_id
	LEFT JOIN sos_devicefamily as df ON d.dfamily_id = df.dfamily_id
	LEFT JOIN sos_status as s ON r.status_id = s.status_id
WHERE (cm1.meta_key = 'nicename')
	AND (om1.meta_key = 'nicename' OR ISNULL(om1.meta_key))
	AND r.status_id = 1
	$ownerQuery
ORDER BY r.recovery_id DESC
LIMIT 10";
    $values = array();
    $quotes = $kodeClass->dbPreparedQuery($query, $values);
    $quotes_arr = $kodeClass->fetchResults($quotes);


    $query = "SELECT r.recovery_id AS id, r.recovery_no AS code, r.recovery_created AS date_created, r.recovery_owner, cm1.meta_value AS nicename, om1.meta_value AS reseller_nicename, df.dfamily_name AS device_family, d.device_name AS device, s.status_id, s.status_name AS status, raid
FROM sos_recovery r
	LEFT JOIN sos_usermeta as cm1 ON r.recovery_customer = cm1.user_id
	LEFT JOIN sos_usermeta as om1 ON r.recovery_owner = om1.user_id
	LEFT JOIN sos_device as d ON r.device_id = d.device_id
	LEFT JOIN sos_devicefamily as df ON d.dfamily_id = df.dfamily_id
	LEFT JOIN sos_status as s ON r.status_id = s.status_id
WHERE (cm1.meta_key = 'nicename')
	AND (om1.meta_key = 'nicename' OR ISNULL(om1.meta_key))
	AND r.status_id != 1
	$ownerQuery
ORDER BY r.recovery_id DESC
LIMIT 20";
    $values = array();
    $recoveries = $kodeClass->dbPreparedQuery($query, $values);
    $recoveries_arr = $kodeClass->fetchResults($recoveries);

    $stats = $kodeClass->sosGetStats(date("d-m-Y", strtotime("-1 year")), date('d-m-Y'));

    $pageContent = array(
        'user_role' => $current_user_role,
        'quotes' => $quotes_arr,
        'recoveries' => $recoveries_arr,
        'stats' => array(
            'from' => date("d/m/Y", strtotime("-1 year")),
            'to' => date('d/m/Y'),
            'opened' => $stats['opened'],
            'closed_positive' => $stats['closed_positive'],
            'closed_negative' => $stats['closed_negative'],
        )
    );
}
elseif ($current_user_role==3){
    $kodeClass->redirect(kode_vars['base_url'] . 'recupero/' . $_SESSION['user']['recovery_id'] . '/');
}


// ---------------------------------------
// ---------------------------------------
// ---------------------------------------


//
// Render TWIG
//

require_once __DIR__.'/lib/render.php';
