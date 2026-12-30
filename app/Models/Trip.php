<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Trip extends Model{
 protected $guarded=[];
 protected $casts=['departure_at'=>'datetime','price_per_seat'=>'integer','solo_fare'=>'integer'];
 public function driver(){return $this->belongsTo(User::class,'driver_id');}
 public function corridor(){return $this->belongsTo(Corridor::class);}
 public function bookings(){return $this->hasMany(Booking::class);}
 public function seatsLeft():int{return max($this->seats_total-$this->seats_booked,0);}
 public function scopeBookable($q){return $q->where('status','scheduled')->where('departure_at','>',now())->whereColumn('seats_booked','<','seats_total');}
}
