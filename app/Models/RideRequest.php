<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RideRequest extends Model{
 protected $guarded=[];
 protected $casts=['desired_at'=>'datetime','estimated_fare'=>'integer','shared'=>'boolean'];
 public function rider(){return $this->belongsTo(User::class,'rider_id');}
 public function corridor(){return $this->belongsTo(Corridor::class);}
}
