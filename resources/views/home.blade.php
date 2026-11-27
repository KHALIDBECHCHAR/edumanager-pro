@extends('layout')
@section('title','Dashboard')
@section('page-title','Tableau de Bord')
@section('page-subtitle','EduPro AI — Vue d\'ensemble')

@section('content')

@php
    $students = \App\Models\Student::count();
    $teachers = \App\Models\Teacher::count();
    $admins   = \App\Models\Administrator::count();
    $books    = \App\Models\Book::count();
    $ratio    = $teachers > 0 ? round($students/$teachers,1) : 0;
@endphp

{{-- ══════ WELCOME BANNER ══════ --}}
<div style="background:var(--brand);border-radius:var(--r-xl);padding:24px 28px;margin-bottom:24px;position:relative;overflow:hidden;color:#fff;">
    <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.06);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-60px;right:120px;width:140px;height:140px;background:rgba(255,255,255,.04);border-radius:50%;"></div>
    <div style="position:absolute;top:16px;right:200px;width:50px;height:50px;background:rgba(255,255,255,.05);border-radius:50%;"></div>
    <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
        <div>
            <div style="display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.18);border-radius:var(--r-full);padding:3px 12px;font-size:.68rem;font-weight:700;margin-bottom:10px;letter-spacing:.5px;">
                <i class="bi bi-stars aipulse"></i> EDUPRO AI — SYSTÈME INTELLIGENT
            </div>
            <h1 style="font-size:1.5rem;font-weight:800;margin:0 0 5px;letter-spacing:-.3px;">
                Bonjour, {{ auth()->user()->name }} 👋
            </h1>
            <p style="margin:0;opacity:.8;font-size:.85rem;">
                {{ now()->isoFormat('dddd D MMMM YYYY') }} — Tout va bien aujourd'hui.
            </p>
        </div>
        <div style="display:flex;gap:9px;flex-wrap:wrap;">
            @if(auth()->user()->hasFullAccess())
            <a href="{{ url('/students/create') }}" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.25);border-radius:var(--r-md);padding:7px 16px;font-size:.78rem;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;transition:background .15s;" onmouseover="this.style.background='rgba(255,255,255,.22)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <i class="bi bi-person-plus"></i> Étudiant
            </a>
            <a href="{{ url('/teachers/create') }}" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.25);border-radius:var(--r-md);padding:7px 16px;font-size:.78rem;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;transition:background .15s;" onmouseover="this.style.background='rgba(255,255,255,.22)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <i class="bi bi-person-workspace"></i> Enseignant
            </a>
            @endif
            <button onclick="openAI()" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.3);border-radius:var(--r-md);padding:7px 16px;font-size:.78rem;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;font-family:inherit;transition:background .15s;" onmouseover="this.style.background='rgba(255,255,255,.18)'" onmouseout="this.style.background='rgba(255,255,255,.1)'">
                <i class="bi bi-stars aipulse"></i> Analyser IA
            </button>
        </div>
    </div>
</div>

