(() => {
    const dialog = document.querySelector('[data-avatar-cropper]');
    if (!dialog || typeof DataTransfer === 'undefined') return;

    const viewport = dialog.querySelector('[data-crop-viewport]');
    const image = dialog.querySelector('[data-crop-image]');
    const zoomControl = dialog.querySelector('[data-crop-zoom]');
    const zoomOutput = dialog.querySelector('[data-crop-zoom-output]');
    const message = dialog.querySelector('[data-crop-message]');
    const applyButton = dialog.querySelector('[data-crop-apply]');
    const allowedTypes = new Set(['image/jpeg', 'image/png', 'image/webp']);
    const states = new WeakMap();
    const cropState = { input: null, source: null, sourceUrl: null, naturalWidth: 0, naturalHeight: 0, zoom: 1, x: 0, y: 0, baseScale: 1, frameSize: 0, dragging: false, pointerX: 0, pointerY: 0 };

    const stateFor = (input) => {
        if (!states.has(input)) states.set(input, { acceptedFile: null, acceptedPreviewUrl: null });
        return states.get(input);
    };

    const fitImage = () => {
        const bounds = viewport.getBoundingClientRect();
        cropState.frameSize = Math.min(bounds.width, bounds.height);
        cropState.baseScale = Math.max(cropState.frameSize / cropState.naturalWidth, cropState.frameSize / cropState.naturalHeight);
        clampPosition();
        renderImage();
    };

    const clampPosition = () => {
        const scale = cropState.baseScale * cropState.zoom;
        const maxX = Math.max(0, (cropState.naturalWidth * scale - cropState.frameSize) / 2);
        const maxY = Math.max(0, (cropState.naturalHeight * scale - cropState.frameSize) / 2);
        cropState.x = Math.max(-maxX, Math.min(maxX, cropState.x));
        cropState.y = Math.max(-maxY, Math.min(maxY, cropState.y));
    };

    const renderImage = () => {
        const scale = cropState.baseScale * cropState.zoom;
        image.style.width = `${cropState.naturalWidth * scale}px`;
        image.style.height = `${cropState.naturalHeight * scale}px`;
        image.style.left = `calc(50% + ${cropState.x}px)`;
        image.style.top = `calc(50% + ${cropState.y}px)`;
        image.style.transform = 'translate(-50%, -50%)';
        zoomControl.value = String(cropState.zoom);
        zoomOutput.value = `${Math.round(cropState.zoom * 100)}%`;
    };

    const restoreAcceptedSelection = (input) => {
        const accepted = stateFor(input);
        const transfer = new DataTransfer();
        if (accepted.acceptedFile) transfer.items.add(accepted.acceptedFile);
        input.files = transfer.files;

        const preview = input.dataset.cropPreviewTarget ? document.querySelector(input.dataset.cropPreviewTarget) : null;
        const status = input.dataset.cropStatusTarget ? document.querySelector(input.dataset.cropStatusTarget) : null;
        if (preview) preview.src = accepted.acceptedPreviewUrl || preview.dataset.savedSrc || preview.dataset.originalSrc;
        if (status) status.textContent = accepted.acceptedFile ? 'Photo ready. Submit the form to save it.' : '';
        input.setCustomValidity('');
        input.setAttribute('aria-invalid', 'false');
    };

    const closeEditor = (restore = true) => {
        const input = cropState.input;
        if (restore && input) restoreAcceptedSelection(input);
        dialog.close();
        if (cropState.sourceUrl) URL.revokeObjectURL(cropState.sourceUrl);
        cropState.sourceUrl = null;
        cropState.source = null;
        cropState.input = null;
        image.removeAttribute('src');
        applyButton.disabled = false;
        applyButton.removeAttribute('aria-busy');
    };

    const openEditor = (input, file) => {
        cropState.input = input;
        cropState.source = file;
        cropState.zoom = 1;
        cropState.x = 0;
        message.textContent = 'Drag the photo inside the circle. Use the slider to adjust its size.';
        cropState.sourceUrl = URL.createObjectURL(file);

        const loadedImage = new Image();
        loadedImage.onload = () => {
            cropState.source = loadedImage;
            cropState.naturalWidth = loadedImage.naturalWidth;
            cropState.naturalHeight = loadedImage.naturalHeight;
            image.src = cropState.sourceUrl;
            dialog.showModal();
            requestAnimationFrame(fitImage);
        };
        loadedImage.onerror = () => {
            message.textContent = 'This image could not be opened. Choose another photo.';
            input.setCustomValidity('This image could not be opened. Choose another photo.');
        };
        loadedImage.src = cropState.sourceUrl;
    };

    document.querySelectorAll('[data-avatar-crop-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            if (!allowedTypes.has(file.type) || file.size > 2 * 1024 * 1024) return;

            // Keep the chosen original as a valid upload while the crop dialog is
            // open. Canceling the crop must not silently clear the selected photo.
            const accepted = stateFor(input);
            if (accepted.acceptedPreviewUrl) URL.revokeObjectURL(accepted.acceptedPreviewUrl);
            accepted.acceptedFile = file;
            accepted.acceptedPreviewUrl = URL.createObjectURL(file);
            openEditor(input, file);
        });
    });

    dialog.querySelectorAll('[data-crop-cancel]').forEach((button) => button.addEventListener('click', () => closeEditor(true)));
    dialog.addEventListener('cancel', (event) => { event.preventDefault(); closeEditor(true); });
    dialog.addEventListener('click', (event) => { if (event.target === dialog) closeEditor(true); });

    zoomControl.addEventListener('input', () => {
        cropState.zoom = Number(zoomControl.value);
        clampPosition();
        renderImage();
    });

    viewport.addEventListener('pointerdown', (event) => {
        cropState.dragging = true;
        cropState.pointerX = event.clientX;
        cropState.pointerY = event.clientY;
        viewport.classList.add('is-dragging');
        viewport.setPointerCapture(event.pointerId);
    });
    viewport.addEventListener('pointermove', (event) => {
        if (!cropState.dragging) return;
        cropState.x += event.clientX - cropState.pointerX;
        cropState.y += event.clientY - cropState.pointerY;
        cropState.pointerX = event.clientX;
        cropState.pointerY = event.clientY;
        clampPosition();
        renderImage();
    });
    const endDrag = () => { cropState.dragging = false; viewport.classList.remove('is-dragging'); };
    viewport.addEventListener('pointerup', endDrag);
    viewport.addEventListener('pointercancel', endDrag);
    viewport.addEventListener('lostpointercapture', endDrag);

    applyButton.addEventListener('click', () => {
        if (!cropState.source || !cropState.input) return;
        applyButton.disabled = true;
        applyButton.setAttribute('aria-busy', 'true');
        message.textContent = 'Preparing your cropped photo…';

        const outputSize = 512;
        const scale = cropState.baseScale * cropState.zoom;
        const sourceSize = cropState.frameSize / scale;
        const centerX = cropState.naturalWidth / 2 - cropState.x / scale;
        const centerY = cropState.naturalHeight / 2 - cropState.y / scale;
        const sourceX = Math.max(0, Math.min(cropState.naturalWidth - sourceSize, centerX - sourceSize / 2));
        const sourceY = Math.max(0, Math.min(cropState.naturalHeight - sourceSize, centerY - sourceSize / 2));
        const canvas = document.createElement('canvas');
        canvas.width = outputSize;
        canvas.height = outputSize;
        const context = canvas.getContext('2d');
        context.beginPath();
        context.arc(outputSize / 2, outputSize / 2, outputSize / 2, 0, Math.PI * 2);
        context.clip();
        context.drawImage(cropState.source, sourceX, sourceY, sourceSize, sourceSize, 0, 0, outputSize, outputSize);
        const mime = 'image/png';

        canvas.toBlob((blob) => {
            if (!blob || blob.size > 2 * 1024 * 1024) {
                message.textContent = 'The cropped image is too large. Reduce the source image size and try again.';
                applyButton.disabled = false;
                applyButton.removeAttribute('aria-busy');
                return;
            }

            const input = cropState.input;
            const croppedFile = new File([blob], 'profile-photo-cropped.png', { type: mime, lastModified: Date.now() });
            const transfer = new DataTransfer();
            transfer.items.add(croppedFile);
            input.files = transfer.files;
            const accepted = stateFor(input);
            accepted.acceptedFile = croppedFile;
            if (accepted.acceptedPreviewUrl) URL.revokeObjectURL(accepted.acceptedPreviewUrl);
            accepted.acceptedPreviewUrl = URL.createObjectURL(croppedFile);

            const preview = input.dataset.cropPreviewTarget ? document.querySelector(input.dataset.cropPreviewTarget) : null;
            const status = input.dataset.cropStatusTarget ? document.querySelector(input.dataset.cropStatusTarget) : null;
            if (preview) preview.src = accepted.acceptedPreviewUrl;
            if (status) status.textContent = 'Photo ready. Submit the form to save it.';
            input.setCustomValidity('');
            input.setAttribute('aria-invalid', 'false');
            closeEditor(false);
        }, mime);
    });
})();
