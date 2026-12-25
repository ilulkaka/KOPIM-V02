@extends('layouts.app')
@section('plugins.Datatables', true)
@section('plugins.Select2', true)

@section('title', 'Delivery List / PO Open')

@section('content_header')
    <div>
        <h1 class="m-0">PO Open &amp; Delivery List</h1>
        <p class="kopim-subtitle mb-0">Kelola pengiriman PO, cetak Invoice &amp; Surat Jalan, serta kirim notifikasi Telegram</p>
    </div>
@endsection

@section('content_body')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-truck-loading mr-2 text-teal"></i>List Purchase Order</h3>
                </div>

                <div class="card-body border-bottom bg-light">
                    <div class="row align-items-end">
                        <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                            <label class="form-label-strong mb-1" for="l_noDok">
                                <i class="fas fa-file-alt"></i> Nomor Dokumen
                            </label>
                            <input type="text" name="l_noDok" id="l_noDok" class="form-control"
                                placeholder="Klik Ambil Nomor">
                            <input type="hidden" id="l_getNoDok" name="l_getNoDok">
                            <small id="lastNumber" class="text-muted d-block mt-1">No terakhir: -</small>
                        </div>

                        <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                            <button type="button" class="btn btn-primary btn-block" id="btn_ambilNomor">
                                <i class="fas fa-hashtag mr-1"></i> Ambil Nomor
                            </button>
                        </div>

                        <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                            <button type="button" class="btn btn-danger btn-block" id="btn_cetak">
                                <i class="fas fa-print mr-1"></i> Cetak Dokumen
                            </button>
                        </div>

                        <div class="col-md-1 d-none d-md-flex justify-content-center align-items-center">
                            <div class="vertical-divider"></div>
                        </div>

                        <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                            <label class="form-label-strong mb-1" for="l_statusPO">
                                <i class="fas fa-filter"></i> Status PO
                            </label>
                            <select name="l_statusPO" id="l_statusPO" class="form-control">
                                <option value="Open">Open</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label class="form-label-strong mb-1" for="l_tgl">
                                <i class="fas fa-calendar"></i> Filter Tanggal
                            </label>
                            <div class="input-group">
                                <input type="date" name="l_tgl" id="l_tgl" class="form-control">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-primary" id="btn_reload" title="Muat Ulang">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                        <small class="text-muted">
                            <i class="fas fa-info-circle mr-1 text-danger"></i>
                            Proses kirim hanya dapat dilakukan jika <strong>Stock &gt; 0</strong> dan <strong>Plan Qty tidak melebihi Stock</strong>.
                        </small>
                        <div class="small text-muted">
                            <span class="badge badge-danger mr-1">0</span> Stock habis
                            <span class="badge badge-warning ml-2 mr-1">&lt; Plan</span> Plan Qty &gt; Stock
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover text-nowrap table-sm w-100"
                            id="tb_list_po_open">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th class="text-center"><input type="checkbox" id="selectAll"></th>
                                    <th>PO No</th>
                                    <th>Item Cd</th>
                                    <th>Nama</th>
                                    <th>Spesifikasi</th>
                                    <th>Qty In</th>
                                    <th>Qty Out</th>
                                    <th>Plan Qty</th>
                                    <th>Stock</th>
                                    <th>Satuan</th>
                                    <th>Harga</th>
                                    <th>Total</th>
                                    <th>Nouki</th>
                                    <th>Status Send</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

                <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" class="btn btn-primary" id="btn_proKirim" name="btn_proKirim">
                            <i class="fas fa-paper-plane mr-1"></i> Proses Kirim
                        </button>
                        <small id="proKirimHint" class="text-danger font-weight-bold d-none"></small>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 ml-auto">
                        <select class="form-control select2" name="select_chat_id" id="select_chat_id"
                            style="width: 220px;">
                            <option value="">Pilih Penerima Telegram...</option>
                            @foreach ($chat_id as $c)
                                <option value="{{ $c->chat_id }}">{{ $c->nama }}</option>
                            @endforeach
                        </select>

                        <button type="button" class="btn btn-info" id="btn_send_telegram" name="btn_send_telegram">
                            <i class="fab fa-telegram-plane mr-1"></i> Send Telegram
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link href="{{ asset('css/select2.css') }}" rel="stylesheet">
    <style>
        #tb_list_po_open tbody tr.row-stock-kosong td {
            background-color: rgba(220, 53, 69, 0.05);
        }
        #tb_list_po_open tbody tr.selected-row td {
            background-color: #dbeafe !important;
        }
    </style>
@endpush

@push('js')
    <script src="{{ asset('js/po_open.js') }}?v={{ filemtime(public_path('js/po_open.js')) }}"></script>
@endpush
