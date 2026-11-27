@extends('layout')
@section('title', 'Ajouter un Livre')
@section('page-title', 'Ajouter un Livre')
@section('page-subtitle', 'Formulaire d\'enregistrement')

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-book-fill me-2" style="color:var(--warn);"></i>Nouveau Livre</h1>
        <p class="pg-sub">Remplissez le formulaire pour ajouter un livre au catalogue</p>
    </div>
    <a href="{{ route('library.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-hd">
        <div class="card-hd-ic" style="background:rgba(245,158,11,0.1);">
            <i class="bi bi-pencil-square" style="color:var(--warn);"></i>
        </div>
        <span>Formulaire d'enregistrement livre</span>
    </div>
    <div class="card-bd">
        <form action="{{ route('library.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Titre du Livre <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                           name="title" value="{{ old('title') }}"
                           placeholder="Ex : Introduction à l'Algorithmique" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Auteur <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('author') is-invalid @enderror"
                           name="author" value="{{ old('author') }}"
                           placeholder="Ex : Thomas H. Cormen" required>
                    @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">ISBN <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('isbn') is-invalid @enderror"
                           name="isbn" value="{{ old('isbn') }}"
                           placeholder="Ex : 978-2-10-082521-0" required>
                    @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Catégorie <span style="color:var(--danger);">*</span></label>
                    <select class="form-select @error('category') is-invalid @enderror" name="category" required>
                        <option value="">— Sélectionner une catégorie —</option>
                        @foreach(['Roman','Science','Histoire','Mathématiques','Physique','Littérature','Philosophie','Informatique','Biographie','Autre'] as $c)
                            <option value="{{ $c }}" {{ old('category')==$c?'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Quantité Disponible <span style="color:var(--danger);">*</span></label>
                    <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                           name="quantity" value="{{ old('quantity', 1) }}" min="0" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image de Couverture <span style="color:var(--danger);">*</span></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                           name="image" accept="image/*" onchange="previewImage(this)" required>
                    <div class="form-text">JPEG, PNG, JPG, GIF, SVG — Max 2 MB</div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="imagePreview" style="display:none;margin-top:10px;">
                        <img id="previewImg" src="" alt="Aperçu"
                             style="width:50px;height:70px;border-radius:4px;object-fit:cover;border:2px solid var(--warn);">
                    </div>
                </div>
            </div>
            <hr style="border-color:var(--brd);margin:24px 0;">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('library.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Enregistrer le Livre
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
