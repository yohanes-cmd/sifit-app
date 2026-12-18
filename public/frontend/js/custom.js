/***************************************************************************************************************
||||||||||||||||||||||||||||        CUSTOM SCRIPT FOR HOSPITALS            |||||||||||||||||||||||||||||||||||||
****************************************************************************************************************
||||||||||||||||||||||||||||              TABLE OF CONTENT                  ||||||||||||||||||||||||||||||||||||
****************************************************************************************************************
****************************************************************************************************************
01. Revolution slider
02. Sticky header
03. Prealoader
04. Language switcher
05. prettyPhoto
06. BrandCarousel
07. Testimonial carousel
08. ScrollToTop 
09. Cart Touch Spin
10. PriceFilter
11. Cart touch spin
12. Fancybox activator
13. ContactFormValidation
14. Scoll to target
15. PrettyPhoto

****************************************************************************************************************
||||||||||||||||||||||||||||            End TABLE OF CONTENT                ||||||||||||||||||||||||||||||||||||
****************************************************************************************************************/

"use strict";

//===RevolutionSliderActiver===
function revolutionSliderActiver () {
	if ($('.rev_slider_wrapper #slider1').length) {
		$("#slider1").revolution({
			sliderType:"standard",
			sliderLayout:"auto",
			delay:5000,
            startwidth:1170,
		    startheight:750,
            
            navigationType:"bullet",
		    navigationArrows:"0",
		    navigationStyle:"preview4",
            
            dottedOverlay:'yes',
            
            hideTimerBar:"off",
            onHoverStop:"off",
			navigation: {
				arrows:{enable:true} 
			}, 
            gridwidth: [1170],
            gridheight: [750]
		});
	}; 
}



//====Main menu===
function mainmenu() {
	//Submenu Dropdown Toggle
	if($('.main-menu li.dropdown ul').length){
		$('.main-menu li.dropdown').append('<div class="dropdown-btn"></div>');
		
		//Dropdown Button
		$('.main-menu li.dropdown .dropdown-btn').click(function() {
			$(this).prev('ul').slideToggle(500);
		});
	}

}



//===Header Sticky===
function stickyHeader() {
    if ($('.stricky').length) {
        var strickyScrollPos = 100;
        if ($(window).scrollTop() > strickyScrollPos) {
            $('.stricky').addClass('stricky-fixed');
            $('.scroll-to-top').fadeIn(1500);
        } else if ($(this).scrollTop() <= strickyScrollPos) {
            $('.stricky').removeClass('stricky-fixed');
            $('.scroll-to-top').fadeOut(1500);
        }
    };
}



//===scoll to Top===
function scrollToTop() {
    if ($('.scroll-to-target').length) {
        $(".scroll-to-target").click(function() {
            var target = $(this).attr('data-target');
            // animate
            $('html, body').animate({
                scrollTop: $(target).offset().top
            }, 1000);

        });
    }
}



//=== Prealoder===
function notifyPreloaderDone() {
    if (!window.__sifitPreloaderDone) {
        window.__sifitPreloaderDone = true;
        jQuery(document).trigger('sifit:preloaderDone');
    }
}

function prealoader() {
    if($('.preloader').length){
        $('.preloader').fadeOut(220, function() {
            $(this).addClass('loaded');
            notifyPreloaderDone();
        });
    } else {
        notifyPreloaderDone();
    }
}

// Fail-safe: pastikan preloader selalu tertutup dalam maks 600ms
setTimeout(function() {
    if($('.preloader').is(':visible')) {
        $('.preloader').fadeOut(180, function() {
            $(this).addClass('loaded');
            notifyPreloaderDone();
        });
    } else {
        notifyPreloaderDone();
    }
}, 500);



//===Language switcher===
function languageSwitcher() {
    if ($("#polyglot-language-options").length) {
        $('#polyglotLanguageSwitcher').polyglotLanguageSwitcher({
            effect: 'slide',
            animSpeed: 500,
            testMode: true,
            onChange: function(evt) {
                    alert("The selected language is: " + evt.selectedItem);
                }

        });
    };
}