{{-- ══════ KPI CARDS ══════ --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ url('/students') }}" style="text-decoration:none;">
        <div class="kpi">
            <div class="kpi-icon" style="background:#eff6ff;"><i class="bi bi-mortarboard" style="color:var(--brand);"></i></div>
            <div>
                <div class="kpi-val" style="color:var(--brand);">{{ $students }}</div>
                <div class="kpi-label">Étudiants inscrits</div>
                <div class="kpi-trend info"><i class="bi bi-people"></i> Total</div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ url('/teachers') }}" style="text-decoration:none;">
        <div class="kpi">
            <div class="kpi-icon" style="background:#ecfdf5;"><i class="bi bi-person-chalkboard" style="color:var(--success);"></i></div>
            <div>
                <div class="kpi-val" style="color:var(--success);">{{ $teachers }}</div>
                <div class="kpi-label">Enseignants actifs</div>
                <div class="kpi-trend up"><i class="bi bi-check-circle"></i> Corps enseignant</div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ url('/administrators') }}" style="text-decoration:none;">
        <div class="kpi">
            <div class="kpi-icon" style="background:#fef2f2;"><i class="bi bi-person-badge" style="color:var(--danger);"></i></div>
            <div>
                <div class="kpi-val" style="color:var(--danger);">{{ $admins }}</div>
                <div class="kpi-label">Administrateurs</div>
                <div class="kpi-trend info"><i class="bi bi-building"></i> Personnel</div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ url('/library') }}" style="text-decoration:none;">
        <div class="kpi">
            <div class="kpi-icon" style="background:#fffbeb;"><i class="bi bi-books" style="color:var(--warning);"></i></div>
            <div>
                <div class="kpi-val" style="color:var(--warning);">{{ $books }}</div>
                <div class="kpi-label">Livres catalogue</div>
                <div class="kpi-trend warn"><i class="bi bi-bookmark"></i> Bibliothèque</div>
            </div>
        </div>
        </a>
    </div>
</div>

{{-- ══════ AI INSIGHT ══════ --}}
<div class="ai-insight mb-4">
    <div class="ai-insight-ic"><i class="bi bi-stars"></i></div>
    <div style="flex:1;">
        <h6><i class="bi bi-stars me-1"></i> Analyse EduAI</h6>
        <p>
            Établissement avec <strong>{{ $students }} étudiants</strong> et <strong>{{ $teachers }} enseignants</strong>
            — ratio <strong>1/{{ $ratio }}</strong>.
            @if($teachers > 0 && $ratio > 30)
                <span style="color:var(--danger);font-weight:600;"> ⚠️ Ratio élevé — recrutement recommandé.</span>
            @elseif($teachers > 0)
                <span style="color:var(--success);font-weight:600;"> ✅ Ratio satisfaisant.</span>
            @endif
            Bibliothèque : <strong>{{ $books }} livres</strong>.
        </p>
    </div>
    <button onclick="openAI()" class="btn btn-ai btn-sm" style="flex-shrink:0;">
        <i class="bi bi-chat-dots"></i> Analyser
    </button>
</div>

