<?php
/**
 * Search form.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="b4u-search-field"><?php esc_html_e( 'Search this site', 'build4u' ); ?></label>
	<input type="search" id="b4u-search-field" class="search-form__input" placeholder="<?php esc_attr_e( 'Search services, notes, answers…', 'build4u' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="btn btn--primary"><?php echo b4u_icon( 'search', 'btn__icon' ); ?><span class="btn__label"><?php esc_html_e( 'Search', 'build4u' ); ?></span></button>
</form>
