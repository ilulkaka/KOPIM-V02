var list_po_open;
var newPlan = {};

$(document).ready(function () {
    $("#select_chat_id").select2({
        width: "220px",
    });

    getListPoOpen();

    $("#btn_ambilNomor").on("click", function () {
        getNomorDokumen();
    });

    $("#btn_reload, #l_statusPO, #l_tgl").on("change click", function (e) {
        if (e.type === "click" && this.id !== "btn_reload") return;
        if (e.type === "change" && this.id === "btn_reload") return;
        $("#selectAll").prop("checked", false);
        list_po_open.ajax.reload();
    });

    $("#tb_list_po_open").on("input", '.plan-input[contenteditable="true"]', function () {
        var $this = $(this);
        var id = $this.data("id");
        if (!id) return;

        var raw = $this.text().trim();
        var val = raw === "" ? 0 : parseFloat(raw.replace(/,/g, ""));
        if (isNaN(val)) {
            val = 0;
        }
        newPlan[id] = { temp_plan: val };

        var $tr = $this.closest("tr");
        var rowData = list_po_open.row($tr).data();
        if (rowData) {
            var stockVal = parseNumber(rowData.stock);
            var $stockCell = $(list_po_open.cell($tr, 9).node());
            $stockCell.html(renderStockBadge(stockVal, val, rowData.status_po));
            $tr.toggleClass("row-stock-kosong", rowData.status_po === "Open" && stockVal <= 0);
        }
        syncProKirimButton();
    });

    $("#tb_list_po_open").on("blur", '.plan-input[contenteditable="true"]', function () {
        var $this = $(this);
        var id = $this.data("id");
        var maxQty = parseFloat($this.data("max"));
        var newPlanQty = parseFloat($this.text().trim().replace(/,/g, ""));

        if (!id) {
            return;
        }

        if (isNaN(newPlanQty) || newPlanQty < 0) {
            infoFireAlert("warning", "Nilai tidak boleh kurang dari 0.");
            newPlanQty = 0;
            $this.text(0);
        } else if (!isNaN(maxQty) && newPlanQty > maxQty) {
            infoFireAlert("warning", "Nilai tidak boleh lebih besar dari sisa qty (" + maxQty + ").");
            newPlanQty = maxQty;
            $this.text(maxQty);
        }

        newPlan[id] = { temp_plan: newPlanQty };

        var $tr = $this.closest("tr");
        var rowData = list_po_open.row($tr).data();
        if (rowData) {
            var stockVal = parseNumber(rowData.stock);
            var $stockCell = $(list_po_open.cell($tr, 9).node());
            $stockCell.html(renderStockBadge(stockVal, newPlanQty, rowData.status_po));
            $tr.toggleClass("row-stock-kosong", rowData.status_po === "Open" && stockVal <= 0);
        }
        syncProKirimButton();
    });

    $("#tb_list_po_open").on("select.dt", function (e, dt, type, indexes) {
        dt.rows(indexes).nodes().to$().addClass("selected-row");
        syncSelectAll();
        syncProKirimButton();
    });

    $("#tb_list_po_open").on("deselect.dt", function (e, dt, type, indexes) {
        dt.rows(indexes).nodes().to$().removeClass("selected-row");
        syncSelectAll();
        syncProKirimButton();
    });

    $("#tb_list_po_open").on("draw.dt", function () {
        syncSelectAll();
        syncProKirimButton();
    });

    $("#selectAll").on("change", function () {
        if (this.checked) {
            list_po_open.rows().select();
        } else {
            list_po_open.rows().deselect();
        }
    });

    function syncSelectAll() {
        var total = list_po_open.rows().count();
        var selected = list_po_open.rows({ selected: true }).count();
        $("#selectAll").prop("checked", total > 0 && selected === total);
    }

    $("#btn_proKirim").on("click", function () {
        var validation = validateSelectedForKirim();
        if (!validation.hasSelection) {
            infoFireAlert("warning", "Record tidak ada yang dipilih.");
            return;
        }

        if (!validation.valid) {
            syncProKirimButton();
            infoFireAlert("error", validation.reason);
            return;
        }

        var noDok = $("#l_noDok").val().trim();
        if (!noDok) {
            infoFireAlert("warning", "Ambil Nomor Dokumen terlebih dahulu.");
            return;
        }

        var payloadIDs = validation.items.map(function (row) {
            return {
                id: row.id,
                plan_qty: row.plan_qty,
                sisa: row.sisa,
                status: row.status,
            };
        });

        var btn = $(this);
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/b2b/upd_kirim_po",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            type: "PATCH",
            dataType: "json",
            data: {
                selectedIDs: payloadIDs,
                noDokumen: noDok,
            },
        })
            .done(function (resp) {
                if (resp.success) {
                    fireAlert("success", resp.message);
                    newPlan = {};
                    $("#selectAll").prop("checked", false);
                    list_po_open.ajax.reload(null, false);
                } else {
                    infoFireAlert("error", resp.message);
                }
            })
            .fail(function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr, "Terjadi kesalahan saat mengirim data."));
            })
            .always(function () {
                syncProKirimButton();
            });
    });

    $("#btn_send_telegram").on("click", function () {
        var chatId = $("#select_chat_id").val();
        var selectedRows = list_po_open.rows({ selected: true }).data().toArray();

        if (selectedRows.length === 0) {
            infoFireAlert("warning", "Record tidak ada yang dipilih.");
            return;
        }

        if (!chatId) {
            infoFireAlert("warning", "Pilih penerima Telegram terlebih dahulu.");
            return;
        }

        var sudahDikirim = selectedRows.some(function (row) {
            return row.send_to !== null && row.send_to !== "";
        });
        if (sudahDikirim) {
            infoFireAlert("warning", "Data sudah pernah dikirim, tidak boleh kirim ulang!");
            return;
        }

        var selectedIDs = selectedRows.map(function (row) {
            var defaultPlan =
                row.temp_plan !== null && row.temp_plan !== undefined
                    ? Number(row.temp_plan)
                    : Number(row.qty) - (Number(row.qty_out) || 0);
            var planQty =
                newPlan[row.id_po] && newPlan[row.id_po].temp_plan !== undefined
                    ? Number(newPlan[row.id_po].temp_plan)
                    : defaultPlan;

            return {
                id: row.id_po,
                plan_qty: planQty,
                status: row.status_po,
                send_to: row.send_to,
            };
        });

        var btn = $(this);
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/b2b/krm_po_telegram",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            type: "POST",
            dataType: "json",
            data: {
                selectedIDs: selectedIDs,
                chatId: chatId,
            },
        })
            .done(function (resp) {
                if (resp.success) {
                    fireAlert("success", resp.message);
                    $("#select_chat_id").val("").trigger("change");
                    $("#selectAll").prop("checked", false);
                    list_po_open.ajax.reload(null, false);
                } else {
                    infoFireAlert("error", resp.message);
                }
            })
            .fail(function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr, "Terjadi kesalahan saat mengirim pesan Telegram."));
            })
            .always(function () {
                btn.prop("disabled", false);
            });
    });

    $("#btn_cetak").on("click", function () {
        var noDok = $("#l_noDok").val().trim();

        if (!noDok) {
            infoFireAlert("warning", "Masukkan Nomor Dokumen terlebih dahulu.");
            return false;
        }

        var encodedDok = encodeURIComponent(noDok);
        var tab1 = window.open(APP_URL + "/b2b/cetak_inv/" + encodedDok, "_blank");
        var tab2 = window.open(APP_URL + "/b2b/cetak_sj/" + encodedDok, "_blank");

        if (!tab1 || !tab2) {
            infoFireAlert("error", "Pop-up blocker terdeteksi! Harap izinkan pop-up di browser Anda.");
        }
    });
});

