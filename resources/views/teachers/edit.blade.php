@extends('layout')
@section('title', 'Modifier — ' . $teacher->name)
@section('page-title', 'Modifier l\'Enseignant')
@section('page-subtitle', $teacher->name)

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-pencil-square me-2" style="color:var(--warn);"></i>Modifier l'Enseignant</h1>
        <p class="pg-sub">Mise à jour du dossier de {{ $teacher->name }}</p>
    </div>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-hd">
        <div class="card-hd-ic" style="background:rgba(245,158,11,0.1);">
            <i class="bi bi-person-gear" style="color:var(--warn);"></i>
        </div>
        <span>Modifier : {{ $teacher->name }}</span>
    </div>
    <div class="card-bd">
        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom Complet <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           name="name" value="{{ old('name', $teacher->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Adresse Email <span style="color:var(--danger);">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email', $teacher->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                           name="phone" value="{{ old('phone', $teacher->phone) }}" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Matière Enseignée <span style="color:var(--danger);">*</span></label>
                    <select class="form-select @error('subject') is-invalid @enderror" name="subject" required>
                        <option value="">— Sélectionner —</option>
                        @foreach(['Mathématiques','Physique-Chimie','SVT','Français','Anglais','Arabe','Histoire-Géographie','Informatique','Philosophie','Éducation Physique'] as $s)
                            <option value="{{ $s }}" {{ old('subject',$teacher->subject)==$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Qualification / Diplôme <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('qualification') is-invalid @enderror"
                           name="qualification" value="{{ old('qualification', $teacher->qualification) }}" required>
                    @error('qualification')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Photo de Profil</label>
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                        <img src="/image/{{ $teacher->image }}" alt="{{ $teacher->name }}"
                             style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid var(--brd);"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=10b981&color=fff&size=52'">
                        <span style="font-size:0.8rem;color:var(--tx3);">Photo actuelle</span>
                    </div>
                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                           name="image" accept="image/*" onchange="previewImage(this)">
                    <div class="form-text">Laisser vide pour conserver la photo actuelle</div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="imagePreview" style="display:none;margin-top:10px;">
                        <img id="previewImg" src="" alt="Aperçu"
                             style="width:80px;height:80px;border-radius:10px;object-fit:cover;border:2px solid var(--warn);">
                    </div>
                </div>
            </div>
            <hr style="border-color:var(--brd);margin:24px 0;">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Mettre à Jour
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
