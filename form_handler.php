<?php
/**
 * ============================================================================
 * ระบบวางแผนออกกำลังกาย (Exercise Planner) - PHP Form Handler
 * ผู้พัฒนา: ปราณัฐญา
 * ไฟล์: form_handler.php
 * คำอธิบาย: สคริปต์ PHP สำหรับรับค่าจาก Form ผ่าน HTTP POST, ทำ Server-side Validation,
 *           ป้องกันช่องโหว่ XSS ด้วย htmlspecialchars และแสดงผลลัพธ์ข้อมูลที่ส่งมา
 * ข้อกำหนด: 
 *   - Vanilla PHP 8.x (ไม่ใช้ Framework)
 *   - ยังไม่ใช้ MySQL หรือ Database ใดๆ
 *   - ไม่แอบอ้างว่าบันทึกลงฐานข้อมูลจริง (แจ้งเตือนความโปร่งใสว่าเป็น Server Memory)
 *   - รักษาหน้าตา UI และใช้ style.css เดิมของระบบ
 * ============================================================================
 */

// กำหนด Timezone ของประเทศไทย
date_default_timezone_set('Asia/Bangkok');

// ตัวแปรสำหรับเก็บรายการข้อผิดพลาดจากการตรวจสอบข้อมูล
$errors = [];

// ตรวจสอบ Request Method (ต้องส่งมาแบบ HTTP POST เท่านั้น)
$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// ตัวแปรสำหรับเก็บประเภทของฟอร์ม (เช่น login, create_plan, profile)
$formType = '';
$formTitle = '';
$submittedData = [];

if (!function_exists('clean_input')) {
    /**
     * ฟังก์ชันช่วยทำความสะอาดข้อมูลเบื้องต้น (Sanitization)
     * ตัดช่องว่างหน้า-หลัง และตัด backslashes
     */
    function clean_input($data) {
        if (is_array($data)) {
            return array_map('clean_input', $data);
        }
        return stripslashes(trim((string)$data));
    }
}

