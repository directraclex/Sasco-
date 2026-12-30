<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model{
 protected $guarded=[];
 protected $casts=['total_amount'=>'integer','commission_amount'=>'integer','driver_amount'=>'integer','discount_percent'=>'integer'];
 public function trip(){return $this->belongsTo(Trip::class);}
 public function rider(){return $this->belongsTo(User::class,'rider_id');}
 public function payment(){return $this->hasOne(Payment::class);}
 public function earning(){return $this->hasOne(Earning::class);}
 public function review(){return $this->hasOne(Review::class);}
}
