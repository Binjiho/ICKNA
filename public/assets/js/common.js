$(function (e) {
	$width = $(window).innerWidth(),
    wWidth = windowWidth();

	$(document).ready(function (e) {
        btnTop();
        layerPopup();
        fileUpload();
        datepicker();
        imgMap();
        evYear();
        tooltip();
        btnLike();
        evTooltip();
        accordion();
        mapImg();
        scrollFixed();
        
				mainVisual();
				mainNoticeRolling();
				mainSponsorRolling(); 
				subMenu();
        tabMenu();

		resEvt();
	});

	// resize
	function resEvt() {	
		subConHeight();

		if (wWidth < 769) {
			touchHelp();
			// menuLink(10);
			evTabMenu();
			mTabMenu();
			scrollEvent(200);
		} else {
						$('.js-gnb > li > ul').removeAttr('style');
            gnb();
            menuLink(100);	
						scrollEvent(150);
            $('.js-ev-tabmenu').removeAttr('style');
            $('.js-ev-tabmenu > li').off('click');
            $('.js-btn-ev-tabmenu').removeClass('on');
            $('.js-sub-menu-list ul').removeAttr('style');
            $('.js-sub-menu, .js-tab-menu, .js-btn-tab-menu + ul, .js-inner-tab-menu').removeAttr('style');
					}
		if(wWidth < 1025){
				mGnb();
				if($('.js-dim').hasClass('mobile')){
					$('.js-dim').show();
					$('html, body').addClass('ovh');
									$('#gnb').css('right','0');
				}
				$('.js-gnb > li > ul').removeAttr('style');
				$('.js-ev-tooltip').off('mouseenter mouseleave');
				$('.js-ev-tooltip, .ev-tooltip-con').removeAttr('style');
		} else {
        evTooltipEvt();
				if($('.js-dim').hasClass('mobile')){
					$('.js-dim').hide();
					$('html, body').removeClass('ovh');
				}
				$('#gnb').removeAttr('style');
				$('.js-gnb > li').removeClass('on');
		}
	}

	$(window).resize(function (e) {
		$width = $(window).innerWidth(),
		wWidth = windowWidth();
		resEvt();
	});

	$(window).scroll(function(e){
		if($(this).scrollTop() > 200){
			$('.js-btn-top').addClass('on');
		}else{
			$('.js-btn-top').removeClass('on');
		}
	});
});

