<?php

return [
    'maxAddCnt' => 20, // affiMax갯수
    
    'round' => [ // 접수구분
        '1' => '1차',
        '2' => '2차',
    ],

    'complete' => [ // 접수상태
        'Y' => 'Complete',
        'N' => 'In-process',
    ],

    'category' => [
        'A' => 'Original Article',
        'B' => 'Case Report',
    ],

    'type' => [
        'A' => 'Poster',
        'B' => 'Platform',
    ],

    'display' => [
        'A' => ['objective', 'methods', 'results', 'conclusions'],
        'B' => ['significance', 'cases', 'conclusion'],
    ],

    'classification' => [
        'A' => 'Cerebrovascular Disease',
        'B' => 'Neuromuscular and Autonomic Disorders',
        'C' => 'Epilepsy',
        'D' => 'Dementia',
        'E' => 'Movement Disorders',
        'F' => 'Neuroscience',
        'G' => 'Neuro-ophthalmology / Neuro-otology',
        'H' => 'Headache / Pain',
        'I' => 'Sleep',
        'J' => 'Multiple Sclerosis and Neuroimmunology',
        'K' => 'Neuroinfections and Neurology of Systemic Diseases',
        'L' => 'other',
    ],

    'position' => [
        'A' => 'Professor',
        'B' => 'Fellow',
        'C' => 'Trainee',
        'D' => 'Student',
        'E' => 'Physician',
        'Z' => 'Others',
    ],

    'agree' => [
        'Y' => 'I agree',
        'N' => 'I do not agree',
    ],
];
