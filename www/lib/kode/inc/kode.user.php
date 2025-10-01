<?php

trait kodeUser{

    private function _checkRecaptcha($token){
        if( $token ){
            $url = 'https://www.google.com/recaptcha/api/siteverify';
            $data = array('secret' => kode_vars['recaptcha_secret'], 'response' => $token);

            $options = array(
                'http' => array(
                    'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                    'method'  => 'POST',
                    'content' => http_build_query($data)
                )
            );
            $context  = stream_context_create($options);

            $response = file_get_contents($url, false, $context);
            $responseKeys = json_decode($response,true);

            if ($responseKeys["success"]){
                return true;
            }
        }

        return false;
    }

    private function getUserIp(){

        if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            //ip from share internet
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            //ip pass from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else{
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    private function _userLockoutCheck($ip, $email){

        //
        // Delete expired lockouts
        //

        $query = 'DELETE FROM sos_lockout WHERE (lockout_ip=? OR lockout_username=?) AND lockout_expire <= NOW()';
        $values = array($ip, $email);
        $this->dbPreparedQuery($query, $values);


        //
        // Check IP
        //

        $query = 'SELECT lockout_id FROM sos_lockout WHERE lockout_ip=? AND lockout_expire > NOW() LIMIT 1';
        $values = array($ip);
        $check = $this->dbPreparedQuery($query, $values);

        if ($check->num_rows>0){
            return true;
        }


        //
        // Check email
        //

        $query = 'SELECT lockout_id FROM sos_lockout WHERE lockout_username=? AND lockout_expire > NOW() LIMIT 1';
        $values = array($email);
        $check = $this->dbPreparedQuery($query, $values);

        if ($check->num_rows>0){
            return true;
        }

        return false;
    }

    public function userLockoutUpdate($response, $ip, $email){

        if ($response){

            //
            // Delete lockouts
            //

            $query = 'DELETE FROM sos_lockout WHERE lockout_ip=? OR lockout_username=?';
            $values = array($ip, $email);
            $this->dbPreparedQuery($query, $values);


        }
        else{

            //
            // Check IP
            //

            $query = 'SELECT lockout_id, lockout_attempts FROM sos_lockout WHERE lockout_ip=? LIMIT 1';
            $values = array($ip);
            $check = $this->dbPreparedQuery($query, $values);

            if ($check->num_rows>0){
                $lockout = $this->fetchResults($check);

                $lockout_attempts = $lockout[0]['lockout_attempts'] + 1;
                $lockout_start = null;
                $lockout_expire = null;

                if ($lockout_attempts==10){
                    $lockout_start = date('Y-m-d H:i:s');
                    $lockout_expire = date('Y-m-d H:i:s', time()+1800); // 30 min
                }

                // check lockout_attempts, if > 10 lockout
                $query = 'UPDATE sos_lockout SET lockout_attempts=?, lockout_start=?, lockout_expire=? WHERE lockout_id=?';
                $values = array(
                    $lockout_attempts,
                    $lockout_start,
                    $lockout_expire,
                    $lockout[0]['lockout_id']
                );
                $this->dbPreparedQuery($query, $values);
            }
            else{
                // check next id
                $query = 'SELECT lockout_id FROM sos_lockout ORDER BY lockout_id DESC';
                $last_id = $this->dbQuery($query);
                if ($last_id->num_rows>0){
                    $last_id_arr = $this->fetchResults($last_id);
                    $next_id = $last_id_arr[0]['lockout_id'] + 1;
                }
                else{
                    $next_id = 1;
                }

                $query = 'INSERT INTO sos_lockout (lockout_id, lockout_ip, lockout_attempts) VALUES (?, ?, 1)';
                $values = array(
                    $next_id,
                    $ip
                );
                $this->dbPreparedQuery($query, $values);
            }


            //
            // Check email
            //

            $query = 'SELECT lockout_id, lockout_attempts FROM sos_lockout WHERE lockout_username=? LIMIT 1';
            $values = array($email);
            $check = $this->dbPreparedQuery($query, $values);

            if ($check->num_rows>0){
                $lockout = $this->fetchResults($check);

                $lockout_attempts = $lockout[0]['lockout_attempts'] + 1;
                $lockout_start = null;
                $lockout_expire = null;

                if ($lockout_attempts==10){
                    $lockout_start = date('Y-m-d H:i:s');
                    $lockout_expire = date('Y-m-d H:i:s', time()+1800); // 30 min
                }

                // check lockout_attempts, if > 10 lockout
                $query = 'UPDATE sos_lockout SET lockout_attempts=?, lockout_start=?, lockout_expire=? WHERE lockout_id=?';
                $values = array(
                    $lockout_attempts,
                    $lockout_start,
                    $lockout_expire,
                    $lockout[0]['lockout_id']
                );
                $this->dbPreparedQuery($query, $values);
            }
            else{
                // check next id
                $query = 'SELECT lockout_id FROM sos_lockout ORDER BY lockout_id DESC';
                $last_id = $this->dbQuery($query);
                if ($last_id->num_rows>0){
                    $last_id_arr = $this->fetchResults($last_id);
                    $next_id = $last_id_arr[0]['lockout_id'] + 1;
                }
                else{
                    $next_id = 1;
                }

                $query = 'INSERT INTO sos_lockout (lockout_id, lockout_username, lockout_attempts) VALUES (?, ?, 1)';
                $values = array(
                    $next_id,
                    $email
                );
                $this->dbPreparedQuery($query, $values);
            }

        }
    }

    public function userTryLogin($code, $email, $token){

        if( empty($code) || empty($email) ){
            return false;
        }

        //
        // Check recaptcha
        //
        $recaptcha = $this->_checkRecaptcha($token);
        if (!$recaptcha){
            $response = array(
                'success' => false,
                'message' => 'Token non valido, aggiornare la pagina e riprovare.'
            );
        }
        else{
            //
            // Check lockout
            //

            $lockout = $this->_userLockoutCheck($this->getUserIp(), $email);
            if (!$lockout){

                //
                // Check recovery_no, user_email and user_active
                //

                $query = 'SELECT recovery_id, user_id, user_email FROM sos_recovery, sos_user WHERE recovery_no=? AND user_email=? AND sos_recovery.recovery_customer=sos_user.user_id AND user_active=1 AND usergroup_id=3 AND status_id!=1 LIMIT 1';
                $values = array($code, $email);
                $check = $this->dbPreparedQuery($query, $values);

                if( $check->num_rows>0 ){
                    $response = array(
                        'success' => true
                    );

                    $user = $this->fetchResults($check);
                    $this->userLogin($user[0]['user_id'], $user[0]['recovery_id']);
                }
                else{
                    $response = array(
                        'success' => false,
                        'message' => 'Credenziali errate o il tuo recupero non è stato ancora preso in carico'
                    );
                }


                //
                // Update lockout
                //

                $this->userLockoutUpdate($response['success'], $this->getUserIp(), $email);
            }
            else{
                $response = array(
                    'success' => false,
                    'message' => 'Troppi tentativi di accesso. Riprovare più tardi.'
                );
            }
        }

        return $response;
    }

    public function userTryLoginAdmin($email, $password, $token){

        if( empty($email) || empty($password) ){
            return false;
        }

        //
        // Check recaptcha
        //
        $recaptcha = $this->_checkRecaptcha($token);
        if (!$recaptcha){
            $response = array(
                'success' => false,
                'message' => 'Token non valido, aggiornare la pagina e riprovare.'
            );
        }
        else{
            //
            // Check lockout
            //

            $lockout = $this->_userLockoutCheck($this->getUserIp(), $email);
            if (!$lockout){

                //
                // Check recovery_no, user_email and user_active
                //

                $pass = sha1($password);

                $query = 'SELECT user_id FROM sos_user WHERE user_email=? AND user_pass=? AND user_active=1 AND usergroup_id IN (1,2) LIMIT 1';
                $values = array($email, $pass);
                $check = $this->dbPreparedQuery($query, $values);

                if( $check->num_rows>0 ){
                    $response = array(
                        'success' => true
                    );

                    $user = $this->fetchResults($check);

                    $this->userLogin($user[0]['user_id']);
                }
                else{
                    $response = array(
                        'success' => false,
                        'message' => 'Credenziali errate'
                    );
                }


                //
                // Update lockout
                //

                $this->userLockoutUpdate($response['success'], $this->getUserIp(), $email);
            }
            else{
                $response = array(
                    'success' => false,
                    'message' => 'Troppi tentativi di accesso. Riprovare più tardi.'
                );
            }
        }

        return $response;
    }

    public function userLogin($user_id, $recovery_id=null){

        if(!$recovery_id) {
            $query = 'SELECT user_id, usergroup_id, user_email FROM sos_user WHERE user_id=? AND user_active=1 LIMIT 1';
            $values = array($user_id);
        }
        else{
            $query = 'SELECT user_id, usergroup_id, user_email, recovery_id FROM sos_user, sos_recovery WHERE user_id=recovery_customer AND sos_user.user_id=? AND sos_recovery.recovery_id=? AND user_active=1 LIMIT 1';
            $values = array($user_id, $recovery_id);
        }

        $check = $this->dbPreparedQuery($query, $values);

        if( $check->num_rows>0 ){
            $user = $this->fetchResults($check);
        }
        else{
            return false;
        }

        $current_time = date('Y-m-d H:i:s');

        $query = 'UPDATE sos_user SET user_logdate=? WHERE user_id=?';
        $values = array(
            $current_time,
            $user[0]['user_id']
        );
        $this->dbPreparedQuery($query, $values);

        $user_data = array(
            'user_id' => $user[0]['user_id'],
            'user_email' => $user[0]['user_email'],
            'usergroup_id' => $user[0]['usergroup_id'],
            'recovery_id' => $recovery_id ? $user[0]['recovery_id'] : null
        );

        $_SESSION['user'] = $user_data;

        return true;
    }

    public function userIsLoggedin(){

        if( isset($_SESSION['user']) && !empty($_SESSION['user']) ) {
            $query = 'SELECT user_id FROM sos_user WHERE user_id=? AND user_email=? AND usergroup_id=? AND user_active=1 LIMIT 1';
            $values = array( intval($_SESSION['user']['user_id']), $_SESSION['user']['user_email'], $_SESSION['user']['usergroup_id'] );
            $check = $this->dbPreparedQuery($query, $values);

            if ($check->num_rows > 0) {
                return true;
            } else {
                return false;
            }
        }
        else{
            return false;
        }
    }

    public function userGetGroup($id=0){
        if(!$id) {
            if (isset($_SESSION['user']) && !empty($_SESSION['user']) && isset($_SESSION['user']['usergroup_id']) && !empty($_SESSION['user']['usergroup_id'])) {
                return $_SESSION['user']['usergroup_id'];
            } else {
                return 0;
            }
        }
        else {
            $query = 'SELECT usergroup_id FROM sos_user WHERE user_id=? LIMIT 1';
            $values = array($id);
            $check = $this->dbPreparedQuery($query, $values);

            if( $check->num_rows>0 ){
                $usergroup = $this->fetchResults($check);

                return $usergroup[0]['usergroup_id'];
            } else {
                return 0;
            }
        }
    }

    public function userGetId(){
        if( isset($_SESSION['user']) && !empty($_SESSION['user']) && isset($_SESSION['user']['user_id']) && !empty($_SESSION['user']['user_id']) ) {
            return $_SESSION['user']['user_id'];
        }
        else{
            return 0;
        }
    }

    public function userSetMeta($user_id, $meta_key, $meta_value){

        $query = 'SELECT meta_value FROM sos_usermeta WHERE user_id=? AND meta_key=? LIMIT 1';
        $values = array($user_id, $meta_key);
        $check = $this->dbPreparedQuery($query, $values);

        if( $check->num_rows>0 ){
            $query = 'UPDATE sos_usermeta SET meta_value=? WHERE user_id=? AND meta_key=?';
            $values = array(
                $meta_value,
                $user_id,
                $meta_key
            );
            $this->dbPreparedQuery($query, $values);
        }
        else{
            $query = 'INSERT INTO sos_usermeta (user_id, meta_key, meta_value) VALUES (?, ?, ?)';
            $values = array(
                $user_id,
                $meta_key,
                $meta_value
            );
            $this->dbPreparedQuery($query, $values);
        }

        return true;
    }

    public function userGetMeta($user_id, $meta_key){

        $query = 'SELECT meta_value FROM sos_usermeta WHERE user_id=? AND meta_key=? LIMIT 1';
        $values = array($user_id, $meta_key);
        $check = $this->dbPreparedQuery($query, $values);

        if( $check->num_rows>0 ){
            $usermeta = $this->fetchResults($check);

            return $usermeta[0]['meta_value'];
        }
        else{
            return false;
        }
    }

    public function userDeleteMeta($user_id, $meta_key){

        $query = 'DELETE FROM sos_usermeta WHERE user_id=? AND meta_key=?';
        $values = array($user_id, $meta_key);
        $this->dbPreparedQuery($query, $values);

        return true;
    }

    public function userUpdateProfile($user_id, $user_data){
        $pageMessages = array();

        if( !(empty($user_data['firstname']) || empty($user_data['lastname']) || empty($user_data['fiscalcode']) || empty($user_data['user_email']) || empty($user_data['telephone']) || empty($user_data['usergroup_id'])) ) {

            $saveProfile = true;
            $error = false;

            if( $user_data['usergroup_id']!=3 ) {
                if($user_id) {
                    $query = 'SELECT user_email FROM sos_user WHERE user_email=? AND user_id!=? AND usergroup_id IN (1,2) LIMIT 1';
                    $values = array($user_data['user_email'], $user_id);
                }
                else{
                    $query = 'SELECT user_email FROM sos_user WHERE user_email=? AND usergroup_id IN (1,2) LIMIT 1';
                    $values = array($user_data['user_email']);
                }
                $emailCheck = $this->dbPreparedQuery($query, $values);

                if ($emailCheck->num_rows > 0) {
                    $saveProfile = false;
                    $error = true;

                    array_push($pageMessages, array(
                        'success' => false,
                        'message' => 'Email ' . $user_data['user_email'] . ' utilizzata da un altro utente.'
                    ));
                }

                $user_data['parent_id'] = 0;
            }

            if ($saveProfile) {
                if($user_id) {
                    $query = 'UPDATE sos_user SET user_email=?, user_modified=?, usergroup_id=?, parent_id=?, user_active=? WHERE user_id=?';
                    $values = array(
                        $user_data['user_email'],
                        $user_data['current_time'],
                        $user_data['usergroup_id'],
                        $user_data['parent_id'],
                        $user_data['user_active'],
                        $user_id
                    );
                    $this->dbPreparedQuery($query, $values);
                }
                else{
                    $query = 'INSERT INTO sos_user (user_email, usergroup_id, parent_id, user_active, user_pass, user_created) VALUES (?, ?, ?, ?, ?, ?)';
                    $values = array(
                        $user_data['user_email'],
                        $user_data['usergroup_id'],
                        $user_data['parent_id'],
                        $user_data['user_active'],
                        '-',
                        $user_data['current_time']
                    );
                    $this->dbPreparedQuery($query, $values);

                    $query = 'SELECT user_id FROM sos_user WHERE user_email=? AND user_created=? AND usergroup_id=? AND parent_id=? LIMIT 1';
                    $values = array(
                        $user_data['user_email'],
                        $user_data['current_time'],
                        $user_data['usergroup_id'],
                        $user_data['parent_id']
                    );
                    $_user = $this->dbPreparedQuery($query, $values);
                    $_user_arr = $this->fetchResults($_user);

                    $user_id = $_user_arr[0]['user_id'];
                }

                $this->userSetMeta($user_id, 'company_name', $user_data['company_name']);
                $this->userSetMeta($user_id, 'firstname', $user_data['firstname']);
                $this->userSetMeta($user_id, 'lastname', $user_data['lastname']);
                $this->userSetMeta($user_id, 'vat', $user_data['vat']);
                $this->userSetMeta($user_id, 'sdi', $user_data['sdi']);
                $this->userSetMeta($user_id, 'fiscalcode', $user_data['fiscalcode']);
                $this->userSetMeta($user_id, 'telephone', $user_data['telephone']);
                $this->userSetMeta($user_id, 'note', $user_data['note']);

                if( $this->userGetGroup()==1 && $user_data['usergroup_id']==2 ) {
                    $this->userSetMeta($user_id, 'discount', $user_data['discount']);
                    $this->userSetMeta($user_id, 'discount_program', $user_data['discount_program']);
                }

                $this->userSetMeta($user_id, 'address', $user_data['address']);
                $this->userSetMeta($user_id, 'address_zip', $user_data['address_zip']);
                $this->userSetMeta($user_id, 'address_city', $user_data['address_city']);
                $this->userSetMeta($user_id, 'address_state', $user_data['address_state']);
                $this->userSetMeta($user_id, 'address_country', $user_data['address_country']);

                if ($user_data['company_name']) {
                    $this->userSetMeta($user_id, 'nicename', $user_data['company_name']);
                } else {
                    $this->userSetMeta($user_id, 'nicename', $user_data['firstname'] . ' ' . $user_data['lastname']);
                }

                array_push($pageMessages, array(
                    'success' => true,
                    'message' => 'Profilo salvato con successo.',
                    'user_id' => $user_id
                ));
            }
        }
        else{
            $error = true;
            array_push($pageMessages, array(
                'success' => false,
                'message' => 'Si prega di compilare tutti i campi obbligatori.'
            ));
        }

        if(!$error) {
            if ($user_id == $this->userGetId()) {
                $current_password = $user_data['current_password'];
            } else {
                $current_password = null;
            }

            if (in_array(1, array($this->userGetGroup($user_id))) || in_array(2, array($this->userGetGroup($user_id)))) {
                if ($user_data['current_password'] || $user_data['password'] || $user_data['password_repeat']) {
                    $savePassword = $this->userSavePassword($user_id, $current_password, $user_data['password'], $user_data['password_repeat']);
                    array_push($pageMessages, $savePassword[0]);
                }
            }
        }

        return $pageMessages;
    }

    public function userSavePassword($user_id, $current_password, $password, $password_repeat){

        $pageMessages = array();

        if( !((is_string($current_password) && strlen($current_password)==0) || empty($password) || empty($password_repeat)) ){
            if($password==$password_repeat){
                if(!$this->_checkpassword($password)) {
                    array_push($pageMessages, array(
                        'success' => false,
                        'message' => 'La password deve contenere almeno 8 caratteri, una maiuscola, un numero e un carattere speciale.'
                    ));
                }
                else{
                    $saveData = true;

                    if($current_password!=false && strlen($current_password)>0) {
                        $current_password_hash = sha1($current_password);

                        $query = 'SELECT user_id FROM sos_user WHERE user_id=? AND user_pass=? LIMIT 1';
                        $values = array($user_id, $current_password_hash);
                        $user = $this->dbPreparedQuery($query, $values);

                        if ($user->num_rows == 0) {
                            $saveData = false;

                            array_push($pageMessages, array(
                                'success' => false,
                                'message' => 'Password attuale errata.'
                            ));
                        }
                    }

                    if($saveData){
                        $password_hash = sha1($password);

                        $query = 'UPDATE sos_user SET user_pass=? WHERE user_id=?';
                        $values = array(
                            $password_hash,
                            $user_id
                        );
                        $this->dbPreparedQuery($query, $values);

                        array_push($pageMessages, array(
                            'success' => true,
                            'message' => 'Password aggiornata con successo.'
                        ));
                    }
                }

            }
            else{
                array_push($pageMessages, array(
                    'success' => false,
                    'message' => 'Il campo <strong>ripeti password</strong> deve coincidere con il campo <strong>password</strong>.'
                ));
            }
        }
        else{
            array_push($pageMessages, array(
                'success' => false,
                'message' => 'Si prega di compilare tutti i campi password.'
            ));
        }

        return $pageMessages;
    }

    private function _checkpassword($password){
        $uppercase = preg_match('@[A-Z]@', $password);
        $lowercase = preg_match('@[a-z]@', $password);
        $number    = preg_match('@[0-9]@', $password);
        $specialChars = preg_match('@[^\w]@', $password);

        if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
            return false;
        }
        else {
            return true;
        }
    }

