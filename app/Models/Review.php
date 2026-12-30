<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Review extends Model{
 protected $guarded=[];
 public function booking(){return $this->belongsTo(Booking::class);}
 public function rider(){return $this->belongsTo(User::class,'rider_id');}
 public function driver(){return $this->belongsTo(User::class,'driver_id');}
}
