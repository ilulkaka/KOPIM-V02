var list_anggota;

$(document).ready(function () {
    $("#pq_anggota").select2({
        width: "100%",
        dropdownParent: $("#modal_print_qr"),
    });

    getListAnggota();

    $("#tb_list_anggota").on("click", ".edtAnggota", function (e) {
        e.preventDefault();
        var data = list_anggota.row($(this).closest("tr")).data();
        if (!data) return;

        $("#ea_id_anggota").val(data.id_anggota);
        $("#ea_nama").val(data.nama);
        $("#ea_nik").val(data.nik);
        $("#ea_noktp").val(data.no_ktp);
        $("#ea_alamat").val(data.alamat);
        $("#ea_notelp").val(data.no_telp);
        $("#ea_status").val(data.status);
        $("#modal_edit_anggota").modal("show");
    });

    $("#frm_ea").on("submit", function (e) {
        e.preventDefault();
        var datas = $(this).serialize();
        var btn = $("#btn_save_ea");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/anggota/edt_anggota",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            type: "PATCH",
            dataType: "json",
            data: datas,
        })
            .done(function (resp) {
                if (resp.success) {
                    fireAlert("success", resp.message);
                    $("#modal_edit_anggota").modal("hide");
                    list_anggota.ajax.reload(null, false);
                } else {
                    infoFireAlert("error", resp.message);
                }
            })
            .fail(function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr));
            })
            .always(function () {
                btn.prop("disabled", false);
            });
    });

    $("#btn_tambah").on("click", function () {
        $("#frm_ta")[0].reset();
        $("#modal_tambah_anggota").modal("show");
    });

    $("#frm_ta").on("submit", function (e) {
        e.preventDefault();
        var datas = $(this).serialize();
        var btn = $("#btn_save_ta");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/anggota/add_anggota",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            type: "POST",
            dataType: "json",
            data: datas,
        })
            .done(function (resp) {
                if (resp.success) {
                    fireAlert("success", resp.message);
                    $("#modal_tambah_anggota").modal("hide");
                    list_anggota.ajax.reload(null, false);
                } else {
                    infoFireAlert("error", resp.message);
                }
            })
            .fail(function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr));
            })
            .always(function () {
                btn.prop("disabled", false);
            });
    });

    $("#btn_print").on("click", function () {
        $("#pq_anggota").val(null).trigger("change");
        $("#modal_print_qr").modal("show");
    });

    $("#frm_pq").on("submit", function (e) {
        var selected = $("#pq_anggota").val();
        if (!selected || selected.length === 0) {
            e.preventDefault();
            infoFireAlert("warning", "Pilih minimal satu anggota terlebih dahulu.");
        }
    });
});

function getListAnggota() {
    if ($.fn.DataTable.isDataTable("#tb_list_anggota")) {
        list_anggota.ajax.reload();
        return;
    }

    list_anggota = $("#tb_list_anggota").DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: APP_BACKEND + "api/anggota/list_anggota",
            type: "GET",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            dataType: "json",
            error: function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr, "Gagal memuat data anggota."));
            },
        },
        columnDefs: [
            {
                targets: [0],
                visible: false,
                searchable: false,
            },
            {
                targets: [7],
                render: function (data) {
                    if (data === "Aktif") {
                        return '<span class="badge badge-success">Aktif</span>';
                    }
                    return '<span class="badge badge-secondary">' + (data || "-") + "</span>";
                },
            },
            {
                targets: [8],
                data: null,
                className: "text-center",
                render: function () {
                    return '<button type="button" class="btn btn-xs btn-outline-primary edtAnggota"><i class="fas fa-edit mr-1"></i>Edit</button>';
                },
            },
        ],
        columns: [
            { data: "id_anggota", name: "id_anggota" },
            { data: "no_barcode", name: "no_barcode" },
            { data: "nik", name: "nik" },
            { data: "nama", name: "nama" },
            { data: "no_ktp", name: "no_ktp" },
            { data: "alamat", name: "alamat" },
            { data: "no_telp", name: "no_telp" },
            { data: "status", name: "status" },
        ],
    });
}
