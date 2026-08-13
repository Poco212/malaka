<?php

function albatros_register_widget() { 

    register_widget( 'albatros_event_feature_default_widget' );

}
add_action( 'widgets_init', 'albatros_register_widget' );