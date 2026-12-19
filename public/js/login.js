$(document).ready(function () {
    $("#togglePassword").on("click", function () {
        var input = $("#password");
        var icon = $(this).find("i");
        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("bi-eye").addClass("bi-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("bi-eye-slash").addClass("bi-eye");
        }
    });

    $("#login").on("submit", function (event) {
        event.preventDefault();
        var form = $(this);
        var url = form.attr("action") || window.location.origin + "/login";
        var data = form.serialize();
        var btn = $("#btn-login");
        var originalHtml = btn.html();

        $("#error").empty();
        btn.html(
            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...'
        );
        btn.prop("disabled", true);

        $.ajax({
            url: url,
            type: "POST",
            dataType: "json",
            data: data,
        })
            .done(function (resp) {
                if (resp.success) {
                    localStorage.setItem("kopim_token", resp.token);
                    window.location.href = resp.dashboard_url;
                } else {
                    $("#error").html(
                        '<div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i> ' +
                            (resp.message || "Login gagal.") +
                            "</div>"
                    );
                }
            })
            .fail(function (xhr) {
                var msg = "Tidak dapat terhubung ke server.";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                } else if (xhr.status === 419) {
                    msg = "Sesi halaman kedaluwarsa. Silakan muat ulang halaman.";
                }
                $("#error").html(
                    '<div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i> ' +
                        msg +
                        "</div>"
                );
            })
            .always(function () {
                btn.html(originalHtml);
                btn.prop("disabled", false);
            });

        return false;
    });
});
