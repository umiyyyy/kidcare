@extends('admin.layout')

@section('content')
<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">Edit Pengguna</h4>

    <form id="editForm" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Pengguna</label>
            <input type="text" name="name" class="form-control" id="name" value="{{ $user->name }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="email" value="{{ $user->email }}" required>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <input type="text" name="role" class="form-control" id="role" value="{{ $user->role }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

<!-- Pesan sukses -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#editForm').on('submit', function (e) {
            e.preventDefault(); // Mencegah form untuk submit secara default

            var id = "{{ $user->id }}";  // Ambil ID pengguna yang sedang diedit
            var name = $('#name').val();
            var email = $('#email').val();
            var role = $('#role').val();

            // Mengirimkan data ke server menggunakan AJAX
            $.ajax({
                url: '/admin/update/' + id,  // Pastikan URL ini benar
                method: 'POST',
                data: {
                    _token: $('input[name="_token"]').val(),
                    name: name,
                    email: email,
                    role: role
                },
                success: function (response) {
                    // Menampilkan pesan sukses
                    alert(response.success);

                    // Pengalihan ke halaman daftar pengguna
                    window.location.href = '/admin/datapengguna';  // Ganti dengan URL halaman yang kamu inginkan
                },
                error: function (xhr, status, error) {
                    alert('Terjadi kesalahan: ' + error);
                }
            });
        });
    });
</script>
@endsection
