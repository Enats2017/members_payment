<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link type="text/css" href="./assets/css/style.css" rel="stylesheet" media="screen" />
</head>

<body>
    <div class="mainContainer">
        <div class="myCard">
            <div class="mainlogoContainer">
                <div class="logoContainer">
                    <img src="assets\images\rwitc_logo3.png">
                </div>
            </div>
            <form id="loginform">
                <div id="errorMsg" class="errorLogin"></div>
                <div class="inputUsername">
                    <label style="margin-bottom:0px" for="input-username" class="pure-material-textfield-standard">
                        <input id="input-username" type="text" name="username" value="" placeholder=" " autocomplete="off">
                        <span class="username_span">Username</span>
                    </label>
                </div>
                <div class="inputUsername">
                    <label style="margin-bottom:0px" for="input-password" class="pure-material-textfield-standard">
                        <input id="input-password" type="password" name="password" value="" placeholder=" " autocomplete="off">
                        <span class="password_span">Password</span>
                    </label>
                </div>
                <div class="formFooter">

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary btnLogin"><i class="fa fa-key"></i> Submit</button>
                    </div>
                    <p class="txtVersion"></p>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById("loginform").addEventListener("submit", function(e) {
            e.preventDefault();

            fetch("api/login_dmo.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    membership_id: document.getElementById("input-username").value,
                    password: document.getElementById("input-password").value
                })
            })
            .then(res => res.json())
            .then(data => {
                console.log(data)
                if (data.status == "success") {
                    window.location.href = "./dashboard.php";
                } else {
                    document.getElementById("errorMsg").innerText = data.message;
                }
            })
            .catch(err => console.log(err));
        });
    </script>
</body>

</html>