function Mobile() {
  return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

function windowWidth() {
	if ($(document).innerHeight() > $(window).innerHeight()) {
		if (Mobile()) {
			return $(window).innerWidth();
		} else {
			return $(window).innerWidth() + 17;
		}
	} else {
		return $(window).innerWidth();
	}
}

function scrollEvent(int){
	$(window).scroll(function(e){
		console.log('scroll')
			$('.js-scroll-event').each(function(e){
					var top = $(this).position().top;
					if($(window).scrollTop() > top - int){
							$(this).addClass('on');
					}
			});
	});
}

function subConHeight(){
    $(document).ready(function(e){
        var subConHeight = $(window).outerHeight() - $('.js-header').outerHeight() - $('#footer').outerHeight();
        setTimeout(function(e){
            $('.main-contents').css('min-height',subConHeight);
        },100);
    });	
}

function menuLink(int){
    $('.js-gnb > li > ul > li > a').off().on('click',function(e){
        if($(this).attr('href')){
            $('html, body').removeClass('ovh');
            //$('.gnb-wrap').stop().animate({'top':'-100%'},400);
            $('html, body').stop().animate({
                scrollTop : $(this.hash).offset().top - int
            },400);
        }
    });
}

// function gnb(){
//     $('.js-gnb > li > a').off('click');
//     $('.js-gnb > li').removeClass('on');

//     $('.js-gnb > li').on('mouseenter',function(e){
//         $(this).toggleClass('on').siblings().removeClass('on');
//         if($(this).children('ul').length){
//             $('.gnb-wrap').addClass('active');
//             $(this).children('ul').stop().fadeIn(300);
//         }else{
//             $('.gnb-wrap').removeClass('active');
//             $('.js-gnb > li > ul').stop().fadeOut(100);
//         }
//         $(this).not(this).children('ul').stop().fadeOut(100);
//     });
//     $('.js-gnb').on('mouseleave',function(e){
//         $('.gnb-wrap').removeClass('active');
//         $('.js-gnb > li').removeClass('on');
//         $('.js-gnb > li > ul').stop().fadeOut(100);
//     });
// }

function gnb() {
	var max_h = 0,
        h = 0;

	$('.js-gnb > li > ul').each(function(e){
			$(this).height('');
			var h = parseInt($(this).height());
			if (max_h < h) {
				max_h = h;
			}
	});
  $('.js-gnb > li > ul').height(max_h);
	
	$('.js-gnb > li').on('mouseenter',function(e){
        $('#gnb').addClass('active');
    });
    $('.js-gnb').on('mouseleave', function(e){
        $('#gnb').removeClass('active');
    });
}

function mGnb(){
	$('.js-header').removeAttr('style');
    $('.js-gnb > li').off('mouseenter');
    $('.js-gnb').off('mouseleave');
    $('.js-gnb > li > a').off().on('click',function(e){
        if($(this).next('ul').length){
            $(this).parent('li').toggleClass('on');
            $('.js-gnb > li > a').not(this).parent('li').removeClass('on');
            $(this).next('ul').stop().slideToggle();
            $('.js-gnb > li > a').not(this).next('ul').stop().slideUp();
            return false;
        }
    });
    
    $('.js-btn-menu-open').on('click',function(e){
        $('html, body').addClass('ovh');
        $('.js-dim').addClass('mobile').stop().fadeIn(100);
        $('#gnb').stop().animate({'right':0},400); 
    });
    $('.js-btn-menu-close, .js-dim').on('click',function(e){
        $('html, body').removeClass('ovh');
        $('.js-dim').removeClass('mobile').stop().fadeOut(100);
        $('#gnb').stop().animate({'right':'-100%'},400);
    });
}

function subConHeight(){
	$(document).ready(function(e){
			var subConHeight = $(window).outerHeight() - $('.js-header').outerHeight() - $('#footer').outerHeight();
			setTimeout(function(e){
					$('.sub-contents').css('min-height',subConHeight);
			},100);
	});	
}

function mainVisual() {
	$('.js-main-visual').each(function(e){
	$(this).not('.slick-initialized').slick({
					slidesToShow: 1,
					slidesToScroll: 1,
					infinite: true,
					autoplay: true,
					autoplaySpeed: 3000,
					speed: 1000,
					fade: true,
					dots: true,
					arrows: false,
			});
	})
}

function mainNoticeRolling() {
	const $slider = $('.js-notice-rolling');

	$slider.not('.slick-initialized').slick({
		dots: false,
		arrows: true,
		prevArrow: $('.btn-notice-prev'),
		nextArrow: $('.btn-notice-next'),
		autoplay: true,
		autoplaySpeed: 3000,
		speed: 1000,
		infinite: true,
		slidesToShow: 3,
		slidesToScroll: 1,
		centerMode: false,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1,
				},
			},
			{
				breakpoint: 768,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					adaptiveHeight: true,
				},
			},
		],
	});
}

function mainSponsorRolling() {
	const $slider = $('.js-sponsor-rolling');

	$slider.not('.slick-initialized').slick({
		dots: false,
		arrows: true,
		prevArrow: $('.btn-sponsor-prev'),
		nextArrow: $('.btn-sponsor-next'),
		autoplay: true,
		autoplaySpeed: 3000,
		speed: 1000,
		infinite: true,
		slidesToShow: 5,
		slidesToScroll: 1,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 3,
					slidesToScroll: 1,
				},
			},
			{
				breakpoint: 768,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1,
				},
			},
		],
	});
}

function subMenu(){
	$('.js-btn-sub-menu').off().on('click', function (e) {
		$(this).next('ul').stop().slideToggle();
		$(this).toggleClass('on');
		$('.js-btn-sub-menu').not(this).removeClass('on').next('ul').stop().slideUp();
		return false;
	});
	$('body').off().on('click', function (e) {
		if ($('.js-sub-menu-list').has(e.target).length == 0) {
			$('.js-btn-sub-menu').removeClass('on');
			$('.js-btn-sub-menu:visible +  ul').stop().slideUp();
		}
	});
}


function btnTop(){
	$('.js-btn-top').on('click',function(e){
	  $('html, body').stop().animate({'scrollTop':0},400);
		return false;
	});
}

function touchHelp(){
	$('.scroll-x').each(function(e){
		if($(this).height() < 180){
			$(this).addClass('small');
		}
		$(this).scroll(function(e){
			$(this).removeClass('touch-help');
		});
	});
}

function fileUpload(option=null){
    $('.file-upload').each(function(e){
        $(this).parent().find('.upload-name').attr('readonly','readonly');
        $(this).on('change',function(){
            var fileName = $(this).val();
            $(this).parent().find('.upload-name').val(fileName);
        });
    });
}

