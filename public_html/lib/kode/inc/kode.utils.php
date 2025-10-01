<?php

trait kodeUtils{

    public function sanitize($type, $variable_name, $filter='string'){

        if (isset($_REQUEST[$variable_name]) && $_REQUEST[$variable_name]!=='' && $type) {
            switch ($type) {
                case 'get':
                    $filter_type = INPUT_GET;
                    break;
                case 'post':
                    $filter_type = INPUT_POST;
                    break;
                default:
                    return '';
            }

            switch ($filter) {
                case 'string':
                    $filter_filter = FILTER_SANITIZE_STRING;
                    break;
                case 'email':
                    $filter_filter = FILTER_SANITIZE_EMAIL;
                    break;
                case 'int':
                    $filter_filter = FILTER_SANITIZE_NUMBER_INT;
                    break;
                case 'html':
                    $filter_filter = FILTER_SANITIZE_SPECIAL_CHARS;
                    break;
            }

            if (!is_array($_REQUEST[$variable_name])) {
                return filter_input($filter_type, $variable_name, $filter_filter);
            }
            else{
                return filter_var_array($_REQUEST[$variable_name], $filter_filter);
            }
        }

        return '';
    }

    public function redirect($location, $status = 302){
        header( "Location: $location", true, $status );
        exit();
    }

    public function file_upload_max_size($human_readable=true) {
        static $max_size = -1;

        if ($max_size < 0) {
            // Start with post_max_size.
            $post_max_size = $this->parse_size(ini_get('post_max_size'));
            if ($post_max_size > 0) {
                $max_size = $post_max_size;
            }

            // If upload_max_size is less, then reduce. Except if upload_max_size is
            // zero, which indicates no limit.
            $upload_max = $this->parse_size(ini_get('upload_max_filesize'));
            if ($upload_max > 0 && $upload_max < $max_size) {
                $max_size = $upload_max;
            }
        }

        if ($human_readable){
            return $this->human_filesize($max_size, 0);
        }
        else {
            return $max_size;
        }
    }

    public function parse_size($size) {
        $type = preg_replace('/[^bkmgtpezy]/i', '', $size); // Remove the non-unit characters from the size.
        $size = preg_replace('/[^0-9\.]/', '', $size); // Remove the non-numeric characters from the size.

        $types = array("B", "K", "M", "G", "T", "P");

        if($key = array_search($type, $types)) {
            return $size * pow(1024, $key);
        }
        else{
            return "invalid type";
        }
    }

    public function human_filesize($bytes, $decimals = 2) {
        $size = array('B','kB','MB','GB','TB','PB','EB','ZB','YB');
        $factor = floor((strlen($bytes) - 1) / 3);
        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$size[$factor];
    }

