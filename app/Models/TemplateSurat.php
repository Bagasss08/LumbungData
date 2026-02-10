<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateSurat extends Model
{
    use HasFactory;

    protected $table = 'template_surat';

    protected $fillable = [
        'jenis_surat_id',
        'versi_template',
        'bahasa',
        'isi_template',
        'status_berlaku',
        'tanggal_penetapan',
    ];

    protected $casts = [
        'status_berlaku' => 'boolean',
        'tanggal_penetapan' => 'date',
    ];
}
