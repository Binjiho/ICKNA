<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegistrationApply extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'registration_apply';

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
        'payment_at',
        'refund_request_at',
        'refund_complete_at',
    ];

    protected static function booted()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->timestamps = false; // updated_at 자동 생성 비활성화
            $model->created_at = date('Y-m-d H:i:s'); // created_at 강제 생성
        });
    }

    public function setByData($data)
    {
        if(empty($this->sid)) {
            $this->reg_num = $data->reg_num ?? null;
            $this->user_sid = $data->user_sid ?? thisPK();
            $this->price_unit = $data->price_unit ?? null; //국내,국외
            $this->round = $data->round ?? null; //차수
        }

        $this->user_chk = $data->user_chk ?? 'Y'; //신경과학회 회원 여부
        if($this->user_chk == 'N'){
            $this->neuro_id = null;
        }else{
            $this->neuro_id = $data->neuro_id ?? null; //신경과학회 회원 아이디
        }

        $this->category = $data->category ?? null;
        $this->tot_price = $data->tot_price ?? 0;
    }

    public function setByComplete($data)
    {
        if(!empty($data->reg_num)){
            $this->reg_num = $data->reg_num;
        }
        $this->pay_method = $data->pay_method ?? null;
        $this->pay_status = $data->pay_status ?? 'N';
        $this->send_name = $data->send_name ?? null;
        $this->send_date = $data->send_date ?? null;

    }

    public function setByAdmin($data)
    {
        $this->user_chk = $data->user_chk ?? 'Y'; //신경과학회 회원 여부
        if($this->user_chk == 'N'){
            $this->neuro_id = null;
        }else{
            $this->neuro_id = $data->neuro_id ?? null; //신경과학회 회원 아이디
        }

        $this->category = $data->category ?? null;
        $this->tot_price = $data->tot_price ?? 0;
    }


    public function downloadUrl($field) // 게시판 첨부 파일 다운로드
    {
        return route('download', [
            'type' => 'only',
            'tbl' => 'registration_apply',
            'sid' => enCryptString($this->sid),
            'field' => $field,
        ]);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'sid', 'user_sid');
    }

    public function registrationSetting()
    {
        return RegistrationSetting::first();
    }

    public function abs()
    {
        return $this->hasMany(AbstractApply::class, 'user_sid', 'user_sid');
    }

    public function absRegist()
    {
        return AbstractApply::where('user_sid',$this->user_sid)->exists();
    }

    public function getRegConfig()
    {
        return config('site.registration');
    }
    public function getCategoryText()
    {
        $config = $this->getRegConfig(); // 필요할 때만 호출

        $unit = $this->price_unit ?? '';
        $category  = $this->category ?? '';
        $round = $this->round ?? '';

        $categoryText   = $config['category'][$category] ?? '';
        $unitText  = $config['price_unit'][$unit] ?? '';
        $price     = $config['price'][$unit][$category][$round] ?? 0;

        return "{$categoryText}: {$unitText} " . number_format($price);
    }

    
}
