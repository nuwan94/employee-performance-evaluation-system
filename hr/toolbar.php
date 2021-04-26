<nav class="navbar navbar-light navbar-expand navigation-clean shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">
            &nbsp;
            <img src="/assets/img/logo.jpg" style="height: 50px;" alt="">
        </a>
        <div class="collapse navbar-collapse text-center" id="navcol-1" style="margin-top: 5px;">
            <h2 class="ml-auto">
                <a class="text-dark nav-link" href="/">
                    <strong><?php echo $appName; ?></strong>
                </a>
            </h2>
            <ul class="nav navbar-nav ml-auto">
                <!-- <li class="nav-item">
                    <a class="nav-link" href="./notifications.php">
                        <em class="fa fa-bell-o"></em>
                        <span class="badge badge-pill badge-primary">0</span>

                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link" href="#" data-toggle="tooltip" data-placement="bottom" title="<?php echo $_SESSION['user']['empId'] ?>"><em class="fa fa-user-o mr-2"></em></a>
                </li>
            </ul>
        </div>
    </div>
</nav>