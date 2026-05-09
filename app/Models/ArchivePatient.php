<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivePatient extends Model {
    protected $table    = 'archive_patient';
    public    $timestamps = true; // created_at used as archive timestamp
    protected $fillable = [
        'dept_id', 'status_id',
        'queue_no', 'fname', 'mname', 'lname', 'gender',
        'served_at',
    ];

    public function department() {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function status() {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function getFullNameAttribute(): string {
        return trim("{$this->fname} " . ($this->mname ? "{$this->mname} " : '') . $this->lname);
    }

    // Convenience: readable status name for archive views
    public function getFinalStatusAttribute(): string {
        return $this->status?->name ?? 'Unknown';
    }

    // Alias: use created_at as the "archived at" time
    public function getArchivedAtAttribute(): string {
        return $this->created_at ? $this->created_at->format('Y-m-d H:i') : '—';
    }
}
