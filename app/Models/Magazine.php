<?php

namespace App\Models;

use App\CentralLogics\Helpers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Magazine extends Model
{    
    use HasFactory;
    protected $guarded = [];
    protected $appends = ['image_full_url', 'file_full_url'];
    
    public function getImageFullUrlAttribute(){
        $value = $this->cover_page;
        $year = Year::find($this->year_id);
        $month = Month::find($this->month_id);  
        if (count($this->storage) > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'image') {
                    return Helpers::get_full_url('backend/magazine_covers/' . $year->year . '/' . $month->month_name,$value,$storage['value']);
                }
            }
        }

        return Helpers::get_full_url('backend/magazine_covers/' . $year->year . '/' . $month->month_name,$value,'public');
    }

    public function getFileFullUrlAttribute(){
        $value = $this->file;
        $year = Year::find($this->year_id);
        $month = Month::find($this->month_id);  
        if (count($this->storage) > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'file') {
                    return Helpers::get_full_url('backend/magazines/' . $year->year . '/' . $month->month_name,$value,$storage['value']);
                }
            }
        }

        return Helpers::get_full_url('backend/magazines/' . $year->year . '/' . $month->month_name,$value,'public');
    }

    public function year()
    {
        return $this->belongsTo(Year::class, 'year_id');
    }
    
    public function month()
    {
        return $this->belongsTo(Month::class, 'month_id');
    }
    
    public function storage()
    {
        return $this->morphMany(Storage::class, 'data');
    } 
    
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($model) {
            if($model->isDirty('file')){
                $value = Helpers::getDisk();

                DB::table('storages')->updateOrInsert([
                    'data_type' => get_class($model),
                    'data_id' => $model->id,
                    'key' => 'file',
                ], [
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            if($model->isDirty('cover_page')){
                $value = Helpers::getDisk();

                DB::table('storages')->updateOrInsert([
                    'data_type' => get_class($model),
                    'data_id' => $model->id,
                    'key' => 'image',
                ], [
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

        });
    }

}
