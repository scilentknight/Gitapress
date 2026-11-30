<?php

namespace App\Models;

use App\CentralLogics\Helpers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Blog extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    protected $appends = ['image_full_url'];
    
    public function getImageFullUrlAttribute(){
        $value = $this->cover_image;
        if (count($this->storage) > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'image') {
                    return Helpers::get_full_url('backend/blog/cover_image',$value,$storage['value']);
                }
            }
        }

        return Helpers::get_full_url('backend/blog/cover_image',$value,'public');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    
    public function storage()
    {
        return $this->morphMany(Storage::class, 'data');
    } 
    
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($model) {
            
            if($model->isDirty('cover_image')){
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
