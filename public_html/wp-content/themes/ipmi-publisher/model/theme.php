<?php

/*** V1 THEMES SCHEME */
function register_ipmi_themes( $scheme ) {



    $scheme['themes']['structure'] = array(
        'bootups' => array(
            'name'   => 'cuckoo',       // blocks | droper | static
            'model'  => 'static',       // blocks | droper | static
            'menus'  => 4,              // int
            'banner' => true,
        ),
        'support' => array(
            'logo'    => true,         // custom logo for themes
            'html5'   => true,         // html 5 element
            'thumb'   => true,         // post thumbnails
            'menus'   => true,         // custom menu
            'tagline' => true,         // title tag
            'feature' => true,         // post thumnails
            'widget'  => true,         // classic widget
            'block'   => true,         // guttenberg widget
        ),
        'layout' => array(
            'home'      =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'archive'   =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'author'    =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'taxonomy'  =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'header'    =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'footer'    =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'search'    =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'post'      =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'page'      =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'media'     =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            '404'       =>  'full',    // full | right-sidebar | left-sidebar | dual-sidebar
            'footer'    =>   3,        // footer collumns | min 1 max 4               
        ),
        'menu' => array(
            'header' => array(
                'header_top'    => false,
                'header_left'   => false,
                'header_right'  => true,
                'header_bottom' => false,
            ),
            'footer' => array(
                'footer_1' => false,
                'footer_2' => true,
                'footer_3' => false,
                'footer_4' => false,
            ),
            'social' => array(
                'social_1' => true,
            ),
        ),
    );


    return $scheme;
}
add_filter( 'register_scheme', 'register_ipmi_themes'  );

        


