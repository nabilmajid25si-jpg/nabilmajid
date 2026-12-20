@extends('layouts.admin.app')

@section('title', 'Profile')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-0">Profile</h1>
    <p class="text-muted mb-0">Perbarui foto profil akun kamu.</p>
</div>

<div class="card border-0 shadow-sm" style="max-width: 560px;">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img id="photo-preview" src="{{ $user->photo_url }}" alt="Foto {{ $user->name }}"
                 class="rounded-circle border" style="width:96px;height:96px;object-fit:cover;">
            <div>
                <div class="fw-semibold">{{ $user->name }}</div>
                <div class="text-muted small">{{ $user->email }}</div>
                <span class="badge bg-primary">{{ $user->role }}</span>
            </div>
        </div>

        
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="photo" class="form-label">Foto Profil</label>
                <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp"
                       class="form-control @error('photo') is-invalid @enderror">
                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Format jpg, jpeg, png, webp. Maksimal 2 MB.</div>
            </div>
            <button type="submit" class="btn btn-info">Simpan Foto</button>
        </form>

        @if ($user->photo)
            <form action="{{ route('profile.photo.destroy') }}" method="POST" class="mt-3"
                  onsubmit="return confirm('Hapus foto profil?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Hapus Foto
                </button>
            </form>
        @endif
    </div>
</div>

<script>
    // Preview foto sebelum diupload
    document.getElementById('photo').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) document.getElementById('photo-preview').src = URL.createObjectURL(file);
    });
</script>
@endsection