// Search Toggle Btn
function search () {
    if($('.toggle-search').length){
        $('.toggle-search').on('click', function() {
            $('.header-search').slideToggle(300);
        });

    }
}



//=== History Carousel ===
function madicalCarousel() {
    if ($('.medical-departments-carousel').length) {
        $('.medical-departments-carousel').owlCarousel({
            loop:true,
            margin:30,
            nav:true,
            dots: false,
            autoplayHoverPause:false,
            autoplay: 6000,
            smartSpeed: 700,
            navText: [ '<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>' ],
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:2
                },
                800:{
                    items:2
                },
                1024:{
                    items:3
                },
                1100:{
                    items:3
                },
                1200:{
                    items:4
                }
            }
        })
    }
}



//=== Testimonial Carousel===
function testimonialCarousel () {
    if ($('.testimonial-carousel').length) {
        $('.testimonial-carousel').owlCarousel({
            dots: true,
            loop:true,
            margin:30,
            nav:false,
            navText: [
                '<i class="fa fa-angle-left"></i>',
                '<i class="fa fa-angle-right"></i>'
            ],
            autoplayHoverPause: false,
            autoplay: 6000,
            smartSpeed: 1000,
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:1
                },
                800:{
                    items:2
                },
                1024:{
                    items:2
                },
                1100:{
                    items:2
                },
                1200:{
                    items:2
                }
            }
        });    		
    }
}



//=== History Carousel ===
function facilitiesCarousel() {
    if ($('.facilities-carousel').length) {
        $('.facilities-carousel').owlCarousel({
            loop:true,
            margin:30,
            nav:true,
            dots: false,
            autoplayHoverPause:false,
            autoplay: 6000,
            smartSpeed: 700,
            navText: [ '<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>' ],
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:1
                },
                800:{
                    items:1
                },
                1024:{
                    items:1
                },
                1100:{
                    items:1
                },
                1200:{
                    items:1
                }
            }
        })
    }
}



//===Achivement Carousel===
function serviceCarousel() {
    if ($('.servicecarousel').length) {
        $('.servicecarousel').owlCarousel({
            loop:true,
            margin:30,
            nav:true,
            dots: false,
            autoplayHoverPause:false,
            autoplay: 10000,
            smartSpeed: 700,
            navText: [ '<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>' ],
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:2
                },
                800:{
                    items:2
                },
                1024:{
                    items:3
                },
                1100:{
                    items:3
                },
                1200:{
                    items:4
                }
            }
        })
    }
}



//=== History Carousel ===
function skmResponsesCarousel() {
    var $innerModal = $('#sifit-main-content #skmModal');
    if ($innerModal.length) {
        $('body > #skmModal').remove();
        $innerModal.appendTo('body');
    }

    var $skmForm = $('#sifitSkmForm');
    if ($skmForm.length && !$skmForm.data('sifitBound')) {
        $skmForm.data('sifitBound', true).on('submit', function() {
            var $btn = $('#sifitSkmSubmitBtn');
            if ($btn.length) {
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Mengirim...');
            }
        });
    }

    var $carousel = $('.sifit-skm-carousel');
    if (!$carousel.length || typeof $.fn.owlCarousel !== 'function') {
        return;
    }

    if ($carousel.hasClass('owl-loaded')) {
        return;
    }

    var itemCount = parseInt($carousel.attr('data-count') || '0', 10);

    $carousel.owlCarousel({
        loop: itemCount > 3,
        margin: 20,
        nav: false,
        dots: itemCount > 1,
        autoplay: itemCount > 3,
        autoplayTimeout: 3500,
        autoplayHoverPause: true,
        smartSpeed: 800,
        slideBy: 1,
        responsive: {
            0: {
                items: 1,
                loop: itemCount > 1,
                autoplay: itemCount > 1
            },
            640: {
                items: 2,
                loop: itemCount > 2,
                autoplay: itemCount > 2
            },
            992: {
                items: 3,
                loop: itemCount > 3,
                autoplay: itemCount > 3
            }
        }
    });
}

