/*!
 * Lemonade Photo Gallery
 *
 * Sestavuje PhotoSwipe s volitelnym automatickym prehravanim
 */
import PhotoSwipeLightbox from "photoswipe/lightbox";
import PhotoSwipeAutoplay from "@johnnyxlemonade/photoswipe-autoplay";
import "photoswipe/style.css";
import "@johnnyxlemonade/photoswipe-autoplay/photoswipe-autoplay.css";
import "../../scss/components/photo-gallery-lightbox.scss";

/** @type {WeakMap<HTMLElement, { lightbox: PhotoSwipeLightbox, autoplay: PhotoSwipeAutoplay }>} */
const galleries = new WeakMap();

/**
 * Vytvori lightbox pro jednu galerii
 *
 * @param {HTMLElement} gallery
 * @param {HTMLAnchorElement[]} items
 * @returns {PhotoSwipeLightbox}
 */
function createLightbox(gallery, items) {
    return new PhotoSwipeLightbox({
        gallery,
        children: items,
        pswpModule: () => import("photoswipe"),
        closeTitle: gallery.dataset.popupClose,
        zoomTitle: gallery.dataset.popupZoom,
        arrowPrevTitle: gallery.dataset.popupPrevious,
        arrowNextTitle: gallery.dataset.popupNext,
        errorMsg: gallery.dataset.popupError,
        bgOpacity: 0.94,
        showHideAnimationType: "fade",
        showAnimationDuration: 220,
        hideAnimationDuration: 180,
        padding: { top: 24, right: 24, bottom: 24, left: 24 },
    });
}

/**
 * Vytvori autoplay ovladani lightboxu
 *
 * @param {PhotoSwipeLightbox} lightbox
 * @param {HTMLElement} gallery
 * @returns {PhotoSwipeAutoplay}
 */
function createAutoplay(lightbox, gallery) {
    return new PhotoSwipeAutoplay(lightbox, {
        interval: 5000,
        autoStart: gallery.dataset.autoplayAutoStart === "true",
        loop: gallery.dataset.autoplayLoop !== "false",
        progressBar: gallery.dataset.autoplayProgressBar !== "false",
        countdown: true,
        playTitle: gallery.dataset.popupAutoplayStart ?? "Start autoplay",
        pauseTitle: gallery.dataset.popupAutoplayPause ?? "Pause autoplay",
    });
}

/**
 * Inicializuje jednu galerii
 *
 * @param {HTMLElement} gallery
 * @returns {void}
 */
export function initialize(gallery) {
    if (galleries.has(gallery)) return;

    const items = [...gallery.querySelectorAll(":scope > a")].filter(
        (item) => item instanceof HTMLAnchorElement,
    );
    if (items.length === 0) return;

    const lightbox = createLightbox(gallery, items);
    const autoplay = createAutoplay(lightbox, gallery);
    lightbox.init();
    galleries.set(gallery, { lightbox, autoplay });
}

/**
 * Zrusi instanci odebirane galerie
 *
 * @param {HTMLElement} gallery
 * @returns {void}
 */
export function remove(gallery) {
    const instance = galleries.get(gallery);
    if (instance === undefined) return;

    instance.autoplay.destroy();
    instance.lightbox.destroy();
    galleries.delete(gallery);
}