// ============================================================================
// การประมวลผลเมื่อส่งข้อมูลผ่าน HTTP POST
// ============================================================================
if ($isPost) {
    // ดึงประเภทฟอร์มที่ส่งมา
    $formType = isset($_POST['form_type']) ? clean_input($_POST['form_type']) : 'general';

    // ------------------------------------------------------------------------
    // กรณีที่ 1: ฟอร์มเข้าสู่ระบบ (Login Form)
    // ------------------------------------------------------------------------
    if ($formType === 'login') {
        $formTitle = 'ข้อมูลการเข้าสู่ระบบ (Login Form)';
        
        $username = isset($_POST['username']) ? clean_input($_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        // 1. ตรวจสอบชื่อผู้ใช้/อีเมล
        if ($username === '') {
            $errors['username'] = 'กรุณากรอกอีเมลหรือชื่อผู้ใช้งาน';
        } elseif (mb_strlen($username, 'UTF-8') < 3) {
            $errors['username'] = 'ชื่อผู้ใช้หรืออีเมลต้องมีความยาวอย่างน้อย 3 ตัวอักษร';
        }

        // 2. ตรวจสอบรหัสผ่าน
        if ($password === '') {
            $errors['password'] = 'กรุณากรอกรหัสผ่าน';
        } elseif (mb_strlen($password, 'UTF-8') < 6) {
            $errors['password'] = 'รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร';
        }

        // จัดเตรียมข้อมูลสำหรับแสดงผล (กรณีผ่านการตรวจสอบ)
        if (empty($errors)) {
            $submittedData = [
                'ประเภทการทำงาน' => 'เข้าสู่ระบบ (Authentication Simulation)',
                'ชื่อผู้ใช้ / อีเมล' => $username,
                'รหัสผ่านที่ส่งมา' => str_repeat('•', mb_strlen($password, 'UTF-8')) . ' (ความยาว ' . mb_strlen($password, 'UTF-8') . ' ตัวอักษร - ซ่อนเพื่อความปลอดภัย)',
                'สถานะการตรวจสอบ' => 'ผ่านเกณฑ์ตรวจสอบความถูกต้อง (Valid)',
                'เวลาที่ส่งข้อมูล (Server Time)' => date('d/m/Y H:i:s') . ' น.'
            ];
        }

    // ------------------------------------------------------------------------
    // กรณีที่ 2: ฟอร์มสร้างแผนออกกำลังกายใหม่ (Create Plan Form)
    // ------------------------------------------------------------------------
    } elseif ($formType === 'create_plan') {
        $formTitle = 'ข้อมูลแผนออกกำลังกายใหม่ (Create Plan Form)';

        $planName = isset($_POST['plan_name']) ? clean_input($_POST['plan_name']) : '';
        $planDate = isset($_POST['plan_date']) ? clean_input($_POST['plan_date']) : '';
        $planTime = isset($_POST['plan_time']) ? clean_input($_POST['plan_time']) : '';
        $selectedExercises = isset($_POST['selected_exercises']) ? clean_input($_POST['selected_exercises']) : '';
        $planNotes = isset($_POST['plan_notes']) ? clean_input($_POST['plan_notes']) : '';

        // 1. ตรวจสอบชื่อแผน
        if ($planName === '') {
            $errors['plan_name'] = 'กรุณาระบุชื่อแผนออกกำลังกาย';
        } elseif (mb_strlen($planName, 'UTF-8') < 3) {
            $errors['plan_name'] = 'ชื่อแผนต้องมีความยาวอย่างน้อย 3 ตัวอักษร';
        } elseif (mb_strlen($planName, 'UTF-8') > 100) {
            $errors['plan_name'] = 'ชื่อแผนต้องมีความยาวไม่เกิน 100 ตัวอักษร';
        }

        // 2. ตรวจสอบวันที่
        if ($planDate === '') {
            $errors['plan_date'] = 'กรุณาระบุวันที่สำหรับแผนออกกำลังกาย';
        } else {
            // ตรวจสอบรูปแบบวันที่เบื้องต้น (YYYY-MM-DD)
            $dateCheck = DateTime::createFromFormat('Y-m-d', $planDate);
            if (!$dateCheck || $dateCheck->format('Y-m-d') !== $planDate) {
                $errors['plan_date'] = 'รูปแบบวันที่ไม่ถูกต้อง (ต้องเป็น YYYY-MM-DD)';
            }
        }

        // 3. ตรวจสอบเวลา
        if ($planTime === '') {
            $errors['plan_time'] = 'กรุณาระบุเวลาที่เริ่มออกกำลังกาย';
        }

        // 4. ตรวจสอบหมายเหตุ (ถ้ามี ไม่ควรยาวเกินไป)
        if (mb_strlen($planNotes, 'UTF-8') > 500) {
            $errors['plan_notes'] = 'หมายเหตุเพิ่มเติมต้องมีความยาวไม่เกิน 500 ตัวอักษร';
        }

        // จัดเตรียมข้อมูลสำหรับแสดงผล
        if (empty($errors)) {
            $submittedData = [
                'ประเภทการทำงาน' => 'สร้างแผนออกกำลังกายใหม่ (Create Plan)',
                'ชื่อแผนออกกำลังกาย' => $planName,
                'วันที่กำหนด' => $planDate,
                'เวลาที่เริ่ม' => $planTime . ' น.',
                'ท่าออกกำลังกายที่เลือก' => $selectedExercises !== '' ? $selectedExercises : 'ไม่ได้ระบุท่าเฉพาะเจาะจง (แผนกิจกรรมทั่วไป)',
                'หมายเหตุเพิ่มเติม' => $planNotes !== '' ? $planNotes : '(ไม่มีหมายเหตุ)',
                'เวลาที่ส่งข้อมูล (Server Time)' => date('d/m/Y H:i:s') . ' น.'
            ];
        }

    // ------------------------------------------------------------------------
    // กรณีที่ 3: ฟอร์มโปรไฟล์และเป้าหมาย (Profile & Goals Form)
    // ------------------------------------------------------------------------
    } elseif ($formType === 'profile') {
        $formTitle = 'ข้อมูลโปรไฟล์และเป้าหมาย (Profile Form)';

        $profileName = isset($_POST['profile_name']) ? clean_input($_POST['profile_name']) : '';
        $profileEmail = isset($_POST['profile_email']) ? clean_input($_POST['profile_email']) : '';
        $profileGoal = isset($_POST['profile_goal']) ? clean_input($_POST['profile_goal']) : 'เพิ่มความแข็งแรง';
        $fitnessLevel = isset($_POST['fitness_level']) ? clean_input($_POST['fitness_level']) : 'เริ่มต้น';
        $preferredTime = isset($_POST['preferred_time']) ? clean_input($_POST['preferred_time']) : 'เย็น';
        $notifications = isset($_POST['notifications']) ? 'เปิดรับการแจ้งเตือน (Enabled)' : 'ปิดการแจ้งเตือน (Disabled)';

        // 1. ตรวจสอบชื่อ
        if ($profileName === '') {
            $errors['profile_name'] = 'กรุณาระบุชื่อของคุณ';
        } elseif (mb_strlen($profileName, 'UTF-8') < 2) {
            $errors['profile_name'] = 'ชื่อต้องมีความยาวอย่างน้อย 2 ตัวอักษร';
        }

        // 2. ตรวจสอบอีเมล
        if ($profileEmail === '') {
            $errors['profile_email'] = 'กรุณาระบุอีเมล';
        } elseif (!filter_var($profileEmail, FILTER_VALIDATE_EMAIL)) {
            $errors['profile_email'] = 'รูปแบบอีเมลไม่ถูกต้องตามมาตรฐาน';
        }

        // 3. ตรวจสอบ Whitelist ค่าของเป้าหมายและระดับ
        $validGoals = ['เพิ่มความแข็งแรง', 'เพิ่มความคล่องตัว', 'ดูแลสุขภาพทั่วไป'];
        if (!in_array($profileGoal, $validGoals, true)) {
            $profileGoal = 'ดูแลสุขภาพทั่วไป';
        }

        $validLevels = ['เริ่มต้น', 'ปานกลาง', 'ก้าวหน้า'];
        if (!in_array($fitnessLevel, $validLevels, true)) {
            $fitnessLevel = 'เริ่มต้น';
        }

        $validTimes = ['เช้า', 'กลางวัน', 'เย็น'];
        if (!in_array($preferredTime, $validTimes, true)) {
            $preferredTime = 'เย็น';
        }

        // จัดเตรียมข้อมูลสำหรับแสดงผล
        if (empty($errors)) {
            $submittedData = [
                'ประเภทการทำงาน' => 'อัปเดตข้อมูลโปรไฟล์และเป้าหมาย (Profile Update)',
                'ชื่อผู้ใช้งาน' => $profileName,
                'อีเมล' => $profileEmail,
                'เป้าหมายหลัก' => $profileGoal,
                'ระดับความพร้อมของร่างกาย' => $fitnessLevel,
                'ช่วงเวลาที่สะดวก' => $preferredTime,
                'การแจ้งเตือนตามตาราง' => $notifications,
                'เวลาที่ส่งข้อมูล (Server Time)' => date('d/m/Y H:i:s') . ' น.'
            ];
        }

    // ------------------------------------------------------------------------
    // กรณีที่ 4: ฟอร์มทั่วไป (General / Custom Form)
    // ------------------------------------------------------------------------
    } else {
        $formTitle = 'ข้อมูลที่ได้รับจาก Form ทั่วไป';
        
        if (empty($_POST)) {
            $errors['general'] = 'ไม่พบข้อมูลที่ส่งมาผ่าน HTTP POST';
        } else {
            foreach ($_POST as $key => $val) {
                if ($key === 'form_type') continue;
                $cleanKey = clean_input($key);
                $cleanVal = clean_input($val);
                if ($cleanVal === '') {
                    $errors[$cleanKey] = "ฟิลด์ '{$cleanKey}' ไม่ควรเป็นค่าว่าง";
                } else {
                    $submittedData[$cleanKey] = $cleanVal;
                }
            }
            $submittedData['เวลาที่ส่งข้อมูล (Server Time)'] = date('d/m/Y H:i:s') . ' น.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>ผลการประมวลผล PHP Form Handler - ระบบวางแผนออกกำลังกาย</title>
  <!-- Google Fonts เดียวกันกับ index.html -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Mali:wght@600;700&family=Pacifico&family=Prompt:wght@400;500;600;700;800&family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- สไตล์ชีตเดิมของระบบ (Mobile-first Responsive UI) -->
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* สไตล์เพิ่มเติมเฉพาะหน้าแสดงผล PHP โดยไม่กระทบ CSS หลัก */
    .php-result-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      border-radius: var(--radius-full);
      font-size: 12px;
      font-weight: 700;
    }
    .badge-success-php {
      background: #dcfce7;
      color: #166534;
      border: 1px solid #86efac;
    }
    .badge-error-php {
      background: #fee2e2;
      color: #991b1b;
      border: 1px solid #fca5a5;
    }
    .data-summary-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin: 12px 0;
      background: var(--bg-surface);
      border-radius: var(--radius-sm);
      overflow: hidden;
      border: 1px solid var(--border-color);
    }
    .data-summary-table tr:nth-child(even) {
      background-color: var(--bg-subtle);
    }
    .data-summary-table th, 
    .data-summary-table td {
      padding: 10px 12px;
      font-size: 13px;
      text-align: left;
      border-bottom: 1px solid var(--border-color);
    }
    .data-summary-table tr:last-child td {
      border-bottom: none;
    }
    .data-label-cell {
      font-weight: 600;
      color: var(--text-muted);
      width: 38%;
      vertical-align: top;
    }
    .data-value-cell {
      font-weight: 500;
      color: var(--text-main);
      word-break: break-word;
    }
    .error-list-box {
      background: var(--danger-light);
      border: 1px solid #f87171;
      border-radius: var(--radius-sm);
      padding: 14px;
      margin-bottom: 16px;
    }
    .error-list-box ul {
      margin-left: 20px;
      margin-top: 8px;
    }
    .error-list-box li {
      color: #991b1b;
      font-size: 13px;
      margin-bottom: 4px;
    }
    .php-info-pill {
      font-size: 11px;
      background: #eff6ff;
      color: #1d4ed8;
      padding: 2px 8px;
      border-radius: 4px;
      font-family: monospace;
    }
  </style>
</head>
<body>

  <!-- กรอบแอปพลิเคชันมือถือ (Mobile-First Container ตาม UI เดิม) -->
  <div class="app-container">

    <!-- แถบรอยบากหน้าจอมือถือจำลอง (Mobile Notch) -->
    <div class="mobile-notch-bar">
      <span class="notch-speaker"></span>
      <span class="notch-camera"></span>
    </div>

    <!-- แถบด้านบน: ระบุสถานะการทำงานของ PHP Backend อย่างโปร่งใส -->
    <div class="top-mock-banner" style="background: linear-gradient(90deg, #ec4899, #0ea5e9); color: white;">
      <div>
        <span class="banner-tag" style="background: white; color: var(--primary-dark); font-weight: 800;">PHP Backend</span>
        <span>ระบบประมวลผลข้อมูลฝั่ง Server ด้วย Vanilla PHP</span>
      </div>
      <a href="index.php" style="color: white; text-decoration: none; font-size: 11px; font-weight: 700; background: rgba(255,255,255,0.25); padding: 2px 8px; border-radius: 4px;">
        🏠 กลับหน้าหลัก
      </a>
    </div>

    <!-- ส่วนหัวของระบบ (App Header Bar) -->
    <header class="app-header">
      <div class="header-title-wrap">
        <span class="header-logo-icon">🏃‍♂️</span>
        <span class="header-app-name">Exercise Planner (PHP)</span>
      </div>
      <div class="header-actions">
        <a href="index.php" class="btn-icon" title="กลับหน้าแรก" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
          🏠
        </a>
      </div>
    </header>

    <!-- เนื้อหาหลัก (Main Content) -->
    <main class="main-content" style="padding: 16px;">

      <?php if (!$isPost): ?>
        <!-- กรณีผู้ใช้เปิดไฟล์ form_handler.php โดยตรงผ่านเบราว์เซอร์ (HTTP GET) -->
        <div class="screen-header">
          <h2 class="screen-title">ℹ️ PHP Form Handler</h2>
          <p class="screen-subtitle">สคริปต์นี้สร้างขึ้นเพื่อรอรับข้อมูลจากแบบฟอร์มด้วยเมธอด <code>HTTP POST</code></p>
        </div>

        <div class="card" style="margin-top: 10px;">
          <div style="text-align: center; padding: 20px 10px;">
            <div style="font-size: 48px; margin-bottom: 10px;">📬</div>
            <h3 style="font-size: 16px; margin-bottom: 6px;">ไม่พบข้อมูลส่งมาผ่าน HTTP POST</h3>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
              กรุณากรอกข้อมูลผ่านแบบฟอร์มในระบบ (เช่น ฟอร์มเข้าสู่ระบบ, ฟอร์มสร้างแผน หรือฟอร์มโปรไฟล์) แล้วกดปุ่มส่งข้อมูล
            </p>
            <div class="btn-group" style="flex-direction: column; gap: 8px;">
              <a href="index.php" class="btn btn-primary" style="text-decoration: none; text-align: center;">
                ← กลับสู่หน้าระบบหลัก (index.php)
              </a>
            </div>
          </div>
        </div>

        <!-- ฟอร์มทดสอบอย่างง่ายสำหรับผู้เริ่มต้น (Quick Test Form) -->
        <div class="card" style="margin-top: 16px;">
          <div class="card-title">
            <span>🧪 ฟอร์มทดสอบการรับค่า PHP (Direct Test)</span>
          </div>
          <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px;">
            คุณสามารถทดลองส่งข้อมูลทดสอบเพื่อดูการทำงานของ PHP Form Handler ได้ทันที:
          </p>
          <form action="form_handler.php" method="POST">
            <input type="hidden" name="form_type" value="create_plan">
            <div class="form-group">
              <label class="form-label">ชื่อแผนออกกำลังกาย</label>
              <input type="text" name="plan_name" class="form-control" value="แผนทดสอบ PHP ยามเช้า" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
              <div class="form-group">
                <label class="form-label">วันที่</label>
                <input type="date" name="plan_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">เวลา</label>
                <input type="time" name="plan_time" class="form-control" value="07:00" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">หมายเหตุ</label>
              <input type="text" name="plan_notes" class="form-control" value="ทดสอบส่งข้อมูลด้วย Vanilla PHP POST Method">
            </div>
            <button type="submit" class="btn btn-secondary" style="width: 100%;">
              ทดลองส่งข้อมูลผ่าน HTTP POST →
            </button>
          </form>
        </div>

      <?php elseif (!empty($errors)): ?>
        <!-- ================================================================
             กรณีที่ 1: ตรวจพบข้อผิดพลาดในการตรวจสอบข้อมูล (Validation Errors)
             ================================================================ -->
        <div class="screen-header">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <h2 class="screen-title" style="margin-bottom: 0;">ผลการตรวจสอบข้อมูล</h2>
            <span class="php-result-badge badge-error-php">❌ ข้อมูลไม่ผ่านเกณฑ์</span>
          </div>
          <p class="screen-subtitle">Server-Side Validation พบข้อมูลที่ไม่ถูกต้องตามข้อกำหนด</p>
        </div>

        <div class="error-list-box">
          <div style="font-weight: 700; font-size: 14px; color: #991b1b; display: flex; align-items: center; gap: 6px;">
            <span>⚠️</span>
            <span>พบ <?php echo count($errors); ?> ข้อผิดพลาดที่ต้องแก้ไขก่อนประมวลผล:</span>
          </div>
          <ul>
            <?php foreach ($errors as $field => $errMsg): ?>
              <li>
                <strong><?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>:</strong>
                <?php echo htmlspecialchars($errMsg, ENT_QUOTES, 'UTF-8'); ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="card">
          <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 14px;">
            💡 <strong>คำแนะนำ:</strong> กรุณากดย้อนกลับเพื่อกรอกข้อมูลที่ถูกต้องครบถ้วนตามเงื่อนไขที่กำหนด
          </p>
          <div class="btn-group">
            <button onclick="history.back()" class="btn btn-primary" style="flex: 1;">
              ← ย้อนกลับไปแก้ไขข้อมูล
            </button>
            <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center; text-decoration: none;">
              หน้าแรก
            </a>
          </div>
        </div>

      <?php else: ?>
        <!-- ================================================================
             กรณีที่ 2: ตรวจสอบข้อมูลสำเร็จ (Validation Success)
             ================================================================ -->
        <div class="screen-header">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <h2 class="screen-title" style="margin-bottom: 0;">รับข้อมูลสำเร็จ</h2>
            <span class="php-result-badge badge-success-php">✅ ผ่านการตรวจสอบ</span>
          </div>
          <p class="screen-subtitle"><?php echo htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <!-- กล่องแจ้งเตือนความโปร่งใสตามข้อกำหนด (Transparency Disclaimer) -->
        <div class="mock-transparency-note" style="border-left: 4px solid var(--warning); background: var(--warning-light); color: var(--warning-text); margin-bottom: 16px; padding: 12px 14px; border-radius: var(--radius-sm); font-size: 12px; line-height: 1.6;">
          ⚠️ <strong>ข้อกำหนดความโปร่งใสของระบบ:</strong><br>
          ข้อมูลนี้ได้รับการตรวจสอบความถูกต้องและประมวลผลผ่าน <strong>Vanilla PHP ฝั่ง Server บนหน่วยความจำชั่วคราว</strong> เรียบร้อยแล้ว<br>
          <strong>ห้ามอ้างว่าข้อมูลถูกบันทึกจริง:</strong> ระบบนี้<strong>ยังไม่มีการบันทึกลงใน MySQL หรือ Database ถาวรใดๆ</strong> (ข้อมูลที่แสดงด้านล่างเป็นการอ่านค่าจากตัวแปร <code>$_POST</code> โดยตรง)
        </div>

        <!-- การ์ดแสดงผลข้อมูลที่ผู้ใช้ส่งมา (ปลอดภัยจาก XSS ด้วย htmlspecialchars) -->
        <div class="card">
          <div class="card-title">
            <span>📋 ข้อมูลที่ผู้ใช้ส่งมา (PHP Display)</span>
            <span class="php-info-pill">HTTP POST</span>
          </div>

          <table class="data-summary-table">
            <tbody>
              <?php foreach ($submittedData as $label => $val): ?>
                <tr>
                  <td class="data-label-cell">
                    <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                  </td>
                  <td class="data-value-cell">
                    <!-- ป้องกัน XSS Injection 100% ด้วยฟังก์ชัน htmlspecialchars -->
                    <?php echo nl2br(htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8')); ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <!-- รายละเอียดทางเทคนิคฝั่ง Server สำหรับผู้เริ่มต้นศึกษา -->
          <div style="background: var(--bg-subtle); padding: 10px 12px; border-radius: var(--radius-sm); margin-top: 12px; font-size: 11px; color: var(--text-muted); border: 1px solid var(--border-color);">
            <div>🔧 <strong>ข้อมูลการส่งคำขอ (Request Metadata):</strong></div>
            <div style="margin-top: 4px;">• Method: <code><?php echo htmlspecialchars($_SERVER['REQUEST_METHOD'], ENT_QUOTES, 'UTF-8'); ?></code></div>
            <div>• Server Software: <code><?php echo htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'XAMPP Apache', ENT_QUOTES, 'UTF-8'); ?></code></div>
            <div>• PHP Version: <code><?php echo htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?></code></div>
            <div>• ป้องกัน XSS: <code>htmlspecialchars(..., ENT_QUOTES, 'UTF-8')</code></div>
          </div>

          <!-- ปุ่มการนำทางกลับ -->
          <div class="btn-group" style="margin-top: 16px;">
            <a href="index.php" class="btn btn-primary" style="flex: 1; text-align: center; text-decoration: none;">
              ← กลับสู่แอปพลิเคชัน (index.php)
            </a>
            <button onclick="history.back()" class="btn btn-outline" style="flex: 1;">
              ย้อนกลับ
            </button>
          </div>
        </div>

      <?php endif; ?>

    </main>

    <!-- แถบเมนูด้านล่าง (Bottom Navigation Bar สไตล์เดิม) -->
    <nav class="bottom-nav">
      <a href="index.php#screen-dashboard" class="nav-item" style="text-decoration: none; color: inherit;">
        <span class="nav-icon">🏠</span>
        <span class="nav-label">หน้าแรก</span>
      </a>
      <a href="index.php#screen-schedule" class="nav-item" style="text-decoration: none; color: inherit;">
        <span class="nav-icon">📅</span>
        <span class="nav-label">แผนของฉัน</span>
      </a>
      <a href="index.php#screen-exercises" class="nav-item" style="text-decoration: none; color: inherit;">
        <span class="nav-icon">🏃</span>
        <span class="nav-label">ท่าออกกำลัง</span>
      </a>
      <a href="index.php#screen-stats" class="nav-item" style="text-decoration: none; color: inherit;">
        <span class="nav-icon">📊</span>
        <span class="nav-label">สถิติ</span>
      </a>
      <a href="index.php#screen-profile" class="nav-item" style="text-decoration: none; color: inherit;">
        <span class="nav-icon">👤</span>
        <span class="nav-label">โปรไฟล์</span>
      </a>
    </nav>

  </div>

</body>
</html>
