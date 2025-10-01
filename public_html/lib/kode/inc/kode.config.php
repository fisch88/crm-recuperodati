<?php

trait kodeConfig{

    public function configSet($option_name, $option_value){

        $query = 'SELECT option_value FROM sos_options WHERE option_name=? LIMIT 1';
        $values = array($option_name);
        $check = $this->dbPreparedQuery($query, $values);

        if( $check->num_rows>0 ){
            $query = 'UPDATE sos_options SET option_value=? WHERE option_name=?';
            $values = array(
                $option_value,
                $option_name
            );
            $this->dbPreparedQuery($query, $values);
        }
        else{
            $query = 'INSERT INTO sos_options (option_name, option_value) VALUES (?, ?)';
            $values = array(
                $option_name,
                $option_value
            );
            $this->dbPreparedQuery($query, $values);
        }

        return true;
    }

    public function configGet($option_name){

        $query = 'SELECT option_value FROM sos_options WHERE option_name=? LIMIT 1';
        $values = array($option_name);
        $check = $this->dbPreparedQuery($query, $values);

        if( $check->num_rows>0 ){
            $option = $this->fetchResults($check);

            return $option[0]['option_value'];
        }
        else{
            return false;
        }
    }

}
