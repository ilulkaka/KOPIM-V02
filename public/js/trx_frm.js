var list_detail_trx;

$(document).ready(function () {
    getLoad();
    hasilTrxToday();

    $('input[name="r1"]').on("change", function () {
        var kategori = $(this).val() === "Anggota" ? "Anggota" : "Umum";
        $("#trx_kategori").val(kategori);
    });

    $("#trx_no_barcode").on("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            var no_barcode = $(this).val().trim();
            $("#trx_nominal").val("");

            if (!no_barcode) {
                infoFireAlert("warning", "Masukkan Nomor Barcode.");
                return false;
            }

            $.ajax({
                url: APP_BACKEND + "api/trx/get_barcode",
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + key);
                },
                type: "GET",
                dataType: "json",
                data: {
                    no_barcode: no_barcode,
                },
            })
                .done(function (resp) {
                    if (resp.success) {
                        $("#trx_nama").val(resp.nama);
                        $("#trx_nik").val(resp.nik);
                        $("#trx_nominal").val("");
                        $("#trx_no_barcode").prop("readonly", true);
                        $("#trx_nominal").trigger("focus");
                    } else {
                        $("#trx_nama").val("");
                        $("#trx_no_barcode").val("").trigger("focus");
                        infoFireAlert("error", resp.message);
                    }
                })
                .fail(function (xhr) {
                    infoFireAlert("error", extractErrorMessage(xhr, "Gagal memeriksa barcode."));
                });
        }
    });

    easyNumberSeparator({
        selector: ".number-separator",
        separator: ",",
    });

    $("#btn_cancel_trx").on("click", function () {
        getLoad();
    });

    $("#btn_detail_trx").on("click", function () {
        $("#modal_detail_trx").modal("show");
        getListDetailTrx();
    });

    $("#btn_download_trx").on("click", function () {
        $("#modal_download_trx").modal("show");
    });

    $("#btn_reload").on("click", function () {
        if (list_detail_trx) {
            list_detail_trx.ajax.reload();
        }
    });

    $("#frm_trx").on("submit", function (e) {
        e.preventDefault();

        var barcode = $("#trx_no_barcode").val().trim();
        var nama = $("#trx_nama").val().trim();
        if (!barcode) {
            infoFireAlert("warning", "Barcode tidak boleh kosong.");
            return false;
        }
        if (!nama) {
            infoFireAlert("warning", "Tekan Enter pada kolom Barcode untuk memuat data anggota.");
            return false;
        }

        var datas = $(this).serialize();
        var btn = $("#btn_submit");
        var originalHtml = btn.html();

        Swal.fire({
            title: "Konfirmasi",
            text: "Yakin akan menyimpan data transaksi ini?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#0f766e",
            confirmButtonText: "Ya, Simpan",
            cancelButtonText: "Batal",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            btn.prop("disabled", true).html(
                '<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...'
            );

            $.ajax({
                url: APP_BACKEND + "api/trx/ins_transaksi",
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
                        getLoad();
                        hasilTrxToday();
                    } else {
                        infoFireAlert("error", resp.message);
                    }
                })
                .fail(function (xhr) {
                    infoFireAlert("error", extractErrorMessage(xhr));
                })
                .always(function () {
                    btn.prop("disabled", false).html(originalHtml);
                });
        });
    });

    $("#tb_detail_trx").on("click", ".edtTrx", function (e) {
        e.preventDefault();
        var datas = list_detail_trx.row($(this).closest("tr")).data();
        if (!datas) return;

        $("#et_id_anggota").val(datas.id_anggota);
        $("#et_id").val(datas.id_trx_belanja);
        $("#et_tgl").val(datas.tgl_trx);
        $("#et_no").val(datas.no_barcode);
        $("#et_nama").val(datas.nama);
        $("#et_nominal").val(datas.nominal);

        $("#modal_edit_trx").modal("show");
    });

    $("#frm_edt_trx").on("submit", function (e) {
        e.preventDefault();
        var datas = $(this).serialize();
        var btn = $("#btn_save_et");
        btn.prop("disabled", true);

        $.ajax({
            url: APP_BACKEND + "api/trx/edt_transaksi",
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
                    $("#modal_edit_trx").modal("hide");
                    list_detail_trx.ajax.reload(null, false);
                    hasilTrxToday();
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

    $("#btn_download").on("click", function (e) {
        e.preventDefault();
        var format = $("#dot_format").val();
        var tgl_awal = $("#tgl_awal1").val();
        var tgl_akhir = $("#tgl_akhir1").val();

        if (!format || !tgl_awal || !tgl_akhir) {
            infoFireAlert("warning", "Semua kolom wajib diisi.");
            return;
        }
        if (format === "Pdf") {
            infoFireAlert("warning", "Format PDF belum tersedia.");
            return;
        }

        var btn = $(this);
        var originalHtml = btn.html();
        btn.prop("disabled", true).html(
            '<span class="spinner-border spinner-border-sm mr-1"></span> Mengunduh...'
        );

        var url =
            APP_BACKEND +
            "api/trx/download_transaksi?format=" +
            encodeURIComponent(format) +
            "&tgl_awal=" +
            encodeURIComponent(tgl_awal) +
            "&tgl_akhir=" +
            encodeURIComponent(tgl_akhir);

        fetch(url, {
            method: "GET",
            headers: {
                Authorization: "Bearer " + key,
                Accept: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/json",
            },
            credentials: "same-origin",
        })
            .then(function (response) {
                var contentType = response.headers.get("content-type") || "";
                if (!response.ok || contentType.indexOf("application/json") !== -1) {
                    return response.json().then(function (json) {
                        throw new Error(json.message || "Gagal mengunduh file.");
                    });
                }
                return response.blob();
            })
            .then(function (blob) {
                var downloadUrl = window.URL.createObjectURL(blob);
                var a = document.createElement("a");
                a.href = downloadUrl;
                a.download = "Transaksi_" + tgl_awal + "_sd_" + tgl_akhir + ".xlsx";
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(downloadUrl);

                $("#modal_download_trx").modal("hide");
                $("#m_tgl_awal").val(tgl_awal);
                $("#m_tgl_akhir").val(tgl_akhir);
                $("#modal_sending_mail").modal("show");
            })
            .catch(function (err) {
                infoFireAlert("warning", err.message || "Tidak dapat mengunduh rekap transaksi.");
            })
            .finally(function () {
                btn.prop("disabled", false).html(originalHtml);
            });
    });

    $("#frm_sm").on("submit", function (e) {
        e.preventDefault();
        var data = $(this).serialize();
        var btn = $("#btn_send");
        var originalHtml = btn.html();
        btn.prop("disabled", true).html(
            '<span class="spinner-border spinner-border-sm mr-1"></span> Mengirim...'
        );

        $.ajax({
            url: APP_BACKEND + "api/trx/send_mail",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            type: "POST",
            dataType: "json",
            data: data,
        })
            .done(function (resp) {
                if (resp.success) {
                    fireAlert("success", resp.message);
                    $("#modal_sending_mail").modal("hide");
                    $("#frm_sm")[0].reset();
                } else {
                    infoFireAlert("error", resp.message);
                }
            })
            .fail(function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr, "Email gagal dikirim."));
            })
            .always(function () {
                btn.prop("disabled", false).html(originalHtml);
            });
    });
});

