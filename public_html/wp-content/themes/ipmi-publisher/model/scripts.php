<?php

/*** V1 THEMES SCHEME */
function register_ipmi_script( $scheme ) {


    $scheme['script']['front'][] = array(
        'type'  => 'css',               // css  | jsx
        'node'  => 'theme',             // plugin | theme
        'hook'  => 'head',              // head | foot
        'caps'  => 'read',              // script capability
        'base'  => 'cuckoo',            // plugin / theme directory name
        'name'  => 'ipmi-main',        // script handle name 
        'file'  => 'main',              // script file name 
        'load'  => '',                  // load filter, post_type
        'deps'  =>  array(),            // script dependencies
        'vers'  => 1,                   // script version
        'args'  => 'all',               // for css is media type | for js is true or false ( Whether to enqueue the script before </body> instead of in the <head>. )
    );


    $scheme['script']['front'][] = array(
        'type'  => 'jsx',               // css  | jsx
        'node'  => 'theme',             // plugin | theme
        'hook'  => 'head',              // head | foot
        'caps'  => 'read',              // script capability
        'base'  => 'cuckoo',            // plugin / theme directory name
        'name'  => 'ipmi-main',        // script handle name 
        'file'  => 'main',              // script file name  
        'load'  => '',                  // load filter, post_type            
        'deps'  =>  array(),            // script dependencies
        'vers'  => 1,                   // script version
        'args'  => 'all',               // for css is media type | for js is true or false ( Whether to enqueue the script before </body> instead of in the <head>. )
    );

    /*

    $scheme['vendor']['back'][] = array(
        'type'  => 'jsx',               // css  | js
        'node'  => 'theme',             // plugin | theme
        'name'  => 'rothem',            // vendor name
        'node'  => 'foot',              // head | foot
        'load'  => '',                  // load filter, post_type
        'caps'  => 'read',              // script capability
    );


    $scheme['vendor']['front'][] = array(
        'type'  => 'css',               // css  | js
        'node'  => 'theme',             // plugin | theme
        'name'  => 'rothem',            // vendor name
        'node'  => 'head',              // head | foot
        'load'  => '',                  // load filter, post_type
        'caps'  => 'read',              // script capability
    ); */


    return $scheme;
}
add_filter( 'register_scheme', 'register_ipmi_script'  );

        


