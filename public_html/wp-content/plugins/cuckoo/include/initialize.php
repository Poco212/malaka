<?php

class cuckoo_loader{


    public static function init() {
        self::schemes();
    }


    public static function schemes() {
        require_once cuc_dir . 'model/formers.php';
        require_once cuc_dir . 'model/service.php';
        require_once cuc_dir . 'model/objects.php';
        require_once cuc_dir . 'model/scripts.php';
        self::library();
    }


    private static function library() {
        require_once cuc_dir . 'library/plugin.php';
        self::models();
    }


    private static function models() {
        
        self::layout();
    }


    private static function layout() {

        require_once cuc_dir . 'layout/arch.php';
        new cukcoo_arch_layout;


        require_once cuc_dir . 'layout/book.php';
        new cukcoo_book_single;


        require_once cuc_dir . 'layout/case.php';
        new cukcoo_case_single;

        // self::widget();
    }


    private static function widget() {
        require_once alb_dir . 'widget/feature-default.php';

        // register all widget
        require_once alb_dir . 'widget/loader.php';
    }
}