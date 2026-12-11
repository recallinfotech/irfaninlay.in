<?php

namespace App\Controllers\Admin;

use App\Models\SiteSettingModel;

class SettingController extends BaseAdminController
{
    protected SiteSettingModel $settingModel;

    public function __construct()
    {
        $this->settingModel = new SiteSettingModel();
    }

    public function index(): string
    {
        $items = $this->settingModel->orderBy('is_active', 'DESC')->orderBy('id', 'ASC')->findAll();

        return view('admin/settings/index', $this->adminViewData('settings', 'Site Settings', [
            'items' => $items,
        ]));
    }

    public function create(): string
    {
        return view('admin/settings/form', $this->adminViewData('settings', 'Add Site Settings Profile', [
            'item'   => null,
            'action' => site_url('admin/settings/store'),
        ]));
    }

    private function collectPayload(?string $existingOgImage = null, ?string $existingLogo = null): array
    {
        $ogUpload = $this->handleUpload('default_og_image_file', 'banners');
        $ogImage  = $ogUpload ?: (trim((string) $this->request->getPost('default_og_image')) ?: ($existingOgImage ?? ''));

        $logoUpload = $this->handleUpload('logo_file', 'logos', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
        if ($this->request->getPost('remove_logo')) {
            $logo = null;
        } elseif ($logoUpload) {
            $logo = $logoUpload;
        } else {
            $postedLogo = trim((string) $this->request->getPost('logo'));
            $logo       = $postedLogo !== '' ? $postedLogo : ($existingLogo ?: null);
        }

        return [
            'setting_name'          => trim((string) $this->request->getPost('setting_name')) ?: 'Storefront Settings',
            'brand_name'            => trim((string) $this->request->getPost('brand_name')),
            'logo'                  => $logo,
            'tagline'               => trim((string) $this->request->getPost('tagline')),
            'site_url'              => trim((string) $this->request->getPost('site_url')),
            'whatsapp_number'       => trim((string) $this->request->getPost('whatsapp_number')),
            'phone_display'         => trim((string) $this->request->getPost('phone_display')),
            'email'                 => trim((string) $this->request->getPost('email')),
            'address_line1'         => trim((string) $this->request->getPost('address_line1')),
            'address_line2'         => trim((string) $this->request->getPost('address_line2')),
            'city_state_pin'        => trim((string) $this->request->getPost('city_state_pin')),
            'country'               => trim((string) $this->request->getPost('country')) ?: 'India',
            'workshop_hours'        => trim((string) $this->request->getPost('workshop_hours')),
            'google_maps_embed_url' => trim((string) $this->request->getPost('google_maps_embed_url')),
            'google_maps_link'      => trim((string) $this->request->getPost('google_maps_link')),
            'instagram_url'         => trim((string) $this->request->getPost('instagram_url')),
            'facebook_url'          => trim((string) $this->request->getPost('facebook_url')),
            'pinterest_url'         => trim((string) $this->request->getPost('pinterest_url')),
            'linkedin_url'          => trim((string) $this->request->getPost('linkedin_url')),
            'footer_about'          => trim((string) $this->request->getPost('footer_about')),
            'meta_title'            => trim((string) $this->request->getPost('meta_title')),
            'meta_description'      => trim((string) $this->request->getPost('meta_description')),
            'default_og_image'      => $ogImage,
            'is_active'             => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }

    public function store()
    {
        if (! $this->validate(['brand_name' => 'required', 'email' => 'required|valid_email', 'whatsapp_number' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->collectPayload();
        if ($payload['is_active'] === 1) {
            $this->settingModel->where('id >', 0)->set(['is_active' => 0])->update();
        }
        $this->settingModel->insert($payload);

        return redirect()->to(site_url('admin/settings'))->with('success', 'Site settings profile created.');
    }

    public function edit(int $id)
    {
        $item = $this->settingModel->find($id);
        if (! $item) {
            return redirect()->to(site_url('admin/settings'))->with('error', 'Settings record not found.');
        }

        return view('admin/settings/form', $this->adminViewData('settings', 'Edit Site Settings', [
            'item'   => $item,
            'action' => site_url('admin/settings/update/' . $id),
        ]));
    }

    public function update(int $id)
    {
        $item = $this->settingModel->find($id);
        if (! $item) {
            return redirect()->to(site_url('admin/settings'))->with('error', 'Settings record not found.');
        }

        if (! $this->validate(['brand_name' => 'required', 'email' => 'required|valid_email', 'whatsapp_number' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->collectPayload($item['default_og_image'] ?? '', $item['logo'] ?? '');
        if ($payload['is_active'] === 1) {
            $this->settingModel->where('id !=', $id)->set(['is_active' => 0])->update();
        }
        $this->settingModel->update($id, $payload);

        return redirect()->to(site_url('admin/settings'))->with('success', 'Site settings updated successfully.');
    }

    public function delete(int $id)
    {
        if ($this->settingModel->countAllResults() <= 1) {
            return redirect()->to(site_url('admin/settings'))->with('error', 'At least one site settings record must remain.');
        }

        $this->settingModel->delete($id);

        return redirect()->to(site_url('admin/settings'))->with('success', 'Site settings profile deleted.');
    }
}
