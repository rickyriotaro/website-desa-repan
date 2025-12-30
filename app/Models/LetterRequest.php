<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number',
        'letter_type',
        'applicant_name',
        'applicant_nik',
        'applicant_phone',
        'applicant_address',
        'purpose',
        'additional_data',
        'status',
        'admin_notes',
        'generated_file',
        'processed_at',
        'processed_by',
    ];

    protected $casts = [
        'additional_data' => 'array',
        'processed_at' => 'datetime',
        // Hapus cast untuk completed_at karena kolom tidak ada
    ];

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, "processed_by");
    }
}
