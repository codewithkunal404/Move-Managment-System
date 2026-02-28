<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TenancyAgreement extends Model
{
    protected $fillable = ['tenant_id','unit_id','start_date','end_date','security_deposit','monthly_rent','status'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function unit()   { return $this->belongsTo(Unit::class); }
}
