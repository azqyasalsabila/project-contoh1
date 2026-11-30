@extends('admin.template')

@section('title', 'Data Project')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Data Project</h5>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.projects.pdf') }}"
                   class="btn btn-danger">
                    Export PDF
                </a>

                <a href="{{ route('admin.projects.create') }}"
                   class="btn btn-primary">
                    Tambah Data
                </a>
            </div>
        </div>

        {{-- Pesan Berhasil --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Pesan Error --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Tabel Project --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">

                <thead class="table-light">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Judul Project</th>
                        <th>Deskripsi</th>
                        <th>Teknologi</th>
                        <th>Gambar</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $project->title }}
                            </td>

                            <td>
                                {{ $project->description }}
                            </td>

                            <td>
                                {{ $project->teknologi }}
                            </td>

                            <td class="text-center">
                                @if($project->image)
                                    <img src="{{ asset('images/' . $project->image) }}"
                                         alt="Gambar Project"
                                         width="80"
                                         height="60"
                                         style="object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $project->status }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.projects.edit', $project->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus project ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada data project.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