function getListDetailTrx() {
    if ($.fn.DataTable.isDataTable("#tb_detail_trx")) {
        list_detail_trx.ajax.reload();
        return;
    }

    list_detail_trx = $("#tb_detail_trx").DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: APP_BACKEND + "api/trx/list_detail_trx",
            type: "GET",
            beforeSend: function (xhr) {
                $("#btn_reload").prop("disabled", true);
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            data: function (d) {
                d.tgl_awal = $("#tgl_awal").val();
                d.tgl_akhir = $("#tgl_akhir").val();
            },
            dataType: "json",
            complete: function () {
                $("#btn_reload").prop("disabled", false);
            },
            error: function (xhr) {
                $("#btn_reload").prop("disabled", false);
                infoFireAlert("error", extractErrorMessage(xhr, "Gagal memuat detail transaksi."));
            },
        },
        columnDefs: [
            {
                targets: [0],
                visible: false,
                searchable: false,
            },
            {
                targets: [5],
                data: null,
                className: "text-center",
                render: function () {
                    return '<button type="button" class="btn btn-xs btn-outline-primary edtTrx"><i class="fas fa-edit mr-1"></i>Edit</button>';
                },
            },
        ],
        columns: [
            { data: "id_trx_belanja", name: "id_trx_belanja" },
            { data: "tgl_trx", name: "tgl_trx" },
            { data: "no_barcode", name: "no_barcode" },
            { data: "nama", name: "nama", width: "40%" },
            {
                data: "nominal",
                name: "nominal",
                className: "text-right",
                render: $.fn.dataTable.render.number(",", ".", 0, ""),
            },
        ],
        footerCallback: function () {
            var api = this.api();
            var intVal = function (i) {
                return typeof i === "string"
                    ? i.replace(/[\$,]/g, "") * 1
                    : typeof i === "number"
                    ? i
                    : 0;
            };

            var totalNominal = api
                .column(4, { page: "current" })
                .data()
                .reduce(function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0);

            $(api.column(4).footer()).html(totalNominal.toLocaleString("id-ID"));
        },
    });
}

function hasilTrxToday() {
    $.ajax({
        url: APP_BACKEND + "api/trx/hasil_trx_today",
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + key);
        },
        type: "GET",
        dataType: "json",
    })
        .done(function (resp) {
            if (resp.success) {
                $("#hasil_anggota").text(formatRupiah(resp.hasil_anggota));
                $("#hasil_umum").text(formatRupiah(resp.hasil_umum));
                $("#hasil_total").text(formatRupiah(resp.hasil_total));
            } else {
                infoFireAlert("error", resp.message);
            }
        })
        .fail(function (xhr) {
            console.error("Gagal memuat ringkasan transaksi:", extractErrorMessage(xhr));
        });
}

function getLoad() {
    $("#r_ang").prop("checked", true);
    $("#trx_no_barcode").prop("readonly", false).val("").trigger("focus");
    $("#trx_nama").val("");
    $("#trx_nik").val("");
    $("#trx_kategori").val("Anggota");
    $("#trx_nominal").val("");
}
