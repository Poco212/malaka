<?php

/*** FORM - CONFIG THEME */

function register_ipmi_config( $scheme ) {

    $scheme['former']['patner_form'] = array(
        'name' => 'Patnership',     // seting name 
        'icon' => '',               // feature icon
        'desc' => 'Description',    // setting descroption
        'caps' => 'edit_theme_options',
        'data' => 'option',         // site | term | user | post | dbms | option | theme_mod           
        'type' => 'normal',         // normal | submit                
        'mode' => 'plain',           
        'form' => array(
            'patner_1' => array(
                'name'  =>  'Partner 1',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  'Sites 2',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
            'patner_2' => array(
                'name'  =>  'Partner 2',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
            'patner_3' => array(
                'name'  =>  'Partner 3',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
            'patner_4' => array(
                'name'  =>  'Partner 4',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
            'patner_5' => array(
                'name'  =>  'Partner 5',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
            'patner_6' => array(
                'name'  =>  'Partner 6',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
            'patner_7' => array(
                'name'  =>  'Partner 7',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                ),
            ),
            'patner_8' => array(
                'name'  =>  'Partner 8',
                'desc'  =>  'Insert Patner Information',
                'icon'  =>  '',        // feature icon
                'caps'  =>  '',
                'cond'  =>  array(
    
                ),
                'field' => array(
                    'logo' => array(
                        'type'  =>  'upload',
                        'keys'  =>  'logo',
                        'name'  =>  'Logo',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
                        ),
                        'attr'  =>  array(
                            'placeholder' => 'insert text please',
                            'require'     => true,
                        ),
                    ), 
                    'link' => array(
                        'type'  =>  'url',
                        'keys'  =>  'link',
                        'name'  =>  'Link',
                        'desc'  =>  'Text description',
                        'caps'  =>  'edit_theme_options',
                        'cols'  =>  100,
                        'cryp'  =>  false,
                        'cond'  => array(
    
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
    
   
    $scheme['themes']['config'][] = array(
        'keys' => 'patnership',          // setting keys
        'name' => 'Patnership',             // module title
        'desc' => 'Contoh Deskripsi',       // option description 
        'icon' => '',                       // module title
        'caps' => 'edit_theme_options',     // capabilities
        'node' => 'appearance',             // none 
        'sort' => 90,                       // posisition (int)
        'form' => 'patner_form',
    );

    return $scheme;
}
add_filter( 'register_scheme', 'register_ipmi_config' );
