(function ($) {

	"use strict";

	$(window).scroll(function () {
		var scroll = $(window).scrollTop();
		var box = $('.header-text').height();
		var header = $('header').height();

		if (scroll >= box - header) {
			$("header").addClass("background-header");
		} else {
			$("header").removeClass("background-header");
		}
	});

	$('.filters ul li').click(function () {
		$('.filters ul li').removeClass('active');
		$(this).addClass('active');

		var data = $(this).attr('data-filter');
		$grid.isotope({
			filter: data
		})
	});

	var $grid = $(".grid").isotope({
		itemSelector: ".all",
		percentPosition: true,
		masonry: {
			columnWidth: ".all"
		}
	})


	const Accordion = {
		settings: {
			// Expand the first item by default
			first_expanded: false,
			// Allow items to be toggled independently
			toggle: false
		},

		openAccordion: function (toggle, content) {
			if (content.children.length) {
				toggle.classList.add("is-open");
				let final_height = Math.floor(content.children[0].offsetHeight);
				content.style.height = final_height + "px";
			}
		},

		closeAccordion: function (toggle, content) {
			toggle.classList.remove("is-open");
			content.style.height = 0;
		},

		init: function (el) {
			const _this = this;

			// Override default settings with classes
			let is_first_expanded = _this.settings.first_expanded;
			if (el.classList.contains("is-first-expanded")) is_first_expanded = true;
			let is_toggle = _this.settings.toggle;
			if (el.classList.contains("is-toggle")) is_toggle = true;

			// Loop through the accordion's sections and set up the click behavior
			const sections = el.getElementsByClassName("accordion");
			const all_toggles = el.getElementsByClassName("accordion-head");
			const all_contents = el.getElementsByClassName("accordion-body");
			for (let i = 0; i < sections.length; i++) {
				const section = sections[i];
				const toggle = all_toggles[i];
				const content = all_contents[i];

				// Click behavior
				toggle.addEventListener("click", function (e) {
					if (!is_toggle) {
						// Hide all content areas first
						for (let a = 0; a < all_contents.length; a++) {
							_this.closeAccordion(all_toggles[a], all_contents[a]);
						}

						// Expand the clicked item
						_this.openAccordion(toggle, content);
					} else {
						// Toggle the clicked item
						if (toggle.classList.contains("is-open")) {
							_this.closeAccordion(toggle, content);
						} else {
							_this.openAccordion(toggle, content);
						}
					}
				});

				// Expand the first item
				if (i === 0 && is_first_expanded) {
					_this.openAccordion(toggle, content);
				}
			}
		}
	};

	(function () {
		// Initiate all instances on the page
		const accordions = document.getElementsByClassName("accordions");
		for (let i = 0; i < accordions.length; i++) {
			Accordion.init(accordions[i]);
		}
	})();


	$(document).on("click", ".naccs .menu div", function () {
		var numberIndex = $(this).index();

		if (!$(this).is("active")) {
			$(".naccs .menu div").removeClass("active");
			$(".naccs ul li").removeClass("active");

			$(this).addClass("active");
			$(".naccs ul").find("li:eq(" + numberIndex + ")").addClass("active");

			var listItemHeight = $(".naccs ul")
				.find("li:eq(" + numberIndex + ")")
				.innerHeight();
			$(".naccs ul").height(listItemHeight + "px");
		}
	});

	$('.owl-testimonials').owlCarousel({
		items: 1,
		loop: true,
		dots: true,
		nav: false,
		autoplay: true,
		margin: 15,
		responsive: {
			0: {
				items: 1
			},
			600: {
				items: 1
			},
			1000: {
				items: 1
			}
		}
	})



	// Menu Dropdown Toggle
	if ($('.menu-trigger').length) {
		$(".menu-trigger").on('click', function () {
			$(this).toggleClass('active');
			$('.header-area .nav').slideToggle(200);
		});
	}


	// Menu elevator animation
	$('.scroll-to-section a[href*=\\#]:not([href=\\#])').on('click', function () {
		if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
			var target = $(this.hash);
			target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {
				var width = $(window).width();
				if (width < 991) {
					$('.menu-trigger').removeClass('active');
					$('.header-area .nav').slideUp(200);
				}
				$('html,body').animate({
					scrollTop: (target.offset().top) - 80
				}, 700);
				return false;
			}
		}
	});

	// Page loading animation
	$(window).on('load', function () {
		if ($('.cover').length) {
			$('.cover').parallax({
				imageSrc: $('.cover').data('image'),
				zIndex: '1'
			});
		}

		$("#preloader").animate({
			'opacity': '0'
		}, 600, function () {
			setTimeout(function () {
				$("#preloader").css("visibility", "hidden").fadeOut();
			}, 300);
		});
	});



	const dropdownOpener = $('.main-nav ul.nav .has-sub > a');

	// Open/Close Submenus
	if (dropdownOpener.length) {
		dropdownOpener.each(function () {
			var _this = $(this);

			_this.on('tap click', function (e) {
				var thisItemParent = _this.parent('li'),
					thisItemParentSiblingsWithDrop = thisItemParent.siblings('.has-sub');

				if (thisItemParent.hasClass('has-sub')) {
					var submenu = thisItemParent.find('> ul.sub-menu');

					if (submenu.is(':visible')) {
						submenu.slideUp(450, 'easeInOutQuad');
						thisItemParent.removeClass('is-open-sub');
					} else {
						thisItemParent.addClass('is-open-sub');

						if (thisItemParentSiblingsWithDrop.length === 0) {
							thisItemParent.find('.sub-menu').slideUp(400, 'easeInOutQuad', function () {
								submenu.slideDown(250, 'easeInOutQuad');
							});
						} else {
							thisItemParent.siblings().removeClass('is-open-sub').find('.sub-menu').slideUp(250, 'easeInOutQuad', function () {
								submenu.slideDown(250, 'easeInOutQuad');
							});
						}
					}
				}

				e.preventDefault();
			});
		});
	}


	function visible(partial) {
		var $t = partial,
			$w = jQuery(window),
			viewTop = $w.scrollTop(),
			viewBottom = viewTop + $w.height(),
			_top = $t.offset().top,
			_bottom = _top + $t.height(),
			compareTop = partial === true ? _bottom : _top,
			compareBottom = partial === true ? _top : _bottom;

		return ((compareBottom <= viewBottom) && (compareTop >= viewTop) && $t.is(':visible'));

	}

	$(window).scroll(function () {

		if (visible($('.count-digit'))) {
			if ($('.count-digit').hasClass('counter-loaded')) return;
			$('.count-digit').addClass('counter-loaded');

			$('.count-digit').each(function () {
				var $this = $(this);
				jQuery({
					Counter: 0
				}).animate({
					Counter: $this.text()
				}, {
					duration: 3000,
					easing: 'swing',
					step: function () {
						$this.text(Math.ceil(this.Counter));
					}
				});
			});
		}
	})

	$('#login-tab').on('click', function () {
		$(this).addClass('active');
		$('#register-tab').removeClass('active');
		$('.login-form-container').show();
		$('.register-form-container').hide();
	});

	$('#register-tab').on('click', function () {
		$(this).addClass('active');
		$('#login-tab').removeClass('active');
		$('.login-form-container').hide();
		$('.register-form-container').show();
	});

})(window.jQuery);

