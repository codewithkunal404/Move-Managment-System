<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = ['unit_number','building','floor','monthly_rent','status'];
    public function agreements() { return $this->hasMany(TenancyAgreement::class); }
    public function moveOutRequests() { return $this->hasMany(MoveOutRequest::class); }
}

// ─────────────────────────────────────────────────────────────────────────────

// Save as app/Models/TenancyAgreement.php
