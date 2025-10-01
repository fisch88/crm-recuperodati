<?php

trait kodeJson{

    /**
     * Retrieve the description for the HTTP status.
     *
     * @global array $header_to_desc
     *
     * @param int $code HTTP status code.
     * @return string Empty string if not found, or description if found.
     */
    private function _getStatusHeaderDesc( $code ) {
        global $header_to_desc;

        $code = absint( $code );

        if ( ! isset( $header_to_desc ) ) {
            $header_to_desc = array(
                100 => 'Continue',
                101 => 'Switching Protocols',
                102 => 'Processing',
                103 => 'Early Hints',

                200 => 'OK',
                201 => 'Created',
                202 => 'Accepted',
                203 => 'Non-Authoritative Information',
                204 => 'No Content',
                205 => 'Reset Content',
                206 => 'Partial Content',
                207 => 'Multi-Status',
                226 => 'IM Used',

                300 => 'Multiple Choices',
                301 => 'Moved Permanently',
                302 => 'Found',
                303 => 'See Other',
                304 => 'Not Modified',
                305 => 'Use Proxy',
                306 => 'Reserved',
                307 => 'Temporary Redirect',
                308 => 'Permanent Redirect',

                400 => 'Bad Request',
                401 => 'Unauthorized',
                402 => 'Payment Required',
                403 => 'Forbidden',
                404 => 'Not Found',
                405 => 'Method Not Allowed',
                406 => 'Not Acceptable',
                407 => 'Proxy Authentication Required',
                408 => 'Request Timeout',
                409 => 'Conflict',
                410 => 'Gone',
                411 => 'Length Required',
                412 => 'Precondition Failed',
                413 => 'Request Entity Too Large',
                414 => 'Request-URI Too Long',
                415 => 'Unsupported Media Type',
                416 => 'Requested Range Not Satisfiable',
                417 => 'Expectation Failed',
                418 => 'I\'m a teapot',
                421 => 'Misdirected Request',
                422 => 'Unprocessable Entity',
                423 => 'Locked',
                424 => 'Failed Dependency',
                426 => 'Upgrade Required',
                428 => 'Precondition Required',
                429 => 'Too Many Requests',
                431 => 'Request Header Fields Too Large',
                451 => 'Unavailable For Legal Reasons',

                500 => 'Internal Server Error',
                501 => 'Not Implemented',
                502 => 'Bad Gateway',
                503 => 'Service Unavailable',
                504 => 'Gateway Timeout',
                505 => 'HTTP Version Not Supported',
                506 => 'Variant Also Negotiates',
                507 => 'Insufficient Storage',
                510 => 'Not Extended',
                511 => 'Network Authentication Required',
            );
        }

        if ( isset( $header_to_desc[ $code ] ) ) {
            return $header_to_desc[ $code ];
        } else {
            return '';
        }
    }


    /**
     * Return the HTTP protocol sent by the server.
     *
     * @since 4.4.0
     *
     * @return string The HTTP protocol. Default: HTTP/1.0.
     */
    private function _getServerProtocol() {
        $protocol = $_SERVER['SERVER_PROTOCOL'];
        if ( ! in_array( $protocol, array( 'HTTP/1.1', 'HTTP/2', 'HTTP/2.0' ) ) ) {
            $protocol = 'HTTP/1.0';
        }
        return $protocol;
    }


    /**
     * Set HTTP status header.
     *
     * @param int    $code        HTTP status code.
     * @param string $description Optional. A custom description for the HTTP status.
     */
    private function _statusHeader( $code, $description = '' ) {
        if ( ! $description ) {
            $description = $this->_getStatusHeaderDesc( $code );
        }

        if ( empty( $description ) ) {
            return;
        }

        $protocol      = $this->_getServerProtocol();
        $status_header = "$protocol $code $description";

        @header( $status_header, true, $code );
    }


