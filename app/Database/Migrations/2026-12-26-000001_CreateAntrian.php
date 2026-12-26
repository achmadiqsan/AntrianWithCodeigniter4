<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAntrian extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tanggal' => ['type' => 'DATE'],
            'nomor'   => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addKey('tanggal', true);
        $this->forge->createTable('antrian');
    }

    public function down()
    {
        $this->forge->dropTable('antrian');
    }
}
