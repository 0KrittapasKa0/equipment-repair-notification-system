<?php
declare(strict_types=1);

define('UPLOAD_DIR', '../assets/uploads/');
define('MAX_FILE_SIZE', 15 * 1024 * 1024);
define('ALLOWED_MIME_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/heic', 'image/heif']);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'heic']);

function ensureUploadDirectory(): void
{
    if (!is_dir(UPLOAD_DIR)) {
        if (!mkdir(UPLOAD_DIR, 0755, true)) {
            throw new Exception('ไม่สามารถสร้างโฟลเดอร์อัปโหลด');
        }
    }
    
    if (!is_writable(UPLOAD_DIR)) {
        throw new Exception('ไม่มีสิทธิ์การเขียนในโฟลเดอร์อัปโหลด');
    }
}

function validateUploadFile(array $file): string
{
    if (!isset($file) || !isset($file['tmp_name']) || !isset($file['name'])) {
        throw new Exception('ไฟล์ไม่ได้ถูกส่งมา');
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'ไฟล์ใหญ่เกินขนาดที่ระบบอนุญาต',
            UPLOAD_ERR_FORM_SIZE => 'ไฟล์ใหญ่เกินขนาดที่ฟอร์มระบุ',
            UPLOAD_ERR_PARTIAL => 'ไฟล์อัปโหลดไม่สมบูรณ์',
            UPLOAD_ERR_NO_FILE => 'ไม่มีไฟล์ถูกส่งมา',
            UPLOAD_ERR_NO_TMP_DIR => 'ไม่พบโฟลเดอร์ชั่วคราว',
            UPLOAD_ERR_CANT_WRITE => 'ไม่สามารถเขียนไฟล์ลงดิสก์',
            UPLOAD_ERR_EXTENSION => 'ส่วนขยายไฟล์ถูกบล็อก'
        ];
        $message = $errors[$file['error']] ?? 'เกิดข้อผิดพลาดในการอัปโหลด';
        throw new Exception($message);
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception('ขนาดรูปใหญ่เกินไป (สูงสุด 15MB)');
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_MIME_TYPES)) {
        throw new Exception('รองรับไฟล์รูป JPG, JPEG, PNG, GIF และ HEIC เท่านั้น');
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        throw new Exception('นามสกุลไฟล์ไม่ได้รับอนุญาต');
    }
    
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new Exception('ไฟล์ไม่ใช่รูปภาพที่ถูกต้อง');
    }
    
    return $extension;
}

function generateUniqueFilename(string $extension): string
{
    return time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}

try {
    ensureUploadDirectory();
    
    if (!isset($_FILES["file_name"])) {
        throw new Exception('ไม่พบไฟล์ที่ต้องการอัปโหลด');
    }
    
    $extension = validateUploadFile($_FILES["file_name"]);
    $filename = generateUniqueFilename($extension);
    $uploadPath = UPLOAD_DIR . $filename;
    
    if (!move_uploaded_file($_FILES["file_name"]["tmp_name"], $uploadPath)) {
        throw new Exception('เกิดข้อผิดพลาดในการบันทึกไฟล์');
    }
    
    chmod($uploadPath, 0644);
    $_FILES["file_name"]["name"] = $filename;
    return $filename;
    
} catch (Exception $e) {
    error_log('Upload Error: ' . $e->getMessage());
    throw $e;
}
?>
