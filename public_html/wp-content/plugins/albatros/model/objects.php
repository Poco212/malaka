<?php


function register_albatros_object( $scheme) {


    /*** POST */

    $scheme['object']['post'][] = array(
        'keys'   =>  'event',               // post slug
        'name'   =>  'Events',              // post name
        'desc'   =>  'Events Description',  // post description
        'icon'   =>  'dashicons-tickets-alt',      // menu icon
        'node'   =>  'website',             // website | {$custom_prefix}       
        'leed'   =>  20,                    // execerpt lenght
        'mode'   =>  'web',                 // sys | app | web
        'caps'   =>  'edit_posts',           // post | custom
        'edit'   =>  'classic',             // classic | guttenberg
        'more'   =>  '',                    // read more | html
        'menu'   =>  true,                  // true | false
        'level'  =>  false,                 // set true for hierarchy model
        'modul'  =>  array( 'title', 'editor', 'thumbnail' ),               // post module 
        'format' =>  array(),               // format support
    );
    


    /*** TAXONOMY */

    $scheme['object']['term'][] = array(
        'keys'   =>  'event_category',           // term slug
        'name'   =>  'Event Category',           // term name
        'desc'   =>  'Subject Description',      // term description
        'icon'   =>  '',                         // menu icon
        'built'  =>  'Uncategorized',            // default term
        'mode'   =>  'web',                      // sys | app | web
        'caps'   =>  'edit_posts',                     // post | custom
        'hook'   =>  array( 'website-event'),    // post type slug
        'form'   =>  'test_1',                   // former id
        'level'  =>  true,                       // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'event_organizer',          // term slug
        'name'   =>  'Event Organizer',          // term name
        'desc'   =>  'Subject Description',      // term description
        'icon'   =>  '',                         // menu icon
        'built'  =>  'Not Available',            // default term
        'mode'   =>  'web',                      // sys | app | web
        'caps'   =>  'edit_posts',                     // post | custom
        'hook'   =>  array( 'website-event'),    // post type slug
        'form'   =>  '',                         // former id
        'level'  =>  true,                       // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'event_scope',              // term slug
        'name'   =>  'Event Scope',              // term name
        'desc'   =>  'Subject Description',      // term description
        'icon'   =>  '',                         // menu icon
        'built'  =>  'Internal',                 // default term
        'mode'   =>  'web',                      // sys | app | web
        'caps'   =>  'edit_posts',                     // post | custom
        'hook'   =>  array( 'website-event'),    // post type slug
        'form'   =>  '',                         // former id
        'level'  =>  true,                       // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'event_type',               // term slug
        'name'   =>  'Event Type',               // term name
        'desc'   =>  'Subject Description',      // term description
        'icon'   =>  '',                         // menu icon
        'built'  =>  'Stadium General',          // default term
        'mode'   =>  'web',                      // sys | app | web
        'caps'   =>  'edit_posts',                     // post | custom
        'hook'   =>  array( 'website-event'),    // post type slug
        'form'   =>  '',                         // former id
        'level'  =>  true,                       // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'event_venue',              // term slug
        'name'   =>  'Event venue',              // term name
        'desc'   =>  'Subject Description',      // term description
        'icon'   =>  '',                         // menu icon
        'built'  =>  'Primary Building',         // default term
        'mode'   =>  'web',                      // sys | app | web
        'caps'   =>  'edit_posts',                     // post | custom
        'hook'   =>  array( 'website-event'),    // post type slug
        'form'   =>  '',                         // former id
        'level'  =>  true,                       // set true for hierarchy model
    );



    /*** METABOX */


    $scheme['object']['boxs'][] = array(
        'keys' => 'event_basic',         // module title
        'name' => 'Basic',               // module title
        'caps' => 'read',                // capabilities
        'node' => 'website-event',       // post_type |  screen id
        'part' => 'normal',              // header  | advanced  | normal 
        'sort' => 'default',             // 'high'  | 'core' | 'default' | 'low'
        'load' => array(
            array(
                'former' => 'event_basic',       // form id
            )
        )
    );


    $scheme['object']['boxs'][] = array(
        'keys' => 'event_register',        // module title
        'name' => 'Registration',          // module title
        'caps' => 'read',                  // capabilities
        'node' => 'website-event',         // post_type |  screen id
        'part' => 'normal',                // header  | advanced  | normal 
        'sort' => 'default',               // 'high'  | 'core' | 'default' | 'low'
        'load' => array(
            array(
                'former' => 'event_regis', // form id
            )
        )
    );


    $scheme['object']['boxs'][] = array(
        'keys' => 'event_stream',           // module title
        'name' => 'Streming',               // module title
        'caps' => 'read',                   // capabilities
        'node' => 'website-event',          // post_type |  screen id
        'part' => 'normal',                 // header  | advanced  | normal 
        'sort' => 'default',                // 'high'  | 'core' | 'default' | 'low'
        'load' => array(
            array(
                'former' => 'event_stream', // form id
            )
        )
    );

    return $scheme;
}
add_filter( 'register_scheme', 'register_albatros_object' );