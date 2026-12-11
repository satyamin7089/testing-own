<?php
/**
 * Title: Split — sticky short column
 * Slug: build4u/split-sticky
 * Categories: build4u
 * Description: Two-column section; the shorter column stays pinned while the taller one scrolls.
 * Keywords: split, columns, sticky
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section","layout":{"type":"wide"}} -->
<section class="wp-block-group section">
	<!-- wp:columns {"className":"split"} -->
	<div class="wp-block-columns split">
		<!-- wp:column {"width":"42%","className":"split__col"} -->
		<div class="wp-block-column split__col" style="flex-basis:42%">
			<!-- wp:heading -->
			<h2 class="wp-block-heading">A heading that states the argument.</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p>Short supporting copy. This column stays in place while the longer one scrolls, on screens above 960px.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"58%","className":"split__col"} -->
		<div class="wp-block-column split__col" style="flex-basis:58%">
			<!-- wp:list -->
			<ul class="wp-block-list">
				<li><strong>First point.</strong> Supporting detail that takes a sentence or two.</li>
				<li><strong>Second point.</strong> Supporting detail that takes a sentence or two.</li>
				<li><strong>Third point.</strong> Supporting detail that takes a sentence or two.</li>
				<li><strong>Fourth point.</strong> Supporting detail that takes a sentence or two.</li>
				<li><strong>Fifth point.</strong> Supporting detail that takes a sentence or two.</li>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
