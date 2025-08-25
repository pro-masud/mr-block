<?php
/**
 * Plugin Name: Mr Blocks
 * Description: Custom Gutenberg blocks for WordPress.
 * Version: 1.0.0
 * Author: Masud Rana
 * Author URI: https://masudrana.com
 * License: GPL2+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: mr-blocks 
 * 
 * */ 

if( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

require_once __DIR__ . '/vendor/autoload.php';

class MR_Blocks{
    public function __construct(){
        add_action( 'init', array( $this, 'mr_blocks_register_block' ) );
    }

    public function mr_blocks_register_block(){
        new \Promasud\MrBlocks\RegisterBlock();
    }
}

new MR_Blocks();