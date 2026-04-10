<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbstractSetting extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'abstracts_setting';

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];
    protected $casts = [
//        'phone' => 'array',
    ];
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
        'complete_at',
    ];

    protected static function booted()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->timestamps = false; // updated_at 자동 생성 비활성화
            $model->created_at = date('Y-m-d H:i:s'); // created_at 강제 생성
        });
    }

    // sdate 컬럼에 대한 설정자 (Setter)
    public function setSdateAttribute($value)
    {
        $this->attributes['sdate'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }

    // edate 컬럼에 대한 설정자 (Setter)
    public function setEdateAttribute($value)
    {
        $this->attributes['edate'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }

    public function setByData($data)
    {
        $this->sdate1 = $data->sdate1 ?? null;
        $this->edate1 = $data->edate1 ?? null;

        $this->del = $data->del ?? 'N';
    }

}
