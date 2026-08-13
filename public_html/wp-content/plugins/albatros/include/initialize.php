<?php

if ( ! class_exists( 'albatros_loader' ) ) {

    class albatros_loader{

        public static function init() {
            self::schemes();
        }


        private static function schemes() {

            require_once alb_dir . 'model/formers.php';
            require_once alb_dir . 'model/objects.php';
            require_once alb_dir . 'model/scripts.php';


            self::library();
        }
    
    
        private static function library() {
            require_once alb_dir . 'library/plugin.php';
            self::models();
        }
    
    
        private static function models() {
            self::layout();
        }
    
    
        private static function layout() {

            
            require_once alb_dir . 'layout/base.php';
            new albatros_base_single;
    

            require_once alb_dir . 'layout/arch.php';
            new albatros_arch_layout;

            // self::widget();
        }
    
    
        private static function widget() {
            require_once alb_dir . 'widget/feature-default.php';
    
            // register all widget
            require_once alb_dir . 'widget/loader.php';
        }
    }
}