{{-- ══════ MODULES + CHART ══════ --}}
<div class="row g-3 mb-4">

    {{-- Modules --}}
    <div class="col-lg-8">
        <div class="row g-3 h-100">
            {{-- Étudiants --}}
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-bd" style="padding:18px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                            <div style="width:40px;height:40px;border-radius:var(--r-md);background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">
                                <i class="bi bi-mortarboard" style="color:var(--brand);"></i>
                            </div>
                            <span class="badge badge-blue">Module</span>
                        </div>
                        <div style="font-size:.88rem;font-weight:700;color:var(--text);margin-bottom:3px;">Étudiants</div>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:16px;">Inscriptions et dossiers</div>
                        <div style="display:flex;gap:7px;">
                            <a href="{{ url('/students') }}" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">
                                <i class="bi bi-list-ul"></i> Voir la liste
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ url('/students/create') }}" class="btn btn-ghost btn-sm btn-icon" title="Ajouter">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{-- Enseignants --}}
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-bd" style="padding:18px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                            <div style="width:40px;height:40px;border-radius:var(--r-md);background:#ecfdf5;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">
                                <i class="bi bi-person-chalkboard" style="color:var(--success);"></i>
                            </div>
                            <span class="badge badge-green">Module</span>
                        </div>
                        <div style="font-size:.88rem;font-weight:700;color:var(--text);margin-bottom:3px;">Enseignants</div>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:16px;">Corps enseignant</div>
                        <div style="display:flex;gap:7px;">
                            <a href="{{ url('/teachers') }}" class="btn btn-success btn-sm" style="flex:1;justify-content:center;">
                                <i class="bi bi-list-ul"></i> Voir la liste
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ url('/teachers/create') }}" class="btn btn-ghost btn-sm btn-icon" title="Ajouter">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{-- Administrateurs --}}
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-bd" style="padding:18px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                            <div style="width:40px;height:40px;border-radius:var(--r-md);background:#fef2f2;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">
                                <i class="bi bi-person-badge" style="color:var(--danger);"></i>
                            </div>
                            <span class="badge badge-red">Admin</span>
                        </div>
                        <div style="font-size:.88rem;font-weight:700;color:var(--text);margin-bottom:3px;">Administrateurs</div>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:16px;">Personnel administratif</div>
                        <div style="display:flex;gap:7px;">
                            <a href="{{ url('/administrators') }}" class="btn btn-danger btn-sm" style="flex:1;justify-content:center;">
                                <i class="bi bi-list-ul"></i> Voir la liste
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ url('/administrators/create') }}" class="btn btn-ghost btn-sm btn-icon" title="Ajouter">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{-- Bibliothèque --}}
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-bd" style="padding:18px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                            <div style="width:40px;height:40px;border-radius:var(--r-md);background:#fffbeb;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">
                                <i class="bi bi-books" style="color:var(--warning);"></i>
                            </div>
                            <span class="badge badge-yellow">Ressource</span>
                        </div>
                        <div style="font-size:.88rem;font-weight:700;color:var(--text);margin-bottom:3px;">Bibliothèque</div>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:16px;">Catalogue des livres</div>
                        <div style="display:flex;gap:7px;">
                            <a href="{{ url('/library') }}" class="btn btn-warning btn-sm" style="flex:1;justify-content:center;">
                                <i class="bi bi-list-ul"></i> Catalogue
                            </a>
                            @if(auth()->user()->hasFullAccess())
                            <a href="{{ url('/library/create') }}" class="btn btn-ghost btn-sm btn-icon" title="Ajouter">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Donut Chart --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-hd">
                <div class="card-hd-ic" style="background:var(--brand-soft);color:var(--brand);"><i class="bi bi-pie-chart"></i></div>
                Répartition
            </div>
            <div class="card-bd" style="display:flex;flex-direction:column;align-items:center;padding:20px;">
                <canvas id="donut" width="180" height="180"></canvas>
                <div style="width:100%;margin-top:14px;display:flex;flex-direction:column;gap:6px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;font-size:.78rem;">
                        <span style="display:flex;align-items:center;gap:7px;color:var(--text-muted);">
                            <span style="width:8px;height:8px;border-radius:2px;background:var(--brand);display:inline-block;"></span>Étudiants
                        </span>
                        <strong style="color:var(--brand);">{{ $students }}</strong>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;font-size:.78rem;">
                        <span style="display:flex;align-items:center;gap:7px;color:var(--text-muted);">
                            <span style="width:8px;height:8px;border-radius:2px;background:var(--success);display:inline-block;"></span>Enseignants
                        </span>
                        <strong style="color:var(--success);">{{ $teachers }}</strong>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;font-size:.78rem;">
                        <span style="display:flex;align-items:center;gap:7px;color:var(--text-muted);">
                            <span style="width:8px;height:8px;border-radius:2px;background:var(--danger);display:inline-block;"></span>Admins
                        </span>
                        <strong style="color:var(--danger);">{{ $admins }}</strong>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;font-size:.78rem;">
                        <span style="display:flex;align-items:center;gap:7px;color:var(--text-muted);">
                            <span style="width:8px;height:8px;border-radius:2px;background:var(--warning);display:inline-block;"></span>Livres
                        </span>
                        <strong style="color:var(--warning);">{{ $books }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══════ PROGRESS + AI ACTIONS ══════ --}}
