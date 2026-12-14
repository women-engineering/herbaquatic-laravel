    $(document).ready(function (e) {
        $("#login button").click(function (e) {
            e.preventDefault();
            $("#login").removeClass("was-validated");

            user = $("#login input[name='user']").val();
            password = $("#login input[name='password']").val();
            console.log("user: " + user + "| password: " + password);

            if (user != "" && password != "") {
                console.log("PROSES LOGIN");

                $.ajax({
                    url: "assets/proses.php",
                    type: "POST",
                    data: "tombol=login&user=" + user + "&password=" + password,
                    dataType: "json",
                })
                    .done(function (msg) {
                        if (msg == "ada") {
                            console.log("berhasil");
                            window.location.replace("login/index.php");
                        } else {
                            console.log("gagal");
                            $(".alert").remove();
                            var notifikasi =
                                '<div class="alert alert-danger alert-dismissible fade show">';
                            notifikasi +=
                                "<button type=button class=close data-dismiss=alert>&times;</button>";
                            notifikasi += "<strong> FAILED!</strong> Gagal Login....</div>";
                            $(notifikasi).insertBefore("#login");

                            // Tambahkan class is-invalid pada input jika login gagal
                            $("#login input[name='user'], #login input[name='password']").addClass("is-invalid");
                        }
                    })
                    .fail(function (msg) {
                        console.log(msg);
                    });
            } else {
                // Tambahkan class is-invalid pada input yang kosong
                if (user == "") {
                    $("#login input[name='user']").addClass("is-invalid");
                }
                if (password == "") {
                    $("#login input[name='password']").addClass("is-invalid");
                }
            }
        });
    });