document.addEventListener(
	'DOMContentLoaded',
	function () {
		let isAnimating = false;

		let wrapper = document.querySelector( '.ki-services-wrapper' );
		if ( ! wrapper ) {
			return;
		}

		let slider = wrapper.querySelector( '.ki-services-slider' );
		if ( ! slider ) {
			return;
		}

		let track = slider.querySelector( '.ki-services-track' );
		if ( ! track ) {
			return;
		}

		let items = track.querySelectorAll( '.ki-services-item' );
		if ( items.length < 2 ) {
			return;
		}

		let prevButton = wrapper.querySelector( '.ki-services-prev' );
		let nextButton = wrapper.querySelector( '.ki-services-next' );

		if ( ! prevButton || ! nextButton ) {
			return;
		}

		let firstClone = items[0].cloneNode( true );
		let lastClone  = items[ items.length - 1 ].cloneNode( true );

		track.appendChild( firstClone );
		track.insertBefore( lastClone, items[0] );

		items = track.querySelectorAll( '.ki-services-item' );

		let currentIndex = 1;

		function getItemWidth() {
			return items[0].offsetWidth + 10;
		}

		function updateSlider( animate = true ) {
			if ( animate ) {
				isAnimating = true;
				track.style.transition = 'transform 0.4s ease';
			} else {
				track.style.transition = 'none';
			}

			let itemWidth = getItemWidth();
			let offset = currentIndex * itemWidth;

			track.style.transform = 'translateX(-' + offset + 'px)';
		}

		function handleNext() {
			if ( isAnimating ) {
				return;
			}

			currentIndex++;
			updateSlider();
		}

		function handlePrev() {
			if ( isAnimating ) {
				return;
			}

			currentIndex--;
			updateSlider();
		}

		function handleTransitionEnd() {
			isAnimating = false;

			if ( currentIndex === items.length - 1 ) {
				currentIndex = 1;
				updateSlider( false );
			}

			if ( currentIndex === 0 ) {
				currentIndex = items.length - 2;
				updateSlider( false );
			}
		}

		nextButton.addEventListener( 'click', handleNext );
		prevButton.addEventListener( 'click', handlePrev );
		track.addEventListener( 'transitionend', handleTransitionEnd );

		updateSlider( false );
	}
);
