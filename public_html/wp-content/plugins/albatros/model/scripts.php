<?php

function register_albatros_plugins( $scheme ) {

    $scheme['script']['front'][] = array(
        'type'  => 'css',               // css  | js
        'node'  => 'plugin',            // plugin | theme
        'hook'  => 'head',              // head | foot
        'caps'  => 'read',              // script capability
        'base'  => 'albatros',          // plugin / theme base directory name
        'name'  => 'albatros',          // script handle name
        'file'  => 'albatros',          // script filename
        'load'  => '',                  // load filter, post_type
        'deps'  =>  array(),            // script dependencies
        'vers'  => 1,                   // script version
        'args'  => 'all',               // for css is media type | for js is true or false ( Whether to enqueue the script before </body> instead of in the <head>. )
    );


    $scheme['script']['front'][] = array(
        'type'  => 'jsx',               // css  | js
        'node'  => 'plugin',            // plugin | theme
        'hook'  => 'head',              // head | foot
        'caps'  => 'read',              // script capability
        'base'  => 'albatros',          // plugin / theme directory name
        'name'  => 'albatros',          // plugin / theme directory name
        'file'  => 'albatros',          // script handle name 
        'load'  => '',                  // load filter , post_type
        'deps'  =>  array(),            // script dependencies
        'vers'  => 1,                   // script version
        'args'  => true,                // for css is media type | for js is true or false ( Whether to enqueue the script before </body> instead of in the <head>. )
    );

    return $scheme;
}
add_filter( 'register_scheme', 'register_albatros_plugins' );