function getListPoOpen() {
    if ($.fn.DataTable.isDataTable("#tb_list_po_open")) {
        list_po_open.ajax.reload();
        return;
    }

    list_po_open = $("#tb_list_po_open").DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: APP_BACKEND + "api/b2b/list_po_open",
            type: "GET",
            beforeSend: function (xhr) {
                $("#btn_reload").prop("disabled", true);
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            data: function (d) {
                d.statusPO = $("#l_statusPO").val();
                d.f_tgl = $("#l_tgl").val();
            },
            dataType: "json",
            complete: function () {
                $("#btn_reload").prop("disabled", false);
            },
            error: function (xhr) {
                $("#btn_reload").prop("disabled", false);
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
                orderable: false,
                className: "select-checkbox",
                targets: 1,
            },
            {
                targets: [15],
                data: null,
                className: "text-center",
                render: function (data) {
                    if (data.status_po === "Closed") {
                        return '<span class="badge badge-success">Closed</span>';
                    }
                    return '<span class="badge badge-warning">Open</span>';
                },
            },
        ],
        select: {
            style: "multi",
            selector: "td:first-child",
        },
        order: [[1, "asc"]],
        columns: [
            { data: "id_po", name: "id_po" },
            { data: null, defaultContent: "" },
            { data: "nomor_po", name: "nomor_po" },
            { data: "item_cd", name: "item_cd" },
            { data: "nama", name: "nama" },
            { data: "spesifikasi", name: "spesifikasi" },
            { data: "qty", name: "qty", className: "text-right" },
            {
                data: "qty_out",
                name: "qty_out",
                className: "text-right",
                render: function (data) {
                    return data ? data : 0;
                },
            },
            {
                data: "temp_plan",
                name: "temp_plan",
                render: function (data, type, row) {
                    if (type === "display") {
                        var sisa =
                            data !== null && data !== undefined
                                ? Number(data)
                                : Number(row.qty) - (Number(row.qty_out) || 0);
                        var editable = row.status_po === "Open" ? "true" : "false";
                        return (
                            '<div contenteditable="' +
                            editable +
                            '" class="form-control form-control-sm plan-input" data-id="' +
                            (row.id_po || "") +
                            '" data-max="' +
                            sisa +
                            '">' +
                            sisa +
                            "</div>"
                        );
                    }
                    return data;
                },
            },
            {
                data: "stock",
                name: "stock",
                className: "text-right",
                render: function (data, type, row) {
                    var stockVal = Number(data) || 0;
                    if (type === "display") {
                        var defaultPlan =
                            row.temp_plan !== null && row.temp_plan !== undefined
                                ? Number(row.temp_plan)
                                : Number(row.qty) - (Number(row.qty_out) || 0);
                        var planQty =
                            newPlan[row.id_po] && newPlan[row.id_po].temp_plan !== undefined
                                ? Number(newPlan[row.id_po].temp_plan)
                                : defaultPlan;
                        return renderStockBadge(stockVal, planQty, row.status_po);
                    }
                    return stockVal;
                },
            },
            { data: "satuan", name: "satuan" },
            {
                data: "harga",
                name: "harga",
                className: "text-right",
                render: function (data) {
                    return (Number(data) || 0).toLocaleString("id-ID");
                },
            },
            {
                data: "total",
                name: "total",
                className: "text-right",
                render: function (data) {
                    return (Number(data) || 0).toLocaleString("id-ID");
                },
            },
            {
                data: "nouki",
                name: "nouki",
                render: function (data) {
                    return formatDateIndo(data);
                },
            },
            {
                data: "chat_name",
                name: "chat_name",
                render: function (data) {
                    return data ? '<span class="badge badge-info">' + data + "</span>" : "-";
                },
            },
        ],
        createdRow: function (row, data) {
            if (data.send_to != null && data.send_to !== "") {
                $(row).css("color", "#0369a1");
            }
            if (data.status_po === "Open" && (Number(data.stock) || 0) <= 0) {
                $(row).addClass("row-stock-kosong");
            }
        },
    });
}

