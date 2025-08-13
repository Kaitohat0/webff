<?php
    $app = new app;
    $base = $app->base();
    if( $base == '' ){
        $app->view('home');
    }
?>