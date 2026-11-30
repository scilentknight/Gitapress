<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\DB;

class Book extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    protected $appends = ['image_full_url', 'file_full_url'];
    
    public function getImageFullUrlAttribute(){
        $value = $this->book_cover;
        if (count($this->storage) > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'image') {
                    return Helpers::get_full_url('backend/book_covers',$value,$storage['value']);
                }
            }
        }

        return Helpers::get_full_url('backend/book_covers',$value,'public');
    }

    public function getFileFullUrlAttribute(){
        $value = $this->book_file;
        if (count($this->storage) > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'file') {
                    return Helpers::get_full_url('backend/books',$value,$storage['value']);
                }
            }
        }

        return Helpers::get_full_url('backend/books',$value,'public');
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
            if($model->isDirty('book_file')){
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
            
            if($model->isDirty('book_cover')){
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
