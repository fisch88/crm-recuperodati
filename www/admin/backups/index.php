<?php
// --------------------------------------------------
// 1. Bootstrap
// --------------------------------------------------
$currentFilename = __FILE__;
require_once __DIR__ . '/../../lib/bootstrap.php';

// --------------------------------------------------
// 2. Controllo permessi (solo admin gruppo 1)
// --------------------------------------------------
$user_role = $kodeClass->userGetGroup();
if ($user_role !== 1) {
    $kodeClass->redirect(kode_vars['base_url']);
}

// --------------------------------------------------
// 3. Lettura eventuali messaggi flash in sessione
//    (stesso pattern di discount-list.php) :contentReference[oaicite:0]{index=0}
// --------------------------------------------------
if (isset($_SESSION['page_messages']) && !empty($_SESSION['page_messages'])) {
    $pageMessages = $_SESSION['page_messages'];
    $_SESSION['page_messages'] = null;
} else {
    $pageMessages = [];
}

// --------------------------------------------------
// 4. Scansione directory backup
// --------------------------------------------------
$backupDir = '/home/fk8eyqgp/backups_recuperodati';
$files = array_values(array_diff(scandir($backupDir), ['.','..']));
$backups = [];
foreach ($files as $f) {
    $path = $backupDir . DIRECTORY_SEPARATOR . $f;
    if (is_file($path)) {
        $backups[] = [
            'name' => $f,
            'size' => round(filesize($path)/1024, 2),      // KB
            'date' => filemtime($path),                    // timestamp
        ];
    }
}

// --------------------------------------------------
// 5. Preparazione pageContent e render Twig
// --------------------------------------------------
$pageContent = [
    'current_user' => ['usergroup_id' => $user_role],
    'backups'      => $backups,
    'form'         => ['messages'    => $pageMessages],
];

require_once __DIR__ . '/../../lib/render.php';
