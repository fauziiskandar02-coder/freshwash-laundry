<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\ChartOfAccountModel;

class SettingController extends BaseController
{
    protected $settingModel;
    protected $coaModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
        $this->coaModel     = new ChartOfAccountModel();
    }

    public function index()
    {
        $settings = [];
        $rows = $this->settingModel->findAll();
        foreach ($rows as $r) {
            $settings[$r['setting_key']] = $r['setting_value'];
        }

        $coa = $this->coaModel->orderBy('account_code', 'ASC')->findAll();

        return view('settings/index', [
            'title'    => 'Pengaturan Pajak & Profil UMKM',
            'settings' => $settings,
            'coa'      => $coa,
        ]);
    }

    public function update()
    {
        $rules = [
            'company_name'     => 'required|min_length[2]|max_length[150]',
            'company_email'    => 'permit_empty|valid_email',
            'default_tax_rate' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $companyName    = trim((string) $this->request->getPost('company_name'));
        $companyPhone   = trim((string) $this->request->getPost('company_phone'));
        $companyEmail   = trim((string) $this->request->getPost('company_email'));
        $companyAddress = trim((string) $this->request->getPost('company_address'));
        $isPkp          = $this->request->getPost('is_pkp') !== null ? '1' : '0';
        $defaultTaxRate = (string) ($this->request->getPost('default_tax_rate') ?? '12.00');

        $this->settingModel->setVal('company_name', $companyName);
        $this->settingModel->setVal('company_phone', $companyPhone);
        $this->settingModel->setVal('company_email', $companyEmail);
        $this->settingModel->setVal('company_address', $companyAddress);
        $this->settingModel->setVal('is_pkp', $isPkp);
        $this->settingModel->setVal('default_tax_rate', $defaultTaxRate);

        return redirect()->to(base_url('settings'))->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
