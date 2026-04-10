<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'user_binfo';

    public $timestamps = false; // 자동 타임스탬프 사용 안 함

    protected $primaryKey = 'sid';

    protected $guarded = [];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function booted()
    {
        parent::boot();

        static::saving(function ($user) {

            if (checkUrl() !== 'admin') {
                $user->updated_at = time();
            }

        });
    }

    private function userConfig()
    {
        return getConfig('user');
    }

    public function setByData($data)
    {
//        $mobile = $data['mobile1']."-".$data['mobile2']."-".$data['mobile3'];

        if (empty($this->sid)) { /* 최초등록 */
            $this->kind = trim($data['kind']);
            $this->level = 'A';
            $this->user_id = trim($data['user_id']);
            $this->password = Hash::make(trim($data['password']));
            $this->created_at = date('Y-m-d H:i:s');
        }

        $this->name_kr = trim($data['name_kr']) ?? null;
        $this->first_name = trim($data['first_name']) ?? null;
        $this->last_name = trim($data['last_name']) ?? null;
        $this->country = trim($data['country']) ?? null;
        $this->sosok = trim($data['sosok']) ?? null;

        $this->sosok_kr = trim($data['sosok_kr']) ?? null;
        $this->sosok_en = trim($data['sosok_en']) ?? null;
        $this->birthday = trim($data['birthday']) ?? null;
        $this->affiliation = trim($data['affiliation']) ?? null;
        $this->mobile = trim($data['mobile']) ?? null;

        $this->license_yn = trim($data['license_yn']) ?? null;
        $this->license_number = trim($data['license_number']) ?? null;
        $this->gubun = trim($data['gubun']) ?? null;
        $this->title = trim($data['title']) ?? null;
        $this->title_etc = trim($data['title_etc']) ?? null;
        $this->department = trim($data['department']) ?? null;

    }

    public function setByModifyData($data)
    {
        $this->password = Hash::make(trim($data['password']));

        $this->updated_at = date('Y-m-d H:i:s');

        $this->name_kr = trim($data['name_kr']) ?? null;
        $this->first_name = trim($data['first_name']) ?? null;
        $this->last_name = trim($data['last_name']) ?? null;
        $this->sosok = trim($data['sosok']) ?? null;

        $this->sosok_kr = trim($data['sosok_kr']) ?? null;
        $this->sosok_en = trim($data['sosok_en']) ?? null;
        $this->birthday = trim($data['birthday']) ?? null;
        $this->affiliation = trim($data['affiliation']) ?? null;
        $this->mobile = trim($data['mobile']) ?? null;

        $this->license_yn = trim($data['license_yn']) ?? null;
        $this->license_number = trim($data['license_number']) ?? null;
        $this->gubun = trim($data['gubun']) ?? null;
        $this->title = trim($data['title']) ?? null;
        $this->title_etc = trim($data['title_etc']) ?? null;
        $this->department = trim($data['department']) ?? null;
    }

    public function getName()
    {
        return ($this->first_name ?? ''). ' '. ($this->last_name ?? '');
    }
    public function getCountry()
    {
        if($this->kind == 'domestic') {
            return "Korea, Republic of";
        }else{
            return $this->userConfig()['country'][$this->country ?? '']['cn'] ?? '';
        }
    }

    //기간 외 등록
    public function myExceptionDate()
    {
        return $this->hasOne(ExceptionDate::class, 'user_sid');
    }

    public function adminMyExceptionDateText()
    {
        return $this->myExceptionDate()->exists() ? 'O' : 'X';
    }

    public function myExceptionAbsDate()
    {
        return $this->hasOne(ExceptionDate::class, 'user_sid')->where('abs_yn','Y')->exists();
    }
    public function myExceptionRegDate()
    {
        return $this->hasOne(ExceptionDate::class, 'user_sid')->where('reg_yn','Y')->exists();
    }


    public function registration()
    {
        return $this->hasOne(RegistrationApply::class, 'user_sid')->where('complete', 'Y')->orderByDesc('sid');
    }

    public function registrationExist()
    {
        return RegistrationApply::where(['user_sid'=>$this->sid,'complete'=>'Y'])->exists();
    }

    public function adminRegistrationText()
    {
        return $this->registration()->exists() ? 'O' : 'X';
    }

    public function abstracts()
    {
        return $this->hasMany(AbstractApply::class, 'user_sid')->withTrashed()->orderByDesc('sid');
    }
    public function abstractsExist()
    {
        return AbstractApply::where(['user_sid'=>$this->sid,'complete'=>'Y'])->exists();
    }

    public function adminAbstractsText()
    {
        return $this->hasMany(AbstractApply::class, 'user_sid')->where('status', 'C')->exists() ? 'O' : 'X';
    }
}
