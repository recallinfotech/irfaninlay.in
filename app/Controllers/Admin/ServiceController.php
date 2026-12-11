<?php

namespace App\Controllers\Admin;

use App\Models\ServiceModel;

class ServiceController extends BaseAdminController
{
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
    }

    public function index(): string
    {
        $services = $this->serviceModel->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();

        return view('admin/services/index', $this->adminViewData('services', 'Services', [
            'services' => $services,
        ]));
    }

    public function create(): string
    {
        return view('admin/services/form', $this->adminViewData('services', 'Add Service', [
            'service' => null,
            'action'  => site_url('admin/services/store'),
        ]));
    }

    private function parseDeliverables(string $raw): string
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));

        return json_encode($lines);
    }

    public function store()
    {
        if (! $this->validate(['title' => 'required|min_length[2]|max_length[200]', 'summary' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = trim((string) $this->request->getPost('title'));
        $slug  = trim((string) $this->request->getPost('slug')) ?: slugify_text($title);

        $this->serviceModel->insert([
            'title'        => $title,
            'slug'         => $slug,
            'summary'      => trim((string) $this->request->getPost('summary')),
            'description'  => trim((string) $this->request->getPost('description')),
            'deliverables' => $this->parseDeliverables((string) $this->request->getPost('deliverables_text')),
            'turnaround'   => trim((string) $this->request->getPost('turnaround')) ?: '2–4 Weeks',
            'icon_name'    => trim((string) $this->request->getPost('icon_name')) ?: 'Hammer',
            'sort_order'   => (int) ($this->request->getPost('sort_order') ?: 1),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/services'))->with('success', 'Service created successfully.');
    }

    public function edit(int $id)
    {
        $service = $this->serviceModel->find($id);
        if (! $service) {
            return redirect()->to(site_url('admin/services'))->with('error', 'Service not found.');
        }
        $service['deliverables_text'] = implode("\n", ServiceModel::decodeDeliverables($service['deliverables'] ?? ''));

        return view('admin/services/form', $this->adminViewData('services', 'Edit Service', [
            'service' => $service,
            'action'  => site_url('admin/services/update/' . $id),
        ]));
    }

    public function update(int $id)
    {
        $service = $this->serviceModel->find($id);
        if (! $service) {
            return redirect()->to(site_url('admin/services'))->with('error', 'Service not found.');
        }

        if (! $this->validate(['title' => 'required|min_length[2]|max_length[200]', 'summary' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = trim((string) $this->request->getPost('title'));
        $slug  = trim((string) $this->request->getPost('slug')) ?: slugify_text($title);

        $this->serviceModel->update($id, [
            'title'        => $title,
            'slug'         => $slug,
            'summary'      => trim((string) $this->request->getPost('summary')),
            'description'  => trim((string) $this->request->getPost('description')),
            'deliverables' => $this->parseDeliverables((string) $this->request->getPost('deliverables_text')),
            'turnaround'   => trim((string) $this->request->getPost('turnaround')) ?: '2–4 Weeks',
            'icon_name'    => trim((string) $this->request->getPost('icon_name')) ?: 'Hammer',
            'sort_order'   => (int) ($this->request->getPost('sort_order') ?: 1),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/services'))->with('success', 'Service updated successfully.');
    }

    public function delete(int $id)
    {
        $this->serviceModel->delete($id);

        return redirect()->to(site_url('admin/services'))->with('success', 'Service deleted.');
    }
}
