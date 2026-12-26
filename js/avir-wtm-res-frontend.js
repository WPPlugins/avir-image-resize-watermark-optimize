function avir_image_lightbox(trig_class) {
    var lightboxImages=document.querySelectorAll(trig_class);
    var lightbox=document.createElement('div');
    lightbox.classList.add('avir-imlbox');
    document.body.appendChild(lightbox);
    var lightboxContent=document.createElement('div');
    lightboxContent.classList.add('avir-imlbox-content');
    lightbox.appendChild(lightboxContent);
    var closeButton=document.createElement('span');
    closeButton.classList.add('avir-imlbox-close');
    closeButton.innerHTML='';
    lightbox.appendChild(closeButton);
    var lightboxImage=document.createElement('img');
    lightboxImage.classList.add('avir-imlbox-image');
    lightboxContent.appendChild(lightboxImage);
	lightboxImages.forEach(function(image) {
        if (image.classList.contains("avir-rnw-no-lightbox")) return;
        image.addEventListener('click', function(event) {
            if (event.target === lightboxImage) {
                closeLightbox();
            } else {
                lightboxImage.src=image.src;
                lightbox.style.display='block';
				lightboxImage.classList.add('avir-imlbox-mn');
                lightboxImage.classList.remove('avir-imlbox-mf');
            }
        });
       image.classList.add('avir-imlbox-mf');
    });
 	function closeLightbox() {
        lightbox.style.display='none';
		lightboxImage.classList.remove('avir-imlbox-mn');
        lightboxImage.classList.add('avir-imlbox-mf');
    }
    function handleKeydown(event) {
        if (event.key === 'Escape') {
            closeLightbox();
        }
    }
    closeButton.addEventListener('click', function() {
        closeLightbox();
    });
    document.addEventListener('keydown', handleKeydown);
    lightboxImage.addEventListener('click', function(event) {
        closeLightbox();
    });
}