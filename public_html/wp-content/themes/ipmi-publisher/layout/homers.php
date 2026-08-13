<?php 


if ( ! class_exists( 'ipmi_frontpage' ) ) {

    class ipmi_frontpage{


        private $node;


        public function __construct() {
            $this->load();
        }


        private function load() {
            add_action( 'wp_head', array( $this, 'hook' ) );   
        }


        public function hook() {

            if (  is_home() ||  is_front_page() ) {

                add_action('rt_frontpage', array(  $this, 'page') );
            }
        }


        public function page() {
            $this->data();
            $this->book();
            $this->foot();
            $this->patn();


        }


        public function data() {

            $subjects = get_terms( 'published_subject' );
            $filter   = array();

           

            foreach( $subjects as $subject ) {

                if ( empty( $subject->term_id ) ) {
                    continue;
                }

                $data = new WP_Query( 
                    array(
                        'post_type'   => 'publisher-book',
                        'orderby'   => 'date',
                        'nopaging'  => false,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'published_subject',
                                'field'    => 'term_id',
                                'terms'    => $subject->term_id
                            ),
                        ),
                        'post_status'    => array( 'publish' ),
                        'posts_per_page' => 6,
                    ) 
                );

        
                if ( $data->have_posts() ) : while ( $data->have_posts() ) : $data->the_post(); 
            

                    if ( in_array( get_the_ID(), $filter )  ) {
                        continue;
                    }

                    array_push( $filter, get_the_ID() );

                    // author meta
                    if ( get_the_terms( get_the_ID(), 'published_author' ) !== false ) {

                        $author = get_the_terms( get_the_ID(), 'published_author' )[0]->name;
                    }
                    else {
        
                        $author = 'Unknown';
                    }

                    $price = get_post_meta( get_the_ID(), '_book_product_price_printed', true );

                    $this->node[$subject->slug][] = array(
                                                    'title' => get_the_title(),
                                                    'thumb' => get_theme_thumbnail(),
                                                    'links' => get_the_permalink(),
                                                    'price' => $price,
                                                    'autho' => $author ,
                                                );
                endwhile; endif;
            }
        }


        public function book() {

            $section = '';

            if ( empty(  $this->node ) ) {
                return;
            }

            foreach( $this->node as $title => $data ) {

                $list = '';

                foreach( $data as $item ) {

                    $list .= sprintf( '<div class="item col-6 col-6-sm col-4-md col-2-lg">
                                            <div class="card">
                                                <div class="cover mb-3">%s</div>
                                                <a href="%s" >
                                                    <div class="title tx-bold">%s</div>
                                                    <div class="author tx-small">%s</div>
                                                    <div class="price tx-small tx-bold">Rp. %s</div>
                                                </a>
                                            </div>
                                        </div>',
                                        $item['thumb'],
                                        esc_url ( $item['links'] ),
                                        esc_html( $item['title'] ),
                                        esc_html( $item['autho'] ),
                                        esc_html( $item['price'] ),
                                    );
                }

                $term_id = get_term_by( 'slug', $title, 'published_subject' );
                $archive = get_home_url() .'/books/?type='. $term_id->term_id; 

                $section .= sprintf('<section id="" class="section con showcase py-3">
                                        <div class="header">
                                            <h4 class="mb-3">%s</h4>
                                            <a href="%s" class="mb-0 ml-a">show all</a>
                                        </div>
                                        <div class="main">
                                            <div class="row">%s</div>
                                        </div>
                                    </section>',
                                    esc_html( ucwords( $title ) ),
                                    esc_url( $archive ),
                                    $list,
                                );
            }


            printf( '<div class="mt-4 pt-4" >%s</div>', $section );
        }


        public function foot() {

            $count = sprintf('<a href="https://info.flagcounter.com/1NMJ"><img src="https://s11.flagcounter.com/count2/1NMJ/bg_FFFFFF/txt_000000/border_FFFFFF/columns_2/maxflags_10/viewers_0/labels_1/pageviews_0/flags_0/percent_0/" alt="Flag Counter" border="0"></a>');
            $event = $this->even();

            printf( '<section id="home-foot" class="section showcase my-5 mx-a">
                        <div class="con">
                            <div class="row reverse-md">
                                <div class="count col-12 col-3-lg">%s</div>
                                <div class="event col-12 col-9-lg">%s</div>
                            </div>
                        </div>
                    </section>',
                    $count,
                    $event
                );
        }


        public function even() {

            $events = wp_get_recent_posts(array(
                'post_type'   => 'website-event',   // Show only the published posts
                'numberposts' => 1,                 // Number of recent posts thumbnails to display
                'post_status' => 'publish'          // Show only the published posts
            ));


            foreach( $events as $event ) {

                $open = get_post_meta( get_the_ID(), '_event_website_start', true );
                $date = new DateTime(  $open );

                $render = sprintf( '<div class="event bt pa-3">
                                        <div class="row">
                                            <div class="col-12 col-12-sm col-5-md"><a href="%s" class="shadow-1">%s</a></div>
                                            <div class="col-12 col-12-sm col-7-md">
                                                <div class="heading">
                                                    <h2> <span class="">Events</span><span class="tx-thin"> Upcomming </span></h2>
                                                </div>
                                                <a href="%s">
                                                    <h4 class="date">%s</h4>
                                                    <h5 class="date"><span class="">%s</span> | %s, %s</h5>
                                                </a>
                                            </div>
                                        </div>
                                    </div>', 
                                    esc_url( get_the_permalink( $event['ID'] ) ),
                                    get_the_post_thumbnail( $event['ID'] ),
                                    esc_url( get_the_permalink( $event['ID'] ) ),
                                    esc_html($event['post_title'] ),
                                    $date->format('d/m - Y'),
                                    $date->format('l'),
                                    $date->format('H:i a'),
                                );

                                dev( $event );
            }

            return $render;
        }


        public function patn() {

            $list = '';
         
            for( $i = 1 ; $i <= 8 ; $i++ ) {
                $item = get_option( 'patner_'. $i );

                if ( ! empty( $item['link'] ) && ! empty( $item['logo'] ) ) {

                    $list .= sprintf( '<div class="item col flex-c my-4"><a target="_blank" href="%s"><img src="%s" alt="patner"></a></div>',
                                        esc_url( $item['link'] ),
                                        esc_url( $item['logo'] )
                                 );
                }
            }


            printf( '<section id="home-patner">
                        <div class="con">
                            <h2>Our Patner</h2>
                            <div class="list row">%s</div>
                        </div>
                    </section>',
                    $list,
                );


        }
    }

    new ipmi_frontpage;
}