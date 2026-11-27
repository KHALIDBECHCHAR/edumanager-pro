@extends('layout')
@section('title', 'Étudiants')
@section('page-title', 'Étudiants')
@section('page-subtitle', 'Gestion des inscriptions et dossiers')

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-people-fill me-2" style="color:var(--brand);"></i>Liste des Étudiants</h1>
        <p class="pg-sub">{{ $students->count() }} étudiant(s) enregistré(s) — recherche et filtres intelligents</p>
    </div>
    <div class="pg-actions">
        <button onclick="askAI('Donne-moi une analyse complète des étudiants enregistrés dans ce système')" class="btn-ai">
            <i class="bi bi-stars"></i> Analyse IA
        </button>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter
        </a>
        @endif
    </div>
</div>

{{-- AI INSIGHT --}}
@if($students->count() > 0)
<div class="ai-insight mb-4">
    <div class="ai-insight-ic"><i class="bi bi-stars"></i></div>
    <div>
        <div style="font-weight:700;font-size:0.82rem;color:var(--brand);margin-bottom:3px;">EduAI — Analyse Étudiants</div>
        <div style="font-size:0.83rem;color:var(--tx2);">
            <strong>{{ $students->count() }} étudiants</strong> inscrits. Sections :
            @php $sections = $students->pluck('section')->unique()->filter(); @endphp
            @foreach($sections as $sec)
                <span class="badge-blue">{{ $sec }}</span>
            @endforeach
            — Utilisez les filtres ci-dessous pour affiner votre recherche.
        </div>
    </div>
</div>
@endif

@if($students->isEmpty())
    <div class="empty">
        <div class="empty-icon"><i class="bi bi-people" style="color:var(--brand);font-size:2.2rem;"></i></div>
        <h5>Aucun étudiant enregistré</h5>
        <p>Commencez par ajouter votre premier étudiant.</p>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un Étudiant
        </a>
        @endif
    </div>
@else

    <div class="tbl-toolbar">
        <div class="tbl-search">
            <i class="bi bi-search"></i>
            <input type="text" id="tableSearch" placeholder="Rechercher un étudiant...">
        </div>
        <select id="sectionFilter" class="tbl-filter" onchange="filterTable()">
            <option value="">Toutes les sections</option>
            @foreach(['Math','SVT','Physique','Informatique','Littéraire'] as $sec)
            <option value="{{ $sec }}">{{ $sec }}</option>
            @endforeach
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
                    <th onclick="sortTable(0)" style="cursor:pointer;"># <i class="bi bi-arrow-down-up" style="font-size:0.6rem;opacity:0.4;"></i></th>
                    <th>Photo</th>
                    <th onclick="sortTable(2)" style="cursor:pointer;">Nom Complet <i class="bi bi-arrow-down-up" style="font-size:0.6rem;opacity:0.4;"></i></th>
                    <th onclick="sortTable(3)" style="cursor:pointer;">Email <i class="bi bi-arrow-down-up" style="font-size:0.6rem;opacity:0.4;"></i></th>
                    <th>Téléphone</th>
                    <th>Section</th>
                    <th onclick="sortTable(6)" style="cursor:pointer;">Date d'Ajout <i class="bi bi-arrow-down-up" style="font-size:0.6rem;opacity:0.4;"></i></th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr data-section="{{ $student->section }}">
                    <td style="color:var(--tx3);font-weight:600;font-size:0.76rem;">#{{ $student->id }}</td>
                    <td>
                        <img src="/image/{{ $student->image }}"
                             alt="{{ $student->name }}"
                             class="avatar"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=2563eb&color=fff&size=44'">
                    </td>
                    <td style="font-weight:600;">{{ $student->name }}</td>
                    <td style="color:var(--tx2);">{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td><span class="badge-blue">{{ $student->section }}</span></td>
                    <td style="color:var(--tx3);font-size:0.78rem;">{{ $student->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div style="display:flex;gap:5px;justify-content:center;align-items:center;">
                            <a href="{{ route('students.show', $student->id) }}" class="btn-icon" title="Voir" style="color:var(--brand);">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ route('students.edit', $student->id) }}" class="btn-icon" title="Modifier" style="color:var(--warn);">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('students.destroy', $student->id) }}"
                                  onsubmit="return confirm('Supprimer {{ $student->name }} ?');" style="margin:0;">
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

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;font-size:0.78rem;color:var(--tx3);">
        <span><i class="bi bi-info-circle me-1"></i>Cliquez sur les en-têtes pour trier</span>
        <span style="color:var(--brand);display:flex;align-items:center;gap:5px;font-weight:600;"><i class="bi bi-stars"></i> EduAI</span>
    </div>
@endif

<script>
function filterTable() {
    const q = (document.getElementById('tableSearch')?.value || '').toLowerCase();
    const sec = document.getElementById('sectionFilter')?.value || '';
    let visible = 0;
    document.querySelectorAll('#mainTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowSec = row.getAttribute('data-section') || '';
        const matchQ = !q || text.includes(q);
        const matchSec = !sec || rowSec === sec;
        row.style.display = matchQ && matchSec ? '' : 'none';
        if (matchQ && matchSec) visible++;
    });
    const countEl = document.getElementById('resultCount');
    if (countEl) countEl.textContent = visible + ' résultat(s)';
}
function clearFilters() {
    const s = document.getElementById('tableSearch');
    const f = document.getElementById('sectionFilter');
    if (s) s.value = '';
    if (f) f.value = '';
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
