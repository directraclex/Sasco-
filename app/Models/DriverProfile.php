<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DriverProfile extends Model{
 protected $guarded=[];
 protected $casts=['weekly_plan_until'=>'datetime','is_approved'=>'boolean','rating'=>'float'];
 public function user(){return $this->belongsTo(User::class);}
 public function weeklyPlanActive():bool{return $this->plan==='weekly' && $this->weekly_plan_until && $this->weekly_plan_until->isFuture();}
}
