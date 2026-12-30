<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Corridor extends Model{
 protected $guarded=[];
 protected $casts=['is_active'=>'boolean','solo_fare'=>'integer','distance_km'=>'float'];
 public function trips(){return $this->hasMany(Trip::class);}
 public function scopeActive($q){return $q->where('is_active',true);}
 public function label():string{return $this->origin.' → '.$this->destination;}
}