    public function userResetPasswordRequest($user_id){
        $query = 'SELECT user_id, user_email FROM sos_user WHERE user_id=?';
        $values = array(
            $user_id
        );
        $user = $this->dbPreparedQuery($query, $values);
        $user_arr = $this->fetchResults($user);

        if($user->num_rows>0) {
            $time = time();
            $hash = sha1('_py6gP%~K.,R'.$user_arr[0]['user_email'].$time);

            $query = 'UPDATE sos_user SET user_resetpass_hash=?, user_resetpass_time=? WHERE user_id=?';
            $values = array(
                $hash,
                $time,
                $user_arr[0]['user_id']
            );
            $this->dbPreparedQuery($query, $values);

            $recipients = array(array('email' => $user_arr[0]['user_email']));
            $subject = 'Recupero password';
            $link = sprintf(
                "%s://%s%s",
                isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
                $_SERVER['SERVER_NAME'],
                '/account/reset-password/' . $hash . '/'
            );
            $body = 'Buongiorno,<br> segue il link di recupero della vostra password:<br><br><a href="' . $link . '">' . $link . '</a><br><br>Cordiali saluti';
            $this->mailSend($subject, $body, $recipients);

            return true;
        }
        else {
            return false;
        }
    }

    public function userTryResetPasswordRequest($email, $token){

        $recaptcha = $this->_checkRecaptcha($token);
        if (!$recaptcha){
            $response = array(
                'success' => false,
                'message' => 'Token non valido, aggiornare la pagina e riprovare.'
            );
        }
        else{
            $query = 'SELECT user_id, user_email FROM sos_user WHERE user_email=? AND usergroup_id IN (1,2)';
            $values = array(
                $email
            );
            $user = $this->dbPreparedQuery($query, $values);
            $user_arr = $this->fetchResults($user);

            if($user->num_rows>0) {
                if($this->userResetPasswordRequest($user_arr[0]['user_id'])){
                    $response = array(
                        'success' => true,
                        'message' => 'Link recupero password inviato alla vostra email.'
                    );
                }
                else{
                    $response = array(
                        'success' => false,
                        'message' => 'Email non associata a nessun utente.'
                    );
                }
            }
            else{
                $response = array(
                    'success' => false,
                    'message' => 'Email non associata a nessun utente.'
                );
            }
        }

        return $response;
    }



