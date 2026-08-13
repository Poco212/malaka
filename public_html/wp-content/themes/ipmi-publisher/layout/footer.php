<?php


function cuckoo_footer_brand() {

    $logo = theme_logo();
    $sosm = theme_brand_social();
    $cont = theme_brand_contact();

    printf( '<div class="brand my-3">
                <div class="logo">%s</div>
                <div class="social">%s</div>
                <div class="contact">%s</div>
            </div>',
            $logo,
            $sosm,
            $cont,
        );

}
add_action( 'rt_foot_1_before', 'cuckoo_footer_brand' );


function cuckoo_footer_address() {

    $cont = theme_brand_compro();

    printf( '<div class="brand">%s</div>',
            $cont,
        );

}
add_action( 'rt_foot_3_before', 'cuckoo_footer_address' );




function ipmi_footer_whatsapp() {

    if (  is_singular( 'publisher-book' ) || is_singular( 'publisher-case' ) ) {
        return;
    }

    $cont = get_option( 'brand_contact' );
    $waid = ( ! empty( $cont['wa'] ) ) ? $cont['wa'] : '';
    $text = urlencode('Hallo Ipmi Publisher');
    $icon = sprintf( '<a href="https://wa.me/62%s?text=%s" class="tombol_contact_us flex-a"><i class="lab la-whatsapp"></i>Contact</a>',
                        $waid,
                        $text,
                    );


    if ( empty( $waid ) ) {
        return;
    }

    printf( '<div class="whatssapp-contact">%s</div>',
                $icon,
        );
}
add_action( 'rt_foot_3_before', 'ipmi_footer_whatsapp' );