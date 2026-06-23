var loader = loader || {};
var Common = Common || {};

(function($) {
	/*----------------------------------------------------------------------
		mineLoader: loader with counter
	----------------------------------------------------------------------*/
	loader.mineLoader = function($target) {
		var PARAM = {
			$html					:	$('html'),
			$target				: $target,
			$bar					: $target.find('#Bar .progress'),
			completeFlag	: false,
			interval			: 5
		};

		/**
		 * [MineLoader constructa]
		 */
		var MineLoader = function() {
			this.param = PARAM;
			this.init();
		};

		// prototype
		var PROTO = MineLoader.prototype;

		// init
		PROTO.init = function() {

			var self = this;

			window.scrollTo(0,0);
			PARAM.$target.show();
			PARAM.$html.removeClass('load-complete');

      self.core();
		};


		// init: Initialization
		PROTO.core = function() {
			var self = this;
			Array.prototype.remove = function(element) {
				for (var i = 0; i < this.length; i++)
					if (this[i] == element) this.splice(i, 1);
			};

			function preload(images, progress) {
				var total = images.length;
				$(images).each(function() {
					var src = this;
					$('<img/>').attr('src', src).on('load', function() {
						images.remove(src);
						progress(total, total - images.length);
					});
				});
			}

			var now_percent = 0;
			var displaying_percent = 0;
			var imagesBox = [];
			$('body').find('img').each(function() {
				var src = $(this).attr('src');
				imagesBox.push(src);
			});

			preload(imagesBox, function(total, loaded) {
				now_percent = Math.ceil(100 * loaded / total);
			});

			var timer = window.setInterval(function() {
				if (displaying_percent >= 100 && PARAM.completeFlag) {
					window.clearInterval(timer);
					self.loadComplete();
				} else {
					if (displaying_percent < now_percent) {
						displaying_percent++;
						PARAM.$bar.css('width', displaying_percent + '%');
					}
				}
			}, PARAM.interval);

			setTimeout(function(){
				PARAM.$html.addClass('load-anim');
			},1200);

			setTimeout(function(){
				self.completeFlag();
			},3500);

			setTimeout(function(){
				if (displaying_percent != 100 || !PARAM.completeFlag) {
					window.clearInterval(timer);
					self.loadComplete();
				}
			},10000);
		};

		/**
		 * [completeFlag : other contents]
		 */
		PROTO.completeFlag = function() {
			PARAM.completeFlag = true;
		};


		/**
		 * [loadComplete]
		 */
		PROTO.loadComplete = function() {
			$(window).scrollTop(0);
			PARAM.$html.addClass('load-complete');

            new Common.JsScroll();
            new Common.ScrollAnim();
            new Common.JacketFixed();

			setTimeout(function(){
				PARAM.$target.remove();
			},1000);
		};

		// @return instance
		return new MineLoader();
	};


	/*----------------------------------------------------------------------
		DOM READY
	----------------------------------------------------------------------*/
	$(function(){
		loader.mineLoader($('#Loader'));
	});
}(jQuery));
