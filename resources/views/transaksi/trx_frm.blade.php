@extends('layouts.app')
@section('plugins.Datatables', true)

@section('title', 'Transaksi')

@section('content_header')
    <div>
        <h1 class="m-0">Form Transaksi</h1>
        <p class="kopim-subtitle mb-0">Scan QR anggota untuk mencatat transaksi belanja harian</p>
    </div>
@endsection

@section('content_body')
    <div class="row">
        <div class="col-lg-7">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cash-register mr-2"></i>Input Transaksi Belanja</h3>
                </div>
                <form id="frm_trx" autocomplete="off">
                    @csrf
                    <div class="card-body">
                        <input type="hidden" id="role" name="role" value="{{ Auth::user()->name }}">
                        <input type="hidden" id="role1" name="role1" value="{{ Auth::user()->role }}">
                        <input type="hidden" name="fil" id="fil" value="">
                        <input type="hidden" name="trx_kategori" id="trx_kategori" value="Anggota">

                        @if (Auth::user()->role == 'Administrator')
                            <div class="form-group">
                                <label class="form-label-strong" for="tgl_trx">
                                    <i class="fas fa-calendar-day"></i> Tgl Transaksi
                                </label>
                                <input type="date" id="tgl_trx" name="tgl_trx" class="form-control"
                                    style="max-width: 240px;" value="{{ date('Y-m-d') }}" required>
                            </div>
                        @endif

                        <div class="form-group">
                            <span class="form-label-strong">
                                <i class="fas fa-user-tag"></i> Kategori Transaksi
                            </span>
                            <div class="d-flex align-items-center gap-3 mt-1">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" name="r1" id="r_ang"
                                        value="Anggota" checked>
                                    <label class="custom-control-label font-weight-semibold" for="r_ang">Anggota</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" name="r1" id="r_non"
                                        value="Non Anggota">
                                    <label class="custom-control-label font-weight-semibold" for="r_non">Non Anggota (Umum)</label>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group">
                            <label class="form-label-strong" for="trx_no_barcode">
                                <i class="fas fa-qrcode"></i> No Barcode
                            </label>
                            <input type="password" id="trx_no_barcode" name="trx_no_barcode" class="form-control"
                                placeholder="Scan QR / masukkan barcode lalu Enter" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label-strong" for="trx_nama">
                                <i class="fas fa-user"></i> Nama
                            </label>
                            <input type="text" id="trx_nama" name="trx_nama" class="form-control bg-light"
                                style="font-size: 1.35rem; font-weight:700; color:#0f172a;"
                                placeholder="Nama anggota akan muncul otomatis" required readonly>
                            <input type="hidden" name="trx_nik" id="trx_nik">
                        </div>

                        <div class="form-group mb-0">
                            <label class="form-label-strong" for="trx_nominal">
                                <i class="fas fa-money-bill-wave"></i> Nominal (Rp)
                            </label>
                            <input type="text" name="trx_nominal" id="trx_nominal"
                                class="number-separator form-control form-control-lg"
                                placeholder="0"
                                style="font-size: 1.85rem; color:#0f766e; font-weight:700; max-width: 340px;" required>
                        </div>
                    </div>

                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn_detail_trx">
                                <i class="fas fa-list mr-1"></i> Detail Trx
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_download_trx">
                                <i class="fas fa-file-excel mr-1"></i> Download Trx
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-secondary" id="btn_cancel_trx">
                                <i class="fas fa-times mr-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-success px-4" id="btn_submit">
                                <i class="fas fa-save mr-1"></i> Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="kopim-stat-card mb-3">
                <div class="kopim-stat-icon" style="background:#ccfbf1; color:#0f766e;">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="w-100">
                    <div class="kopim-stat-label mb-2">Transaksi Hari Ini</div>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted d-block">Anggota</small>
                            <strong id="hasil_anggota" style="font-size:1.1rem; color:#0f766e;">Rp 0</strong>
                        </div>
                        <div class="col-6 border-left">
                            <small class="text-muted d-block">Umum</small>
                            <strong id="hasil_umum" style="font-size:1.1rem; color:#0369a1;">Rp 0</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kopim-hero mb-3" style="padding:1.35rem 1.5rem;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:0.78rem; text-transform:uppercase; letter-spacing:0.06em; opacity:0.85;">
                            Total Transaksi Hari Ini
                        </div>
                        <div id="hasil_total" style="font-size:1.85rem; font-weight:800; line-height:1.25;">
                            Rp 0
                        </div>
                    </div>
                    <i class="fas fa-wallet fa-2x" style="opacity:0.45;"></i>
                </div>
            </div>

            <div class="card">
                <div class="card-body py-3">
                    <div class="d-flex align-items-start gap-2">
                        <i class="fas fa-info-circle text-info mt-1"></i>
                        <div class="small text-muted">
                            <strong>Tips:</strong> Scan barcode QR anggota lalu tekan <strong>Enter</strong> untuk menampilkan
                            nama secara otomatis. Setelah mengisi nominal, klik <strong>Simpan</strong> dan konfirmasi.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Transaksi (DT) -->
    <div class="modal fade" id="modal_detail_trx" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-receipt mr-2"></i>Detail Transaksi
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-row align-items-end mb-3">
                        <div class="form-group col-md-5 mb-2 mb-md-0">
                            <label class="form-label-strong" for="tgl_awal">Dari Tanggal</label>
                            <input type="date" class="form-control" id="tgl_awal" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="form-group col-md-5 mb-2 mb-md-0">
                            <label class="form-label-strong" for="tgl_akhir">Sampai Tanggal</label>
                            <input type="date" class="form-control" id="tgl_akhir" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="form-group col-md-2 mb-0">
                            <button type="button" class="btn btn-primary btn-block" id="btn_reload" title="Refresh">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tb_detail_trx"
                            class="table table-bordered table-striped table-hover text-nowrap table-sm w-100">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tanggal Trx</th>
                                    <th>No Barcode</th>
                                    <th>Nama</th>
                                    <th>Nominal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th colspan="3" class="text-right font-weight-bold">TOTAL HALAMAN INI</th>
                                    <th class="text-right font-weight-bold">0</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btn_close">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Download Transaksi (DoT) -->
    <div class="modal fade" id="modal_download_trx" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-secondary">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-file-excel mr-2"></i>Download Rekap Transaksi
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label-strong" for="dot_format">Format Laporan</label>
                        <select id="dot_format" name="dot_format" class="form-control" required>
                            <option value="Excel">Excel (.xlsx)</option>
                            <option value="Pdf" disabled>PDF (Segera Hadir)</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6 mb-0">
                            <label class="form-label-strong" for="tgl_awal1">Dari Tanggal</label>
                            <input type="date" id="tgl_awal1" name="tgl_awal1" class="form-control"
                                value="{{ date('Y-m-01') }}" required>
                        </div>
                        <div class="form-group col-md-6 mb-0">
                            <label class="form-label-strong" for="tgl_akhir1">Sampai Tanggal</label>
                            <input type="date" id="tgl_akhir1" name="tgl_akhir1" class="form-control"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-secondary">Tutup</button>
                    <button type="button" id="btn_download" name="btn_download" class="btn btn-success">
                        <i class="fas fa-download mr-1"></i> Download
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Transaksi (ET) -->
    <div class="modal fade" id="modal_edit_trx" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-edit mr-2"></i>Edit Transaksi
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_edt_trx">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="et_id_anggota" id="et_id_anggota">
                        <input type="hidden" name="et_id" id="et_id">
                        <input type="hidden" id="role_edit" name="role_edit" value="{{ Auth::user()->role }}">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="form-label-strong" for="et_tgl">Tgl Transaksi</label>
                                <input type="text" id="et_tgl" name="et_tgl" class="form-control bg-light" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-label-strong" for="et_no">No Barcode</label>
                                <input type="text" id="et_no" name="et_no" class="form-control bg-light" disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="et_nama">Nama</label>
                            <input type="text" id="et_nama" name="et_nama" class="form-control bg-light" disabled>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label-strong" for="et_nominal">Nominal Baru (Rp)</label>
                            <input type="number" id="et_nominal" name="et_nominal" class="form-control" min="1"
                                style="font-size: 1.45rem; color:#dc2626; font-weight:700" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_et">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Sending Mail (SM) -->
    <div class="modal fade" id="modal_sending_mail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-envelope mr-2"></i>Kirim Rekap via Email
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_sm">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="m_tgl_awal" name="m_tgl_awal">
                        <input type="hidden" id="m_tgl_akhir" name="m_tgl_akhir">
                        <div class="form-group">
                            <label class="form-label-strong" for="sm_to">Send To</label>
                            <input type="email" id="sm_to" name="sm_to" class="form-control"
                                placeholder="penerima@perusahaan.com" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label-strong" for="sm_cc">CC (Opsional)</label>
                            <input type="email" id="sm_cc" name="sm_cc" class="form-control"
                                placeholder="cc@perusahaan.com">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Lewati</button>
                        <button type="submit" class="btn btn-primary" id="btn_send">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Email
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('js/easy-number-separator.js') }}"></script>
    <script src="{{ asset('js/trx_frm.js') }}"></script>
@endpush