function certificatesCarousel() {
    if ($('.certificates').length) {
        $('.certificates').owlCarousel({
            loop:true,
            margin:30,
            nav:false,
            dots: true,
            autoplayHoverPause:false,
            autoplay: 6000,
            smartSpeed: 700,
            navText: [ '<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>' ],
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:2
                },
                800:{
                    items:2
                },
                1024:{
                    items:3
                },
                1100:{
                    items:3
                },
                1200:{
                    items:4
                }
            }
        })
    }
}



//===Prettyphoto Lightbox===
function prettyPhoto() {
    $("a[data-rel^='prettyPhoto']").prettyPhoto({
        animation_speed:'normal',
        slideshow:3000,
        autoplay_slideshow: false,
        fullscreen: true,
        social_tools: false
    });
}



// ===Project===
function projectMasonaryLayout() {
    if ($('.masonary-layout').length) {
        $('.masonary-layout').isotope({
            layoutMode: 'masonry'
        });
    }

    if ($('.post-filter').length) {
        $('.post-filter li').children('span').click(function() {
            var Self = $(this);
            var selector = Self.parent().attr('data-filter');
            $('.post-filter li').children('span').parent().removeClass('active');
            Self.parent().addClass('active');


            $('.filter-layout').isotope({
                filter: selector,
                animationOptions: {
                    duration: 500,
                    easing: 'linear',
                    queue: false
                }
            });
            return false;
        });
    }

    if ($('.post-filter.has-dynamic-filter-counter').length) {
        // var allItem = $('.single-filter-item').length;

        var activeFilterItem = $('.post-filter.has-dynamic-filter-counter').find('li');

        activeFilterItem.each(function() {
            var filterElement = $(this).data('filter');
            console.log(filterElement);
            var count = $('.gallery-content').find(filterElement).length;

            $(this).children('span').append('<span class="count"><b>' + count + '</b></span>');
        });
    };
}



//===Brand Carousel===
function brandCarousel () {
    if ($('.brand').length) {
        $('.brand').owlCarousel({
            dots: false,
            loop:true,
            margin:30,
            nav:true,
            navText: [
                '<i class="fa fa-angle-left"></i>',
                '<i class="fa fa-angle-right"></i>'
            ],
            autoplayHoverPause: false,
            autoplay: 6000,
            smartSpeed: 1000,
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:2
                },
                800:{
                    items:3
                },
                1024:{
                    items:4
                },
                1100:{
                    items:4
                },
                1200:{
                    items:5
                }
            }
        });    		
    }
}



//===Event Carousel===
function eventCarousel () {
    if ($('.event-carousel').length) {
        $('.event-carousel').owlCarousel({
            dots: false,
            loop:true,
            margin:30,
            nav:true,
            navText: [
                '<i class="fa fa-angle-left"></i>',
                '<i class="fa fa-angle-right"></i>'
            ],
            autoplayHoverPause: false,
            autoplay: 6000,
            smartSpeed: 1000,
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:1
                },
                800:{
                    items:1
                },
                1024:{
                    items:1
                },
                1100:{
                    items:1
                },
                1200:{
                    items:1
                }
            }
        });    		
    }
}



//=== Fact counter ===
function CounterNumberChanger () {
	var timer = $('.timer');
	if(timer.length) {
		timer.appear(function () {
			timer.countTo();
		})
	}

}



//=== Tool tip ===
function tooltip () {
	if ($('.tool_tip').length) {
			$('.tool_tip').tooltip();
		};
	$
}



