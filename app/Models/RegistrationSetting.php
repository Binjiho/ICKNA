<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegistrationSetting extends Model
{
    use HasFactory;

    public $table = 'registration_setting';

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
    public function setSdate1Attribute($value)
    {
        $this->attributes['sdate1'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }
    public function setSdate2Attribute($value)
    {
        $this->attributes['sdate2'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }
    public function setSdate3Attribute($value)
    {
        $this->attributes['sdate3'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }

    // edate 컬럼에 대한 설정자 (Setter)
    public function setEdate1Attribute($value)
    {
        $this->attributes['edate1'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }
    public function setEdate2Attribute($value)
    {
        $this->attributes['edate2'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }
    public function setEdate3Attribute($value)
    {
        $this->attributes['edate3'] = (empty($value) || strpos($value, '0000-00-00') === 0) ? null : $value;
    }

    public function setByData($data)
    {
        $this->sdate1 = $data->sdate1 ?? null;
        $this->edate1 = $data->edate1 ?? null;
        $this->sdate2 = $data->sdate2 ?? null;
        $this->edate2 = $data->edate2 ?? null;
        $this->sdate3 = $data->sdate3 ?? null;
        $this->edate3 = $data->edate3 ?? null;

        $this->del = $data->del ?? 'N';
    }

}
