<?php

trait kodePages{

    public function getCurrentPage() {
        $currentUrl = $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

        $currentPage = array('page' => '', 'child' => '', 'name' => '');

        foreach( kode_pages as $page ){
            if( strpos($currentUrl, $page['url']) !== false ){
                $currentPage['page'] = $page['url'];
                $currentPage['name'] = $page['name'];
            }
            if( isset($page['children']) ){
                foreach( $page['children'] as $child ){
                    if( strpos($currentUrl, $child['url']) !== false ){
                        $currentPage['page'] = $page['url'];
                        $currentPage['child'] = $child['url'];
                        $currentPage['name'] = $child['name'];
                    }
                }
            }
        }

        return $currentPage;
    }

}