function layerPopup(){
    $('.js-btn-pop-open').on('click',function(e){
        var popupTit = $(this).data('title');
        var ifrLink = $(this).parent().next().find('a').attr('href');
        $('.js-popup-wrap .popup-tit').text(popupTit);
        $('.js-popup-wrap .popup-conbox').children('iframe').attr('src',ifrLink);
        $('html, body').addClass('ovh');
        $('.js-popup-wrap').stop().fadeIn();
        return false;
    });
    $('.js-btn-pop-close').on('click',function(e){
        $('.js-popup-wrap .popup-conbox').children('iframe').attr('src','');
        $('html, body').removeClass('ovh');
        $('.js-popup-wrap').stop().fadeOut();
        $('.js-popup-view').removeClass('mobile');
        $('.js-btn-resize').removeClass('on')
        $('.js-btn-resize.pc').addClass('on');
    });
    $('.js-btn-resize').each(function(e){
        $(this).on('click',function(e){
            $(this).addClass('on').siblings().removeClass('on');
            if($(this).hasClass('pc')){
                $('.js-popup-view').removeClass('pc mobile').addClass('pc');
            }else{
                $('.js-popup-view').removeClass('pc mobile').addClass('mobile');
            }
        });
    });
}

function evYear(){
    if($('.js-ev-year').length){
        $('.js-ev-year').not('.slick-initialized').slick({
            arrows: true,
            prevArrow: $('.btn-ev-prev'),
            nextArrow: $('.btn-ev-next'),
            speed: 1000,
            infinite: false,
            slidesToShow: 5,
            slidesToScroll: 1,
            centerMode: true,
            responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            }]
        });
        $('.btn-ev-first').on('click',function(e){
            $('.js-ev-year').not('.slick-initialized').slick({
                slidesToScroll: 2,
            });
        });
    }
}

function datepicker(){
	if($('.datepicker').length){
		$('.datepicker').datepicker({
			dateFormat : "yy-mm-dd",
			dayNamesMin : ["월", "화", "수", "목", "금", "토", "일"],
			monthNamesShort : ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"],
			showMonthAfterYear: true, 
			changeMonth : true,
			changeYear : true
		});
	}
}

function imgMap(){
    $('img[usemap]').each(function(e){
        $('img[usemap]').rwdImageMaps();
    });
}

function tooltip(){
    $('.js-tooltip .ic-tooltip').on('click',function(e){
        $(this).next('.tooltip-con').stop().fadeToggle(200);
        return false;
    });
}

function btnLike(){
    $('.js-like').on('click',function(e){
        $(this).stop().toggleClass('on');
    });
}

function evTooltip(){
    $('.js-ev-tooltip').each(function(e){
        var text = $(this).text();
        $(this).append($('<span class="ev-tooltip-con">'+text+'</span>'));
    });
}
function evTooltipEvt(){    
    $('.js-ev-tooltip').each(function(e){
        $(this).on('mouseenter',function(e){
            $(this).children('.ev-tooltip-con').stop().fadeIn(200);
            $('.js-ev-tooltip').not(this).children('.ev-tooltip').stop().fadeOut(200);
        });
        $('.js-ev-tooltip').on('mouseleave',function(e){
            $(this).children('.ev-tooltip-con').stop().fadeOut(100);
        });
    });
}

function evTabMenu(){
    if($('.js-btn-ev-tabmenu').length){
        var activeCate = $('.js-btn-ev-tabmenu').next('ul').find('li.on').text();
        $('.js-btn-ev-tabmenu').off().on('click',function(e){
            $(this).toggleClass('on').next('ul').stop().slideToggle();
        });
        $('.js-ev-tabmenu > li').on('click',function(e){
            var activeCate = $(this).text();
            $('.js-btn-ev-tabmenu').text(activeCate);
            $(this).parent().stop().slideUp();
            $('.js-btn-ev-tabmenu').removeClass('on');
        });
    }
}

function accordion(){
    $('.js-acco-list .acco-tit').on('click',function(e){
        $(this).parent('li').stop().toggleClass('active');
        $(this).next('.acco-con').stop().slideToggle();
        $('.js-acco-list .acco-tit').not(this).parent('li').removeClass('active');
        $('.js-acco-list .acco-tit').not(this).next('.acco-con').stop().slideUp();
        return false;
    });
}

