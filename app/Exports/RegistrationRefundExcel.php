<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class RegistrationRefundExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    private $userConfig;
    private $registrationConfig;
    private $collection;
    private $total;
    private $row = 0;

    public function __construct($data)
    {
        $this->userConfig = getConfig('user');
        $this->registrationConfig = getConfig('registration');
        $this->collection = $data['collection'];
        $this->total = $data['total'];
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->collection;
    }

    // 하이퍼링크 스타일 및 연결 헬퍼 함수
    private function setLink($sheet, $addr, $url) {
        $sheet->getCell($addr)->getHyperlink()->setUrl($url);
        $sheet->getStyle($addr)->getFont()->getColor()->setARGB('FF0000FF'); // 파란색
        $sheet->getStyle($addr)->getFont()->setUnderline(true); // 밑줄
    }

    public function headings(): array
    {
        return [
            'No',
            'Reg num',
            '접수번호',
            '등록상태',
            '등록구분',

            'ID',
            'Name',
            'Country',
            'Category',
            '회원ID',

            '총 등록비',
            '결제방법',
            '결제상태',
            '입금예정일',
            '입금완료일',

            '환불완료일',
            'Bank Name',
            'Account Holder’s Name',
            'Bank Account Number',
            'Reason for refund request ',

            'Abstract',
            '등록일',
        ];
    }

    public function map($data): array
    {
        $userConfig = $this->userConfig;
        $registrationConfig = $this->registrationConfig;

        return [
            $this->total - ($this->row++),
            $data->user->reg_num ?? '',
            $data->reg_num,
            $registrationConfig['complete'][$data->complete] ?? '',
            $registrationConfig['round'][$data->round] ?? '',

            $data->user->user_id ?? '',
            $data->user->getName() ?? '',
            $data->user->getCountry() ?? '',
            $registrationConfig['category'][$data->price_unit ?? ''][$data->category ?? '']  ?? '',
            $data->neuro_id ?? '',

            ($registrationConfig['price_unit'][$data->price_unit ?? ''] ?? '') . ' ' . number_format($data->tot_price) ?? 0,
            $registrationConfig['pay_method'][$data->pay_method] ?? '',
            $registrationConfig['pay_status'][$data->pay_status] ?? '',
            $data->send_date ?? '',
            $data->payment_at ?? '',

            $data->refund_complete_at ?? '',
            $data->bank_name ?? '',
            $data->account_name ?? '',
            $data->bank_number ?? '',
            $data->refund_reason ?? '',

            $data->absRegist() ? 'O' : 'X',
            $data->created_at ?? '',
        ];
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

            },
        ];
    }
}
