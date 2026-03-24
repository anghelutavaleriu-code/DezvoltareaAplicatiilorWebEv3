@extends('layouts.app')

@section('title', 'Lista Produse')

@section('content')
<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .page-header h2 { font-size: 1.5rem; color: #1a1a2e; }
    table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
    thead { background: #1a1a2e; color: #fff; }
    thead th { padding: .85rem 1rem; text-align: left; font-weight: 600; font-size: .88rem; letter-spacing: .3px; }
    tbody tr { border-bottom: 1px solid #e5e7eb; transition: background .15s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #f9fafb; }
    tbody td { padding: .75rem 1rem; font-size: .92rem; vertical-align: middle; }
    .product-img { width: 56px; height: 56px; object-fit: cover; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,.15); }
    .no-img { width: 56px; height: 56px; background: #e5e7eb; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: .7rem; text-align: center; line-height: 1.2; }
    .stars { color: #f59e0b; letter-spacing: 1px; }
    .badge { display: inline-block; padding: .2rem .6rem; border-radius: 20px; font-size: .78rem; font-weight: 600; }
    .badge-green  { background: #d1fae5; color: #065f46; }
    .badge-yellow { background: #fef3c7; color: #92400e; }
    .badge-red    { background: #fee2e2; color: #991b1b; }
    .actions { display: flex; gap: .4rem; flex-wrap: wrap; }
    .pagination { margin-top: 1.5rem; display: flex; gap: .4rem; justify-content: center; }
    .pagination a, .pagination span { padding: .4rem .8rem; border-radius: 6px; background: #fff; border: 1px solid #d1d5db; font-size: .88rem; text-decoration: none; color: #374151; }
    .pagination .active span { background: #3b82f6; color: #fff; border-color: #3b82f6; }
    .empty { text-align: center; padding: 3rem; color: #9ca3af; font-size: 1.1rem; }
</style>

<div class="page-header">
    <h2>Lista Produse ({{ $produse->total() }})</h2>
    <a href="{{ route('produse.create') }}" class="btn btn-primary">+ Adaugă Produs</a>
</div>

@if($produse->isEmpty())
    <div class="empty">Nu există produse înregistrate.</div>
@else
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Imagine</th>
            <th>Nume</th>
            <th>Preț</th>
            <th>Cantitate</th>
            <th>Producător</th>
            <th>Notă</th>
            <th>Adăugat</th>
            <th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produse as $produs)
        <tr>
            <td>{{ $produs->id }}</td>
            <td>
                @if($produs->imagine)
                    <img src="{{ asset('storage/imagini/' . $produs->imagine->imagine) }}"
                         alt="{{ $produs->nume }}" class="product-img">
                @else
                    <div class="no-img">Fără imagine</div>
                @endif
            </td>
            <td><strong>{{ $produs->nume }}</strong></td>
            <td>{{ number_format($produs->pret, 2) }} RON</td>
            <td>
                @if($produs->cantitate > 10)
                    <span class="badge badge-green">{{ $produs->cantitate }}</span>
                @elseif($produs->cantitate > 0)
                    <span class="badge badge-yellow">{{ $produs->cantitate }}</span>
                @else
                    <span class="badge badge-red">Stoc 0</span>
                @endif
            </td>
            <td>{{ $produs->producator }}</td>
            <td>
                <span class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= $produs->nota ? '★' : '☆' }}
                    @endfor
                </span>
            </td>
            <td>{{ $produs->created_at->format('d.m.Y') }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('produse.show', $produs) }}" class="btn btn-secondary" title="Detalii">👁</a>
                    <a href="{{ route('produse.edit', $produs) }}" class="btn btn-warning" title="Editează">✏️</a>
                    <form action="{{ route('produse.destroy', $produs) }}" method="POST"
                          onsubmit="return confirm('Ștergi produsul «{{ addslashes($produs->nume) }}»?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" title="Șterge">🗑</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="pagination">
    {{ $produse->links() }}
</div>
@endif
@endsection
