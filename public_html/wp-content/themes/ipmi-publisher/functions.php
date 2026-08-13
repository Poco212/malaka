<?php


require_once 'model/config.php';
require_once 'model/scripts.php';
require_once 'model/theme.php';



// layout
require_once 'layout/footer.php';
require_once 'layout/header.php';
require_once 'layout/banner.php';
require_once 'layout/homers.php';
require_once 'layout/search.php';


function new_excerpt_more( $more ) {
    return '';
}
add_filter('excerpt_more', 'new_excerpt_more');