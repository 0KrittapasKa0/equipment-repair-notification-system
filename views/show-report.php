<?php
$title = "เช็คข้อมูล";
include_once ("../fragments/head.php");
include_once ("../controllers/report-search.php");
?>
<body style="background-color: #F5F5F5;">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.0/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.0/js/dataTables.min.js"></script>
    <?php include_once ("../fragments/header.php"); ?>
    <?php include_once ("../fragments/navbar.php"); ?>
    <div class="alert" style="background-color: #ECECEC;">
        <div class="container">
            <h6 class="bi bi-tools" style="color: #666666;">ระบบแจ้งซ่อมอุปกรณ์ / ตารางแสดงข้อมูลการแจ้งซ่อม</h6>
            <h2 class="bi bi-pencil-square" style="color: #666666;">ตารางแสดงข้อมูลแจ้งซ่อมอุปกรณ์</h2>
        </div>
    </div>
    <div class="container bg-white py-3 px-5">
        <h2>ค้นหาข้อมูลการแจ้งซ่อม</h2>
        <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="get">
            <div class="row justify-content-center">
                <div class="col-11">
                    <div class="row align-items-center mb-3">
                        <div class="col-lg-1">
                            <label class="form-label" for="nameInformant">ชื่อผู้แจ้ง</label>
                        </div>
                        <div class="col-lg-3">
                            <input class="form-control" type="text" name="nameInformant" id="nameInformant"
                                value="<?php echo isset($_GET['nameInformant']) ? htmlspecialchars($_GET['nameInformant']) : ''; ?>">
                        </div>
                        <div class="col-auto">
                            <label class="form-label" for="roomNumber">เลขห้อง</label>
                        </div>
                        <div class="col-lg-2">
                            <input class="form-control" type="text" name="roomNumber" id="roomNumber"
                                value="<?php echo isset($_GET['roomNumber']) ? htmlspecialchars($_GET['roomNumber']) : ''; ?>">
                        </div>
                        <div class="col-auto">
                            <label class="form-label" for="status">สถานะ</label>
                        </div>
                        <div class="col-lg-2">
                            <select class="form-select" name="status" id="status">
                                <option value="" disabled <?php echo empty($_GET['status'] ?? '') ? 'selected' : ''; ?>>เลือกสถานะ</option>
                                <option value="0" <?php echo (isset($_GET['status']) && $_GET['status'] === '0') ? 'selected' : ''; ?>>รอดำเนินการ</option>
                                <option value="1" <?php echo (isset($_GET['status']) && $_GET['status'] === '1') ? 'selected' : ''; ?>>แก้ไขสำเร็จ</option>
                                <option value="2" <?php echo (isset($_GET['status']) && $_GET['status'] === '2') ? 'selected' : ''; ?>>ไม่สามารถแก้ไขได้</option>
                            </select>
                        </div>
                    </div>
                    <div class="row align-items-center mb-3">
                        <div class="col-lg-1">
                            <label for="startDate">วันที่</label>
                        </div>
                        <div class="col-lg-3">
                            <input class="form-control" type="date" name="startDate" id="startDate"
                                value="<?php echo isset($_GET['startDate']) ? htmlspecialchars($_GET['startDate']) : ''; ?>">
                        </div>
                        <div class="col-auto">
                            <label for="endDate">ถึงวันที่</label>
                        </div>
                        <div class="col-lg-3">
                            <input class="form-control" type="date" name="endDate" id="endDate"
                                value="<?php echo isset($_GET['endDate']) ? htmlspecialchars($_GET['endDate']) : ''; ?>">
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-1 align-self-center text-center text-lg-start">
                    <button class="btn btn-lg btn-secondary" type="submit" name="search"><span class="bi bi-search"></span> ค้นหา</button>
                </div>
            </div>
        </form>
    </div>
    <div class="container bg-white p-lg-mb-0 p-lg-4 p-4 mt-2 mb-5">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="reportingTable">
                <thead class="table-primary text-nowrap">
                    <tr>
                        <th scope="col">ลำดับ</th>
                        <th scope="col">ชื่อ - นามสกุล (ผู้แจ้ง)</th>
                        <th scope="col">เลขห้อง</th>
                        <th scope="col">วัน-เวลาที่แจ้งเรื่อง</th>
                        <th scope="col">สถานะ</th>
                        <th scope="col">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include_once ("../includes/StatusConvert.php");
                    $sc = new StatusConvert();
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <th scope="row"><?php echo htmlspecialchars($row['id']); ?></th>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['report_date'] . ' ' . $row['report_time']); ?></td>
                            <td>
                                <span class="<?php echo $sc->backgroundColor($row['status']); ?> badge p-2">
                                    <?php echo $sc->convertText($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn btn-primary text-nowrap"
                                    href="report-details?id=<?php echo htmlspecialchars($row['id']); ?>">ตรวจสอบ</a>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php include_once ("../fragments/footer.php"); ?>
    <script src="assets/js/dataTablesConfig.js"></script>
    <script src="assets/js/changeColorSelect.js"></script>
</body>
</html>