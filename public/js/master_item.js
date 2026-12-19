var list_master_item_b2b;

$(document).ready(function () {
    easyNumberSeparator({
        selector: ".number-separator",
        separator: ",",
    });

    $("#tmpo_harga1").on("input", function () {
        $("#tmpo_harga").val(this.value.replace(/,/g, ""));
    });

    $("#empo_harga1").on("input", function () {
        $("#empo_harga").val(this.value.replace(/,/g, ""));
    });

    getListMasterItemB2b();

    $("#btn_tambah").on("click", function () {
        $("#frm_tmpo")[0].reset();
        $("#tmpo_harga").val("");
        $("#modal_tmpo").modal("show");
        setTimeout(function () {
            $("#tmpo_itemCd").trigger("focus");
        }, 200);
    });

    $("#frm_tmpo").on("submit", function (e) {
        e.preventDefault();
        $("#tmpo_harga").val($("#tmpo_harga1").val().replace(/,/g, ""));
        var datas = $(this).serialize();
        var btn = $("#btn_save_tp");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/b2b/add_master_item",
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
                    $("#modal_tmpo").modal("hide");
                    list_master_item_b2b.ajax.reload(null, false);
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

    $("#tb_master_item_b2b").on("click", ".edtMasterItem", function (e) {
        e.preventDefault();
        var data = list_master_item_b2b.row($(this).closest("tr")).data();
        if (!data) return;

        var rawHarga = parseInt(data.harga, 10) || 0;
        $("#empo_id").val(data.id_master_po);
        $("#empo_itemCd").val(data.item_cd);
        $("#empo_nama").val(data.nama);
        $("#empo_spesifikasi").val(data.spesifikasi);
        $("#empo_satuan").val(data.satuan);
        $("#empo_harga").val(rawHarga);
        $("#empo_harga1").val(rawHarga.toLocaleString("en-US"));
        $("#modal_empo").modal("show");
    });

    $("#frm_empo").on("submit", function (e) {
        e.preventDefault();
        $("#empo_harga").val($("#empo_harga1").val().replace(/,/g, ""));
        var datas = $(this).serialize();
        var btn = $("#btn_save_ep");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/b2b/edt_master_item",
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
                    $("#modal_empo").modal("hide");
                    list_master_item_b2b.ajax.reload(null, false);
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
});

function getListMasterItemB2b() {
    if ($.fn.DataTable.isDataTable("#tb_master_item_b2b")) {
        list_master_item_b2b.ajax.reload();
        return;
    }

    list_master_item_b2b = $("#tb_master_item_b2b").DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: APP_BACKEND + "api/b2b/list_master_item",
            type: "GET",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            dataType: "json",
            error: function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr, "Gagal memuat master item."));
            },
        },
        columnDefs: [
            {
                targets: [0],
                visible: false,
                searchable: false,
            },
            {
                targets: [6],
                data: null,
                className: "text-center",
                render: function () {
                    return '<button type="button" class="btn btn-xs btn-outline-primary edtMasterItem"><i class="fas fa-edit mr-1"></i>Edit</button>';
                },
            },
        ],
        columns: [
            { data: "id_master_po", name: "id_master_po" },
            { data: "item_cd", name: "item_cd" },
            { data: "nama", name: "nama" },
            { data: "spesifikasi", name: "spesifikasi" },
            {
                data: "harga",
                name: "harga",
                className: "text-right",
                render: function (data) {
                    return formatRupiah(data);
                },
            },
            { data: "satuan", name: "satuan" },
        ],
    });
}
