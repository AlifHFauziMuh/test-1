<div id="sidebar" class="bg-dark text-white p-3" style="min-height:100vh;">

    <ul class="nav flex-column">

        <!-- Profil -->
        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="/profile">
                <center>
                    <i class="bi bi-person"></i><br>
                    <span class="menu-text"> <?= session()->get('nama'); ?></span>
                </center>
            </a>
        </li>

        <hr class="text-white">

        <?php if(session()->get('role') == 'admin'): ?>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/admin/dashboard">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span class="menu-text"> Dashboard</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/admin/users">
                    <i class="bi bi-people"></i>
                    <span class="menu-text"> Manajemen User</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/admin/outlets">
                    <i class="bi bi-shop"></i>
                    <span class="menu-text"> Manajemen Outlet</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/admin/transport">
                    <i class="bi bi-car-front"></i>
                    <span class="menu-text"> Transport</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/admin/kinerja">
                    <i class="bi bi-list-check"></i>
                    <span class="menu-text"> Laporan Kinerja</span>
                </a>
            </li>

            <!-- <li class="nav-item mb-2">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-stoplights"></i>
                    <span class="menu-text"> Absensi Lapangan</span>
                </a>
            </li> -->

        <?php endif; ?>

        <?php if(session()->get('role') == 'user'): ?>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/user/dashboard">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span class="menu-text"> Dashboard</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/user/transport">
                    <i class="bi bi-car-front"></i>
                    <span class="menu-text"> Transport</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="/user/kinerja">
                    <i class="bi bi-list-check"></i>
                    <span class="menu-text"> Laporan Kinerja</span>
                </a>
            </li>

            <!-- <li class="nav-item mb-2">
                <a class="nav-link text-white" href="#">
                    <i class="bi bi-stoplights"></i>
                    <span class="menu-text"> Absensi Lapangan</span>
                </a>
            </li> -->

        <?php endif; ?>

        <li class="nav-item mt-3">
            <a class="nav-link text-danger" href="/logout">
                <i class="bi bi-box-arrow-right"></i>
                <span class="menu-text"> Logout</span>
            </a>
        </li>

    </ul>

</div>
