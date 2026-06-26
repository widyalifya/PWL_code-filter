<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionDetailTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_detail' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_transaction' => [
                'type' => 'INT',
            ],
            'id_product' => [
                'type' => 'INT',
            ],
            'qty' => [
                'type' => 'INT',
            ],
        ]);

        $this->forge->addKey('id_detail', true);
        $this->forge->createTable('transaction_detail');
    }

    public function down()
    {
        $this->forge->dropTable('transaction_detail');
    }
}
