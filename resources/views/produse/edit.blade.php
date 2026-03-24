@extends('layouts.app')

@section('title', 'Editează: ' . $produs->nume)

@section('content')
<style>
    .form-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); padding: 2rem; max-width: 650px; margin: 0 auto; }
    .form-card h2 { font-size: 1.4rem; color: #1a1a2e; margin-bottom: 1.5rem; padding-bottom: .75rem; border-bottom: 2px solid #e5e7eb; }
    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; font-weight: 600; font-size: .9rem; color: #374151; margin-bottom: .4rem; }
    .form-group input, .form-group select { width: 100%; padding: .6rem .9rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: .95rem; transition: border-color .2s, box-shadow .2s; }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.15); }
    .field-error { color: #dc2626; font-size: .82rem; margin-top: .3rem; }
    .star-group { display: flex; gap: .5rem; flex-direction: row-reverse; justify-content: flex-end; }
    .star-group input[type=radio] { display: none; }
    .star-group label { font-size: 1.8rem; color: #d1d5db; cursor: pointer; transition: color .15s; }
    .star-group label:hover, .star-group label:hover ~ label,
    .star-group input:checked ~ label { color: #f59e0b; }
    .form-actions { display: flex; gap: .8rem; margin-top: 1.5rem; }
    .current-img { display: flex; align-items: center; gap: 1rem; margin-top: .6rem; }
    .current-img img { max-width: 100px; border-radius: 6px; box-shadow: 0 1px 5px rgba(0,0,0,.1); }
    .hint { font-size: .8rem; color: #6b7280; margin-top: .3rem; }
    .preview-box img { max-width: 120px; border-radius: 6px; box-shadow: 0 1px 5px rgba(0,0,0,.1); display: none; margin-top:.5rem; }
</style>

<div class="form-card">
    <h2>✏️ Editează: {{ $produs->nume }}</h2>

    <form action="{{ route('produse.update', $produs) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nume">Nume produs *</label>
            <input type="text" id="nume" name="nume" value="{{ old('nume', $produs->nume) }}" required maxlength="255">
            @error('nume') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="pret">Preț (RON) *</label>
            <input type="number" id="pret" name="pret" value="{{ old('pret', $produs->pret) }}" required min="0" step="0.01">
            @error('pret') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="cantitate">Cantitate *</label>
            <input type="number" id="cantitate" name="cantitate" value="{{ old('cantitate', $produs->cantitate) }}" required min="0">
            @error('cantitate') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="producator">Producător *</label>
            <input type="text" id="producator" name="producator" value="{{ old('producator', $produs->producator) }}" required maxlength="255">
            @error('producator') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Notă *</label>
            <div class="star-group">
                @for($i = 5; $i >= 1; $i--)
                    <input type="radio" id="nota{{ $i }}" name="nota" value="{{ $i }}"
                        {{ old('nota', $produs->nota) == $i ? 'checked' : '' }}>
                    <label for="nota{{ $i }}" title="{{ $i }} stele">★</label>
                @endfor
            </div>
            @error('nota') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="imagine">Imagine produs</label>
            @if($produs->imagine)
                <div class="current-img">
                    <img src="{{ asset('storage/imagini/' . $produs->imagine->imagine) }}" alt="Imagine curentă">
                    <small style="color:#6b7280">Imagine curentă (ID: {{ $produs->imagine->id }})<br>
                    Adăugată: {{ $produs->imagine->created_at->format('d.m.Y H:i') }}</small>
                </div>
                <div class="hint" style="margin-top:.5rem">Selectați o imagine nouă pentru a o înlocui pe cea curentă.</div>
            @else
                <div class="hint">Nicio imagine asociată.</div>
            @endif
            <input type="file" id="imagine" name="imagine" accept="image/jpg,image/jpeg,image/png,image/gif,image/webp"
                   onchange="previewImg(this)" style="margin-top:.5rem">
            <div class="hint">Formate: JPG, PNG, GIF, WEBP — max 2 MB</div>
            <div class="preview-box">
                <img id="img-preview" src="#" alt="previzualizare">
            </div>
            @error('imagine') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Actualizează</button>
            <a href="{{ route('produse.index') }}" class="btn btn-secondary">✖ Înapoi</a>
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
