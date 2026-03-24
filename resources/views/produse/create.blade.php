@extends('layouts.app')

@section('title', 'Adaugă Produs')

@section('content')
<style>
    .form-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); padding: 2rem; max-width: 650px; margin: 0 auto; }
    .form-card h2 { font-size: 1.4rem; color: #1a1a2e; margin-bottom: 1.5rem; padding-bottom: .75rem; border-bottom: 2px solid #e5e7eb; }
    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; font-weight: 600; font-size: .9rem; color: #374151; margin-bottom: .4rem; }
    .form-group input, .form-group select { width: 100%; padding: .6rem .9rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: .95rem; transition: border-color .2s, box-shadow .2s; }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.15); }
    .form-group .hint { font-size: .8rem; color: #6b7280; margin-top: .3rem; }
    .field-error { color: #dc2626; font-size: .82rem; margin-top: .3rem; }
    .star-group { display: flex; gap: .5rem; }
    .star-group input[type=radio] { display: none; }
    .star-group label { font-size: 1.8rem; color: #d1d5db; cursor: pointer; transition: color .15s; }
    .star-group input[type=radio]:checked ~ label,
    .star-group label:hover,
    .star-group label:hover ~ label { color: #f59e0b; }
    /* Reverse trick for star fill */
    .star-group { flex-direction: row-reverse; justify-content: flex-end; }
    .star-group label:hover, .star-group label:hover ~ label,
    .star-group input:checked ~ label { color: #f59e0b; }
    .form-actions { display: flex; gap: .8rem; margin-top: 1.5rem; }
    .preview-box { margin-top: .6rem; }
    .preview-box img { max-width: 120px; border-radius: 6px; box-shadow: 0 1px 5px rgba(0,0,0,.1); display: none; }
</style>

<div class="form-card">
    <h2>➕ Adaugă Produs Nou</h2>

    <form action="{{ route('produse.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="nume">Nume produs *</label>
            <input type="text" id="nume" name="nume" value="{{ old('nume') }}" required maxlength="255" placeholder="ex: Laptop ASUS">
            @error('nume') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="pret">Preț (RON) *</label>
            <input type="number" id="pret" name="pret" value="{{ old('pret') }}" required min="0" step="0.01" placeholder="0.00">
            @error('pret') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="cantitate">Cantitate *</label>
            <input type="number" id="cantitate" name="cantitate" value="{{ old('cantitate', 1) }}" required min="0">
            @error('cantitate') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="producator">Producător *</label>
            <input type="text" id="producator" name="producator" value="{{ old('producator') }}" required maxlength="255" placeholder="ex: ASUS Romania">
            @error('producator') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Notă *</label>
            <div class="star-group">
                @for($i = 5; $i >= 1; $i--)
                    <input type="radio" id="nota{{ $i }}" name="nota" value="{{ $i }}"
                        {{ old('nota', 3) == $i ? 'checked' : '' }}>
                    <label for="nota{{ $i }}" title="{{ $i }} stele">★</label>
                @endfor
            </div>
            @error('nota') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="imagine">Imagine produs</label>
            <input type="file" id="imagine" name="imagine" accept="image/jpg,image/jpeg,image/png,image/gif,image/webp"
                   onchange="previewImg(this)">
            <div class="hint">Formate acceptate: JPG, PNG, GIF, WEBP — max 2 MB</div>
            <div class="preview-box">
                <img id="img-preview" src="#" alt="previzualizare">
            </div>
            @error('imagine') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Salvează</button>
            <a href="{{ route('produse.index') }}" class="btn btn-secondary">✖ Anulează</a>
        </div>
    </form>
</div>

<script>
function previewImg(input) {
    const img = document.getElementById('img-preview');
    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.style.display = 'block';
    }
}
</script>
@endsection
