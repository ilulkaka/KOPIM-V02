@extends('layouts.app')
@section('plugins.Datatables', true)

@section('title', 'Purchase Order')

@section('content_header')
    <div>
        <h1 class="m-0">Purchase Order</h1>
        <p class="kopim-subtitle mb-0">Input item pesanan B2B berdasarkan nomor PO</p>
    </div>
@endsection

@section('content_body')
    <div class="row">
        <div class="col-lg-4">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cart-plus mr-2"></i>Form Input PO</h3>
                </div>
                <form id="frm_tdpo">
                    @csrf
                    <div class="card-body">
                        <input type="hidden" id="role" name="role" value="{{ Auth::user()->name }}">
                        <input type="hidden" id="role1" name="role1" value="{{ Auth::user()->role }}">

                        <div class="form-group">
                            <label class="form-label-strong" for="tdpo_nopo">
                                <i class="fas fa-hashtag"></i> Nomor PO
                            </label>
                            <input type="text" id="tdpo_nopo" name="tdpo_nopo" class="form-control"
                                placeholder="Masukkan Nomor PO lalu Enter" required>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label class="form-label-strong" for="tdpo_itemCd">
                                <i class="fas fa-barcode"></i> Item Cd
                            </label>
                            <input type="text" id="tdpo_itemCd" name="tdpo_itemCd" class="form-control"
                                style="text-transform: uppercase;" placeholder="Kode barang lalu Enter" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="tdpo_nama">
                                <i class="fas fa-tag"></i> Nama Barang
                            </label>
                            <input type="text" id="tdpo_nama" name="tdpo_nama" class="form-control bg-light" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="tdpo_spesifikasi">
                                <i class="fas fa-info-circle"></i> Spesifikasi
                            </label>
                            <input type="text" id="tdpo_spesifikasi" name="tdpo_spesifikasi"
                                class="form-control bg-light" readonly>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-4 mb-0">
                                <label class="form-label-strong" for="tdpo_qty">
                                    <i class="fas fa-sort-numeric-up"></i> Qty
                                </label>
                                <input type="number" id="tdpo_qty" name="tdpo_qty" class="form-control" min="1"
                                    required>
                                <input type="hidden" name="tdpo_satuan" id="tdpo_satuan">
                            </div>
                            <div class="form-group col-8 mb-0">
                                <label class="form-label-strong" for="tdpo_harga">
                                    <i class="fas fa-money-bill-wave"></i> Harga
                                </label>
                                <input type="text" id="tdpo_harga" name="tdpo_harga" class="form-control bg-light"
                                    readonly>
                            </div>
                        </div>
                        <div class="form-group mt-3 mb-0">
                            <label class="form-label-strong" for="tdpo_nouki">
                                <i class="fas fa-calendar-day"></i> Nouki (Tanggal Target)
                            </label>
                            <input type="date" id="tdpo_nouki" name="tdpo_nouki" class="form-control" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" id="btn_updPO" class="btn btn-primary btn-block">
                            <i class="fas fa-plus mr-1"></i> Simpan Item PO
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-2 text-teal"></i>Daftar Item pada PO</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover text-nowrap table-sm w-100"
                            id="tb_list_add_po">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>PO No</th>
                                    <th>Item Cd</th>
                                    <th>Nama</th>
                                    <th>Spesifikasi</th>
                                    <th>Qty</th>
                                    <th>Satuan</th>
                                    <th>Harga</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('js/purchase_order.js') }}"></script>
@endpush
