/**
 * "What loads on your page" demo. Selecting features visibly reduces the page
 * weight meter. Every number is illustrative and labelled as such in the UI.
 */

export function initFeatureToggle() {
	const demo = document.querySelector( '[data-weight-demo]' );
	if ( ! demo ) return;

	const boxes = Array.from( demo.querySelectorAll( 'input[type="checkbox"]' ) );
	const meter = demo.querySelector( '[data-meter-fill]' );
	const value = demo.querySelector( '[data-meter-value]' );
	const count = demo.querySelector( '[data-meter-count]' );

	const update = () => {
		const selected = boxes.filter( ( box ) => box.checked ).length;
		// Illustrative model: a monolith loads a base 940 KB; each selected
		// capability replaces a bloated third-party bundle with a small module.
		const weight = Math.max( 96, 940 - selected * 132 );
		if ( meter ) meter.style.width = `${ ( weight / 940 ) * 100 }%`;
		if ( value ) value.textContent = `${ weight } KB`;
		if ( count ) count.textContent = String( selected );
		demo.dataset.selected = String( selected );
	};

	boxes.forEach( ( box ) => box.addEventListener( 'change', update ) );
	update();
}
