<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryAndUpdateUsers extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        if (! $db->tableExists('users')) {
            $forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'password' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'role' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'default' => 'employee',
                ],
                'reset_token' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'reset_expires' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $forge->addKey('id', true);
            $forge->addKey('email');
            $forge->addUniqueKey('email');
            $forge->createTable('users', true);
        } else {
            if (! $db->fieldExists('role', 'users')) {
                $forge->addColumn('users', [
                    'role' => [
                        'type' => 'VARCHAR',
                        'constraint' => 20,
                        'default' => 'employee',
                    ],
                ]);
            }
            if (! $db->fieldExists('reset_token', 'users')) {
                $forge->addColumn('users', [
                    'reset_token' => [
                        'type' => 'VARCHAR',
                        'constraint' => 255,
                        'null' => true,
                    ],
                ]);
            }
            if (! $db->fieldExists('reset_expires', 'users')) {
                $forge->addColumn('users', [
                    'reset_expires' => [
                        'type' => 'DATETIME',
                        'null' => true,
                    ],
                ]);
            }
        }

        if (! $db->tableExists('products')) {
            $forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'sku' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                ],
                'description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'quantity' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'default' => 0,
                ],
                'price' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                    'default' => 0.00,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $forge->addKey('id', true);
            $forge->addUniqueKey('sku');
            $forge->createTable('products', true);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        if ($db->tableExists('products')) {
            $forge->dropTable('products', true);
        }

        if ($db->tableExists('users')) {
            if ($db->fieldExists('role', 'users')) {
                $forge->dropColumn('users', ['role']);
            }
            if ($db->fieldExists('reset_token', 'users')) {
                $forge->dropColumn('users', ['reset_token']);
            }
            if ($db->fieldExists('reset_expires', 'users')) {
                $forge->dropColumn('users', ['reset_expires']);
            }
        }
    }
}
