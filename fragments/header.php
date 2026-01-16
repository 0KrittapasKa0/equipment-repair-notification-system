<div class="container-fluid text-white" style="background-color: #2387CA;">
    <header class="row">
        <div class="col-lg-3 col-10">
            <h3 class="p-3"><span class="bi bi-tools"></span> ระบบแจ้งซ่อมอุปกรณ์</h3>
        </div>
        <?php if(Session::has('login')): ?>
        <div class="col-lg-9 col-12 d-flex justify-content-lg-end align-items-center">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="bi bi-person-circle h5"></span> <?php echo htmlspecialchars(Session::get('username', '')); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="login?logout=true">ออกจากระบบ</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </header>
</div>