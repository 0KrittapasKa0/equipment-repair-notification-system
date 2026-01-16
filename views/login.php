<?php include_once ("../config/Database.php");
include_once ("../controllers/login.php");
if (isset($_POST["username"]) && isset($_POST["password"])) {
    $lg = new Login(new Database());
    $lg->authenticate($_POST["username"], $_POST["password"]);
}
if (isset($_GET["logout"])) {
    $lg = new Login(new Database());
    $lg->logout();
}
?>
<?php $title = "เข้าใช้งานสิทธิ์ผู้ดูแลระบบ";
include_once ("../fragments/head.php"); ?>

<body style="background-color: #F5F5F5;">
    <link rel="stylesheet" href="assets/css/login-page.css">
    <?php include_once ("../fragments/header.php"); ?>
    <?php include_once ("../fragments/navbar.php"); ?>
    <div class="alert" style="background-color: #ECECEC;">
        <div class="container">
            <h6 class="bi bi-tools" style="color: #666666;">ระบบแจ้งซ่อมอุปกรณ์ / เข้าใช้งานสิทธิ์ผู้ดูแลระบบ</h6>
            <h2 class="bi bi-box-arrow-in-left" style="color: #666666;">เข้าใช้งานสิทธิ์ผู้ดูแลระบบ</h2>
        </div>
    </div>
    <div class="container w-100 w-lg-25 bg-white px-lg-5 p-4 mt-5 mb-5">
        <h3 class="bi bi-box-arrow-in-left mb-3">เข้าใช้งานสิทธิ์ผู้ดูแลระบบ</h3>
        <form action="" method="post">
            <div class="input-group mb-3">
                <span class="input-group-text bi bi-person"></span>
                <input class="form-control" type="text" name="username" id="username" placeholder="ชื่อผู้ใช้งาน">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text bi bi-key"></span>
                <input class="form-control" type="password" name="password" id="password" placeholder="รหัสผ่าน">
            </div>
            <input class="form-control text-white mb-1" type="submit" id="submit" value="เข้าสู่ระบบ" style="background-color: #2387CA; border: none; cursor: pointer;">
            <button type="button" class="btn btn-outline-info btn-sm w-100 mb-2" onclick="showDemoHelp()">
                <i class="bi bi-question-circle"></i> ข้อมูล Login สำหรับ Demo
            </button>
            <span class="text-danger text-center d-block">**เฉพาะผู้ดูแลที่เกี่ยวข้องเท่านั้น**</span>
            
            <script>
                function showDemoHelp() {
                    Swal.fire({
                        title: '<i class="bi bi-info-circle text-info"></i> ข้อมูล Login Demo',
                        html: `
                            <div style="text-align: left; padding: 10px;">
                                <h5 style="color: #2387CA; margin-bottom: 15px;">
                                    <i class="bi bi-person-badge"></i> บัญชีผู้ใช้สำหรับ Demo
                                </h5>
                                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 10px;">
                                    <p style="margin: 5px 0;"><strong><i class="bi bi-person"></i> Username:</strong> <code style="background: #e9ecef; padding: 3px 8px; border-radius: 4px;">AdminSuper</code></p>
                                    <p style="margin: 5px 0;"><strong><i class="bi bi-key"></i> Password:</strong> <code style="background: #e9ecef; padding: 3px 8px; border-radius: 4px;">demo123</code></p>
                                    <p style="margin: 5px 0;"><strong><i class="bi bi-shield-lock"></i> Role:</strong> <span style="color: #dc3545;">Super Admin</span></p>
                                </div>
                                <hr>
                                <h6 style="color: #666; margin-top: 15px;">
                                    <i class="bi bi-people"></i> บัญชีอื่นๆ (Password: demo123)
                                </h6>
                                <ul style="padding-left: 20px; color: #666; font-size: 14px;">
                                    <li><code>AdminIT</code> - Admin</li>
                                    <li><code>TechSupport</code> - Admin</li>
                                    <li><code>Maintenance</code> - Admin</li>
                                </ul>
                                <div style="background: #fff3cd; padding: 10px; border-radius: 5px; border-left: 4px solid #ffc107; margin-top: 15px;">
                                    <small style="color: #856404;">
                                        <i class="bi bi-exclamation-triangle"></i> 
                                        <strong>หมายเหตุ:</strong> นี่คือโปรเจกต์สาธิต (Demo Project)
                                    </small>
                                </div>
                            </div>
                        `,
                        width: 600,
                        confirmButtonText: '<i class="bi bi-check-circle"></i> เข้าใจแล้ว',
                        confirmButtonColor: '#2387CA',
                        showCloseButton: true
                    });
                }
            </script>
        </form>
    </div>
    <?php include_once ("../fragments/footer.php"); ?>
</body>

</html>