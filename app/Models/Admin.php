<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable {
    use Notifiable;

    protected $table    = 'admin';
    protected $fillable = ['fname', 'mname', 'lname', 'email', 'password'];
    protected $hidden   = ['password', 'remember_token'];

    // The admin table has no updated_at column
    public $timestamps = false;
    const  CREATED_AT  = 'created_at';

    public function getFullNameAttribute(): string {
        return trim("{$this->fname} " . ($this->mname ? "{$this->mname} " : '') . $this->lname);
    }
}