//=== Accordion ===
function accordion() {
    if ($('.accordion-box').length) {
        $('.accordion-box').off('click', '.accord-btn').on('click', '.accord-btn', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var $box = $btn.closest('.accordion-box');
            var $content = $btn.next('.accord-content');

            if ($btn.hasClass('active')) {
                $btn.removeClass('active');
                $content.stop(true, false).slideUp(280);
            } else {
                // Close other items smoothly in the same accordion box
                $box.find('.accord-btn.active').removeClass('active');
                $box.find('.accord-content:visible').stop(true, false).slideUp(280);

                // Open current item smoothly
                $btn.addClass('active');
                $content.stop(true, false).slideDown(280);
            }
        });
    }
}



//=== Cart Touch Spin ===
function cartTouchSpin() {
    if ($('.quantity-spinner').length) {
        $("input.quantity-spinner").TouchSpin({
            verticalbuttons: true
        });
    }
}



// Select menu 
function selectDropdown() {
    if ($(".selectmenu").length) {
        $(".selectmenu").selectmenu();

        var changeSelectMenu = function(event, item) {
            $(this).trigger('change', item);
        };
        $(".selectmenu").selectmenu({ change: changeSelectMenu });
    };
}



//  Price Filter
function priceFilter() {
    if ($('.price-ranger').length) {
        $('.price-ranger #slider-range').slider({
            range: true,
            min: 10,
            max: 200,
            values: [11, 99],
            slide: function(event, ui) {
                $('.price-ranger .ranger-min-max-block .min').val('$' + ui.values[0]);
                $('.price-ranger .ranger-min-max-block .max').val('$' + ui.values[1]);
            }
        });
        $('.price-ranger .ranger-min-max-block .min').val('$' + $('.price-ranger #slider-range').slider('values', 0));
        $('.price-ranger .ranger-min-max-block .max').val('$' + $('.price-ranger #slider-range').slider('values', 1));
    };
}



// ===Date picker ===
function datepicker () {
    if ($('#datepicker').length) {
        $('#datepicker').datepicker();
    };
}



//=== Time picker===
function timepicker () {
    $('input[name="time"]').ptTimeSelect();
}



//=== CountDownTimer===
function countDownTimer () {
	if ($('.time-countdown').length) {
		$('.time-countdown').each(function () {
			var Self = $(this);
			var countDate = Self.data('countdown-time'); // getting date

			Self.countdown(countDate, function(event) {
	     		$(this).html('<h2>'+ event.strftime('%D : %H : %M : %S') +'</h2>');
	   		});
		});
	};
	if ($('.time-countdown-two').length) {
		$('.time-countdown-two').each(function () {
			var Self = $(this);
			var countDate = Self.data('countdown-time'); // getting date

			Self.countdown(countDate, function(event) {
	     		$(this).html('<li> <div class="box"> <span class="days">'+ event.strftime('%D') +'</span> <span class="timeRef">days</span> </div> </li> <li> <div class="box"> <span class="hours">'+ event.strftime('%H') +'</span> <span class="timeRef">hours</span> </div> </li> <li> <div class="box"> <span class="minutes">'+ event.strftime('%M') +'</span> <span class="timeRef">minutes</span> </div> </li> <li> <div class="box"> <span class="seconds">'+ event.strftime('%S') +'</span> <span class="timeRef">seconds</span> </div> </li>');
	   		});
		});
	};
}



//=== Contact Form Validation ===
if($("#contact-form").length){
    $("#contact-form").validate({
        submitHandler: function(form) {
          var form_btn = $(form).find('button[type="submit"]');
          var form_result_div = '#form-result';
          $(form_result_div).remove();
          form_btn.before('<div id="form-result" class="alert alert-success" role="alert" style="display: none;"></div>');
          var form_btn_old_msg = form_btn.html();
          form_btn.html(form_btn.prop('disabled', true).data("loading-text"));
          $(form).ajaxSubmit({
            dataType:  'json',
            success: function(data) {
              if( data.status == 'true' ) {
                $(form).find('.form-control').val('');
              }
              form_btn.prop('disabled', false).html(form_btn_old_msg);
              $(form_result_div).html(data.message).fadeIn('slow');
              setTimeout(function(){ $(form_result_div).fadeOut('slow') }, 6000);
            }
          });
        }
    });
}



