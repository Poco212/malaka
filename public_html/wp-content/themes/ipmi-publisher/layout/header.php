<?php

function cuckoo_header_search_form() {

    theme_search_default();
}
add_action( 'rt_head_rspace', 'cuckoo_header_search_form' );
