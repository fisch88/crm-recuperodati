<?php

include(__DIR__ . '/inc/kode.db.php');
include(__DIR__ . '/inc/kode.json.php');
include(__DIR__ . '/inc/kode.pages.php');
include(__DIR__ . '/inc/kode.utils.php');
include(__DIR__ . '/inc/kode.user.php');
include(__DIR__ . '/inc/kode.money.php');
include(__DIR__ . '/inc/kode.pdf.php');
include(__DIR__ . '/inc/kode.mail.php');
include(__DIR__ . '/inc/kode.log.php');
include(__DIR__ . '/inc/kode.config.php');
include(__DIR__ . '/inc/kode.sosInformatica.php');

class kode{

    use kodeDb;
    use kodeJson;
    use kodePages;
    use kodeUtils;

    use kodeConfig;
    use kodeLog;
    use kodeUser;
    use kodeMoney;
    use kodePdf;
    use kodeMail;

    use kodeSos;

	public function __construct(){}

}
