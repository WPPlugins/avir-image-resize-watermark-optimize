function avir_onToggleDiv(id) {
 	var div = document.getElementById(id);
    var isHidden = window.getComputedStyle(div).display === "none";
    if (isHidden) {
        div.style.display = "block";
        div.style.height = "0";
        div.style.overflow = "hidden";
        div.style.transition = "height 0.5s";
        var finalHeight = div.scrollHeight;
        div.style.height = finalHeight + "px";

        setTimeout(function () {
            var divRect = div.getBoundingClientRect();
            if (divRect.bottom > window.innerHeight) {
                var scrollY = window.scrollY || window.pageYOffset;
                var scrollAmount = divRect.bottom - window.innerHeight + 20; // Add some extra padding
                window.scrollTo({
                    top: scrollY + scrollAmount,
                    behavior: "smooth"
                });
            }
        }, 500);
    } else {
        div.style.height = "0";
        div.style.overflow = "hidden";
        div.style.transition = "height 0.5s";
        setTimeout(function () {
            div.style.display = "none";
        }, 500);
    }
}
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-avir-toggle]').forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            avir_onToggleDiv(link.getAttribute('data-avir-toggle'));
        });
    });
	var links=document.querySelectorAll('.avir-url-tip');
	links.forEach(function(link) {
		link.addEventListener('mousemove', function(event) {
			var tooltip=document.querySelector('.avir-iptooltip');
			if (!tooltip) {
				tooltip=document.createElement('div');
				tooltip.classList.add('avir-iptooltip');
				document.body.appendChild(tooltip);
			}
			tooltip.textContent=link.getAttribute('href');
			var mouseX=event.clientX;
			var mouseY=event.clientY;
			tooltip.style.left=mouseX - tooltip.offsetHeight - 50 + 'px';
			tooltip.style.top=mouseY - tooltip.offsetHeight - 10 + 'px';
		});
		link.addEventListener('mouseout', function() {
			var tooltip=document.querySelector('.avir-iptooltip');
			if (tooltip) {
				tooltip.parentNode.removeChild(tooltip);
			}
		});
	});
});
