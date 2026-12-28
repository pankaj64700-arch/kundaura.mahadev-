(() => {
    function showImageFallback(image) {
        if (!image.isConnected) return;

        const fallback = document.createElement("div");
        fallback.className = (image.className ? image.className + " " : "") + "image-placeholder";
        fallback.setAttribute("role", "img");
        fallback.setAttribute("aria-label", image.alt || "Temple photograph");

        const seal = document.createElement("span");
        seal.className = "image-placeholder-seal";
        seal.setAttribute("aria-hidden", "true");
        seal.textContent = "ॐ";

        const caption = document.createElement("span");
        caption.className = "image-placeholder-caption";
        caption.textContent = image.alt || "Temple photograph";

        fallback.append(seal, caption);
        image.replaceWith(fallback);
    }

    document.querySelectorAll("img").forEach((image) => {
        if (image.complete && image.naturalWidth === 0) {
            showImageFallback(image);
            return;
        }

        image.addEventListener("error", () => showImageFallback(image), { once: true });
    });
})();