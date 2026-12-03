<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>ระบบวางแผนออกกำลังกาย (Exercise Planner)</title>
  <!-- Google Fonts: Pacifico, Mali, Prompt & Sarabun -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Mali:wght@600;700&family=Pacifico&family=Prompt:wght@400;500;600;700;800&family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- กรอบแอปพลิเคชัน (Mobile-First Container) -->
  <div class="app-container">

    <!-- ลำโพงและกล้องหน้าจำลองมุมมองมือถือ (Mobile Notch / Speaker) -->
    <div class="mobile-notch-bar">
      <span class="notch-speaker"></span>
      <span class="notch-camera"></span>
    </div>

    <!-- แถบแจ้งเตือนระดับบนสุด: ปฏิบัติตามข้อกำหนด ห้ามอ้างว่าบันทึกลง Database จริง -->
    <div class="top-mock-banner">
      <div>
        <span class="banner-tag" style="background: #0ea5e9;">PHP Backend Active</span>
        <span>เชื่อมต่อ Vanilla PHP Form Handler (ยังไม่มี Database ตามข้อกำหนด)</span>
      </div>
      <button id="btn-toggle-view" class="btn btn-outline btn-sm" style="padding: 2px 8px; font-size: 11px; background: white;">
        🖥️ โหมดขยาย
      </button>
    </div>

    <!-- ส่วนหัวของระบบ (App Header Bar) -->
    <header class="app-header" id="app-header">
      <div class="header-title-wrap">
        <span class="header-logo-icon">🏃‍♂️</span>
        <span class="header-app-name">Exercise Planner</span>
      </div>
      <div class="header-actions">
        <button class="btn-icon" title="การแจ้งเตือนตามตาราง (FR-09)" onclick="alert('🔔 การแจ้งเตือน: ถึงเวลาออกกำลังกายตามแผนเย็นเวลา 17:00 น. (ระบบจำลอง)')">
          🔔
        </button>
        <button class="btn-icon" title="ออกจากระบบ / สลับบัญชี" onclick="navigateTo('screen-login')">
          🚪
        </button>
      </div>
    </header>

    <!-- ป้ายแจ้งเตือนผลการจำลองการทำงาน (Mock Action Feedback Banner) -->
    <div class="mock-status-banner" id="mock-status-banner">
      <span class="banner-icon">ℹ️</span>
      <div id="mock-banner-text">
        <!-- ข้อความแจ้งเตือนจำลองจะถูกแทรกที่นี่ -->
      </div>
    </div>

    <!-- ส่วนเนื้อหาหลักและหน้าจอต่างๆ (Main Content Views) -->
    <main class="main-content">

      <!-- ===================================================================
           หน้าจอ 1: หน้าเริ่มต้น / เข้าสู่ระบบ (Screen 1: Welcome & Start Screen)
           ธีมสีชมพูฟ้าขาว ทันสมัยตามแบบดีไซน์อ้างอิง
           =================================================================== -->
      <section id="screen-login" class="screen-view active">
        <div class="welcome-screen-container">
          
          <!-- ของตกแต่งลอยทรงพาสเทลตามแบบดีไซน์ (Decorative Pastel Blobs) -->
          <div class="deco-blob deco-blob-blue" aria-hidden="true"></div>
          <div class="deco-blob deco-blob-yellow" aria-hidden="true"></div>
          <div class="deco-blob deco-blob-purple" aria-hidden="true"></div>

          <!-- ส่วนภาพประกอบหลัก: หญิงสาวออกกำลังกายยกดัมเบลล์ (Hero Vector Illustration) -->
          <div class="fitness-hero-illustration">
            <div class="hero-glow-aura"></div>
            <svg class="fitness-avatar-svg" viewBox="0 0 280 280" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="สาวออกกำลังกายยกดัมเบลล์">
              <defs>
                <radialGradient id="auraGradient" cx="50%" cy="50%" r="50%">
                  <stop offset="0%" stop-color="#fff9f3" stop-opacity="1"/>
                  <stop offset="70%" stop-color="#fef3c7" stop-opacity="0.8"/>
                  <stop offset="100%" stop-color="#fef3c7" stop-opacity="0"/>
                </radialGradient>
                <linearGradient id="skinGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                  <stop offset="0%" stop-color="#fff1ed"/>
                  <stop offset="100%" stop-color="#ffdcd4"/>
                </linearGradient>
                <linearGradient id="hairGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#9a5240"/>
                  <stop offset="100%" stop-color="#733324"/>
                </linearGradient>
                <linearGradient id="pinkTopGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#ff75a0"/>
                  <stop offset="50%" stop-color="#f472b6"/>
                  <stop offset="100%" stop-color="#ec4899"/>
                </linearGradient>
                <linearGradient id="dumbbellGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#475569"/>
                  <stop offset="100%" stop-color="#1e293b"/>
                </linearGradient>
              </defs>

              <!-- Aura Background Glow -->
              <circle cx="140" cy="140" r="95" fill="url(#auraGradient)" />

              <!-- Ponytail (High hair behind) -->
              <g id="ponytail">
                <!-- Hair tie -->
                <ellipse cx="154" cy="74" rx="8" ry="6" fill="#f472b6" stroke="#3b1f18" stroke-width="2"/>
                <!-- Hair bunch flowing up and right -->
                <path d="M154,72 C168,54 192,54 204,70 C214,84 212,106 198,128 C190,140 180,148 174,152 C172,145 180,126 186,108 C190,92 182,78 170,76 Z" 
                      fill="url(#hairGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Inner hair flow line -->
                <path d="M188,78 C202,96 204,118 196,136 C190,126 194,106 186,92" 
                      fill="none" stroke="#5a261c" stroke-width="2" stroke-linecap="round"/>
              </g>

              <!-- Neck -->
              <path d="M131,108 L131,128 C131,135 149,135 149,128 L149,108 Z" 
                    fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>

              <!-- Shoulders and Torso base -->
              <path d="M106,144 C116,134 125,130 140,130 C155,130 164,134 174,144 L180,185 C176,215 170,240 166,258 L114,258 C110,240 104,215 100,185 Z" 
                    fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>

              <!-- Collarbones -->
              <path d="M126,134 C132,137 137,136 140,136" fill="none" stroke="#e4a496" stroke-width="2" stroke-linecap="round"/>
              <path d="M154,134 C148,137 143,136 140,136" fill="none" stroke="#e4a496" stroke-width="2" stroke-linecap="round"/>

              <!-- Left Arm (Holding Dumbbell) -->
              <g id="left-arm-dumbbell">
                <!-- Upper arm -->
                <path d="M110,144 C95,155 84,170 90,190 C95,204 108,202 114,190 L118,158 Z" 
                      fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Forearm rising towards shoulder -->
                <path d="M90,190 C84,175 90,148 105,126 C112,118 122,125 117,138 C108,155 104,175 108,190 Z" 
                      fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Hand wrapping dumbbell bar -->
                <path d="M101,124 C104,118 114,118 117,124 C120,130 115,136 109,136 C103,136 99,130 101,124 Z" 
                      fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2"/>
                <!-- Dumbbell -->
                <!-- Connecting Steel Bar -->
                <rect x="78" y="125" width="50" height="7" rx="3.5" 
                      fill="#94a3b8" stroke="#334155" stroke-width="2" transform="rotate(-18 103 128)"/>
                <!-- Left Weight Disk -->
                <rect x="71" y="112" width="14" height="32" rx="6" 
                      fill="url(#dumbbellGrad)" stroke="#1e293b" stroke-width="2.5" transform="rotate(-18 78 128)"/>
                <!-- Right Weight Disk -->
                <rect x="121" y="112" width="14" height="32" rx="6" 
                      fill="url(#dumbbellGrad)" stroke="#1e293b" stroke-width="2.5" transform="rotate(-18 128 128)"/>
                <!-- Workout Sparkle / Energy Marks -->
                <line x1="68" y1="106" x2="60" y2="100" stroke="#f472b6" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="80" y1="96" x2="80" y2="86" stroke="#f472b6" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="92" y1="102" x2="98" y2="94" stroke="#f472b6" stroke-width="2.5" stroke-linecap="round"/>
              </g>

              <!-- Pink Sports Crop Top -->
              <g id="sports-top">
                <!-- Straps -->
                <path d="M116,138 L124,134 L128,155 L119,156 Z" fill="#ff75a0" stroke="#3b1f18" stroke-width="2"/>
                <path d="M164,138 L156,134 L152,155 L161,156 Z" fill="#ff75a0" stroke="#3b1f18" stroke-width="2"/>
                <!-- Bra Cup & Band -->
                <path d="M112,154 C124,146 135,152 140,154 C145,152 156,146 168,154 C174,160 174,178 170,196 C158,199 140,200 122,199 C116,198 110,178 112,154 Z" 
                      fill="url(#pinkTopGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Contour detail -->
                <path d="M140,155 L140,197" fill="none" stroke="#fce7f3" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="3,2"/>
              </g>

              <!-- Midriff (Waist & Navel) -->
              <path d="M116,199 C128,203 152,203 164,199 L168,228 C152,231 128,231 112,228 Z" 
                    fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
              <ellipse cx="140" cy="216" rx="1.5" ry="2.5" fill="#e4a496"/>

              <!-- Dark Charcoal Gym Shorts/Leggings Waistband -->
              <path d="M112,228 C128,231 152,231 168,228 L172,260 L108,260 Z" 
                    fill="#27272a" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
              <path d="M113,235 C128,238 152,238 167,235" fill="none" stroke="#52525b" stroke-width="2"/>

              <!-- Right Arm (Hand Resting on Hip) -->
              <g id="right-arm">
                <path d="M166,144 C182,158 196,178 194,200 C192,212 181,218 172,212 L163,196 C170,186 174,168 162,154 Z" 
                      fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Hand resting gracefully on waist -->
                <path d="M172,212 C162,218 150,220 146,214 C144,208 152,204 160,202 L174,198 Z" 
                      fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
              </g>

              <!-- Head & Face -->
              <g id="head">
                <!-- Face Contour -->
                <path d="M125,75 C125,58 155,58 155,75 C158,95 152,112 140,116 C128,112 122,95 125,75 Z" 
                      fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Ear & Stud -->
                <path d="M122,84 C119,84 117,88 119,93 C121,96 123,96 124,92 Z" 
                      fill="url(#skinGrad)" stroke="#3b1f18" stroke-width="2"/>
                <circle cx="120" cy="91" r="1.5" fill="#ff4b82"/>

                <!-- Anime Happy Curved Eyes -->
                <path d="M129,85 C132,81 137,81 139,85" fill="none" stroke="#3b1f18" stroke-width="2.4" stroke-linecap="round"/>
                <path d="M143,85 C145,81 150,81 152,85" fill="none" stroke="#3b1f18" stroke-width="2.4" stroke-linecap="round"/>
                <line x1="139" y1="84" x2="142" y2="82" stroke="#3b1f18" stroke-width="2" stroke-linecap="round"/>
                <line x1="152" y1="84" x2="155" y2="82" stroke="#3b1f18" stroke-width="2" stroke-linecap="round"/>

                <!-- Delicate Eyebrows -->
                <path d="M128,78 C131,75 136,75 139,78" fill="none" stroke="#733324" stroke-width="2" stroke-linecap="round"/>
                <path d="M143,78 C146,75 151,75 153,78" fill="none" stroke="#733324" stroke-width="2" stroke-linecap="round"/>

                <!-- Cute Nose -->
                <path d="M141,88 C140,91 142,92 143,92" fill="none" stroke="#e4a496" stroke-width="2" stroke-linecap="round"/>

                <!-- Rosy Cheeks Blush -->
                <ellipse cx="127" cy="93" rx="5" ry="3.2" fill="#ff8ba7" opacity="0.6"/>
                <ellipse cx="153" cy="93" rx="5" ry="3.2" fill="#ff8ba7" opacity="0.6"/>

                <!-- Sweet Smile -->
                <path d="M136,98 C139,103 143,103 146,98" fill="none" stroke="#e11d48" stroke-width="2.4" stroke-linecap="round"/>

                <!-- Hair Front & Bangs -->
                <path d="M124,75 C124,58 135,48 148,50 C158,52 162,64 160,76 C155,68 148,66 140,66 C132,66 126,71 124,75 Z" 
                      fill="url(#hairGrad)" stroke="#3b1f18" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M124,74 C132,78 138,82 144,80 C140,75 138,72 135,69 Z" 
                      fill="url(#hairGrad)" stroke="#3b1f18" stroke-width="2"/>
                <!-- Side framing locks -->
                <path d="M124,78 C122,86 122,96 124,104 C126,98 127,88 125,80 Z" 
                      fill="url(#hairGrad)" stroke="#3b1f18" stroke-width="2"/>
                <path d="M156,76 C158,86 158,98 156,108 C154,98 154,86 155,78 Z" 
                      fill="url(#hairGrad)" stroke="#3b1f18" stroke-width="2"/>
              </g>
            </svg>
          </div>

          <!-- โลโก้และชื่อแอปพลิเคชัน (Fitness Branding) -->
          <div class="fitness-branding">
            <h1 class="fitness-title-logo">Fitness</h1>
            <div class="fitness-pill-badge">
              <span>Plan Exercise. Be Healthy</span>
            </div>
            <p class="fitness-app-desc">ระบบวางแผนออกกำลังกายและติดตามสุขภาพ</p>
          </div>

          <!-- ปุ่มเริ่มต้นใช้งาน (Primary Action Button) -->
          <div class="welcome-actions">
            <button type="button" id="btn-quick-start" class="btn-start-fitness" onclick="quickStartApp()">
              <span>เริ่มต้นใช้งาน</span>
              <span class="btn-start-icon">✨</span>
            </button>
            
            <div class="welcome-toggle-login">
              <button type="button" id="btn-toggle-login-form" class="btn-link-login" onclick="toggleLoginForm()">
                👤 หรือเข้าสู่ระบบด้วยบัญชี (Login) ▼
              </button>
            </div>
          </div>

          <!-- กล่องฟอร์มเข้าสู่ระบบ (Sleek Collapsible Card) -->
          <div id="collapsible-login-card" class="login-card-container" style="display: none;">
            <div class="card login-form-card">
              <div class="login-card-header">
                <h3>เข้าสู่ระบบผู้ใช้งาน</h3>
                <p>กรอกข้อมูลเพื่อจำลองการเข้าใช้งานระบบ</p>
              </div>

              <form id="form-login" action="form_handler.php" method="POST" novalidate>
                <input type="hidden" name="form_type" value="login">
                <div class="form-group">
                  <label class="form-label" for="login-username">อีเมล หรือ ชื่อผู้ใช้</label>
                  <input type="text" id="login-username" name="username" class="form-control" placeholder="เช่น pranatya@example.com" value="pranatya@example.com" required>
                  <div class="feedback-error">กรุณากรอกอีเมลหรือชื่อผู้ใช้งาน</div>
                </div>

                <div class="form-group">
                  <label class="form-label" for="login-password">รหัสผ่าน</label>
                  <input type="password" id="login-password" name="password" class="form-control" placeholder="กรอกรหัสผ่านอย่างน้อย 6 ตัวอักษร" value="123456" required minlength="6">
                  <div class="feedback-error">รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร</div>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 10px; width: 100%;">
                  เข้าสู่ระบบ (ส่งข้อมูลไปยัง PHP Server) 🚀
                </button>

                <div class="login-helper-links">
                  <a href="javascript:void(0)" onclick="alert('ℹ️ หน้าระบบสมัครสมาชิกจำลอง: สามารถเข้าสู่ระบบด้วยข้อมูลทดสอบด้านบนได้ทันที')">สมัครสมาชิกใหม่</a>
                  <a href="javascript:void(0)" onclick="alert('ℹ️ ระบบจำลอง: รหัสผ่านทดสอบคือ 123456')">ลืมรหัสผ่าน?</a>
                </div>
              </form>
            </div>
          </div>

          <!-- หมายเหตุการจำลอง Frontend Mock -->
          <div class="mock-transparency-note">
            💡 <strong>หมายเหตุ:</strong> ระบบจำลองการประมวลผลบนหน่วยความจำชั่วคราว (Frontend Mock) กด <em>"เริ่มต้นใช้งาน"</em> เพื่อเข้าสู่หน้าหลักได้ทันที
          </div>

          <!-- คลื่นสีชมพูสองชั้นและชีพจรหัวใจ (Bottom Waves with Heartbeat ECG) -->
          <div class="welcome-bottom-wave-wrap">
            <svg class="welcome-bottom-wave-svg" viewBox="0 0 480 160" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <linearGradient id="wavePinkGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                  <stop offset="0%" stop-color="#ff75a0"/>
                  <stop offset="50%" stop-color="#f472b6"/>
                  <stop offset="100%" stop-color="#ff85ad"/>
                </linearGradient>
              </defs>
              
              <!-- คลื่นชั้นบนสีชมพูอ่อน (Layer 1: Light Pastel Pink) -->
              <path d="M0,60 C140,25 260,95 480,45 L480,160 L0,160 Z" fill="rgba(244, 114, 182, 0.45)"/>
              
              <!-- คลื่นชั้นล่างสีชมพูสดใส (Layer 2: Main Vibrant Pink Wave) -->
              <path d="M0,85 C150,55 310,105 480,75 L480,160 L0,160 Z" fill="url(#wavePinkGrad)"/>

              <!-- ชีพจรหัวใจสีขาวพร้อมไอคอนหัวใจ (White ECG Pulse + Heart Shape) -->
              <g transform="translate(170, 96)">
                <!-- เส้นกราฟหัวใจเต้น ECG Line -->
                <path d="M0,25 L75,25 L85,12 L93,38 L103,6 L112,34 L121,25 L138,25" 
                      fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <!-- รูปหัวใจเชื่อมต่อด้านขวา ♡ -->
                <path d="M138,25 C138,15 150,8 160,18 C170,8 182,15 182,25 C182,38 160,50 160,52 C160,50 138,38 138,25 Z" 
                      fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
              </g>
            </svg>
          </div>

        </div>
      </section>

      <!-- ===================================================================
           หน้าจอ 2: หน้าหลัก (Screen 2: Dashboard Wireframe)
           =================================================================== -->
      <section id="screen-dashboard" class="screen-view">
        <!-- การ์ดทักทายผู้ใช้และเป้าหมาย -->
        <div class="user-greeting-card">
          <div class="greeting-title" id="dash-user-greeting">สวัสดี, คุณปราณัฐญา</div>
          <div style="font-size: 13px; opacity: 0.9;">พร้อมสำหรับการออกกำลังกายวันนี้แล้วหรือยัง?</div>
          <div class="goal-pill" id="dash-user-goal">
            🎯 เป้าหมาย: เพิ่มความแข็งแรง
          </div>
        </div>

        <!-- แผนวันนี้ -->
        <div class="card">
          <div class="card-title">
            <span>📅 แผนวันนี้</span>
            <span class="badge badge-accent">วันนี้</span>
          </div>
          <div id="dash-today-plan">
            <!-- ข้อมูลแผนวันนี้จะเรนเดอร์โดย JavaScript -->
          </div>
        </div>

        <!-- สรุปความคืบหน้าสัปดาห์นี้ -->
        <div class="card">
          <div class="card-title">
            <span>📈 ความคืบหน้าสัปดาห์นี้</span>
            <span id="dash-progress-text" style="font-size: 13px; color: var(--primary-dark);">3 / 5 วัน</span>
          </div>
          <div class="progress-container">
            <div class="progress-bar-bg">
              <div class="progress-bar-fill" id="dash-progress-bar" style="width: 60%;"></div>
            </div>
          </div>
          <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted); margin-top: 6px;">
            <span>เป้าหมาย 5 วัน/สัปดาห์</span>
            <a href="javascript:void(0)" style="color: var(--primary); text-decoration: none; font-weight: 600;" onclick="navigateTo('screen-stats')">ดูสถิติทั้งหมด →</a>
          </div>
        </div>

        <!-- ปุ่มสร้างแผนใหม่ -->
        <button class="btn btn-primary" onclick="navigateTo('screen-create-plan')">
          ➕ สร้างแผนออกกำลังกายใหม่
        </button>

        <!-- ทางลัดกิจกรรม -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px;">
          <button class="btn btn-outline btn-sm" onclick="navigateTo('screen-exercises')" style="padding: 12px 8px; flex-direction: column; gap: 4px;">
            <span style="font-size: 20px;">🏃‍♀️</span>
            <span>คลังท่าออกกำลังกาย</span>
          </button>
          <button class="btn btn-outline btn-sm" onclick="navigateTo('screen-schedule')" style="padding: 12px 8px; flex-direction: column; gap: 4px;">
            <span style="font-size: 20px;">📆</span>
            <span>ตารางแผนของฉัน</span>
          </button>
        </div>
      </section>

      <!-- ===================================================================
           หน้าจอ 3: โปรไฟล์และเป้าหมาย (Screen 3: Profile & Goals Wireframe)
           =================================================================== -->
      <section id="screen-profile" class="screen-view">
        <div class="screen-header">
          <h2 class="screen-title">โปรไฟล์และเป้าหมาย</h2>
          <p class="screen-subtitle">กำหนดระดับความพร้อมและเวลาที่สะดวกสำหรับการวางแผน</p>
        </div>

        <div class="card">
          <form id="form-profile" action="form_handler.php" method="POST">
            <input type="hidden" name="form_type" value="profile">
            <input type="hidden" id="profile-goal-hidden" name="profile_goal" value="เพิ่มความแข็งแรง">
            <input type="hidden" id="profile-level-hidden" name="fitness_level" value="เริ่มต้น">
            <input type="hidden" id="profile-time-hidden" name="preferred_time" value="เย็น">

            <div class="form-group">
              <label class="form-label" for="profile-name">ชื่อของคุณ</label>
              <input type="text" id="profile-name" name="profile_name" class="form-control" value="ปราณัฐญา สุขสมบูรณ์" required>
              <div class="feedback-error">กรุณาระบุชื่อของคุณ</div>
            </div>

            <div class="form-group">
              <label class="form-label" for="profile-email">อีเมลบัญชีผู้ใช้</label>
              <input type="email" id="profile-email" name="profile_email" class="form-control" value="pranatya@example.com" style="background-color: var(--bg-subtle);">
            </div>

            <!-- เป้าหมาย -->
            <div class="form-group">
              <label class="form-label">เป้าหมายหลัก</label>
              <div class="choice-grid" id="profile-goal-group">
                <div class="choice-card choice-goal selected" data-value="เพิ่มความแข็งแรง">
                  <span style="font-size: 18px;">💪</span>
                  <span style="font-size: 12px; margin-top: 2px;">เพิ่มความแข็งแรง</span>
                </div>
                <div class="choice-card choice-goal" data-value="เพิ่มความคล่องตัว">
                  <span style="font-size: 18px;">🤸‍♀️</span>
                  <span style="font-size: 12px; margin-top: 2px;">เพิ่มความคล่องตัว</span>
                </div>
                <div class="choice-card choice-goal" data-value="ดูแลสุขภาพทั่วไป">
                  <span style="font-size: 18px;">❤️</span>
                  <span style="font-size: 12px; margin-top: 2px;">ดูแลสุขภาพทั่วไป</span>
                </div>
              </div>
            </div>

            <!-- ระดับความพร้อม -->
            <div class="form-group">
              <label class="form-label">ระดับความพร้อมของร่างกาย</label>
              <div class="choice-grid" id="profile-level-group">
                <div class="choice-card choice-level selected" data-value="เริ่มต้น">
                  <span style="font-size: 12px; font-weight: 600;">เริ่มต้น</span>
                  <span style="font-size: 10px; color: var(--text-muted);">เบา/ไม่ค่อยได้ทำ</span>
                </div>
                <div class="choice-card choice-level" data-value="ปานกลาง">
                  <span style="font-size: 12px; font-weight: 600;">ปานกลาง</span>
                  <span style="font-size: 10px; color: var(--text-muted);">ทำเป็นบางครั้ง</span>
                </div>
                <div class="choice-card choice-level" data-value="ก้าวหน้า">
                  <span style="font-size: 12px; font-weight: 600;">ก้าวหน้า</span>
                  <span style="font-size: 10px; color: var(--text-muted);">ทำเป็นประจำ</span>
                </div>
              </div>
            </div>

            <!-- เวลาที่สะดวก -->
            <div class="form-group">
              <label class="form-label">ช่วงเวลาที่สะดวกออกกำลังกาย</label>
              <div class="choice-grid" id="profile-time-group">
                <div class="choice-card choice-time" data-value="เช้า">
                  <span style="font-size: 18px;">🌅</span>
                  <span style="font-size: 12px;">เช้า</span>
                </div>
                <div class="choice-card choice-time" data-value="กลางวัน">
                  <span style="font-size: 18px;">☀️</span>
                  <span style="font-size: 12px;">กลางวัน</span>
                </div>
                <div class="choice-card choice-time selected" data-value="เย็น">
                  <span style="font-size: 18px;">🌆</span>
                  <span style="font-size: 12px;">เย็น</span>
                </div>
              </div>
            </div>

            <!-- การแจ้งเตือน (FR-09) -->
            <div class="form-group" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 0; border-top: 1px solid var(--border-color); margin-top: 8px;">
              <div>
                <div style="font-weight: 600; font-size: 13px;">เปิดรับการแจ้งเตือนตามตาราง</div>
                <div style="font-size: 11px; color: var(--text-muted);">เตือนล่วงหน้าก่อนถึงเวลาออกกำลังกาย</div>
              </div>
              <input type="checkbox" id="profile-notifications" name="notifications" value="1" checked style="width: 20px; height: 20px; accent-color: var(--primary);">
            </div>

            <button type="submit" id="btn-save-profile" class="btn btn-primary" style="margin-top: 12px; width: 100%;">
              บันทึกการเปลี่ยนแปลง (ส่งไป PHP Server) 🚀
            </button>
          </form>
        </div>
      </section>

      <!-- ===================================================================
           หน้าจอ 4: รายการท่าออกกำลังกาย (Screen 4: Exercise Library Wireframe)
           =================================================================== -->
      <section id="screen-exercises" class="screen-view">
        <div class="screen-header" style="display: flex; justify-content: space-between; align-items: flex-start;">
          <div>
            <h2 class="screen-title">ท่าออกกำลังกาย</h2>
            <p class="screen-subtitle">ค้นหาท่าที่เหมาะสมกับระดับและเป้าหมายของคุณ</p>
          </div>
          <button class="btn btn-outline btn-sm" onclick="openAdminExerciseModal()" style="font-size: 11px; white-space: nowrap;">
            ⚙️ ผู้ดูแล (FR-10)
          </button>
        </div>

        <!-- ช่องค้นหา -->
        <div class="form-group" style="margin-bottom: 10px;">
          <input type="text" id="exercise-search-input" class="form-control" placeholder="🔍 ค้นหาชื่อท่า หรือกล้ามเนื้อ...">
        </div>

        <!-- แท็บตัวกรองหมวดหมู่ -->
        <div class="filter-pills-row">
          <button class="filter-pill active" data-category="ทั้งหมด">ทั้งหมด</button>
          <button class="filter-pill" data-category="ยืดเหยียด">ยืดเหยียด</button>
          <button class="filter-pill" data-category="คาร์ดิโอ">คาร์ดิโอ</button>
          <button class="filter-pill" data-category="กล้ามเนื้อ">กล้ามเนื้อ</button>
        </div>

        <!-- รายการการ์ดท่าออกกำลังกาย -->
        <div class="exercise-list" id="exercise-cards-list">
          <!-- เรนเดอร์รายการโดย JavaScript -->
        </div>
      </section>

      <!-- ===================================================================
           หน้าจอ 6: สร้างแผนออกกำลังกาย (Screen 6: Create Plan Wireframe)
           =================================================================== -->
      <section id="screen-create-plan" class="screen-view">
        <div class="screen-header">
          <h2 class="screen-title">สร้างแผนใหม่</h2>
          <p class="screen-subtitle">กำหนดวัน เวลา และเลือกท่าออกกำลังกายที่ต้องการ</p>
        </div>

        <div class="card">
          <form id="form-create-plan" action="form_handler.php" method="POST">
            <input type="hidden" name="form_type" value="create_plan">
            <input type="hidden" id="plan-exercises-hidden" name="selected_exercises" value="">

            <div class="form-group">
              <label class="form-label" for="plan-name-input">ชื่อแผนออกกำลังกาย</label>
              <input type="text" id="plan-name-input" name="plan_name" class="form-control" placeholder="เช่น แผนเย็น: คลายเมื่อย" required>
              <div class="feedback-error">กรุณาระบุชื่อแผน</div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
              <div class="form-group">
                <label class="form-label" for="plan-date-input">วันที่</label>
                <input type="date" id="plan-date-input" name="plan_date" class="form-control" required>
                <div class="feedback-error">กรุณาเลือกวันที่</div>
              </div>
              <div class="form-group">
                <label class="form-label" for="plan-time-input">เวลาที่เริ่ม</label>
                <input type="time" id="plan-time-input" name="plan_time" class="form-control" value="17:00" required>
              </div>
            </div>

            <!-- ท่าที่เลือกในแผน -->
            <div class="form-group">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <label class="form-label" style="margin-bottom: 0;">ท่าที่เลือกในแผน</label>
                <span id="draft-total-duration" class="badge badge-primary">เวลารวม: 0 นาที</span>
              </div>
              <div id="selected-exercises-list" class="selected-exercises-container">
                <!-- รายการท่าที่เลือกจะเรนเดอร์ที่นี่ -->
              </div>
              <button type="button" class="btn btn-outline btn-sm" onclick="navigateTo('screen-exercises')">
                ➕ เพิ่มท่าจากคลังออกกำลังกาย
              </button>
            </div>

            <div class="form-group">
              <label class="form-label" for="plan-notes-input">หมายเหตุ / คำแนะนำเพิ่มเติม</label>
              <textarea id="plan-notes-input" name="plan_notes" class="form-control" rows="2" placeholder="เช่น ดื่มน้ำให้เพียงพอ, เน้นทำช้าๆ ไม่ต้องรีบ"></textarea>
            </div>

            <button type="submit" id="btn-submit-plan-php" class="btn btn-primary" style="margin-top: 10px; width: 100%;">
              บันทึกแผนและส่งข้อมูลไปยัง PHP Server 🚀
            </button>
            <button type="button" id="btn-review-plan" class="btn btn-outline" style="margin-top: 6px; width: 100%;">
              ตรวจสอบแผนในแอป (จำลอง) →
            </button>
          </form>
        </div>
      </section>

      <!-- ===================================================================
           หน้าจอ 7: ตรวจสอบและยืนยันแผน (Screen 7: Review & Confirm Plan Wireframe)
           =================================================================== -->
      <section id="screen-confirm-plan" class="screen-view">
        <div class="screen-header">
          <h2 class="screen-title">ตรวจสอบแผนของฉัน</h2>
          <p class="screen-subtitle">โปรดตรวจสอบความถูกต้องของแผนก่อนบันทึกเข้าระบบ</p>
        </div>

        <div class="card">
          <table class="summary-table">
            <tbody>
              <tr>
                <td>ชื่อแผน:</td>
                <td id="confirm-plan-name">-</td>
              </tr>
              <tr>
                <td>วันที่กำหนด:</td>
                <td id="confirm-plan-date">-</td>
              </tr>
              <tr>
                <td>เวลา:</td>
                <td id="confirm-plan-time">-</td>
              </tr>
              <tr>
                <td>หมายเหตุ:</td>
                <td id="confirm-notes">-</td>
              </tr>
            </tbody>
          </table>

          <div style="font-weight: 700; font-size: 14px; margin: 12px 0 6px;">📋 รายการท่าที่เลือก:</div>
          <div id="confirm-exercise-list" style="margin-bottom: 12px;">
            <!-- รายการท่าจะถูกใส่ที่นี่ -->
          </div>

          <div style="background: var(--primary-light); padding: 12px; border-radius: var(--radius-sm); display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <span style="font-weight: 600; color: var(--primary-dark);">รวมเวลาทั้งหมด:</span>
            <span id="confirm-total-time" style="font-weight: 800; font-size: 16px; color: var(--primary-dark);">0 นาที</span>
          </div>

          <div class="btn-group">
            <button id="btn-back-to-edit" class="btn btn-outline" style="flex: 1;">
              ← กลับไปแก้ไข
            </button>
            <button id="btn-save-plan-confirm" class="btn btn-primary" style="flex: 1;">
              ยืนยันและส่งไป PHP 🚀
            </button>
          </div>
        </div>
      </section>

      <!-- ===================================================================
           หน้าจอ 8: ตารางแผนของฉัน (Screen 8: My Schedule Wireframe)
           =================================================================== -->
      <section id="screen-schedule" class="screen-view">
        <div class="screen-header" style="display: flex; justify-content: space-between; align-items: center;">
          <div>
            <h2 class="screen-title">ตารางแผนของฉัน</h2>
            <p class="screen-subtitle">ติดตามตารางการออกกำลังกายในสัปดาห์นี้</p>
          </div>
          <button class="btn btn-primary btn-sm" onclick="navigateTo('screen-create-plan')">
            ➕ เพิ่มแผน
          </button>
        </div>

        <div id="schedule-cards-list">
          <!-- เรนเดอร์การ์ดตารางแผนโดย JavaScript -->
        </div>
      </section>

      <!-- ===================================================================
           หน้าจอ 10: ความคืบหน้าและสถิติ (Screen 10: Progress & Stats Wireframe)
           =================================================================== -->
      <section id="screen-stats" class="screen-view">
        <div class="screen-header">
          <h2 class="screen-title">ความคืบหน้าและสถิติ</h2>
          <p class="screen-subtitle">ดูความสม่ำเสมอและประวัติการออกกำลังกายของคุณ</p>
        </div>

        <div class="card">
          <div class="card-title">
            <span>สัปดาห์นี้</span>
            <span id="stats-summary-count" class="badge badge-secondary">ทำสำเร็จ 3 จาก 5 วัน</span>
          </div>
          <div class="progress-bar-bg" style="height: 14px; margin: 10px 0;">
            <div id="stats-progress-bar" class="progress-bar-fill" style="width: 60%; font-size: 10px; color: white; display: flex; align-items: center; justify-content: center;">
              60%
            </div>
          </div>
          <div id="stats-total-minutes" style="font-size: 13px; color: var(--text-muted); font-weight: 600;">
            เวลารวมสัปดาห์นี้: 45 นาที
          </div>
        </div>

        <div class="card">
          <div class="card-title">
            <span>📜 ประวัติการออกกำลังกาย</span>
            <span class="badge badge-primary">ล่าสุด</span>
          </div>
          <div id="stats-history-list">
            <!-- ข้อมูลประวัติจะเรนเดอร์โดย JavaScript -->
          </div>
        </div>
      </section>

    </main>

    <!-- ===================================================================
         หน้าจอ 5: รายละเอียดท่าออกกำลังกาย Modal (Screen 5: Exercise Detail Modal)
         =================================================================== -->
    <div class="modal-overlay" id="exercise-detail-modal">
      <div class="modal-sheet">
        <div class="modal-header">
          <h3 style="font-size: 16px; font-weight: 700;">รายละเอียดท่าออกกำลังกาย</h3>
          <button class="btn-icon" onclick="closeExerciseDetailModal()">✕</button>
        </div>
        <div id="exercise-modal-body">
          <!-- เนื้อหาท่าจะถูกแทรกที่นี่ -->
        </div>
      </div>
    </div>

    <!-- ===================================================================
         หน้าจอ 9: บันทึกผลการออกกำลังกาย Modal (Screen 9: Log Workout Modal)
         =================================================================== -->
    <div class="modal-overlay" id="log-workout-modal">
      <div class="modal-sheet">
        <div class="modal-header">
          <h3 style="font-size: 16px; font-weight: 700;">📝 บันทึกผลการออกกำลังกาย</h3>
          <button class="btn-icon" onclick="closeLogWorkoutModal()">✕</button>
        </div>
        <div>
          <div style="margin-bottom: 12px;">
            <div id="log-modal-plan-name" style="font-weight: 700; font-size: 16px; color: var(--primary-dark);">-</div>
            <div id="log-modal-plan-meta" style="font-size: 12px; color: var(--text-muted);">-</div>
          </div>

          <div class="form-group">
            <label class="form-label" for="log-status-select">สถานะการทำกิจกรรม</label>
            <select id="log-status-select" class="form-control">
              <option value="ทำสำเร็จ">ทำสำเร็จ (ตามแผน)</option>
              <option value="ทำบางส่วน">ทำบางส่วน</option>
              <option value="ข้าม/ยกเลิก">ข้าม/ยังไม่ได้ทำ</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="log-actual-duration">เวลาที่ทำจริง (นาที)</label>
            <input type="number" id="log-actual-duration" class="form-control" min="1" max="300" value="15" required>
            <div class="feedback-error">กรุณาระบุจำนวนนาทีที่ถูกต้อง (> 0)</div>
          </div>

          <div class="form-group">
            <label class="form-label" for="log-feeling-select">ความรู้สึกหลังทำ</label>
            <select id="log-feeling-select" class="form-control">
              <option value="สดชื่นมาก">😊 สดชื่นมาก รู้สึกกระปรี้กระเปร่า</option>
              <option value="กำลังดี สบายตัว">👌 กำลังดี สบายตัว พอเหมาะ</option>
              <option value="เหนื่อยพอสมควร">😅 เหนื่อยพอสมควร แต่ไหว</option>
              <option value="เหนื่อยมาก/ตึงกล้ามเนื้อ">🥵 เหนื่อยมาก / ล้ากล้ามเนื้อ</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="log-modal-notes">หมายเหตุส่วนตัว</label>
            <input type="text" id="log-modal-notes" class="form-control" placeholder="เช่น ทำท่าสควอทได้ครบ 3 เซต ไม่ปวดเข่า">
          </div>

          <div class="btn-group">
            <button class="btn btn-outline" style="flex: 1;" onclick="closeLogWorkoutModal()">ยกเลิก</button>
            <button id="btn-submit-workout-log" class="btn btn-primary" style="flex: 1;">บันทึกผล (จำลอง)</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================================================================
         จัดการท่าออกกำลังกาย Modal สำหรับ Admin (FR-10)
         =================================================================== -->
    <div class="modal-overlay" id="admin-exercise-modal">
      <div class="modal-sheet">
        <div class="modal-header">
          <h3 style="font-size: 16px; font-weight: 700;">⚙️ จัดการท่าออกกำลังกาย (ผู้ดูแลระบบ FR-10)</h3>
          <button class="btn-icon" onclick="closeAdminExerciseModal()">✕</button>
        </div>
        <div>
          <!-- ฟอร์มเพิ่มท่าใหม่ -->
          <div style="background: var(--bg-subtle); padding: 12px; border-radius: var(--radius-md); margin-bottom: 16px; border: 1px solid var(--border-color);">
            <div style="font-weight: 700; font-size: 13px; margin-bottom: 8px;">➕ เพิ่มท่าออกกำลังกายใหม่</div>
            <div class="form-group" style="margin-bottom: 8px;">
              <input type="text" id="admin-ex-name" class="form-control" placeholder="ชื่อท่าออกกำลังกาย เช่น สควอทกระโดด">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 8px;">
              <select id="admin-ex-cat" class="form-control">
                <option value="คาร์ดิโอ">คาร์ดิโอ</option>
                <option value="ยืดเหยียด">ยืดเหยียด</option>
                <option value="กล้ามเนื้อ">กล้ามเนื้อ</option>
              </select>
              <select id="admin-ex-level" class="form-control">
                <option value="เริ่มต้น">เริ่มต้น</option>
                <option value="ปานกลาง">ปานกลาง</option>
                <option value="ก้าวหน้า">ก้าวหน้า</option>
              </select>
            </div>
            <div class="form-group" style="margin-bottom: 8px;">
              <input type="number" id="admin-ex-dur" class="form-control" placeholder="ระยะเวลาแนะนำ (นาที)" value="5">
            </div>
            <button id="btn-admin-add-exercise" class="btn btn-secondary btn-sm" style="width: 100%;">
              บันทึกท่าใหม่ลงระบบจำลอง
            </button>
          </div>

          <!-- รายการท่าปัจจุบันที่มีในระบบ -->
          <div style="font-weight: 700; font-size: 13px; margin-bottom: 6px;">รายการท่าที่มีในระบบจำลอง:</div>
          <div id="admin-exercise-list-body" style="max-height: 200px; overflow-y: auto;">
            <!-- รายการท่าจะถูกใส่ที่นี่ -->
          </div>
        </div>
      </div>
    </div>

    <!-- ===================================================================
         แถบเมนูด้านล่าง (Bottom Navigation Bar)
         =================================================================== -->
    <nav class="bottom-nav" id="bottom-nav">
      <button class="nav-item active" data-target="screen-dashboard">
        <span class="nav-icon">🏠</span>
        <span class="nav-label">หน้าแรก</span>
      </button>
      <button class="nav-item" data-target="screen-schedule">
        <span class="nav-icon">📅</span>
        <span class="nav-label">แผนของฉัน</span>
      </button>
      <button class="nav-item" data-target="screen-exercises">
        <span class="nav-icon">🏃</span>
        <span class="nav-label">ท่าออกกำลัง</span>
      </button>
      <button class="nav-item" data-target="screen-stats">
        <span class="nav-icon">📊</span>
        <span class="nav-label">สถิติ</span>
      </button>
      <button class="nav-item" data-target="screen-profile">
        <span class="nav-icon">👤</span>
        <span class="nav-label">โปรไฟล์</span>
      </button>
    </nav>

  </div>

  <!-- โหลดสคริปต์ Mock Data และ App Controller -->
  <script src="js/mock-data.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