function mapImg(){
    $('.js-map-img li').on('mouseenter',function(e){
        var mapId = $(this).attr('id');
        $(this).parents('.js-map-img > ul').removeClass().addClass(mapId);
    }).on('mouseleave',function(e){
        $('.js-map-img > ul').removeClass();
    })
}

function scrollFixed(){
	$('.js-scroll-fixed').each(function(e){
		var fixedPosition = $('.js-scroll-fixed').offset().top;
		$(window).scroll(function(e){
			if($(window).scrollTop() + fixedPosition > $(document).height()) { 
                $('.js-scroll-fixed').addClass('fixed bottom');
            }else if(fixedPosition < $(window).scrollTop()){
                $('.js-scroll-fixed').removeClass('bottom'); 
                $('.js-scroll-fixed').addClass('fixed');
            }else{
                $('.js-scroll-fixed').removeClass('fixed bottom');
            }
		});
	});
}

function tabMenu(){
    $('.js-tab-menu').each(function(e){
        var cnt = $(this).children('li').length;
        $(this).addClass('n'+cnt+'');
    });

    var btnTabMenu = $('.js-btn-tab-menu'),
        tabMenu = $('.js-tab-menu'),
        tabCon = $('.js-tab-con');

    btnTabMenu.next('ul').children('li').off('click');
    tabMenu.children('li').off().on('click',function(e){
        var cnt = $(this).index();
        $(this).addClass('on');
        $(this).siblings().removeClass('on');
        tabCon.hide().eq(cnt).stop().fadeIn();
        $('.js-img-rolling').slick('setPosition');
        //return false;
    });
}

function mTabMenu(){
    $('.js-btn-tab-menu').each(function(e){
        var activeTab = $(this).next('ul').find('li.on > a').html();
        $(this).html(activeTab);

        $(this).off().on('click',function(e){
            $(this).toggleClass('on');
            $(this).next('ul').stop().slideToggle();
            return false;
        });
        $(this).next('ul').find('li').off().on('click',function(e){
            var currentTab = $(this).html();
            var cnt = $(this).index();
            $(this).parents('.sub-tab-wrap').find('.js-btn-tab-menu').html(currentTab);

            $(this).addClass('on');
            $(this).siblings().removeClass('on');

            $(this).parent('ul').stop().slideUp();
            $('.js-btn-tab-menu').removeClass('on');
            $('.js-tab-con').hide().eq(cnt).stop().fadeIn();
        });
    });
}

function historyScrollTypeA(){
    $(window).scroll(function() {
        $('.type1 .js-history-wrap').each(function(e){
            var scrollTop = $(window).scrollTop(),
            documentHeight = $(document).height(),
            historyHeight = $(this).height(),
            winHeight = $(window).height();

            if(scrollTop == documentHeight - winHeight){
                var totalScroll = ((scrollTop / (historyHeight - winHeight)) * 100) * 2;
                $(this).find('.js-bar').css({'height':totalScroll+'%', 'transition':'1s ease'});
            }else{
                $(this).find('.js-bar').css({'height':scrollTop - 200, 'transition':'1s ease'});
            }
        });
    });
    $(window).resize(function(e){
        $('.type1 .js-bar').css('transition','');
    });
}

function historyScrollTypeB(){
    $(window).scroll(function() {
        $('.type2 .js-history-wrap').each(function(e){
            var scrollTop = $(window).scrollTop(),
            documentHeight = $(document).height(),
            historyHeight = $(this).height(),
            winHeight = $(window).height();

            if(scrollTop == documentHeight - winHeight){
                var totalScroll = ((scrollTop / (historyHeight - winHeight)) * 100) * 2;
                $(this).find('.js-bar').css({'height':totalScroll+'%', 'transition':'0.5s ease'});
            }else{
                $(this).find('.js-bar').css({'height':scrollTop - 200, 'transition':'0.5s ease'});
            }
            $('.type2 .js-history-conbox').each(function(e){
                var conTop = $(this).offset().top;
                if(scrollTop > conTop - 200){
                    $(this).addClass('on');
                }else if(scrollTop + winHeight > documentHeight - 100){
                    $(this).addClass('on');
                }else{
                    $(this).removeClass('on');
                }
            });
        });
    });
    $(window).resize(function(e){
        $('.js-bar').css('transition','');
    });
}

