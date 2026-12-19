var list_stock_barang;

$(document).ready(function () {
    getListStockBarang();

    $("#endDate").on("change", function () {
        list_stock_barang.ajax.reload();
    });

    $("#btn_reload").on("click", function () {
        list_stock_barang.ajax.reload();
    });

    $("#tb_list_stock_barang").on("click", ".ts_tambah", function (e) {
        e.preventDefault();
        var data = list_stock_barang.row($(this).closest("tr")).data();
        if (!data) return;

        $("#ts_kode").val(data.item_cd);
        $("#ts_kode1").val(data.item_cd);
        get_ts();
        $("#modal_tambah_stock").modal("show");
    });

    $("#frm_ts").on("submit", function (e) {
        e.preventDefault();
        var datas = $(this).serialize();
        var btn = $("#btn_simpan_ts");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/report/add_stock_barang",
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
                    $("#modal_tambah_stock").modal("hide");
                    list_stock_barang.ajax.reload(null, false);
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

    $("#tb_list_stock_barang").on("click", ".ts_minus", function (e) {
        e.preventDefault();
        infoFireAlert("warning", "Stock barang saat ini 0.");
    });

    $("#tb_list_stock_barang").on("click", ".ts_kurang", function (e) {
        e.preventDefault();
        var data = list_stock_barang.row($(this).closest("tr")).data();
        if (!data) return;

        $("#ks_kode").val(data.item_cd);
        $("#ks_kode1").val(data.item_cd);
        $("#ks_stock").val(data.stock);
        get_ks();
        $("#modal_kurang_stock").modal("show");
    });

    $("#frm_ks").on("submit", function (e) {
        e.preventDefault();
        var datas = $(this).serialize();
        var btn = $("#btn_simpan_ks");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/report/kurang_stock_barang",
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
                    $("#modal_kurang_stock").modal("hide");
                    list_stock_barang.ajax.reload(null, false);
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

function getListStockBarang() {
    if ($.fn.DataTable.isDataTable("#tb_list_stock_barang")) {
        list_stock_barang.ajax.reload();
        return;
    }

    list_stock_barang = $("#tb_list_stock_barang").DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: APP_BACKEND + "api/report/list_stock_barang",
            type: "GET",
            beforeSend: function (xhr) {
                $("#btn_reload").prop("disabled", true);
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            data: function (d) {
                d.endDate = $("#endDate").val();
            },
            dataType: "json",
            complete: function () {
                $("#btn_reload").prop("disabled", false);
            },
            error: function (xhr) {
                $("#btn_reload").prop("disabled", false);
                infoFireAlert("error", extractErrorMessage(xhr, "Gagal memuat data stock."));
            },
        },
        columnDefs: [
            {
                targets: [3, 4, 5],
                className: "text-right",
            },
            {
                targets: [5],
                render: function (data) {
                    var qty = Number(data) || 0;
                    var badgeClass = qty <= 0 ? "badge-danger" : "badge-success";
                    return '<span class="badge ' + badgeClass + '">' + qty + "</span>";
                },
            },
            {
                targets: [6],
                data: null,
                className: "text-center",
                render: function (data) {
                    var minusBtn =
                        Number(data.stock) <= 0
                            ? '<button type="button" class="btn btn-xs btn-outline-secondary ts_minus" disabled><i class="fas fa-minus mr-1"></i>Kurang</button>'
                            : '<button type="button" class="btn btn-xs btn-outline-danger ts_kurang"><i class="fas fa-minus mr-1"></i>Kurang</button>';

                    return (
                        '<button type="button" class="btn btn-xs btn-outline-primary ts_tambah mr-1">' +
                        '<i class="fas fa-plus mr-1"></i>Tambah</button>' +
                        minusBtn
                    );
                },
            },
        ],
        columns: [
            { data: "item_cd", name: "item_cd" },
            { data: "nama", name: "nama" },
            { data: "spesifikasi", name: "spesifikasi" },
            { data: "qty_in", name: "qty_in" },
            { data: "qty_out", name: "qty_out" },
            { data: "stock", name: "stock" },
        ],
    });
}

function get_ts() {
    $("#ts_tglmsk").val(new Date().toISOString().slice(0, 10));
    $("#ts_qty").val("");
}

function get_ks() {
    $("#ks_tglklr").val(new Date().toISOString().slice(0, 10));
    $("#ks_qty").val("");
}
