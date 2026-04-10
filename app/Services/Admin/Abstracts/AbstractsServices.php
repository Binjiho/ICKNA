<?php

namespace App\Services\Admin\Abstracts;

use App\Models\AbstractSetting;
use App\Models\AbstractApply;

use App\Exports\AbstractExcel;
use App\Models\Affiliations;
use App\Models\Authors;

use App\Services\MailRealSendServices;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use ZipArchive;
use Illuminate\Support\Facades\DB;


/**
 * Class AbstractServices
 * @package App\Services
 */
class AbstractsServices extends AppServices
{
    private $abstractConfig;
    private $userConfig;
    private $webAbstractServices;

    public function __construct()
    {
        $this->abstractConfig = config("site.abstracts");
        $this->userConfig = config("site.user");
        $this->abstractSetting = AbstractSetting::first();
        $this->webAbstractServices = "App\\Services\\Abstracts\\AbstractsServices";
    }

    public function indexService(Request $request)
    {
        $this->data['abstractSetting'] = $this->abstractSetting;

        $li_page = $request->li_page ?? 20;
        $abstractCase = $request->case ?? '';

        $query = AbstractApply::orderByDesc('sid');

        switch ($abstractCase) {
            case 'elimination' :
                $query->where('del','Y');
                $excelName = 'Cancel_List';
                $query = $query->onlyTrashed();
                break;

            case 'domestic' :
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('country', '=', "KR");
                });
                break;
            case 'overseas' :
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('country', '!=', "KR");
                });
                break;

            default:
                $query->where('del','N');
                $excelName = 'All_Abstracts_List';
                break;
        }

        if ($request->reg_num) {
            $query->where('reg_num', 'like', "%{$request->reg_num}%");
        }
        if ($request->category) {
            $query->where('category', '=', $request->category);
        }
        if ($request->user_id) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('user_id', 'like', "%{$request->user_id}%");
            });
        }
        if ($request->name_kr) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name_kr', 'like', "%{$request->name_kr}%")
                    ->orWhere('first_name', 'like', "%{$request->name_kr}%")
                    ->orWhere('last_name', 'like', "%{$request->name_kr}%");

            });
        }

        if ($request->p_name) {
            $query->whereHas('authors', function($q) use ($request) {
                $q->where('presenter_yn', 'Y');
                $q->where(function($subQ) use ($request) {
                    $subQ->where('first_name', 'like', "%{$request->p_name}%")
                        ->orWhere('last_name', 'like', "%{$request->p_name}%");
                });
            });
        }
        if ($request->c_name) {
            $query->whereHas('authors', function($q) use ($request) {
                $q->where('c_author_yn', 'Y');
                $q->where(function($subQ) use ($request) {
                    $subQ->where('first_name', 'like', "%{$request->c_name}%")
                        ->orWhere('last_name', 'like', "%{$request->c_name}%");
                });
            });
        }

        if ($request->country) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('country', 'like', "%{$request->country}%");
            });
        }
        if ($request->complete) {
            $query->where('complete', '=', $request->complete);
        }
        if ($request->title) {
            $query->where('title', 'like', "%{$request->title}%");
        }
        if ($request->classification) {
            $query->where('classification', '=', $request->classification);
        }
        if ($request->type) {
            $query->where('type', '=', $request->type);
        }


        // 워드 미리보기
        if ($request->wordPreview) {
            $word_query = clone $query;
            $word_query->where('complete','Y');
            $phpWord = $this->makeWordFile($word_query);

            // Word 내용을 HTML로 변환
            $writer = IOFactory::createWriter($phpWord, 'HTML');

            ob_start();
            $writer->save('php://output');

            $this->data['word'] = ob_get_clean();

            return $this->data;
        }

        // 워드 다운로드
        if ($request->word) {
            $word_query = clone $query;
            $word_query->where('complete','Y');
            $phpWord = $this->makeWordFile($word_query);

            // 파일명을 설정하고 파일을 서버에 저장하지 않고 직접 다운로드하도록 설정
            $fileName = $excelName . '.docx';
            $temp_file = tempnam(sys_get_temp_dir(), $fileName);

            // 파일 작성
            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($temp_file);

            // 파일 다운로드
            return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
        }


        // 엑셀 다운로드 할때
        if ($request->excel) {
            $this->data['total'] = $query->count();
            $this->data['collection'] = $query->lazy();
            $this->data['abstractConfig'] = $this->abstractConfig;
            $this->data['userConfig'] = $this->userConfig;

            return (new CommonServices())->excelDownload(new AbstractExcel($this->data), date('Y-m-d')."_{$excelName}");
        }

        // 전체 카운트
        $this->data['total_cnt'] = $query->count();

        $this->data['domestic_cnt'] = (clone $query)->whereHas('user', function($q) {
            $q->where('country', 'KR'); // user 테이블의 country 컬럼 기준
        })->count();
        $this->data['overseas_cnt'] = $this->data['total_cnt'] - $this->data['domestic_cnt'];

        //complete
        $this->data['completeCnt'] = AbstractApply::where('del','N')->get('complete')->groupBy('complete')
            ->map(function ($group) {
                return $group->count();
            });

        //presentation_type
        $this->data['typeCnt'] = AbstractApply::where('del','N')->get('type')->groupBy('type')
            ->map(function ($group) {
                return $group->count();
            });

        //category
        $this->data['categoryCnt'] = AbstractApply::where('del','N')->get('category')->groupBy('category')
            ->map(function ($group) {
                return $group->count();
            });

        //classification
        $this->data['classificationCnt'] = AbstractApply::where('del','N')->get('classification')->groupBy('classification')
            ->map(function ($group) {
                return $group->count();
            });

        //country
        $this->data['countryCnt'] = AbstractApply::where('abstracts_apply.del', 'N')
            ->join('user_binfo', 'abstracts_apply.user_sid', '=', 'user_binfo.sid')
            ->select('user_binfo.country', DB::raw('count(*) as count'))
            ->groupBy('user_binfo.country')
            ->pluck('count', 'country');

        $list = $query->paginate($li_page)->appends($request->query());

        $this->data['list'] = setListSeq($list);
        $this->data['li_page'] = $li_page;

        $this->data['abstractCase'] =  ['case' => $abstractCase];


        return $this->data;
    }

    private function addAbstractContent($section, $title, $value)
    {
//        $section->addText($title . ' :', ['name' => 'Arial', 'size' => 11, 'bold' => true]);

        $section->addText(
            $title,
            ['name' => 'Arial', 'size' => 11, 'bold' => true],
            ['alignment' => 'left']
        );

        if (empty(trim($value))) {
            $section->addTextBreak();
            return;
        }

        // 1. [Word 특화 청소]
        $contents = preg_replace('/<div[^>]*>/i', '<p>', $value); // div 시작태그를 p로 변경 (문단 유지)
        $contents = preg_replace('/<\/div>/i', '</p>', $contents); // div 종료태그를 p 종료로 변경
        $contents = preg_replace('/<span[^>]*>|<\/span>/i', '', $contents);
        $contents = preg_replace('/<p[^>]*>/i', '<p>', $contents);
        $contents = preg_replace('/<o:p[^>]*>|<\/o:p>/i', '', $contents);

        // 2. [추가: em, i 태그 제거] 💡 이탤릭 태그들은 여기서 미리 삭제 (텍스트는 유지)
        $contents = preg_replace('/<[\/]? (?:em|i)\b[^>]*>/ix', '', $contents);

        // 3. [리스트 처리]
        $contents = preg_replace('/<ul[^>]*>|<\/ul>/i', '', $contents);
        $contents = preg_replace('/<li[^>]*>/i', '<br>• ', $contents);
        $contents = preg_replace('/<\/li>/i', '', $contents);

        // 4. [수학 기호 보호막] 💡 em, i는 이미 지웠으므로 보호 목록에서 제외
        $contents = preg_replace('/<(?![\/]? (?:p|br|sup|sub|strong|b|ul|li)\b)/ix', '||LT||', $contents);

        // 5. [Strip] 최종적으로 허용할 태그만 남김 (em, i는 이미 2번에서 제거됨)
        $contents = strip_tags($contents, '<p><br><sup><sub><strong><b>');

        // 6. [기호 복구 및 디코딩]
        $contents = str_replace('||LT||', '<', $contents);
        $contents = html_entity_decode($contents, ENT_QUOTES, 'UTF-8');

        // 7. [정화 작업]
        $contents = str_replace(['&nbsp;', "\xc2\xa0"], ' ', $contents);
        $contents = preg_replace('/\s+/', ' ', $contents);
        $contents = preg_replace('/[^\x{0009}\x{000a}\x{000d}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}]+/u', '', $contents);

        // 8. [안전 출력]
        $textRun = $section->addTextRun(['alignment' => 'left']);

        $parts = preg_split('/(<(?:p|br|sup|sub|strong|b)\b[^>]*>|<\/(?:p|sup|sub|strong|b)>)/i', $contents, -1, PREG_SPLIT_DELIM_CAPTURE);

        $isSup = false; $isSub = false; $isBold = false;
        foreach ($parts as $part) {
            if ($part === '') continue;
            $lowerPart = strtolower($part);

            if (in_array($lowerPart, ['<p>', '</p>', '<br>', '<br/>', '<br />'])) {
                $textRun->addTextBreak();
            } elseif ($lowerPart == '<sup>') {
                $isSup = true;
            } elseif ($lowerPart == '</sup>') {
                $isSup = false;
            } elseif ($lowerPart == '<sub>') {
                $isSub = true;
            } elseif ($lowerPart == '</sub>') {
                $isSub = false;
            } elseif (in_array($lowerPart, ['<strong>', '<b>'])) {
                $isBold = true;
            } elseif (in_array($lowerPart, ['</strong>', '</b>'])) {
                $isBold = false;
            } else {
                $style = ['name' => 'Arial', 'size' => 10];
                if ($isSup) $style['superScript'] = true;
                if ($isSub) $style['subScript'] = true;
                if ($isBold) $style['bold'] = true;

                $textRun->addText($part, $style);
            }
        }
        $section->addTextBreak();
    }
    private function makeWordFile($query)
    {
        // 새로운 PHPWord 객체 생성
        $phpWord = new PhpWord();
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];  // 허용되는 이미지 확장자 목록
        $pregReplace = '/<[^a-zA-Z_]/'; // XML 에러 발생해서 추가

        foreach ($query->lazy() as $row) {
            // 1. 루프 시작 전 또는 섹션 상단에 카운터 변수 초기화
            $figureCount = 0;
            $tableCount = 0;

            // 새로운 섹션 추가
            $section = $phpWord->addSection();

            \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true); // < 등의 태그 사용

            $section->addText(
                $row->reg_num,
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            // 제목(영문)
            $section->addText(
                $row->title,
                ['name' => 'Arial', 'size' => 20, 'bold' => true],
                ['alignment' => 'center']
            );

            // 저자 및 소속 개수 파악
            $authors = $row->authors()->get();
            $affiliations = $row->affiliations()->get();
            $authorCount = $authors->count();
            $affiliationCount = $affiliations->count();

            // 저자 1명, 소속 1개인 경우 체크
            $isSingle = ($authorCount <= 1 && $affiliationCount <= 1);

            // 저자 정보
            $textRun = $section->addTextRun(array('alignment' => 'center'));
            $authors = $row->authors()->get();
            //저자(국문)
            foreach ($authors as $index => $author) {
                // 텍스트 스타일
                $textStyle = array('name' => 'Arial', 'size' => 10);

                // 발표자 여부에 따라 밑줄과 굵게 스타일 추가
                if ($author->presenter_yn == 'Y') {
//                    $textStyle['bold'] = true;
//                    $textStyle['underline'] = 'single';
                }

                $textRun->addText($author->first_name.' '.$author->last_name, $textStyle);

                // 저자 1명 & 소속 1개일 때는 소속 번호(위첨자)를 추가하지 않음
                if (!$isSingle && !empty($author->affiliation)) {
//                    $textRun->addText(' ');  // 이름과 위첨자 사이에 공백 추가
                    $textRun->addText(implode(',', $author->affiliation ?? []), array('superScript' => true, 'name' => 'Arial', 'size' => 7));
                }

                // 교신저자 여부에 따라
                if ($author->c_author_yn == 'Y') {
                    $textRun->addText('', array('superScript' => true, 'name' => 'Arial', 'size' => 7));
                }

                if (count($authors) > ($index + 1)) {
                    $textRun->addText(', ');  // 저자들 사이에 쉼표 추가
                }
            }

            $section->addTextBreak(); // 줄바꿈

            // 소속 정보
            $textRun = $section->addTextRun(array('alignment' => 'center'));
            $affiliations = $row->affiliations;

            $affiCount = count($affiliations);

            foreach ($affiliations as $index => $affiliation) {
                // 루프마다 새로운 줄(TextRun) 생성
                $textRun = $section->addTextRun(['alignment' => 'center', 'spaceAfter' => 0]);

                if (!$isSingle) {
                    $textRun->addText(($index + 1), ['superScript' => true, 'name' => 'Arial', 'size' => 7]);
                }

                // 1. 소속 내부 항목들 (부서, 소속, 도시, 국가)
                $affiItems = [];
                if (!empty($affiliation->department)) $affiItems[] = trim($affiliation->department);
                if (!empty($affiliation->affi))       $affiItems[] = trim($affiliation->affi);
                if (!empty($affiliation->city))       $affiItems[] = trim($affiliation->city);

                $cn = isset($this->userConfig['country_kr'][$affiliation->country]['cn']) ? $this->userConfig['country_kr'][$affiliation->country]['cn'] : '';
                if (!empty($cn)) $affiItems[] = trim($cn);

                // 2. 항목들을 쉼표로 합침
                $fullText = " " . implode(", ", $affiItems);

                // 💡 [핵심 수정] 현재 소속이 마지막 소속이 아니라면 줄 끝에 , 를 추가합니다.
                if (($index + 1) < $affiCount) {
                    $fullText .= ",";
                }

                $textRun->addText($fullText, ['name' => 'Arial', 'size' => 10, 'alignment' => 'center']);
            }

            $section->addTextBreak(); // 줄바꿈

            // 3. 초록 본문 처리 (함수 호출로 중복 제거!)
            if($row->category == 'A'){
                $this->addAbstractContent($section, 'Background & Objective', $row->objective);
                $this->addAbstractContent($section, 'Methods', $row->methods);
                $this->addAbstractContent($section, 'Results', $row->results);
                $this->addAbstractContent($section, 'Conclusions', $row->conclusions);
            }else{
                $this->addAbstractContent($section, 'Background & Significance', $row->significance);
                $this->addAbstractContent($section, 'Case', $row->cases);
                $this->addAbstractContent($section, 'Conclusion', $row->conclusion);
            }

            // --- Keywords (주제어) 섹션 ---
            $keywordsRun = $section->addTextRun(['alignment' => 'left']);

            $keywordsRun->addText('Keywords : ', array('name' => 'Arial', 'size' => 11, 'bold' => true));

            $keywords = array_filter([
                $row->keyword1,
                $row->keyword2,
                $row->keyword3,
                $row->keyword4,
                $row->keyword5,
                $row->keyword6
            ]);

            $keywordsRun->addText(implode(', ', $keywords), array('name' => 'Arial', 'size' => 10));

            $section->addTextBreak(); // 줄바꿈

        }

        // 파일 작성
        return $phpWord;
    }

    public function upsertService(Request $request)
    {
        $this->data['maxAddCnt'] = $this->abstractConfig['maxAddCnt'];
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        if(!empty($request->sid)){
            $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);

            $view_arr = $this->abstractConfig['display'][$this->data['abs']->category];
            $html = '';
            for ($i = 0; $i < count($view_arr); $i++) {
                $html .= view('abstract.include.textarea.'.$view_arr[$i], ['abs' => $this->data['abs']])->render();
            }

            $this->data['html'] = $html;
        }
        return $this->data;
    }

    public function remailService(Request $request)
    {
        $sid_arr = explode(',',$request->sid);
        $this->data['list'] = AbstractApply::whereIn('sid',$sid_arr)->orderByDesc('sid')->get();

//        $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'time-save':
                return $this->timeSave($request);
            case 'abstract-reset':
                return $this->abstractsReset($request);

            case 'regist-modify':
                return $this->registModify($request);

            case 'abstract-delete':
                return $this->abstractDelete($request);
            case 'abstract-restore':
                return $this->abstractRestore($request);

            case 'resend-mail':
                return $this->resendMail($request);

            case 'add-affiliation':
            case 'add-author':
            case 'include-textarea':
            case 'captcha-compare':
                return (new $this->webAbstractServices())->dataAction($request);
            case 'change-complete':
                return $this->changeComplete($request);

            default:
                return notFoundRedirect();
        }
    }

    private function timeSave(Request $request)
    {
        $this->transaction();

        try {
            $abstractSetting = AbstractSetting::first();
            $abstractSetting->{$request->field} = $request->value;
            $abstractSetting->update();

            $this->dbCommit('관리자 - 초록세팅 시간변경');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '저장 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function abstractsReset(Request $request)
    {
        $abs_tbl = AbstractSetting::first();

        $this->transaction();

        try {
            if($request->type == '1'){
                $abs_tbl->sdate1 = null;
                $abs_tbl->edate1 = null;
            }else{
                $abs_tbl->sdate2 = null;
                $abs_tbl->edate2 = null;
            }
            $abs_tbl->save();

            $this->dbCommit('관리자 초록 접수 기간 초기화');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '초기화 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registModify(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);

            //실제 affi count
            $real_aff_cnt = count($request->department);
            $request->merge(['aff_cnt' => $real_aff_cnt]);

            //실제 author count
            $real_author_cnt = count($request->first_name);
            $request->merge(['author_cnt' => $real_author_cnt]);

            $abs->setByAdmin($request);
            $abs->update();

            $this->affiDeleteRestore($request, $abs->sid);

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step'.$request->step);

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }


    private function affiDeleteRestore(Request $request, $abs_sid){
        // Affiliation 제거
        if( isset($abs_sid) ){
            Affiliations::where('abs_sid', $abs_sid)->forceDelete();

            foreach ($request->country ?? [] as $key => $val) {
                $setData = [
                    'abs_sid' => $abs_sid,
                    'country' => $request->country[$key] ?? null,
                    'department' => $request->department[$key] ?? null,
                    'affi' => $request->affi[$key] ?? null,
                    'city' => $request->city[$key] ?? null,
                ];

                $abstractAffiliation = new Affiliations();
                $abstractAffiliation->setByData($setData);
                $abstractAffiliation->save();
            }
        }

        if( isset($abs_sid) ) {
            Authors::where('abs_sid', $abs_sid)->forceDelete();

            // affiliation 배열 미리 만들기
            $affiliations = [];
            $count = count($request->affiliation1 ?? []);
            for ($i = 0; $i < $count; $i++) {
                $affiliations[$i] = [
                    $request->affiliation1[$i] ?? null,
                    $request->affiliation2[$i] ?? null,
                ];
            }

            $affiliations = collect($request->affiliation1 ?? [])
                ->map(function ($item, $key) use ($request) {
                    return array_filter([
                        $item,
                        $request->affiliation2[$key] ?? null
                    ], fn($value) => !is_null($value) && $value !== '');
                })
                ->filter() // 빈 서브 배열 제거
                ->map(fn($item) => array_values($item)) // 인덱스 초기화
                ->toArray();

            foreach ($request->author_ord ?? [] as $key => $val) {
                $presenter_yn = $c_author_yn = 'N';

                if($request->presenter == ($key+1)){
                    $presenter_yn = 'Y';
                }
                if($request->c_author == ($key+1)){
                    $c_author_yn = 'Y';
                }

                $setData = [
                    'abs_sid' => $abs_sid,
                    'presenter_yn' => $presenter_yn,
                    'c_author_yn' => $c_author_yn,

                    'first_name' => $request->first_name[$key] ?? null,
                    'last_name' => $request->last_name[$key] ?? null,
                    'affiliation' => $affiliations[$key] ?? [null, null],
                ];

                $abstractAuthor = new Authors();
                $abstractAuthor->setByData($setData);
                $abstractAuthor->save();
            }
        }
    }

    private function abstractDelete(Request $request)
    {
        $this->transaction();

        try {
            $abstract = AbstractApply::findOrFail($request->sid);
            $abstract->del='Y';
            $abstract->deleted_at=date('Y-m-d H:i:s');
            $abstract->update();

            $this->dbCommit('관리자 - 초록접수 삭제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '삭제 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function abstractRestore(Request $request)
    {
        $this->transaction();

        try {
            $abstract = AbstractApply::withTrashed()->findOrFail($request->sid);
            $abstract->del='N';
            $abstract->deleted_at=null;
            $abstract->update();

            $this->dbCommit('관리자 - 초록접수 원복');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '원복 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function resendMail(Request $request)
    {
        $sid_arr = explode(',',$request->sid);
        $list = AbstractApply::whereIn('sid',$sid_arr)->orderByDesc('sid')->get();

        foreach ($list as $abs){

            // 발송 완료된 이메일을 저장할 배열
            $sentEmails = [];

            // 1. 등록자 메일 발송
            $registrantEmail = $abs->user->user_id;
            $target_name = $abs->presenter->first_name . ' ' . $abs->presenter->last_name;
            if(!empty($request->email)){
                $registrantEmail = $request->email;
            }

            if (!empty($registrantEmail)) {
                $mailData = [
                    'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
                    'receiver_email' => $registrantEmail,
                    'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                if ($mailResult !== 'suc') {
                    return $mailResult;
                }

                // 발송 리스트에 추가
                $sentEmails[] = $registrantEmail;

                //사무국
//                    $mailData = [
//                        'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
//                        'receiver_email' => 'kna@neuro.or.kr',
//                        'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
//                    ];
//                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');
//
//                if ($mailResult !== 'suc') {
//                    return $mailResult;
//                }
            }

            // 2. 저자들(발표자, 교신저자) 메일 발송
            $authors = $abs->authors;

            foreach ($authors as $author) {
                // 발표자 또는 교신저자인 경우에만 체크
                if ($author->presenter_yn == 'Y') {
                    $currentEmail = $abs->p_email;
                    $target_name = $abs->presenter->first_name . ' ' . $abs->presenter->last_name;

                    // 이메일이 비어있지 않고, 아직 발송하지 않은 주소인 경우에만 진행
                    if (!empty($currentEmail) && !in_array($currentEmail, $sentEmails)) {

                        if(!empty($request->email)){
                            $currentEmail = $request->email;
                        }

                        $mailData = [
                            'receiver_name' => $author->first_name . ' ' . $author->last_name,
                            'receiver_email' => $currentEmail,
                            'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
                        ];

                        $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                        if ($mailResult !== 'suc') {
                            return $mailResult;
                        }

                        // 발송 완료 리스트에 추가 (중복 발송 방지 핵심)
                        $sentEmails[] = $currentEmail;
                    }
                }
                if ($author->c_author_yn == 'Y') {
                    $currentEmail = $abs->c_email;
                    $target_name = $abs->corresponder->first_name . ' ' . $abs->corresponder->last_name;

                    // 이메일이 비어있지 않고, 아직 발송하지 않은 주소인 경우에만 진행
                    if (!empty($currentEmail) && !in_array($currentEmail, $sentEmails)) {
                        if(!empty($request->email)){
                            $currentEmail = $request->email;
                        }
                        $mailData = [
                            'receiver_name' => $author->first_name . ' ' . $author->last_name,
                            'receiver_email' => $currentEmail,
                            'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
                        ];

                        $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                        if ($mailResult !== 'suc') {
                            return $mailResult;
                        }

                        // 발송 완료 리스트에 추가 (중복 발송 방지 핵심)
                        $sentEmails[] = $currentEmail;
                    }
                }
            }
            // END 메일 발송
        }



        return $this->returnJsonData('alert', [
            'case' => true,
            'msg' => '재발송 되었습니다.',
            'winClose' => $this->ajaxActionWinClose(true),
        ]);
    }

    private function dbChange(Request $request)
    {
        $field = $request->field;
        $value = $request->value;

        $this->transaction();

        try {
            $abstract = WorkshopAbstractApply::where('w_sid', $this->workshopSetting->sid)->findOrFail($request->sid);
            $abstract->{$field} = $value;
            $abstract->update();

            $this->dbCommit('관리자 - 초록접수 부분 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }


    private function changeComplete(Request $request)
    {
        $this->transaction();

        try {
            $registration = AbstractApply::findOrFail($request->sid);
            $registration->complete = $request->val;
            if($request->val == 'N'){
                $registration->complete_at = null;
            }else{
                $registration->complete_at = date('Y-m-d H:i:s');
            }
            $registration->timestamps = false; // updated_at 자동 업데이트 방지
            $registration->update();

            $this->dbCommit('관리자 - 초록 status 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }
}
