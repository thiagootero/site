(function ($) {
	"use strict";
	$(document).ready(function () {
		thim_charity_rtl.init();
	});

	var thim_charity_rtl = {
		init: function () {
			this.generate_percent();
		},

		generate_percent      : function () {
			var percents = $('.donate_counter_percent');
			for (var i = 0; i < percents.length; i++) {
				var percent = $(percents[i]),
					percent_width = percent.attr('data-percent'),
					counter = percent.parent('.donate_counter:first'),
					counter_width = counter.outerWidth(),
					tootip = percent.find('.donate_percent_tooltip'),
					tootip_width = tootip.outerWidth();

				percent.css({
					width: percent_width + '%'
				});

				if (tootip_width / 2 >= percent.outerWidth()) {
					tootip.css({
						right: 0
					});
				} else if ((tootip_width / 2 + percent.outerWidth()) <= counter_width) {
					tootip.css({
						right: percent.outerWidth() - tootip_width / 2
					});
				} else if ((tootip_width / 2 + percent.outerWidth()) > counter_width) {
					tootip.css({
						right: (counter_width - tootip_width)
					});
				}
			}
		}
	};
})(jQuery);