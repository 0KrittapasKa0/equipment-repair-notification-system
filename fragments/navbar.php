<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #1276B9;">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="index">ส่งเรื่องแจ้งซ่อม</a>
                </li>
                <?php if (!Session::has('login')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="show-report">ติดตามสถานะการรายงานทั้งหมด</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login">เข้าใช้งานสิทธิ์ผู้ดูแลระบบ</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="show-report">ตรวจสอบรายการแจ้งซ่อม</a>
                    </li>
                    <?php if (Session::get('role') === 'super_admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin-management">จัดการบัญชีผู้ดูแลระบบ</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>