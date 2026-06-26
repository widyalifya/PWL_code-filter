<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionTable extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'id_transaction' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'total' => [
                'type' => 'INT',
            ],
        ]);

        $this->forge->addKey('id_transaction', true);
        $this->forge->createTable('transaction');
    }

    public function down()
    {
         $this->forge->dropTable('transaction');
    }
}
