@extends('admin.template')

@section('title', 'Edit Project')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="card-title mb-1">Edit Project</h2>
                    <p class="text-muted mb-4">
                        Perbarui informasi project kamu di bawah ini.
                    </p>

                    <form
                        action="{{ route('admin.project.update', $project->id) }}"
                        method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">
                                Judul Project
                            </label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $project->title) }}"
                                placeholder="Masukkan judul project"
                                required>

                            @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Deskripsi
                            </label>
                            <textarea
                                id="description"
                                name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="5"
                                placeholder="Masukkan deskripsi project"
                                required>{{ old('description', $project->description) }}</textarea>

                            @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            @if ($project->image)
                            <p class="form-label mb-2">Gambar Saat Ini</p>
                            <img
                                src="{{ asset('images/' . $project->image) }}"
                                alt="{{ $project->title }}"
                                class="img-thumbnail d-block mb-3"
                                style="max-width: 200px;">
                            @endif

                            <label for="image" class="form-label">
                                Ganti Gambar
                            </label>
                            <input
                                type="file"
                                id="image"
                                name="image"
                                class="form-control @error('image') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp">

                            @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <div class="form-text">
                                Opsional. Format: JPG, PNG, dan WebP.
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a
                                href="{{ route('admin.project.index') }}"
                                class="btn btn-outline-secondary">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection