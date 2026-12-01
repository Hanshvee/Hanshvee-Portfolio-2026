(function () {
	document.documentElement.classList.add('js');

	var themeToggle = document.querySelector('.theme-toggle');
	var menuToggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById('site-nav');

	function currentTheme() {
		var explicit = document.documentElement.getAttribute('data-theme');
		if (explicit === 'light' || explicit === 'dark') {
			return explicit;
		}
		if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
			return 'dark';
		}
		return 'light';
	}

	function syncThemeButton(theme) {
		if (!themeToggle) {
			return;
		}
		var toLight = themeToggle.getAttribute('data-label-light') || 'Switch to light theme';
		var toDark = themeToggle.getAttribute('data-label-dark') || 'Switch to dark theme';
		themeToggle.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
		themeToggle.setAttribute('aria-label', theme === 'dark' ? toLight : toDark);
	}

	syncThemeButton(currentTheme());

	if (themeToggle) {
		themeToggle.addEventListener('click', function () {
			var next = currentTheme() === 'dark' ? 'light' : 'dark';
			document.documentElement.setAttribute('data-theme', next);
			try {
				localStorage.setItem('hanshvee-theme', next);
			} catch (error) {}
			syncThemeButton(next);
		});
	}

	if (window.matchMedia) {
		window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
			if (!document.documentElement.getAttribute('data-theme')) {
				syncThemeButton(currentTheme());
			}
		});
	}

	function setMenu(open) {
		if (!menuToggle || !nav) {
			return;
		}
		menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
		var label = menuToggle.querySelector('.menu-toggle__label');
		if (label) {
			var openLabel = menuToggle.getAttribute('data-label-open') || 'Menu';
			var closeLabel = menuToggle.getAttribute('data-label-close') || 'Close';
			label.textContent = open ? closeLabel : openLabel;
		}
	}

	if (menuToggle && nav) {
		menuToggle.addEventListener('click', function () {
			setMenu(menuToggle.getAttribute('aria-expanded') !== 'true');
		});

		nav.addEventListener('click', function (event) {
			if (event.target && event.target.closest && event.target.closest('a')) {
				setMenu(false);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
				setMenu(false);
				menuToggle.focus();
			}
		});
	}

	var revealNodes = document.querySelectorAll('.reveal');
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function showAll() {
		Array.prototype.forEach.call(revealNodes, function (node) {
			node.classList.add('is-visible');
		});
	}

	if (reduceMotion || !('IntersectionObserver' in window)) {
		showAll();
		return;
	}

	try {
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}
				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			});
		}, { threshold: 0.12 });

		Array.prototype.forEach.call(revealNodes, function (node) {
			observer.observe(node);
		});

		Array.prototype.forEach.call(revealNodes, function (node) {
			var rect = node.getBoundingClientRect();
			if (rect.top < window.innerHeight * 0.92 && rect.bottom > 0) {
				node.classList.add('is-visible');
			}
		});
	} catch (error) {
		showAll();
	}
}());
