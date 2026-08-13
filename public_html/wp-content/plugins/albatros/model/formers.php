<?php

function register_albatros_former( $scheme ) {

    
    $scheme['former']['event_basic'] = array(
        'keys' => 'event',              // setting keys
        'name' => '',                   // form title 
        'icon' => '',                   // feature icon
        'desc' => 'Description',        // setting descroption
        'caps' => 'edit_posts',         // capabilities
        'save' => 'user',               // setting | site | term | user | post | dbms | option | theme | feed
        'type' => 'service',            // system | service | theme              
        'mode' => 'plain',              // layout mode   
        'form' => array(
            'website' => array(
                'name'  =>  '',
                'desc'  =>  '',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
                ),
                'field' => array(
                    'start' => array(
                        'type'  =>  'datetime',
                        'keys'  =>  'start',
                        'name'  =>  'Opening Event',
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
                    'close' => array(
                        'type'  =>  'datetime',
                        'keys'  =>  'close',
                        'name'  =>  'Closing Event',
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
                        'keys'  =>  'admission',
                        'name'  =>  'Admission Fee',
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
                    'leed' => array(
                        'type'  =>  'textarea',
                        'keys'  =>  'leed',
                        'name'  =>  'Leed',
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


    $scheme['former']['event_regis'] = array(
        'keys' => 'event',              // setting keys
        'name' => 'Event Information',  // form title 
        'icon' => '',                   // feature icon
        'desc' => 'Description',        // setting descroption
        'caps' => 'read',               // capabilities
        'save' => 'user',               // setting | site | term | user | post | dbms | option | theme | feed
        'type' => 'service',            // system | service | theme              
        'mode' => 'plain',              // layout mode   
        'form' => array(
            'website' => array(
                'name'  =>  '',
                'desc'  =>  '',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
                ),
                'field' => array(
                    'email' => array(
                        'type'  =>  'email',
                        'keys'  =>  'email',
                        'name'  =>  'Contact Email ',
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
                    'phone' => array(
                        'type'  =>  'phone',
                        'keys'  =>  'phone',
                        'name'  =>  'Contact Phone',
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
                    'gform' => array(
                        'type'  =>  'url',
                        'keys'  =>  'gform',
                        'name'  =>  'Google form',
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


    $scheme['former']['event_stream'] = array(
        'keys' => 'event',              // setting keys
        'name' => 'Event Information',  // form title 
        'icon' => '',                   // feature icon
        'desc' => 'Description',        // setting descroption
        'caps' => 'read',               // capabilities
        'save' => 'user',               // setting | site | term | user | post | dbms | option | theme | feed
        'type' => 'service',            // system | service | theme              
        'mode' => 'plain',              // layout mode   
        'form' => array(
            'website' => array(
                'name'  =>  '',
                'desc'  =>  '',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
                ),
                'field' => array(
                    'zoom' => array(
                        'type'  =>  'url',
                        'keys'  =>  'zoom',
                        'name'  =>  'zoom',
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
                    'youtube' => array(
                        'type'  =>  'url',
                        'keys'  =>  'youtube',
                        'name'  =>  'youtube',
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
                    'jitsi' => array(
                        'type'  =>  'url',
                        'keys'  =>  'jitsi',
                        'name'  =>  'jitsi',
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
add_filter( 'register_scheme', 'register_albatros_former' );