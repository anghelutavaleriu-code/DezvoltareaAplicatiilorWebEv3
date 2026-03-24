@extends('layouts.app')

@section('title', $produs->nume)

@section('content')
<style>
    .detail-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); padding: 2rem; max-width: 750px; margin: 0 auto; }
    .detail-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; padding-bottom: .75rem; border-bottom: 2px solid #e5e7eb; }
    .detail-header h2 { font-size: 1.5rem; color: #1a1a2e; }
    .detail-body { display: grid; grid-template-columns: auto 1fr; gap: 1.5rem; }
    .product-img-large { width: 220px; height: 220px; object-fit: cover; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.12); }
    .no-img-large { width: 220px; height: 220px; background: #e5e7eb; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #9ca3af; }
    .props table { width: 100%; border-collapse: collapse; }
    .props tr { border-bottom: 1px solid #f3f4f6; }
    .props tr:last-child { border-bottom: none; }
    .props td { padding: .65rem .5rem; font-size: .95rem; }
    .props td:first-child { font-weight: 600; color: #6b7280; width: 140px; }
    .stars { color: #f59e0b; font-size: 1.3rem; letter-spacing: 1px; }
    .img-meta { font-size: .83rem; color: #6b7280; margin-top: .5rem; line-height: 1.6; }
    .actions { display: flex; gap: .8rem; margin-top: 1.5rem; }
    .badge { display: inline-block; padding: .2rem .6rem; border-radius: 20px; font-size: .85rem; font-weight: 600; }
    .badge-green  { background: #d1fae5; color: #065f46; }
    .badge-yellow { background: #fef3c7; color: #92400e; }
    .badge-red    { background: #fee2e2; color: #991b1b; }
</style>

<div class="detail-card">
    <div class="detail-header">
        <h2>{{ $produs->nume }}</h2>
        <span style="color:#6b7280;font-size:.85rem">ID: #{{ $produs->id }}</span>
    </div>

    <div class="detail-body">
        <div>
            @if($produs->imagine)
                <img src="{{ asset('storage/imagini/' . $produs->imagine->imagine) }}"
                     alt="{{ $produs->nume }}" class="product-img-large">
                <div class="img-meta">
                    <strong>Imagine ID:</strong> {{ $produs->imagine->id }}<br>
                    <strong>Fișier:</strong> {{ $produs->imagine->imagine }}<br>
                    <strong>Încărcat:</strong> {{ $produs->imagine->created_at->format('d.m.Y H:i') }}<br>
                    <strong>Actualizat:</strong> {{ $produs->imagine->updated_at->format('d.m.Y H:i') }}
                </div>
            @else
                <div class="no-img-large">Fără imagine</div>
            @endif
        </div>

        <div class="props">
            <table>
                <tr>
                    <td>Preț</td>
                    <td><strong>{{ number_format($produs->pret, 2) }} RON</strong></td>
                </tr>
                <tr>
                    <td>Cantitate</td>
                    <td>
                        @if($produs->cantitate > 10)
                            <span class="badge badge-green">{{ $produs->cantitate }} buc.</span>
                        @elseif($produs->cantitate > 0)
                            <span class="badge badge-yellow">{{ $produs->cantitate }} buc. (stoc redus)</span>
                        @else
                            <span class="badge badge-red">Indisponibil</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Producător</td>
                    <td>{{ $produs->producator }}</td>
                </tr>
                <tr>
                    <td>Notă</td>
                    <td>
                        <span class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $produs->nota ? '★' : '☆' }}
                            @endfor
                        </span>
                        <small style="color:#6b7280">({{ $produs->nota }}/5)</small>
                    </td>
                </tr>
                <tr>
                    <td>Creat la</td>
                    <td>{{ $produs->created_at->format('d.m.Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Actualizat la</td>
                    <td>{{ $produs->updated_at->format('d.m.Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="actions">
        <a href="{{ route('produse.edit', $produs) }}" class="btn btn-warning">✏️ Editează</a>
        <form action="{{ route('produse.destroy', $produs) }}" method="POST"
              onsubmit="return confirm('Ștergi produsul «{{ addslashes($produs->nume) }}»?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑 Șterge</button>
        </form>
        <a href="{{ route('produse.index') }}" class="btn btn-secondary">← Înapoi la listă</a>
    </div>
</div>
@endsection