//=== Add comment Form Validation ===
if($("#add-comment-form").length){
    $("#add-comment-form").validate({
        submitHandler: function(form) {
          var form_btn = $(form).find('button[type="submit"]');
          var form_result_div = '#form-result';
          $(form_result_div).remove();
          form_btn.before('<div id="form-result" class="alert alert-success" role="alert" style="display: none;"></div>');
          var form_btn_old_msg = form_btn.html();
          form_btn.html(form_btn.prop('disabled', true).data("loading-text"));
          $(form).ajaxSubmit({
            dataType:  'json',
            success: function(data) {
              if( data.status == 'true' ) {
                $(form).find('.form-control').val('');
              }
              form_btn.prop('disabled', false).html(form_btn_old_msg);
              $(form_result_div).html(data.message).fadeIn('slow');
              setTimeout(function(){ $(form_result_div).fadeOut('slow') }, 6000);
            }
          });
        }
    });
}



//=== Review Form Validation ===
if($("#consultation-form").length){
    $("#consultation-form").validate({
        submitHandler: function(form) {
          var form_btn = $(form).find('button[type="submit"]');
          var form_result_div = '#form-result';
          $(form_result_div).remove();
          form_btn.before('<div id="form-result" class="alert alert-success" role="alert" style="display: none;"></div>');
          var form_btn_old_msg = form_btn.html();
          form_btn.html(form_btn.prop('disabled', true).data("loading-text"));
          $(form).ajaxSubmit({
            dataType:  'json',
            success: function(data) {
              if( data.status == 'true' ) {
                $(form).find('.form-control').val('');
              }
              form_btn.prop('disabled', false).html(form_btn_old_msg);
              $(form_result_div).html(data.message).fadeIn('slow');
              setTimeout(function(){ $(form_result_div).fadeOut('slow') }, 6000);
            }
          });
        }
    });
}



//=== Review Form Validation ===
if($("#review-form").length){
    $("#review-form").validate({
        submitHandler: function(form) {
          var form_btn = $(form).find('button[type="submit"]');
          var form_result_div = '#form-result';
          $(form_result_div).remove();
          form_btn.before('<div id="form-result" class="alert alert-success" role="alert" style="display: none;"></div>');
          var form_btn_old_msg = form_btn.html();
          form_btn.html(form_btn.prop('disabled', true).data("loading-text"));
          $(form).ajaxSubmit({
            dataType:  'json',
            success: function(data) {
              if( data.status == 'true' ) {
                $(form).find('.form-control').val('');
              }
              form_btn.prop('disabled', false).html(form_btn_old_msg);
              $(form_result_div).html(data.message).fadeIn('slow');
              setTimeout(function(){ $(form_result_div).fadeOut('slow') }, 6000);
            }
          });
        }
    });
}



//=== Review Form Validation ===
if($("#request-form").length){
    $("#request-form").validate({
        submitHandler: function(form) {
          var form_btn = $(form).find('button[type="submit"]');
          var form_result_div = '#form-result';
          $(form_result_div).remove();
          form_btn.before('<div id="form-result" class="alert alert-success" role="alert" style="display: none;"></div>');
          var form_btn_old_msg = form_btn.html();
          form_btn.html(form_btn.prop('disabled', true).data("loading-text"));
          $(form).ajaxSubmit({
            dataType:  'json',
            success: function(data) {
              if( data.status == 'true' ) {
                $(form).find('.form-control').val('');
              }
              form_btn.prop('disabled', false).html(form_btn_old_msg);
              $(form_result_div).html(data.message).fadeIn('slow');
              setTimeout(function(){ $(form_result_div).fadeOut('slow') }, 6000);
            }
          });
        }
    });
}



// Elements Animation disabled globally for consistent, calm government UI




