<!-- Crop gambar banner sebelum diunggah (dipakai di Tambah & Edit Banner) -->
<link rel="stylesheet" href="/App/Public/vendor/cropperjs/cropper.min.css">
<style>
    .banner-crop { margin-top: 12px; }
    .banner-crop-stage { max-height: 420px; }
    .banner-crop-stage img { display: block; max-width: 100%; }
    .banner-crop-tools { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 10px; }
    .banner-crop-tools button { padding: 8px 14px; border: 1px solid #2458b8; border-radius: 8px; background: #fff; color: #2458b8; font-weight: 600; cursor: pointer; }
    .banner-crop-tools label { display: flex; gap: 6px; align-items: center; font-size: 13px; }
    .banner-crop-tools label input { width: auto; }
</style>
<div class="banner-crop" id="bannerCrop" hidden>
    <div class="banner-crop-stage"><img id="bannerCropImage" alt="Gambar yang akan dipotong"></div>
    <div class="banner-crop-tools">
        <button type="button" data-crop="in">Perbesar</button>
        <button type="button" data-crop="out">Perkecil</button>
        <button type="button" data-crop="reset">Ulangi</button>
        <label><input type="checkbox" id="bannerNoCrop"> Pakai gambar asli (tanpa crop)</label>
    </div>
    <small>Geser kotak atau tarik sudutnya. Ukuran banner: 1600 &times; 600.</small>
</div>
<script src="/App/Public/vendor/cropperjs/cropper.min.js"></script>
<script>
(() => {
    const input = document.querySelector('.admin-banner-form input[name="gambar"]');
    const form = input.form;
    const box = document.getElementById('bannerCrop');
    const image = document.getElementById('bannerCropImage');
    const noCrop = document.getElementById('bannerNoCrop');
    let cropper = null;

    input.closest('.admin-banner-form-group').appendChild(box);

    input.addEventListener('change', () => {
        if (cropper) { cropper.destroy(); cropper = null; }
        const file = input.files[0];
        box.hidden = !file || typeof Cropper === 'undefined';
        if (box.hidden) return;
        noCrop.checked = false;
        URL.revokeObjectURL(image.src);
        image.src = URL.createObjectURL(file);
        cropper = new Cropper(image, { aspectRatio: 1600 / 600, viewMode: 1, autoCropArea: 1, background: false });
    });

    box.addEventListener('click', (e) => {
        const action = e.target.dataset.crop;
        if (!cropper || !action) return;
        if (action === 'reset') cropper.reset(); else cropper.zoom(action === 'in' ? 0.1 : -0.1);
    });
    noCrop.addEventListener('change', () => noCrop.checked ? cropper.disable() : cropper.enable());

    // Saat disimpan, file asli diganti dengan hasil crop.
    let busy = false;
    form.addEventListener('submit', (e) => {
        if (busy) { e.preventDefault(); return; }
        if (!cropper || noCrop.checked) return;
        e.preventDefault();
        busy = true;
        const width = Math.max(1, Math.min(1600, Math.round(cropper.getData().width)));
        cropper.getCroppedCanvas({ width, height: Math.round(width * 600 / 1600), fillColor: '#fff', imageSmoothingQuality: 'high' })
            .toBlob((blob) => {
                if (!blob) { busy = false; alert('Gambar gagal dipotong. Centang "Pakai gambar asli" lalu coba lagi.'); return; }
                const data = new DataTransfer();
                data.items.add(new File([blob], 'banner.jpg', { type: 'image/jpeg' }));
                input.files = data.files;
                form.submit();
            }, 'image/jpeg', 0.9);
    });
})();
</script>
