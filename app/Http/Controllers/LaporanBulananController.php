<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanBulanan;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class LaporanBulananController extends Controller
{
    // ===========================
    // TAMPIL + AUTO LOAD DATA
    // ===========================
    public function index(Request $request)
    {
        $nama_posyandu = $request->get('nama_posyandu', 'BELIMBING');
        $bulan = ucfirst(strtolower($request->get('bulan', 'Januari')));
        $tahun = $request->get('tahun', date('Y'));

        $laporan = LaporanBulanan::where('nama_posyandu', $nama_posyandu)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('no', 'asc')
            ->get();

        return view('laporan', compact('laporan', 'nama_posyandu', 'bulan', 'tahun'));
    }

    // ===========================
    // SIMPAN / UPDATE DATA
    // ===========================
    public function store(Request $request)
    {
        // ===========================
        // VALIDASI: HANYA ASI & PERKEMBANGAN BOLEH KOSONG
        // ===========================
        foreach ($request->no as $i => $no) {

            // Skip baris kosong total
            if (!$no) continue;

            $wajib = [
                'anak_ke','jk','kk','nik_anak','nama_anak',
                'bb_lahir','tb_lahir','kms','imd',
                'nama_ortu','nik_ortu','hp','alamat',
                'rt','rw','tgl_ukur','tb','cara_ukur',
                'bb','vit_a'
            ];

            foreach ($wajib as $field) {
                if (empty($request->{$field}[$i])) {
                    return back()->with(
                        'error',
                        "Kolom $field wajib diisi (baris No {$no})"
                    );
                }
            }
            // ASI & PERKEMBANGAN BOLEH KOSONG
        }

        // ===========================
        // KODE SIMPAN (TIDAK DIUBAH)
        // ===========================
        $count = count($request->no);

        for ($i = 0; $i < $count; $i++) {
            LaporanBulanan::updateOrCreate(
                [
                    'nama_posyandu' => $request->nama_posyandu,
                    'bulan' => $request->bulan,
                    'tahun' => $request->tahun,
                    'no' => $request->no[$i],
                ],
                [
                    'anak_ke' => $request->anak_ke[$i],
                    'jk' => $request->jk[$i],
                    'kk' => $request->kk[$i],
                    'nik_anak' => $request->nik_anak[$i],
                    'nama_anak' => $request->nama_anak[$i],
                    'bb_lahir' => $request->bb_lahir[$i],
                    'tb_lahir' => $request->tb_lahir[$i],
                    'kms' => $request->kms[$i],
                    'imd' => $request->imd[$i],
                    'nama_ortu' => $request->nama_ortu[$i],
                    'nik_ortu' => $request->nik_ortu[$i],
                    'hp' => $request->hp[$i],
                    'alamat' => $request->alamat[$i],
                    'rt' => $request->rt[$i],
                    'rw' => $request->rw[$i],
                    'tgl_ukur' => $request->tgl_ukur[$i],
                    'tb' => $request->tb[$i],
                    'cara_ukur' => $request->cara_ukur[$i],
                    'bb' => $request->bb[$i],
                    'vit_a' => $request->vit_a[$i],

                    'asi_1' => $request->asi_1[$i] ?? null,
                    'asi_2' => $request->asi_2[$i] ?? null,
                    'asi_3' => $request->asi_3[$i] ?? null,
                    'asi_4' => $request->asi_4[$i] ?? null,
                    'asi_5' => $request->asi_5[$i] ?? null,
                    'asi_6' => $request->asi_6[$i] ?? null,

                    'perkembangan_1' => $request->perkembangan_1[$i] ?? null,
                    'perkembangan_2' => $request->perkembangan_2[$i] ?? null,
                    'perkembangan_3' => $request->perkembangan_3[$i] ?? null,
                    'perkembangan_4' => $request->perkembangan_4[$i] ?? null,
                    'perkembangan_5' => $request->perkembangan_5[$i] ?? null,
                    'perkembangan_6' => $request->perkembangan_6[$i] ?? null,

                    'lila' => $request->lila[$i] ?? null,
                    'lika' => $request->lika[$i] ?? null,
                ]
            );
        }

        return redirect()->route('laporan', [
            'nama_posyandu' => $request->nama_posyandu,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ])->with('success', 'Data laporan berhasil disimpan!');
    }

    // ===========================
    // EXPORT PDF
    // ===========================
    public function exportPdf(Request $request)
    {
        $nama_posyandu = $request->query('nama_posyandu', 'BELIMBING');
        $bulan = ucfirst(strtolower($request->query('bulan', 'Januari')));
        $tahun = $request->query('tahun', date('Y'));

        $laporan = LaporanBulanan::where('nama_posyandu', $nama_posyandu)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('no', 'asc')
            ->get();

        if ($laporan->isEmpty()) {
            return redirect()->back()->with('error', 'Data laporan tidak ditemukan!');
        }

        return PDF::loadView('laporan.pdf', compact('laporan', 'nama_posyandu', 'bulan', 'tahun'))
            ->setPaper([0, 0, 827, 1169], 'landscape')
            ->download("laporan_{$nama_posyandu}_{$bulan}_{$tahun}.pdf");
    }
}