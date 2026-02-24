<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Media extends Migration
{
    public function up()
    {
        //membuat kolom untuk table media
        $this->forge->addField([
            'id INT(5) AUTO_INCREMENT',
            'name VARCHAR(255)',
            'caption VARCHAR(255)',
            'url VARCHAR(512)',
            'type VARCHAR(255)',
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ]);

        //membuat primary key
        $this->forge->addKey('id', TRUE);

        //membuat table media
        $this->forge->createTable('media', TRUE);
    }

    public function down()
    {
        //delete table media
        $this->forge->dropTable('media');
    }
}