    /**
     * Encode a variable into JSON, with some sanity checks.
     *
     * @param mixed $data    Variable (usually an array or object) to encode as JSON.
     * @param int   $options Optional. Options to be passed to json_encode(). Default 0.
     * @param int   $depth   Optional. Maximum depth to walk through $data. Must be
     *                       greater than 0. Default 512.
     * @return string|false The JSON encoded string, or false if it cannot be encoded.
     */
    private function _jsonEncode( $data, $options = 0, $depth = 512 ) {
        $args = array( $data, $options, $depth );

        // Prepare the data for JSON serialization.
        $args[0] = $this->_jsonPrepareData( $data );

        $json = @call_user_func_array( 'json_encode', $args );

        // If json_encode() was successful, no need to do more sanity checking.
        // ... unless we're in an old version of PHP, and json_encode() returned
        // a string containing 'null'. Then we need to do more sanity checking.
        if ( false !== $json && ( version_compare( PHP_VERSION, '5.5', '>=' ) || false === strpos( $json, 'null' ) ) ) {
            return $json;
        }

        try {
            $args[0] = _wp_json_sanity_check( $data, $depth );
        } catch ( Exception $e ) {
            return false;
        }

        return call_user_func_array( 'json_encode', $args );
    }


    /**
     * Prepares response data to be serialized to JSON.
     *
     * @param mixed $data Native representation.
     * @return bool|int|float|null|string|array Data ready for `json_encode()`.
     */
    private function _jsonPrepareData( $data ) {
        switch ( gettype( $data ) ) {
            case 'boolean':
            case 'integer':
            case 'double':
            case 'string':
            case 'NULL':
                // These values can be passed through.
                return $data;

            case 'array':
                // Arrays must be mapped in case they also return objects.
                return array_map( array($this, '_jsonPrepareData'), $data );

            case 'object':
                // If this is an incomplete object (__PHP_Incomplete_Class), bail.
                if ( ! is_object( $data ) ) {
                    return null;
                }

                $data = get_object_vars( $data );

                // Now, pass the array (or whatever was returned from jsonSerialize through).
                return $this->_jsonPrepareData( $data );

            default:
                return null;
        }
    }


    /**
     * Send a JSON response back to an Ajax request.
     *
     * @param mixed $response    Variable (usually an array or object) to encode as JSON,
     *                           then print and die.
     * @param int   $status_code The HTTP status code to output.
     */
    public function sendJson( $response, $status_code = null ) {
        @header( 'Content-Type: application/json; charset=UTF-8');
        if ( null !== $status_code ) {
            $this->_statusHeader( $status_code );
        }
        echo $this->_jsonEncode( $response );

        die;
    }


    /**
     * Send a JSON response back to an Ajax request, indicating success.
     *
     * @param mixed $data        Data to encode as JSON, then print and die.
     * @param int   $status_code The HTTP status code to output.
     */
    public function sendJsonSuccess( $data = null, $status_code = null ) {
        $response = array( 'success' => true );

        if ( isset( $data ) ) {
            $response['data'] = $data;
        }

        $this->sendJson( $response, $status_code );
    }


    /**
     * Send a JSON response back to an Ajax request, indicating failure.
     *
     * If the `$data` parameter is a WP_Error object, the errors
     * within the object are processed and output as an array of error
     * codes and corresponding messages. All other types are output
     * without further processing.
     *
     * @since 3.5.0
     * @since 4.1.0 The `$data` parameter is now processed if a WP_Error object is passed in.
     * @since 4.7.0 The `$status_code` parameter was added.
     *
     * @param mixed $data        Data to encode as JSON, then print and die.
     * @param int   $status_code The HTTP status code to output.
     */
    public function sendJsonError( $data = null, $status_code = null ) {
        $response = array( 'success' => false );

        if ( isset( $data ) ) {
            $response['data'] = $data;
        }

        $this->sendJson( $response, $status_code );
    }

}
