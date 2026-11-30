<div class="mp-crop-modal mp-overlay-root" id="mp-image-crop-modal" role="dialog" aria-modal="true" aria-labelledby="mp-crop-modal-title" hidden>
    <div class="mp-crop-modal-backdrop mp-overlay-backdrop" data-crop-close></div>
    <div class="mp-crop-modal-panel mp-overlay-panel">
        <header class="mp-crop-modal-header">
            <h2 id="mp-crop-modal-title" class="mp-crop-modal-title">Crop image</h2>
            <button type="button" class="mp-crop-modal-close" data-crop-close aria-label="Close">&times;</button>
        </header>
        <div class="mp-crop-modal-toolbar" id="mp-crop-aspect-toolbar" hidden>
            <p class="mp-field-hint" style="margin:0 0 0.5rem;">Banner shape</p>
            <div class="mp-crop-aspect-options" id="mp-crop-aspect-options"></div>
        </div>
        <div class="mp-crop-stage">
            <img id="mp-crop-image" src="" alt="Crop preview">
        </div>
        <footer class="mp-crop-modal-actions">
            <button type="button" class="mp-btn mp-btn-outline" data-crop-close>Cancel</button>
            <button type="button" class="mp-btn mp-btn-primary" id="mp-crop-apply">Use cropped image</button>
        </footer>
    </div>
</div>