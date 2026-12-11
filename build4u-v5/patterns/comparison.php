<?php
/**
 * Title: Comparison — typical vs Build4U
 * Slug: build4u/comparison
 * Categories: build4u
 * Description: Two-column comparison of a plugin-heavy setup and a purpose-built one.
 * Keywords: comparison, table, plugins
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section","layout":{"type":"constrained"}} -->
<section class="wp-block-group section">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Typical setup vs Build4U setup.</h2>
	<!-- /wp:heading -->

	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group card">
				<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Typical setup</h3><!-- /wp:heading -->
				<!-- wp:list -->
				<ul class="wp-block-list">
					<li>17 plugins, 3 features used</li>
					<li>Page-builder licence forever</li>
					<li>WooCommerce for one payment button</li>
					<li>Third-party CRM form at conversion</li>
					<li>Unwatched updates</li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group card">
				<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Build4U setup</h3><!-- /wp:heading -->
				<!-- wp:list -->
				<ul class="wp-block-list">
					<li>One lean module, only what is in scope</li>
					<li>Custom theme, no licence</li>
					<li>Direct gateway integration</li>
					<li>Site-styled forms posting to the CRM API</li>
					<li>Maintained stack with monitoring</li>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
