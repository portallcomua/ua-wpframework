<?php
/**
 * WooCommerce page template.
 *
 * The WooCommerce integration module supplies the content wrappers through
 * the standard WooCommerce hooks, preserving extension compatibility.
 *
 * @package UA_Framework
 */

get_header();
woocommerce_content();
get_footer();
