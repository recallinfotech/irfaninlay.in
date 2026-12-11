<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;

class ProductController extends BaseAdminController
{
    protected ProductModel $productModel;
    protected ProductImageModel $imageModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->imageModel    = new ProductImageModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): string
    {
        $products = $this->productModel->getAllWithCategory();

        return view('admin/products/index', $this->adminViewData('products', 'Products', [
            'products' => $products,
        ]));
    }

    public function create(): string
    {
        return view('admin/products/form', $this->adminViewData('products', 'Add Product', [
            'product'    => null,
            'images'     => [],
            'categories' => $this->categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'action'     => site_url('admin/products/store'),
        ]));
    }

    private function parseSpecifications(string $raw): string
    {
        $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw)));
        $specs = [];
        foreach ($lines as $line) {
            $parts = explode(':', $line, 2);
            if (count($parts) === 2) {
                $specs[] = [
                    'label' => trim($parts[0]),
                    'value' => trim($parts[1]),
                ];
            }
        }

        return json_encode($specs);
    }

    public function store()
    {
        if (! $this->validate([
            'name'        => 'required|min_length[2]|max_length[220]',
            'sku'         => 'required|max_length[60]',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name         = trim((string) $this->request->getPost('name'));
        $slug         = trim((string) $this->request->getPost('slug')) ?: slugify_text($name);
        $primaryUp    = $this->handleUpload('primary_image_file', 'products');
        $primaryImage = $primaryUp ?: trim((string) $this->request->getPost('primary_image'));

        $productData = [
            'category_id'       => (int) $this->request->getPost('category_id'),
            'slug'              => $slug,
            'sku'               => trim((string) $this->request->getPost('sku')),
            'name'              => $name,
            'short_description' => trim((string) $this->request->getPost('short_description')),
            'full_description'  => trim((string) $this->request->getPost('full_description')),
            'price'             => (float) $this->request->getPost('price'),
            'price_display'     => trim((string) $this->request->getPost('price_display')) ?: ('Starts from ₹' . number_format((float) $this->request->getPost('price'))),
            'price_note'        => trim((string) $this->request->getPost('price_note')),
            'material'          => trim((string) $this->request->getPost('material')),
            'finish'            => trim((string) $this->request->getPost('finish')),
            'origin'            => trim((string) $this->request->getPost('origin')) ?: 'India',
            'dimensions'        => trim((string) $this->request->getPost('dimensions')),
            'weight'            => trim((string) $this->request->getPost('weight')),
            'lead_time'         => trim((string) $this->request->getPost('lead_time')),
            'is_customizable'   => $this->request->getPost('is_customizable') ? 1 : 0,
            'is_featured'       => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'         => $this->request->getPost('is_active') ? 1 : 0,
            'primary_image'     => $primaryImage,
            'specifications'    => $this->parseSpecifications((string) $this->request->getPost('specifications_text')),
        ];

        $this->productModel->insert($productData);
        $productId = (int) $this->productModel->getInsertID();

        $now = date('Y-m-d H:i:s');
        if ($primaryImage !== '') {
            $this->imageModel->insert([
                'product_id' => $productId,
                'url'        => $primaryImage,
                'alt'        => $name,
                'caption'    => 'Primary product view',
                'is_primary' => 1,
                'sort_order' => 1,
                'created_at' => $now,
            ]);
        }

        $extraImages = $this->handleMultiImageUpload('gallery_images', 'products');
        foreach ($extraImages as $idx => $path) {
            $this->imageModel->insert([
                'product_id' => $productId,
                'url'        => $path,
                'alt'        => $name,
                'caption'    => '',
                'is_primary' => 0,
                'sort_order' => $idx + 2,
                'created_at' => $now,
            ]);
        }

        return redirect()->to(site_url('admin/products'))->with('success', 'Product created successfully.');
    }

    public function edit(int $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to(site_url('admin/products'))->with('error', 'Product not found.');
        }

        $specs     = ProductModel::decodeSpecifications($product['specifications'] ?? '');
        $specLines = array_map(static function ($s) {
            return $s['label'] . ': ' . $s['value'];
        }, $specs);
        $product['specifications_text'] = implode("\n", $specLines);

        $images = $this->imageModel->where('product_id', $id)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return view('admin/products/form', $this->adminViewData('products', 'Edit Product', [
            'product'    => $product,
            'images'     => $images,
            'categories' => $this->categoryModel->orderBy('sort_order', 'ASC')->findAll(),
            'action'     => site_url('admin/products/update/' . $id),
        ]));
    }

    public function update(int $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to(site_url('admin/products'))->with('error', 'Product not found.');
        }

        if (! $this->validate([
            'name'        => 'required|min_length[2]|max_length[220]',
            'sku'         => 'required|max_length[60]',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name         = trim((string) $this->request->getPost('name'));
        $slug         = trim((string) $this->request->getPost('slug')) ?: slugify_text($name);
        $primaryUp    = $this->handleUpload('primary_image_file', 'products');
        $primaryImage = $primaryUp ?: (trim((string) $this->request->getPost('primary_image')) ?: $product['primary_image']);

        $this->productModel->update($id, [
            'category_id'       => (int) $this->request->getPost('category_id'),
            'slug'              => $slug,
            'sku'               => trim((string) $this->request->getPost('sku')),
            'name'              => $name,
            'short_description' => trim((string) $this->request->getPost('short_description')),
            'full_description'  => trim((string) $this->request->getPost('full_description')),
            'price'             => (float) $this->request->getPost('price'),
            'price_display'     => trim((string) $this->request->getPost('price_display')) ?: ('Starts from ₹' . number_format((float) $this->request->getPost('price'))),
            'price_note'        => trim((string) $this->request->getPost('price_note')),
            'material'          => trim((string) $this->request->getPost('material')),
            'finish'            => trim((string) $this->request->getPost('finish')),
            'origin'            => trim((string) $this->request->getPost('origin')) ?: 'India',
            'dimensions'        => trim((string) $this->request->getPost('dimensions')),
            'weight'            => trim((string) $this->request->getPost('weight')),
            'lead_time'         => trim((string) $this->request->getPost('lead_time')),
            'is_customizable'   => $this->request->getPost('is_customizable') ? 1 : 0,
            'is_featured'       => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'         => $this->request->getPost('is_active') ? 1 : 0,
            'primary_image'     => $primaryImage,
            'specifications'    => $this->parseSpecifications((string) $this->request->getPost('specifications_text')),
        ]);

        $now = date('Y-m-d H:i:s');
        if ($primaryUp) {
            $this->imageModel->where('product_id', $id)->set(['is_primary' => 0])->update();
            $this->imageModel->insert([
                'product_id' => $id,
                'url'        => $primaryUp,
                'alt'        => $name,
                'caption'    => 'Primary product view',
                'is_primary' => 1,
                'sort_order' => 1,
                'created_at' => $now,
            ]);
        }

        $extraImages = $this->handleMultiImageUpload('gallery_images', 'products');
        foreach ($extraImages as $idx => $path) {
            $this->imageModel->insert([
                'product_id' => $id,
                'url'        => $path,
                'alt'        => $name,
                'caption'    => '',
                'is_primary' => 0,
                'sort_order' => 10 + $idx,
                'created_at' => $now,
            ]);
        }

        return redirect()->to(site_url('admin/products'))->with('success', 'Product updated successfully.');
    }

    public function delete(int $id)
    {
        $this->productModel->delete($id);

        return redirect()->to(site_url('admin/products'))->with('success', 'Product deleted.');
    }

    public function deleteImage(int $imageId)
    {
        $img = $this->imageModel->find($imageId);
        if ($img) {
            $productId = (int) $img['product_id'];
            $this->imageModel->delete($imageId);

            return redirect()->to(site_url('admin/products/edit/' . $productId))->with('success', 'Product image removed.');
        }

        return redirect()->to(site_url('admin/products'));
    }
}
