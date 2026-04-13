<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'name',
        'description',
        'sku',
        'quantity',
        'price',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name'        => 'required|min_length[3]',
        'sku'         => 'required|min_length[2]|is_unique[products.sku]',
        'quantity'    => 'required|integer|greater_than_equal_to[0]',
        'price'       => 'required|decimal|greater_than_equal_to[0]',
        'description' => 'permit_empty|max_length[500]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'El nombre del producto es obligatorio.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
        ],
        'sku' => [
            'required'   => 'El SKU es obligatorio.',
            'min_length' => 'El SKU debe tener al menos 2 caracteres.',
            'is_unique'  => 'El SKU ya existe en el inventario.',
        ],
        'quantity' => [
            'required'                      => 'La cantidad es obligatoria.',
            'integer'                       => 'La cantidad debe ser un número entero.',
            'greater_than_equal_to'         => 'La cantidad no puede ser negativa.',
        ],
        'price' => [
            'required'                      => 'El precio es obligatorio.',
            'decimal'                       => 'El precio debe tener un formato válido.',
            'greater_than_equal_to'         => 'El precio no puede ser negativo.',
        ],
        'description' => [
            'max_length' => 'La descripción no puede tener más de 500 caracteres.',
        ],
    ];
}