    public function noDiacritics($string){
        $cyrylicFrom = array('А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У', 'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я', 'а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я');

        $cyrylicTo = array('A', 'B', 'W', 'G', 'D', 'Ie', 'Io', 'Z', 'Z', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U', 'F', 'Ch', 'C', 'Tch', 'Sh', 'Shtch', '', 'Y', '', 'E', 'Iu', 'Ia', 'a', 'b', 'w', 'g', 'd', 'ie', 'io', 'z', 'z', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'ch', 'c', 'tch', 'sh', 'shtch', '', 'y', '', 'e', 'iu', 'ia');

        $from = array("Á", "À", "Â", "Ä", "Ă", "Ā", "Ã", "Å", "Ą", "Æ", "Ć", "Ċ", "Ĉ", "Č", "Ç", "Ď", "Đ", "Ð", "É", "È", "Ė", "Ê", "Ë", "Ě", "Ē", "Ę", "Ə", "Ġ", "Ĝ", "Ğ", "Ģ", "á", "à", "â", "ä", "ă", "ā", "ã", "å", "ą", "æ", "ć", "ċ", "ĉ", "č", "ç", "ď", "đ", "ð", "é", "è", "ė", "ê", "ë", "ě", "ē", "ę", "ə", "ġ", "ĝ", "ğ", "ģ", "Ĥ", "Ħ", "I", "Í", "Ì", "İ", "Î", "Ï", "Ī", "Į", "Ĳ", "Ĵ", "Ķ", "Ļ", "Ł", "Ń", "Ň", "Ñ", "Ņ", "Ó", "Ò", "Ô", "Ö", "Õ", "Ő", "Ø", "Ơ", "Œ", "ĥ", "ħ", "ı", "í", "ì", "i", "î", "ï", "ī", "į", "ĳ", "ĵ", "ķ", "ļ", "ł", "ń", "ň", "ñ", "ņ", "ó", "ò", "ô", "ö", "õ", "ő", "ø", "ơ", "œ", "Ŕ", "Ř", "Ś", "Ŝ", "Š", "Ş", "Ť", "Ţ", "Þ", "Ú", "Ù", "Û", "Ü", "Ŭ", "Ū", "Ů", "Ų", "Ű", "Ư", "Ŵ", "Ý", "Ŷ", "Ÿ", "Ź", "Ż", "Ž", "ŕ", "ř", "ś", "ŝ", "š", "ş", "ß", "ť", "ţ", "þ", "ú", "ù", "û", "ü", "ŭ", "ū", "ů", "ų", "ű", "ư", "ŵ", "ý", "ŷ", "ÿ", "ź", "ż", "ž");

        $to = array("A", "A", "A", "A", "A", "A", "A", "A", "A", "AE", "C", "C", "C", "C", "C", "D", "D", "D", "E", "E", "E", "E", "E", "E", "E", "E", "G", "G", "G", "G", "G", "a", "a", "a", "a", "a", "a", "a", "a", "a", "ae", "c", "c", "c", "c", "c", "d", "d", "d", "e", "e", "e", "e", "e", "e", "e", "e", "g", "g", "g", "g", "g", "H", "H", "I", "I", "I", "I", "I", "I", "I", "I", "IJ", "J", "K", "L", "L", "N", "N", "N", "N", "O", "O", "O", "O", "O", "O", "O", "O", "CE", "h", "h", "i", "i", "i", "i", "i", "i", "i", "i", "ij", "j", "k", "l", "l", "n", "n", "n", "n", "o", "o", "o", "o", "o", "o", "o", "o", "o", "R", "R", "S", "S", "S", "S", "T", "T", "T", "U", "U", "U", "U", "U", "U", "U", "U", "U", "U", "W", "Y", "Y", "Y", "Z", "Z", "Z", "r", "r", "s", "s", "s", "s", "B", "t", "t", "b", "u", "u", "u", "u", "u", "u", "u", "u", "u", "u", "w", "y", "y", "y", "z", "z", "z");

        $from = array_merge($from, $cyrylicFrom);
        $to   = array_merge($to, $cyrylicTo);

        $newstring = str_replace($from, $to, $string);

        return $newstring;
    }

    public function makeSlugs($string, $maxlen=0){
        $newStringTab = array();
        $string = strtolower($this->noDiacritics($string));

        $stringTab = str_split($string);

        $numbers = array("0","1","2","3","4","5","6","7","8","9","-");
        //$numbers=array("0","1","2","3","4","5","6","7","8","9");

        foreach($stringTab as $letter){
            if(in_array($letter, range("a", "z")) || in_array($letter, $numbers)){
                $newStringTab[] = $letter;
            }
            elseif($letter==" "){
                $newStringTab[] = "-";
            }
        }

        if(count($newStringTab)){
            $newString = implode($newStringTab);

            if($maxlen>0){
                $newString = substr($newString, 0, $maxlen);
            }

            $newString = $this->removeDuplicates('--', '-', $newString);
        }
        else{
            $newString ='';
        }

        return $newString;
    }

    public function checkSlug($sSlug){
        if(ereg ("^[a-zA-Z0-9]+[a-zA-Z0-9_-]*$", $sSlug)){
            return true;
        }

        return false;
    }

    public function removeDuplicates($sSearch, $sReplace, $sSubject){
        $i=0;

        do{
            $sSubject = str_replace($sSearch, $sReplace, $sSubject);
            $pos = strpos($sSubject, $sSearch);
            $i++;
            if($i>100){
                die('removeDuplicates() loop error');
            }
        } while($pos!==false);

        return $sSubject;
    }

}
