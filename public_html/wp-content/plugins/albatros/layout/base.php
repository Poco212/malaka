<?php


if ( ! class_exists( 'albatros_base_single' ) ) {

    class albatros_base_single{


        public function __construct() {
            $this->load();
        }


        private function load() {
            add_action( 'wp_head', array( $this, 'hook' ) );   
        }


        public function hook() {

            if ( ! is_singular( 'website-event' ) ) {
                return;
            }

            add_action('theme_post_overide', array(  $this, 'page') );
        }
    


    /*** LAYOUTS  */


        public function page() {

            $head = $this->head();
            $main = $this->main();
            $link = get_home_url() . '/event';


            printf('<article id="event-single" class="my-5 pb-5 con">
                        <div class="con mx-auto">
                            <div class="head">%s</div>
                            <div class="main">%s</div>
                            <button class="btn btn-primary mx-auto mt-5"><a href="%s"> Back To Calendar </a></button>
                        </div>
                    </article>', 
                    $head,
                    $main,
                    $link
                );
        }


        private function head() {

            $title = get_the_title();
            $thumb = get_theme_thumbnail();

            if ( ! empty( get_post_meta( get_the_ID(), '_event_website_leed', true ) ) ) {

                $descr = sprintf('<div class="my-5">
                                    <h4 class="head tx-bold mb-3">Overview</h4>
                                    <p>%s</p>
                                </div>',
                                esc_html( get_post_meta( get_the_ID(), '_event_website_leed', true ) ),
                            );
            }
            else {
                
                $descr = '';
            }

            $render = sprintf( '<header class="general pb-2">
                                    <h1 class="my-5">%s</h1>
                                    <div class="banner">%s</div>
                                    <div class="leed">%s</div>
                                </header>',
                                esc_html( $title ),
                                $thumb, 
                                $descr,
                            );

            return  $render;
        }


        private function main() {
         
            $details = $this->tab_main();
            $rundown = $this->tab_rund();
            $regists = $this->tab_regs();

         
            $render = sprintf( '<div class="event-detail">
                                    <div class="tabs full pb-1">
                                        <div class="action tx-bold active" data-target="event-main-tab">General</div>
                                        <div class="action tx-bold" data-target="event-rund-tab">Rundown</div>
                                        <div class="action tx-bold" data-target="event-regs-tab">Registration</div>
                                    </div>
                                    <div class="tabs">%s%s%s</div>
                                </div>',
                                $details,
                                $rundown,
                                $regists,
                            );
            return $render;
        }


        private function tab_main() {

            $time =  $this->time();
            $venu =  $this->venu();
            $mids =  $this->mids();
            $link =  $this->link();


            $render = sprintf( '<div id="event-main-tab" class="content pt-4 active">%s%s%s%s</div>',
                                $time,
                                $venu,
                                $mids,
                                $link,
                            );

            return $render;
        }


        private function tab_rund() {
            

            $rund_data = apply_filters( 'the_content', get_the_content() );


            if ( empty( $rund_data ) || $rund_data === null ) {
                $rundown = 'Rundown Not Available';
            }
            else {
                $rundown = $rund_data;
            }


            $render = sprintf( '<div id="event-rund-tab" class="content pt-4"><div class="my-4">%s</div></div>',
                                $rundown,
                            );

            return $render;
        }


        private function tab_regs() {


            $gform = get_post_meta( get_the_ID(), '_event_website_gform', true );

            if ( empty(  $gform ) ||  $gform === null ) {

                $render = sprintf( '<div  id="event-regs-tab" class="content no-reg-form pt-4">Online Registration It\'s Not Available</div>' );
            }
            else {
                $render = sprintf( '<div  id="event-regs-tab" class="content pt-4"><iframe src="%s" width="auto" class="my-4" height="947" frameborder="0" marginheight="0" marginwidth="0">Loading…</iframe></div>',
                                    $gform,
                                );
            }

            return $render;
        }



    /*** COMPONENTS */


        private function desc( $data ) {

            $banner =  get_the_post_thumbnail( get_the_ID() );

            if ( empty( $banner ) && ! empty( $data['event_descr'] ) ) {

                $renders = sprintf( '<div class="texts col-xl-6"><h4 class="head tx-bold mb-4">Overview</h4>%s</div>',
                                    esc_html( $data['event_descr'] ),
                                );

            } else if ( ! empty( $banner ) && ! empty( $data['event_descr'] )  ) {

                $renders = sprintf( '<div class="row">
                                        <div class="thumb col-xl-6">%s</div>
                                        <div class="texts col-xl-6">
                                            <h4 class="head tx-bold mb-4">Overview</h4>
                                            %s
                                        </div>
                                    </div>',
                                    $banner,
                                    esc_html( $data['event_descr'] ),
                                );
            } else {

                $renders = 'Information Not Available';
            }


            $result = sprintf( '<div class="desc mb-4">%s</div>', $renders );
            return  $result;
        }


        private function time() {


            $opens = get_post_meta( get_the_ID(), '_event_website_start', true );
            $close = get_post_meta( get_the_ID(), '_event_website_close', true );
            $stime = new DateTime( $opens ) ;
            $ctime = new DateTime( $close ) ;



            $start = sprintf( '<div class="start col-6"><div class="title tx-bold">Start</div><div class="day">%s</div><div class="time">%s</div></div>',
                            $stime->format('l , d-m-Y '),
                            $stime->format('H:i A'),
                        );


            $close = sprintf( '<div class="ended col-6"><div class="title tx-bold">End</div><div class="day">%s</div><div class="time">%s</div></div>',
                            $ctime->format('l , d-m-Y '),
                            $ctime->format('H:i A'),
                        );


            $result = sprintf( '<div class="time py-3"><div class="head tx-bold">Date</div><div class="main row">%s%s</div></div>',
                            $start,
                            $close,
                        ); 


            return $result;
        }


        private function mids() {

            $fees = $this->fees();
            $orgn = $this->orgn();
            $scop = $this->scop();
            $call = $this->call();


            $render = sprintf( '<div class="group py-4 bt row">%s%s%s%s</div>',
                                $fees,
                                $orgn,
                                $scop,
                                $call,
                            );

            return $render;

        }


        private function fees() {


            $fees = get_post_meta( get_the_ID(), '_event_website_admission', true );


            if ( empty( $fees ) || $fees === null ) {
                $fees = 'Free';
            }


            $result = sprintf( '<div class="admision col"><div class="head tx-bold">Admission Fee</div><div class="main">%s</div></div>',
                            $fees,
                    ); 


            return $result;
        }


        private function venu() {

            $venues =  get_the_terms( get_the_ID(), 'event_venue')[0]->name;


            $result = sprintf( '<div class="venue py-4 bt "><div class="head tx-bold">Venue</div><div class="main">%s</div></div>',
                                $venues,
                            ); 

            return $result;
        }


        private function orgn() {


            if ( get_the_terms( get_the_ID(), 'event_organize' ) !== false ) {

                $organize = get_the_terms( get_the_ID(), 'event_organizer' )[0]->name;
            }
            else {

                $organize = 'Unknown';
            }


            $result = sprintf( '<div class="organize col"><div class="head tx-bold">Organizer</div><div class="main">%s</div></div>',
                                $organize,
                            ); 


            return $result;
        }


        private function scop() {


            if ( get_the_terms( get_the_ID(), 'event_scope' ) !== false ) {

                $scope = get_the_terms( get_the_ID(), 'event_scope' )[0]->name;
            }
            else {

                $scope = 'Unknown';
            }

            $result = sprintf( '<div class="scope col"><div class="head tx-bold">Scope</div><div class="main">%s</div></div>',
                                $scope,
                            ); 
      
            return $result;
        }


        private function call() {

            $mail = get_post_meta( get_the_ID(), '_event_website_email', true );

            if ( ! empty(  $mail ) ) {

                $result = sprintf( '<div class="contact col"><div class="head tx-bold">Contact</div><div class="main">%s</div></div>',
                                    $mail,
                                ); 
            }
            else {

                $result = null;
            } 

            return $result;
        }


        private function link() {


            $ytub_data = get_post_meta( get_the_ID(), '_event_website_youtube', true );
            $zoom_data = get_post_meta( get_the_ID(), '_event_website_zoom', true );
            $jits_data = get_post_meta( get_the_ID(), '_event_website_jitsi', true );


            if ( ! empty( $zoom_data )  ) {

                $zoom = sprintf( '<div class="zoom col-6"><div class="title">Zoom</div><div class="link">%s</div></div>',
                                    $zoom_data,
                            );
            }
            else {

                $zoom = '';
            }


            if ( ! empty( $ytub_data )  ) {

                $ytub = sprintf( '<div class="ytub col-6"><div class="title">Youtube</div><div class="link">%s</div></div>',
                                    $ytub_data,
                                );
            } else {

                $ytub = '';
            }

          
            if ( ! empty( $zoom_data ) || ! empty( $zoom_data )  ) {

                $result = sprintf( '<div class="link py-3 bt"><div class="head tx-bold">Available At</div><div class="main row">%s%s</div></div>',
                                    $zoom,
                                    $ytub,
                                ); 
                
            } else {

                $result = '';
            }

            return $result;
        } 
    }
}