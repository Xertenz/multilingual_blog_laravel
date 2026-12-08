export function initTinyMceWithGallery(options = {}) {
    const config = {
        selector: options.selector ?? "#description",
        images: Array.isArray(options.images) ? options.images : [],
        buttonText: options.buttonText ?? "+ Add Image",
        buttonTooltip: options.buttonTooltip ?? "Add an image from gallery",
        modalTitle: options.modalTitle ?? "Content Photo Gallery",
        defaultAlt: options.defaultAlt ?? "Content image",
        captionPlaceholder:
            options.captionPlaceholder ?? "اكتب وصف الصورة هنا...",
        wrapperClass: options.wrapperClass ?? "content-image-wrapper",
    };

    if (typeof window.tinymce === "undefined") {
        console.warn("TinyMCE is not loaded before initTinyMceWithGallery.");
        return;
    }

    const applyUpdatedImages = (payload) => {
        const data = Array.isArray(payload) ? payload[0] : payload;
        if (data && Array.isArray(data.images)) {
            config.images = data.images;
        }
    };

    window.addEventListener("gallery-images-updated", (event) => {
        applyUpdatedImages(event?.detail);
    });

    document.addEventListener("livewire:init", () => {
        if (window.Livewire?.on) {
            window.Livewire.on("gallery-images-updated", (payload) => {
                applyUpdatedImages(payload);
            });
        }
    });

    const escapeAttr = (value) => String(value ?? "").replace(/"/g, "&quot;");

    const insertImageIntoEditor = (editor, img) => {
        const safeSrc = escapeAttr(img.src);
        const safeId = escapeAttr(img.id);
        const safeAlt = escapeAttr(img.alt ?? config.defaultAlt);
        const safeCaption = String(config.captionPlaceholder);

        editor.insertContent(`
            <div class="${config.wrapperClass} my-4" style="text-align: center;">
                <figure style="display: inline-block; max-width: 100%; margin: 0 auto; vertical-align: middle;">
                    <img src="${safeSrc}"
                         data-image-id="${safeId}"
                         decoding="async"
                         loading="lazy"
                         class="content_img rounded-lg shadow-sm"
                         alt="${safeAlt}"
                         style="display: block; margin: 0 auto; height: auto;"
                    />
                    <figcaption class="image-caption mt-2 text-sm text-gray-550 italic" contenteditable="true" style="margin-top: 8px; text-align: center;">
                        ${safeCaption}
                    </figcaption>
                </figure>
            </div>
            <p>&nbsp;</p>
        `);

        editor.windowManager.close();
    };

    window.tinymce.init({
        selector: config.selector,
        license_key: "gpl",
        object_resizing: true,
        plugins: [
            "advlist",
            "autolink",
            "lists",
            "link",
            "image",
            "charmap",
            "preview",
            "anchor",
            "searchreplace",
            "visualblocks",
            "code",
            "fullscreen",
            "insertdatetime",
            "media",
            "table",
            "help",
            "wordcount",
        ],
        toolbar:
            "bold italic underline undo redo | add | fontfamily fontsize table | forecolor backcolor link unlink | image media code | alignleft aligncenter alignright | bullist numlist fullscreen",
        setup(editor) {
            editor.ui.registry.addButton("add", {
                text: config.buttonText,
                icon: "image",
                tooltip: config.buttonTooltip,
                onAction() {
                    const galleryId = `gallery-list-${editor.id}-${Date.now()}`;
                    const itemsHtml = config.images.length
                        ? config.images
                              .map(
                                  (item, index) => `
                                <div data-gallery-index="${index}"
                                     style="cursor: pointer; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; transition: all 0.2s ease; box-shadow: 0 1px 2px rgba(0,0,0,0.05);"
                                     onmouseover="this.style.borderColor='#6366f1'; this.style.transform='translateY(-2px)';"
                                     onmouseout="this.style.borderColor='#cbd5e1'; this.style.transform='translateY(0)';">
                                    <div style="width: 100%; height: 90px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                        <img src="${escapeAttr(
                                            item.src
                                        )}" style="width: 100%; height: 100%; object-fit: cover;" />
                                    </div>
                                    <div style="padding: 6px; text-align: center; font-size: 11px; color: #64748b; font-weight: 500;">
                                        ID: ${escapeAttr(item.id)}
                                    </div>
                                </div>
                            `
                              )
                              .join("")
                        : `<p style="grid-column: 1 / -1; text-align: center; color: #64748b; font-size: 13px; padding: 20px;">No images available in gallery.</p>`;

                    const html = `
                        <div style="padding: 10px; font-family: Inter, sans-serif;">
                            <h3 style="font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 12px;">Available Images</h3>
                            <div id="${galleryId}" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 12px; max-height: 350px; overflow-y: auto; padding: 4px;">
                                ${itemsHtml}
                            </div>
                        </div>
                    `;

                    editor.windowManager.open({
                        title: config.modalTitle,
                        size: "normal",
                        body: {
                            type: "panel",
                            items: [
                                {
                                    type: "htmlpanel",
                                    html,
                                },
                            ],
                        },
                        buttons: [
                            {
                                text: "Close",
                                type: "cancel",
                            },
                        ],
                    });

                    setTimeout(() => {
                        const container = document.getElementById(galleryId);
                        if (!container) return;

                        container
                            .querySelectorAll("[data-gallery-index]")
                            .forEach((el) => {
                                el.addEventListener("click", () => {
                                    const idx = Number(
                                        el.getAttribute("data-gallery-index")
                                    );
                                    const selected = config.images[idx];
                                    if (selected) {
                                        insertImageIntoEditor(editor, selected);
                                    }
                                });
                            });
                    }, 0);
                },
            });
        },
    });
}

if (typeof window !== "undefined") {
    window.initTinyMceWithGallery = initTinyMceWithGallery;
}
