(function($){
	"use strict";
	setTimeout(function(){
		$('.blog #main .archive-content,.archive #main .archive-content,.category #main .archive-content,.search #main .archive-content').isotope({
			itemSelector   : 'article',
			percentPosition: true,
			masonry        : {
				columnWidth: 'article',
				fitWidth   : false
			}
		});
	 }, 1000);
		
})(jQuery);