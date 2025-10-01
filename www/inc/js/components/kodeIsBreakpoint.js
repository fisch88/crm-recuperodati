define(["jquery"], function($) {
	var isBreakpoint = {
		is: function(alias) {
			return jQuery('.device-' + alias).is(':visible');
		},
		current: function() {
			return jQuery('.is-breakpoint:visible').data('breakpoint');
		}
	};

	return isBreakpoint;
});