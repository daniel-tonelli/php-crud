<?php require_once "mainfile/header.php";
if (isset($result) && $result) {
    $_SESSION["usuario"]=$result[0]["usuario"];
    $_SESSION["rol"] = $result[0]["id_rol"];
    header("Location: index.php?action=student");
    exit;
}
if (isset($response)){
    echo $response["type"].": ". $response["message"];
}
?>
<form name="frmAdd" method="post" action="index.php?action=login" id="frmAdd"
    onSubmit="return validate();">
    <div id="mail-status"></div>
    <div>
        <label style="padding-top: 20px;">Usuario</label> <span
            id="usuario-info" class="info"></span><br /> <input type="text"
            name="usuario" id="usuario" class="demoInputBox">
    </div>
    <div>
        <label>Contraseña</label> <span id="password-info" class="info"></span><br />
        <input type="password" name="password" id="password" class="demoInputBox">
    </div>
    <div>
        <input type="submit" name="ingresar" id="btnSubmit" value="Ingresar" />
    </div>
    </div>
</form>
<script src="https://code.jquery.com/jquery-2.1.1.min.js"
    type="text/javascript"></script>
<script>
    function validate() {
        var valid = true;
        $(".demoInputBox").css('background-color', '');
        $(".info").html('');

        if (!$("#usuario").val()) {
            $("#usuario-info").html("(requerido)");
            $("#usuario").css('background-color', '#FFFFDF');
            valid = false;
        }
        if (!$("#password").val()) {
            $("#password-info").html("(requerido)");
            $("#password").css('background-color', '#FFFFDF');
            valid = false;
        }
        return valid;
    }
</script>
</body>

</html>