// Unified GSAP + ScrollTrigger Animations Across All Frontend Pages
function initSifitGsapAnimations() {
    if (typeof gsap === 'undefined') {
        document.documentElement.classList.remove('sifit-anim-prep');
        return;
    }

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
        document.documentElement.classList.remove('sifit-anim-prep');
        return;
    }

    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    var mainContent = document.getElementById('sifit-main-content');

    var getSectionItems = function(section) {
        var nodes = section.querySelectorAll(':scope > .container > *:not(.row), :scope > .container > .row > [class*="col-"], :scope .accordion-box > .accordion-block');
        var items = [];
        for (var i = 0; i < nodes.length; i++) {
            var el = nodes[i];
            if (el.tagName !== 'SCRIPT' && el.tagName !== 'STYLE') {
                items.push(el);
            }
        }
        return items;
    };

    var contentSections = document.querySelectorAll(
        '#sifit-main-content > section:not(.sifit-hero-banner):not(.breadcrumb-area):not(.sifit-profile-banner)'
    );

    var heroTargets = document.querySelectorAll('.sifit-hero-banner .sifit-hero-left, .sifit-hero-banner .sifit-hero-card');
    var initialScrollSections = [];
    var deferredSections = [];

    for (var s = 0; s < contentSections.length; s++) {
        var section = contentSections[s];
        var items = getSectionItems(section);
        if (!items.length) {
            continue;
        }

        var rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.92) {
            initialScrollSections.push({ section: section, items: items });
        } else {
            deferredSections.push({ section: section, items: items });
        }
    }

    if (mainContent) {
        gsap.set(mainContent, { opacity: 0, y: 10 });
    }
    document.documentElement.classList.remove('sifit-anim-prep');
    if (heroTargets.length) {
        gsap.set(heroTargets, { opacity: 0, y: 20 });
    }
    initialScrollSections.forEach(function(group) {
        gsap.set(group.items, { opacity: 0, y: 20 });
    });

    if (typeof ScrollTrigger !== 'undefined') {
        deferredSections.forEach(function(group) {
            gsap.set(group.items, { opacity: 0, y: 22 });
            ScrollTrigger.create({
                trigger: group.section,
                start: 'top 88%',
                once: true,
                onEnter: function() {
                    gsap.to(group.items, {
                        opacity: 1,
                        y: 0,
                        duration: 0.55,
                        stagger: 0.08,
                        ease: 'power2.out',
                        clearProps: 'transform,opacity'
                    });
                }
            });
        });
    } else {
        deferredSections.forEach(function(group) {
            gsap.set(group.items, { opacity: 1, y: 0 });
        });
    }

    requestAnimationFrame(function() {
        var tl = gsap.timeline({ defaults: { ease: 'power3.out', clearProps: 'transform,opacity' } });

        if (mainContent) {
            tl.to(mainContent, {
                opacity: 1,
                y: 0,
                duration: 0.45
            }, 0);
        }

        if (heroTargets.length) {
            tl.to(heroTargets, {
                opacity: 1,
                y: 0,
                duration: 0.55,
                stagger: 0.1
            }, 0.05);
        }

        initialScrollSections.forEach(function(group, idx) {
            tl.to(group.items, {
                opacity: 1,
                y: 0,
                duration: 0.52,
                stagger: 0.07
            }, idx === 0 && !heroTargets.length ? 0.08 : '-=0.35');
        });
    });
}

