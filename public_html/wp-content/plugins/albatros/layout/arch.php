<?php


if ( ! class_exists( 'albatros_arch_layout' ) ) {

    
    class albatros_arch_layout{


        private $type;


        public function __construct() {
            $this->load();
        }


        private function load() {
            add_action( 'wp_head', array( $this, 'hook' ) );   
        }


        public function hook() {

            if (  is_post_type_archive( 'website-event' ) ) {

                $this->type = get_queried_object()->name;
                add_action('theme_arch_override', array(  $this, 'page') );
            }
        }
    
    
    
        /***  GETVAR */
    
    
        private function data_date() {
    
            // validate value
            if ( isset( $_GET['date'] ) && ( strlen( $_GET['date'] ) < 7 || strlen( $_GET['date'] ) > 7 ) ) {
                $main_url = get_home_url() .'/event';
                wp_safe_redirect( $main_url );
            }
    
            // extracts value
            if ( isset( $_GET['date'] ) && strlen( $_GET['date'] ) === 7 ) {
                $values = preg_replace("([^0-9-])", '', $_GET['date']);
            } 
            else {
                $values = current_time('Y-m');
            }
    
            return $values;
        }
    
    
        private function data_sort() {
    
            $data =  array(
                'key'     => 'event_sorts',
                'value'   => $this->data_date(),
                'compare' => 'IN',
            );
    
            return $data;
        }
    
    
        private function data_fees() {
           
            // validate value
            if ( ! isset( $_GET['fee']  ) ) {
                return null;
            }
    
            $value = $_GET['fee'];
    
    
            if ( isset( $value ) && ! absint( $value ) ) {
                return null;
            }
    
            if ( $value === '1' ) {
    
                $data = array(
                    'key'      => '_event_website_admission',
                    'value'    => array( null , 0 ),
                    'compare'  => 'IN',
                );
    
            } else if ( $value === '2' ) {
    
                $data = array(
                    'key'      => '_event_website_admission',
                    'value'    => 0,
                    'compare'  => '>',
                );
            }
            else {
                return null;
            }
           
            return $data;
        }
    
        
        private function data_orgz() {
    
           
            // validate value
            if ( ! isset( $_GET['organizer']  ) ) {
                return null;
            }
    
            $value = $_GET['organizer'];
    
    
            if ( isset( $value ) && ! absint( $value ) ) {
                return null;
            }
    
    
            $data = array(
                'taxonomy' => 'event_organizer',
                'field'    => 'term_id',
                'terms'    => 100
            );
            return $data;
        }
    
    
        private function data_venu() {
    
    
            // validate value
            if ( ! isset( $_GET['venue'] ) ) {
                return null;
            }
    
            $value = $_GET['venue'];
    
            if ( isset( $value ) && ! absint( $value ) ) {
                return null;
            }
    
            $data = array(
                'taxonomy' => 'event_venue',
                'field'    => 'term_id',
                'terms'    => $value
            );
    
            return $data;
        }
    
    
        private function data_cats() {
    
    
            // validate value
            if ( ! isset( $_GET['category'] ) ) {
                return null;
            }
    
            $value = $_GET['category'];
    
            if ( isset( $value ) && ! absint( $value ) ) {
                return null;
            }
    
    
            $data = array(
                'taxonomy' => 'event_category',
                'field'    => 'term_id',
                'terms'    => $value
            );
    
            return $data;
        }
    
    
        private function data_type() {
    
    
            // validate value
            if ( ! isset(  $_GET['type'] ) ) {
                return null;
            }
    
            $value = $_GET['type'];
    
            if ( isset( $value ) && ! absint( $value  ) ) {
                return null;
            }
    
    
            $data = array(
                'taxonomy' => 'event_type',
                'field'    => 'term_id',
                'terms'    => $value
            );
    
            return $data;
        }
    
    
        private function data_scop() {
            
    
            // validate value
            if ( ! isset( $_GET['scope'] ) ) {
                return null;
            }
    
            $value = $_GET['scope'];
    
            if ( isset( $value ) && ! absint( $value  ) ) {
                return null;
            }
    
            $data = array(
                'taxonomy' => 'event_scope',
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

   
            printf('<div id="event-archive" class="event archive">
                        <main class="con">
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
            $result = sprintf('<div class="head my-5"><h1 class="archive-title">Event Calendar</h1></div>');
            return  $result;
        }
    
    
    
    /***  CONTENT */
    
    
        private function main() {
    
            $main_views = $this->main_views();
    
            $render = sprintf(  '<div class="box">
                                    <div class="views">%s</div>
                                </div>',
                                $main_views,
                            );
    
            return $render;
        }
    
    
        private function main_views() {

            $page = ( get_query_var( 'page' ) ) ? get_query_var( 'page' ) : 1;
            $view  = '';
            $data = new WP_Query( 
                array(
                    'post_type'  => 'website-event',
                    'order'      => 'ASC',
                    'meta_query' => array(
                        'relation' => 'AND',
                        $this->data_fees(),
                    ),
                    'tax_query' => array(
                        'relation' => 'AND',
                        $this->data_orgz(),
                        $this->data_venu(),
                        $this->data_cats(),
                        $this->data_type(),
                        $this->data_scop(),
                    ),
                    'posts_per_page' => get_option('posts_per_page'),
                    'paged'          =>  $page,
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
    
            $getfee =  get_post_meta( get_the_ID(), '_event_website_admission', true );
            $getzom =  get_post_meta( get_the_ID(), '_event_website_zoom', true );
            $getytb =  get_post_meta( get_the_ID(), '_event_website_youtube', true );
            $getven =  get_the_terms( get_the_ID(), 'event_venue')[0]->name;
            $getopn =  get_post_meta( get_the_ID(), '_event_website_start', true );

            $link   = esc_url( get_the_permalink() );
            $date   = new DateTime(  $getopn );
            $admfee = ( empty( $getfee ) || $getfee  === null ) ? 'Free' : 'Rp.'. $getfee;
            $venues = ( empty( $getven ) || $getven === null )  ? 'Not Described' : $getven;
            $online = ( empty( $getzom ) || empty(  $getzom ) ) ? 'Not Available' : 'Available';
    
    
            $render = sprintf( '<div class="item bt mb-5">
                                    <div class="row reverse-sm">
                                        <div class="col-12 col-8-md">
                                            <a href="%s">
                                                <h6 class="date"><span class="">%s</span> | %s, %s</h6>
                                                <h2 class="name my-4 tx-small tx-bold">%s</h2>
                                            </a>
                                            <div class="row info mt-3">
                                                <div class="fees col-4">
                                                    <label class="head tx-small tx-bold">Fees</label>
                                                    <p class="main tx-small">%s</p>
                                                </div>
                                                <div class="venue col-4">
                                                    <label class="head tx-small tx-bold">Venue</label>
                                                    <p class="main tx-small">%s</p>
                                                </div>
                                                <div class="online col-4">
                                                    <label class="head tx-small tx-bold">Online</label>
                                                    <p class="main tx-small">%s</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="hide-xs col-4-md"><a href="%s" class="shadow-1">%s</a></div>
                                    </div>
                                </div>', 
                                $link,
                                $date->format('d/m - Y'),
                                $date->format('l'),
                                $date->format('H:i a'),
                                esc_html( get_the_title() ),
                                esc_html( $admfee ),
                                esc_html( $venues ),
                                esc_html( $online ),
                                $link,
                                get_the_post_thumbnail( get_the_ID() ),
                            );

            return $render;
        }
    
    
        private function main_empty() {
    
            $render = sprintf( '<h1>%s</h1>', 'No Event' );
            return $render;
        }
    
    
    
    /***  SIDEBAR */
    
    
        private function side() {
    
            $sluger = str_plural( str_replace( 'website-', '', $this->type ) );
            $event_page = get_home_url() .'/'.  $sluger;
            $event_date = $this->side_date();
            $event_fees = $this->side_fees();
            $event_type = $this->side_type();
            $event_cats = $this->side_cats();
            $event_orgz = $this->side_orgz();
            $event_scop = $this->side_scop();
            $event_venu = $this->side_venu();
    
            $result = sprintf(  '<h5 class="sub-head tx-bold open-nav" data-target="side-filter">Filter Event</h5>
                                <form id="side-filter" class="mobile-open hide xs sm md"  method="get" action="%s">
                                    <div class="filter row" >
                                        <div class="date col-12 mb-3">%s</div>
                                        <div class="type col-6-xs col-4-md col-12-lg mb-3">%s</div>
                                        <div class="scop col-6-xs col-4-md col-12-lg mb-3">%s</div>
                                        <div class="fees col-6-xs col-4-md col-12-lg mb-3">%s</div>
                                        <div class="venu col-6-xs col-4-md col-12-lg mb-3">%s</div>
                                        <div class="orgz col-6-xs col-4-md col-12-lg mb-3">%s</div>
                                        <div class="cats col-6-xs col-4-md col-12-lg mb-3">%s</div>
                                        <div class="action row col-12 mt-3">
                                            <div class="col-6 ">
                                                <button class="btn btn-primary ">Filter</button>
                                            </div>
                                            <div class="col-6 ">
                                                <button class="btn btn-primary clear"><a href="%s">Clear</a></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>',
                                $event_page,
                                $event_date, 
                                $event_type,
                                $event_scop,
                                $event_fees,
                                $event_venu,
                                $event_orgz,
                                $event_cats,
                                esc_url( $event_page ),
                            );
    
            return  $result;
        }
    
    
        private function side_date() {
    
            $date = sprintf('<input type="month" id="date" name="date" value="%s">', $this->data_date() ); 
    
            $render = sprintf('
                <div class="box date my-2">
                    <h6 class="mb-3 tx-bold">By Date</h6>
                    <div>%s</div>
                </div>',
                $date,
            );
    
            return $render;
        }
    
    
        private function side_fees() {
            $refs = ( empty( $_GET['fee'] ) ) ? null : absint( $_GET['fee'] );
            $data = array( 1 => 'Free', 2 => 'Paid' );
            $list = '';
    
            foreach( $data as $key => $type ) {
    
                $list .= sprintf('<div class="field tx-small"><input type="radio" id="%s" name="fee" value="%s" %s>%s</div>', 
                                esc_html( $key ),
                                esc_attr( $key ),
                                checked ( $key, $refs, false ),
                                esc_html( $type )
                            );
            }
    
            $render = sprintf('
                        <div class="box admission dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Price</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    
    
        private function side_type() {
    
            $refs = ( empty( $_GET['type'] ) ) ? null : absint( $_GET['type'] );
            $data = theme_termdata('event_type');
            $list = '';
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<div class="field tx-small"><input type="radio" id="%s" name="type" value="%s" %s>%s</div>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] ),
                            );
            }
    
            $render = sprintf('
                        <div class="box type dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Type</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    
    
        private function side_orgz() {
            $refs = ( empty( $_GET['organizer'] ) ) ? null : absint( $_GET['organizer'] );
            $data = theme_termdata('event_organizer');
            $list = '';
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<div class="field tx-small"><input type="radio" id="%s" name="organizer" value="%s" %s>%s</div>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] )
                            );
            }
    
            $render = sprintf('
                        <div class="box organizer dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Organizer</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    
    
        private function side_scop() {
    
            $refs = ( empty( $_GET['scope'] ) ) ? null : absint( $_GET['scope'] );
            $data = theme_termdata('event_scope');
            $list = '';
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<div class="field tx-small"><input type="radio" id="%s" name="scope" value="%s" %s>%s</div>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] )
                            );
            }
    
            $render = sprintf('
                        <div class="box scope dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Scope</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    
    
        private function side_cats() {
    
            $refs = ( empty( $_GET['category'] ) ) ? null : absint( $_GET['category'] );
            $data = theme_termdata('event_category');
            $list = '';
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<div class="field tx-small"><input type="radio" id="%s" name="category" value="%s" %s>%s</div>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] )
                            );
            }
    
            $render = sprintf('
                        <div class="box category dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Category</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    
        
        private function side_venu() {
    
            $refs = ( empty( $_GET['venue'] ) ) ? null : absint( $_GET['venue'] );
            $data = theme_termdata('event_venue');
            $list = '';
    
            foreach( $data as $menu ) {
    
                $list .= sprintf('<div class="field tx-small"><input type="radio" id="%s" name="venue" value="%s" %s>%s</div>', 
                                esc_html( $menu['slug'] ),
                                esc_html( $menu['term_id'] ),
                                checked ( $menu['term_id'], $refs, false ),
                                esc_html( $menu['name'] )
                            );
            }
    
            $render = sprintf('
                        <div class="box venue dropdown my-2">
                            <h6 class="mb-3 tx-bold">By Venue</h6>
                            <div>%s</div>
                        </div>',
                        $list,
                    );
            
            return $render;
        }
    }
}