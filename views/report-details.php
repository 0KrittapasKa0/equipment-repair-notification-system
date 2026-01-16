<?php 
include_once("../controllers/status-update.php");
include_once("../includes/Session.php");
$title = "โชว์ข้อมูลการแจ้งรายงาน";
include_once("../fragments/head.php");
include_once("../includes/StatusConvert.php");
include_once("../config/Database.php");

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID ไม่ถูกต้อง");
}

$sc = new StatusConvert();
$db = Database::getInstance();
$sql = "SELECT id, name, serial_number, device_type, room_number, image, description, report_date, report_time, status, inspector, note, date_fix FROM report WHERE id = ? LIMIT 1";
$stmt = $db->prepare($sql);
if (!$stmt) {
    die("ข้อผิดพลาดในการเตรียมคำสั่ง");
}
$stmt->bind_param('i', $id);
if (!$stmt->execute()) {
    die("ข้อผิดพลาดในการดำเนินการ");
}
$results = $stmt->get_result();
$row = $results->fetch_assoc();
$stmt->close();

if (!$row) {
    die("ไม่พบข้อมูลรายงาน");
}
?>

<body style="background-color: #F5F5F5;">
    <?php include_once("../fragments/header.php"); ?>
    <?php include_once("../fragments/navbar.php"); ?>
    <div class="alert" style="background-color: #ECECEC;">
        <div class="container">
            <h6 class="bi bi-tools" style="color: #666666;">ระบบแจ้งซ่อมอุปกรณ์ / ตารางแสดงข้อมูลการแจ้งซ่อม</h6>
            <h2 class="bi bi-pencil-square" style="color: #666666;">ตารางแสดงข้อมูลแจ้งซ่อมอุปกรณ์</h2>
        </div>
    </div>
    <div class="container bg-white p-lg-mb-0 p-lg-5 p-4 mt-2 mb-5">
        <h2 class="text-center bi bi-journal-text">รายละเอียดข้อมูลการแจ้งรายงานการซ่อม</h2>
        <hr>
        <div class="container-fluid border border-3 py-3">
            <div class="row">
                <div class="col-12 col-lg">
                    <div class="row g-1">
                        <div class="col-12 col-lg-12">
                            <h6 class="fw-bold d-inline">สถานะการรายงาน</h6> <span class="<?php echo $sc->textColor($row['status']); ?>">: <?php echo $sc->convertText($row['status']); ?></span>
                        </div>
                        <div class="col-12 col-lg-auto">
                            <h6 class="fw-bold d-inline">วันที่แจ้ง</h6> <span>: <?php echo htmlspecialchars($row['report_date']); ?></span>
                        </div>
                        <div class="col-12 col-lg-auto">
                            <h6 class="fw-bold d-inline">เวลาที่แจ้งรายงาน</h6> <span>: <?php echo htmlspecialchars($row['report_time']); ?></span>
                        </div>
                    </div>
                    <div class="row g-1">
                        <div class="col-12 col-lg-auto">
                            <h6 class="fw-bold d-inline">ชื่อ-นามสกุลผู้แจ้ง</h6> <span><?php echo htmlspecialchars($row['name']); ?></span>
                        </div>
                        <div class="col-12 col-lg-auto">
                            <h6 class="fw-bold d-inline">เลขห้องที่พบปัญหา</h6> <span>: <?php echo htmlspecialchars($row['room_number']); ?></span>
                        </div>
                        <div class="col-12 col-lg-auto">
                            <h6 class="fw-bold d-inline">หมายเลขครุภัณฑ์</h6> <span>: <?php echo htmlspecialchars($row['serial_number']); ?></span>
                        </div>
                        <div class="col-12 col-lg-auto">
                            <h6 class="fw-bold d-inline">ประเภทอุปกรณ์ที่มีปัญหา</h6> <span>: <?php echo htmlspecialchars($row['device_type']); ?></span>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-lg-12">
                            <h6 class="fw-bold d-inline">รายละเอียดปัญหา</h6> <span>: <?php echo empty($row['description']) ? "ไม่มี" : htmlspecialchars($row['description']); ?></span>
                        </div>
                    </div>
                </div>
                <div class="col align-content-center">
                    <?php if (isset($row['image']) && $row['image'] !== null && trim($row['image']) !== ''): ?>
                        <img src="assets/uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="รูปภาพแจ้งซ่อม" style="max-width: 150px; height: auto;" onerror="this.style.display='none'; document.getElementById('noImageMsg').style.display='block';">
                        <p class="text-muted" id="noImageMsg" style="display:none;">ไม่สามารถแสดงรูปภาพ</p>
                    <?php else: ?>
                        <p class="text-muted">ไม่มีการแนบรูปภาพ</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <hr>
        <?php if ($row['status'] == 0 && Session::has('login')): ?>
            <div class="container-fluid border border-3 py-3">
                <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <h4 class="bi bi-pen">รายงานการซ่อม</h4>
                            <label class="form-label">หมายเหตุ</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text bi bi-info-square"></span>
                                <textarea class="form-control" id="note" rows="4" name="note" maxlength="500"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-5 align-self-center">
                            <div class="row my-1">
                                <input type="text" name="id" id="id" value="<?php echo htmlspecialchars($row['id']); ?>" hidden>
                                <div class="col-lg-auto">
                                    <label class="form-label">สถานะ :</label>
                                    <input class="form-check-input" type="radio" name="status" value="1" required> <span class="text-success">แก้ไขแล้ว</span>
                                    <input class="form-check-input" type="radio" name="status" value="2" required> <span class="text-danger">ไม่สามารถแก้ไขได้</span>
                                </div>
                            </div>
                            <div class="row justify-content-center justify-content-lg-start">
                                <div class="col-auto">
                                    <input class="btn btn-primary" type="submit" value="บันทึก">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <hr>
        <?php elseif ($row['status'] != 0): ?>
            <div class="container-fluid border border-3 py-3">
                <div class="row">
                    <div class="col-12 col-lg-auto">
                        <h6 class="fw-bold d-inline">วันเวลาที่แก้ไข</h6> <span>: <?php echo htmlspecialchars($row['date_fix']); ?></span>
                    </div>
                    <div class="col-12 col-lg-auto">
                        <h6 class="fw-bold d-inline">ผู้แก้ไขปัญหา</h6> <span>: <?php echo htmlspecialchars($row['inspector']); ?></span>
                    </div>
                    <div class="col-12 col-lg-auto">
                        <h6 class="fw-bold d-inline">หมายเหตุ</h6> <span>: <?php echo empty($row['note']) ? "ไม่มี" : htmlspecialchars($row['note']); ?></span>
                    </div>
                </div>
            </div>
            <hr>
        <?php endif; ?>
    </div>
    <?php include_once ("../fragments/footer.php"); ?>
</body>
</html>
    <?php include_once("../fragments/footer.php"); ?>
    <script>
        let table = new DataTable('#myTable');
    </script>
</body>

</html>