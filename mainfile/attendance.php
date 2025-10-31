<?php require_once "mainfile/header.php"; ?>
<div style="text-align: right; margin: 20px 0px 10px;">
    <a id="btnAddAction" href="index.php?action=attendance-add"><img src="mainfile/image/icon-add.png" />Agregar Asistencia</a>
</div>
<div id="toys-grid">
    <table cellpadding="10" cellspacing="1" class="attendance_table">
        <thead>
            <tr>
                <th><strong>Fecha</strong></th>
                <th><strong>Presente</strong></th>
                <th><strong>Ausente</strong></th>
                <?php
                if (isset($_SESSION["rol"]) && $_SESSION["rol"] <= 3) {
                ?>
                    <th><strong>Accion</strong></th>
                <?php
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            if (! empty($result)) {
                foreach ($result as $k => $v) {
            ?>
                    <tr>
                        <td><?php
                            $attendance_date = "";
                            if (!empty($result[$k]["asistencia_fecha"])) {
                                $attendance_timestamp = strtotime($result[$k]["asistencia_fecha"]);
                                $attendance_date = date("m-d-Y", $attendance_timestamp);
                            }
                            echo $attendance_date; ?></td>
                        <td><?php echo $result[$k]["presente"]; ?></td>
                        <td><?php echo $result[$k]["ausente"]; ?></td>
                        <?php
                        if (isset($_SESSION["rol"]) && $_SESSION["rol"] <= 3) {
                        ?>
                            <td><a class="btnEditAction"
                                    href="index.php?action=attendance-edit&date=<?php echo $result[$k]["asistencia_fecha"]; ?>">
                                    <img src="mainfile/image/icon-edit.png" />
                                </a>
                                <a onclick="return confirm('Confirma Eliminar Registro?');" class="btnDeleteAction"
                                    href="index.php?action=attendance-delete&date=<?php echo $result[$k]["asistencia_fecha"]; ?>">
                                    <img src="mainfile/image/icon-delete.png" />
                                </a>
                            </td>
                        <?php
                        }
                        ?>
                    </tr>
            <?php
                }
            }
            ?>
        <tbody>
    </table>
</div>
</body>

</html>