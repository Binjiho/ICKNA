<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbstractApply extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'abstracts_apply';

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

    public function setByStep1($data)
    {

        if(empty($this->sid)) {
            $this->user_sid = $data->user_sid ?? thisPK();
            $this->round = $data->round ?? null;
            $this->lang = $data->lang ?? 'K';
        }

        $this->category = $data->category ?? null;
        $this->type = $data->type ?? null;
        $this->classification = $data->classification ?? null;
        $this->title = trim($data->title) ?? null;
        $this->title_word = $data->title_word ?? 0;
        $this->aff_cnt = $data->aff_cnt ?? 0;
        $this->author_cnt = $data->author_cnt ?? 0;

        $this->editor_word = $data->editor_word ?? 0;

        //original
        $this->objective = trim($data->objective) ?? null;
        $this->methods = trim($data->methods) ?? null;
        $this->results = trim($data->results) ?? null;
        $this->conclusions = trim($data->conclusions) ?? null;

        //case
        $this->significance = trim($data->significance) ?? null;
        $this->cases = trim($data->cases) ?? null;
        $this->conclusion = trim($data->conclusion) ?? null;

        $this->keyword1 = trim($data->keyword1) ?? null;
        $this->keyword2 = trim($data->keyword2) ?? null;
        $this->keyword3 = trim($data->keyword3) ?? null;
        $this->keyword4 = trim($data->keyword4) ?? null;
        $this->keyword5 = trim($data->keyword5) ?? null;
        $this->keyword6 = trim($data->keyword6) ?? null;

        $this->same_chk = $data->same_chk ?? 'N';
        $this->p_country = $data->p_country ?? null;
        $this->p_email = $data->p_email ?? null;
        $this->p_position = $data->p_position ?? null;
        $this->p_position_etc = $data->p_position_etc ?? null;
        $this->p_ccode = $data->p_ccode ?? null;
        $this->p_phone = $data->p_phone ?? null;

        $this->c_country = $data->c_country ?? null;
        $this->c_email = $data->c_email ?? null;
        $this->c_position = $data->c_position ?? null;
        $this->c_position_etc = $data->c_position_etc ?? null;
        $this->c_ccode = $data->c_ccode ?? null;
        $this->c_phone = $data->c_phone ?? null;

        $this->agree = $data->agree ?? null;
        $this->del = $data->del ?? 'N';
        $this->complete = 'N';
    }

    public function setByStep2($data)
    {
        if(!empty($data->reg_num)){
            $this->reg_num = $data->reg_num;
        }
        $this->complete = 'Y';
        $this->complete_at = now();
    }

    public function setByAdmin($data)
    {
        $this->category = $data->category ?? null;
        $this->type = $data->type ?? null;
        $this->classification = $data->classification ?? null;
        $this->title = trim($data->title) ?? null;
        $this->title_word = $data->title_word ?? 0;
        $this->aff_cnt = $data->aff_cnt ?? 0;
        $this->author_cnt = $data->author_cnt ?? 0;

        $this->editor_word = $data->editor_word ?? 0;

        //original
        $this->objective = trim($data->objective) ?? null;
        $this->methods = trim($data->methods) ?? null;
        $this->results = trim($data->results) ?? null;
        $this->conclusions = trim($data->conclusions) ?? null;

        //case
        $this->significance = trim($data->significance) ?? null;
        $this->cases = trim($data->cases) ?? null;
        $this->conclusion = trim($data->conclusion) ?? null;

        $this->keyword1 = trim($data->keyword1) ?? null;
        $this->keyword2 = trim($data->keyword2) ?? null;
        $this->keyword3 = trim($data->keyword3) ?? null;
        $this->keyword4 = trim($data->keyword4) ?? null;
        $this->keyword5 = trim($data->keyword5) ?? null;
        $this->keyword6 = trim($data->keyword6) ?? null;

        $this->same_chk = $data->same_chk ?? 'N';
        $this->p_country = $data->p_country ?? null;
        $this->p_email = $data->p_email ?? null;
        $this->p_position = $data->p_position ?? null;
        $this->p_position_etc = $data->p_position_etc ?? null;
        $this->p_ccode = $data->p_ccode ?? null;
        $this->p_phone = $data->p_phone ?? null;

        $this->c_country = $data->c_country ?? null;
        $this->c_email = $data->c_email ?? null;
        $this->c_position = $data->c_position ?? null;
        $this->c_position_etc = $data->c_position_etc ?? null;
        $this->c_ccode = $data->c_ccode ?? null;
        $this->c_phone = $data->c_phone ?? null;

        $this->agree = $data->agree ?? null;
        $this->del = $data->del ?? 'N';
    }

    public function downloadUrl($field) // 게시판 첨부 파일 다운로드
    {
        return route('download', [
            'type' => 'only',
            'tbl' => 'abstracts_apply',
            'sid' => enCryptString($this->sid),
            'field' => $field,
        ]);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'sid', 'user_sid');
    }

    public function abstractSetting()
    {
        return AbstractSetting::first();
    }

    public function authors()
    {
        return $this->hasMany(Authors::class, 'abs_sid')->withTrashed()
//            ->orderByRaw("CASE WHEN presenter_yn = 'Y' THEN 0 ELSE 1 END")
//            ->orderByRaw("CASE WHEN c_author_yn = 'Y' THEN 0 ELSE 1 END")
            ->orderBy('sid');
    }

    public function presenter()
    {
        return $this->hasOne(Authors::class, 'abs_sid', 'sid')
            ->where('presenter_yn', 'Y');
    }

    public function corresponder()
    {
        return $this->hasOne(Authors::class, 'abs_sid', 'sid')
            ->where('c_author_yn', 'Y');
    }

    public function affiliations()
    {
        return $this->hasMany(Affiliations::class, 'abs_sid')->withTrashed()->orderBy('sid');
    }


}
