var v = !("IntersectionObserver" in window) ? "8.15.0" : "11.0.6";
var require = {
	"baseUrl": assets_path + "js",
	"deps": ["main", "bootstrap"],
	"packages": [{
		name: 'moment',
		location: 'components',
		main: 'moment'
	}],
	"paths": {
		bootstrap: ["//stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.bundle.min", "components/bootstrap.bundle.min"],
		bootstrapCustomFileInput: ["//cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min", "components/bs-custom-file-input.min"],
		bootstrapTypeahead: 'components/bootstrap.typeahead.min',
		chart: ["https://cdn.jsdelivr.net/npm/chart.js@2.8.0/dist/Chart.min", "components/Chart.min"],
		ckeditor: ["https://cdn.ckeditor.com/ckeditor5/12.4.0/classic/ckeditor", "components/ckeditor"],
		datepicker: "components/datepicker.min",
		jquery: ["//cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min", "components/jquery-3.3.1.min"],
		lazyLoad: ["//cdnjs.cloudflare.com/ajax/libs/vanilla-lazyload/" + v + "/lazyload.min", "components/lazyload-" + v + ".min"],
		kodeIsBreakpoint: "components/kodeIsBreakpoint",
		main: "app/main",
		slick: ["//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min", "components/slick.min"]
	},
	"shim": {
		bootstrap: ["jquery"],
		bootstrapCustomFileInput: ["jquery"],
		bootstrapTypeahead: ["jquery"],
		datepicker: ["jquery"],
		kodeIsBreakpoint: ["jquery"],
		slick: ["jquery"]
	}
};