    public function userTryResetPassword($hash, $password, $password_repeat, $token){

        $pageMessages = array();

        $recaptcha = $this->_checkRecaptcha($token);
        if (!$recaptcha){
            array_push($pageMessages, array(
                'success' => false,
                'message' => 'Token non valido, aggiornare la pagina e riprovare.'
            ));
        }
        else{
            $query = 'SELECT user_id, user_email, user_resetpass_time FROM sos_user WHERE user_resetpass_hash=? AND usergroup_id IN (1,2)';
            $values = array(
                $hash
            );
            $user = $this->dbPreparedQuery($query, $values);
            $user_arr = $this->fetchResults($user);

            if($user->num_rows>0) {
                $response = $this->userSavePassword($user_arr[0]['user_id'], null, $password, $password_repeat);

                if($response[0]['success']){
                    $query = 'UPDATE sos_user SET user_resetpass_hash=NULL, user_resetpass_time=NULL WHERE user_id=?';
                    $values = array(
                        $user_arr[0]['user_id']
                    );
                    //$this->dbPreparedQuery($query, $values);
                }

                $pageMessages = $response;
            }
            else{
                array_push($pageMessages, array(
                    'success' => false,
                    'message' => 'Richiesta scaduta'
                ));
            }
        }

        return $pageMessages;
    }
}
