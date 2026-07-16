<?php
    $tagihan      = $row_pinjam->ags_per_bulan * $row_pinjam->lama_angsuran;
    $dibayar_num  = $hitung_dibayar->total * 1;
    $jml_denda    = $hitung_denda->total_denda * 1;
    $sisa_bayar   = $tagihan - $dibayar_num;
    $total_bayar  = $sisa_bayar + $jml_denda;
    $lama_ags     = $row_pinjam->lama_angsuran;
    $ags_sudah    = $sisa_ags; // record bayar angsuran
    $ags_sisa     = $lama_ags - $ags_sudah;
?>
<style>
.panel * { font-family: "Arial","Helvetica","sans-serif"; }
.fa { font-family: "FontAwesome"; }
.kalkulator-box { background:#fff; border-radius:6px; padding:15px; margin-bottom:12px; box-shadow:0 1px 4px rgba(0,0,0,.12); }
.kalkulator-box h4 { margin-top:0; color:#3c8dbc; border-bottom:2px solid #eee; padding-bottom:8px; }
.summary-row { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px; }
.summary-card { flex:1; min-width:140px; background:#f7f9fc; border-left:4px solid #3c8dbc; border-radius:4px; padding:10px 14px; }
.summary-card.denda { border-color:#e74c3c; }
.summary-card.untung { border-color:#27ae60; }
.summary-card.bayar { border-color:#e67e22; }
.summary-card small { display:block; color:#888; font-size:11px; }
.summary-card strong { font-size:18px; color:#222; }
.filter-periode label { margin-right:10px; cursor:pointer; font-weight:normal; }
.filter-periode input[type=radio] { margin-right:3px; }
.hasil-simulasi { display:none; }
.badge-untung { background:#27ae60; color:#fff; padding:3px 10px; border-radius:20px; font-size:12px; }
.badge-lebih { background:#e74c3c; color:#fff; padding:3px 10px; border-radius:20px; font-size:12px; }
.angsuran-grid { width:100%; font-size:13px; border-collapse:collapse; }
.angsuran-grid th, .angsuran-grid td { padding:6px 10px; border:1px solid #eee; }
.angsuran-grid th { background:#3c8dbc; color:#fff; }
.angsuran-grid tr:nth-child(even) td { background:#f5f9ff; }
.input-flex { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
.input-flex input, .input-flex select { height:30px; border:1px solid #ccc; border-radius:3px; padding:0 8px; }
.btn-hitung { background:#3c8dbc; color:#fff; border:none; padding:8px 22px; border-radius:4px; cursor:pointer; font-size:14px; margin-top:10px; }
.btn-hitung:hover { background:#2980b9; }
.info-readonly { background:#fffbe6; border:1px dashed #f0c040; border-radius:4px; padding:8px 12px; font-size:12px; color:#856404; margin-bottom:10px; }
</style>

<!-- Breadcrumb -->
<p>
    <a href="<?php echo site_url('pelunasan'); ?>" class="btn btn-sm btn-default"><i class="fa fa-arrow-left"></i> Kembali ke Pelunasan</a>
    <a href="<?php echo site_url('angsuran/index').'/'.$master_id; ?>" class="btn btn-sm btn-warning"><i class="fa fa-money"></i> Bayar Angsuran</a>
    <a href="<?php echo site_url('angsuran_lunas/index').'/'.$master_id; ?>" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Halaman Pelunasan</a>
</p>

<!-- INFO READ-ONLY -->
<div class="info-readonly">
    <i class="fa fa-lock"></i> <strong>Data pinjaman di bawah bersifat read-only.</strong> Anda tidak dapat menambah atau mengubah data pinjaman dari halaman ini.
</div>

<!-- Detail Anggota & Pinjaman (READ-ONLY) -->
<div class="kalkulator-box">
    <h4><i class="fa fa-user"></i> Detail Pinjaman — <code>TPJ<?php echo sprintf('%05d', $master_id); ?></code></h4>
    <table style="width:100%; font-size:13px;">
        <tr>
            <td style="width:10%; text-align:center; vertical-align:top;">
                <?php if($data_anggota->file_pic == ''): ?>
                    <img src="<?php echo base_url(); ?>assets/theme_admin/img/photo.jpg" width="72" height="96" alt="foto"/>
                <?php else: ?>
                    <img src="<?php echo base_url(); ?>uploads/anggota/<?php echo $data_anggota->file_pic; ?>" width="72" height="96" alt="foto"/>
                <?php endif; ?>
            </td>
            <td>
                <table style="width:100%;">
                    <tr><td colspan="3"><label class="text-green">Data Anggota</label></td></tr>
                    <tr><td>Nama</td><td>:</td><td><strong><?php echo $data_anggota->nama; ?></strong></td></tr>
                    <tr><td>ID</td><td>:</td><td><?php echo $data_anggota->identitas; ?></td></tr>
                    <tr><td>Dept</td><td>:</td><td><?php echo $data_anggota->departement; ?></td></tr>
                </table>
            </td>
            <td>
                <table style="width:100%;">
                    <tr><td colspan="3"><label class="text-green">Data Pinjaman</label></td></tr>
                    <tr><td>Pokok</td><td>:</td><td class="h_kanan">Rp <?php echo number_format($row_pinjam->jumlah); ?></td></tr>
                    <tr><td>Bunga</td><td>:</td><td><?php echo $row_pinjam->bunga; ?>%</td></tr>
                    <tr><td>Biaya Admin</td><td>:</td><td class="h_kanan">Rp <?php echo number_format($row_pinjam->biaya_adm); ?>/bln</td></tr>
                    <tr><td>Ags/Bulan</td><td>:</td><td class="h_kanan">Rp <?php echo number_format($row_pinjam->ags_per_bulan); ?></td></tr>
                </table>
            </td>
            <td>
                <table style="width:100%;">
                    <tr><td colspan="3"><label class="text-green">Progress</label></td></tr>
                    <tr><td>Lama</td><td>:</td><td><?php echo $lama_ags; ?> Bulan</td></tr>
                    <tr><td>Sudah Bayar</td><td>:</td><td><?php echo $ags_sudah; ?> Angsuran</td></tr>
                    <tr><td>Sisa</td><td>:</td><td><strong class="text-red"><?php echo $ags_sisa; ?> Angsuran</strong></td></tr>
                    <tr><td>Status</td><td>:</td><td><strong><?php echo $row_pinjam->lunas; ?></strong></td></tr>
                </table>
            </td>
        </tr>
    </table>
</div>

<!-- Ringkasan Pembayaran -->
<div class="summary-row">
    <div class="summary-card">
        <small>Total Tagihan</small>
        <strong>Rp <?php echo number_format($tagihan); ?></strong>
    </div>
    <div class="summary-card">
        <small>Sudah Dibayar</small>
        <strong>Rp <?php echo number_format($dibayar_num); ?></strong>
    </div>
    <div class="summary-card denda">
        <small><i class="fa fa-exclamation-triangle"></i> Denda Harus Dibayar</small>
        <strong id="tampil_denda_db">Rp <?php echo number_format($jml_denda); ?></strong>
        <small>Terakumulasi dari angsuran terlambat</small>
    </div>
    <div class="summary-card bayar">
        <small>Sisa Tagihan + Denda</small>
        <strong>Rp <?php echo number_format($total_bayar); ?></strong>
    </div>
</div>

<!-- Filter Lama Angsuran -->
<div class="kalkulator-box">
    <h4><i class="fa fa-filter"></i> Filter Tampilan Angsuran per Periode</h4>
    <div class="filter-periode">
        <label><input type="radio" name="filter_periode" value="harian"> Harian</label>
        <label><input type="radio" name="filter_periode" value="mingguan"> Mingguan</label>
        <label><input type="radio" name="filter_periode" value="bulanan" checked> Bulanan</label>
    </div>
    <div style="margin-top:10px; background:#f0f8ff; padding:10px; border-radius:4px;">
        <strong>Angsuran per <span id="label_periode">Bulan</span>:</strong>
        <span id="angsuran_per_periode" style="font-size:20px; color:#2980b9; font-weight:bold;">
            Rp <?php echo number_format($row_pinjam->ags_per_bulan); ?>
        </span>
        <small style="color:#888; display:block;">Dikonversi otomatis: Bulanan ÷ 4 = Mingguan &nbsp;|&nbsp; Bulanan ÷ 30 = Harian</small>
    </div>

    <!-- Tabel jadwal angsuran -->
    <div style="margin-top:12px; overflow-x:auto;">
        <strong>Jadwal Angsuran:</strong>
        <table class="angsuran-grid" id="tabel_jadwal" style="margin-top:6px; min-width:400px;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Periode</th>
                    <th>Jumlah Angsuran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="tbody_jadwal">
                <?php for($i=1; $i<=$lama_ags; $i++): ?>
                <tr>
                    <td style="text-align:center;"><?php echo $i; ?></td>
                    <td>Bulan ke-<?php echo $i; ?></td>
                    <td style="text-align:right;">Rp <?php echo number_format($row_pinjam->ags_per_bulan); ?></td>
                    <td style="text-align:center;">
                        <?php if($i <= $ags_sudah): ?>
                            <span style="color:green;"><i class="fa fa-check-circle"></i> Lunas</span>
                        <?php else: ?>
                            <span style="color:#e74c3c;"><i class="fa fa-clock-o"></i> Belum</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Kalkulator Pelunasan Dipercepat -->
<div class="kalkulator-box">
    <h4><i class="fa fa-calculator"></i> Simulasi Pelunasan Dipercepat</h4>
    <p style="color:#888; font-size:12px;">Atur parameter di bawah untuk menghitung simulasi pelunasan. Semua field bersifat fleksibel dan tidak mengubah data pinjaman asli.</p>
    <table style="width:100%; font-size:13px;">
        <tr style="height:36px;">
            <td style="width:160px;">Diskon Pelunasan (%)</td>
            <td>:</td>
            <td>
                <div class="input-flex">
                    <input type="number" id="diskon_persen" name="diskon_persen" value="0" min="0" max="100" step="0.5" style="width:90px;"/>
                    <span>% dari sisa angsuran</span>
                    <small style="color:#888;">(misal: 10 = diskon 10% dari sisa)</small>
                </div>
            </td>
        </tr>
        <tr style="height:36px;">
            <td>Diskon Biaya Admin (Rp)</td>
            <td>:</td>
            <td>
                <div class="input-flex">
                    <input type="text" id="diskon_biaya_adm" name="diskon_biaya_adm" value="0" style="width:130px;" placeholder="0"/>
                    <small style="color:#888;">(Rp langsung, misal: 50000)</small>
                </div>
            </td>
        </tr>
        <tr style="height:36px;">
            <td>Override Bunga (%)</td>
            <td>:</td>
            <td>
                <div class="input-flex">
                    <input type="number" id="bunga_override" value="" min="0" max="100" step="0.1" style="width:90px;" placeholder="<?php echo $row_pinjam->bunga; ?>"/>
                    <span>% (kosongkan = pakai bunga asli: <?php echo $row_pinjam->bunga; ?>%)</span>
                </div>
            </td>
        </tr>
        <tr style="height:36px;">
            <td>Biaya Denda per Terlambat (Rp)</td>
            <td>:</td>
            <td>
                <div class="input-flex">
                    <input type="text" id="denda_per_hari" value="<?php echo number_format($default_denda); ?>" style="width:130px;"/>
                    <small style="color:#888;">(default dari setting: Rp <?php echo number_format($default_denda); ?>)</small>
                </div>
            </td>
        </tr>
        <tr style="height:36px;">
            <td>Tanggal Pelunasan</td>
            <td>:</td>
            <td>
                <div class="input-group date dtpicker col-md-5" style="z-index:9999 !important; display:inline-flex;">
                    <input type="text" id="tgl_pelunasan_txt" style="width:155px; height:28px;" readonly placeholder="Pilih Tanggal"/>
                    <input type="hidden" id="tgl_pelunasan"/>
                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                </div>
            </td>
        </tr>
    </table>
    <button class="btn-hitung" onclick="hitungSimulasi()">
        <i class="fa fa-calculator"></i> Hitung Simulasi
    </button>
</div>

<!-- HASIL SIMULASI -->
<div class="kalkulator-box hasil-simulasi" id="hasil_simulasi">
    <h4><i class="fa fa-bar-chart"></i> Hasil Simulasi Pelunasan</h4>
    <div class="summary-row">
        <div class="summary-card">
            <small>Sisa Angsuran Normal</small>
            <strong id="res_sisa_angsuran">-</strong>
        </div>
        <div class="summary-card denda">
            <small>Total Denda</small>
            <strong id="res_total_denda">-</strong>
        </div>
        <div class="summary-card">
            <small>Sisa + Denda (Sebelum Diskon)</small>
            <strong id="res_sisa_plus_denda">-</strong>
        </div>
        <div class="summary-card untung">
            <small>Total Diskon / Potongan</small>
            <strong id="res_nilai_diskon">-</strong>
        </div>
        <div class="summary-card bayar">
            <small><strong>JUMLAH PELUNASAN</strong></small>
            <strong id="res_jumlah_pelunasan" style="font-size:22px; color:#c0392b;">-</strong>
        </div>
    </div>

    <div style="margin-top:12px; padding:14px; border-radius:6px; background:#f9f9f9; border:1px solid #ddd;">
        <strong>Selisih Pelunasan vs Bayar Normal:</strong><br/>
        <span style="font-size:16px;">
            <span id="badge_arah"></span>
            &nbsp; Rp <span id="res_selisih">-</span>
        </span>
        <p id="ket_selisih" style="color:#888; margin:6px 0 0; font-size:12px;"></p>
    </div>

    <div style="margin-top:12px; padding:10px; background:#fff8e1; border:1px solid #ffe082; border-radius:4px;">
        <strong>Info Angsuran per Periode (<span id="res_label_periode">Bulan</span>):</strong>
        Rp <span id="res_ags_per_periode">-</span>
        &nbsp;|&nbsp; Sisa: <span id="res_ags_sisa">-</span> angsuran tersisa
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $(".dtpicker").datetimepicker({
        language: 'id',
        weekStart: 1,
        autoclose: true,
        todayBtn: true,
        todayHighlight: true,
        pickerPosition: 'bottom-right',
        format: "dd MM yyyy",
        linkField: "tgl_pelunasan",
        linkFormat: "yyyy-mm-dd"
    });

    // Filter periode
    $('input[name=filter_periode]').on('change', function() {
        updatePeriode($(this).val());
    });
});

function updatePeriode(periode) {
    var ags_bulan = <?php echo $row_pinjam->ags_per_bulan; ?>;
    var val = ags_bulan;
    var label = 'Bulan';
    if(periode == 'harian') { val = Math.round(ags_bulan / 30); label = 'Hari'; }
    if(periode == 'mingguan') { val = Math.round(ags_bulan / 4); label = 'Minggu'; }
    $('#angsuran_per_periode').text('Rp ' + numberWithCommas(val));
    $('#label_periode').text(label);

    // Update tabel jadwal
    var lama = <?php echo $lama_ags; ?>;
    var ags_sudah = <?php echo $ags_sudah; ?>;
    var html = '';
    for(var i=1; i<=lama; i++) {
        var periode_label = (periode=='harian') ? 'Hari ke-'+i : (periode=='mingguan') ? 'Minggu ke-'+i : 'Bulan ke-'+i;
        var status = i <= ags_sudah 
            ? '<span style="color:green;"><i class="fa fa-check-circle"></i> Lunas</span>'
            : '<span style="color:#e74c3c;"><i class="fa fa-clock-o"></i> Belum</span>';
        html += '<tr><td style="text-align:center;">'+i+'</td><td>'+periode_label+'</td><td style="text-align:right;">Rp '+numberWithCommas(val)+'</td><td style="text-align:center;">'+status+'</td></tr>';
    }
    $('#tbody_jadwal').html(html);
}

function hitungSimulasi() {
    var periode = $('input[name=filter_periode]:checked').val() || 'bulanan';
    var diskon_biaya_adm_raw = $('#diskon_biaya_adm').val().replace(/\./g,'').replace(/,/g,'');
    var denda_raw = $('#denda_per_hari').val().replace(/\./g,'').replace(/,/g,'');

    $.ajax({
        type: 'POST',
        url: '<?php echo site_url('pelunasan_kalkulator/hitung_simulasi'); ?>',
        data: {
            pinjam_id: <?php echo $master_id; ?>,
            diskon_persen: $('#diskon_persen').val(),
            diskon_biaya_adm: diskon_biaya_adm_raw,
            bunga_override: $('#bunga_override').val(),
            denda_per_hari: denda_raw,
            filter_periode: periode,
            tgl_pelunasan: $('#tgl_pelunasan').val()
        },
        success: function(raw) {
            var r = eval('('+raw+')');
            if(!r.ok) { alert('Error: '+r.msg); return; }
            
            $('#res_sisa_angsuran').text('Rp ' + r.sisa_angsuran);
            $('#res_total_denda').text('Rp ' + r.total_denda);
            $('#res_sisa_plus_denda').text('Rp ' + r.sisa_plus_denda);
            $('#res_nilai_diskon').text('Rp ' + r.nilai_diskon);
            $('#res_jumlah_pelunasan').text('Rp ' + r.jumlah_pelunasan);
            $('#res_selisih').text(r.selisih_rp);
            $('#res_ags_per_periode').text(r.ags_per_periode);
            $('#res_ags_sisa').text(r.ags_sisa);
            $('#res_label_periode').text(r.label_periode);

            if(r.selisih_arah == 'untung') {
                $('#badge_arah').html('<span class="badge-untung"><i class="fa fa-smile-o"></i> Anggota Untung / Hemat</span>');
                $('#ket_selisih').text('Dengan pelunasan dipercepat + diskon, anggota hemat Rp '+r.selisih_rp+' dibanding bayar normal hingga selesai.');
            } else {
                $('#badge_arah').html('<span class="badge-lebih"><i class="fa fa-frown-o"></i> Lebih Bayar</span>');
                $('#ket_selisih').text('Jumlah pelunasan lebih besar dari sisa normal. Periksa kembali nilai diskon.');
            }

            $('.hasil-simulasi').fadeIn();
            $('html, body').animate({ scrollTop: $('#hasil_simulasi').offset().top - 60 }, 400);
        }
    });
}

function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
