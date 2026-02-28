<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MoveOutActivity extends Model
{
    protected $fillable = ['move_out_request_id', 'user_id', 'action', 'description', 'meta'];
    protected $casts = ['meta' => 'array'];
    public function user() { return $this->belongsTo(User::class); }
    public function moveOutRequest() { return $this->belongsTo(MoveOutRequest::class); }
}