$(document).ready(function () {
	$('#login_form').on('submit', function (e) {
		e.preventDefault();
		var email = $('#user_email').val();
		var password = $('#pass').val();
		let data = { action: 'login', email: email, password: password };
		if ($('#login_role').length) {
			var role = $('#login_role').val();
			data.role = role;
		}
		// Perform AJAX request for login
		$.ajax({
			url: BASE_URL + 'ajax.php',
			type: 'post',
			data: data,
			success: function (response) {
				let res = JSON.parse(response);
				if (res.success) {
					window.location.href = BASE_URL + 'admin';
				} else {
					showMessage('error', res.message);
				}
			}
		});
	});

	$('#register_form').on('submit', function (e) {
		e.preventDefault();
		var firstname = $('#firstname').val();
		var lastname = $('#lastname').val();
		var email = $('#email').val();
		var phone = $('#phone').val();
		var password = $('#password').val();
		var confpassword = $('#confpassword').val();
		var role = $('#role').val();

		// Perform AJAX request for registration
		$.ajax({
			url: BASE_URL + 'ajax.php',
			type: 'post',
			data: { action: 'register', firstname: firstname, lastname: lastname, email: email, phone: phone, password: password, confpassword: confpassword, role: role },
			success: function (response) {
				let res = JSON.parse(response);
				if (res.success) {
					window.location.href = BASE_URL + 'login-'+ role +'.php';
				} else {
					showMessage('error', res.message);
				}
			}
		});
	});

	$('.logout').on('click', function (e) {
		e.preventDefault();
		// Perform AJAX request for logout
		$.ajax({
			url: BASE_URL + 'ajax.php',
			type: 'post',
			data: { action: 'logout' },
			success: function (response) {
				let res = JSON.parse(response);
				if (res.success) {
					window.location.href = BASE_URL + 'login.php';
				} else {
					showMessage('error', res.message);
				}
			}
		});
	});

	$('.apply-form').on('submit', function (e) {
		e.preventDefault();
		var job_id = $('input[name="job_id"]').val();
		var name = $('#name').val();
		var email = $('#email').val();
		var phone = $('#phone').val();
		var resumeInput = $('#resume')[0]; // file input

		// Build FormData to handle file upload
		var formData = new FormData();
		formData.append('action', 'apply_job');
		formData.append('job_id', job_id);
		formData.append('name', name);
		formData.append('email', email);
		formData.append('phone', phone);
		if (resumeInput && resumeInput.files && resumeInput.files.length > 0) {
			formData.append('resume', resumeInput.files[0]);
		}

		// Perform AJAX request for job application (multipart/form-data)
		$.ajax({
			url: BASE_URL + 'ajax.php',
			type: 'post',
			data: formData,
			processData: false,
			contentType: false,
			cache: false,
			success: function (response) {
				try {
					let res = JSON.parse(response);
					if (res.success) {
						showMessage('success', res.message);
						$('.apply-form')[0].reset();
					} else {
						showMessage('error', res.message);
					}
				} catch (err) {
					showMessage('error', 'Unexpected server response.');
				}
			},
			error: function () {
				showMessage('error', 'Network or server error while submitting the application.');
			}
		});
	});
});

/**
 * Show a message in the #messageBox.
 * type: "success" | "error" | "info"
 * text: string (HTML allowed)
 * timeout: ms to auto-hide (0 = persistent)
 */
function showMessage(type, text, timeout = 5000) {
	const box = document.getElementById('messageBox');
	if (!box) return;
	const map = { success: 'success', error: 'danger', info: 'info' };
	const cls = 'alert-' + (map[type] || 'info');
	box.className = 'alert ' + cls + ' alert-dismissible fade show';
	box.innerHTML = text + '<button type="button" class="btn-close" aria-label="Close"></button>';
	box.classList.remove('d-none');

	if (timeout > 0) {
		clearTimeout(box._hideTimer);
		box._hideTimer = setTimeout(() => {
			box.classList.add('d-none');
		}, timeout);
	}
}

$(document).on('click', '#messageBox .btn-close', function (e) {
	e.preventDefault(); // Prevent default button behavior her
	clearMessage();
});

function clearMessage() {
	const box = document.getElementById('messageBox');
	if (!box) return;
	box.className = 'd-none';
	box.innerHTML = '';
	clearTimeout(box._hideTimer);
}