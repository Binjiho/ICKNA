<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
//use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AbstractExcel implements FromCollection, WithHeadings, WithEvents, WithMapping
{
    private $userConfig;
    private $abstractConfig;
    private $collection;
    private $total;
    private $row = 0;

    public function __construct($data)
    {
        $this->userConfig = getConfig('user');
        $this->abstractConfig = getConfig('abstracts');
        $this->collection = $data['collection'];
        $this->total = $data['total'];
    }

    public function collection()
    {
        return $this->collection;
    }

    private function superscript($num) {
        $map = ['0'=>'⁰','1'=>'¹','2'=>'²','3'=>'³','4'=>'⁴','5'=>'⁵','6'=>'⁶','7'=>'⁷','8'=>'⁸','9'=>'⁹'];
        return collect(str_split($num))->map(fn($d) => $map[$d] ?? $d)->implode('');
    }

    private function getFigureName($data, $targetIdx) {
        $f_idx = 0; $t_idx = 0;
        for ($i = 1; $i <= 3; $i++) {
            $real = $data->{'realfile'.$i};
            if (!$real) continue;

            $type = strtoupper($data->{'filetype'.$i} ?? 'F');
            if ($type == 'F') $f_idx++; else $t_idx++;

            if ($i == $targetIdx) {
                $typeName = ($type == 'F') ? 'Figure' : 'Table';
                $num = ($type == 'F') ? $f_idx : $t_idx;
                $ext = pathinfo($real, PATHINFO_EXTENSION);
                return "{$data->reg_num}_{$typeName}{$num}.{$ext}";
            }
        }
        return '';
    }

    private function setLink($sheet, $addr, $url) {
        $sheet->getCell($addr)->getHyperlink()->setUrl($url);
        $sheet->getStyle($addr)->getFont()->getColor()->setARGB('FF0000FF');
        $sheet->getStyle($addr)->getFont()->setUnderline(true);
    }

    public function headings(): array
    {
        $head = [
            'No', '접수번호', 'ID(email)', 'Country', 'Presentation Type', '발표자', '교신저자',
            'Classification', '제목',
            'Presenting Name', 'Presenting Country', 'Presenting Department','Presenting Affiliation', 'Presenting E-mail', 'Presenting Position', 'Presenting Mobile',
            'Corresponding Author Name', 'Corresponding Author Country', 'Corresponding Author Department', 'Corresponding Author Affiliation', 'Corresponding Author E-mail', 'Corresponding Author Position', 'Corresponding Author Mobile',
            'Abstract Title', 'Objective', 'Methods', 'Results', 'Conclusions', 'Significance', 'Case', 'Conclusion',
            'Keyword1', 'Keyword2', 'Keyword3', 'Keyword4', 'Keyword5','Keyword6',
            'I have confirmed that the abstract contains information and results that have been completed and reflects a true and accurate status of the results of work completed at this time. I hereby assign copyright of this abstract to the ICKNA 2026'

        ];
        
        return $head;
    }

    public function map($data): array
    {
        $row = [];
        $this->row++;

        $affMap = [];
        foreach ($data->affiliations as $i => $aff) { $affMap[$i + 1] = $aff; }

        // 💡 베트남어 깨짐 방지를 위해 유니코드(u) 플래그 추가
        $cleanText = function($text) {
            if (empty($text)) return '';

            // 태그가 아닌 '<'를 잠시 '&lt;'로 바꿉니다.
            $text = preg_replace('/<(?![\/a-zA-Z])/', '&lt;', $text);
            $text = strip_tags($text);

            // 2. HTML 엔티티를 원래 문자로 변환 (핵심: &ugrave; -> ù)
            $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

            // 3. 줄바꿈 없는 공백(&nbsp;)을 일반 공백으로 치환 (선택사항)
            $text = str_replace("\xc2\xa0", ' ', $text);

            return trim($text);
        };


        $row[] = $this->total - ($this->row - 1);
        $row[] = $data->reg_num ?? '';
        $row[] = $data->user->user_id ?? '';
        $row[] = $this->userConfig['country_kr'][$data->user->country]['cn'] ?? '';
        $row[] = $this->abstractConfig['type'][$data->type] ?? '';
        $row[] = trim(($data->presenter->first_name ?? '').' '.($data->presenter->last_name ?? ''));
        $row[] = trim(($data->corresponder->first_name ?? '').' '.($data->corresponder->last_name ?? ''));
        $row[] = $this->abstractConfig['classification'][$data->classification] ?? '';
        $row[] = $data->title ?? '';

        //presenter
        $pC = []; $pD = []; $pA = [];
        foreach ($data->presenter->affiliation ?? [] as $affNo) {
            if (isset($affMap[$affNo])) {
                $aff = $affMap[$affNo];
                $pC[] = $this->userConfig['country_kr'][$aff->country]['cn'] ?? '';
                $pD[] = $aff->department ?? '';
                $pA[] = $aff->affi ?? '';
            }
        }
        $row[] = trim(($data->presenter->first_name ?? '').' '.($data->presenter->last_name ?? ''));
        $row[] = implode(', ', array_unique($pC));
        $row[] = implode(', ', array_unique($pD));
        $row[] = implode(', ', array_unique($pA));
        $row[] = $data->p_email ?? '';
        $row[] = trim($this->abstractConfig['position'][$data->p_position ?? ''] ?? '').' '.($data->p_position == 'Z' ? trim($data->p_position_etc ?? '') : '');
        $row[] = ($data->p_ccode ?? ''). ' '.($data->p_phone ?? '');

        //corresponder
        $cC = []; $cD = []; $cA = [];
        foreach ($data->corresponder->affiliation ?? [] as $affNo) {
            if (isset($affMap[$affNo])) {
                $aff = $affMap[$affNo];
                $cC[] = $this->userConfig['country_kr'][$aff->country]['cn'] ?? '';
                $cD[] = $aff->department ?? '';
                $cA[] = $aff->affi ?? '';
            }
        }
        $row[] = trim(($data->corresponder->first_name ?? '').' '.($data->corresponder->last_name ?? ''));
        $row[] = implode(', ', array_unique($cC));
        $row[] = implode(', ', array_unique($cD));
        $row[] = implode(', ', array_unique($cA));
        $row[] = $data->c_email ?? '';
        $row[] = trim($this->abstractConfig['position'][$data->c_position ?? ''] ?? '').' '.($data->c_position == 'Z' ? trim($data->c_position_etc ?? '') : '');
        $row[] = ($data->c_ccode ?? ''). ' '.($data->c_phone ?? '');

        $row[] = $data->title ?? '';

        $row[] = $cleanText($data->objective);
        $row[] = $cleanText($data->methods);
        $row[] = $cleanText($data->results);
        $row[] = $cleanText($data->conclusions);
        $row[] = $cleanText($data->significance);
        $row[] = $cleanText($data->cases);
        $row[] = $cleanText($data->conclusion);

        $row[] = $data->keyword1 ?? ''; $row[] = $data->keyword2 ?? ''; $row[] = $data->keyword3 ?? ''; $row[] = $data->keyword4 ?? ''; $row[] = $data->keyword5 ?? ''; $row[] = $data->keyword6 ?? '';


        $row[] = ($data->agree ?? '') == 'Y' ? 'Yes' : 'No';

        return $row;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestCol = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                // 1. 전체 스타일 설정 (중앙 정렬 + 줄바꿈 필수)
                $sheet->getStyle("A1:{$highestCol}{$highestRow}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true); // 💡 열이 좁으므로 줄바꿈이 꼭 켜져 있어야 내용이 보입니다.

                // 2. 헤더 배경색 및 폰트 설정
                $sheet->getStyle("A1:{$highestCol}1")->getFont()->setBold(true);
                $sheet->getStyle("A1:{$highestCol}1")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFE9F1F8');

                // 3. 💡 모든 열 너비 일괄 조절 (약 40px 수준)
                // 최고 열 문자를 숫자로 변환 (예: 'ZZ' -> 702)
                $colCount = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestCol);

                for ($i = 1; $i <= $colCount; $i++) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
                    // setWidth(5)가 엑셀에서 대략 40~42px 정도입니다.
                    $sheet->getColumnDimension($colLetter)->setWidth(40);
                }

                // 기본 행 높이 설정 (새로 생기는 행 포함)
                $sheet->getDefaultRowDimension()->setRowHeight(30);

                // 기존에 작성된 데이터 행 높이 일괄 고정
                for ($i = 1; $i <= $highestRow; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight(30); // 30pt 가 약 40px 입니다.
                }

                // 4. 틀 고정 (선택 사항: 첫 번째 열 'No' 정도는 보이게)
                $sheet->freezePane('B2');

                // 하이퍼링크 주입 (기존 로직 유지)
                foreach ($this->collection as $idx => $row) {
//                    $line = $idx + 2;
//                    if (!empty($row->realfile1)) $this->setLink($sheet, "AK{$line}", $row->excelDownload1());
//                    if (!empty($row->realfile2)) $this->setLink($sheet, "AL{$line}", $row->excelDownload2());
//                    if (!empty($row->realfile3)) $this->setLink($sheet, "AM{$line}", $row->excelDownload3());
//                    if (!empty($row->realfile4)) $this->setLink($sheet, "AN{$line}", $row->excelDownload4());
                }
            },
        ];
    }
}