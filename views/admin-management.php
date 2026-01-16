<?php
$title = "จัดการบัญชีผู้ดูแลระบบ";
include_once("../fragments/head.php");
include_once("../includes/Session.php");
include_once("../config/Database.php");
include_once("../controllers/admin-management.php");


if (!Session::has('login') || Session::get('role') !== 'super_admin') {
    header('Location: login', true, 302);
    exit();
}

$db = Database::getInstance();
$adminMgmt = new AdminManagement($db);
$admins = $adminMgmt->getAllAdmins();
?>
<body style="background-color: #F5F5F5;">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.0/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.0/js/dataTables.min.js"></script>
    <?php include_once("../fragments/header.php"); ?>
    <?php include_once("../fragments/navbar.php"); ?>

    <div class="alert" style="background-color: #ECECEC;">
        <div class="container">
            <h6 class="bi bi-tools" style="color: #666666;">ระบบแจ้งซ่อมอุปกรณ์ / จัดการบัญชีผู้ดูแลระบบ</h6>
            <h2 class="bi bi-shield-lock" style="color: #666666;">จัดการบัญชีผู้ดูแลระบบ</h2>
        </div>
    </div>

    <div class="container bg-white p-lg-mb-0 p-lg-4 p-4 mt-2 mb-5">

        <div class="card mb-5">
            <div class="card-header table-primary">
                <h5 class="mb-0 bi bi-plus-circle">เพิ่มบัญชีผู้ดูแลระบบใหม่</h5>
            </div>
            <div class="card-body">
                <form id="addAdminForm">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="newUsername" class="form-label">ชื่อผู้ใช้ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="newUsername" name="username" placeholder="กรุณากรอกชื่อผู้ใช้" required>
                            <small class="text-muted">ต้องมีความยาว 3-100 ตัวอักษร</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="newPassword" class="form-label">รหัสผ่าน <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="newPassword" name="password" placeholder="กรุณากรอกรหัสผ่าน" required>
                            <small class="text-muted">ต้องมีความยาวอย่างน้อย 6 ตัวอักษร</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="newRole" class="form-label">บทบาท <span class="text-danger">*</span></label>
                            <select class="form-select" id="newRole" name="role" required>
                                <option value="admin">Admin ทั่วไป</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-secondary">
                        <i class="bi bi-plus-circle"></i> เพิ่มผู้ดูแลระบบ
                    </button>
                </form>
            </div>
        </div>


        <div class="card">
            <div class="card-header table-primary">
                <h5 class="mb-0 bi bi-list">รายชื่อผู้ดูแลระบบ (<?php echo count($admins); ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($admins)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="adminsTable">
                            <thead class="table-primary text-nowrap">
                                <tr>
                                    <th>ที่</th>
                                    <th>ชื่อผู้ใช้</th>
                                    <th>บทบาท</th>
                                    <th>วันที่สร้าง</th>
                                    <th>แก้ไขล่าสุด</th>
                                    <th>การกระทำ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($admins as $index => $admin): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($admin['username']); ?></strong>
                                            <?php if ($admin['user_id'] == Session::get('login')): ?>
                                                <span class="badge bg-success">ผู้ใช้ปัจจุบัน</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($admin['role'] === 'super_admin'): ?>
                                                <span class="badge bg-danger">Super Admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-info">Admin ทั่วไป</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($admin['created_at'])); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($admin['updated_at'])); ?></td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-gear"></i> จัดการ
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#changeRoleModal" onclick="setChangeRoleUserId(<?php echo $admin['user_id']; ?>, '<?php echo htmlspecialchars($admin['username']); ?>', '<?php echo htmlspecialchars($admin['role']); ?>')">
                                                            <i class="bi bi-shield-check"></i> เปลี่ยนบทบาท
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editPasswordModal" onclick="setEditUserId(<?php echo $admin['user_id']; ?>, '<?php echo htmlspecialchars($admin['username']); ?>')">
                                                            <i class="bi bi-key"></i> เปลี่ยนรหัส
                                                        </button>
                                                    </li>
                                                    <?php if ($admin['user_id'] != Session::get('login')): ?>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item text-danger" onclick="deleteAdmin(<?php echo $admin['user_id']; ?>, '<?php echo htmlspecialchars($admin['username']); ?>')">
                                                                <i class="bi bi-trash"></i> ลบ
                                                            </button>
                                                        </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info" role="alert">
                        <i class="bi bi-info-circle"></i> ไม่พบบัญชีผู้ดูแลระบบ
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <div class="modal fade" id="changeRoleModal" tabindex="-1" aria-labelledby="changeRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header table-primary">
                    <h5 class="modal-title" id="changeRoleModalLabel">
                        <i class="bi bi-shield-check"></i> เปลี่ยนบทบาท
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="changeRoleForm">
                        <input type="hidden" id="changeRoleUserId" value="">
                        <div class="mb-3">
                            <label for="changeRoleUsername" class="form-label">ชื่อผู้ใช้</label>
                            <input type="text" class="form-control" id="changeRoleUsername" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="changeRoleSelect" class="form-label">เลือกบทบาท <span class="text-danger">*</span></label>
                            <select class="form-select" id="changeRoleSelect" required>
                                <option value="admin">Admin ทั่วไป (ตรวจสอบรายงานเท่านั้น)</option>
                                <option value="super_admin">Super Admin (จัดการทั้งหมด)</option>
                            </select>
                            <small class="text-muted d-block mt-2">
                                <strong>Admin ทั่วไป:</strong> สามารถตรวจสอบและแก้ไขรายงานเท่านั้น<br>
                                <strong>Super Admin:</strong> สามารถจัดการบัญชีผู้ดูแลและตรวจสอบรายงาน
                            </small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="button" class="btn btn-secondary" onclick="changeRole()">
                        <i class="bi bi-check-circle"></i> บันทึก
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editPasswordModal" tabindex="-1" aria-labelledby="editPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header table-primary">
                    <h5 class="modal-title" id="editPasswordModalLabel">
                        <i class="bi bi-key"></i> เปลี่ยนรหัสผ่าน
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editPasswordForm">
                        <input type="hidden" id="editUserId" value="">
                        <div class="mb-3">
                            <label for="editUsername" class="form-label">ชื่อผู้ใช้</label>
                            <input type="text" class="form-control" id="editUsername" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="editNewPassword" class="form-label">รหัสผ่านใหม่ <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="editNewPassword" placeholder="กรุณากรอกรหัสผ่านใหม่" required>
                            <small class="text-muted">ต้องมีความยาวอย่างน้อย 6 ตัวอักษร</small>
                        </div>
                        <div class="mb-3">
                            <label for="editConfirmPassword" class="form-label">ยืนยันรหัสผ่าน <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="editConfirmPassword" placeholder="ยืนยันรหัสผ่าน" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="button" class="btn btn-secondary" onclick="updatePassword()">
                        <i class="bi bi-check-circle"></i> บันทึก
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php include_once("../fragments/footer.php"); ?>

    <script>

        document.getElementById('addAdminForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const username = document.getElementById('newUsername').value.trim();
            const password = document.getElementById('newPassword').value.trim();
            const role = document.getElementById('newRole').value.trim();

            if (!username || !password || !role) {
                alert('กรุณากรอกข้อมูลให้ครบถ้วน');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('username', username);
            formData.append('password', password);
            formData.append('role', role);

            fetch('controllers/admin-management.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Response text:', text);
                    throw new Error('Invalid JSON: ' + text.substring(0, 200));
                }
            }))
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    document.getElementById('addAdminForm').reset();
                    setTimeout(() => location.reload(), 500);
                } else {
                    alert('ข้อผิดพลาด: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('เกิดข้อผิดพลาดในการทำงาน: ' + error.message);
            });
        });

        
        function setChangeRoleUserId(userId, username, role) {
            document.getElementById('changeRoleUserId').value = userId;
            document.getElementById('changeRoleUsername').value = username;
            document.getElementById('changeRoleSelect').value = role;
        }

        
        function changeRole() {
            const userId = document.getElementById('changeRoleUserId').value;
            const newRole = document.getElementById('changeRoleSelect').value;

            if (!newRole) {
                alert('กรุณาเลือกบทบาท');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'changeRole');
            formData.append('user_id', userId);
            formData.append('new_role', newRole);

            fetch('controllers/admin-management.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Response text:', text);
                    throw new Error('Invalid JSON: ' + text.substring(0, 200));
                }
            }))
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('changeRoleModal')).hide();
                    setTimeout(() => location.reload(), 500);
                } else {
                    alert('ข้อผิดพลาด: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('เกิดข้อผิดพลาดในการทำงาน: ' + error.message);
            });
        }

        
        function setEditUserId(userId, username) {
            document.getElementById('editUserId').value = userId;
            document.getElementById('editUsername').value = username;
            document.getElementById('editNewPassword').value = '';
            document.getElementById('editConfirmPassword').value = '';
        }

        
        function updatePassword() {
            const userId = document.getElementById('editUserId').value;
            const newPassword = document.getElementById('editNewPassword').value.trim();
            const confirmPassword = document.getElementById('editConfirmPassword').value.trim();

            if (!newPassword || !confirmPassword) {
                alert('กรุณากรอกรหัสผ่านใหม่ทั้งสองช่อง');
                return;
            }

            if (newPassword !== confirmPassword) {
                alert('รหัสผ่านไม่ตรงกัน');
                return;
            }

            if (newPassword.length < 6) {
                alert('รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'updatePassword');
            formData.append('user_id', userId);
            formData.append('new_password', newPassword);

            fetch('controllers/admin-management.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Response text:', text);
                    throw new Error('Invalid JSON: ' + text.substring(0, 200));
                }
            }))
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('editPasswordModal')).hide();
                    setTimeout(() => location.reload(), 500);
                } else {
                    alert('ข้อผิดพลาด: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('เกิดข้อผิดพลาดในการทำงาน: ' + error.message);
            });
        }

        
        function deleteAdmin(userId, username) {
            if (!confirm(`คุณต้องการลบบัญชีผู้ดูแลระบบ "${username}" หรือไม่?`)) {
                return;
            }

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('user_id', userId);

            fetch('controllers/admin-management.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Response text:', text);
                    throw new Error('Invalid JSON: ' + text.substring(0, 200));
                }
            }))
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    setTimeout(() => location.reload(), 500);
                } else {
                    alert('ข้อผิดพลาด: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('เกิดข้อผิดพลาดในการทำงาน: ' + error.message);
            });
        }

        
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('adminsTable')) {
                $('#adminsTable').DataTable({
                    language: {
                        search: "ค้นหา:",
                        lengthMenu: "แสดง _MENU_ รายการต่อหน้า",
                        info: "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
                        infoEmpty: "ไม่มีรายการ",
                        infoFiltered: "(กรองจาก _MAX_ รายการทั้งหมด)",
                        zeroRecords: "ไม่พบข้อมูลที่ตรงกัน",
                        paginate: {
                            first: "หน้าแรก",
                            last: "หน้าสุดท้าย",
                            next: "ถัดไป",
                            previous: "ก่อนหน้า"
                        }
                    },
                    pageLength: 10,
                    order: [[2, 'desc']]
                });
            }
        });
    </script>
</body>
</html>
