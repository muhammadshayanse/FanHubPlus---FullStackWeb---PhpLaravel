<dialog class="fh-avatar-cropper" data-avatar-cropper aria-labelledby="fh-avatar-crop-title">
    <section class="fh-avatar-cropper__panel">
        <header class="fh-avatar-cropper__header">
            <div>
                <p class="fh-avatar-cropper__eyebrow">Profile photo</p>
                <h2 id="fh-avatar-crop-title">Crop your profile photo</h2>
                <p>Position your photo for a clear, centered avatar.</p>
            </div>
            <button type="button" class="fh-avatar-cropper__close" data-crop-cancel aria-label="Close image editor">×</button>
        </header>

        <div class="fh-avatar-cropper__content">
            <div class="fh-avatar-cropper__viewport" data-crop-viewport aria-label="Drag image to adjust circular crop">
                <img data-crop-image alt="Image crop preview" draggable="false">
                <span class="fh-avatar-cropper__frame" aria-hidden="true"></span>
            </div>

            <div class="fh-avatar-cropper__tools">
                <span class="fh-avatar-cropper__badge"><span aria-hidden="true">◉</span> Circular profile photo</span>
                <label class="fh-avatar-cropper__zoom" for="fh-avatar-zoom">
                    <span>Zoom</span><output data-crop-zoom-output>100%</output>
                    <input id="fh-avatar-zoom" type="range" min="1" max="3" step="0.01" value="1" data-crop-zoom>
                </label>
                <p class="fh-avatar-cropper__message" data-crop-message role="status" aria-live="polite">Drag the photo inside the circle. Use the slider to adjust its size.</p>
            </div>
        </div>

        <footer class="fh-avatar-cropper__footer">
            <button type="button" class="fh-avatar-cropper__cancel" data-crop-cancel>Cancel</button>
            <button type="button" class="fh-avatar-cropper__apply" data-crop-apply>Apply crop</button>
        </footer>
    </section>
</dialog>
