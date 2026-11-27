@extends('layout')
@section('title', 'Fiche — ' . $student->name)
@section('page-title', $student->name)
@section('page-subtitle', 'Fiche étudiant détaillée')

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-person-circle me-2" style="color:var(--brand);"></i>Fiche Étudiant</h1>
        <p class="pg-sub">Informations complètes de l'étudiant</p>
    </div>
    <div class="pg-actions">
        <button onclick="askAI('Analyse le profil de cet étudiant et donne des recommandations pédagogiques')" class="btn-ai">
            <i class="bi bi-stars"></i> Analyser IA
        </button>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        @endif
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="ai-insight mb-4">
    <div class="ai-insight-ic"><i class="bi bi-stars"></i></div>
    <div>
        <div style="font-weight:700;font-size:0.82rem;color:var(--brand);margin-bottom:3px;">EduAI — Profil Étudiant</div>
        <div style="font-size:0.83rem;color:var(--tx2);">
            <strong>{{ $student->name }}</strong> est inscrit en section <strong>{{ $student->section }}</strong>.
            Dossier créé le {{ $student->created_at->format('d/m/Y') }}
            ({{ $student->created_at->diffForHumans() }}).
            Toutes les informations sont à jour.
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-center" style="padding:28px 20px;">
            <img src="/image/{{ $student->image }}"
                 alt="{{ $student->name }}"
                 style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);margin:0 auto 16px;display:block;"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=2563eb&color=fff&size=110'">
            <div style="font-weight:700;font-size:1rem;color:var(--tx1);margin-bottom:4px;">{{ $student->name }}</div>
            <div style="font-size:0.78rem;color:var(--tx3);margin-bottom:12px;">{{ $student->email }}</div>
            <span class="badge-blue" style="font-size:0.82rem;padding:5px 14px;">{{ $student->section }}</span>
            <hr style="border-color:var(--brd);margin:16px 0;">
            <div style="font-size:0.74rem;color:var(--tx3);">
                <i class="bi bi-calendar3 me-1"></i>
                Inscrit le {{ $student->created_at->format('d/m/Y') }}
            </div>
            <div style="margin-top:12px;">
                <span style="background:rgba(37,99,235,0.08);color:var(--brand);font-size:0.68rem;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;">
                    <i class="bi bi-stars"></i> Profil vérifié IA
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card">
            <div class="card-hd">
                <div class="card-hd-ic" style="background:rgba(37,99,235,0.1);">
                    <i class="bi bi-card-list" style="color:var(--brand);"></i>
                </div>
                <span>Informations Personnelles</span>
            </div>
            <div class="card-bd" style="padding:0;">
                <table class="dtbl">
                    <tbody>
                        <tr><th><i class="bi bi-hash me-2"></i>ID</th><td><span class="badge-blue">#{{ $student->id }}</span></td></tr>
                        <tr><th><i class="bi bi-person me-2"></i>Nom Complet</th><td style="font-weight:600;">{{ $student->name }}</td></tr>
                        <tr><th><i class="bi bi-envelope me-2"></i>Email</th><td><a href="mailto:{{ $student->email }}" style="color:var(--brand);text-decoration:none;">{{ $student->email }}</a></td></tr>
                        <tr><th><i class="bi bi-telephone me-2"></i>Téléphone</th><td>{{ $student->phone }}</td></tr>
                        <tr><th><i class="bi bi-bookmark me-2"></i>Section</th><td><span class="badge-blue">{{ $student->section }}</span></td></tr>
                        <tr><th><i class="bi bi-calendar-plus me-2"></i>Date d'Ajout</th><td style="color:var(--tx2);">{{ $student->created_at->format('d/m/Y à H:i') }}</td></tr>
                        <tr><th><i class="bi bi-calendar-check me-2"></i>Dernière Modif.</th><td style="color:var(--tx2);">{{ $student->updated_at->format('d/m/Y à H:i') }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap;">
            @if(auth()->user()->hasFullAccess())
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> Modifier la Fiche
            </a>
            <form method="POST" action="{{ route('students.destroy', $student->id) }}"
                  onsubmit="return confirm('Supprimer définitivement {{ $student->name }} ?');" style="margin:0;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
            @endif
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour à la Liste
            </a>
        </div>
    </div>
</div>

@endsection
