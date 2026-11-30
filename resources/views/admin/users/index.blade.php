@extends('admin.template')

@section('title', 'Halaman User')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Data Users</h5>
            <button class="btn btn-primary" id="btnAdd">
                + Tambah Data
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_users">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah dan Edit User -->
<div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formUser">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="user_id">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" id="password">
                        <small class="text-muted" id="passwordInfo">
                            Minimal 8 karakter.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" id="address" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" id="role">
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSave">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    const apiUrl = '{{ url("/api/users") }}';
    const apiToken = @json(session('api_token'));

    const apiHeaders = {
        'Accept': 'application/json',
        'Authorization': 'Bearer ' + apiToken
    };

    const modalElement = document.getElementById('modalUser');
    const modalUser = new bootstrap.Modal(modalElement);

    // Menampilkan data user
    const table = $('#tb_users').DataTable({
        ajax: {
            url: '{{ route("list-users") }}',
            type: 'GET',
            dataSrc: 'data',
            headers: apiHeaders,
            error: function () {
                toastr.error('Gagal memuat data user.', 'Gagal');
            }
        },
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'name' },
            { data: 'email' },
            { data: 'phone', defaultContent: '-' },
            { data: 'address', defaultContent: '-' },
            { data: 'role', defaultContent: '-' },
            {
                data: null,
                orderable: false,
                render: function (data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">
                            Edit
                        </button>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">
                            Hapus
                        </button>
                    `;
                }
            }
        ]
    });

    // Membuka modal tambah
    $('#btnAdd').click(function () {
        $('#formUser')[0].reset();
        $('#user_id').val('');
        $('#modalTitle').text('Tambah User');
        $('#password').prop('required', true);
        $('#passwordInfo').text('Minimal 8 karakter.');
        modalUser.show();
    });

    // Menampilkan data user ke modal edit
    $('#tb_users').on('click', '.btn-edit', function () {
        const id = $(this).data('id');

        $.ajax({
            url: apiUrl + '/' + id,
            type: 'GET',
            headers: apiHeaders,
            success: function (res) {
                const user = res.data;

                $('#user_id').val(user.id);
                $('#name').val(user.name);
                $('#email').val(user.email);
                $('#password').val('');
                $('#phone').val(user.phone);
                $('#address').val(user.address);
                $('#role').val(user.role);

                $('#modalTitle').text('Edit User');
                $('#password').prop('required', false);
                $('#passwordInfo').text('Kosongkan jika tidak ingin mengganti password.');

                modalUser.show();
            },
            error: function (xhr) {
                toastr.error('Gagal mengambil data user.', 'Gagal');
            }
        });
    });

    // Simpan data tambah dan edit
    $('#formUser').submit(function (e) {
        e.preventDefault();

        const id = $('#user_id').val();
        const isEdit = id !== '';

        const dataUser = {
            name: $('#name').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            address: $('#address').val(),
            role: $('#role').val()
        };

        const password = $('#password').val();

        if (password !== '') {
            dataUser.password = password;
        }

        if (!isEdit && password === '') {
            toastr.error('Password wajib diisi.', 'Gagal');
            return;
        }

        $('#btnSave').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: isEdit ? apiUrl + '/' + id : apiUrl,
            type: isEdit ? 'PUT' : 'POST',
            headers: apiHeaders,
            data: dataUser,

            success: function (res) {
                modalUser.hide();
                table.ajax.reload(null, false);

                toastr.success(res.message, 'Berhasil');
                $('#formUser')[0].reset();
            },

            error: function (xhr) {
                let pesan = 'Terjadi kesalahan.';

                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        pesan = Object.values(xhr.responseJSON.errors)
                            .flat()
                            .join('\n');
                    } else {
                        pesan = xhr.responseJSON.message || pesan;
                    }
                }

                toastr.error(pesan, 'Gagal');
            },

            complete: function () {
                $('#btnSave').prop('disabled', false).text('Simpan');
            }
        });
    });

    // Hapus user
    $('#tb_users').on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        if (!confirm('Apakah kamu yakin ingin menghapus user ini?')) {
            return;
        }

        $.ajax({
            url: apiUrl + '/' + id,
            type: 'DELETE',
            headers: apiHeaders,

            success: function (res) {
                toastr.success(res.message, 'Berhasil');
                table.ajax.reload(null, false);
            },

            error: function (xhr) {
                const pesan = xhr.responseJSON
                    ? xhr.responseJSON.message
                    : 'Gagal menghapus user.';

                toastr.error(pesan, 'Gagal');
            }
        });
    });

});
</script>
@endpush
