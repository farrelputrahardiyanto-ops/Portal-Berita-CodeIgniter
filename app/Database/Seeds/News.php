<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class News extends Seeder
{
    public function run()
    {
        //membuat data
        $news_data = [
            [
                'title' => 'Selamat Datang di CodeIgniter',
                'slug' => 'coseigniter-intro',
                'content' => 'Pengenalan CodeIgniter untuk Pemula'
            ],
            [
                'title' => 'Hello World',
                'slug' => 'hello world',
                'content' => 'hello world lorem12'
            ],
            [
                'title' => 'Meet Up CodeIgniter Programmer',
                'slug' => 'PHP tidak buat kaya',
                'content' => 'PHP hanyalah batu loncatan'
            ]
        ];

        foreach($news_data as $data){
            //insert all data to table
            $this->db->table('news')->insert($data);

        }
    }
}
