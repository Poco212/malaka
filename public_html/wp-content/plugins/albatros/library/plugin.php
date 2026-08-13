<?php


trait albatros_function{

    function get_event_data( $keys ) {

        $meta = array();

        // extract terms
        $tax_orgnz = get_the_terms( $keys, 'event_organizer' );
        $tax_scope = get_the_terms( $keys, 'event_scope' );
        $tax_categ = get_the_terms( $keys, 'event_category' );
        $tax_types = get_the_terms( $keys, 'event_type' );
        $tax_venue = get_the_terms( $keys, 'event_venue');

        // compose sdata
        $meta['event_title'] = get_the_title();
        $meta['event_orgnz'] = $tax_orgnz[0]->name;
        $meta['event_scope'] = $tax_scope[0]->name;
        $meta['event_cats' ] = $tax_categ[0]->name;
        $meta['event_types'] = $tax_types[0]->name;
        $meta['event_venue'] = $tax_venue[0]->name;
        $meta['event_descr'] = get_post_meta( $keys, 'event_descr', true );
        $meta['event_start'] = get_post_meta( $keys, 'event_start', true );
        $meta['event_dates'] = get_post_meta( $keys, 'event_dates', true );
        $meta['event_sorts'] = get_post_meta( $keys, 'event_sorts', true );
        $meta['event_close'] = get_post_meta( $keys, 'event_close', true );
        $meta['event_costs'] = get_post_meta( $keys, 'event_costs', true );
        $meta['event_calls'] = get_post_meta( $keys, 'event_calls', true );
        $meta['event_zooms'] = get_post_meta( $keys, 'event_zooms', true );
        $meta['event_ytube'] = get_post_meta( $keys, 'event_ytube', true );
        $meta['event_gform'] = get_post_meta( $keys, 'event_gform', true );
        $meta['event_sched'] = get_post_meta( $keys, 'event_sched', true );

        return $meta;
    }
}
