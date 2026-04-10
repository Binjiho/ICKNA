<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class MemberExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    private $userConfig;
    private $collection;
    private $total;
    private $row = 0;

    public function __construct($data)
    {
        $this->userConfig = getConfig('user');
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

    public function headings(): array
    {
        return [
            'No',
            'RegNum',
            'Country',
            'ID',
            'Name',
            '이름',
            
            'Affiliation',
            '소속',

            'Department',
            '구분',
            'Mobile Phone',
            'Title',
            'Join Date',

            'Registration',
            'Abstract',
        ];
    }

    public function map($data): array
    {
        $userConfig = $this->userConfig;

//        $name = $data['first_name'].' '.$data['last_name'];
//        if($data['kind'] == 'domestic'){
//            $name.= '('.$data['name_kr'].')';
//        }

//        $affi = $data['affiliation'];
//        if($data['kind'] == 'domestic'){
//            $affi= $data['sosok_kr'];
//            $affi.= '('.$data['sosok_en'].')';
//        }

//        $dep = $data->department ?? '';
//        if($data['kind'] == 'domestic'){
//            $dep = $userConfig['gubun'][$data['gubun'] ?? ''] ?? '';
//        }

        if($data->kind == 'domestic'){
            $cnum = '80';
        }else{
            $cnum = $userConfig['country'][$data['country'] ?? '']['cnum'] ?? '';
        }

        $title = $userConfig['title'][$data->title ?? ''] ?? '';
        if(($data->title ?? '') == 'Z'){
            $title .= ' ('.$data->title_etc.')';
        }

        return [
            $this->total - ($this->row++),
            $data->reg_num ?? '',
            $data->getCountry() ?? '',
            $data->user_id ?? '',
            $data['first_name'].' '.$data['last_name'] ?? '',
            $data['name_kr'] ?? '',

            $data['affiliation'] ?? '',
            $data['sosok_kr'] ?? '',
            $data->department ?? '',
            $userConfig['gubun'][$data['gubun'] ?? ''] ?? '',

            $cnum.' '.$data->mobile ?? '',
            $title,
            'X',
            $data->created_at,

            $data->registrationExist() == true ? 'O':'X',
            $data->registrationExist() == true ? 'O':'X',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // HTML을 허용할 셀 범위를 지정
                $event->sheet->getStyle("A:ZZ")->getAlignment()->setWrapText(true);

                // 텍스트 높이 가운데로 정렬
                $event->sheet->getStyle('A:ZZ')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                // 텍스트 가운데로 정렬
                $event->sheet->getStyle('A:ZZ')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // 폰트 bold & size
                $event->sheet->getDelegate()->getStyle('A1:ZZ1')->getFont()->setBold(true)->setSize(12);
            },
        ];
    }
}
