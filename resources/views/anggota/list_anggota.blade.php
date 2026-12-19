@extends('layouts.app')
@section('plugins.Datatables', true)
@section('plugins.Select2', true)

@section('title', 'List Anggota')

@section('content_header')
    <div>
        <h1 class="m-0">List Anggota</h1>
        <p class="kopim-subtitle mb-0">Kelola data keanggotaan koperasi dan cetak kartu QR</p>
    </div>
@endsection

@section('content_body')
    @if (Session::has('alert'))
        <div class="alert alert-warning alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ Session::get('alert') }}
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
            <h3 class="card-title"><i class="fas fa-users mr-2 text-teal"></i>Daftar Anggota</h3>
            <div class="d-flex gap-2 mt-2 mt-sm-0">
                <button type="button" class="btn btn-primary btn-sm" id="btn_tambah" name="btn_tambah">
                    <i class="fas fa-user-plus mr-1"></i> Tambah Anggota
                </button>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btn_print" name="btn_print">
                    <i class="fas fa-qrcode mr-1"></i> Print QR
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover text-nowrap table-sm w-100"
                    id="tb_list_anggota">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>No Barcode</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>No KTP</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Anggota (TA) -->
    <div class="modal fade" id="modal_tambah_anggota" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Anggota
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_ta">
                    @csrf
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="form-label-strong" for="ta_nik">
                                    <i class="fas fa-id-badge"></i> NIK
                                </label>
                                <input type="text" id="ta_nik" name="ta_nik" class="form-control"
                                    placeholder="NIK Perusahaan" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-label-strong" for="ta_noktp">
                                    <i class="fas fa-id-card"></i> No KTP
                                </label>
                                <input type="text" id="ta_noktp" name="ta_noktp" class="form-control"
                                    placeholder="Masukkan Nomor KTP" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="ta_nama">
                                <i class="fas fa-user"></i> Nama Lengkap
                            </label>
                            <input type="text" id="ta_nama" name="ta_nama" class="form-control"
                                placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="ta_alamat">
                                <i class="fas fa-map-marker-alt"></i> Alamat
                            </label>
                            <textarea name="ta_alamat" id="ta_alamat" class="form-control" rows="2"
                                placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label-strong" for="ta_notelp">
                                <i class="fas fa-phone"></i> No Telp
                            </label>
                            <input type="tel" id="ta_notelp" name="ta_notelp" class="form-control"
                                placeholder="0812-3456-7890" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_ta">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Anggota (EA) -->
    <div class="modal fade" id="modal_edit_anggota" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-user-edit mr-2"></i>Edit Data Anggota
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_ea">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="ea_id_anggota" name="ea_id_anggota">
                        <input type="hidden" id="role" name="role" value="{{ Auth::user()->role }}">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="form-label-strong" for="ea_nik">
                                    <i class="fas fa-id-badge"></i> NIK
                                </label>
                                <input type="text" id="ea_nik" name="ea_nik" class="form-control"
                                    placeholder="NIK Perusahaan" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-label-strong" for="ea_noktp">
                                    <i class="fas fa-id-card"></i> No KTP
                                </label>
                                <input type="text" id="ea_noktp" name="ea_noktp" class="form-control"
                                    placeholder="Masukkan Nomor KTP" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="ea_nama">
                                <i class="fas fa-user"></i> Nama Lengkap
                            </label>
                            <input type="text" id="ea_nama" name="ea_nama" class="form-control"
                                placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label-strong" for="ea_alamat">
                                <i class="fas fa-map-marker-alt"></i> Alamat
                            </label>
                            <textarea name="ea_alamat" id="ea_alamat" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6 mb-0">
                                <label class="form-label-strong" for="ea_notelp">
                                    <i class="fas fa-phone"></i> No Telp
                                </label>
                                <input type="tel" id="ea_notelp" name="ea_notelp" class="form-control"
                                    placeholder="0812-3456-7890" required>
                            </div>
                            <div class="form-group col-md-6 mb-0">
                                <label class="form-label-strong" for="ea_status">
                                    <i class="fas fa-toggle-on"></i> Status
                                </label>
                                <select name="ea_status" id="ea_status" class="form-control" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Off">Off</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_ea">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Print QR (PQ) -->
    <div class="modal fade" id="modal_print_qr" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-qrcode mr-2"></i>Cetak QR Anggota
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_pq" method="post" action="{{ url('anggota/frm_print_qr') }}" target="_blank">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-0">
                            <label class="form-label-strong" for="pq_anggota">
                                <i class="fas fa-users"></i> Pilih Anggota (bisa lebih dari satu)
                            </label>
                            <select class="form-control select2" multiple data-placeholder="Pilih anggota atau Semua..."
                                style="width: 100%;" name="pq_anggota[]" id="pq_anggota" required>
                                <option value="All">-- Semua Anggota Aktif --</option>
                                @foreach ($anggota as $agg)
                                    <option value="{{ $agg->id_anggota }}">{{ $agg->nama }} ({{ $agg->no_barcode }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-2">
                                Pilih <strong>Semua Anggota Aktif</strong> untuk mencetak seluruh QR anggota sekaligus.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_tp">
                            <i class="fas fa-print mr-1"></i> Print
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link href="{{ asset('css/select2.css') }}" rel="stylesheet">
@endpush

@push('js')
    <script src="{{ asset('js/list_anggota.js') }}"></script>
@endpush
