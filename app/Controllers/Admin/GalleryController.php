<?php

namespace App\Controllers\Admin;

use App\Models\GalleryItemModel;
use App\Models\ProductModel;

class GalleryController extends BaseAdminController
{
    protected GalleryItemModel $galleryModel;
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->galleryModel = new GalleryItemModel();
        $this->productModel = new ProductModel();
    }

    public function index(): string
    {
        $items = $this->galleryModel->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll();

        return view('admin/gallery/index', $this->adminViewData('gallery', 'Gallery (Photo & Video)', [
            'items' => $items,
        ]));
    }

    public function create(): string
    {
        return view('admin/gallery/form', $this->adminViewData('gallery', 'Add Gallery Item', [
            'item'       => null,
            'categories' => GalleryItemModel::CATEGORIES,
            'products'   => $this->productModel->orderBy('name', 'ASC')->findAll(),
            'action'     => site_url('admin/gallery/store'),
        ]));
    }

    public function store()
    {
        if (! $this->validate(['title' => 'required|min_length[2]|max_length[220]', 'category' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $mediaType = $this->request->getPost('media_type') === 'video' ? 'video' : 'image';
        $imgUp     = $this->handleUpload('image_file', 'gallery/images');
        $image     = $imgUp ?: trim((string) $this->request->getPost('image'));
        $vidUp     = $this->handleUpload('video_file', 'gallery/videos', ['mp4', 'webm', 'mov']);
        $videoUrl  = $vidUp ?: trim((string) $this->request->getPost('video_url'));

        if ($image === '') {
            return redirect()->back()->withInput()->with('error', 'Please upload a photo/poster thumbnail or enter its path.');
        }

        $this->galleryModel->insert([
            'title'               => trim((string) $this->request->getPost('title')),
            'category'            => trim((string) $this->request->getPost('category')),
            'media_type'          => $mediaType,
            'image'               => $image,
            'video_url'           => $mediaType === 'video' ? ($videoUrl ?: null) : null,
            'duration'            => $mediaType === 'video' ? (trim((string) $this->request->getPost('duration')) ?: null) : null,
            'aspect_class'        => trim((string) $this->request->getPost('aspect_class')) ?: 'aspect-[4/3]',
            'description'         => trim((string) $this->request->getPost('description')),
            'linked_product_slug' => trim((string) $this->request->getPost('linked_product_slug')) ?: null,
            'sort_order'          => (int) ($this->request->getPost('sort_order') ?: 0),
            'is_active'           => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/gallery'))->with('success', 'Gallery item added successfully.');
    }

    public function edit(int $id)
    {
        $item = $this->galleryModel->find($id);
        if (! $item) {
            return redirect()->to(site_url('admin/gallery'))->with('error', 'Gallery item not found.');
        }

        return view('admin/gallery/form', $this->adminViewData('gallery', 'Edit Gallery Item', [
            'item'       => $item,
            'categories' => GalleryItemModel::CATEGORIES,
            'products'   => $this->productModel->orderBy('name', 'ASC')->findAll(),
            'action'     => site_url('admin/gallery/update/' . $id),
        ]));
    }

    public function update(int $id)
    {
        $item = $this->galleryModel->find($id);
        if (! $item) {
            return redirect()->to(site_url('admin/gallery'))->with('error', 'Gallery item not found.');
        }

        if (! $this->validate(['title' => 'required|min_length[2]|max_length[220]', 'category' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $mediaType = $this->request->getPost('media_type') === 'video' ? 'video' : 'image';
        $imgUp     = $this->handleUpload('image_file', 'gallery/images');
        $image     = $imgUp ?: (trim((string) $this->request->getPost('image')) ?: $item['image']);
        $vidUp     = $this->handleUpload('video_file', 'gallery/videos', ['mp4', 'webm', 'mov']);
        $videoUrl  = $vidUp ?: (trim((string) $this->request->getPost('video_url')) ?: ($item['video_url'] ?? ''));

        $this->galleryModel->update($id, [
            'title'               => trim((string) $this->request->getPost('title')),
            'category'            => trim((string) $this->request->getPost('category')),
            'media_type'          => $mediaType,
            'image'               => $image,
            'video_url'           => $mediaType === 'video' ? ($videoUrl ?: null) : null,
            'duration'            => $mediaType === 'video' ? (trim((string) $this->request->getPost('duration')) ?: null) : null,
            'aspect_class'        => trim((string) $this->request->getPost('aspect_class')) ?: 'aspect-[4/3]',
            'description'         => trim((string) $this->request->getPost('description')),
            'linked_product_slug' => trim((string) $this->request->getPost('linked_product_slug')) ?: null,
            'sort_order'          => (int) ($this->request->getPost('sort_order') ?: 0),
            'is_active'           => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/gallery'))->with('success', 'Gallery item updated successfully.');
    }

    public function delete(int $id)
    {
        $this->galleryModel->delete($id);

        return redirect()->to(site_url('admin/gallery'))->with('success', 'Gallery item deleted.');
    }
}
