<?php


if ( ! class_exists( 'albatros_taxonomy_layout' ) ) {


    class albatros_taxonomy_layout{

        public function __construct() {
            $this->load();
        }


        private function load() {
            $this->main();
        }

        
        private function main() {
            echo 'Taxonomy';
        }
    }
}