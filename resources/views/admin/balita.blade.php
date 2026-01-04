@extends('admin.layout')

@section('content')
<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">Data Balita</h4>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Balita</th>
                <th>Umur</th>
                <th>Nama Orang Tua</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td colspan="5" class="text-center text-muted">
                    Belum ada data balita. Silakan tambahkan data.
                </td>
            </tr>
        </tbody>
    </table>

</div>
@endsection
