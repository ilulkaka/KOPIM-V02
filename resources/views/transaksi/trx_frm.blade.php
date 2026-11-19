@extends('layouts.app')
@section('plugins.Datatables', true)
{{-- @extends('adminlte::page') --}}

@section('title', 'Transaksi')

@section('content_header')
    <h3>Transaksi Form</h3>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="card trx-card">
                <div class="card-header">
                    <h4><b><i class="fas fa-cart-plus"> Transaksi</i></b>
                    </h4>
                </div>
                <form id="frm_trx" autocomplete="off">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <input type="hidden" id="role" name="role" value="{{ Auth::user()->name }}">
                            <input type="hidden" id="role1" name="role1" value="{{ Auth::user()->role }}">

                            @if (Auth::user()->role == 'Administrator')
                                <div class="col col-md-6">
                                    <strong><i class="fas fa-caret-square-down"> Tgl Transaksi</i></strong>
                                    <input type="date" id="tgl_trx" name="tgl_trx" class="form-control rounded-0"
                                        required>
                                </div>
                            @endif
                        </div>
                        <p></p>
                        <!-- radio -->
                        <div class="card bg-light border-0 mb-3">
                            <div class="card-body py-3">

                                <label class="font-weight-bold">
                                    Status Anggota
                                </label>

                                <div class="row mt-2">

                                    <div class="col-md-6">
                                        <div class="custom-control custom-radio">

                                            <input class="custom-control-input" type="radio" name="r1" id="r_ang"
                                                value="Anggota" checked>

                                            <label class="custom-control-label" for="r_ang">

                                                Anggota

                                            </label>

                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="custom-control custom-radio">

                                            <input class="custom-control-input" type="radio" name="r1" id="r_non"
                                                value="Non Anggota">

                                            <label class="custom-control-label" for="r_non">

                                                Non Anggota

                                            </label>

                                        </div>
                                    </div>

                                </div>

                            </div>
                            <input type="hidden" name="fil" id="fil" value="">
                        </div>

                        <hr>
                        <input type="hidden" name="trx_kategori" id="trx_kategori">
                        <div class="row">
                            <div class="col col-md-12">
                                <label class="form-label-custom">
                                    <i class="fas fa-qrcode text-primary mr-2"></i>
                                    No Barcode
                                </label>
                                <input type="password" id="trx_no_barcode" name="trx_no_barcode"
                                    class="form-control rounded-0" placeholder="Masukkan No Barcode ." required>
                            </div>
                        </div>
                        <p></p>
                        <div class="row">
                            <div class="col col-md-12">
                                <strong disabled><i class="fas fa-quote-left"> Nama</i></strong>
                                <input type="text" id="trx_nama" name="trx_nama" class="form-control profile-field"
                                    style="font-size:24px;font-weight:700" readonly required>
                                <input type="hidden" name="trx_nik" id="trx_nik">
                            </div>
                        </div>
                        <p></p>
                        <div class="row">
                            <div class="col col-md-6">
                                <strong><i class="fas fa-dollar-sign"> Nominal</i></strong>
                                <input type="text" name="trx_nominal" id="trx_nominal"
                                    class="number-separator form-control nominal-box" placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="card-footer bg-white">

                        <button type="button" class="btn btn-outline-primary" id="btn_detail_trx">

                            <i class="fas fa-list"></i>
                            Detail Trx

                        </button>

                        <button type="button" class="btn btn-outline-info" id="btn_download_trx">

                            <i class="fas fa-download"></i>
                            Download

                        </button>

                        <div class="float-right">

                            <button type="button" class="btn btn-cancel" id="btn_cancel_trx">

                                <i class="fas fa-times"></i>
                                Cancel

                            </button>

                            <button type="submit" class="btn btn-save" id="btn_submit">

                                <i class="fas fa-save"></i>
                                Save

                            </button>

                        </div>

                    </div>
                    <br>
                </form>
            </div>
        </div>

        <div class="col-md-5">
            <div class="info-box info-modern">
                {{-- <span class="info-box-icon bg-gradient-primary">
                    <i class="fas fa-shopping-cart"></i>
                </span> --}}

                <div class="info-box-content">

                    <h6 class="font-weight-bold text-secondary mb-3">
                        <i class="fas fa-chart-pie text-primary"></i>
                        Transaksi Hari Ini
                    </h6>

                    <div class="d-flex justify-content-between">

                        <div class="summary-card bg-primary">
                            <span class="summary-label">Anggota</span>
                            <span class="summary-value" id="hasil_anggota">0</span>
                        </div>

                        <div class="summary-card bg-success">
                            <span class="summary-label">Umum</span>
                            <span class="summary-value" id="hasil_umum">0</span>
                        </div>

                        <div class="summary-card bg-danger">
                            <span class="summary-label">Total</span>
                            <span class="summary-value" id="hasil_total">0</span>
                        </div>

                    </div>

                </div>
                <!-- /.info-box-content d -->
            </div>
            {{-- <div class="info-box mb-3">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text"><u> Total Transaksi</u></span>
                    <span class="info-box-number"><b id="hasil_total">0</b>
                        <!-- /.info-box-content -->
                </div>

            </div> --}}
        </div>
    </div>

    <!-- Modal Detail Transaksi (DT) -->
    <div class="modal fade" id="modal_detail_trx" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-info">
                    <h5 class="modal-title" id="exampleModalLongTitle"><b><i class="fas fa-cart"> Detail
                                Transaksi</i></b> </h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-md-5">
                            <strong> From</strong>
                            <input type="date" class="form-control rounded-0" id="tgl_awal"
                                value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col col-md-5">
                            <strong> End</strong>
                            <input type="date" class="form-control rounded-0" id="tgl_akhir"
                                value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col col-md-2">
                            <strong> Refs</strong>
                            <button class="btn btn-primary rounded-pill col-md-12 " id="btn_reload"><i
                                    class="fa fa-sync"></i></button>
                        </div>
                    </div>
                    <br>

                    <div class="table-responsive">
                        <table id="tb_detail_trx"
                            class="table table-bordered table-stripped table-hover text-nowrap table-sm dataTable"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>Tanggal Trx</th>
                                    <th>No Barcode</th>
                                    <th>Nama</th>
                                    <th>Nominal</th>
                                    <th>Act</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="1" style="text-align:center; ">TOTAL</th>
                                    <th style="text-align:center; font-size: large;">TOTAL</th>
                                    <th style="text-align:center; font-size: large;"></th>
                                    <th style="text-align:center; font-size: large;"></th>
                                    <th style="text-align:center; font-size: large;"></th>
                                    <th style="text-align:center; font-size: large;"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn_close">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Download Transaksi (DoT) -->
    <div class="modal fade" id="modal_download_trx" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-secondary">
                    <h5 class="modal-title" id="exampleModalLongTitle"><b><i class="fas fa-cart"> Download
                                Transaksi</i></b> </h5>
                </div>
                {{-- <form> --}}
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-md-4">
                            <strong><i class="fas fa-caret-square-down"> Format</i></strong>
                            <select id="dot_format" name="dot_format" class="form-control rounded-0" required>
                                <option value="">Kategori ...</option>
                                <option value="Excel">Excel</option>
                                <option value="Pdf">Pdf</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col col-md-6">
                            <strong><i class="fas fa-date"> Beginning</i></strong>
                            <input type="date" id="tgl_awal1" name="tgl_awal1" class="form-control rounded-0"
                                required>
                        </div>

                        <div class="col col-md-6">
                            <strong><i class="fas fa-date"> Ending</i></strong>
                            <input type="date" id="tgl_akhir1" name="tgl_akhir1" class="form-control rounded-0"
                                required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btn_preview" name="btn_preview"
                        class="form-control col-md-3 rounded-pill">Preview</button>
                    <button type="submit" id="btn_download" name="btn_download"
                        class="form-control col-md-3 rounded-pill"> Download </button>
                    <button type="button" data-dismiss="modal" class="form-control col-md-3 rounded-pill">
                        Close
                    </button>
                </div>
                {{-- </form> --}}
            </div>
        </div>
    </div>

    <!-- Modal Edit Transaksi (ET) -->
    <div class="modal fade" id="modal_edit_trx" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-gradient-warning">
                    <h4 class="modal-title" id="exampleModalLongTitle"><b>Edit Transaksi</b> </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frm_edt_trx">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col col-md-6">
                                <strong><i class="fas fa-file-prescription"> Tgl Transaksi</i></strong>
                                <input type="hidden" name="et_id_anggota" id="et_id_anggota">
                                <input type="hidden" name="et_id" id="et_id">
                                <input type="hidden" id="role_edit" name="role_edit" value="{{ Auth::user()->role }}">
                                <input type="text" id="et_tgl" name="et_tgl" class="form-control rounded-0"
                                    disabled>
                                <p>
                                </p>
                                <strong padding-top="20%"><i class="fas fa-file-signature"> No Barcode</i>
                                </strong>
                                <input type="text" id="et_no" name="et_no"
                                    class="form-control rounded-0 col-md-12" disabled>
                            </div>
                            <div class="col col-md-6">
                                <strong><i class="fas fa-location-arrow"> Nama</i></strong>
                                <input type="text" id="et_nama" name="et_nama" class="form-control rounded-0"
                                    disabled>
                                <p></p>
                                <strong padding-top="20%"><i class="fas fa-file-signature"> Nominal</i>
                                </strong>
                                <input type="number" id="et_nominal" name="et_nominal"
                                    class="form-control rounded-0 col-md-12"
                                    style="font-size: 24px; color:red; font-weight:bold">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-flat" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-flat" id="btn_save_et">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Sending Mail (SM) -->
    <div class="modal fade" id="modal_sending_mail" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-info">
                    <h5 class="modal-title" id="exampleModalLongTitle"><b><i class="fa fa-qrcode"> Sending
                                Mail</i></b>
                    </h5>
                </div>
                <form id="frm_sm">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="m_tgl_awal" name="m_tgl_awal" class="form-control rounded-0">
                        <input type="hidden" id="m_tgl_akhir" name="m_tgl_akhir" class="form-control rounded-0">
                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <div class="col col-md-12">
                                    <h10>Send To :</h10>
                                </div>
                                <div class="form-group">
                                    <input type="mail" id="sm_to" name="sm_to" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <div class="col col-md-12">
                                    <h10>CC :</h10>
                                </div>
                                <div class="form-group">
                                    <input type="mail" id="sm_cc" name="sm_cc" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-flat" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-flat" id="btn_send">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- Push extra CSS --}}
{{-- @push('css')
    <link href="{{ asset('css/select2.css') }}" rel="stylesheet">
@endpush --}}
@push('css')
    <style>
        .trx-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .trx-card .card-header {
            background: linear-gradient(135deg, #0d6efd, #0099ff);
            color: white;
            border: none;
            padding: 15px 20px;
        }

        .trx-card .card-header h4 {
            margin: 0;
            font-weight: 600;
        }

        .form-label-custom {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
            display: block;
        }

        .form-control {
            border-radius: 10px !important;
            border: 1px solid #dee2e6;
        }

        .form-control:focus {
            box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .15);
            border-color: #0d6efd;
        }

        .card-body {
            padding: 25px;
        }

        .section-divider {
            margin: 20px 0;
            border-top: 1px solid #e9ecef;
        }

        .info-modern {
            border: none;
            border-radius: 15px;
            padding: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .info-modern .info-box-icon {
            border-radius: 12px;
        }

        .info-modern .info-box-number {
            font-size: 24px;
            font-weight: 700;
        }

        .btn {
            border-radius: 10px !important;
        }

        .btn-save {
            background: #198754;
            color: white;
            border: none;
        }

        .btn-save:hover {
            background: #157347;
        }

        .btn-cancel {
            background: #dc3545;
            color: white;
            border: none;
        }

        .nominal-box {
            font-size: 32px !important;
            font-weight: 700 !important;
            color: #0d6efd !important;
            text-align: right;
        }

        .profile-field {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
        }

        .modal-content {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead th {
            background: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }

        .summary-card {
            width: 32%;
            padding: 15px;
            border-radius: 15px;
            color: white;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .1);
        }

        .summary-label {
            display: block;
            font-size: 13px;
            opacity: .9;
        }

        .summary-value {
            display: block;
            font-size: 28px;
            font-weight: 700;
            margin-top: 5px;
        }
    </style>
@endpush

{{-- Push extra scripts --}}
@push('js')
    <script src="{{ asset('js/trx_frm.js') }}"></script>
    <script src="{{ asset('js/easy-number-separator.js') }}"></script>
@endpush
