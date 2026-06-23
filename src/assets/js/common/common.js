var Common = Common || {};

(function($){

/*----------------------------------------------------------------------
	ModeChange ウィンドウ幅判別
----------------------------------------------------------------------*/
(function () {
	var p = ModeChange.prototype;

	// init
	function ModeChange() {
		this._init();
	}

	p._init = function () {

		$(window).on('orientationchange resize',function() {
			bodyAddClass(window.innerWidth);
		});

		var bodyAddClass = function(w){
			if(w === undefined || w > 767){
				$('html').removeClass('mode-sp');
				$('html').addClass('mode-pc');
			} else {
				$('html').removeClass('mode-pc');
				$('html').addClass('mode-sp');
			}
		};

		bodyAddClass(window.innerWidth);

	};

	Common.ModeChange = ModeChange;
}());


/*----------------------------------------------------------------------
	ページ内スクロール
----------------------------------------------------------------------*/
(function () {
	var p = JsScroll.prototype;

  var $obj = {
    target	: $('.js-scroller'),
		header	: $('.g-header')
  };
  var conf = {
    _href : '',
    _adjust : 0,
    _adjust_pc : 75,
    _adjust_sp : 40
  };

	// init
	function JsScroll() {
		this._init();
	}

	p._init = function () {

    $obj.target.on('click',function(){
			if($('html').hasClass('mode-pc')) {
				conf._adjust = conf._adjust_pc * -1;
			} else {
				conf._adjust = conf._adjust_sp * -1;
			}

			conf._href = $(this).attr('href');

			if(!conf._href.indexOf('#')) {
				$(conf._href).velocity("scroll", { duration: 400, offset: conf._adjust, easing: "ease-in-out" });

				$obj.header.removeClass('is-open');

				return false;
			}
		});
	};

	Common.JsScroll = JsScroll;
}());


/*----------------------------------------------------------------------
	SpMenu
----------------------------------------------------------------------*/
(function () {
	var p = SpMenu.prototype;

  var $obj = {
    trigger	: $('.g-header .g-header__menubtn'),
		target	: $('.g-header'),
		gnav		: $('.g-header__gnav')
  };

	var conf = {
		_open_class 	: 'is-open',
		_fix_class 		: 'is-fixed',
		_fadein_class	: 'is-fadein'
	};

	// init
	function SpMenu() {
		this._init();
	}

	p._init = function () {
		this._scroll();
		$(window).on('scroll orientationchange resize',function() {
			p._scroll();
		});

		$obj.trigger.on('click',function(){

			if($obj.target.hasClass(conf._open_class)) {
				$obj.target.removeClass(conf._open_class);
			} else {
				$obj.gnav.scrollTop(0);
				$obj.target.addClass(conf._open_class);
			}

			return false;
		});

	};

	p._scroll = function () {
		if($(window).scrollTop() > 0) {
			$obj.target.addClass(conf._fix_class);
		} else {
			$obj.target.removeClass(conf._fix_class);
		}

		if($(window).scrollTop() > 100) {
			$obj.target.addClass(conf._fadein_class);
		} else {
			$obj.target.removeClass(conf._fadein_class);
		}
	};

	Common.SpMenu = SpMenu;
}());


/*----------------------------------------------------------------------
	ScrollAnim
----------------------------------------------------------------------*/
(function () {
	var p = ScrollAnim.prototype;

  var $obj = {
    target	: $('.section-deg')
  };

	var conf = {
		_animate_class	:	'is-animate',
		_animated_class	:	'is-animated'
	};

	// init
	function ScrollAnim() {
		if(!$obj.target.length) {
			return false;
		}

		this._init();
	}

	p._init = function () {
		$obj.target.each(function(){
			$(this).addClass(conf._animate_class);
		});

		this._scroll();
		$(window).on('scroll orientationchange resize',function() {
			p._scroll();
		});
	};

	p._scroll = function () {
		var _top = $(window).scrollTop();

		$obj.target.each(function(){
			if(_top > $(this).offset().top - ($(window).height() / 1.5) && !$(this).hasClass(conf._animated_class)) {
				$(this).addClass(conf._animated_class);
			}
		});

	};

	Common.ScrollAnim = ScrollAnim;
}());


/*----------------------------------------------------------------------
	InfoMore
----------------------------------------------------------------------*/
(function () {
	var p = InfoMore.prototype;

  var $obj = {
    target	: $('.sec-info .sec-info__list .sec-info__list-txt')
  };

	var conf = {
		_trigger	:	'.sec-info__list-btn',
		_target		:	'.sec-info__list-inner',
		_open			: 'is-open'
	};

	// init
	function InfoMore() {
		if(!$obj.target.length) {
			return false;
		}

		this._init();
	}

	p._init = function () {
		$obj.target.each(function(){
			var $this = $(this);
			var $trigger = $(this).find(conf._trigger);
			var $target = $(this).find(conf._target);

			if($trigger.length) {
				$trigger.find('a').on('click',function(){
					if($this.hasClass(conf._open)) {
						$target.slideUp();
					} else {
						$target.slideDown();
					}

					$this.toggleClass(conf._open);

					return false;
				});
			}

		});
	};

	Common.InfoMore = InfoMore;
}());


/*----------------------------------------------------------------------
	LiveMore
----------------------------------------------------------------------*/
(function () {
	var p = LiveMore.prototype;

  var $obj = {
		target				: $('.sec-live .sec-live__list .sec-live__list-txt'),
		past					:	$('.sec-live .sec-live__past'),
		trigger_past	: $('.sec-live__past-btn a'),
		target_past		: $('.sec-live__past-inner')
  };

	var conf = {
		_trigger			:	'.sec-live__list-btn',
		_target				:	'.sec-live__list-inner',
		_open					: 'is-open',
		_adjust 			: 0,
		_adjust_pc 		: 75,
		_adjust_sp 		: 40
	};

	// init
	function LiveMore() {
		if(!$obj.target.length) {
			return false;
		}

		this._init();
	}

	p._init = function () {
		$obj.target.each(function(){
			var $this = $(this);
			var $trigger = $(this).find(conf._trigger);
			var $target = $(this).find(conf._target);

			if($trigger.length) {
				$trigger.find('a').on('click',function(){
					if($this.hasClass(conf._open)) {
						$target.slideUp();

						if($('html').hasClass('mode-pc')) {
							conf._adjust = conf._adjust_pc * -1;
						} else {
							conf._adjust = conf._adjust_sp * -1;
						}
						$this.velocity("scroll", { duration: 400, offset: conf._adjust, easing: "ease-in-out" });
					} else {
						$target.slideDown();
					}

					$this.toggleClass(conf._open);

					return false;
				});
			}
		});

		if($obj.trigger_past.length) {
			$obj.trigger_past.on('click',function(){
				if($obj.past.hasClass(conf._open)) {
					$obj.target_past.slideUp();

					if($('html').hasClass('mode-pc')) {
						conf._adjust = conf._adjust_pc * -1;
					} else {
						conf._adjust = conf._adjust_sp * -1;
					}
					$obj.past.velocity("scroll", { duration: 400, offset: conf._adjust, easing: "ease-in-out" });
				} else {
					$obj.target_past.slideDown();
				}

				$obj.past.toggleClass(conf._open);

				return false;
			});
		}
	};

	Common.LiveMore = LiveMore;
}());



/*----------------------------------------------------------------------
	GoodsSlider
----------------------------------------------------------------------*/
(function () {
	var p = GoodsSlider.prototype;

  var $obj = {
    target	: $('.sec-goods .sec-goods__list')
  };

	// init
	function GoodsSlider() {
		if(!$obj.target.length) {
			return false;
		}

		this._init();
	}

	p._init = function () {
		$obj.target.slick({
			autoplay: true,
			autoplaySpeed: 5000,
			pauseOnFocus: false,
			pauseOnHover: false,
			pauseOnDotsHover: false,
			dots: false,
			arrows: false,
			infinite: true,
			speed: 500,
			fade: false,
			cssEase: 'ease-in-out',
			slidesToShow: 3,
			slidesToScroll: 1,
			swipe: true,

			responsive: [{
				breakpoint: 768,
				settings: {
					arrow: false,
					centerMode: true,
					centerPadding:'12%',
					slidesToShow: 1,
					slidesToScroll: 1
				}
			}]
		});
	};

	Common.GoodsSlider = GoodsSlider;
}());


/*----------------------------------------------------------------------
	Mail
----------------------------------------------------------------------*/
(function () {
	var p = Mail.prototype;

  var $obj = {
		form					: $('#form'),
		send					: $('#form .sec-contact__btn input'),
		back					: $('#contact .form-btn__btn--input input'),
		ajaxResponse	: $('#contact-response'),
		comp_area			: $('#contact .comp-area'),
		loader				: $('#contact .sec-contact__loader'),
		_token				: $('#token')
  };

	var conf = {
		_input_data			: {},
		_check_input		: ['item','kname','email','message'],
		_adjust : 0,
		_adjust_pc : 75,
		_adjust_sp : 40
	};

	// init
	function Mail() {
		this._init();
	}

	p._init = function () {
		p._token();

		//inputチェック
		_input_checked();

		$obj.form.find('input[type="text"], textarea').on('keyup keypress click',function(){
			conf._input_data[$(this).attr('name')] = $(this).val();
			_input_checked();
		});

		$obj.form.find('input[name="item"]').on('change',function(){
			conf._input_data[$(this).attr('name')] = $(this).val();
			_input_checked();
		});

		// 入力チェック
		function _input_checked() {
			var _check = true;

			$.each(conf._check_input, function(index, elem) {
				var _trim_txt = conf._input_data[elem];
				if(_trim_txt) {
					_trim_txt = _trim_txt.replace(/^\s+|\s+$/g, "");
					conf._input_data[elem] = _trim_txt;
				}

				if(!_trim_txt) {
					_check = false;
				}

				if(_check) {
					if(elem == 'email') {
						if(_trim_txt.match(/.+@.+\..+/) == null){
							_check = false;
						}
					}
				}
			});

			if(_check) {
				$obj.send.prop("disabled", false);
			} else {
				$obj.send.prop("disabled", true);
			}
		}

		$obj.send.on('click',function(e){
			e.preventDefault();

			$obj.send.off('click');

			$obj.form.velocity({ opacity: 0 }, { duration: 400, easing: "ease-in-out", complete: function(){
					$obj.loader.fadeIn();
					p._send();
				}
			});
		});
	};

	p._send = function () {
		if($('html').hasClass('mode-pc')) {
			conf._adjust = conf._adjust_pc * -1;
		} else {
			conf._adjust = conf._adjust_sp * -1;
		}
		$("#contact").velocity('stop');
		$("#contact").velocity('scroll', { duration: 400, offset: conf._adjust, easing: "ease-in-out" });

		var _json = {};
		_json.item = $('#item input[name="item"]:checked').val();
		_json.kname = $('#kname').val();
		_json.fname = $('#fname').val();
		_json.email = $('#email').val();
		_json.tel = $('#tel').val();
		_json.message = $('#message').val();
		_json.token = $('#token').val();

		$.ajax({
			type: 'POST',
			url: 'assets/lib/contact.php',
			dataType: 'json',
			data: _json,
			cache: false,
			beforeSend: function() {
				//$obj.submit.remove();
			},
			success: function(result) {
				var message = '';

				if(result.sendstatus == 1) {
					message += '<p class="hdg">内容は送信されました。</p>';
					message += '<p class="txt">お問い合わせいただきありがとうございました。</p>';
					message += '<p class="txt">スタッフよりご連絡差し上げますのでしばらくお待ち下さい。</p>';
				} else if(result.sendstatus == 2) {
					message += '<p class="hdg">内容は送信されませんでした。</p>';
					message += '<p class="txt">時間を置いて再度お試しください。</p>';
				} else {
					message += '<p class="hdg">サーバーエラーにより送信されませんでした。</p>';
					message += '<p class="txt">時間を置いて再度お試しください。</p>';
				}

				$obj.loader.fadeOut();
				$obj.form.hide().css({opacity: 1});
				$obj.ajaxResponse.html(message);
				$obj.comp_area.stop().fadeIn();

				$obj.back.on('click',function(e){
					e.preventDefault();

					$obj.back.off('click');
					_input_checked();
					$("#contact").velocity('stop');
					$obj.comp_area.stop().fadeOut(function(){
						$obj.form.fadeIn();
						p._init();
					});
				});
			}
		});

		// 入力リセット
		function _input_checked() {
			// 一旦値をセット
			$obj.form.find('input[type="text"], textarea').each(function(){
				$(this).val('');
			});

			$obj.form.find('input[name="item"]').each(function(){
				conf._input_data[$(this).attr('name')] = '';
				$(this).prop('checked', false);
			});
		}

	};

	p._token = function () {

		$.ajax({
			type: 'POST',
			url: 'assets/lib/token.php',
			dataType: 'json',
			cache: false,
			beforeSend: function() {
				//$obj.submit.remove();
			},
			success: function(token) {
				$obj._token.val(token);
			}
		});
	};

	Common.Mail = Mail;
}());

/*----------------------------------------------------------------------
JacketFixed
----------------------------------------------------------------------*/
(function () {
    var p = JacketFixed.prototype;

    var $obj = {
        target: $(".sec-discography__jacket")
    };

    var conf = {
        _offset: 80
    };

    // init
    function JacketFixed() {
        if (!$obj.target.length) {
            return false;
        }

        p._init();
    }

    p._init = function () {

        $('.sec-discography__jacket').each(function(){
            var _mode;
            var $sidebar = new StickySidebar(this, {
                topSpacing: conf._offset,
                bottomSpacing: 20,
                containerSelector: '.sec-discography__contents',
                innerWrapperSelector: '.sidebar__inner'
            });

            if ($('html').hasClass("mode-pc")) {
                _mode = 'mode-pc';
            } else {
                _mode = 'mode-sp';

                // Sticky Sidebar無効化
                $sidebar.destroy();
            }

            $(window).on("scroll orientationchange resize", function () {
                if (!$('html').hasClass(_mode)) {
                    if ($('html').hasClass("mode-pc")) {
                        // Sticky Sidebar有効化
                        $sidebar.initialize();
                    } else {
                        // Sticky Sidebar無効化
                        $sidebar.destroy();
                    }
                }

                if ($('html').hasClass("mode-pc")) {
                    _mode = 'mode-pc';
                } else {
                    _mode = 'mode-sp';
                }

            });
        });
    };

    Common.JacketFixed = JacketFixed;
})();

/*----------------------------------------------------------------------
	DOM READY
----------------------------------------------------------------------*/
    jQuery(function () {
        new Common.ModeChange();
        //new Common.JsScroll();
        new Common.SpMenu();
        //new Common.ScrollAnim();
        new Common.InfoMore();
        new Common.LiveMore();
        new Common.GoodsSlider();
        new Common.Mail();
        //new Common.JacketFixed();
    });

}(jQuery));
