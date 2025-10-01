<?php

session_start();


//
// Import config
//

require_once __DIR__.'/conf.php';


//
// Import and init $kodeClass
//

require_once __DIR__.'/kode/kode.class.php';
$kodeClass = new kode;


//
// db connection
//

$kodeClass->dbConnect();


//
// Pages
//

if (!$kodeClass->userIsLoggedin()) {

    $publicPages = array('account-login', 'account-login-reseller', 'account-reset-password-request', 'account-reset-password');
    if ( !in_array(basename($currentFilename, '.php'), $publicPages) ) {
        $kodeClass->redirect(kode_vars['base_url'] . 'account/login/');
    }

    define('kode_pages', [
        [
            'name' => 'Login clienti',
            'url' => kode_vars['base_url'] . 'account/login/'
        ],
        [
            'name' => 'Login rivenditori',
            'url' => kode_vars['base_url'] . 'account/login/reseller/'
        ],
        [
            'name' => 'Richiesta recupero password',
            'url' => kode_vars['base_url'] . 'account/reset-password-request/',
            'hidden' => true
        ],
        [
            'name' => 'Reset password',
            'url' => kode_vars['base_url'] . 'account/reset-password/',
            'hidden' => true
        ]
    ]);
}
else{
    if ( in_array(basename($currentFilename, '.php'), array('login', 'login-reseller')) ) {
        $kodeClass->redirect(kode_vars['base_url']);
    }

    $user_role = $kodeClass->userGetGroup();

    if( $user_role==1 ) {
        define('kode_pages', [
            [
                'name' => 'Dashboard',
                'url' => kode_vars['base_url']
            ],
            [
                'name' => 'Preventivi',
                'url' => kode_vars['base_url'] . 'preventivi/',
                'children' => [
                    [
                        'name' => 'Tutti i preventivi',
                        'url' => kode_vars['base_url'] . 'preventivi/'
                    ],
                    [
                        'name' => 'Nuovo preventivo',
                        'url' => kode_vars['base_url'] . 'preventivi/nuovo/'
                    ],
                    [
                        'name' => 'Modifica preventivo',
                        'url' => kode_vars['base_url'] . 'preventivi/modifica/',
                        'hidden' => 1
                    ]
                ]
            ],
            [
                'name' => 'Recuperi',
                'url' => kode_vars['base_url'] . 'recuperi/',
                'children' => [
                    [
                        'name' => 'Modifica recupero',
                        'url' => kode_vars['base_url'] . 'recuperi/modifica/',
                        'hidden' => 1
                    ]
                ]
            ],
            [
                'name' => 'Utenti',
                'url' => kode_vars['base_url'] . 'utenti/',
                'children' => [
                    [
                        'name' => 'Clienti',
                        'url' => kode_vars['base_url'] . 'utenti/'
                    ],
                    [
                        'name' => 'Partner',
                        'url' => kode_vars['base_url'] . 'utenti/rivenditori/'
                    ],
                    [
                        'name' => 'Amministratori',
                        'url' => kode_vars['base_url'] . 'utenti/amministratori/'
                    ],
                    [
                        'name' => 'Laboratori esterni',
                        'url' => kode_vars['base_url'] . 'utenti/laboratori-esterni/'
                    ],
                    [
                        'name' => 'Nuovo cliente',
                        'url' => kode_vars['base_url'] . 'utenti/nuovo/'
                    ],
                    [
                        'name' => 'Modifica utente',
                        'url' => kode_vars['base_url'] . 'utenti/modifica/',
                        'hidden' => 1
                    ],
                    [
                        'name' => 'Nuovo partner',
                        'url' => kode_vars['base_url'] . 'utenti/rivenditori/nuovo/',
                        'hidden' => 1
                    ],
                    [
                        'name' => 'Nuovo amministratore',
                        'url' => kode_vars['base_url'] . 'utenti/amministratori/nuovo/',
                        'hidden' => 1
                    ]
                ]
            ],
            [
                'name' => 'Account',
                'url' => kode_vars['base_url'] . 'account/modifica/',
                'children' => [
                    [
                        'name' => 'Modifica profilo',
                        'url' => kode_vars['base_url'] . 'account/modifica/'
                    ],
                    [
                        'name' => 'Logout',
                        'url' => kode_vars['base_url'] . 'account/logout/'
                    ]
                ]
            ],
            [
                'name' => 'Admin',
                'url' => kode_vars['base_url'] . 'admin/logs/',
                'children' => [
                    [
                        'name' => 'Log',
                        'url' => kode_vars['base_url'] . 'admin/logs/'
                    ],
                    [
                        'name' => 'Scontistica',
                        'url' => kode_vars['base_url'] . 'scontistica/'
                    ],
                    [
                        'name' => 'Configurazione',
                        'url' => kode_vars['base_url'] . 'admin/config/'
                    ]
                ]
            ]
        ]);
    }
    elseif( $user_role==2 ){
        define('kode_pages', [
            [
                'name' => 'Dashboard',
                'url' => kode_vars['base_url']
            ],
            [
                'name' => 'Preventivi',
                'url' => kode_vars['base_url'] . 'preventivi/',
                'children' => [
                    [
                        'name' => 'Tutti i preventivi',
                        'url' => kode_vars['base_url'] . 'preventivi/'
                    ],
                    [
                        'name' => 'Nuovo preventivo',
                        'url' => kode_vars['base_url'] . 'preventivi/nuovo/'
                    ],
                    [
                        'name' => 'Modifica preventivo',
                        'url' => kode_vars['base_url'] . 'preventivi/modifica/',
                        'hidden' => 1
                    ]
                ]
            ],
            [
                'name' => 'Recuperi',
                'url' => kode_vars['base_url'] . 'recuperi/',
                'children' => [
                    [
                        'name' => 'Modifica recupero',
                        'url' => kode_vars['base_url'] . 'recuperi/modifica/',
                        'hidden' => 1
                    ]
                ]
            ],
            [
                'name' => 'Utenti',
                'url' => kode_vars['base_url'] . 'utenti/',
                'children' => [
                    [
                        'name' => 'Clienti',
                        'url' => kode_vars['base_url'] . 'utenti/'
                    ],
                    [
                        'name' => 'Nuovo cliente',
                        'url' => kode_vars['base_url'] . 'utenti/nuovo/'
                    ],
                    [
                        'name' => 'Modifica cliente',
                        'url' => kode_vars['base_url'] . 'utenti/modifica/',
                        'hidden' => 1
                    ]
                ]
            ],
            [
                'name' => 'Account',
                'url' => kode_vars['base_url'] . 'account/modifica/',
                'children' => [
                    [
                        'name' => 'Modifica profilo',
                        'url' => kode_vars['base_url'] . 'account/modifica/'
                    ],
                    [
                        'name' => 'Logout',
                        'url' => kode_vars['base_url'] . 'account/logout/'
                    ]
                ]
            ]
        ]);
    }
    elseif( $user_role==3 ){
        define('kode_pages', [
            [
                'name' => 'Logout',
                'url' => kode_vars['base_url'] . 'account/logout/'
            ]
        ]);
    }
}


define('site_vars', [
    'name' => $kodeClass->configGet('site_name')
]);


//
// Load TWIG
//

require_once dirname(__DIR__, 1) . '/vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader(dirname(__DIR__, 1) . '/templates');
$twig = new \Twig\Environment($loader, [
    'cache' => kode_cache,
    'debug' => kode_debug
]);
