var list_add_po;

$(document).ready(function () {
    $("#tdpo_nopo").trigger("focus");
    getListAddPo();

    $("#tdpo_nopo").on("keypress", function (event) {
        var nopo = $("#tdpo_nopo").val().trim();
        if (event.key === "Enter") {
            event.preventDefault();
            if (!nopo) {
                infoFireAlert("warning", "Masukkan Nomor PO.");
                return false;
            }
            $("#tdpo_itemCd").trigger("focus");
            list_add_po.ajax.reload();
        }
    });

    $("#tdpo_nopo").on("blur", function () {
        if ($(this).val().trim()) {
            list_add_po.ajax.reload();
        }
    });

    $("#tdpo_itemCd").on("keypress", function (event) {
        var itemCd = $("#tdpo_itemCd").val().trim();
        if (event.key === "Enter") {
            event.preventDefault();
            if (!itemCd) {
                infoFireAlert("warning", "Masukkan Item Cd.");
                return false;
            }
            $.ajax({
                url: APP_BACKEND + "api/b2b/get_data_master_item/" + encodeURIComponent(itemCd),
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + key);
                },
                type: "GET",
                dataType: "json",
            })
                .done(function (resp) {
                    if (resp.success) {
                        $("#tdpo_nama").val(resp.datas.nama);
                        $("#tdpo_spesifikasi").val(resp.datas.spesifikasi);
                        $("#tdpo_satuan").val(resp.datas.satuan);
                        var harga = Number(resp.datas.harga).toLocaleString("en-US");
                        $("#tdpo_harga").val(harga);
                        $("#tdpo_qty").trigger("focus");
                    } else {
                        infoFireAlert("error", resp.message);
                        $("#tdpo_itemCd").trigger("focus");
                    }
                })
                .fail(function (xhr) {
                    infoFireAlert("error", extractErrorMessage(xhr, "Gagal mengambil data master item."));
                });
        }
    });

    $("#tdpo_qty").on("keypress", function (event) {
        var qty = $("#tdpo_qty").val();
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, "0");
        var mm = String(today.getMonth() + 1).padStart(2, "0");
        var yyyy = today.getFullYear();
        var sekarang = yyyy + "-" + mm + "-" + dd;

        if (event.key === "Enter") {
            event.preventDefault();
            if (!qty || Number(qty) <= 0) {
                infoFireAlert("warning", "Masukkan Qty yang valid.");
                return false;
            }
            $("#tdpo_nouki").val(sekarang).trigger("focus");
        }
    });

    $("#frm_tdpo").on("submit", function (e) {
        e.preventDefault();
        if (!$("#tdpo_nama").val()) {
            infoFireAlert("warning", "Tekan Enter pada kolom Item Cd untuk memuat data barang terlebih dahulu.");
            return false;
        }

        var datas = $(this).serialize();
        var btn = $("#btn_updPO");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/b2b/add_po",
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
                    list_add_po.ajax.reload(null, false);
                    onSubmit();
                    $("#tdpo_itemCd").trigger("focus");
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

function getListAddPo() {
    if ($.fn.DataTable.isDataTable("#tb_list_add_po")) {
        list_add_po.ajax.reload();
        return;
    }

    list_add_po = $("#tb_list_add_po").DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: APP_BACKEND + "api/b2b/list_add_po",
            type: "GET",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            data: function (d) {
                d.no_po = $("#tdpo_nopo").val();
            },
            dataType: "json",
            error: function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr, "Gagal memuat daftar PO."));
            },
        },
        columnDefs: [
            {
                targets: [0],
                visible: false,
                searchable: false,
            },
            {
                targets: [8],
                data: null,
                className: "text-center",
                render: function (data) {
                    var status = data.status_po || "Open";
                    var cls = status === "Closed" ? "badge-success" : "badge-warning";
                    return '<span class="badge ' + cls + '">' + status + "</span>";
                },
            },
        ],
        columns: [
            { data: "id_po", name: "id_po" },
            { data: "nomor_po", name: "nomor_po" },
            { data: "item_cd", name: "item_cd" },
            { data: "nama", name: "nama" },
            { data: "spesifikasi", name: "spesifikasi" },
            { data: "qty", name: "qty", className: "text-right" },
            { data: "satuan", name: "satuan" },
            {
                data: "harga",
                name: "harga",
                className: "text-right",
                render: function (data) {
                    return formatRupiah(data);
                },
            },
        ],
    });
}

function onSubmit() {
    $("#tdpo_itemCd").val("");
    $("#tdpo_nama").val("");
    $("#tdpo_spesifikasi").val("");
    $("#tdpo_qty").val("");
    $("#tdpo_satuan").val("");
    $("#tdpo_harga").val("");
    $("#tdpo_nouki").val("");
}
