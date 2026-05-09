<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Staff extends Authenticatable {
    use Notifiable;

    protected $table    = 'staff';
    protected $fillable = ['dept_id', 'fname', 'mname', 'lname', 'email', 'gender', 'password'];
    protected $hidden   = ['password', 'remember_token'];

    // The staff table only has created_at, no updated_at column.
    public $timestamps      = false;
    const  CREATED_AT       = 'created_at';

    // Manually set created_at on insert only
    protected static function booted(): void {
        static::creating(function ($model) {
            if (empty($model->created_at)) {
                $model->created_at = now();
            }
        });
    }

    public function department() {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function getFullNameAttribute(): string {
        return trim("{$this->fname} " . ($this->mname ? "{$this->mname} " : '') . $this->lname);
    }
}
