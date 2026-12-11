<?php

namespace App\Controllers\Admin;

use App\Models\BannerModel;

class BannerController extends BaseAdminController
{
    protected BannerModel $bannerModel;

    public function __construct()
    {
        $this->bannerModel = new BannerModel();
    }

    public function index(): string
    {
        $banners = $this->bannerModel->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll();

        return view('admin/banners/index', $this->adminViewData('banners', 'Banners', [
            'banners' => $banners,
        ]));
    }

    public function create(): string
    {
        return view('admin/banners/form', $this->adminViewData('banners', 'Add Banner', [
            'banner' => null,
            'action' => site_url('admin/banners/store'),
        ]));
    }

    public function store()
    {
        if (! $this->validate(['title' => 'required|min_length[2]|max_length[255]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $uploaded = $this->handleUpload('image_file', 'banners');
        $image    = $uploaded ?: trim((string) $this->request->getPost('image'));
        if ($image === '') {
            return redirect()->back()->withInput()->with('error', 'Please upload a banner image or provide an image path.');
        }

        $this->bannerModel->insert([
            'eyebrow'            => trim((string) $this->request->getPost('eyebrow')),
            'title'              => trim((string) $this->request->getPost('title')),
            'subtitle'           => trim((string) $this->request->getPost('subtitle')),
            'image'              => $image,
            'image_alt'          => trim((string) $this->request->getPost('image_alt')),
            'primary_btn_text'   => trim((string) $this->request->getPost('primary_btn_text')),
            'primary_btn_link'   => trim((string) $this->request->getPost('primary_btn_link')),
            'secondary_btn_text' => trim((string) $this->request->getPost('secondary_btn_text')),
            'secondary_btn_link' => trim((string) $this->request->getPost('secondary_btn_link')),
            'sort_order'         => (int) ($this->request->getPost('sort_order') ?: 1),
            'is_active'          => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/banners'))->with('success', 'Banner created successfully.');
    }

    public function edit(int $id)
    {
        $banner = $this->bannerModel->find($id);
        if (! $banner) {
            return redirect()->to(site_url('admin/banners'))->with('error', 'Banner not found.');
        }

        return view('admin/banners/form', $this->adminViewData('banners', 'Edit Banner', [
            'banner' => $banner,
            'action' => site_url('admin/banners/update/' . $id),
        ]));
    }

    public function update(int $id)
    {
        $banner = $this->bannerModel->find($id);
        if (! $banner) {
            return redirect()->to(site_url('admin/banners'))->with('error', 'Banner not found.');
        }

        if (! $this->validate(['title' => 'required|min_length[2]|max_length[255]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $uploaded = $this->handleUpload('image_file', 'banners');
        $image    = $uploaded ?: (trim((string) $this->request->getPost('image')) ?: $banner['image']);

        $this->bannerModel->update($id, [
            'eyebrow'            => trim((string) $this->request->getPost('eyebrow')),
            'title'              => trim((string) $this->request->getPost('title')),
            'subtitle'           => trim((string) $this->request->getPost('subtitle')),
            'image'              => $image,
            'image_alt'          => trim((string) $this->request->getPost('image_alt')),
            'primary_btn_text'   => trim((string) $this->request->getPost('primary_btn_text')),
            'primary_btn_link'   => trim((string) $this->request->getPost('primary_btn_link')),
            'secondary_btn_text' => trim((string) $this->request->getPost('secondary_btn_text')),
            'secondary_btn_link' => trim((string) $this->request->getPost('secondary_btn_link')),
            'sort_order'         => (int) ($this->request->getPost('sort_order') ?: 1),
            'is_active'          => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/banners'))->with('success', 'Banner updated successfully.');
    }

    public function delete(int $id)
    {
        $this->bannerModel->delete($id);

        return redirect()->to(site_url('admin/banners'))->with('success', 'Banner deleted.');
    }
}
