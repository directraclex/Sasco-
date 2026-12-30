<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
class Setting extends Model{
 protected $guarded=[];
 public static function getValue(string $key,$default=null){
   try{$v=static::where('key',$key)->value('value');}catch(\Throwable $e){$v=null;}
   return $v===null?$default:$v;
 }
 public static function setValue(string $key,$value):void{
   static::updateOrCreate(['key'=>$key],['value'=>(string)$value]);
 }
}