function moveYearTypeC(){
    if($('.type3 .js-year').length){
        const $slider = $('.type3 .js-year');
        const $contentSlider = $('.type3 .js-history-wrap');
        const currentIndex = $slider.find('.current').index();
        $slider.slick({
            arrows: false,
            slidesToShow: 5,
            slidesToScroll: 1,
            infinite: false,
            centerMode: true,
            centerPadding: '0px',
            initialSlide: currentIndex,
            asNavFor : '.js-history-wrap',
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
        $contentSlider.not('.slick-initialized').slick({
            arrows: false,
            dots: false,
            fade: true,
            slidesToShow : 1,
            slidesToScroll : 1,
            initialSlide: currentIndex,
            adaptiveHeight: true,
            asNavFor : '.js-year',
            draggable: false,
            touchMove: false,
            swipe: false
        });

        $slider.on('afterChange', function (event, slick, currentSlide) {
            updateCurrentClass(currentSlide, slick.$slides);
        });

        function updateCurrentClass(currentSlide, slides) {
            slides.removeClass('current');
            slides.eq(currentSlide).addClass('current');
        }

        $('.type3 .js-prev2').on('click', function () {
            moveSlides(-2);
        });

        $('.type3 .js-prev').on('click', function () {
            moveSlides(-1);
        });

        $('.type3 .js-next').on('click', function () {
            moveSlides(1);
        });

        $('.type3 .js-next2').on('click', function () {
            moveSlides(2);
        });

        function moveSlides(step) {
            const slick = $slider.slick('getSlick');
            const targetSlide = slick.currentSlide + step;

            if (targetSlide < 0) {
                alert("이전 연도가 없습니다.");
            } else if (targetSlide >= slick.slideCount) {
                alert("다음 연도가 없습니다.");
            } else {
                $slider.slick('slickGoTo', targetSlide);
            }
        }

        $('.type3 .js-year a').on('click', function (e) {
            e.preventDefault();
            const targetIndex = $(this).index();
            $slider.slick('slickGoTo', targetIndex);
            $contentSlider.slick('slickGoTo', targetIndex);
        });
    }
}

function historyScrollTypeD(){
    $(window).scroll(function() {
        $('.type4 .js-history-wrap').each(function(e){
            var scrollTop = $(window).scrollTop(),
            documentHeight = $(document).height(),
            historyHeight = $(this).height(),
            winHeight = $(window).height();

            if(scrollTop == documentHeight - winHeight){
                var totalScroll = ((scrollTop / (historyHeight - winHeight)) * 100) * 2;
                $(this).find('.js-bar').css({'height':totalScroll+'%', 'transition':'1s ease'});
            }else{
                $(this).find('.js-bar').css({'height':scrollTop - 200, 'transition':'1s ease'});
            }
        });
    });
    $(window).resize(function(e){
        $('.type4 .js-bar').css('transition','');
    });
}

function moveYearTypeD(){
    if($('.type4 .js-year').length){
        const $slider = $('.type4 .js-year');
        const $contentSlider = $('.js-history-rolling');
        const currentIndex = $slider.find('.current').index();
        $slider.slick({
            arrows: false,
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: false,
            centerMode: true,
            centerPadding: '0px',
            initialSlide: currentIndex,
            asNavFor : '.js-history-rolling',
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
        $contentSlider.not('.slick-initialized').slick({
            arrows: false,
            dots: false,
            fade: true,
            slidesToShow : 1,
            slidesToScroll : 1,
            initialSlide: currentIndex,
            adaptiveHeight: true,
            asNavFor : '.js-year',
            draggable: false,
            touchMove: false,
            swipe: false
        });

        $slider.on('afterChange', function (event, slick, currentSlide) {
            updateCurrentClass(currentSlide, slick.$slides);
        });

        function updateCurrentClass(currentSlide, slides) {
            slides.removeClass('current');
            slides.eq(currentSlide).addClass('current');
        }

        $('.type4 .js-prev').on('click', function () {
            moveSlides(-1);
        });

        $('.type4 .js-next').on('click', function () {
            moveSlides(1);
        });

        function moveSlides(step) {
            const slick = $slider.slick('getSlick');
            const targetSlide = slick.currentSlide + step;

            if (targetSlide < 0) {
                alert("이전 연도가 없습니다.");
            } else if (targetSlide >= slick.slideCount) {
                alert("다음 연도가 없습니다.");
            } else {
                $slider.slick('slickGoTo', targetSlide);
            }
        }

        $('.type4 .js-year a').on('click', function (e) {
            e.preventDefault();
            const targetIndex = $(this).index();
            $slider.slick('slickGoTo', targetIndex);
            $contentSlider.slick('slickGoTo', targetIndex);
        });
    }
}