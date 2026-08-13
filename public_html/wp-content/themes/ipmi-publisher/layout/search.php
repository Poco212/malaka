<?php


if ( ! class_exists( 'ipmi_search_layout' ) ) {


    class ipmi_search_layout{
    
        private $type; 
    
        public function __construct() {
            $this->load();
        }


        private function load() {
            add_action( 'wp_head', array( $this, 'hook' ) );   
        }


        public function hook() {

            if ( is_search() ) {
                add_action('theme_search_override', array(  $this, 'page') );
            }
        }
    
    
    
    /***  RENDER */
    
    
        public function page() {
    
            $head = $this->head();
            $main = $this->main();;
    
            printf('<div id="publishing" class="pt-3 pb-3">
                        <main class="con my-5">
                            %s
                            <div class="row reverse-lg">
                                <article class="main col-12-lg">%s</article>
                             </div>
                        </main>
                    </div>', 
                    $head,
                    $main,
                );
        }
    
    
    
    /***  HEADER */
    
    
        private function head() {
    
            $result = sprintf('<div class="head my-5 archive-title"><h1>Search Result</h1></div>',
  
                            );

            return  $result;
        }
    
    
    
    /***  CONTENT */
    
    
        private function main() {
        
            $viewer = $this->main_query();
            $render = sprintf(  '<div class="box pub-arch search row">%s</div>',
                                $viewer,
                            );
    
            return $render;
        }


        private function main_query() {


            if ( get_query_var( 's' ) ) {

                $find = ( get_query_var( 's' ) ) ;

            } else {

                return $this->main_empty();
            }


            $page = ( get_query_var( 'page' ) ) ? get_query_var( 'page' ) : 1;


            $data = new WP_Query( 
                array(
                    'post_type'      => array( 'publisher-book', 'publisher-case' ),
                    'orderby'        => 'date',
                    's'              => $find,
                    'nopaging'       => false,
                    'post_status'    => array( 'publish' ),
                    'posts_per_page' => get_option('posts_per_page'),
                    'paged'          => $page,
                ) 
            );
        

            if ( ! $data->have_posts() ) {

                $data = new WP_Query( 
                    array(
                        'post_type' => array( 'publisher-book', 'publisher-case' ),
                        'orderby'   => 'date',
                        'tax_query' => array(
                            'relation' => 'AND',
                            array(
                                'taxonomy' => 'published_author',
                                'field'    => 'slug',
                                'terms'    => $find
                            ),
                        ),
                        'nopaging'       => false,
                        'post_status'    => array( 'publish' ),
                        'posts_per_page' => get_option('posts_per_page'),
                        'paged'          => $page,
                    ) 
                );
            }


            if ( ! $data->have_posts() ) {

                $data = new WP_Query( 
                    array(
                        'post_type' => array( 'publisher-book', 'publisher-case' ),
                        'orderby'   => 'date',
                        'tax_query' => array(
                            'relation' => 'AND',
                            array(
                                'taxonomy' => 'published_publisher',
                                'field'    => 'slug',
                                'terms'    => $find
                            ),
                        ),
                        'nopaging'       => false,
                        'post_status'    => array( 'publish' ),
                        'posts_per_page' => get_option('posts_per_page'),
                        'paged'          => $page,
                    ) 
                );
            }


            $render = $this->main_views( $data  );
            return $render;
        }
    
    
        private function main_views( $data ) {
    
            $view = '';
   
            if ( $data->have_posts()) : while ( $data->have_posts() ) : $data->the_post(); 

                $view .= $this->main_found();
                $view .= theme_pagination( $data );
            
            endwhile; else:

                $view = $this->main_empty();
            
            endif;

            return $view;
        }
    
    
        private function main_found() {
            

            $title = get_the_title();

            if ( get_the_terms( get_the_ID(), 'published_author' ) !== false ) {

                $author = get_the_terms( get_the_ID(), 'published_author' )[0]->name;
            }
            else {

                $author = 'Unknown';
            }


            if ( $this->type === 'publisher-book' ) {

                $price = get_post_meta( get_the_ID(), '_book_product_price_printed', true );
            }
            else {

                $price = get_post_meta( get_the_ID(), '_case_product_price_printed', true );
            }


            /** RENDERS */

            $render = sprintf( '<div class="item col-2">
                                    <div class="card">
                                        <div class="cover mb-3">%s</div>
                                        <a href="%s" >
                                            <div class="title tx-bold">%s</div>
                                            <div class="author tx-small">%s</div>
                                            <div class="price tx-small tx-bold">Rp. %s</div>
                                        </a>
                                    </div>
                                </div>',
                                get_theme_thumbnail(),
                                esc_url ( get_the_permalink() ),
                                esc_html( $title ),
                                esc_html( $author ),
                                esc_html( $price ),
                            );

            return $render;
        }
    
    
        private function main_empty() {
    
            $render = sprintf( '<h1>%s</h1>', 'No Result Found' );
            return $render;
        }
    }

    new ipmi_search_layout;
}

