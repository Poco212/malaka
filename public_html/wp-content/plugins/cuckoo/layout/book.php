<?php


if ( ! class_exists( 'cukcoo_book_single' ) ) {

    class cukcoo_book_single{


        public function __construct() {
            $this->load();
        }
    

        private function load() {
            add_action( 'wp_head', array( $this, 'hook' ) );   
        }


        public function hook() {

            if ( ! is_singular( 'publisher-book' ) ) {
                return;
            }

            add_action('theme_post_overide', array(  $this, 'page') );
        }
    

        
    /*** LAYOUTS  */


        public function page() {

            $cover = $this->thum();
            $metas = $this->meta();
            $mores = $this->more();

            printf( '<article id="post-book" class="publisher book">
                        <div class="con">
                            <div class="row">
                                <div class="col-4-md">%s</div>
                                <div class="col-8-md">%s</div>
                            </div>
                            <div class="detail">%s</div>
                        </div>
                    </article>',
                    $cover,
                    $metas,
                    $mores
                );
        }


        private function thum() {
            $image = get_theme_thumbnail();
            return  $image;
        }


        private function meta() {
            
            /** METADATA */

            $title  = get_the_title();
            $price  = 'Rp. ' . get_post_meta( get_the_ID(), '_book_product_price_printed', true );
            $descs  = get_the_content();
            $order  = $this->wasp();



            if ( get_the_terms( get_the_ID(), 'published_author' ) !== false ) {

                $data = get_the_terms( get_the_ID(), 'published_author' );
                $author = join(', ', wp_list_pluck($data, 'name'));
            }
            else {
                
                $author = 'Unknown';
            }
            
    
            /** METADATA */
            $render = sprintf( '<div class="meta-main ml-5">
                                    <h1>%s</h1>
                                    <div class="detail row">
                                        <div class="col-6 mb-5">
                                            <div class="author"> 
                                                    <h5> Author</h5>
                                                    <p class=""> %s</p>
                                                </div>
                                            </div>
                                        <div class="col-6">
                                            <div class="price"> 
                                                <h5> Price</h5>
                                                <p class="tx-bold"> %s</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="description"> 
                                        <h5> Description</h5>
                                        <p class=""> %s</p>
                                    </div>
                                    <div class="order">%s</div>
                                </div>',
                                esc_html( $title ),
                                esc_html( $author ),
                                wp_kses_post( $price ),
                                wp_kses_post( $descs ),
                                $order,
                            );

            return $render;
        }


        private function wasp() {

            $cont  = get_option( 'brand_contact' );
            $waid  = ( ! empty( $cont['wa'] ) ) ? $cont['wa'] : '';
            $type  = str_replace( 'publisher-', '', get_post_type());
            $title = get_the_title();
            $text  = urlencode('Hai Ipmi Publisher, Saya ingin memesan '. esc_html( $type ) .' dengan judul '. esc_html( $title ) );
            $icon  = sprintf( '<a href="https://wa.me/62%s?text=%s" class="tombol_contact_us flex-a"><i class="lab la-whatsapp mr-2"></i>Order</a>',
                                $waid,
                                $text,
                            );
        
        
            if ( empty( $waid ) ) {
                return;
            }
        
            $render = sprintf( '<div class="whatssapp-order">%s</div>',
                            $icon,
                    );

            return $render;
        }


        private function more() {


            if ( get_the_terms( get_the_ID(), 'published_subject' ) !== false ) {

                $subject = get_the_terms( get_the_ID(), 'published_subject' )[0]->name;
            }
            else {

                $subject = 'Unknown';
            }


            if ( get_the_terms( get_the_ID(), 'published_publisher' ) !== false ) {

                $publisher = get_the_terms( get_the_ID(), 'published_publisher' )[0]->name;
            }
            else {

                $publisher = 'Unknown';
            }

            
            if ( get_the_terms( get_the_ID(), 'published_language' ) !== false ) {

                $langguage = get_the_terms( get_the_ID(), 'published_language' )[0]->name;
            }
            else {

                $langguage = 'Unknown';
            }


            if ( ! empty( get_post_meta( get_the_ID(), '_book_product_isbn', true ) ) ) {

                $isbn = get_post_meta( get_the_ID(), '_book_product_isbn', true );
            }
            else {

                $isbn = 'n/a';
            }


            if ( ! empty( get_post_meta( get_the_ID(), '_book_product_published', true ) ) ) {

                $published = get_post_meta( get_the_ID(), '_book_product_published', true );
            }
            else {

                $published = 'n/a';
            }


            if ( ! empty( get_post_meta( get_the_ID(), '_book_product_page', true ) ) ) {

                $page = get_post_meta( get_the_ID(), '_book_product_page', true ) . ' page';
            }
            else {

                $page = 'n/a';
            }


            if ( ! empty( get_post_meta( get_the_ID(), '_book_product_format', true ) ) ) {

                $format = get_post_meta( get_the_ID(), '_book_product_format', true );
            }
            else {

                $format = 'n/a';
            }


            if ( ! empty( get_post_meta( get_the_ID(), '_book_product_stocks', true ) ) ) {

                $stock = get_post_meta( get_the_ID(), '_book_product_stocks', true );
            }
            else {

                $stock = 'n/a';
            }


            if ( ! empty( get_post_meta( get_the_ID(), '_book_product_preceded', true ) ) ) {

                $preced = get_post_meta( get_the_ID(), '_book_product_preceded', true );
            }
            else {

                $preced = 'n/a';
            }

            if ( ! empty( get_post_meta( get_the_ID(), '_book_product_followed', true ) ) ) {

                $follow = get_post_meta( get_the_ID(), '_book_product_followed', true );
            }
            else {

                $follow = 'n/a';
            }

  
            $render = sprintf( '<div class="detail">
                                    <h4 class="mb-5 pb-2">Items Detail</h4>
                                    <div class="row mt-5">
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> ISBN </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Subject </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Publisher </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Langguage </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Published </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Page </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Format </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Stock </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg"> 
                                            <div class="item"> 
                                                <h6 class=""> Preceded </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-6-xs col-4-md col-3-lg">
                                            <div class="item"> 
                                                <h6 class=""> Followed </h6>
                                                <p class="">%s</p>
                                            </div>
                                        </div>
                                    </div
                                </div>',
                                esc_html( $isbn ),
                                esc_html( $subject ),
                                esc_html( $publisher ),
                                esc_html( $langguage ),
                                esc_html( $published ),
                                esc_html( $page ),
                                esc_html( $format ),
                                esc_html( $stock ),
                                esc_html( $preced ),
                                esc_html( $follow ),
                            );

            return $render;
        }
    }
}