<?php

namespace App\Controllers\Admin;

use App\Models\BannerModel;
use App\Models\CategoryModel;
use App\Models\EnquiryModel;
use App\Models\GalleryItemModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;
use App\Models\SiteSettingModel;

class DashboardController extends BaseAdminController
{
    public function index(): string
    {
        $bannerModel   = new BannerModel();
        $categoryModel = new CategoryModel();
        $serviceModel  = new ServiceModel();
        $productModel  = new ProductModel();
        $galleryModel  = new GalleryItemModel();
        $enquiryModel  = new EnquiryModel();
        $settingModel  = new SiteSettingModel();

        $counts = [
            'banners'      => $bannerModel->countAllResults(),
            'categories'   => $categoryModel->countAllResults(),
            'services'     => $serviceModel->countAllResults(),
            'products'     => $productModel->countAllResults(),
            'gallery'      => $galleryModel->countAllResults(),
            'settings'     => $settingModel->countAllResults(),
            'enquiries'    => $enquiryModel->countAllResults(),
            'newEnquiries' => $enquiryModel->where('status', 'new')->countAllResults(),
        ];

        $recentEnquiries = $enquiryModel->orderBy('created_at', 'DESC')->findAll(6);

        return view('admin/dashboard', $this->adminViewData('dashboard', 'Dashboard', [
            'counts'          => $counts,
            'recentEnquiries' => $recentEnquiries,
        ]));
    }
}
