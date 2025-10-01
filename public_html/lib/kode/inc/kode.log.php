<?php

trait kodeLog{

    public function logAdd($content, $recovery_id=null){
        $query = 'INSERT INTO sos_log (log_created, log_content, recovery_id) VALUES (NOW(), ?, ?)';
        $values = array(
            $content,
            $recovery_id
        );
        $this->dbPreparedQuery($query, $values);
    }

    public function logClean(){
        $query = 'TRUNCATE TABLE sos_log';
        $values = array();
        $this->dbPreparedQuery($query, $values);

        $this->redirect(kode_vars['base_url'] . 'admin/logs/');
    }
}
