@extends('layout')
@section('title', 'Enseignants')
@section('page-title', 'Enseignants')
@section('page-subtitle', 'Gestion du corps enseignant')

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-person-workspace me-2" style="color:var(--success);"></i>Liste des Enseignants</h1>
        <p class="pg-sub">{{ $teachers->count() }} enseignant(s) enregistré(s)</p>
    </div>
    <div class="pg-actions">
        <button onclick="askAI('Donne-moi une analyse du corps enseignant de cette école')" class="btn-ai">
            <i class="bi bi-stars"></i> Analyse IA
        </button>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter
        </a>
        @endif
    </div>
</div>

@if($teachers->count() > 0)
<div class="ai-insight mb-4">
    <div class="ai-insight-ic"><i class="bi bi-stars"></i></div>
    <div>
        <div style="font-weight:700;font-size:0.82rem;color:var(--brand);margin-bottom:3px;">EduAI — Corps Enseignant</div>
        <div style="font-size:0.83rem;color:var(--tx2);">
            <strong>{{ $teachers->count() }} enseignants</strong> actifs. Matières :
            @foreach($teachers->pluck('subject')->unique()->filter()->take(5) as $sub)
                <span class="badge-green">{{ $sub }}</span>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($teachers->isEmpty())
    <div class="empty">
        <div class="empty-icon"><i class="bi bi-person-workspace" style="color:var(--success);font-size:2.2rem;"></i></div>
        <h5>Aucun enseignant enregistré</h5>
        <p>Commencez par ajouter votre premier enseignant.</p>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un Enseignant
        </a>
        @endif
    </div>
@else
    <div class="tbl-toolbar">
        <div class="tbl-search">
            <i class="bi bi-search"></i>
            <input type="text" id="tableSearch" placeholder="Rechercher un enseignant...">
        </div>
        <select id="subjectFilter" class="tbl-filter" onchange="filterTable()">
            <option value="">Toutes les matières</option>
            @foreach(['Mathématiques','Physique-Chimie','SVT','Français','Anglais','Arabe','Histoire-Géographie','Informatique','Philosophie','Éducation Physique'] as $s)
            <option value="{{ $s }}">{{ $s }}</option>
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
                    <th>#</th>
                    <th>Photo</th>
                    <th onclick="sortTable(2)" style="cursor:pointer;">Nom <i class="bi bi-arrow-down-up" style="font-size:0.6rem;opacity:0.4;"></i></th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Matière</th>
                    <th>Qualification</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $teacher)
                <tr data-subject="{{ $teacher->subject }}">
                    <td style="color:var(--tx3);font-weight:600;font-size:0.76rem;">#{{ $teacher->id }}</td>
                    <td>
                        <img src="/image/{{ $teacher->image }}" alt="{{ $teacher->name }}" class="avatar"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=10b981&color=fff&size=44'">
                    </td>
                    <td style="font-weight:600;">{{ $teacher->name }}</td>
                    <td style="color:var(--tx2);">{{ $teacher->email }}</td>
                    <td>{{ $teacher->phone }}</td>
                    <td><span class="badge-green">{{ $teacher->subject }}</span></td>
                    <td style="color:var(--tx3);font-size:0.78rem;">{{ Str::limit($teacher->qualification, 40) }}</td>
                    <td>
                        <div style="display:flex;gap:5px;justify-content:center;align-items:center;">
                            <a href="{{ route('teachers.show', $teacher->id) }}" class="btn-icon" title="Voir" style="color:var(--brand);">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn-icon" title="Modifier" style="color:var(--warn);">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('teachers.destroy', $teacher->id) }}"
                                  onsubmit="return confirm('Supprimer {{ $teacher->name }} ?');" style="margin:0;">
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
    const sub = document.getElementById('subjectFilter')?.value || '';
    let visible = 0;
    document.querySelectorAll('#mainTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowSub = row.getAttribute('data-subject') || '';
        const matchQ = !q || text.includes(q);
        const matchSub = !sub || rowSub === sub;
        row.style.display = matchQ && matchSub ? '' : 'none';
        if (matchQ && matchSub) visible++;
    });
    const countEl = document.getElementById('resultCount');
    if (countEl) countEl.textContent = visible + ' résultat(s)';
}
function clearFilters() {
    const s = document.getElementById('tableSearch');
    const f = document.getElementById('subjectFilter');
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
