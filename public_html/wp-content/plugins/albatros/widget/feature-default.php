<?php 

class albatros_event_feature_default_widget extends WP_Widget {
/**
 * To create the example widget all four methods will be 
* nested inside this single instance of the WP_Widget class.
**/

	public function __construct() {

		$widget = array( 
			'classname'   => 'event_feature_default',
			'description' => 'Display Upcoming Event',
		);

		parent::__construct( 'event_feature_default', 'Event - Upcoming Default', $widget );
	}



	public function widget( $args, $instance ) {

	
		printf( '%s%s%s', $args['before_widget'], $this->main(), $args['after_widget'] );
	}


	private function main() {

		$args = array( 
			'numberposts' => -1, 
			'post_type'   => 'event',
			'orderby'     => 'meta_value_num',
			'meta_key'    => 'event_sorts',
			'order'      => 'DESC',
			'meta_query'  => array(
				array(
					'key'     => 'event_dates',
					'value'   => date('d'),
					'compare' => '=>',
				)
			),
		);
		$recent = get_posts( $args );
		$postid = absint( $recent[0]->ID );
		$descrb = substr( get_post_meta( $postid, 'event_descr', true ), 0, 256 );
		$dateid = new DateTime( get_post_meta( $postid, 'event_start', true ) ) ;
		$evntyp = get_the_terms( $postid, 'event_type' )[0]->name ;
		$thumbs = get_the_post_thumbnail( $postid );
		$archiv = get_home_url() . '/event';

 		$render = sprintf(  '<div class="con event-feature inline">
								<div class="row">
									<div class="col-4-lg">
										<h4><span><a class="tx-bold tx-upr" href="%s">All Event </a></span> | <span>Next Events <i class="ml-1 tx-small ti-arrow-right"></i></span> </h4>
										<h4 class="mb-5"></h4>
										<div class="thumbs" data-aos="fade-left">%s</div>
									</div>
									<div class="col-8-lg">
										<h2 class="tx-bold mb-5" data-aos="fade-left"><a href="%s">%s</a></h2>
										<p>%s</p>
										<div class="testimonial mt-4">
											<div class="row meta mt-3">
												<div class="col"><div class="tx-bold">Date</div><div>%s</div></div>
												<div class="col"><div class="tx-bold">Type</div><div>%s</div></div>
												<div class="col"><div class="tx-bold">Participate</div><a href="%s">Event Detail <i class="ti-arrow-right"></i></a></div>
											</ul>
										</div>
									</div>
								</div>
							</div>',
							esc_url( $archiv ),
							$thumbs,
							esc_url(  $recent[0]->guid ),
							esc_html( $recent[0]->post_title ),
							esc_html( $descrb ),
							$dateid->format( 'l, M d/Y ' ),
							esc_html( $evntyp ),
							esc_url(  $recent[0]->guid ),
						);
		wp_reset_postdata();
		return $render;
	}
}
