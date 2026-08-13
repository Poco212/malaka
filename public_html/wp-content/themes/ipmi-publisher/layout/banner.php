<?php


function cuckoo_home_banner() {

    $data = new WP_Query( 
        array(
            'post_type'   => 'publisher-book',
            'orderby'     => 'date',
            'post_status' => array( 'publish' ),
        ) 
    );

    $page = array();

    if ( $data->have_posts() ) : while ( $data->have_posts() ) : $data->the_post(); 

        $page['title'] = get_the_title();
        $page['thumb'] = get_theme_thumbnail();
        $page['descr'] = get_the_excerpt();
        $page['links'] = get_the_permalink();

    endwhile; endif;


    if ( empty( $page ) ) {
        return;
    }
      

    printf('<section class="banner home" id="banner-default">
                <img alt="" class="banner-img" src="https://ipmi.ac.id/assets/images/banner-lppm-2.png">
                    <div class="con">
                        <div class="row">
                            <div class="col-5-sm cover">%s</div>
                            <div class="col-12 col-7-sm teaser">
                                <a href="%s" class="banner-title">
                                    <p class="tx-small">Upcoming Releases</p>
                                    <div class="mb-5">%s</div>
                                    <p class="desc">%s</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="mb-5"></div>',
            wp_kses_post( $page['thumb'] ),
            esc_url( $page['links'] ),
            str_text( ucwords( $page['title'] ) ),
            $page['descr'],
        );
}


function cuckoo_page_banner() {

    if ( is_single() || is_page() ) {
        
        $title  =  get_the_title();
        $render =  sprintf('<section class="banner" id="banner-default">
                                <img alt="" class="banner-img" src="https://ipmi.ac.id/assets/images/banner-program.png">
                                    <div class="con">
                                        <div class="row">
                                        <div class="col-md-8">
                                            <div class="banner-title">
                                            <p class="tx-small">IPMI PRESS</p>
                                            <h1>%s</h1>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <div class="mb-5"></div>',
                            str_text( ucwords( $title ) ),
                        );
    
        printf( $render );
    }
}


function cuckoo_arch_banner() {

    if ( ! is_archive() ) {
        return;
    }
 
    $title  =  str_replace( 'publisher-', '', get_queried_object()->name  );
    $render =  sprintf('<section class="banner" id="banner-default">
                            <img alt="" class="banner-img" src="https://ipmi.ac.id/assets/images/banner-program.png">
                                <div class="con">
                                    <div class="row">
                                    <div class="col-md-8">
                                        <div class="banner-title">
                                        <p class="tx-small">%s</p>
                                        <h1>Catalogue</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="mb-5"></div>',
                        str_text( ucwords( $title ) ),
                    );

    printf( $render );

}


function events_arch_banner() {

    if ( ! is_archive() ) {
        return;
    }
 
    $render =  sprintf('<section class="banner" id="banner-default">
                            <img alt="" class="banner-img" src="https://ipmi.ac.id/assets/images/banner-program.png">
                                <div class="con">
                                    <div class="row">
                                    <div class="col-md-8">
                                        <div class="banner-title">
                                        <p class="tx-small">IPMI PRESS</p>
                                        <h1>Event Calendar</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="mb-5"></div>',
                    );

    printf( $render );

}


function cuckoo_find_banner() {

    if ( ! is_search() ) {
        return;
    }
 
    $render =  sprintf('<section class="banner" id="banner-default">
                            <img alt="" class="banner-img" src="https://ipmi.ac.id/assets/images/banner-program.png">
                                <div class="con">
                                    <div class="row">
                                    <div class="col-md-8">
                                        <div class="banner-title">
                                        <p class="tx-small">IPMI PRESS</p>
                                        <span>Search Result</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="mb-5"></div>',
                    );

    printf( $render );
}


function cuckoo_head_banner() {

    if (  is_home() || is_front_page()  ) {
      
        cuckoo_home_banner();
    }
    else if ( is_post_type_archive( 'publisher-book' ) ||  is_post_type_archive( 'publisher-case' ) ) {
      
        cuckoo_arch_banner();
    }
    else if ( is_post_type_archive( 'website-event' ) ) {
      
        events_arch_banner();
    }
    if (  is_search()  ) {
      
        cuckoo_find_banner();
    }
    else {

        cuckoo_page_banner();
    }
}
add_action( 'rt_banner_header',  'cuckoo_head_banner' );



