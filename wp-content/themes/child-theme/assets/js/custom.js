// ============================================================== Script for map Draw Attention ============================================================== //
document.addEventListener("DOMContentLoaded", function () {
	setTimeout(function () {
		const netherlandsPath = document.querySelector('path[aria-label="Netherlands"]');

		if (netherlandsPath) {
			// Click simulation
			const clickEvent = new MouseEvent("click", {
				view: window,
				bubbles: true,
				cancelable: true
			});
			netherlandsPath.dispatchEvent(clickEvent);

			// Add class
			netherlandsPath.classList.add('hotspot-active');
			console.log("class 'hotspot-active'");
		} else {
			console.warn("Element aria-label='Netherlands' not found");
		}
	}, 1000);
});