// Subtle GSAP Micro-Interactions on Navbar Dropdowns & Primary Buttons
function initSifitMicroInteractions() {
    if (typeof gsap === 'undefined') {
        return;
    }

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
        return;
    }

    if (window.innerWidth >= 992) {
        var dropdownItems = document.querySelectorAll('.mainmenu-area .main-menu .navigation > li.dropdown');
        dropdownItems.forEach(function(item) {
            if (item.dataset.sifitBound) {
                return;
            }
            item.dataset.sifitBound = '1';
            var menu = item.querySelector('ul');
            if (!menu) {
                return;
            }
            item.addEventListener('mouseenter', function() {
                gsap.fromTo(menu, { opacity: 0, y: 6 }, { opacity: 1, y: 0, duration: 0.2, ease: 'power2.out', clearProps: 'transform,opacity' });
            });
        });
    }

    var buttons = document.querySelectorAll('.sifit-btn-hero-primary, .sifit-btn-skm-primary, .sifit-about-btn-primary, .sifit-btn-helpdesk-primary, .sifit-hero-search-btn');
    buttons.forEach(function(btn) {
        if (btn.dataset.sifitBound) {
            return;
        }
        btn.dataset.sifitBound = '1';
        btn.addEventListener('mouseenter', function() {
            gsap.to(btn, { y: -1, duration: 0.18, ease: 'power2.out' });
        });
        btn.addEventListener('mouseleave', function() {
            gsap.to(btn, { y: 0, duration: 0.18, ease: 'power2.out', clearProps: 'transform' });
        });
    });
}

