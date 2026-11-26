<?php

namespace App\Controllers;

use App\Models\SalesModel;
use App\Models\ProductModel;
use App\Models\CustomerModel;

class Sales extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $sales = $db->table('sales')
            ->select('sales.*, products.name AS product_name, customers.full_name AS customer_name, users.full_name AS staff_name')
            ->join('products', 'products.id = sales.product_id')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->join('users', 'users.id = sales.sold_by')
            ->orderBy('sales.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('sales/index', ['sales' => $sales]);
    }

    public function create()
    {
        $productModel = new ProductModel();
        $customerModel = new CustomerModel();

        $data['products'] = $productModel
            ->where('stock_quantity >', 0)
            ->findAll();

        $data['customers'] = $customerModel->findAll();

        return view('sales/create', $data);
    }

    public function store()
    {
        $rules = [
            'product_id' => 'required|is_natural_no_zero',
            'quantity'   => 'required|is_natural_no_zero',
            'customer_id' => 'permit_empty|is_natural'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please check the sale details.');
        }

        $db = \Config\Database::connect();
        $productId = (int) $this->request->getPost('product_id');
        $customerId = $this->request->getPost('customer_id');
        $quantity = (int) $this->request->getPost('quantity');

        $db->transBegin();

        try {
            $product = $db->table('products')
                ->where('id', $productId)
                ->get()
                ->getRowArray();

            if (!$product || $quantity > (int) $product['stock_quantity']) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Invalid product or insufficient stock.');
            }

            if ($customerId !== null && $customerId !== '') {
                $customerExists = $db->table('customers')
                    ->where('id', (int) $customerId)
                    ->countAllResults();

                if (!$customerExists) {
                    $db->transRollback();

                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Selected customer does not exist.');
                }
            } else {
                $customerId = null;
            }

            $total = (float) $product['price'] * $quantity;

            $db->table('products')
                ->where('id', $productId)
                ->where('stock_quantity >=', $quantity)
                ->set('stock_quantity', 'stock_quantity - ' . $quantity, false)
                ->update();

            if ($db->affectedRows() !== 1) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Stock changed. Please try again.');
            }

            $salesModel = new SalesModel();

            $salesModel->insert([
                'product_id' => $productId,
                'customer_id' => $customerId,
                'sold_by' => session()->get('user_id'),
                'quantity' => $quantity,
                'total_price' => $total
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Sale could not be saved.');
            }

            $db->transCommit();

            return redirect()->to(site_url('sales'))
                ->with('success', 'Sale recorded successfully.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Sale recording failed: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to record sale. Please try again.');
        }
    }
}