@extends('layouts.app')
@section('plugins.Datatables', true)

@section('title', 'Master Item')

@section('content_header')
    <div>
        <h1 class="m-0">Master Item B2B</h1>
        <p class="kopim-subtitle mb-0">Kelola katalog barang, spesifikasi, satuan, dan harga B2B</p>
    </div>
@endsection

@section('content_body')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                    <h3 class="card-title"><i class="fas fa-boxes mr-2 text-teal"></i>List Master Item</h3>
                    <button type="button" class="btn btn-primary btn-sm mt-2 mt-sm-0" id="btn_tambah" name="btn_tambah">
                        <i class="fas fa-plus mr-1"></i> Tambah Master Item
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover text-nowrap table-sm w-100"
                            id="tb_master_item_b2b">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Item Cd</th>
                                    <th>Nama</th>
                                    <th>Spesifikasi</th>
                                    <th>Harga</th>
                                    <th>Uom</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Master PO (TMPO) -->
    <div class="modal fade" id="modal_tmpo" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Master Item
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_tmpo">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="role" name="role" value="{{ Auth::user()->role }}">
                        <div class="form-group">
                            <label class="form-label-strong" for="tmpo_itemCd">
                                <i class="fas fa-barcode"></i> Item Cd
                            </label>
                            <input type="text" id="tmpo_itemCd" name="tmpo_itemCd" style="text-transform: uppercase;"
                                class="form-control" placeholder="Masukkan kode barang" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="tmpo_nama">
                                <i class="fas fa-tag"></i> Nama Barang
                            </label>
                            <input type="text" name="tmpo_nama" id="tmpo_nama" class="form-control"
                                placeholder="Masukkan nama barang" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="tmpo_spesifikasi">
                                <i class="fas fa-info-circle"></i> Spesifikasi
                            </label>
                            <input type="text" id="tmpo_spesifikasi" name="tmpo_spesifikasi" class="form-control"
                                placeholder="Masukkan spesifikasi barang">
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-8 mb-0">
                                <label class="form-label-strong" for="tmpo_harga1">
                                    <i class="fas fa-money-bill-wave"></i> Harga
                                </label>
                                <input type="text" id="tmpo_harga1" name="tmpo_harga1"
                                    style="font-size: 1.05rem; color:#0f766e; font-weight:700"
                                    class="number-separator form-control" placeholder="0" required>
                                <input type="hidden" name="tmpo_harga" id="tmpo_harga">
                            </div>
                            <div class="form-group col-md-4 mb-0">
                                <label class="form-label-strong" for="tmpo_uom">
                                    <i class="fas fa-ruler"></i> Uom
                                </label>
                                <select name="tmpo_uom" id="tmpo_uom" class="form-control" required>
                                    <option value="">Pilih...</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Pack">Pack</option>
                                    <option value="Unit">Unit</option>
                                    <option value="Rim">Rim</option>
                                    <option value="Psg">Pasang</option>
                                    <option value="Set">Set</option>
                                    <option value="Kg">Kg</option>
                                    <option value="Btl">Btl</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_tp">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Master PO (EMPO) -->
    <div class="modal fade" id="modal_empo" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-edit mr-2"></i>Edit Master Item
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_empo">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="empo_id" name="empo_id">
                        <input type="hidden" id="role_edit" name="role" value="{{ Auth::user()->role }}">
                        <div class="form-group">
                            <label class="form-label-strong" for="empo_itemCd">
                                <i class="fas fa-barcode"></i> Item Cd
                            </label>
                            <input type="text" id="empo_itemCd" name="empo_itemCd" class="form-control" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="empo_nama">
                                <i class="fas fa-tag"></i> Nama Barang
                            </label>
                            <input type="text" id="empo_nama" name="empo_nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="empo_spesifikasi">
                                <i class="fas fa-info-circle"></i> Spesifikasi
                            </label>
                            <input type="text" id="empo_spesifikasi" name="empo_spesifikasi" class="form-control">
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-8 mb-0">
                                <label class="form-label-strong" for="empo_harga1">
                                    <i class="fas fa-money-bill-wave"></i> Harga
                                </label>
                                <input type="text" id="empo_harga1" name="empo_harga1"
                                    style="font-size: 1.05rem; color:#0f766e; font-weight:700"
                                    class="number-separator form-control" required>
                                <input type="hidden" id="empo_harga" name="empo_harga" required>
                            </div>
                            <div class="form-group col-md-4 mb-0">
                                <label class="form-label-strong" for="empo_satuan">
                                    <i class="fas fa-ruler"></i> Satuan
                                </label>
                                <select name="empo_satuan" id="empo_satuan" class="form-control" required>
                                    <option value="">Pilih...</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Pack">Pack</option>
                                    <option value="Unit">Unit</option>
                                    <option value="Rim">Rim</option>
                                    <option value="Psg">Pasang</option>
                                    <option value="Set">Set</option>
                                    <option value="Kg">Kg</option>
                                    <option value="Btl">Btl</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_ep">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('js/easy-number-separator.js') }}"></script>
    <script src="{{ asset('js/master_item.js') }}"></script>
@endpush
