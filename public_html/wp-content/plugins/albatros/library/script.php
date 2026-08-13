<?php

if ( ! class_exists( 'albatros_script_library' ) ) {


    class albatros_script_library{



        private array $styles = array(
            array(
                'handle'  => 'albatros-main',
                'source'  => alb_url . 'assets/styles.css',
                'depend'  => '',
                'version' => 0.1,
                'media'   => 'all',
            ),
            array(
                'handle'  => 'albatros-main-css',
                'source'  => alb_url . 'assets/albatros.css',
                'depend'  => '',
                'version' => 0.1,
                'media'   => 'all',
            ),
        );


        private array $script = array(
            array(
                'handle'  => 'rozard-main',
                'source'  => alb_url . 'assets/script.js',
                'depend'  => '',
                'version' => 0.1,
                'footer'  => true,
            ),
            array(
                'handle'  => 'albatros-main-jsx',
                'source'  => alb_url . 'assets/albatros.js',
                'depend'  => '',
                'version' => 0.1,
                'footer'  => true,
            ),
        );


        public function __construct() {
            $this->hook();
        }


        public function hook() {
            add_action( 'wp_enqueue_scripts', array( $this, 'script_head' ) );
        }


        public function script_head() {


            foreach( $this->styles as $style ) {
                $handle  = $style['handle'];
                $source  = $style['source'];
                $depend  = $style['depend'];
                $version = $style['version'];
                $media   = $style['media'];
                wp_enqueue_style(  $handle, $source, $depend, $version, $media );
            }   
            
            

            foreach( $this->script as $script ) {

                $handle  = $script['handle'];
                $source  = $script['source'];
                $depend  = $script['depend'];
                $version = $script['version'];
                $footer  = $script['footer'];
                wp_enqueue_script(  $handle, $source, $depend, $version, $footer );
            }    
        }


        public function script_foot() {
            
        }
    }
    new albatros_script_library;
}