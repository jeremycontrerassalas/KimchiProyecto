document.addEventListener('DOMContentLoaded', () => {
    const lightbox = document.getElementById('galleryLightbox');

    if (lightbox) {
        lightbox.addEventListener('show.bs.modal', event => {
            const trigger = event.relatedTarget;
            const image = trigger?.closest('.gallery-card')?.dataset?.image;
            const title = trigger?.closest('.gallery-card')?.dataset?.title;

            const lightboxImage = document.getElementById('galleryLightboxImage');
            const lightboxTitle = document.getElementById('galleryLightboxTitle');

            if (lightboxImage && image) {
                lightboxImage.src = image;
            }

            if (lightboxTitle && title) {
                lightboxTitle.textContent = title;
            }
        });
    }
});
