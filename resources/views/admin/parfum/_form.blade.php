@csrf
@if(isset($parfum)) @method('PUT') @endif

<div class="field">
    <label>Nama Parfum</label>
    <input type="text" name="nama_parfum" value="{{ old('nama_parfum', $parfum->nama_parfum ?? '') }}" required>
    @error('nama_parfum') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label>Kategori Aroma</label>
    <input type="text" name="kategori_aroma" value="{{ old('kategori_aroma', $parfum->kategori_aroma ?? '') }}" placeholder="mis. Floral, Woody, Citrus">
    @error('kategori_aroma') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label>Harga (Rp)</label>
    <input type="number" step="0.01" min="0" name="harga" value="{{ old('harga', $parfum->harga ?? '') }}" required>
    @error('harga') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label>Stok</label>
    <input type="number" min="0" name="stok_parfum" value="{{ old('stok_parfum', $parfum->stok_parfum ?? 0) }}" required>
    @error('stok_parfum') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label>Foto Parfum</label>

    <div style="display:flex; align-items:center; gap:16px; margin-bottom:10px;">
        <div id="fotoPreviewBox"
             style="width:96px; height:96px; border-radius:10px; overflow:hidden; flex-shrink:0;
                    background:linear-gradient(135deg, var(--pink-tint), var(--pink-light));
                    border:2px solid var(--pink); display:flex; align-items:center; justify-content:center;">
            @if (! empty($parfum) && $parfum->foto)
                <img id="fotoPreviewImg" src="{{ $parfum->foto_url }}" alt="Foto {{ $parfum->nama_parfum }}"
                     style="width:100%; height:100%; object-fit:cover; display:block;">
            @else
                <img id="fotoPreviewImg" src="" alt="" style="width:100%; height:100%; object-fit:cover; display:none;">
                <span id="fotoPreviewLetter" style="font-size:28px; font-weight:700; color:var(--maroon); opacity:0.5;">
                    {{ isset($parfum) ? strtoupper(substr($parfum->nama_parfum, 0, 1)) : '?' }}
                </span>
            @endif
        </div>

        <div style="flex:1;">
            <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" id="fotoInput">
            <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">JPG, PNG, atau WEBP, maks 2MB. Foto akan tampil di kotak pink saat kasir memilih parfum.</div>
        </div>
    </div>

    @if (! empty($parfum) && $parfum->foto)
        <label style="display:flex; align-items:center; gap:6px; font-size:13px; font-weight:500; color:var(--text-soft);">
            <input type="checkbox" name="hapus_foto" value="1" style="width:auto;">
            Hapus foto saat ini
        </label>
    @endif

    @error('foto') <div class="field-error">{{ $message }}</div> @enderror
</div>

<script>
    (function () {
        var input = document.getElementById('fotoInput');
        var img = document.getElementById('fotoPreviewImg');
        var letter = document.getElementById('fotoPreviewLetter');
        if (! input) return;

        input.addEventListener('change', function () {
            if (! input.files || ! input.files[0]) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.style.display = 'block';
                if (letter) letter.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        });
    })();
</script>

<button type="submit" class="btn-primary">Simpan</button>
<a href="{{ route('admin.parfum.index') }}" style="margin-left:12px; font-size:14px; color:var(--text-muted);">Batal</a>
