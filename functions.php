<?php 

$themename= 'minimedus';
// This theme uses wp_nav_menu() in two location.  
register_nav_menus( array(  
  'primary' => __( 'Main Menu', $themename ),  
  'secondary' => __( 'Top Menu', $themename ),  
) );
 ?>