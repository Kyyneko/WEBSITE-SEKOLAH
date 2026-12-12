<div id="facility-photo-preview" class="mt-3" @if (!$showPlaceholder) hidden @endif>
    <p class="fw-semibold mb-2">Pratinjau foto</p>
    <x-facility-photo :path="$path" alt="Pratinjau foto fasilitas" variant="preview" image-id="facility-preview-image" />
    <button type="button" id="cancel-facility-photo" class="btn btn-sm btn-outline-secondary mt-2" hidden>
        Batalkan pilihan foto
    </button>
</div>

@push('scripts')
    <script>
        (() => {
            const input = document.getElementById('photo');
            const preview = document.getElementById('facility-preview-image');
            const panel = document.getElementById('facility-photo-preview');
            const label = document.getElementById('fileLabel');
            const defaultLabel = label.textContent;
            const cancel = document.getElementById('cancel-facility-photo');
            const showPlaceholder = @js($showPlaceholder);
            let previewUrl;

            function updatePreview() {
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                const file = input.files[0];
                previewUrl = file ? URL.createObjectURL(file) : null;
                const src = previewUrl || preview.dataset.originalSrc;

                if (src) {
                    preview.hidden = false;
                    preview.src = src;
                } else {
                    preview.removeAttribute('src');
                    preview.hidden = true;
                }

                panel.hidden = !file && !showPlaceholder;
                cancel.hidden = !file;
                label.textContent = file ? file.name : defaultLabel;
            }

            input.addEventListener('change', updatePreview);
            cancel.addEventListener('click', () => {
                input.value = '';
                updatePreview();
            });
        })();
    </script>
@endpush
