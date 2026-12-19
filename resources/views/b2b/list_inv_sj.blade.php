@extends('layouts.app')
@section('plugins.Datatables', true)

@section('title', 'Invoice & Surat Jalan')

@section('content_header')
    <div>
        <h1 class="m-0">Invoice &amp; Surat Jalan</h1>
        <p class="kopim-subtitle mb-0">Daftar nomor dokumen pengiriman B2B yang siap dicetak ulang</p>
    </div>
@endsection

@section('content_body')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-pdf mr-2 text-danger"></i>List No Dokumen</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover text-nowrap table-sm w-100"
                            id="tb_list_inv_sj">
                            <thead>
                                <tr>
                                    <th>Tanggal Kirim</th>
                                    <th>No Dokumen</th>
                                    <th>Cetak Dokumen</th>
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
    <script src="{{ asset('js/list_inv_sj.js') }}"></script>
@endpush