<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-hd">
                <div class="card-hd-ic" style="background:var(--brand-soft);color:var(--brand);"><i class="bi bi-bar-chart"></i></div>
                Indicateurs de Capacité
            </div>
            <div class="card-bd">
                <div style="margin-bottom:16px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:.78rem;font-weight:600;color:var(--text);">Étudiants inscrits</span>
                        <span style="font-size:.72rem;color:var(--brand);font-weight:700;">{{ $students }} / 500</span>
                    </div>
                    <div class="prog-bar">
                        <div class="prog-fill" style="width:{{ min(($students/500)*100,100) }}%;background:var(--brand);"></div>
                    </div>
                </div>
                <div style="margin-bottom:16px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:.78rem;font-weight:600;color:var(--text);">Corps enseignant</span>
                        <span style="font-size:.72rem;color:var(--success);font-weight:700;">{{ $teachers }} / 50</span>
                    </div>
                    <div class="prog-bar">
                        <div class="prog-fill" style="width:{{ min(($teachers/50)*100,100) }}%;background:var(--success);"></div>
                    </div>
                </div>
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:.78rem;font-weight:600;color:var(--text);">Catalogue bibliothèque</span>
                        <span style="font-size:.72rem;color:var(--warning);font-weight:700;">{{ $books }} / 200</span>
                    </div>
                    <div class="prog-bar">
                        <div class="prog-fill" style="width:{{ min(($books/200)*100,100) }}%;background:var(--warning);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-hd">
                <div class="card-hd-ic" style="background:var(--accent-soft);color:var(--accent);"><i class="bi bi-stars aipulse"></i></div>
                Actions EduAI
            </div>
            <div class="card-bd" style="display:flex;flex-direction:column;gap:7px;">
                <button onclick="askAI('Résumé des statistiques')" class="btn btn-ai btn-sm" style="justify-content:flex-start;text-align:left;">
                    <i class="bi bi-graph-up"></i> Rapport complet
                </button>
                <button onclick="askAI('Analyse des étudiants')" class="btn btn-outline-blue btn-sm" style="justify-content:flex-start;text-align:left;">
                    <i class="bi bi-mortarboard"></i> Analyser les étudiants
                </button>
                <button onclick="askAI('État de la bibliothèque')" class="btn btn-sm btn-ghost" style="justify-content:flex-start;text-align:left;border-color:#fde68a;color:var(--warning);background:#fffbeb;">
                    <i class="bi bi-books"></i> État bibliothèque
                </button>
                <button onclick="askAI('Conseils de gestion')" class="btn btn-sm btn-ghost" style="justify-content:flex-start;text-align:left;border-color:#a7f3d0;color:var(--success);background:#ecfdf5;">
                    <i class="bi bi-lightbulb"></i> Recommandations
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    const c = document.getElementById('donut');
    if(!c) return;
    const ctx = c.getContext('2d');
    const data = [{{ $students }}, {{ $teachers }}, {{ $admins }}, {{ $books }}];
    const cols = ['#2563eb','#059669','#dc2626','#d97706'];
    const total = data.reduce((a,b)=>a+b,0)||1;
    const cx=90,cy=90,R=76,r=48;
    let ang = -Math.PI/2;
    data.forEach((v,i)=>{
        const a=(v/total)*2*Math.PI;
        ctx.beginPath(); ctx.moveTo(cx,cy);
        ctx.arc(cx,cy,R,ang,ang+a); ctx.closePath();
        ctx.fillStyle=cols[i]; ctx.fill(); ang+=a;
    });
    function drawCenter(){
        ctx.beginPath(); ctx.arc(cx,cy,r,0,2*Math.PI);
        const dark=document.documentElement.dataset.theme==='dark';
        ctx.fillStyle=dark?'#161b22':'#ffffff'; ctx.fill();
        ctx.textAlign='center'; ctx.textBaseline='middle';
        ctx.font='bold 20px Plus Jakarta Sans,sans-serif';
        ctx.fillStyle=dark?'#e6edf3':'#111827'; ctx.fillText(total,cx,cy-7);
        ctx.font='11px Plus Jakarta Sans,sans-serif';
        ctx.fillStyle=dark?'#8b949e':'#6b7280'; ctx.fillText('Total',cx,cy+10);
    }
    drawCenter();
    document.getElementById('darkBtn')?.addEventListener('click',()=>setTimeout(drawCenter,250));
})();
</script>

@endsection
