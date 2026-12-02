<?php

namespace app\modules\RawatInap\controllers;

use app\controllers\BaseController;
use DateInterval;
use DateTime;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yii;
use yii\data\SqlDataProvider;
use yii\helpers\ArrayHelper;

class PxKelasPelayananController extends BaseController
{
    public $dateFrom = '';
    public $dateTo = '';
    public $carabayarId = '';
    public $penjaminId = '';
    public $kelasPelayananId = '';
    public $kelasTanggunganId = '';
    public $keyword = '';

    /**
     * Halaman utama laporan Px Kelas Pelayanan (Rawat Inap).
     *
     * @return string
     */
    public function actionIndex()
    {
        $filters = $this->setupSearch();
        $whereParams = [];

        $dataProvider = new SqlDataProvider([
            'sql' => $this->buildMainSql($whereParams),
            'params' => $whereParams,
            'totalCount' => $this->countRows(),
            'pagination' => [
                'pageSize' => 25,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'filters' => $filters,
            'summary' => $this->getSummaryStats(),
            'optCaraBayar' => $this->getCaraBayarOptions(),
            'optPenjamin' => $this->getPenjaminOptions(),
            'optKelas' => $this->getKelasOptions(),
        ]);
    }

    /**
     * Export hasil filter ke file Excel (.xlsx).
     */
    public function actionExport()
    {
        $filters = $this->setupSearch();
        $params = [];
        $sql = $this->buildMainSql($params);
        $rows = Yii::$app->db->createCommand($sql, $params)->queryAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Px Kelas Pelayanan');

        $sheet->setCellValue('A1', 'Rumah Sakit Priscilla Medical Center');
        $sheet->setCellValue('A2', 'Laporan Pasien Kelas Pelayanan (Rawat Inap)');
        $sheet->setCellValue('A3', 'Periode Admisi : ' . $filters['date_from'] . ' s/d ' . $filters['date_to']);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A3')->getFont()->setSize(10);

        $headers = [
            'A5' => 'No',
            'B5' => 'No Pendaftaran',
            'C5' => 'No Rekam Medik',
            'D5' => 'Nama Pasien',
            'E5' => 'Tgl Pendaftaran',
            'F5' => 'Tgl Admisi',
            'G5' => 'Cara Bayar',
            'H5' => 'Penjamin',
            'I5' => 'Kelas Pelayanan',
            'J5' => 'Kelas Tanggungan',
        ];

        foreach ($headers as $cell => $label) {
            $sheet->setCellValue($cell, $label);
        }

        $sheet->getStyle('A5:J5')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '002D72'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(5)->setRowHeight(24);

        $rowNum = 6;
        $no = 1;
        foreach ($rows as $r) {
            $sheet->setCellValue('A' . $rowNum, $no++);
            $sheet->setCellValue('B' . $rowNum, $r['no_pendaftaran']);
            $sheet->setCellValueExplicit('C' . $rowNum, (string) $r['no_rekam_medik'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('D' . $rowNum, $r['nama_pasien']);
            $sheet->setCellValue('E' . $rowNum, !empty($r['tgl_pendaftaran']) ? date('d/m/Y H:i', strtotime($r['tgl_pendaftaran'])) : '-');
            $sheet->setCellValue('F' . $rowNum, !empty($r['tgladmisi']) ? date('d/m/Y H:i', strtotime($r['tgladmisi'])) : '-');
            $sheet->setCellValue('G' . $rowNum, $r['carabayar_nama']);
            $sheet->setCellValue('H' . $rowNum, $r['penjamin_nama']);
            $sheet->setCellValue('I' . $rowNum, $r['kelas_pelayanan']);
            $sheet->setCellValue('J' . $rowNum, !empty($r['kelas_tanggungan']) ? $r['kelas_tanggungan'] : '-');
            $rowNum++;
        }

        $lastRow = max(5, $rowNum - 1);
        $sheet->getStyle('A5:J' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'laporan-px-kelas-pelayanan-' . date('YmdHis') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Parsing parameter filter dari query string.
     */
    protected function setupSearch()
    {
        $req = Yii::$app->request;

        $rawFrom = trim((string) $req->get('date_from', ''));
        $rawTo   = trim((string) $req->get('date_to', ''));

        if ($rawFrom === '' && $rawTo === '') {
            $rawFrom = date('01-m-Y');
            $rawTo   = date('d-m-Y');
        }

        $this->dateFrom = $this->parseDate($rawFrom);
        $this->dateTo   = $this->parseDate($rawTo);

        $this->carabayarId       = trim((string) $req->get('carabayar_id', ''));
        $this->penjaminId        = trim((string) $req->get('penjamin_id', ''));
        $this->kelasPelayananId  = trim((string) $req->get('kelaspelayanan_id', ''));
        $this->kelasTanggunganId = trim((string) $req->get('kelastanggungan_id', ''));
        $this->keyword           = trim((string) $req->get('keyword', ''));

        return [
            'date_from'          => $rawFrom,
            'date_to'            => $rawTo,
            'carabayar_id'       => $this->carabayarId,
            'penjamin_id'        => $this->penjaminId,
            'kelaspelayanan_id'  => $this->kelasPelayananId,
            'kelastanggungan_id' => $this->kelasTanggunganId,
            'keyword'            => $this->keyword,
        ];
    }

    /**
     * Mengubah dd-mm-yyyy (atau Y-m-d) menjadi format Y-m-d.
     */
    protected function parseDate($value)
    {
        if ($value === '') {
            return null;
        }
        $dt = DateTime::createFromFormat('d-m-Y', $value);
        if ($dt) {
            return $dt->format('Y-m-d');
        }
        $dtIso = DateTime::createFromFormat('Y-m-d', $value);
        return $dtIso ? $dtIso->format('Y-m-d') : null;
    }

    /**
     * Klausa FROM + JOIN sesuai query utama.
     */
    protected function baseFromClause()
    {
        return "
            FROM pasien_m
            JOIN pendaftaran_t
                ON pasien_m.pasien_id = pendaftaran_t.pasien_id
            JOIN pasienadmisi_t
                ON pasienadmisi_t.pendaftaran_id = pendaftaran_t.pendaftaran_id
            LEFT JOIN asuransipasien_m
                ON pendaftaran_t.asuransipasien_id = asuransipasien_m.asuransipasien_id
            JOIN carabayar_m
                ON pasienadmisi_t.carabayar_id = carabayar_m.carabayar_id
            JOIN penjaminpasien_m
                ON pasienadmisi_t.penjamin_id = penjaminpasien_m.penjamin_id
            JOIN kelaspelayanan_m
                ON pasienadmisi_t.kelaspelayanan_id = kelaspelayanan_m.kelaspelayanan_id
            LEFT JOIN kelaspelayanan_m kelastanggungan_m
                ON asuransipasien_m.kelastanggunganasuransi_id = kelastanggungan_m.kelaspelayanan_id
        ";
    }

    /**
     * Menyusun klausa WHERE dan parameter terikat.
     */
    protected function buildWhereClause(&$params = [])
    {
        $params = [];
        $where = ["pendaftaran_t.pasienbatalperiksa_id IS NULL"];

        if (!empty($this->dateFrom)) {
            $where[] = "pasienadmisi_t.tgladmisi >= :tgl_mulai";
            $params[':tgl_mulai'] = $this->dateFrom . ' 00:00:00';
        }

        if (!empty($this->dateTo)) {
            $dtEnd = new DateTime($this->dateTo);
            $dtEnd->add(new DateInterval('P1D'));
            $where[] = "pasienadmisi_t.tgladmisi < :tgl_selesai";
            $params[':tgl_selesai'] = $dtEnd->format('Y-m-d') . ' 00:00:00';
        }

        if ($this->carabayarId !== null && $this->carabayarId !== '') {
            $where[] = "pasienadmisi_t.carabayar_id = :carabayar_id";
            $params[':carabayar_id'] = (int) $this->carabayarId;
        }

        if ($this->penjaminId !== null && $this->penjaminId !== '') {
            $where[] = "pasienadmisi_t.penjamin_id = :penjamin_id";
            $params[':penjamin_id'] = (int) $this->penjaminId;
        }

        if ($this->kelasPelayananId !== null && $this->kelasPelayananId !== '') {
            $where[] = "pasienadmisi_t.kelaspelayanan_id = :kelaspelayanan_id";
            $params[':kelaspelayanan_id'] = (int) $this->kelasPelayananId;
        }

        if ($this->kelasTanggunganId !== null && $this->kelasTanggunganId !== '') {
            if ($this->kelasTanggunganId === 'NONE') {
                $where[] = "asuransipasien_m.kelastanggunganasuransi_id IS NULL";
            } else {
                $where[] = "asuransipasien_m.kelastanggunganasuransi_id = :kelastanggungan_id";
                $params[':kelastanggungan_id'] = (int) $this->kelasTanggunganId;
            }
        }

        if ($this->keyword !== null && $this->keyword !== '') {
            $where[] = "(pasien_m.nama_pasien ILIKE :kw OR pasien_m.no_rekam_medik ILIKE :kw OR pendaftaran_t.no_pendaftaran ILIKE :kw)";
            $params[':kw'] = '%' . $this->keyword . '%';
        }

        return 'WHERE ' . implode(' AND ', $where);
    }

    /**
     * Query utama data pasien kelas pelayanan.
     */
    protected function buildMainSql(&$params = [])
    {
        $whereSql = $this->buildWhereClause($params);

        return "
            SELECT
                pendaftaran_t.no_pendaftaran,
                pasien_m.nama_pasien,
                pasien_m.no_rekam_medik,
                pendaftaran_t.tgl_pendaftaran,
                pasienadmisi_t.tgladmisi,
                carabayar_m.carabayar_nama,
                penjaminpasien_m.penjamin_nama,
                TRIM(kelaspelayanan_m.kelaspelayanan_nama) AS kelas_pelayanan,
                TRIM(kelastanggungan_m.kelaspelayanan_nama) AS kelas_tanggungan
            " . $this->baseFromClause() . "
            {$whereSql}
            ORDER BY pasienadmisi_t.tgladmisi DESC, pendaftaran_t.no_pendaftaran DESC
        ";
    }

    /**
     * Hitung total baris untuk pagination GridView.
     */
    protected function countRows()
    {
        $params = [];
        $whereSql = $this->buildWhereClause($params);
        $sql = "SELECT COUNT(*) " . $this->baseFromClause() . " {$whereSql}";

        return (int) Yii::$app->db->createCommand($sql, $params)->queryScalar();
    }

    /**
     * Ringkasan statistik berdasarkan filter aktif.
     */
    protected function getSummaryStats()
    {
        $params = [];
        $whereSql = $this->buildWhereClause($params);

        $sql = "
            SELECT
                COUNT(*) AS total_pasien,
                COUNT(*) FILTER (
                    WHERE kelastanggungan_m.kelaspelayanan_nama IS NOT NULL
                      AND LOWER(TRIM(kelaspelayanan_m.kelaspelayanan_nama)) = LOWER(TRIM(kelastanggungan_m.kelaspelayanan_nama))
                ) AS sesuai_kelas,
                COUNT(*) FILTER (
                    WHERE kelastanggungan_m.kelaspelayanan_nama IS NOT NULL
                      AND LOWER(TRIM(kelaspelayanan_m.kelaspelayanan_nama)) <> LOWER(TRIM(kelastanggungan_m.kelaspelayanan_nama))
                ) AS selisih_kelas,
                COUNT(*) FILTER (
                    WHERE kelastanggungan_m.kelaspelayanan_nama IS NULL
                ) AS tanpa_tanggungan
            " . $this->baseFromClause() . "
            {$whereSql}
        ";

        $row = Yii::$app->db->createCommand($sql, $params)->queryOne();

        return [
            'total_pasien'     => (int) ($row['total_pasien'] ?? 0),
            'sesuai_kelas'     => (int) ($row['sesuai_kelas'] ?? 0),
            'selisih_kelas'    => (int) ($row['selisih_kelas'] ?? 0),
            'tanpa_tanggungan' => (int) ($row['tanpa_tanggungan'] ?? 0),
        ];
    }

    protected function getCaraBayarOptions()
    {
        $rows = Yii::$app->db->createCommand("
            SELECT carabayar_id, TRIM(carabayar_nama) AS carabayar_nama
            FROM carabayar_m
            WHERE carabayar_aktif = TRUE
            ORDER BY carabayar_nama ASC
        ")->queryAll();

        return ArrayHelper::map($rows, 'carabayar_id', 'carabayar_nama');
    }

    protected function getPenjaminOptions()
    {
        $rows = Yii::$app->db->createCommand("
            SELECT penjamin_id, TRIM(penjamin_nama) AS penjamin_nama
            FROM penjaminpasien_m
            WHERE penjamin_aktif = TRUE
            ORDER BY penjamin_nama ASC
        ")->queryAll();

        return ArrayHelper::map($rows, 'penjamin_id', 'penjamin_nama');
    }

    protected function getKelasOptions()
    {
        $rows = Yii::$app->db->createCommand("
            SELECT kelaspelayanan_id, TRIM(kelaspelayanan_nama) AS kelaspelayanan_nama
            FROM kelaspelayanan_m
            WHERE kelaspelayanan_aktif = TRUE
            ORDER BY kelaspelayanan_nama ASC
        ")->queryAll();

        return ArrayHelper::map($rows, 'kelaspelayanan_id', 'kelaspelayanan_nama');
    }
}
