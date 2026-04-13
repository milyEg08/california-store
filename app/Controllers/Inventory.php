<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Inventory extends BaseController
{
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        helper(['form']);
    }

    public function index()
    {
        $products = $this->productModel->orderBy('name', 'ASC')->findAll();

        return view('inventory/index', [
            'products' => $products,
            'isAdmin'  => session()->get('role') === 'admin'
        ]);
    }

    public function create()
    {
        return view('inventory/form', [
            'title'   => 'Agregar producto',
            'action'  => '/inventory/save',
            'product' => null
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]',
            'sku'         => 'required|min_length[2]|is_unique[products.sku]',
            'quantity'    => 'required|integer|greater_than_equal_to[0]',
            'price'       => 'required|decimal|greater_than_equal_to[0]',
            'description' => 'permit_empty|max_length[500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $this->productModel->save([
            'name'        => esc($this->request->getPost('name')),
            'sku'         => esc($this->request->getPost('sku')),
            'quantity'    => (int) $this->request->getPost('quantity'),
            'price'       => number_format((float) $this->request->getPost('price'), 2, '.', ''),
            'description' => esc($this->request->getPost('description'))
        ]);

        return redirect()->to('/inventory')
            ->with('success', 'Producto agregado correctamente.');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/inventory')
                ->with('error', 'Producto no encontrado.');
        }

        return view('inventory/form', [
            'title'   => 'Editar producto',
            'action'  => '/inventory/update/' . $id,
            'product' => $product
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/inventory')
                ->with('error', 'Producto no encontrado.');
        }

        $rules = [
            'name'        => 'required|min_length[3]',
            'sku'         => 'required|min_length[2]|is_unique[products.sku,id,' . $id . ']',
            'quantity'    => 'required|integer|greater_than_equal_to[0]',
            'price'       => 'required|decimal|greater_than_equal_to[0]',
            'description' => 'permit_empty|max_length[500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $this->productModel->update($id, [
            'name'        => esc($this->request->getPost('name')),
            'sku'         => esc($this->request->getPost('sku')),
            'quantity'    => (int) $this->request->getPost('quantity'),
            'price'       => number_format((float) $this->request->getPost('price'), 2, '.', ''),
            'description' => esc($this->request->getPost('description'))
        ]);

        return redirect()->to('/inventory')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/inventory')
                ->with('error', 'Producto no encontrado.');
        }

        $this->productModel->delete($id);

        return redirect()->to('/inventory')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
