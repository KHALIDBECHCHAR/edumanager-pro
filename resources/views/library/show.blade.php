@extends('layout')
@section('title', 'Fiche — ' . $book->title)
@section('page-title', $book->title)
@section('page-subtitle', 'Fiche livre détaillée')

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-book-fill me-2" style="color:var(--warn);"></i>Fiche Livre</h1>
        <p class="pg-sub">Informations complètes du livre</p>
    </div>
    <div class="pg-actions">
        <button onclick="askAI('Analyse ce livre : pertinence pédagogique, public cible, et recommandations pour la bibliothèque')" class="btn-ai">
            <i class="bi bi-stars"></i> Analyser IA
        </button>
        @if(auth()->user()->hasFullAccess())
        <a href="{{ route('library.edit', $book->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        @endif
        <a href="{{ route('library.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="ai-insight mb-4">
    <div class="ai-insight-ic"><i class="bi bi-stars"></i></div>
    <div>
        <div style="font-weight:700;font-size:0.82rem;color:var(--brand);margin-bottom:3px;">EduAI — Fiche Livre</div>
        <div style="font-size:0.83rem;color:var(--tx2);">
            <strong>{{ $book->title }}</strong> par <strong>{{ $book->author }}</strong> — Catégorie : <strong>{{ $book->category }}</strong>.
            @if($book->quantity > 0)
                <span style="color:var(--success);font-weight:600;">✅ {{ $book->quantity }} exemplaire(s) disponible(s).</span>
            @else
                <span style="color:var(--danger);font-weight:600;">⚠️ Stock épuisé — réapprovisionnement recommandé.</span>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-center" style="padding:28px 20px;">
            <img src="/image/{{ $book->image }}" alt="{{ $book->title }}"
                 style="width:110px;height:150px;border-radius:8px;object-fit:cover;border:2px solid var(--brd);margin:0 auto 16px;display:block;"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(substr($book->title,0,2)) }}&background=f59e0b&color=fff&size=110'">
            <span class="badge-yellow" style="font-size:0.82rem;padding:5px 14px;margin-bottom:10px;display:inline-block;">{{ $book->category }}</span>
            <div>
                @if($book->quantity > 0)
                    <span class="badge-green"><i class="bi bi-check-circle"></i> {{ $book->quantity }} exemplaire(s)</span>
                @else
                    <span class="badge-red"><i class="bi bi-x-circle"></i> Épuisé</span>
                @endif
            </div>
            <div style="margin-top:12px;">
                <span style="background:rgba(37,99,235,0.08);color:var(--brand);font-size:0.68rem;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;">
                    <i class="bi bi-stars"></i> Catalogue IA
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card">
            <div class="card-hd">
                <div class="card-hd-ic" style="background:rgba(245,158,11,0.1);">
                    <i class="bi bi-card-list" style="color:var(--warn);"></i>
                </div>
                <span>Informations du Livre</span>
            </div>
            <div class="card-bd" style="padding:0;">
                <table class="dtbl">
                    <tbody>
                        <tr><th><i class="bi bi-hash me-2"></i>ID</th><td><span class="badge-yellow">#{{ $book->id }}</span></td></tr>
                        <tr><th><i class="bi bi-book me-2"></i>Titre</th><td style="font-weight:600;">{{ $book->title }}</td></tr>
                        <tr><th><i class="bi bi-person me-2"></i>Auteur</th><td>{{ $book->author }}</td></tr>
                        <tr><th><i class="bi bi-upc me-2"></i>ISBN</th><td style="font-family:monospace;color:var(--tx2);">{{ $book->isbn }}</td></tr>
                        <tr><th><i class="bi bi-tag me-2"></i>Catégorie</th><td><span class="badge-yellow">{{ $book->category }}</span></td></tr>
                        <tr>
                            <th><i class="bi bi-stack me-2"></i>Quantité</th>
                            <td>
                                @if($book->quantity > 0)
                                    <span class="badge-green">{{ $book->quantity }} exemplaire(s) disponible(s)</span>
                                @else
                                    <span class="badge-red">Épuisé</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th><i class="bi bi-calendar-plus me-2"></i>Date d'Ajout</th><td style="color:var(--tx2);">{{ $book->created_at->format('d/m/Y à H:i') }}</td></tr>
                        <tr><th><i class="bi bi-calendar-check me-2"></i>Dernière Modif.</th><td style="color:var(--tx2);">{{ $book->updated_at->format('d/m/Y à H:i') }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap;">
            @if(auth()->user()->hasFullAccess())
            <a href="{{ route('library.edit', $book->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> Modifier ce Livre
            </a>
            <form method="POST" action="{{ route('library.destroy', $book->id) }}"
                  onsubmit="return confirm('Supprimer définitivement ce livre ?');" style="margin:0;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
            </form>
            @endif
            <a href="{{ route('library.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour au Catalogue
            </a>
        </div>
    </div>
</div>

@endsection
