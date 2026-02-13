<?php
if (isset($title)) {
    ?>
    <nav class="navbar navbar-default " id="lemenu">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <!-- <span class="icon-bar"></span>
                    <span class="icon-bar"></span>  -->
                </button>
                <!-- style="background-color: #cdeb8e;" -->
                <a class="navbar-brand col-8" href="#">
                    <img src="img/Patalin_0.png" alt="" width="35" height="35" />
                </a>
            </div>
            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav">
                    <li class="<?php echo $active_mainmenu; ?>"><a href="MainMnu.php"><i
                                class='glyphicon glyphicon-home'></i> Inicio <span class="sr-only">(current)</span></a></li>
                    <li class="<?php echo $active_turnos; ?>"><a href="Error.php"><i
                                class='glyphicon glyphicon-list-alt'></i> Turnos</a></li>
                    <li class="<?php echo $active_pacientes; ?>"><a href="pacientes.php"><i
                                class='glyphicon glyphicon-list-alt'></i> Pacientes</a></li>
                    <li class="<?php echo $active_consultas; ?>"><a href="consultas.php"><i
                                class='glyphicon glyphicon-list-alt'></i> Consultas</a></li>
                    <?php if ($_SESSION['user_login_status'] == 1) { ?>
                        <li class="<?php echo $active_usuarios; ?>">
                            <a href="usuarios.php"><i class='glyphicon glyphicon-lock'></i> Usuarios</a>
                        </li>
                    <?php } ?>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="login.php?logout"><i class='glyphicon glyphicon-off'></i> Salir</a></li>
                </ul>
            </div><!-- /.navbar-collapse -->
        </div><!-- /.container-fluid -->
    </nav>
    <?php
}
?>