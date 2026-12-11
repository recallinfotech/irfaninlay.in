<?php

namespace App\Controllers\Admin;

use App\Models\EnquiryModel;

class EnquiryController extends BaseAdminController
{
    protected EnquiryModel $enquiryModel;

    public function __construct()
    {
        $this->enquiryModel = new EnquiryModel();
    }

    public function index(): string
    {
        $statusFilter = (string) ($this->request->getGet('status') ?? 'all');
        $builder      = $this->enquiryModel->orderBy('created_at', 'DESC')->orderBy('id', 'DESC');
        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $builder->where('status', $statusFilter);
        }

        return view('admin/enquiries/index', $this->adminViewData('enquiries', 'Enquiries', [
            'enquiries'    => $builder->findAll(),
            'statusFilter' => $statusFilter,
        ]));
    }

    public function create(): string
    {
        return view('admin/enquiries/form', $this->adminViewData('enquiries', 'Add Enquiry', [
            'enquiry' => null,
            'action'  => site_url('admin/enquiries/store'),
        ]));
    }

    public function store()
    {
        if (! $this->validate([
            'name'    => 'required|min_length[2]|max_length[150]',
            'email'   => 'required|valid_email',
            'mobile'  => 'required|min_length[8]',
            'subject' => 'required',
            'message' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->enquiryModel->insert([
            'reference_code' => $this->enquiryModel->generateReferenceCode(),
            'name'           => trim((string) $this->request->getPost('name')),
            'email'          => trim((string) $this->request->getPost('email')),
            'mobile'         => trim((string) $this->request->getPost('mobile')),
            'subject'        => trim((string) $this->request->getPost('subject')),
            'message'        => trim((string) $this->request->getPost('message')),
            'product_slug'   => trim((string) $this->request->getPost('product_slug')) ?: null,
            'status'         => (string) ($this->request->getPost('status') ?: 'new'),
            'admin_notes'    => trim((string) $this->request->getPost('admin_notes')),
        ]);

        return redirect()->to(site_url('admin/enquiries'))->with('success', 'Enquiry added successfully.');
    }

    public function edit(int $id)
    {
        $enquiry = $this->enquiryModel->find($id);
        if (! $enquiry) {
            return redirect()->to(site_url('admin/enquiries'))->with('error', 'Enquiry not found.');
        }

        return view('admin/enquiries/form', $this->adminViewData('enquiries', 'Manage Enquiry', [
            'enquiry' => $enquiry,
            'action'  => site_url('admin/enquiries/update/' . $id),
        ]));
    }

    public function update(int $id)
    {
        $enquiry = $this->enquiryModel->find($id);
        if (! $enquiry) {
            return redirect()->to(site_url('admin/enquiries'))->with('error', 'Enquiry not found.');
        }

        if (! $this->validate([
            'name'    => 'required|min_length[2]|max_length[150]',
            'email'   => 'required|valid_email',
            'mobile'  => 'required|min_length[8]',
            'subject' => 'required',
            'message' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->enquiryModel->update($id, [
            'name'         => trim((string) $this->request->getPost('name')),
            'email'        => trim((string) $this->request->getPost('email')),
            'mobile'       => trim((string) $this->request->getPost('mobile')),
            'subject'      => trim((string) $this->request->getPost('subject')),
            'message'      => trim((string) $this->request->getPost('message')),
            'product_slug' => trim((string) $this->request->getPost('product_slug')) ?: null,
            'status'       => (string) ($this->request->getPost('status') ?: 'new'),
            'admin_notes'  => trim((string) $this->request->getPost('admin_notes')),
        ]);

        return redirect()->to(site_url('admin/enquiries'))->with('success', 'Enquiry updated successfully.');
    }

    public function delete(int $id)
    {
        $this->enquiryModel->delete($id);

        return redirect()->to(site_url('admin/enquiries'))->with('success', 'Enquiry deleted.');
    }
}
