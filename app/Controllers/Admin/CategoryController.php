<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;

class CategoryController extends BaseAdminController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index(): string
    {
        $categories = $this->categoryModel->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();

        return view('admin/categories/index', $this->adminViewData('categories', 'Categories', [
            'categories' => $categories,
        ]));
    }

    public function create(): string
    {
        return view('admin/categories/form', $this->adminViewData('categories', 'Add Category', [
            'category' => null,
            'action'   => site_url('admin/categories/store'),
        ]));
    }

    public function store()
    {
        if (! $this->validate(['name' => 'required|min_length[2]|max_length[150]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name     = trim((string) $this->request->getPost('name'));
        $slug     = trim((string) $this->request->getPost('slug')) ?: slugify_text($name);
        $uploaded = $this->handleUpload('image_file', 'categories');
        $image    = $uploaded ?: trim((string) $this->request->getPost('image'));

        $this->categoryModel->insert([
            'name'         => $name,
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'image'        => $image,
            'is_spotlight' => $this->request->getPost('is_spotlight') ? 1 : 0,
            'sort_order'   => (int) ($this->request->getPost('sort_order') ?: 0),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/categories'))->with('success', 'Category created successfully.');
    }

    public function edit(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Category not found.');
        }

        return view('admin/categories/form', $this->adminViewData('categories', 'Edit Category', [
            'category' => $category,
            'action'   => site_url('admin/categories/update/' . $id),
        ]));
    }

    public function update(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Category not found.');
        }

        if (! $this->validate(['name' => 'required|min_length[2]|max_length[150]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name     = trim((string) $this->request->getPost('name'));
        $slug     = trim((string) $this->request->getPost('slug')) ?: slugify_text($name);
        $uploaded = $this->handleUpload('image_file', 'categories');
        $image    = $uploaded ?: (trim((string) $this->request->getPost('image')) ?: $category['image']);

        $this->categoryModel->update($id, [
            'name'         => $name,
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'image'        => $image,
            'is_spotlight' => $this->request->getPost('is_spotlight') ? 1 : 0,
            'sort_order'   => (int) ($this->request->getPost('sort_order') ?: 0),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/categories'))->with('success', 'Category updated successfully.');
    }

    public function delete(int $id)
    {
        try {
            $this->categoryModel->delete($id);
            return redirect()->to(site_url('admin/categories'))->with('success', 'Category deleted.');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Cannot delete category while products are linked to it.');
        }
    }
}
