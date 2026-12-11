/**
 * Ecosystem node map: selecting a node reveals what it does, what it sends to
 * the shared lead record and which other services it touches.
 * Buttons + aria-selected, no canvas, no external library.
 */

export function initEcosystem() {
	const map = document.querySelector( '[data-ecosystem]' );
	if ( ! map ) return;

	const nodes = Array.from( map.querySelectorAll( '[data-node]' ) );
	const panels = Array.from( map.querySelectorAll( '[data-node-panel]' ) );
	if ( ! nodes.length ) return;

	const select = ( key, focus = false ) => {
		nodes.forEach( ( node ) => {
			const active = node.dataset.node === key;
			node.classList.toggle( 'is-active', active );
			node.setAttribute( 'aria-selected', active ? 'true' : 'false' );
			node.tabIndex = active ? 0 : -1;
			if ( active && focus ) node.focus();
		} );

		panels.forEach( ( panel ) => {
			const active = panel.dataset.nodePanel === key;
			panel.hidden = ! active;
			panel.classList.toggle( 'is-active', active );
		} );
	};

	nodes.forEach( ( node, index ) => {
		node.addEventListener( 'click', () => select( node.dataset.node ) );
		node.addEventListener( 'pointerenter', ( event ) => {
			if ( event.pointerType === 'mouse' ) select( node.dataset.node );
		} );
		node.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'ArrowRight' || event.key === 'ArrowDown' ) {
				event.preventDefault();
				select( nodes[ ( index + 1 ) % nodes.length ].dataset.node, true );
			} else if ( event.key === 'ArrowLeft' || event.key === 'ArrowUp' ) {
				event.preventDefault();
				select( nodes[ ( index - 1 + nodes.length ) % nodes.length ].dataset.node, true );
			} else if ( event.key === 'Home' ) {
				event.preventDefault();
				select( nodes[ 0 ].dataset.node, true );
			} else if ( event.key === 'End' ) {
				event.preventDefault();
				select( nodes[ nodes.length - 1 ].dataset.node, true );
			}
		} );
	} );
}
