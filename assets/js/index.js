(function($) {
	'use strict';

	$(document).ready(function() {
		var $mobileNav = $('.mobile-nav');
		var $toggleBtn = $('.toggle-menu');
		var $backdrop = $('.mobile-nav-backdrop');

		if (!$backdrop.length && $mobileNav.length) {
			$backdrop = $('<div class="mobile-nav-backdrop" aria-hidden="true"></div>');
			$mobileNav.before($backdrop);
		}

		if ($mobileNav.length && !$mobileNav.find('.menu-close').length) {
			$mobileNav.prepend('<button type="button" class="menu-close" aria-label="Close menu">&times;</button>');
		}

		function openMobileMenu() {
			$mobileNav.addClass('active').attr('aria-hidden', 'false');
			$backdrop.addClass('active');
			$toggleBtn.attr('aria-expanded', 'true');
			$('body').addClass('mobile-menu-open');
		}

		function closeMobileMenu() {
			$mobileNav.removeClass('active').attr('aria-hidden', 'true');
			$backdrop.removeClass('active');
			$toggleBtn.attr('aria-expanded', 'false');
			$('body').removeClass('mobile-menu-open');
		}

		$toggleBtn.on('click', function() {
			if ($mobileNav.hasClass('active')) {
				closeMobileMenu();
			} else {
				openMobileMenu();
			}
		});

		$mobileNav.on('click', '.menu-close', function() {
			closeMobileMenu();
		});

		$backdrop.on('click', function() {
			closeMobileMenu();
		});

		$(document).on('keydown', function(e) {
			if (e.key === 'Escape' && $mobileNav.hasClass('active')) {
				closeMobileMenu();
			}
		});

		$mobileNav.find('.menu-item-has-children').prepend('<span class="submenu-toggle" role="button" tabindex="0" aria-label="Toggle submenu"></span>');
		$mobileNav.on('click', '.submenu-toggle', function(e) {
			e.preventDefault();
			$(this).toggleClass('open');
			$(this).parent().find(' > ul').slideToggle(300);
		});

		if (typeof amnaThemeConfig !== 'undefined' && amnaThemeConfig.stickyHeader) {
			$(window).on('scroll', function() {
				if ($(window).width() > 767) {
					if ($(window).scrollTop() > 100) {
						$('#site-header').addClass('sticky');
					} else {
						$('#site-header').removeClass('sticky');
					}
				}
			});
		}
	});

	var testim = document.getElementById('testim'),
		testimDotsEl = document.getElementById('testim-dots'),
		testimContentEl = document.getElementById('testim-content');

	if (testim && testimDotsEl && testimContentEl) {
		var testimDots = Array.prototype.slice.call(testimDotsEl.children),
			testimContent = Array.prototype.slice.call(testimContentEl.children),
			testimLeftArrow = document.getElementById('left-arrow'),
			testimRightArrow = document.getElementById('right-arrow'),
			testimSpeed = 4500,
			currentSlide = 0,
			currentActive = 0,
			testimTimer,
			touchStartPos,
			touchEndPos,
			touchPosDiff,
			ignoreTouch = 30;

		window.addEventListener('load', function() {
			if (testimContent && testimContent.length > 0) {
				testimContent[0].classList.add('active');
			}

			function playSlide(slide) {
				for (var k = 0; k < testimDots.length; k++) {
					testimContent[k].classList.remove('active');
					testimContent[k].classList.remove('inactive');
					testimDots[k].classList.remove('active');
				}

				if (slide < 0) {
					slide = currentSlide = testimContent.length - 1;
				}

				if (slide > testimContent.length - 1) {
					slide = currentSlide = 0;
				}

				if (currentActive !== currentSlide) {
					testimContent[currentActive].classList.add('inactive');
				}
				testimContent[slide].classList.add('active');
				testimDots[slide].classList.add('active');

				currentActive = currentSlide;

				clearTimeout(testimTimer);
				testimTimer = setTimeout(function() {
					playSlide(currentSlide += 1);
				}, testimSpeed);
			}

			if (testimLeftArrow) {
				testimLeftArrow.addEventListener('click', function() {
					playSlide(currentSlide -= 1);
				});
			}

			if (testimRightArrow) {
				testimRightArrow.addEventListener('click', function() {
					playSlide(currentSlide += 1);
				});
			}

			for (var l = 0; l < testimDots.length; l++) {
				testimDots[l].addEventListener('click', function() {
					playSlide(currentSlide = testimDots.indexOf(this));
				});
			}

			playSlide(currentSlide);

			document.addEventListener('keyup', function(e) {
				switch (e.keyCode) {
					case 37:
						if (testimLeftArrow) testimLeftArrow.click();
						break;
					case 39:
						if (testimRightArrow) testimRightArrow.click();
						break;
					default:
						break;
				}
			});

			testim.addEventListener('touchstart', function(e) {
				touchStartPos = e.changedTouches[0].clientX;
			});

			testim.addEventListener('touchend', function(e) {
				touchEndPos = e.changedTouches[0].clientX;
				touchPosDiff = touchStartPos - touchEndPos;

				if (touchPosDiff > ignoreTouch) {
					if (testimLeftArrow) testimLeftArrow.click();
				} else if (touchPosDiff < -ignoreTouch) {
					if (testimRightArrow) testimRightArrow.click();
				}
			});
		});
	}
})(jQuery);
