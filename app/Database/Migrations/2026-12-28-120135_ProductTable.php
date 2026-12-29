<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProductTable extends Migration
{
    public function up()
    {
       $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'product_name' =>[
                'type'          => 'VARCHAR',
                'constraint'    => 100,
                'null'          =>'false'
            ],
            'product_image' =>[
                'type'         => 'VARCHAR',
                'constraint'   => 255,       
            ],
            'product_description' =>[
                'type'        => 'VARCHAR',
                'constraint'  => 255,
            ],
            'price' =>[
                'type'        => 'DECIMAL',
                'constraint'  => '10,2',
                'null'        => 'false',
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'null'       => false,
            ],

        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('products'); 
    }

    public function down()
    {
         $this->forge->dropTable('products');
    }
}
