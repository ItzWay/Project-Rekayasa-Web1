@extends('layouts.app')

@section('title', 'Project')

@section('content')

<div class="container mt-5">

    <div class="mb-4 text-center">
        <h2 class="fw-bold">Portofolio Project</h2>
        <p>Daftar project mahasiswa Universitas Pamulang</p>
    </div>

    <div class="row justify-content-center g-4">

        @foreach ($projects as $project)
        <div class="col-md-4 mb-4">

            <div class="card h-100">

                <img
                    src="{{ asset('images/' . $project->image) }}"
                    class="card-img-top"
                    alt="{{ $project->title }}"
                    style="height: 200px; object-fit: cover;">

                <div class="card-body">

                    <span class="badge {{ $project->status === 'selesai' ? 'bg-success' : 'bg-warning' }} mb-2">
                        {{ $project->status }}
                    </span>

                    <h5 class="card-title">
                        {{ $project->title }}
                    </h5>

                    <p class="card-text">
                        {{ Str::limit($project->description, 50) }}
                    </p>

                </div>

                <div class="card-footer">

                    <div class="mb-2">
                        <small class="text-muted">
                            Tech: {{ $project->teknologi }}
                        </small>
                    </div>
                    <a href="{{ route('project.show', $project->id) }}" class="btn btn-primary">Lihat Detail</a>
                </div>

            </div>

        </div>
        @endforeach

    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection