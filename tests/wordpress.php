<?php
$widget = new MKS_Ads_Widget();
$widget->_set( 3 );
$args = array( 'before_widget' => '<section>', 'after_widget' => '</section>', 'before_title' => '<h2>', 'after_title' => '</h2>' );
$settings = array(
    'title' => 'Local promotions',
    'num_per_view' => '',
    'ads' => array(
        array( 'img' => 'https://example.test/first.png', 'link' => 'https://example.test/first' ),
        array( 'img' => 'https://example.test/second.png', 'link' => 'https://example.test/second' ),
    ),
);
ob_start();
$widget->widget( $args, $settings );
$html = ob_get_clean();
if ( ! str_contains( $html, 'first.png' ) || str_contains( $html, 'second.png' ) || ! str_contains( $html, 'Local promotions' ) ) throw new RuntimeException( 'A saved widget with an empty count must show its first ad.' );
$settings['num_per_view'] = 2;
ob_start();
$widget->widget( $args, $settings );
$html = ob_get_clean();
if ( ! str_contains( $html, 'first.png' ) || ! str_contains( $html, 'second.png' ) ) throw new RuntimeException( 'A two-ad widget did not show both ads.' );
echo "PASS widget rendering and configured ad count\n";
