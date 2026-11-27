@extends('layout')
@section('title', 'Bibliothèque')
@section('page-title', 'Bibliothèque')
@section('page-subtitle', 'Catalogue des livres et ressources')

@section('content')

@php
    $totalBooks = $books->count();
    $available = $books->where('quantity', '>', 0)->count();
    $exhausted = $books->where('quantity', 0)->count();
@endphp

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-book-fill me-2" style="color:var(--warn);"></i>Catalogue des Livres</h1>
        <p class="pg-sub">{{ $totalBooks }} livre(s) — {{ $available }} disponible(s)</p>
    </div>
    <div class="pg-actions">
        <button onclick="askAI('Analyse l\'état de la bibliothèque scolaire : stock, livres épuisés, recommandations')" class="btn-ai">
            <i class="bi bi-stars"></i> Analyse IA
        </button>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('library.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un Livre
        </a>
        @endif
    </div>
</div>

@if($totalBooks > 0)
<div class="ai-insight mb-4">
    <div class="ai-insight-ic"><i class="bi bi-stars"></i></div>
    <div>
        <div style="font-weight:700;font-size:0.82rem;color:var(--brand);margin-bottom:3px;">EduAI — Bibliothèque</div>
        <div style="font-size:0.83rem;color:var(--tx2);">
            <strong>{{ $totalBooks }} livres</strong> en catalogue.
            <span style="color:var(--success);font-weight:600;"><i class="bi bi-check-circle"></i> {{ $available }} disponibles</span>
            @if($exhausted > 0)
            • <span style="color:var(--danger);font-weight:600;"><i class="bi bi-exclamation-triangle"></i> {{ $exhausted }} épuisé(s)</span>
            — ⚠️ {{ $exhausted }} livre(s) nécessitent un réapprovisionnement.
            @else
            — ✅ Tous les livres sont disponibles.
            @endif
        </div>
    </div>
</div>
@endif

@if($books->isEmpty())
    <div class="empty">
        <div class="empty-icon"><i class="bi bi-book" style="color:var(--warn);font-size:2.2rem;"></i></div>
        <h5>Aucun livre enregistré</h5>
        <p>Commencez par ajouter votre premier livre au catalogue.</p>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('library.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un Livre
        </a>
        @endif
    </div>
@else

    <div class="tbl-toolbar">
        <div class="tbl-search">
            <i class="bi bi-search"></i>
            <input type="text" id="tableSearch" placeholder="Rechercher un livre...">
        </div>
        <select id="categoryFilter" class="tbl-filter" onchange="filterTable()">
            <option value="">Toutes les catégories</option>
            @foreach(['Roman','Science','Histoire','Mathématiques','Physique','Littérature','Philosophie','Informatique','Biographie','Autre'] as $c)
            <option value="{{ $c }}">{{ $c }}</option>
            @endforeach
        </select>
        <select id="stockFilter" class="tbl-filter" onchange="filterTable()">
            <option value="">Tous les stocks</option>
            <option value="available">Disponibles</option>
            <option value="exhausted">Épuisés</option>
        </select>
        <button onclick="clearFilters()" class="tbl-clear">
            <i class="bi bi-x-circle"></i> Réinitialiser
        </button>
        <span id="resultCount" class="tbl-count"></span>
    </div>

    <div class="tbl-wrap">
        <table class="proTable" id="mainTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Couverture</th>
                    <th onclick="sortTable(2)" style="cursor:pointer;">Titre <i class="bi bi-arrow-down-up" style="font-size:0.6rem;opacity:0.4;"></i></th>
                    <th onclick="sortTable(3)" style="cursor:pointer;">Auteur <i class="bi bi-arrow-down-up" style="font-size:0.6rem;opacity:0.4;"></i></th>
                    <th>ISBN</th>
                    <th>Catégorie</th>
                    <th>Disponibilité</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr data-category="{{ $book->category }}" data-stock="{{ $book->quantity > 0 ? 'available' : 'exhausted' }}">
                    <td style="color:var(--tx3);font-weight:600;font-size:0.76rem;">#{{ $book->id }}</td>
                    <td>
                        <img src="/image/{{ $book->image }}" alt="{{ $book->title }}"
                             style="width:34px;height:48px;border-radius:4px;object-fit:cover;border:1px solid var(--brd);"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(substr($book->title,0,2)) }}&background=f59e0b&color=fff&size=36'">
                    </td>
                    <td style="font-weight:600;">{{ $book->title }}</td>
                    <td style="color:var(--tx2);">{{ $book->author }}</td>
                    <td style="font-family:monospace;font-size:0.76rem;color:var(--tx3);">{{ $book->isbn }}</td>
                    <td><span class="badge-yellow">{{ $book->category }}</span></td>
                    <td>
                        @if($book->quantity > 0)
                            <span class="badge-green"><i class="bi bi-check-circle"></i> {{ $book->quantity }} dispo.</span>
                        @else
                            <span class="badge-red"><i class="bi bi-x-circle"></i> Épuisé</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;justify-content:center;align-items:center;">
                            <a href="{{ route('library.show', $book->id) }}" class="btn-icon" title="Voir" style="color:var(--brand);">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ route('library.edit', $book->id) }}" class="btn-icon" title="Modifier" style="color:var(--warn);">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('library.destroy', $book->id) }}"
                                  onsubmit="return confirm('Supprimer ce livre ?');" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon" title="Supprimer" style="color:var(--danger);border:none;background:transparent;cursor:pointer;padding:6px 8px;border-radius:6px;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<script>
function filterTable() {
    const q = (document.getElementById('tableSearch')?.value || '').toLowerCase();
    const cat = document.getElementById('categoryFilter')?.value || '';
    const stock = document.getElementById('stockFilter')?.value || '';
    let visible = 0;
    document.querySelectorAll('#mainTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowCat = row.getAttribute('data-category') || '';
        const rowStock = row.getAttribute('data-stock') || '';
        const matchQ = !q || text.includes(q);
        const matchCat = !cat || rowCat === cat;
        const matchStock = !stock || rowStock === stock;
        row.style.display = matchQ && matchCat && matchStock ? '' : 'none';
        if (matchQ && matchCat && matchStock) visible++;
    });
    const countEl = document.getElementById('resultCount');
    if (countEl) countEl.textContent = visible + ' résultat(s)';
}
function clearFilters() {
    ['tableSearch','categoryFilter','stockFilter'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
    filterTable();
}
const ts = document.getElementById('tableSearch');
if (ts) ts.addEventListener('input', filterTable);

let sortDir = {};
function sortTable(col) {
    const tbody = document.querySelector('#mainTable tbody');
    if (!tbody) return;
    const rows = Array.from(tbody.querySelectorAll('tr'));
    sortDir[col] = !sortDir[col];
    rows.sort((a, b) => {
        const aT = a.cells[col]?.textContent.trim() || '';
        const bT = b.cells[col]?.textContent.trim() || '';
        return sortDir[col] ? aT.localeCompare(bT) : bT.localeCompare(aT);
    });
    rows.forEach(r => tbody.appendChild(r));
}
</script>

@endsection
