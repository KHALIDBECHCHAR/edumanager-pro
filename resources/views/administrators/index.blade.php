@extends('layout')
@section('title', 'Administrateurs')
@section('page-title', 'Administrateurs')
@section('page-subtitle', 'Gestion du personnel administratif')

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-person-badge-fill me-2" style="color:var(--danger);"></i>Liste des Administrateurs</h1>
        <p class="pg-sub">{{ $administrators->count() }} administrateur(s) enregistré(s)</p>
    </div>
    <div class="pg-actions">
        <button onclick="askAI('Résume-moi l\'équipe administrative de l\'école : rôles, départements et recommandations')" class="btn-ai">
            <i class="bi bi-stars"></i> Analyse IA
        </button>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('administrators.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter
        </a>
        @endif
    </div>
</div>

@if($administrators->count() > 0)
<div class="ai-insight mb-4">
    <div class="ai-insight-ic"><i class="bi bi-stars"></i></div>
    <div>
        <div style="font-weight:700;font-size:0.82rem;color:var(--brand);margin-bottom:3px;">EduAI — Administration</div>
        <div style="font-size:0.83rem;color:var(--tx2);">
            <strong>{{ $administrators->count() }} administrateurs</strong> enregistrés. Rôles :
            @foreach($administrators->pluck('role')->unique()->filter()->take(4) as $role)
                <span class="badge-red">{{ $role }}</span>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($administrators->isEmpty())
    <div class="empty">
        <div class="empty-icon"><i class="bi bi-person-badge" style="color:var(--danger);font-size:2.2rem;"></i></div>
        <h5>Aucun administrateur enregistré</h5>
        <p>Commencez par ajouter votre premier administrateur.</p>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('administrators.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un Administrateur
        </a>
        @endif
    </div>
@else
    <div class="tbl-toolbar">
        <div class="tbl-search">
            <i class="bi bi-search"></i>
            <input type="text" id="tableSearch" placeholder="Rechercher un administrateur...">
        </div>
        <select id="roleFilter" class="tbl-filter" onchange="filterTable()">
            <option value="">Tous les rôles</option>
            @foreach(['Directeur','Directeur Adjoint','Secrétaire Général','Conseiller Pédagogique','Responsable Financier','Responsable RH','Coordinateur'] as $r)
            <option value="{{ $r }}">{{ $r }}</option>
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
                    <th>Rôle</th>
                    <th>Département</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($administrators as $administrator)
                <tr data-role="{{ $administrator->role }}">
                    <td style="color:var(--tx3);font-weight:600;font-size:0.76rem;">#{{ $administrator->id }}</td>
                    <td>
                        <img src="/image/{{ $administrator->image }}" alt="{{ $administrator->name }}" class="avatar"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($administrator->name) }}&background=ef4444&color=fff&size=44'">
                    </td>
                    <td style="font-weight:600;">{{ $administrator->name }}</td>
                    <td style="color:var(--tx2);">{{ $administrator->email }}</td>
                    <td>{{ $administrator->phone }}</td>
                    <td><span class="badge-red">{{ $administrator->role }}</span></td>
                    <td style="color:var(--tx3);font-size:0.78rem;">{{ $administrator->department }}</td>
                    <td>
                        <div style="display:flex;gap:5px;justify-content:center;align-items:center;">
                            <a href="{{ route('administrators.show', $administrator->id) }}" class="btn-icon" title="Voir" style="color:var(--brand);">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ route('administrators.edit', $administrator->id) }}" class="btn-icon" title="Modifier" style="color:var(--warn);">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('administrators.destroy', $administrator->id) }}"
                                  onsubmit="return confirm('Supprimer {{ $administrator->name }} ?');" style="margin:0;">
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
    const role = document.getElementById('roleFilter')?.value || '';
    let visible = 0;
    document.querySelectorAll('#mainTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowRole = row.getAttribute('data-role') || '';
        const matchQ = !q || text.includes(q);
        const matchRole = !role || rowRole === role;
        row.style.display = matchQ && matchRole ? '' : 'none';
        if (matchQ && matchRole) visible++;
    });
    const countEl = document.getElementById('resultCount');
    if (countEl) countEl.textContent = visible + ' résultat(s)';
}
function clearFilters() {
    const s = document.getElementById('tableSearch');
    const f = document.getElementById('roleFilter');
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
