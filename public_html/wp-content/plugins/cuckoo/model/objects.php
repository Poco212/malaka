<?php

/**  POSTS  */


function register_cuckoo_object( $scheme ) {


    $scheme['object']['post'][] = array(
        'keys'   =>  'book',                // post slug
        'name'   =>  'Books',               // post name
        'desc'   =>  'Books Description',   // post description
        'icon'   =>  'dashicons-cart',      // menu icon
        'node'   =>  'publisher',           // website | {$custom_prefix}       
        'leed'   =>  20,                    // execerpt lenght
        'mode'   =>  'web',                 // sys | app | web
        'caps'   =>  'edit_posts',                // post | custom
        'edit'   =>  'classic',             // classic | guttenberg
        'more'   =>  '',                    // read more | html
        'menu'   =>  true,                  // true | false
        'level'  =>  false,                 // set true for hierarchy model
        'modul'  =>  array( 'title', 'editor', 'thumbnail' ),               // post module 
        'format' =>  array(),               // format support
    );


    $scheme['object']['post'][] = array(
        'keys'   =>  'case',                // post slug
        'name'   =>  'Case',                // post name
        'desc'   =>  'Case Description',    // post description
        'icon'   =>  'dashicons-cart',      // menu icon
        'node'   =>  'publisher',           // website | {$custom_prefix}       
        'leed'   =>  20,                    // execerpt lenght
        'mode'   =>  'web',                 // sys | app | web
        'caps'   =>  'edit_posts',                // post | custom
        'edit'   =>  'classic',             // classic | guttenberg
        'more'   =>  '',                    // read more | html
        'menu'   =>  false,                 // true | false
        'level'  =>  false,                 // set true for hierarchy model
        'modul'  =>  array( 'title', 'editor', 'thumbnail' ),               // post module 
        'format' =>  array(),               // format support
    );


    /**  TERMS  */


    $scheme['object']['term'][] = array(
        'keys'   =>  'published_subject',           // term slug
        'name'   =>  'Publishing Subject',          // term name
        'desc'   =>  'Subject Description',         // term description
        'icon'   =>  '',                            // menu icon
        'built'  =>  'Uncategories',                // default term
        'mode'   =>  'web',                         // sys | app | web
        'caps'   =>  'edit_posts',                        // post | custom
        'hook'   =>  array( 'publisher-case', 'publisher-book' ),       // post type slug
        'form'   =>  'test_1',                      // former id
        'level'  =>  true,                         // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'published_author',              // term slug
        'name'   =>  'Publishing Author',                      // term name
        'desc'   =>  'Category Description',        // term description
        'icon'   =>  '',                            // menu icon
        'built'  =>  '',                            // default term
        'mode'   =>  'web',                         // sys | app | web
        'caps'   =>  'edit_posts',                        // post | custom
        'hook'   =>  array( 'publisher-case', 'publisher-book' ),       // post type slug
        'form'   =>  'test_1',                      // former id
        'level'  =>  false,                         // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'published_language',          // term slug
        'name'   =>  'Publishing Langguage',                   // term name
        'desc'   =>  'Category Description',        // term description
        'icon'   =>  '',                            // menu icon
        'built'  =>  '',                            // default term
        'mode'   =>  'web',                         // sys | app | web
        'caps'   =>  'edit_posts',                        // post | custom
        'hook'   =>  array( 'publisher-book', 'publisher-case' ),       // post type slug
        'form'   =>  'test_1',                      // former id
        'level'  =>  true,                         // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'published_publisher',         // term slug
        'name'   =>  'Publisher',                   // term name
        'desc'   =>  'Category Description',        // term description
        'icon'   =>  '',                            // menu icon
        'built'  =>  '',                            // default term
        'mode'   =>  'web',                         // sys | app | web
        'caps'   =>  'edit_posts',                        // post | custom
        'hook'   =>  array( 'publisher-case', 'publisher-book', ),       // post type slug
        'form'   =>  'test_1',                      // former id
        'level'  =>  true,                         // set true for hierarchy model
    );


    $scheme['object']['term'][] = array(
        'keys'   =>  'published_category',          // term slug
        'name'   =>  'Publishing Category',                    // term name
        'desc'   =>  'Category Description',        // term description
        'icon'   =>  '',                            // menu icon
        'built'  =>  'Karim',                       // default term
        'mode'   =>  'web',                         // sys | app | web
        'caps'   =>  'edit_posts',                        // post | custom
        'hook'   =>  array( 'publisher-case',  'publisher-book'),       // post type slug
        'form'   =>  'test_1',                      // former id
        'level'  =>  true,                          // set true for hierarchy model
    );

    

    /** METABOX */


    $scheme['object']['boxs'][] = array(
        'keys' => 'publisher_case',         // module title
        'name' => 'Case Detail',            // module title
        'caps' => 'read',                   // capabilities
        'node' => 'publisher-case',         // post_type |  screen id
        'part' => 'normal',                 // header  | advanced  | normal 
        'sort' => 'default',                // 'high'  | 'core' | 'default' | 'low'
        'load' => array(
            array(
                'former' => 'case_detail',       // form id
            )
        )
    );


    $scheme['object']['boxs'][] = array(
        'keys' => 'publisher_book',         // module title
        'name' => 'Book Description',       // module title
        'caps' => 'read',                   // capabilities
        'node' => 'publisher-book',         // post_type |  screen id
        'part' => 'normal',                 // header  | advanced  | normal 
        'sort' => 'default',                // 'high'  | 'core' | 'default' | 'low'
        'load' => array(
            array(
                'former' => 'book_detail',       // form id
            )
        )
    );

    
    return $scheme;
}
add_filter( 'register_scheme', 'register_cuckoo_object' );

