<?php 
$title = "ฟอร์มรายงานแจ้งซ่อม";
include_once ("../fragments/head.php");
include_once ("../includes/SecurityValidator.php");
?>

<body style="background-color: #F5F5F5;">
    <?php include_once ("../fragments/header.php"); ?>
    <?php include_once ("../fragments/navbar.php"); ?>
    <div class="alert" style="background-color: #ECECEC;">
        <div class="container">
            <h6 class="bi bi-tools" style="color: #666666;">ระบบแจ้งซ่อมอุปกรณ์ / ฟอร์มรายงานแจ้งซ่อม</h6>
            <h2 class="bi bi-pencil-square" style="color: #666666;">ฟอร์มรายงาน แจ้งซ่อมอุปกรณ์</h2>
        </div>
    </div>
    <div class="container">
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
            try {
                include_once("../controllers/report.php");
                $name = SecurityValidator::getPost('name');
                $serial_number = SecurityValidator::getPost('serial_number');
                $device_type = SecurityValidator::getPost('device_type');
                $room_number = SecurityValidator::getPost('room_number');
                $description = SecurityValidator::getPost('description');
                
                if (empty($name) || empty($device_type) || empty($room_number)) {
                    throw new Exception('กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน');
                }

                if (!SecurityValidator::isValidLength($name, 1, 255) || !SecurityValidator::isValidLength($description, 0, 1000)) {
                    throw new Exception('ข้อมูลบางส่วนยาวเกินไป');
                }
                
                $image = '';
                if (isset($_FILES['file_name']) && $_FILES['file_name']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $image = include_once("../includes/upload.php");
                    if (empty($image)) {
                        $image = '';
                    }
                }
                
                $report = new Report($name, $serial_number, $device_type, $room_number, $image, $description);
                $report->insert();
            } catch (Exception $e) {
                echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>";
                echo htmlspecialchars($e->getMessage());
                echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
                echo "</div>";
            }
        }
        ?>
    </div>
    <div class="container bg-white p-lg-mb-0 p-lg-5 p-4 mt-2 mb-5">
        <h2>รายละเอียดแจ้งซ่อมอุปกรณ์</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="row align-items-center">
                <div class="col-lg col-12">
                    <label class="form-label" for="name">ชื่อ - นามสกุล (ผู้แจ้ง)<span class="text-danger">*</span></label>
                    <div class="input-group mb-3">
                        <span class="input-group-text bi bi-person"></span>
                        <input type="text" class="form-control" name="name" id="name" placeholder="กรอกข้อมูล ชื่อ-นามสกุล" maxlength="255" required>
                    </div>
                </div>
                <div class="col-lg col-12">
                    <label class="form-label" for="serial_number">เลขครุภัณฑ์อุปกรณ์</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text bi bi-keyboard"></span>
                        <input type="text" class="form-control" name="serial_number" id="serial_number" placeholder="ป้อนเลขครุภัณฑ์" maxlength="100">
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-4 col-12">
                    <label class="form-label" for="device_type">ประเภทอุปกรณ์<span class="text-danger">*</span></label>
                    <div class="input-group mb-3">
                        <select class="form-select" name="device_type" id="device_type" required>
                            <option value="" disabled selected>เลือกประเภทรายการอุปกรณ์ </option>
                            <option value="เมาส์">เมาส์</option>
                            <option value="คีย์บอร์ด">คีย์บอร์ด</option>
                            <option value="มอนิเตอร์">มอนิเตอร์</option>
                            <option value="คอมพิวเตอร์">คอมพิวเตอร์</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <label class="form-label" for="room_number">เลขห้องที่พบเจอปัญหา<span class="text-danger">*</span></label>
                    <div class="input-group mb-3">
                        <span class="input-group-text bi bi-door-open"></span>
                        <input type="text" class="form-control" name="room_number" id="room_number" placeholder="ป้อนเลขห้อง" maxlength="50" required>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <label class="form-label" for="file_name">แนบรูปเพิ่มเติม</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text bi bi-file-earmark-arrow-up"></span>
                        <input type="file" class="form-control" name="file_name" id="file_name" accept="image/*">
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col">
                    <label class="form-label" for="description">รายละเอียดปัญหาที่พบ</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text bi bi-exclamation-triangle"></span>
                        <textarea class="form-control" id="description" rows="4" name="description" maxlength="1000"></textarea>
                    </div>
                </div>
            </div>
            <button class="btn btn-success btn-lg" name="send" type="submit">ส่งเรื่อง</button>
        </form>
    </div>
    <?php include_once ("../fragments/footer.php"); ?>
</body>
</html>