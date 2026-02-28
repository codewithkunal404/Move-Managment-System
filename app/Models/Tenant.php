<?php
// app/Models/Tenant.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'user_id', 'status'];

    public function user() { return $this->belongsTo(User::class); }
    public function agreements() { return $this->hasMany(TenancyAgreement::class); }
    public function moveOutRequests() { return $this->hasMany(MoveOutRequest::class); }

    public function activeAgreement()
    {
        return $this->agreements()->where('status', 'active')->with('unit')->first();
    }
}
