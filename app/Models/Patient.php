<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model {
    protected $table     = 'patient';
    public    $timestamps = true;   // created_at & updated_at used for ordering/serving
    protected $fillable  = [
        'dept_id', 'status_id', 'queue_count_id',
        'queue_no', 'fname', 'mname', 'lname', 'gender',
    ];

    public function department() {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function status() {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function queueCounter() {
        return $this->belongsTo(QueueCounter::class, 'queue_count_id');
    }

    public function getFullNameAttribute(): string {
        return trim("{$this->fname} " . ($this->mname ? "{$this->mname} " : '') . $this->lname);
    }

    // Convenience alias used in some blade views
    public function getNameAttribute(): string {
        return $this->full_name;
    }
}
