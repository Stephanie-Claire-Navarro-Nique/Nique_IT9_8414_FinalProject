<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeptQrToken extends Model {
    protected $table    = 'dept_qr_token';
    public    $timestamps = false;
    protected $fillable = ['dept_id', 'token'];

    public function department() {
        return $this->belongsTo(Department::class, 'dept_id');
    }
}