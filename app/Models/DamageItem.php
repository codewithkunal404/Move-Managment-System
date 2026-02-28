<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DamageItem extends Model
{
    protected $fillable = ['move_out_request_id', 'description', 'charge', 'photo_path'];
    protected $casts = ['charge' => 'decimal:2'];
    public function moveOutRequest() { return $this->belongsTo(MoveOutRequest::class); }
}
