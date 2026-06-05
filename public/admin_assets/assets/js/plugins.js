!(function() {
	var hasAny = document.querySelectorAll("[toast-list]").length || document.querySelectorAll("[data-choices]").length || document.querySelectorAll("[data-provider]").length;
	if (!hasAny) return;
	var insertScript = function(src) {
		var s = document.createElement('script');
		s.src = src;
		s.async = false; // preserve execution order
		document.head.appendChild(s);
	};
	// Add Toastify, Choices and Flatpickr dynamically instead of using document.write
	insertScript('https://cdn.jsdelivr.net/npm/toastify-js');
	insertScript('/admin_assets/assets/libs/choices.js/public/assets/scripts/choices.min.js');
	insertScript('/admin_assets/assets/libs/flatpickr/flatpickr.min.js');
})();