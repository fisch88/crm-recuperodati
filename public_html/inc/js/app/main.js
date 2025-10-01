requirejs(["lazyLoad", "domReady!"], function(LazyLoad) {
	var myLazyLoad = new LazyLoad({
		elements_selector: ".lazyload"
	});
});
