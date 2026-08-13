<?php


if ( ! trait_exists( 'rozard_themes_package' ) ) {

    trait rozard_themes_package{

        public function rozard_pagination( $data  ) {
    
            $total = $data->max_num_pages;
            $render = '';
    
            if ($total > 1){
                $paged = max(1, get_query_var('paged'));
                $paginate = paginate_links(array(
                    'current' => $paged,
                    'total'   => $total,
                    'prev_text'    => __('« prev'),
                    'next_text'    => __('next »'),
                ));
    
                $render = sprintf('<div class="paginate py-5 my-5">%s</div>',
                                $paginate,
                            );
            }
    
            return $render;
        }
    
    
        public function rozard_term_data( $taxonomy_slug ) {
    
            $terms = get_terms( $taxonomy_slug, array( 'hide_empty' => true, ) ) ;
            $final = array();
    
            if ( !empty($terms) ) {
                foreach( $terms as $category ) {
                    if( $category->parent == 0 ) {
                        $final[$category->term_id] = get_object_vars( $category );
                        foreach( $terms as $subcategory ) {
                            if ( $subcategory->parent == $category->term_id ) {
                                if ( $subcategory->parent == $category->term_id ) {
                                    $final[$subcategory->term_id] = get_object_vars( $subcategory );
                                }
                            }
                        }
                    }
                }
            }
    
            return $final;
        }
    
        public function rozard_read_time( $content = '', $words_per_minute = 300, $with_gutenberg = false ) {
    
            // In case if content is build with gutenberg parse blocks
            if ( $with_gutenberg ) {
    
                $blocks = parse_blocks( $content );
                $contentHtml = '';
    
                foreach ( $blocks as $block ) {
                    $contentHtml .= render_block( $block );
                }
    
                $content = $contentHtml;
            }
                    
            // Remove HTML tags from string
            $content = wp_strip_all_tags( $content );
                    
    
            // When content is empty return 0
            if ( !$content ) {
                return 0;
            }
                    
            // Count words containing string
            $words_count = str_word_count( $content );
                    
            // Calculate time for read all words and round
            $minutes = ceil( $words_count / $words_per_minute );
                    
            return $minutes;
        }
    }
}


