<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiteSettingModel;

class BaseAdminController extends BaseController
{
    protected function adminViewData(string $activeMenu, string $pageTitle, array $extra = []): array
    {
        $settingModel = new SiteSettingModel();

        return array_merge([
            'activeMenu' => $activeMenu,
            'pageTitle'  => $pageTitle,
            'settings'   => $settingModel->getActiveSettings(),
            'adminUser'  => [
                'id'       => session()->get('admin_id'),
                'name'     => session()->get('admin_name'),
                'username' => session()->get('admin_username'),
                'email'    => session()->get('admin_email'),
            ],
        ], $extra);
    }

    protected function handleUpload(string $fieldName, string $subDir, array $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif']): ?string
    {
        $file = $this->request->getFile($fieldName);
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid()) {
            return null;
        }

        $ext = strtolower($file->getExtension() ?: pathinfo($file->getClientName(), PATHINFO_EXTENSION));
        if (! in_array($ext, $allowedExts, true)) {
            return null;
        }

        $targetDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . trim($subDir, '/\\');
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        return 'uploads/' . trim(str_replace('\\', '/', $subDir), '/') . '/' . $newName;
    }

    protected function handleMultiImageUpload(string $fieldName, string $subDir): array
    {
        $files = $this->request->getFileMultiple($fieldName);
        if (! $files) {
            return [];
        }

        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $targetDir   = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . trim($subDir, '/\\');
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $uploaded = [];
        foreach ($files as $file) {
            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                continue;
            }
            $ext = strtolower($file->getExtension() ?: pathinfo($file->getClientName(), PATHINFO_EXTENSION));
            if (! in_array($ext, $allowedExts, true)) {
                continue;
            }
            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);
            $uploaded[] = 'uploads/' . trim(str_replace('\\', '/', $subDir), '/') . '/' . $newName;
        }

        return $uploaded;
    }
}