// Smooth PJAX + GSAP Page Transition on Main Content Only (Zero Full Reload Lag)
function initSifitPageTransitions() {
    if (typeof gsap === 'undefined' || !window.fetch || !window.DOMParser || !window.history || !window.history.pushState) {
        return;
    }

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
        return;
    }

    var mainContent = document.getElementById('sifit-main-content');
    if (!mainContent) {
        return;
    }

    var isPublicPjaxPath = function(pathname) {
        return pathname === '/' ||
            pathname === '/home' ||
            pathname.indexOf('/about') === 0 ||
            pathname.indexOf('/berita') === 0 ||
            pathname.indexOf('/galeri') === 0 ||
            pathname === '/kontak' ||
            pathname.indexOf('/informasi-obat') === 0 ||
            pathname.indexOf('/obat') === 0;
    };

    var updateActiveNav = function(pathname) {
        var navItems = document.querySelectorAll('.mainmenu-area .main-menu .navigation > li');
        navItems.forEach(function(li) {
            li.classList.remove('current');
            var link = li.querySelector('a');
            if (!link) {
                return;
            }
            var href = link.getAttribute('href') || '';
            var path = '';
            try {
                path = new URL(href, window.location.origin).pathname;
            } catch (err) {
                return;
            }

            if ((pathname === '/' || pathname === '/home') && (path === '/' || path === '/home')) {
                li.classList.add('current');
            } else if (pathname.indexOf('/about') === 0 && path.indexOf('/about') === 0) {
                li.classList.add('current');
            } else if ((pathname.indexOf('/berita') === 0 || pathname.indexOf('/informasi-obat') === 0) && path.indexOf('/berita') === 0) {
                li.classList.add('current');
            } else if (pathname.indexOf('/galeri') === 0 && path.indexOf('/galeri') === 0) {
                li.classList.add('current');
            } else if (pathname === '/kontak' && path === '/kontak') {
                li.classList.add('current');
            }
        });

        var collapsedNav = document.querySelector('.mainmenu-area .navbar-collapse.in');
        if (collapsedNav && window.jQuery) {
            jQuery(collapsedNav).collapse('hide');
        }
    };

    var isNavigating = false;

    var navigateSmoothly = function(targetUrl, pushToHistory) {
        if (isNavigating) {
            return;
        }
        isNavigating = true;

        var fadeOutPromise = new Promise(function(resolve) {
            gsap.to(mainContent, {
                opacity: 0,
                y: -8,
                duration: 0.24,
                ease: 'power2.inOut',
                onComplete: resolve
            });
        });

        var fetchPromise = fetch(targetUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function(response) {
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            var finalUrl = new URL(response.url, window.location.origin);
            if (finalUrl.origin !== window.location.origin || !isPublicPjaxPath(finalUrl.pathname)) {
                window.location.href = response.url;
                return null;
            }
            return response.text().then(function(html) {
                return { html: html, finalUrl: finalUrl };
            });
        });

        Promise.all([fadeOutPromise, fetchPromise]).then(function(results) {
            var payload = results[1];
            if (!payload) {
                return;
            }

            var parser = new DOMParser();
            var doc = parser.parseFromString(payload.html, 'text/html');
            var nextMain = doc.getElementById('sifit-main-content');

            if (!nextMain) {
                window.location.href = targetUrl;
                return;
            }

            if (typeof ScrollTrigger !== 'undefined') {
                ScrollTrigger.getAll().forEach(function(trigger) {
                    trigger.kill();
                });
            }

            document.title = doc.title || document.title;
            mainContent.innerHTML = nextMain.innerHTML;

            if (pushToHistory) {
                window.history.pushState({ sifitPjax: true, url: payload.finalUrl.href }, '', payload.finalUrl.href);
            }

            updateActiveNav(payload.finalUrl.pathname);

            if (payload.finalUrl.hash) {
                var hashTarget = document.querySelector(payload.finalUrl.hash);
                if (hashTarget) {
                    hashTarget.scrollIntoView();
                } else {
                    window.scrollTo(0, 0);
                }
            } else {
                window.scrollTo(0, 0);
            }

            if (typeof accordion === 'function') {
                accordion();
            }
            if (typeof tooltip === 'function') {
                tooltip();
            }

            skmResponsesCarousel();
            initSifitGsapAnimations();
            initSifitMicroInteractions();
            if (typeof ScrollTrigger !== 'undefined') {
                ScrollTrigger.refresh();
            }
            isNavigating = false;
        }).catch(function() {
            window.location.href = targetUrl;
        });
    };

    window.history.replaceState({ sifitPjax: true, url: window.location.href }, '', window.location.href);

    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.sifitPjax) {
            navigateSmoothly(window.location.href, false);
        } else if (isPublicPjaxPath(window.location.pathname)) {
            navigateSmoothly(window.location.href, false);
        }
    });

    document.addEventListener('click', function(e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
        }

        var link = e.target.closest('a[href]');
        if (!link) {
            return;
        }

        var href = link.getAttribute('href');
        if (!href || href.charAt(0) === '#' || link.getAttribute('target') === '_blank' || link.hasAttribute('download')) {
            return;
        }
        if (href.indexOf('mailto:') === 0 || href.indexOf('tel:') === 0 || href.indexOf('javascript:') === 0) {
            return;
        }
        if (link.hasAttribute('data-toggle') || link.hasAttribute('data-bs-toggle') || link.hasAttribute('onclick')) {
            return;
        }

        var destination;
        try {
            destination = new URL(link.href, window.location.origin);
        } catch (err) {
            return;
        }

        if (destination.origin !== window.location.origin || !isPublicPjaxPath(destination.pathname)) {
            return;
        }
        if (destination.pathname === window.location.pathname && destination.search === window.location.search && destination.hash) {
            return;
        }

        e.preventDefault();
        navigateSmoothly(destination.href, true);
    });
}

// Dom Ready Function
jQuery(document).ready(function () {
	(function ($) {
        // add your functions
        skmResponsesCarousel ();
        initSifitGsapAnimations ();
        initSifitMicroInteractions ();
        initSifitPageTransitions ();
        revolutionSliderActiver ();
        mainmenu ();
        scrollToTop ();
        search ();
        languageSwitcher ();
        selectDropdown ();
        CounterNumberChanger ();
        accordion ();
        datepicker ();
        projectMasonaryLayout ();
        priceFilter ();
        countDownTimer ();
        madicalCarousel ();
        cartTouchSpin ();
        facilitiesCarousel ();
        testimonialCarousel ();
        serviceCarousel ();
        brandCarousel ();
        prettyPhoto ();
        timepicker ();
        tooltip ();
        certificatesCarousel ();
        eventCarousel ()
  

	})(jQuery);
});



// Scroll Function
jQuery(window).scroll(function(){
	(function ($) {
	stickyHeader ()
    
	})(jQuery);
});



// Instance Of Fuction While Window Load event
jQuery(window).load(function() {
    (function($) {
        prealoader ();
        
    })(jQuery);
});
