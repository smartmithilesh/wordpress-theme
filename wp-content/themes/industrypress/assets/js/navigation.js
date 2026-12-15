(function () {
	'use strict';

	var button = document.querySelector('.menu-toggle');
	var navigation = document.querySelector('.primary-nav');

	if (!button || !navigation) {
		return;
	}

	button.addEventListener('click', function () {
		var expanded = button.getAttribute('aria-expanded') === 'true';
		button.setAttribute('aria-expanded', String(!expanded));
		navigation.classList.toggle('is-open', !expanded);
	});

	navigation.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			button.setAttribute('aria-expanded', 'false');
			navigation.classList.remove('is-open');
			button.focus();
		}
	});
}());
