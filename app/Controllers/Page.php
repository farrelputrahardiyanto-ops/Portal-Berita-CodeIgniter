<?php

namespace App\Controllers;

class Page extends BaseController{
    public function about()
    {
        return view("about");
    }

    public function contact()
    {
    $data['name'] = "Farrel";
    $data['age'] = 16;
    echo view("contact", $data);
    }

    public function faqs()
    {
        $data['data_faqs'] = [
        [    'question' => 'apa itu codeigniter?',
            'answer' => 'codeigniter adalah framework untuk membuat web'
        ],
        [
            'question' => 'siapa yang membuat codeigniter?',
            'answer' => 'ci awalnya dibuat oleh ellislab'
        ],
        [
            'question' => 'ci berapa ini?',
            'answer' => 'ci v4.6.4'
        ]
        ];  

        echo view("faqs", $data);

    }
    public function tos()
    {
        echo view("Terms Of Service");
    }
}
