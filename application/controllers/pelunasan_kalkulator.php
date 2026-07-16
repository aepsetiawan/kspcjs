<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Controller: Pelunasan Kalkulator
 * Fitur baru untuk:
 * - Hitung selisih sisa angsuran (+/-) dan diskon pelunasan
 * - Diskon biaya admin (fleksibel)
 * - Bunga fleksibel
 * - Data pinjaman tidak dapat ditambah (read-only)
 * - Tampilan denda yang harus dibayar
 * - Filter lama angsuran (harian/mingguan/bulanan)
 * - Biaya denda fleksibel
 */
class Pelunasan_kalkulator extends OperatorController {
    public function __construct() {
        parent::__construct();
        $this->load->helper('fungsi');
        $this->load->model('general_m');
        $this->load->model('bunga_m');
        $this->load->model('pinjaman_m');
    }

    /**
     * Halaman utama kalkulator pelunasan
     */
    public function index($master_id = NULL) {
        if($master_id == NULL) {
            redirect('pelunasan');
            exit();
        }

        $this->data['judul_browser'] = 'Kalkulator Pelunasan';
        $this->data['judul_utama']   = 'Kalkulator Pelunasan';
        $this->data['judul_sub']     = 'Simulasi & Pelunasan Dipercepat - TPJ' . sprintf('%05d', $master_id);

        $this->data['css_files'][] = base_url() . 'assets/easyui/themes/default/easyui.css';
        $this->data['css_files'][] = base_url() . 'assets/easyui/themes/icon.css';
        $this->data['js_files'][]  = base_url() . 'assets/easyui/jquery.easyui.min.js';
        $this->data['css_files'][] = base_url() . 'assets/extra/bootstrap_date_time/css/bootstrap-datetimepicker.min.css';
        $this->data['js_files'][]  = base_url() . 'assets/extra/bootstrap_date_time/js/bootstrap-datetimepicker.min.js';
        $this->data['js_files'][]  = base_url() . 'assets/extra/bootstrap_date_time/js/locales/bootstrap-datetimepicker.id.js';
        $this->data['js_files'][]  = base_url() . 'assets/extra/fungsi/number_format.js';

        $row_pinjam = $this->general_m->get_data_pinjam($master_id);
        if(!$row_pinjam) {
            redirect('pelunasan');
            exit();
        }

        $this->data['master_id']    = $master_id;
        $this->data['row_pinjam']   = $row_pinjam;
        $this->data['data_anggota'] = $this->general_m->get_data_anggota($row_pinjam->anggota_id);
        $this->data['hitung_denda'] = $this->general_m->get_jml_denda($master_id);
        $this->data['hitung_dibayar'] = $this->general_m->get_jml_bayar($master_id);
        $this->data['sisa_ags']     = $this->general_m->get_record_bayar($master_id);

        // Setting suku bunga & denda dari DB
        $bunga_arr = $this->bunga_m->get_key_val();
        $this->data['setting_bunga']  = $bunga_arr;
        $this->data['default_denda']  = isset($bunga_arr['denda']) ? $bunga_arr['denda'] : 0;
        $this->data['default_denda_hari'] = isset($bunga_arr['denda_hari']) ? $bunga_arr['denda_hari'] : 0;

        $this->data['isi'] = $this->load->view('pelunasan_kalkulator_v', $this->data, TRUE);
        $this->load->view('themes/layout_utama_v', $this->data);
    }

