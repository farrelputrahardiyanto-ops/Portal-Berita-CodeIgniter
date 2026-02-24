<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Users extends Migration
{
    public function up()
    {
        //make column for table users
        $this->forge->addField([
            'id INT(7)',
            'name VARCHAR(50)',
            'email VARCHAR(255)',
            'username VARCHAR(255)',
            'passsword VARCHAR(255)',
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ]);

        //make primary key
        $this->forge->addKey('id', TRUE);

        //make table user
        $this->forge->createTable('users', TRUE);
        
    }

    public function down()
    {
        //rollback users
        $this->forge->dropTable('users');
    }
}
