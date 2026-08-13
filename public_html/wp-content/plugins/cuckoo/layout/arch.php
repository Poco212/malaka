<?php


if ( ! class_exists( 'cukcoo_arch_layout' ) ) {


    class cukcoo_arch_layout{
    
        private $type; 
    
        public function __construct() {
            $this->load();
        }


        private function load() {
            add_action( 'wp_head', array( $this, 'hook' ) );   
        }


        public function hook() {

            if (  is_post_type_archive( 'publisher-book' ) ||  is_post_type_archive( 'publisher-case' ) ) {
                $this->type = get_queried_object()->name;
                add_action('theme_arch_override', array(  $this, 'page') );
            }
        }
    
    
    
        /***  GETVAR */
    
            
        private function data_auth() {
               
            // validate value
            if ( ! isset( $_GET['author']  ) ) {
                return null;
            }
    
            $value = $_GET['author'];
    
    
            if ( isset( $value ) && ! absint( $value ) ) {
                return null;
            }
    
    
            $data = array(
                'taxonomy' => 'published_author',
                'field'    => 'term_id',
                'terms'    => $value
            );
            return $data;
        }
    
    
        private function data_lang() {
    
    
            // validate value
            if ( ! isset( $_GET['language'] ) ) {
                return null;
            }
    
            $value = $_GET['language'];
    
            if ( isset( $value ) && ! absint( $value ) ) {
                return null;
            }
    
            $data = array(
                'taxonomy' => 'published_language',
                'field'    => 'term_id',
                'terms'    => $value
            );
    
            return $data;
        }
    
    
        private function data_pubs() {
    
    
            // validate value
            if ( ! isset( $_GET['publisher'] ) ) {
                return null;
            }
    
            $value = $_GET['publisher'];
    
            if ( isset( $value ) && ! absint( $value ) ) {
                return null;
            }
    
    
            $data = array(
                'taxonomy' => 'published_publisher',
                'field'    => 'term_id',
                'terms'    => $value
            );
    
            return $data;
        }
    
    
        private function data_subj() {
    
            // validate value
            if ( ! isset(  $_GET['type'] ) ) {
                return null;
            }
    
            $value = $_GET['type'];
    
            if ( isset( $value ) && ! absint( $value  ) ) {
                return null;
            }
    
    
            $data = array(
                'taxonomy' => 'published_subject',
                'field'    => 'term_id',
                'terms'    => $value
            );
    
            return $data;
        }
    
    
 
    
    
    
    /***  RENDER */
    
    
        public function page() {
    
            $head = $this->head();
            $side = $this->side();
            $main = $this->main();;
    

            printf('<div id="publishing" class="pt-3 pb-3">
                        <main class="con my-5">
                            %s
                            <div class="row">
                                <asside class="side col-12 col-3-lg">%s</asside>
                                <article class="main col-12 col-9-lg">%s</article>
                             </div>
                        </main>
                    </div>', 
                    $head,
                    $side,
                    $main,
                );
        }
    
    
    
    /***  HEADER */
    
    
        private function head() {
    

            $title  = str_replace( 'publisher-', '', $this->type );
            $result = sprintf('<div class="head my-5 archive-title"><h1>%s Catalogue</h1></div>',
                                esc_html( ucwords(  $title ) ),
                            );

            return  $result;
        }
    
    
    
    /***  CONTENT */
    
    
        private function main() {
        
            $viewer = $this->main_views();
            $render = sprintf(  '<div class="box pub-arch row">%s</div>',
                                $viewer,
                            );
    
            return $render;
        }
    
    
        private function main_views() {
    
            $page = ( get_query_var( 'page' ) ) ? get_query_var( 'page' ) : 1;
            $view = '';
            $data = new WP_Query( 
                array(
                    'post_type' => $this->type,
                    'orderby'   => 'date',
                    'nopaging'  => false,
                    'tax_query' => array(
                        'relation' => 'AND',
                        $this->data_auth(),
                        $this->data_lang(),
                        $this->data_pubs(),
                        $this->data_subj(),
                    ),
                    'post_status'    => array( 'publish' ),
                    'posts_per_page' => get_option('posts_per_page'),
                    'paged'          => $page,
                ) 
            );
        
            if ( $data->have_posts() ) {
                while ( $data->have_posts() ) : $data->the_post(); 
                    $view .= $this->main_found();
                endwhile;
                $view .= theme_pagination( $data );
               
            }
            else {
                $view = $this->main_empty();
            } 
    
            return $view;
        }
    
    
        private function main_found() {
            

            /** METADATA */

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

            $render = sprintf( '<div class="item col-12 col-6-xs col-4-md col-3-xl">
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
    
            $render = sprintf( '<h1>%s</h1>', 'No Event' );
            return $render;
        }
    
    
    
    /***  SIDEBAR */
    
    
        private function side() {
         
            $sluger = str_plural( str_replace( 'publisher-', '', $this->type ) );
            $titles = ucwords( $sluger );
            $action = get_home_url() .'/'. $sluger;
            $cat_subj = $this->side_subj();
            $cat_auth = $this->side_auth();
            $cat_pubs = $this->side_pubs();
            $cat_lang = $this->side_lang();
    
            $result = sprintf(  '<h5 class="sub-head tx-bold open-nav" data-target="side-filter">Filter %s</h5>
                                <form id="side-filter" class="mobile-open hide xs sm" method="get" action="%s">
                                    <div class="filter row" >
                                        <div class="type col-6-xs col-4-md col-12-lg">%s</div>
                                        <div class="type col-6-xs col-4-md col-12-lg">%s</div>
                                        <div class="type col-6-xs col-4-md col-12-lg">%s</div>
                                        <div class="type col-6-xs col-4-md col-12-lg">%s</div>
                                        <div class="action row col-12">
                                            <div class="col-6 ">
                                                <button class="btn btn-primary ">Filter</button>
                                            </div>
                                            <div class="col-6 ">
                                                <button class="btn btn-primary"><a href="%s">Clear</a></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>',
                                $titles,
                                esc_url( $action ),
                                $cat_subj, 
                                $cat_auth,
                                $cat_pubs,
                                $cat_lang,
                                esc_url( $action ),
                            );
    
            return  $result;
        }
    

        private function side_auth() {

            $refs = ( empty( $_GET['author'] ) ) ? null : absint( $_GET['author'] );
            $data = theme_termdata('published_author');
            $list = '';


            if ( count( $data ) <= 1 ) {
                return;
            }

    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<p class="field tx-small"><input type="radio" id="%s" name="author" value="%s" %s>%s</p>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] )
                            );
            }
    
            $render = sprintf('
                        <div class="box author dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Author</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
   

        private function side_lang() {
    
            $refs = ( empty( $_GET['language'] ) ) ? null : absint( $_GET['language'] );
            $data = theme_termdata('published_language');
            $list = '';


            if ( count( $data ) <= 1 ) {
                return;
            }
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<p class="field tx-small"><input type="radio" id="%s" name="language" value="%s" %s>%s</p>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] )
                            );
            }
    
            $render = sprintf('
                        <div class="box language dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Language</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    

        private function side_pubs() {
    
            $refs = ( empty( $_GET['publisher'] ) ) ? null : absint( $_GET['publisher'] );
            $data = theme_termdata('published_publisher');
            $list = '';

            if ( count( $data ) <= 1 ) {
                return;
            }
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<p class="field tx-small"><input type="radio" id="%s" name="publisher" value="%s" %s>%s</p>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] )
                            );
            }
    
            $render = sprintf('
                        <div class="box publisher dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Publisher</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }


        private function side_subj() {
    
            $refs = ( empty( $_GET['subject'] ) ) ? null : absint( $_GET['subject'] );
            $data = theme_termdata( 'published_subject' );
            $list = '';


            if ( count( $data ) <= 1 ) {
                return;
            }
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<p class="field tx-small"><input type="radio" id="%s" name="type" value="%s" %s>%s</p>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] ),
                            );
            }
    
            $render = sprintf('
                        <div class="box type dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Subject</h6>
                            <p>%s</p>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    }
}