    /**
     * AJAX: Hitung simulasi pelunasan dipercepat
     * POST params:
     *   - pinjam_id, tgl_pelunasan, diskon_persen, diskon_biaya_adm, bunga_override, denda_per_hari
     */
    public function hitung_simulasi() {
        $pinjam_id       = intval($this->input->post('pinjam_id'));
        $diskon_persen   = floatval($this->input->post('diskon_persen'));   // % diskon dari sisa
        $diskon_biaya_adm = floatval($this->input->post('diskon_biaya_adm')); // Rp diskon biaya admin
        $bunga_override  = $this->input->post('bunga_override');             // % bunga override
        $denda_per_hari  = floatval($this->input->post('denda_per_hari'));   // Rp denda per hari
        $filter_periode  = $this->input->post('filter_periode');             // harian/mingguan/bulanan
        $tgl_pelunasan   = $this->input->post('tgl_pelunasan');

        $row_pinjam = $this->general_m->get_data_pinjam($pinjam_id);
        if(!$row_pinjam) {
            echo json_encode(array('ok' => false, 'msg' => 'Data tidak ditemukan'));
            exit();
        }

        // Hitung total sudah dibayar
        $dibayar = $this->general_m->get_jml_bayar($pinjam_id);
        $sudah_dibayar = $dibayar->total * 1;

        // Hitung denda dari DB
        $denda_obj = $this->general_m->get_jml_denda($pinjam_id);
        $total_denda_db = $denda_obj->total_denda * 1;

        // Bunga: gunakan override jika diinput, else dari pinjaman
        if($bunga_override !== '' && $bunga_override !== null && floatval($bunga_override) > 0) {
            $bunga_pakai = floatval($bunga_override);
        } else {
            $bunga_pakai = $row_pinjam->bunga * 1;
        }

        // Total tagihan asal
        $tagihan_asli = $row_pinjam->tagihan * 1;

        // Sisa angsuran = tagihan - sudah dibayar + denda
        $sisa_angsuran = $tagihan_asli - $sudah_dibayar;

        // Angsuran ke berapa sekarang
        $ags_sudah = $this->general_m->get_record_bayar($pinjam_id);
        $ags_sisa  = $row_pinjam->lama_angsuran - $ags_sudah;

        // Hitung denda jika ada tgl_pelunasan
        $denda_baru = 0;
        if($tgl_pelunasan != '' && $denda_per_hari > 0) {
            $bunga_arr = $this->bunga_m->get_key_val();
            $toleransi_hari = isset($bunga_arr['denda_hari']) ? intval($bunga_arr['denda_hari']) : 0;
            $tgl_pinjam = substr($row_pinjam->tgl_pinjam, 0, 7) . '-01';
            $tgl_tempo_angs = date('Y-m-d', strtotime("+".($ags_sudah+1)." months", strtotime($tgl_pinjam)));
            $tgl_bayar_clean = str_replace('-', '', substr($tgl_pelunasan,0,10));
            $tgl_tempo_clean = str_replace('-', '', $tgl_tempo_angs);
            $selisih = intval($tgl_bayar_clean) - intval($tgl_tempo_clean);
            if($selisih > $toleransi_hari) {
                $denda_baru = $denda_per_hari;
            }
        }

        // Total denda
        $total_denda = $total_denda_db + $denda_baru;

        // Sisa + denda sebelum diskon
        $sisa_plus_denda = $sisa_angsuran + $total_denda;

        // Hitung diskon pelunasan (dalam Rp)
        $nilai_diskon = 0;
        if($diskon_persen > 0) {
            $nilai_diskon = round($sisa_angsuran * $diskon_persen / 100);
        }
        $nilai_diskon += $diskon_biaya_adm;

        // Selisih: harga pelunasan vs sisa normal
        // Jika ada diskon -> anggota "untung" = diskon
        // Jika membayar lebih -> "rugi" (lebih bayar)
        $jumlah_pelunasan = $sisa_plus_denda - $nilai_diskon;
        $selisih_rp       = $sisa_plus_denda - $jumlah_pelunasan; // positif = untung buat anggota

        // Breakdown lama angsuran sesuai filter
        $ags_per_periode = $this->_hitung_per_periode($row_pinjam->ags_per_bulan, $filter_periode);

        $result = array(
            'ok'               => true,
            'tagihan_asli'     => number_format($tagihan_asli),
            'sudah_dibayar'    => number_format($sudah_dibayar),
            'sisa_angsuran'    => number_format($sisa_angsuran),
            'sisa_raw'         => $sisa_angsuran,
            'ags_sudah'        => $ags_sudah,
            'ags_sisa'         => $ags_sisa,
            'lama_angsuran'    => $row_pinjam->lama_angsuran,
            'bunga_pakai'      => $bunga_pakai,
            'total_denda'      => number_format($total_denda),
            'denda_baru'       => number_format($denda_baru),
            'sisa_plus_denda'  => number_format($sisa_plus_denda),
            'nilai_diskon'     => number_format($nilai_diskon),
            'jumlah_pelunasan' => number_format($jumlah_pelunasan),
            'selisih_rp'       => number_format(abs($selisih_rp)),
            'selisih_arah'     => $selisih_rp >= 0 ? 'untung' : 'lebih_bayar',
            'filter_periode'   => $filter_periode,
            'ags_per_periode'  => number_format($ags_per_periode),
            'label_periode'    => $this->_label_periode($filter_periode),
        );

        echo json_encode($result);
        exit();
    }

    /**
     * Helper: konversi angsuran bulanan ke periode lain
     */
    private function _hitung_per_periode($ags_per_bulan, $periode) {
        switch($periode) {
            case 'harian':
                return round($ags_per_bulan / 30);
            case 'mingguan':
                return round($ags_per_bulan / 4);
            case 'bulanan':
            default:
                return $ags_per_bulan;
        }
    }

    private function _label_periode($periode) {
        switch($periode) {
            case 'harian':  return 'Hari';
            case 'mingguan': return 'Minggu';
            case 'bulanan':
            default: return 'Bulan';
        }
    }
}
