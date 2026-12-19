var APP_URL =
    document.querySelector('meta[name="app-url"]')?.getAttribute("content") ||
    window.location.origin;
APP_URL = APP_URL.replace(/\/+$/, "");
var APP_BACKEND = APP_URL + "/";
var key = localStorage.getItem("kopim_token");

if (typeof $ !== "undefined") {
    var csrfToken = $('meta[name="csrf-token"]').attr("content");
    if (csrfToken) {
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        });
    }
}

function showLoader() {
    $("#spinner-overlay").removeClass("d-none");
}

function hideLoader() {
    $("#spinner-overlay").addClass("d-none");
}

function formatRupiah(value) {
    var num = parseInt(value, 10) || 0;
    return "Rp " + num.toLocaleString("id-ID");
}

function formatDateIndo(dateStr) {
    if (!dateStr) return "";
    var parts = String(dateStr).split("T")[0].split("-");
    if (parts.length !== 3) return dateStr;
    return parts[2] + "-" + parts[1] + "-" + parts[0];
}

function fireAlert(jenis, msg) {
    return Swal.fire({
        position: "center",
        icon: jenis,
        title: msg,
        showConfirmButton: false,
        timer: 1500,
    });
}

function infoFireAlert(jenis, msg) {
    return Swal.fire({
        position: "center",
        icon: jenis || "info",
        title: msg,
        showConfirmButton: true,
        confirmButtonColor: "#0f766e",
        focusConfirm: true,
    });
}

function extractErrorMessage(xhr, fallback) {
    if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
        return xhr.responseJSON.message;
    }
    return fallback || "Tidak dapat terhubung ke server.";
}
