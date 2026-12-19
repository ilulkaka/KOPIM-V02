@extends('layouts.app')
@section('plugins.Datatables', true)

@section('title', 'List Stock Barang')

@section('content_header')
    <div>
        <h1 class="m-0">Stock Barang</h1>
        <p class="kopim-subtitle mb-0">Laporan mutasi masuk, keluar, dan saldo stok barang</p>
    </div>
@endsection

@section('content_body')
    <div class="card card-primary card-outline">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
            <h3 class="card-title"><i class="fas fa-warehouse mr-2 text-teal"></i>List Stock Barang</h3>
            <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
                <label class="mb-0 small font-weight-bold text-muted" for="endDate">End Stock:</label>
                <input type="date" name="endDate" id="endDate" value="{{ date('Y-m-d') }}"
                    class="form-control form-control-sm" style="width: 165px;">
                <button type="button" class="btn btn-primary btn-sm" id="btn_reload" title="Muat Ulang">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover text-nowrap table-sm w-100"
                    id="tb_list_stock_barang">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Spesifikasi</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>Stock Qty</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Stock (TS) -->
    <div class="modal fade" id="modal_tambah_stock" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Stock
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_ts">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="role" name="role" value="{{ Auth::user()->role }}">
                        <div class="form-group">
                            <label class="form-label-strong" for="ts_tglmsk">
                                <i class="fas fa-calendar-alt"></i> Tanggal Masuk
                            </label>
                            <input type="date" name="ts_tglmsk" id="ts_tglmsk" class="form-control" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-8 mb-0">
                                <label class="form-label-strong" for="ts_kode1">
                                    <i class="fas fa-barcode"></i> Kode Barang
                                </label>
                                <input type="hidden" id="ts_kode" name="ts_kode" required>
                                <input type="text" id="ts_kode1" name="ts_kode1" class="form-control bg-light" disabled>
                            </div>
                            <div class="form-group col-md-4 mb-0">
                                <label class="form-label-strong" for="ts_qty">
                                    <i class="fas fa-sort-numeric-up"></i> Qty In
                                </label>
                                <input type="number" id="ts_qty" name="ts_qty" class="form-control" min="1"
                                    placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn_simpan_ts">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Kurang Stock (KS) -->
    <div class="modal fade" id="modal_kurang_stock" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-minus-circle mr-2"></i>Kurang Stock
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_ks">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="ks_stock" name="ks_stock">
                        <input type="hidden" id="role_ks" name="role" value="{{ Auth::user()->role }}">
                        <div class="form-group">
                            <label class="form-label-strong" for="ks_tglklr">
                                <i class="fas fa-calendar-alt"></i> Tanggal Keluar
                            </label>
                            <input type="date" name="ks_tglklr" id="ks_tglklr" class="form-control" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-8 mb-0">
                                <label class="form-label-strong" for="ks_kode1">
                                    <i class="fas fa-barcode"></i> Kode Barang
                                </label>
                                <input type="hidden" id="ks_kode" name="ks_kode" required>
                                <input type="text" id="ks_kode1" name="ks_kode1" class="form-control bg-light" disabled>
                            </div>
                            <div class="form-group col-md-4 mb-0">
                                <label class="form-label-strong" for="ks_qty">
                                    <i class="fas fa-sort-numeric-down"></i> Qty Out
                                </label>
                                <input type="number" id="ks_qty" name="ks_qty" class="form-control" min="1"
                                    placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-danger" id="btn_simpan_ks">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('js/list_stock_barang.js') }}"></script>
@endpush
