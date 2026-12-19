var list_inv_sj;

$(document).ready(function () {
    getListInvSj();

    $("#tb_list_inv_sj").on("click", ".inq_sj", function (e) {
        e.preventDefault();
        var data = list_inv_sj.row($(this).closest("tr")).data();
        if (!data) return;
        window.open(APP_URL + "/b2b/cetak_sj/" + encodeURIComponent(data.no_dokumen), "_blank");
    });

    $("#tb_list_inv_sj").on("click", ".inq_inv", function (e) {
        e.preventDefault();
        var data = list_inv_sj.row($(this).closest("tr")).data();
        if (!data) return;
        window.open(APP_URL + "/b2b/cetak_inv/" + encodeURIComponent(data.no_dokumen), "_blank");
    });
});

function getListInvSj() {
    if ($.fn.DataTable.isDataTable("#tb_list_inv_sj")) {
        list_inv_sj.ajax.reload();
        return;
    }

    list_inv_sj = $("#tb_list_inv_sj").DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        ajax: {
            url: APP_BACKEND + "api/b2b/list_inv_sj",
            type: "GET",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + key);
            },
            dataType: "json",
            error: function (xhr) {
                infoFireAlert("error", extractErrorMessage(xhr, "Gagal memuat data dokumen."));
            },
        },
        columnDefs: [
            {
                targets: [0],
                render: function (data) {
                    return formatDateIndo(data);
                },
            },
            {
                targets: [2],
                data: null,
                className: "text-center",
                render: function () {
                    return (
                        '<button type="button" class="btn btn-xs btn-outline-primary inq_sj mr-1">' +
                        '<i class="fas fa-truck mr-1"></i>Surat Jalan</button>' +
                        '<button type="button" class="btn btn-xs btn-outline-danger inq_inv">' +
                        '<i class="fas fa-file-invoice mr-1"></i>Invoice</button>'
                    );
                },
            },
        ],
        columns: [
            { data: "tgl_kirim", name: "tgl_kirim" },
            { data: "no_dokumen", name: "no_dokumen" },
        ],
    });
}
