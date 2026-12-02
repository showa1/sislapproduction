<?php

use kartik\date\DatePicker;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\SqlDataProvider */
/* @var $filters array */
/* @var $summary array */
/* @var $optCaraBayar array */
/* @var $optPenjamin array */
/* @var $optKelas array */

$this->title = 'Px Kelas Pelayanan';
$this->params['breadcrumbs'][] = ['label' => 'Rawat Inap', 'url' => ['/rawatinap/dashboard/index']];
$this->params['breadcrumbs'][] = $this->title;

$resetUrl  = Url::to(['/rawatinap/px-kelas-pelayanan/index']);
$exportUrl = Url::to([
    '/rawatinap/px-kelas-pelayanan/export',
    'date_from'          => $filters['date_from'],
    'date_to'            => $filters['date_to'],
    'carabayar_id'       => $filters['carabayar_id'],
    'penjamin_id'        => $filters['penjamin_id'],
    'kelaspelayanan_id'  => $filters['kelaspelayanan_id'],
    'kelastanggungan_id' => $filters['kelastanggungan_id'],
    'keyword'            => $filters['keyword'],
]);

$optKelasTanggungan = ['NONE' => '-- Tanpa Kelas Tanggungan --'] + $optKelas;

$this->registerCss("
    .pxk-page select.form-select,
    .pxk-page input.form-control {
        color: #1e293b !important;
        font-weight: 500 !important;
        background-color: #ffffff !important;
    }
    .pxk-page select.form-select option {
        color: #1e293b !important;
        background-color: #ffffff !important;
    }
    .bb-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0, 45, 114, 0.06);
        background: #ffffff;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .bb-card-header {
        background: linear-gradient(135deg, #002D72 0%, #0047AB 100%);
        color: #ffffff;
        padding: 16px 22px;
        border-bottom: none;
    }
    .bb-card-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
        color: #ffffff;
        letter-spacing: 0.3px;
    }
    .bb-filter-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
    }
    .bb-filter-label i {
        color: #002D72;
        margin-right: 6px;
        font-size: 0.95rem;
    }
    .bb-input {
        height: 40px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        font-size: 0.88rem !important;
        padding: 6px 12px !important;
        transition: all 0.2s ease;
    }
    .bb-input:focus {
        border-color: #002D72 !important;
        box-shadow: 0 0 0 3px rgba(0, 45, 114, 0.12) !important;
    }
    .btn-bb-primary {
        background-color: #002D72 !important;
        border-color: #002D72 !important;
        color: #ffffff !important;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 8px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-bb-primary:hover {
        background-color: #001f4d !important;
        transform: translateY(-1px);
    }
    .btn-bb-reset {
        background-color: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-bb-excel {
        background-color: #16a34a !important;
        border-color: #16a34a !important;
        color: #ffffff !important;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-bb-excel:hover {
        background-color: #15803d !important;
        color: #ffffff !important;
    }
    .summary-kpi-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 16px rgba(0, 45, 114, 0.08);
        transition: transform 0.2s ease;
    }
    .summary-kpi-card:hover {
        transform: translateY(-2px);
    }
    .custom-gridview thead th {
        background-color: #002D72 !important;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        padding: 11px 10px !important;
        border-color: #0045a5 !important;
    }
    .custom-gridview tbody td {
        font-size: 13px;
        vertical-align: middle;
        padding: 10px 10px !important;
        color: #1e293b;
    }
    .badge-kelas {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-pelayanan {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }
    .badge-tanggungan-sama {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .badge-tanggungan-beda {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .badge-tanggungan-none {
        background-color: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }
");
?>

<div class="pxk-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 style="color: #002D72; font-weight: 800; margin: 0;">
                <i class="bi bi-layers me-2"></i>Px Kelas Pelayanan Rawat Inap
            </h2>
            <p class="text-muted small mb-0 mt-1">
                Monitoring kesesuaian kelas pelayanan rawat inap dengan kelas tanggungan asuransi pasien (berdasarkan tanggal admisi).
            </p>
        </div>
        <div class="text-muted small fw-semibold">
            <i class="bi bi-calendar-check me-1 text-primary"></i>
            Periode Admisi: <?= Html::encode($filters['date_from']) ?> s/d <?= Html::encode($filters['date_to']) ?>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card summary-kpi-card text-white p-3" style="background: linear-gradient(135deg, #002D72 0%, #0056b3 100%);">
                <div class="d-flex align-items-center">
                    <div class="fs-2 me-3 opacity-75"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="small opacity-75 text-uppercase fw-semibold">Total Pasien Admisi</div>
                        <div class="fs-4 fw-bold"><?= number_format($summary['total_pasien']) ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card summary-kpi-card text-white p-3" style="background: linear-gradient(135deg, #0d9488 0%, #16a34a 100%);">
                <div class="d-flex align-items-center">
                    <div class="fs-2 me-3 opacity-75"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <div class="small opacity-75 text-uppercase fw-semibold">Sesuai Hak Kelas</div>
                        <div class="fs-4 fw-bold"><?= number_format($summary['sesuai_kelas']) ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card summary-kpi-card text-white p-3" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="d-flex align-items-center">
                    <div class="fs-2 me-3 opacity-75"><i class="bi bi-arrow-left-right"></i></div>
                    <div>
                        <div class="small opacity-75 text-uppercase fw-semibold">Beda Kelas Pelayanan</div>
                        <div class="fs-4 fw-bold"><?= number_format($summary['selisih_kelas']) ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card summary-kpi-card text-white p-3" style="background: linear-gradient(135deg, #475569 0%, #64748b 100%);">
                <div class="d-flex align-items-center">
                    <div class="fs-2 me-3 opacity-75"><i class="bi bi-dash-circle-fill"></i></div>
                    <div>
                        <div class="small opacity-75 text-uppercase fw-semibold">Tanpa Kelas Tanggungan</div>
                        <div class="fs-4 fw-bold"><?= number_format($summary['tanpa_tanggungan']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bb-card">
        <div class="bb-card-header d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-funnel me-2"></i>Filter Data Pasien Kelas Pelayanan</h2>
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-bold">
                <i class="bi bi-database me-1 text-primary"></i> <?= number_format($dataProvider->totalCount) ?> Data
            </span>
        </div>

        <div class="p-4">
            <?= Html::beginForm(['/rawatinap/px-kelas-pelayanan/index'], 'get', ['id' => 'px-kelas-form']) ?>
            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <label class="bb-filter-label"><i class="bi bi-calendar3"></i> Periode Tanggal Admisi</label>
                    <?= DatePicker::widget([
                        'type' => DatePicker::TYPE_RANGE,
                        'name' => 'date_from',
                        'value' => $filters['date_from'],
                        'name2' => 'date_to',
                        'value2' => $filters['date_to'],
                        'separator' => '<span class="px-2 text-muted fw-bold">s/d</span>',
                        'layout' => '{input1}{separator}{input2}',
                        'options' => [
                            'placeholder' => 'Tanggal Awal',
                            'class' => 'form-control bb-input',
                            'autocomplete' => 'off',
                            'required' => true,
                        ],
                        'options2' => [
                            'placeholder' => 'Tanggal Akhir',
                            'class' => 'form-control bb-input',
                            'autocomplete' => 'off',
                            'required' => true,
                        ],
                        'pluginOptions' => [
                            'format' => 'dd-mm-yyyy',
                            'autoclose' => true,
                            'todayHighlight' => true,
                            'orientation' => 'bottom auto',
                        ],
                    ]); ?>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="bb-filter-label"><i class="bi bi-credit-card"></i> Cara Bayar</label>
                    <?= Html::dropDownList('carabayar_id', $filters['carabayar_id'], $optCaraBayar, [
                        'prompt' => '-- Semua Cara Bayar --',
                        'class' => 'form-select bb-input',
                    ]) ?>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="bb-filter-label"><i class="bi bi-building"></i> Penjamin</label>
                    <?= Html::dropDownList('penjamin_id', $filters['penjamin_id'], $optPenjamin, [
                        'prompt' => '-- Semua Penjamin --',
                        'class' => 'form-select bb-input',
                    ]) ?>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="bb-filter-label"><i class="bi bi-search"></i> Cari Pasien / RM / No. Daftar</label>
                    <?= Html::textInput('keyword', $filters['keyword'], [
                        'class' => 'form-control bb-input',
                        'placeholder' => 'Nama / No. RM / No. Pendaftaran...',
                        'autocomplete' => 'off',
                    ]) ?>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="bb-filter-label"><i class="bi bi-hospital"></i> Kelas Pelayanan</label>
                    <?= Html::dropDownList('kelaspelayanan_id', $filters['kelaspelayanan_id'], $optKelas, [
                        'prompt' => '-- Semua Kelas Pelayanan --',
                        'class' => 'form-select bb-input',
                    ]) ?>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="bb-filter-label"><i class="bi bi-shield-check"></i> Kelas Tanggungan</label>
                    <?= Html::dropDownList('kelastanggungan_id', $filters['kelastanggungan_id'], $optKelasTanggungan, [
                        'prompt' => '-- Semua Kelas Tanggungan --',
                        'class' => 'form-select bb-input',
                    ]) ?>
                </div>

                <div class="col-lg-6 col-md-12 d-flex align-items-end justify-content-lg-end flex-wrap gap-2">
                    <?= Html::submitButton('<i class="bi bi-search"></i> Tampilkan Data', ['class' => 'btn btn-bb-primary']) ?>
                    <?= Html::a('<i class="bi bi-arrow-clockwise"></i> Reset Filter', $resetUrl, ['class' => 'btn btn-bb-reset']) ?>
                    <?= Html::a('<i class="bi bi-file-earmark-excel"></i> Export Excel', $exportUrl, [
                        'class' => 'btn btn-bb-excel',
                        'target' => '_blank',
                    ]) ?>
                </div>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bb-card">
        <div class="p-4">
            <div class="table-responsive">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'tableOptions' => ['class' => 'table table-hover table-bordered custom-gridview mb-0'],
                    'emptyText' => '<div class="text-center py-4 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data pasien pada periode/filter ini.</div>',
                    'columns' => [
                        [
                            'class' => 'yii\grid\SerialColumn',
                            'header' => 'No',
                            'contentOptions' => ['class' => 'text-center', 'style' => 'width: 50px;'],
                        ],
                        [
                            'attribute' => 'no_pendaftaran',
                            'label' => 'No Pendaftaran',
                            'contentOptions' => ['class' => 'fw-semibold text-primary text-nowrap'],
                        ],
                        [
                            'attribute' => 'no_rekam_medik',
                            'label' => 'No RM',
                            'contentOptions' => ['class' => 'text-center text-nowrap fw-semibold'],
                        ],
                        [
                            'attribute' => 'nama_pasien',
                            'label' => 'Nama Pasien',
                            'contentOptions' => ['style' => 'min-width: 180px;'],
                        ],
                        [
                            'attribute' => 'tgl_pendaftaran',
                            'label' => 'Tgl Pendaftaran',
                            'value' => function ($row) {
                                return !empty($row['tgl_pendaftaran']) ? date('d/m/Y H:i', strtotime($row['tgl_pendaftaran'])) : '-';
                            },
                            'contentOptions' => ['class' => 'text-center text-nowrap'],
                        ],
                        [
                            'attribute' => 'tgladmisi',
                            'label' => 'Tgl Admisi',
                            'value' => function ($row) {
                                return !empty($row['tgladmisi']) ? date('d/m/Y H:i', strtotime($row['tgladmisi'])) : '-';
                            },
                            'contentOptions' => ['class' => 'text-center text-nowrap'],
                        ],
                        [
                            'attribute' => 'carabayar_nama',
                            'label' => 'Cara Bayar',
                            'format' => 'raw',
                            'value' => function ($row) {
                                $cb = $row['carabayar_nama'] ?? '-';
                                $cls = stripos($cb, 'bpjs') !== false ? 'bg-success bg-opacity-10 text-success border border-success-subtle' : 'bg-light text-dark border';
                                return '<span class="badge rounded-pill px-2 py-1 ' . $cls . '">' . Html::encode($cb) . '</span>';
                            },
                            'contentOptions' => ['class' => 'text-center text-nowrap'],
                        ],
                        [
                            'attribute' => 'penjamin_nama',
                            'label' => 'Penjamin',
                            'contentOptions' => ['style' => 'min-width: 120px;'],
                        ],
                        [
                            'attribute' => 'kelas_pelayanan',
                            'label' => 'Kelas Pelayanan',
                            'format' => 'raw',
                            'value' => function ($row) {
                                $kp = trim((string) ($row['kelas_pelayanan'] ?? ''));
                                return '<span class="badge-kelas badge-pelayanan">' . Html::encode($kp ?: '-') . '</span>';
                            },
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                        [
                            'attribute' => 'kelas_tanggungan',
                            'label' => 'Kelas Tanggungan',
                            'format' => 'raw',
                            'value' => function ($row) {
                                $kp = trim((string) ($row['kelas_pelayanan'] ?? ''));
                                $kt = trim((string) ($row['kelas_tanggungan'] ?? ''));
                                if ($kt === '') {
                                    return '<span class="badge-kelas badge-tanggungan-none">-</span>';
                                }
                                $isSame = strcasecmp($kp, $kt) === 0;
                                $cls = $isSame ? 'badge-tanggungan-sama' : 'badge-tanggungan-beda';
                                $note = $isSame ? '' : ' <i class="bi bi-exclamation-circle-fill ms-1" title="Berbeda dengan kelas pelayanan"></i>';
                                return '<span class="badge-kelas ' . $cls . '">' . Html::encode($kt) . $note . '</span>';
                            },
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                    ],
                    'layout' => "{items}\n<div class='row align-items-center mt-3'>
                                    <div class='col-md-6'>{pager}</div>
                                    <div class='col-md-6 text-md-end text-muted small'>{summary}</div>
                                </div>",
                    'pager' => [
                        'class' => \yii\bootstrap5\LinkPager::class,
                        'options' => ['class' => 'pagination pagination-sm mb-0'],
                    ],
                    'summary' => 'Menampilkan <strong>{begin} - {end}</strong> dari <strong>{totalCount}</strong> pasien.',
                ]); ?>
            </div>
        </div>
    </div>
</div>
