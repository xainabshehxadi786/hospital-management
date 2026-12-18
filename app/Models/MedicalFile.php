<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MedicalFile extends Model
{
    protected $fillable = [
        'patient_id', 'appointment_id', 'file_path', 'original_name',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
    // File ki details view ky liye
public function toRow(): array
{
    $disk = Storage::disk('public');
    $bytes = $disk->exists($this->file_path) ? $disk->size($this->file_path) : 0;
    $ext = strtolower(pathinfo($this->original_name, PATHINFO_EXTENSION));

    return [
        'name'        => $this->original_name,
        'title'       => $this->original_name,
        'size'        => $bytes >= 1048576 ? round($bytes / 1048576, 1) . ' MB' : round($bytes / 1024) . ' KB',
        'type'        => strtoupper($ext) ?: 'FILE',
        'uploaded_by' => 'Patient Upload',
        'date'        => $this->created_at->toDateString(),
        'icon'        => match (true) {
            $ext === 'pdf'                              => 'bi-file-earmark-pdf-fill text-danger',
            in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) => 'bi-file-earmark-image-fill text-primary',
            default                                     => 'bi-file-earmark-fill text-secondary',
        },
        'url'         => route('files.download', $this),
    ];
}
}