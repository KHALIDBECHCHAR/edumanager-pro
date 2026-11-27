@extends('layout')
@section('title', 'Ajouter un Administrateur')
@section('page-title', 'Ajouter un Administrateur')
@section('page-subtitle', 'Formulaire d\'enregistrement')

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-person-plus-fill me-2" style="color:var(--danger);"></i>Nouvel Administrateur</h1>
        <p class="pg-sub">Remplissez le formulaire pour enregistrer un administrateur</p>
    </div>
    <a href="{{ route('administrators.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-hd">
        <div class="card-hd-ic" style="background:rgba(239,68,68,0.1);">
            <i class="bi bi-pencil-square" style="color:var(--danger);"></i>
        </div>
        <span>Formulaire d'enregistrement administrateur</span>
    </div>
    <div class="card-bd">
        <form action="{{ route('administrators.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom Complet <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           name="name" value="{{ old('name') }}" placeholder="Ex : M. Hassan Alaoui" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Adresse Email <span style="color:var(--danger);">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" placeholder="admin@ecole.ma" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                           name="phone" value="{{ old('phone') }}" placeholder="Ex : 0612345678" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rôle <span style="color:var(--danger);">*</span></label>
                    <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                        <option value="">— Sélectionner un rôle —</option>
                        @foreach(['Directeur','Directeur Adjoint','Secrétaire Général','Conseiller Pédagogique','Responsable Financier','Responsable RH','Coordinateur'] as $r)
                            <option value="{{ $r }}" {{ old('role')==$r?'selected':'' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Département <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('department') is-invalid @enderror"
                           name="department" value="{{ old('department') }}"
                           placeholder="Ex : Direction Générale, Pédagogie, Finances..." required>
                    @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Photo de Profil <span style="color:var(--danger);">*</span></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                           name="image" accept="image/*" onchange="previewImage(this)" required>
                    <div class="form-text">JPEG, PNG, JPG, GIF, SVG — Max 2 MB</div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="imagePreview" style="display:none;margin-top:10px;">
                        <img id="previewImg" src="" alt="Aperçu"
                             style="width:80px;height:80px;border-radius:10px;object-fit:cover;border:2px solid var(--danger);">
                    </div>
                </div>
            </div>
            <hr style="border-color:var(--brd);margin:24px 0;">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('administrators.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Enregistrer l'Administrateur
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
