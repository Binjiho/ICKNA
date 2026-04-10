<?php

return [
    'tf_file_max' => 1, // 파일 업로드 갯수

    'round' => [ // 등록 구분
        '1' => 'Pre',
        '2' => 'Onsite',
    ],

    'price_unit' => [
        'domestic' => 'KRW',
        'overseas' => 'USD',
    ],

    'reg_gubun' => [ //접수 구분
        'I' => 'Individual',
        'G' => 'Group',
    ],

    'complete' => [ //등록상태
        'Y' => 'Complete',
        'N' => 'In process',
    ],

    'pay_method' /*납부방법*/=>[
        'C' => 'Credit Card',
        'B' => 'Bank Transfer',
        'F' => 'Waived',
    ],

    'pay_status' => [
        'Y' => 'Complete',
        'N' => 'Payment needed',
        'R' => 'Refund Needed',
        'T' => 'Refund Completed',
    ],

    //회원 인증 전용 카테고리
    'member_category' => ['G', 'A', 'B', 'C'],

    'category' => [
        // 국내
        'domestic' => [
            'G' => '만 65세 이상 회원',
            'A' => '전문의',
            'B' => '전임의,군복무',
            'C' => '전공의',
            'D' => '타과/비회원',
            'E' => '피교육자(연구원 등)',
            'F' => '의과대학/의전원생',
        ],
        // 국외
        'overseas' => [
            'O' => 'Specialist',
            'P' => 'Resident/ Trainee',
            'Q' => 'Non-Physician', // (including nurses, technicians, and allied health professionals)
        ],
    ],

    'admin_category' => [
        // 국내
        'G' => '만 65세 이상 회원',
        'A' => '전문의',
        'B' => '전임의,군복무',
        'C' => '전공의',
        'D' => '타과/비회원',
        'E' => '피교육자(연구원 등)',
        'F' => '의과대학/의전원생',
        // 국외
        'O' => 'Specialist',
        'P' => 'Resident/ Trainee',
        'Q' => 'Non-Physician', // (including nurses, technicians, and allied health professionals)
    ],

    'price' => [
        // 국내
        'domestic' => [
            'G' => [ // 만 65세 이상 회원
                '1' => 0,
                '2' => 0,
            ],
            'A' => [ // 전문의
                '1' => 200000,
                '2' => 250000,
            ],
            'B' => [ // 전임의,군복무
                '1' => 120000,
                '2' => 150000,
            ],
            'C' => [ // 전공의
                '1' => 100000,
                '2' => 130000,
            ],
            'D' => [ // 타과/비회원
                '1' => 300000,
                '2' => 300000,
            ],
            'E' => [ // 피교육자(연구원 등)
                '1' => 150000,
                '2' => 150000,
            ],
            'F' => [ // 의과대학/의전원생
                '1' => 50000,
                '2' => 70000,
            ],

        ],

        // 국외
        'overseas' => [
            'O' => [ // Specialist
                '1' => 250,
                '2' => 300,
            ],
            'P' => [ // Resident/ Trainee
                '1' => 200,
                '2' => 250,
            ],
            'Q' => [ // Non-Physician
                '1' => 150,
                '2' => 200,
            ],

        ],

    ],


];
