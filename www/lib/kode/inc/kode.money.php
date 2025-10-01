<?php

trait kodeMoney{

    public function formatPrice($price, $currency = null, $decimals = 2, $dec_point = ",", $thousands_sep = "."){

        $price = $price / 100;

        $price = number_format($price, $decimals, $dec_point, $thousands_sep);

        if( $currency != null ){
            if( $currency=='EUR' ){
                $currency = '&euro;';
            }

            if( $currency!='HRK' ){
                $price = $currency . ' ' . $price;
            }
            else{
                $price = $price . ' kn';
            }
        }

        return $price;
    }

    public function convertPrice($price, $currency){

        $price = $price * number_format($currency / 1000000, 4);

        return $price;
    }

}
