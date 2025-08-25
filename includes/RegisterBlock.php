<?php 
namespace Promasud\MrBlocks;

class RegisterBlock {
    public function __construct() {
        add_action( 'init', [ $this, 'register_blocks' ] );
    }

    public function register_blocks() {
        $path_url = register_block_type( __DIR__ . '/blocks/build' );

        error_log( $path_url );
        error_log( "this is a error" );
    }
}