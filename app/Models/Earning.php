<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Earning extends Model{
 protected $guarded=[];
 protected $casts=['gross_amount'=>'integer','commission_amount'=>'integer','net_amount'=>'integer'];
 public function driver(){return $this->belongsTo(User::class,'driver_id');}
 public function booking(){return $this->belongsTo(Booking::class);}
}
