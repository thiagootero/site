<?php
/**
 * Template for displaying default template Accordion element.
 *
 * This template can be overridden by copying it to yourtheme/builderpress/accordion/accordion.php.
 *
 * @author      ThimPress
 * @package     Thim_Builder/Templates
 * @version     1.0.0
 * @author      Thimpress, leehld
 */

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit;
?>

<div class="thim-search-box">
    <div class="toggle-form"><i class="las la-search"></i></div>
    <div class="form-search-wrapper">
        <div class="background-toggle"></div>
        <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="search" class="search-field" placeholder="<?php echo esc_attr__( 'Search...', 'charitywp' ) ?>"
                   value="<?php echo get_search_query() ?>" name="s" autofocus/>
            <button type="submit"><i class="las la-search"></i></button>
        </form>
    </div>
</div>