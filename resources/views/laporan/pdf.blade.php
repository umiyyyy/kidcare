<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan {{ $nama_posyandu }} - {{ $bulan }} {{ $tahun }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 9px;
            margin: 5px;
        }
        h2, p {
            text-align: center;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 3px;
            text-align: center;
            vertical-align: middle;
            font-size: 8px;
            word-break: break-word;
            white-space: normal;
        }
        th {
            background-color: #f2f2f2;
        }
        thead {
            display: table-header-group;
        }
    </style>
</head>
<body>

<h2>Laporan Bulanan {{ $nama_posyandu }}</h2>
<p>Bulan: {{ $bulan }} | Tahun: {{ $tahun }}</p>

@if($laporan->isEmpty())
    <p style="text-align:center;margin-top:20px;">Data laporan tidak tersedia.</p>
@else

<table>

<!-- ===================== -->
<!-- ATUR LEBAR KOLOM -->
<!-- ===================== -->
<colgroup>
    <col style="width:30px">   <!-- No -->
    <col style="width:40px">   <!-- Anak Ke -->
    <col style="width:50px">   <!-- JK -->
    <col style="width:110px">  <!-- No KK -->
    <col style="width:120px">  <!-- NIK Anak -->
    <col style="width:130px">  <!-- Nama Anak -->
    <col style="width:60px">   <!-- BB Lahir -->
    <col style="width:60px">   <!-- TB Lahir -->
    <col style="width:50px">   <!-- KMS -->
    <col style="width:50px">   <!-- IMD -->
    <col style="width:130px">  <!-- Nama Ortu -->
    <col style="width:120px">  <!-- NIK Ortu -->
    <col style="width:100px">  <!-- No HP -->
    <col style="width:150px">  <!-- Alamat -->
    <col style="width:40px">   <!-- RT -->
    <col style="width:40px">   <!-- RW -->
    <col style="width:100px">  <!-- Tgl Ukur -->
    <col style="width:60px">   <!-- TB -->
    <col style="width:60px">   <!-- Cara Ukur -->
    <col style="width:60px">   <!-- BB -->
    <col style="width:60px">   <!-- Vit A -->

    <!-- ASI -->
    @for($i=1;$i<=6;$i++)
        <col style="width:35px">
    @endfor

    <!-- Perkembangan -->
    <col style="width:60px">
    <col style="width:60px">
    <col style="width:60px">

    <col style="width:60px"> <!-- LILA -->
    <col style="width:60px"> <!-- LIKA -->
</colgroup>

<thead>
<tr>
    <th rowspan="3">No</th>
    <th rowspan="3">Anak Ke</th>
    <th rowspan="3">JK</th>
    <th rowspan="3">No KK</th>
    <th rowspan="3">NIK Anak</th>
    <th rowspan="3">Nama Anak</th>
    <th rowspan="3">BB Lahir</th>
    <th rowspan="3">TB Lahir</th>
    <th rowspan="3">KIA/KMS</th>
    <th rowspan="3">IMD</th>
    <th rowspan="3">Nama Ortu</th>
    <th rowspan="3">NIK Ortu</th>
    <th rowspan="3">No HP</th>
    <th rowspan="3">Alamat</th>
    <th rowspan="3">RT</th>
    <th rowspan="3">RW</th>
    <th rowspan="3">Tanggal Ukur</th>
    <th rowspan="3">TB</th>
    <th rowspan="3">Cara Ukur</th>
    <th rowspan="3">BB</th>
    <th rowspan="3">Vit A</th>
    <th colspan="6">ASI</th>
    <th colspan="3">Perkembangan</th>
    <th rowspan="3">LILA</th>
    <th rowspan="3">LIKA</th>
</tr>
<tr>
    <th colspan="6">Umur (Bulan)</th>
    <th>KPSP</th>
    <th>Buku</th>
    <th>Tindak</th>
</tr>
<tr>
    @for($i=1;$i<=6;$i++)
        <th>{{ $i }}</th>
    @endfor
    <th>DS/DM/DP</th>
    <th>S/TS</th>
    <th>SL/SU/R</th>
</tr>
</thead>

<tbody>
@foreach($laporan as $item)
<tr>
    <td>{{ $item->no }}</td>
    <td>{{ $item->anak_ke }}</td>
    <td>{{ $item->jk }}</td>
    <td>{{ $item->kk }}</td>
    <td>{{ $item->nik_anak }}</td>
    <td>{{ $item->nama_anak }}</td>
    <td>{{ $item->bb_lahir }}</td>
    <td>{{ $item->tb_lahir }}</td>
    <td>{{ $item->kms }}</td>
    <td>{{ $item->imd }}</td>
    <td>{{ $item->nama_ortu }}</td>
    <td>{{ $item->nik_ortu }}</td>
    <td>{{ $item->hp }}</td>
    <td>{{ $item->alamat }}</td>
    <td>{{ $item->rt }}</td>
    <td>{{ $item->rw }}</td>
    <td>{{ $item->tgl_ukur }}</td>
    <td>{{ $item->tb }}</td>
    <td>{{ $item->cara_ukur }}</td>
    <td>{{ $item->bb }}</td>
    <td>{{ $item->vit_a }}</td>

    @for($i=1;$i<=6;$i++)
        <td>{{ $item->{'asi_'.$i} ?? '-' }}</td>
    @endfor

    <td>{{ $item->kpsp ?? '-' }}</td>
    <td>{{ $item->buku ?? '-' }}</td>
    <td>{{ $item->tindak ?? '-' }}</td>
    <td>{{ $item->lila ?? '-' }}</td>
    <td>{{ $item->lika ?? '-' }}</td>
</tr>
@endforeach
</tbody>

</table>
@endif
</body>
</html>