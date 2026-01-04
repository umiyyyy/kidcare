<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanBulanan extends Model
{
    protected $table = 'laporan_bulanan';

    protected $fillable = [
        'nama_posyandu','bulan','tahun',
        'no','anak_ke','jk','kk','nik_anak','nama_anak',
        'bb_lahir','tb_lahir','kms','imd','nama_ortu','nik_ortu','hp','alamat','rt','rw',
        'tgl_ukur','tb','cara_ukur','bb','vit_a',
        'asi_1','asi_2','asi_3','asi_4','asi_5','asi_6',
        'perkembangan_1','perkembangan_2','perkembangan_3','perkembangan_4','perkembangan_5','perkembangan_6',
        'lila','lika'
    ];
}