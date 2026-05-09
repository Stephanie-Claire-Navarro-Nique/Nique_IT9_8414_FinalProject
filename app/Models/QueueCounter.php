<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueCounter extends Model {
    protected $table    = 'queue_counter';
    public    $timestamps = false;
    protected $fillable = ['dept_id', 'counter', 'last_reset'];

    public function department() {
        return $this->belongsTo(Department::class, 'dept_id');
    }
}