function parseNumber(val) {
    if (val === null || val === undefined || val === "") return 0;
    var n = Number(String(val).replace(/,/g, ""));
    return isNaN(n) ? 0 : n;
}

function validateSelectedForKirim() {
    var selectedRows = list_po_open ? list_po_open.rows({ selected: true }).data().toArray() : [];
    if (selectedRows.length === 0) {
        return { valid: true, reason: "", hasSelection: false, items: [] };
    }

    var items = [];
    var totalQtyPerItem = {};

    for (var i = 0; i < selectedRows.length; i++) {
        var row = selectedRows[i];
        var defaultPlan =
            row.temp_plan !== null && row.temp_plan !== undefined
                ? parseNumber(row.temp_plan)
                : parseNumber(row.qty) - parseNumber(row.qty_out);
        var planQty =
            newPlan[row.id_po] && newPlan[row.id_po].temp_plan !== undefined
                ? parseNumber(newPlan[row.id_po].temp_plan)
                : defaultPlan;

        var stockVal = parseNumber(row.stock);
        var qtyOut = parseNumber(row.qty_out);
        var sisa = parseNumber(row.qty) - (qtyOut + planQty);

        if (row.status_po !== "Open") {
            return {
                valid: false,
                reason: "Status PO untuk item " + row.item_cd + " harus Open.",
                hasSelection: true,
                items: items,
            };
        }

        if (isNaN(planQty) || planQty <= 0) {
            return {
                valid: false,
                reason: "Plan Qty untuk item " + row.item_cd + " harus lebih besar dari 0.",
                hasSelection: true,
                items: items,
            };
        }

        if (stockVal <= 0) {
            return {
                valid: false,
                reason: "Stock item " + row.item_cd + " adalah 0, tidak dapat diproses kirim.",
                hasSelection: true,
                items: items,
            };
        }

        if (!totalQtyPerItem[row.item_cd]) {
            totalQtyPerItem[row.item_cd] = { qty: 0, stock: stockVal };
        }
        totalQtyPerItem[row.item_cd].qty += planQty;

        if (totalQtyPerItem[row.item_cd].qty > stockVal) {
            return {
                valid: false,
                reason:
                    "Plan Qty item " +
                    row.item_cd +
                    " (" +
                    totalQtyPerItem[row.item_cd].qty +
                    ") lebih besar dari Stock (" +
                    stockVal +
                    ").",
                hasSelection: true,
                items: items,
            };
        }

        items.push({
            id: row.id_po,
            item_cd: row.item_cd,
            stock: stockVal,
            plan_qty: planQty,
            sisa: sisa,
            status: row.status_po,
        });
    }

    return { valid: true, reason: "", hasSelection: true, items: items };
}

