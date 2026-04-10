<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UserNeuro extends Authenticatable
{
    use HasFactory;

    protected $connection = 'mysql_neuro'; // 연결 설정

    protected $table = 'user_binfo';

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'user_passwd',
    ];

    protected $casts = [

    ];


//    public function isLifeMember() // 종신회원
//    {
//        return ($this->isLifeMember() == 'Y');
//    }


//    public function getLifelongPrice($listSid)
//    {
//        $kind = DB::connection('mysql')->table('lifelong_tbl_sub')->where('sid', $listSid)->value('kind');
//
//        if( $kind ){
//            $kindPrice = DB::connection('mysql')->table('education_category')->where('sid', $kind)->value('price');
//            return $kindPrice ?? 0;
//        }else{
//            return 0;
//        }
//    }
}
