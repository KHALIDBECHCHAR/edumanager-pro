@extends('layout')
@section('title', 'Modifier — ' . $book->title)
@section('page-title', 'Modifier le Livre')
@section('page-subtitle', $book->title)

@section('content')

<div class="pg-head">
    <div>
        <h1 class="pg-title"><i class="bi bi-pencil-square me-2" style="color:var(--warn);"></i>Modifier le Livre</h1>
        <p class="pg-sub">Mise à jour de : {{ $book->title }}</p>
    </div>
    <a href="{{ route('library.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-hd">
        <div class="card-hd-ic" style="background:rgba(245,158,11,0.1);">
            <i class="bi bi-book" style="color:var(--warn);"></i>
        </div>
        <span>Modifier : {{ $book->title }}</span>
    </div>
    <div class="card-bd">
        <form action="{{ route('library.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Titre du Livre <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                           name="title" value="{{ old('title', $book->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Auteur <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('author') is-invalid @enderror"
                           name="author" value="{{ old('author', $book->author) }}" required>
                    @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">ISBN <span style="color:var(--danger);">*</span></label>
                    <input type="text" class="form-control @error('isbn') is-invalid @enderror"
                           name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
                    @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Catégorie <span style="color:var(--danger);">*</span></label>
                    <select class="form-select @error('category') is-invalid @enderror" name="category" required>
                        <option value="">— Sélectionner —</option>
                        @foreach(['Roman','Science','Histoire','Mathématiques','Physique','Littérature','Philosophie','Informatique','Biographie','Autre'] as $c)
                            <option value="{{ $c }}" {{ old('category',$book->category)==$c?'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Quantité Disponible <span style="color:var(--danger);">*</span></label>
                    <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                           name="quantity" value="{{ old('quantity', $book->quantity) }}" min="0" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image de Couverture</label>
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                        <img src="/image/{{ $book->image }}" alt="{{ $book->title }}"
                             style="width:38px;height:52px;border-radius:4px;object-fit:cover;border:1px solid var(--brd);"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(substr($book->title,0,2)) }}&background=f59e0b&color=fff&size=38'">
                        <span style="font-size:0.8rem;color:var(--tx3);">Couverture actuelle</span>
                    </div>
                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                           name="image" accept="image/*" onchange="previewImage(this)">
                    <div class="form-text">Laisser vide pour conserver l'image actuelle</div>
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
