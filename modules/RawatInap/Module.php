<?php

namespace app\modules\RawatInap;

use yii\base\Module as BaseModule;

class Module extends BaseModule
{
    public $controllerNamespace = 'app\modules\RawatInap\controllers';
    public $defaultRoute = 'dashboard';

    public $menu = [
        ['label' => 'Dashboard Rawat Inap', 'url' => '/rawatinap/dashboard/index', 'icon' => 'bi bi-speedometer2'],
        ['label' => 'Laporan BOR', 'url' => '/rawatinap/bor/index', 'icon' => 'bi bi-bar-chart-line'],
        ['label' => 'Laporan LOS', 'url' => '/rawatinap/los/index', 'icon' => 'bi bi-clock-history'],
        ['label' => 'Informasi Hari Rawat', 'url' => '/rawatinap/informasi-hari-rawat/index', 'icon' => 'bi bi-info-square'],
        ['label' => 'Durante Operasi', 'url' => '/rawatinap/durante-operasi/index', 'icon' => 'bi bi-scissors'],
        ['label' => 'Px Kelas Pelayanan', 'url' => '/rawatinap/px-kelas-pelayanan/index', 'icon' => 'bi bi-layers'],
    ];
    
    public function init()
    {
        parent::init();
    }
}
