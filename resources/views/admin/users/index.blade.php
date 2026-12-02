@extends('admin.template')

@section('title', 'Halaman Users')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center card-header">
                    <h5 class="card-title mb-0">Data Users</h5>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" id="btn-add-user">
                            Tambah Data
                        </button>
                    </div>
                </div>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered w-100" id="tb_user">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
    <script>
$(document).ready(function() {
    $('#tb_user').DataTable({
        ajax: {
            url: "{{ route('list-users') }}",
            dataSrc: "data",
            type: "GET",
            headers: {
                'Authorization': 'Bearer ' + API_TOKEN,
                'Accept': 'application/json'
            },
            error: function(xhr, error, thrown) {
                let message = xhr.responseJSON?.message;
                if (!message && xhr.responseText) {
                    try {
                        message = JSON.parse(xhr.responseText)?.message;
                    } catch (e) {}
                }
                toastr.error(message || 'Gagal mengambil data pengguna');
            }
        },
        columns: [
            {
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'name'
            },
            {
                data: 'email'
            },
            {
                data: 'phone',
                defaultContent: '-'
            },
            {
                data: 'role',
                defaultContent: '-'
            },
            {
                data: null,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">Edit</button>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">Delete</button>
                    `;
                }
            }
        ],
        initComplete: function(settings, json) {
            if (json && json.message) {
                toastr.success(json.message);
            }
        }
    });
});

    </script>
@endpush