<?php

$kodeClass->dbDisconnect();

//
// Render TWIG
//

echo $twig->render( basename($currentFilename, '.php') . '.html', [
    'kode_vars' => kode_vars,
    'kode_pages' => kode_pages,
    'kode_page' => $kodeClass->getCurrentPage(),
    'site_vars' => site_vars,
    'page_content' => $pageContent
]);

