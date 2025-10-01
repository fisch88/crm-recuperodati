<?php
// carica sessione, autoloader, $kodeClass, ecc.
$currentFilename = __FILE__;
require_once __DIR__ . '/lib/bootstrap.php';

session_start();

// → Solo admin (gruppo 1)
if ($kodeClass->userGetGroup() !== 1) {
    $kodeClass->redirect(kode_vars['base_url']);
}

// → Crea il file-flag
$trigger = '/home/fk8eyqgp/backups_recuperodati/backup.trigger';
file_put_contents($trigger, time());

// → Messaggio flash standard
$_SESSION['page_messages'] = [
    ['type'=>'success','text'=>'Backup schedulato: verrà eseguito entro pochi minuti.']
];

// → Torna alla pagina Admin Backup
$kodeClass->redirect(kode_vars['base_url'].'admin/backups/');
