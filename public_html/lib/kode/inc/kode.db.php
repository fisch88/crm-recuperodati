<?php

trait kodeDb{

    protected $_mysqli = array();

    public function dbConnect(){
        if ( !$this->_mysqli = mysqli_connect(kode_db_host, kode_db_user, kode_db_pwd, kode_db_name) ) {
            // echo "Error: Unable to connect to MySQL." . PHP_EOL;
            // echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
            // echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
            exit;
        }
    }

    public function dbDisconnect(){
        $this->_mysqli->close();
    }

    public function dbQuery($query){
        $stmt = $this->_mysqli->query($query);

        return $stmt;
    }

    public function dbPreparedQuery($query, $bindParams = null){
        $params = array('');
        $stmt = $this->_mysqli->prepare($query);

        if( $stmt ){
            if (is_array($bindParams) === true && !empty($bindParams)) {
                foreach ($bindParams as $prop => $val) {
                    $params[0] .= $this->_determineType($val);
                    array_push($params, $bindParams[$prop]);
                }
                call_user_func_array(array($stmt, 'bind_param'), $this->_refValues($params));
            }
            $stmt->execute();

            //echo $this->_mysqli->error;

            return $stmt->get_result();
        }
        else{
            return null;
        }
    }

    public function dbMultiQuery($query){
        $stmt = $this->_mysqli->multi_query($query);

        return $stmt;
    }

    public function fetchResults($stmt){
        if( $stmt ){
            $rows = array();

            while($row = $stmt->fetch_array(MYSQLI_ASSOC)){
                $rows[] = $row;
            }

            // $stmt->free();

            return $rows;
        }

        return null;
    }

    protected function _refValues(array &$arr){
        //Reference in the function arguments are required for HHVM to work
        //https://github.com/facebook/hhvm/issues/5155
        //Referenced data array is required by mysqli since PHP 5.3+
        $refs = array();
        foreach ($arr as $key => $value) {
            $refs[$key] = & $arr[$key];
        }
        return $refs;
    }

    protected function _determineType($item){
        switch (gettype($item)) {
            case 'NULL':
            case 'string':
                return 's';
                break;
            case 'boolean':
            case 'integer':
                return 'i';
                break;
            case 'blob':
                return 'b';
                break;
            case 'double':
                return 'd';
                break;
        }
        return '';
    }

}