function syncProKirimButton() {
    var result = validateSelectedForKirim();
    var $btn = $("#btn_proKirim");
    var $hint = $("#proKirimHint");

    if (!result.valid) {
        $btn.prop("disabled", true).attr("title", result.reason);
        $hint.text(result.reason).removeClass("d-none");
    } else {
        $btn.prop("disabled", false).removeAttr("title");
        $hint.text("").addClass("d-none");
    }
}

function renderStockBadge(stockVal, planQty, statusPo) {
    if (statusPo === "Open") {
        if (stockVal <= 0) {
            return (
                '<span class="badge badge-danger" title="Stock kosong, tidak dapat dikirim">' +
                stockVal +
                "</span>"
            );
        }
        if (planQty > stockVal) {
            return (
                '<span class="badge badge-warning" title="Plan Qty (' +
                planQty +
                ") lebih besar dari stock (" +
                stockVal +
                ')">' +
                stockVal +
                "</span>"
            );
        }
    }
    return stockVal;
}

function getNomorDokumen() {
    $.ajax({
        url: APP_BACKEND + "api/b2b/get_no_dokumen",
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + key);
        },
        type: "GET",
        dataType: "json",
    })
        .done(function (resp) {
            if (resp.success) {
                $("#l_noDok").val(resp.new_dok_nomor);
                if (resp.last_dok_nomor) {
                    $("#lastNumber").text("No terakhir: " + resp.last_dok_nomor);
                }
            } else {
                infoFireAlert("warning", resp.message || "Gagal mengambil nomor dokumen.");
            }
        })
        .fail(function (xhr) {
            infoFireAlert("error", extractErrorMessage(xhr, "Terjadi kesalahan saat mengambil nomor dokumen."));
        });
}
