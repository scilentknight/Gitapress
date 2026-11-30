<?php

namespace App\Models;

use App\CentralLogics\Helpers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Audio extends Model
{
    use HasFactory;
    protected $table = 'audios';
        
    protected $appends = ['file_full_url'];

    public function getFileFullUrlAttribute(){
        $value = $this->file;
        if (count($this->storage) > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'file') {
                    return Helpers::get_full_url('backend/audios',$value,$storage['value']);
                }
            }
        }

        return Helpers::get_full_url('backend/audios',$value,'public');
    }
    
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
    
    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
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
        });
    }

}
