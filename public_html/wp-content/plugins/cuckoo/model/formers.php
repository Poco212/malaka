<?php


function register_cuckoo_former( $scheme ) {

    /*** FORM - GENERAL */

    $scheme['former']['book_detail'] = array(
        'keys' => 'book',   // setting keys
        'name' => 'Product Detail', // form title 
        'icon' => '',               // feature icon
        'desc' => 'Description',    // setting descroption
        'caps' => 'edit_posts',     // capabilities
        'save' => 'user',           // setting | site | term | user | post | dbms | option | theme | feed
        'type' => 'service',        // system | service | theme              
        'mode' => 'plain',          // layout mode   
        'form' => array(
            'product' => array(
                'name'  =>  '',
                'desc'  =>  '',
                'icon'  =>  'Sites 2',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
                ),
                'field' => array(
                    'isbn' => array(
                        'type'  =>  'number',
                        'keys'  =>  'isbn',
                        'name'  =>  'ISBN',
                        'desc'  =>  'Fill with ISBN number.',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => '9781473545373',
                            'require'     => true,
                        ),
                    ), 
                    'published' => array(
                        'type'  =>  'date',
                        'keys'  =>  'published',
                        'name'  =>  'Published',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'page' => array(
                        'type'  =>  'number',
                        'keys'  =>  'page',
                        'name'  =>  'Page count',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'format' => array(
                        'type'  =>  'select',
                        'keys'  =>  'format',
                        'name'  =>  'Format',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                        'list'  =>  array(
                            'printed' => 'Printed',
                            'digital' => 'Digital',
                            'audio'   => 'Audio',
                        )
                    ), 
                    'price' => array(
                        'type'  =>  'number',
                        'keys'  =>  'price_printed',
                        'name'  =>  'Price',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'stocks' => array(
                        'type'  =>  'number',
                        'keys'  =>  'stocks',
                        'name'  =>  'Stocks',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                        'list'  =>  array(
                            'printed' => 'Printed',
                            'digital' => 'Digital',
                        )
                    ), 
                    'preceded' => array(
                        'type'  =>  'textarea',
                        'keys'  =>  'preceded',
                        'name'  =>  'Preceded by',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ),
                    'followed' => array(
                        'type'  =>  'textarea',
                        'keys'  =>  'followed',
                        'name'  =>  'Followed by',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ),
                ),
            ),
        ),
    );


    $scheme['former']['case_detail'] = array(
        'keys' => 'case',         // setting keys
        'name' => 'Test 2 Form',      // form title 
        'icon' => '',               // feature icon
        'desc' => 'Description',    // setting descroption
        'caps' => 'edit_posts',     // capabilities
        'save' => 'user',           // setting | site | term | user | post | dbms | option | theme | feed
        'type' => 'service',        // system | service | theme              
        'mode' => 'plain',          // layout mode   
        'form' => array(
            'product' => array(
                'name'  =>  '',
                'desc'  =>  '',
                'icon'  =>  'Sites 2',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(

                ),
                'field' => array(
                    'identifier' => array(
                        'type'  =>  'number',
                        'keys'  =>  'identifier',
                        'name'  =>  'Identifier',
                        'desc'  =>  'Fill with identifier number.',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => '9781473545373',
                            'require'     => true,
                        ),
                    ), 
                    'published' => array(
                        'type'  =>  'date',
                        'keys'  =>  'published',
                        'name'  =>  'Published',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'page' => array(
                        'type'  =>  'number',
                        'keys'  =>  'page',
                        'name'  =>  'Page count',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'format' => array(
                        'type'  =>  'select',
                        'keys'  =>  'format',
                        'name'  =>  'Format',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                        'list'  =>  array(
                            'printed' => 'Printed',
                            'digital' => 'Digital',
                            'audio'   => 'Audio',
                        )
                    ), 
                    'price' => array(
                        'type'  =>  'number',
                        'keys'  =>  'price_printed',
                        'name'  =>  'Price',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'stocks' => array(
                        'type'  =>  'number',
                        'keys'  =>  'stocks',
                        'name'  =>  'Stocks',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_posts',
                        'cols'  =>  50,
                        'cryp'  =>  false,
                        'cond'  =>  array(

                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
        ),
    );

    return $scheme;
}
add_filter( 'register_scheme', 'register_cuckoo_former' );
