/**
 * app.js
 * โค้ดควบคุมระบบวางแผนออกกำลังกาย (Exercise Planner Frontend Controller)
 * พัฒนาด้วย Pure Vanilla JavaScript (HTML5 + CSS3 + ES6+)
 * 
 * ข้อกำหนดสำคัญ:
 * - ห้ามสร้างฟังก์ชันที่ระบุว่าบันทึกข้อมูลสำเร็จจริงหากยังไม่มี Backend
 * - การบันทึก การอัปเดตข้อมูลทั้งหมดเป็นการจำลองสถานะชั่วคราว (Client-side Mock State)
 */

// โครงสร้างสถานะจำลองของแอปพลิเคชัน (In-Memory Application State)
const AppState = {
  currentUser: { ...INITIAL_MOCK_DATA.user },
  exercises: [...INITIAL_MOCK_DATA.exercises],
  plans: [...INITIAL_MOCK_DATA.plans],
  stats: { ...INITIAL_MOCK_DATA.stats },
  // ข้อมูลร่างแผนที่กำลังสร้างใน Screen 6
  currentPlanDraft: {
    name: "",
    date: "",
    time: "17:00",
    notes: "",
    selectedExerciseIds: ["ex_01", "ex_02"] // ค่าเริ่มต้นตัวอย่าง
  },
  // รหัสแผนที่กำลังเปิดหน้าบันทึกผล (Screen 9)
  activeLoggingPlanId: null,
  activeFilterCategory: "ทั้งหมด",
  searchKeyword: ""
};

// ==========================================================================
// 1. ระบบจัดการการเปลี่ยนหน้าจอ (Navigation & Routing)
// ==========================================================================

/**
 * สลับการแสดงผลหน้าจอตาม screenId
 * @param {string} screenId - ID ของหน้าจอ เช่น 'screen-dashboard'
 */
function navigateTo(screenId) {
  const screens = document.querySelectorAll(".screen-view");
  screens.forEach((screen) => screen.classList.remove("active"));

  const targetScreen = document.getElementById(screenId);
  if (targetScreen) {
    targetScreen.classList.add("active");
    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  // อัปเดต URL Hash เพื่อให้สามารถทดสอบและ Bookmark ได้สะดวก
  const hashName = screenId.replace("screen-", "");
  if (window.location.hash !== `#${hashName}`) {
    history.replaceState(null, "", `#${hashName}`);
  }

  // อัปเดตแถบ Bottom Navigation ให้ตรงกับหน้าที่เลือก
  updateBottomNavState(screenId);

  // ควบคุมการแสดง/ซ่อน Header และ Bottom Navigation สำหรับหน้า Login
  const appHeader = document.getElementById("app-header");
  const bottomNav = document.getElementById("bottom-nav");
  if (screenId === "screen-login") {
    if (appHeader) appHeader.style.display = "none";
    if (bottomNav) bottomNav.style.display = "none";
  } else {
    if (appHeader) appHeader.style.display = "flex";
    if (bottomNav) bottomNav.style.display = "flex";
  }

  // เรียกฟังก์ชันเรนเดอร์ข้อมูลเฉพาะหน้า
  onScreenActivated(screenId);
}

/**
 * อัปเดตสถานะ Active ของปุ่มแถบเมนูด้านล่าง
 */
function updateBottomNavState(screenId) {
  const navItems = document.querySelectorAll(".nav-item");
  navItems.forEach((btn) => {
    btn.classList.remove("active");
    if (btn.getAttribute("data-target") === screenId) {
      btn.classList.add("active");
    }
  });
}

/**
 * ทำงานเมื่อหน้าจอถูกเปิดใช้งาน (Lifecycle Hook)
 */
function onScreenActivated(screenId) {
  switch (screenId) {
    case "screen-dashboard":
      renderDashboard();
      break;
    case "screen-profile":
      renderProfileForm();
      break;
    case "screen-exercises":
      renderExerciseList();
      break;
    case "screen-create-plan":
      renderCreatePlanForm();
      break;
    case "screen-confirm-plan":
      renderConfirmPlanView();
      break;
    case "screen-schedule":
      renderScheduleList();
      break;
    case "screen-stats":
      renderStatsView();
      break;
  }
}

// ==========================================================================
// 2. ระบบแจ้งเตือนโหมดจำลอง (Mock Simulation Disclaimer)
// ข้อกำหนด: ห้ามสร้างฟังก์ชันที่แสดงว่าบันทึกข้อมูลสำเร็จจริงหากยังไม่มี Backend
// ==========================================================================

/**
 * แสดงข้อความแจ้งเตือนผลการจำลองการทำงานบนหน้าจอ
 * แจ้งให้ผู้ใช้ทราบอย่างชัดเจนว่าเป็นเพียงการจำลองในฝั่ง Client
 * @param {string} actionName - การกระทำ เช่น 'ตรวจสอบแผน', 'จำลองการบันทึก'
 * @param {string} detail - คำอธิบายรายละเอียด
 */
function showMockSimulationNotice(actionName, detail) {
  const banner = document.getElementById("mock-status-banner");
  const bannerText = document.getElementById("mock-banner-text");

  if (!banner || !bannerText) return;

  bannerText.innerHTML = `
    <strong>[จำลองการทำงานฝั่ง Frontend]:</strong> ${actionName} สำเร็จในหน่วยความจำชั่วคราวของเบราว์เซอร์<br>
    <small style="color: #b45309;">⚠️ ข้อมูลนี้แสดงผลเพื่อการทดสอบ UI เท่านั้น ยังไม่มีการส่งไปบันทึกลงฐานข้อมูลจริง (No Backend Connected)</small>
    ${detail ? `<br><span>รายละเอียด: ${detail}</span>` : ""}
  `;

  banner.classList.add("show");

  // เลื่อนหน้าจอขึ้นมาให้เห็นการแจ้งเตือน
  banner.scrollIntoView({ behavior: "smooth", block: "nearest" });

  // ปิดอัตโนมัติหลังจาก 5 วินาที
  setTimeout(() => {
    banner.classList.remove("show");
  }, 6000);
}

// ==========================================================================
// 3. จัดการหน้าจอ 1: หน้าเริ่มต้น / เข้าสู่ระบบ (Screen 1: Welcome & Login)
// ==========================================================================

/**
 * ฟังก์ชันเริ่มต้นใช้งานแอปพลิเคชันอย่างรวดเร็ว (Quick Start / Get Started)
 */
function quickStartApp() {
  AppState.currentUser.name = "ปราณัฐญา";
  showMockSimulationNotice(
    "เริ่มต้นใช้งานโหมดจำลอง",
    `ยินดีต้อนรับคุณ ${AppState.currentUser.name} เริ่มต้นวางแผนออกกำลังกายได้ทันที!`
  );
  navigateTo("screen-dashboard");
}

/**
 * สลับการแสดงผลกล่องฟอร์มเข้าสู่ระบบ (Collapsible Login Form)
 */
function toggleLoginForm() {
  const card = document.getElementById("collapsible-login-card");
  const btn = document.getElementById("btn-toggle-login-form");
  if (!card) return;

  if (card.style.display === "none" || !card.style.display) {
    card.style.display = "block";
    if (btn) btn.innerHTML = "▲ ซ่อนฟอร์มเข้าสู่ระบบ";
    card.scrollIntoView({ behavior: "smooth", block: "center" });
  } else {
    card.style.display = "none";
    if (btn) btn.innerHTML = "👤 หรือเข้าสู่ระบบด้วยบัญชี (Login) ▼";
  }
}

// ผูกฟังก์ชันไว้กับ window เพื่อให้เรียกผ่าน onclick ใน HTML ได้อย่างเสถียร
window.quickStartApp = quickStartApp;
window.toggleLoginForm = toggleLoginForm;

function setupLoginForm() {
  const loginForm = document.getElementById("form-login");
  if (!loginForm) return;

  loginForm.addEventListener("submit", (e) => {
    const usernameInput = document.getElementById("login-username");
    const passwordInput = document.getElementById("login-password");

    let isValid = true;

    // ตรวจสอบชื่อผู้ใช้/อีเมล
    if (!usernameInput.value.trim()) {
      usernameInput.classList.add("is-invalid");
      isValid = false;
    } else {
      usernameInput.classList.remove("is-invalid");
    }

    // ตรวจสอบรหัสผ่าน (อย่างน้อย 6 ตัวอักษร)
    if (!passwordInput.value || passwordInput.value.length < 6) {
      passwordInput.classList.add("is-invalid");
      isValid = false;
    } else {
      passwordInput.classList.remove("is-invalid");
    }

    if (!isValid) {
      e.preventDefault(); // สกัดกั้นการส่งถ้าไม่ผ่าน Client-side validation
      return;
    }

    // เมื่อผ่านการตรวจสอบ Client-side ปล่อยให้ Form ส่งข้อมูลผ่าน HTTP POST ไปยัง form_handler.php
  });
}

// ==========================================================================
// 4. จัดการหน้าจอ 2: หน้าหลัก (Screen 2: Dashboard)
// ==========================================================================

function renderDashboard() {
  // ทักทายชื่อผู้ใช้และเป้าหมาย
  const greetingEl = document.getElementById("dash-user-greeting");
  const goalBadgeEl = document.getElementById("dash-user-goal");
  if (greetingEl) greetingEl.textContent = `สวัสดี, คุณ${AppState.currentUser.name}`;
  if (goalBadgeEl) goalBadgeEl.textContent = `เป้าหมาย: ${AppState.currentUser.goal}`;

  // แสดงแผนของวันนี้ (หากมี)
  const todayContainer = document.getElementById("dash-today-plan");
  // หาแผนแรกที่ยังรอทำ
  const pendingPlan = AppState.plans.find((p) => p.status === "pending") || AppState.plans[0];

  if (todayContainer && pendingPlan) {
    const exNames = pendingPlan.exerciseIds
      .map((id) => {
        const found = AppState.exercises.find((e) => e.id === id);
        return found ? found.name.split(" ")[0] : "";
      })
      .filter(Boolean)
      .join(", ");

    todayContainer.innerHTML = `
      <div style="font-weight: 700; font-size: 15px; margin-bottom: 4px;">
        ⏰ ${pendingPlan.time} น. • ${pendingPlan.name}
      </div>
      <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">
        ท่าที่กำหนด: ${exNames} (รวม ${pendingPlan.totalDuration} นาที)
      </div>
      <div style="display: flex; gap: 8px;">
        <button class="btn btn-outline btn-sm" onclick="viewPlanDetail('${pendingPlan.id}')">ดูแผน</button>
        <button class="btn btn-primary btn-sm" onclick="startWorkoutLog('${pendingPlan.id}')">เริ่มทำ / บันทึกผล</button>
      </div>
    `;
  }

  // อัปเดตแถบความคืบหน้าสัปดาห์นี้
  const progressText = document.getElementById("dash-progress-text");
  const progressBar = document.getElementById("dash-progress-bar");
  const completedCount = AppState.plans.filter((p) => p.status === "completed").length;
  const totalCount = AppState.stats.targetDaysPerWeek || 5;
  const percent = Math.min(100, Math.round((completedCount / totalCount) * 100));

  if (progressText) progressText.textContent = `${completedCount} / ${totalCount} วัน`;
  if (progressBar) progressBar.style.width = `${percent}%`;
}

// ==========================================================================
// 5. จัดการหน้าจอ 3: โปรไฟล์และเป้าหมาย (Screen 3: Profile & Goals)
// ==========================================================================

function renderProfileForm() {
  const nameInput = document.getElementById("profile-name");
  const emailInput = document.getElementById("profile-email");
  const notifToggle = document.getElementById("profile-notifications");

  if (nameInput) nameInput.value = AppState.currentUser.name;
  if (emailInput) emailInput.value = AppState.currentUser.email;
  if (notifToggle) notifToggle.checked = AppState.currentUser.notificationsEnabled;

  // ตั้งค่าเลือก Radio การ์ดเป้าหมาย
  setupChoiceCards("choice-goal", AppState.currentUser.goal);
  setupChoiceCards("choice-level", AppState.currentUser.fitnessLevel);
  setupChoiceCards("choice-time", AppState.currentUser.preferredTime);

  const hGoal = document.getElementById("profile-goal-hidden");
  const hLevel = document.getElementById("profile-level-hidden");
  const hTime = document.getElementById("profile-time-hidden");
  if (hGoal) hGoal.value = AppState.currentUser.goal;
  if (hLevel) hLevel.value = AppState.currentUser.fitnessLevel;
  if (hTime) hTime.value = AppState.currentUser.preferredTime;
}

function setupChoiceCards(groupClass, selectedValue) {
  const cards = document.querySelectorAll(`.${groupClass}`);
  cards.forEach((card) => {
    const val = card.getAttribute("data-value");
    if (val === selectedValue) {
      card.classList.add("selected");
    } else {
      card.classList.remove("selected");
    }

    card.onclick = () => {
      cards.forEach((c) => c.classList.remove("selected"));
      card.classList.add("selected");

      // อัปเดตค่าไปยัง hidden input สำหรับ PHP form
      if (groupClass === "choice-goal") {
        const h = document.getElementById("profile-goal-hidden");
        if (h) h.value = val;
      } else if (groupClass === "choice-level") {
        const h = document.getElementById("profile-level-hidden");
        if (h) h.value = val;
      } else if (groupClass === "choice-time") {
        const h = document.getElementById("profile-time-hidden");
        if (h) h.value = val;
      }
    };
  });
}

function setupProfileSubmit() {
  const profileForm = document.getElementById("form-profile");
  if (!profileForm) return;

  profileForm.addEventListener("submit", (e) => {
    const nameInput = document.getElementById("profile-name");
    if (!nameInput.value.trim()) {
      nameInput.classList.add("is-invalid");
      e.preventDefault();
      return;
    }
    nameInput.classList.remove("is-invalid");

    // อัปเดต hidden inputs ก่อนส่งไป PHP
    const selectedGoalCard = document.querySelector(".choice-goal.selected");
    const selectedLevelCard = document.querySelector(".choice-level.selected");
    const selectedTimeCard = document.querySelector(".choice-time.selected");
    if (selectedGoalCard) {
      const h = document.getElementById("profile-goal-hidden");
      if (h) h.value = selectedGoalCard.getAttribute("data-value");
    }
    if (selectedLevelCard) {
      const h = document.getElementById("profile-level-hidden");
      if (h) h.value = selectedLevelCard.getAttribute("data-value");
    }
    if (selectedTimeCard) {
      const h = document.getElementById("profile-time-hidden");
      if (h) h.value = selectedTimeCard.getAttribute("data-value");
    }

    // ปล่อยให้ฟอร์มส่งข้อมูลผ่าน HTTP POST ไปยัง form_handler.php ตามปกติ
  });
}

// ==========================================================================
// 6. จัดการหน้าจอ 4 & 5: รายการท่าและรายละเอียดท่า (Screen 4 & 5: Exercises)
// ==========================================================================

function renderExerciseList() {
  const listContainer = document.getElementById("exercise-cards-list");
  if (!listContainer) return;

  // กรองข้อมูลตามหมวดหมู่และคำค้นหา
  const filtered = AppState.exercises.filter((ex) => {
    const matchCategory =
      AppState.activeFilterCategory === "ทั้งหมด" || ex.category === AppState.activeFilterCategory;
    const matchSearch =
      ex.name.toLowerCase().includes(AppState.searchKeyword.toLowerCase()) ||
      ex.targetMuscles.toLowerCase().includes(AppState.searchKeyword.toLowerCase());
    return matchCategory && matchSearch;
  });

  if (filtered.length === 0) {
    listContainer.innerHTML = `
      <div style="text-align: center; padding: 30px 10px; color: var(--text-muted);">
        🔍 ไม่พบท่าออกกำลังกายที่ตรงกับคำค้นหา
      </div>
    `;
    return;
  }

  listContainer.innerHTML = filtered
    .map(
      (ex) => `
    <div class="exercise-card">
      <div class="exercise-icon-box">${ex.imageEmoji || "🏃"}</div>
      <div class="exercise-info">
        <div class="exercise-name">${ex.name}</div>
        <div class="exercise-meta">
          <span class="badge badge-primary">${ex.category}</span>
          <span>⏱️ ${ex.duration} นาที</span>
          <span>💪 ${ex.level}</span>
        </div>
        <div class="exercise-actions">
          <button class="btn btn-outline btn-sm" onclick="openExerciseDetail('${ex.id}')">ดูรายละเอียด</button>
          <button class="btn btn-primary btn-sm" onclick="quickAddExerciseToPlan('${ex.id}')">+ เพิ่มลงแผน</button>
        </div>
      </div>
    </div>
  `
    )
    .join("");
}

function setupExerciseFilters() {
  const filterPills = document.querySelectorAll(".filter-pill");
  filterPills.forEach((pill) => {
    pill.addEventListener("click", () => {
      filterPills.forEach((p) => p.classList.remove("active"));
      pill.classList.add("active");
      AppState.activeFilterCategory = pill.getAttribute("data-category");
      renderExerciseList();
    });
  });

  const searchInput = document.getElementById("exercise-search-input");
  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      AppState.searchKeyword = e.target.value.trim();
      renderExerciseList();
    });
  }
}

/**
 * เปิด Modal แสดงรายละเอียดท่าออกกำลังกาย (Screen 5)
 */
function openExerciseDetail(exerciseId) {
  const ex = AppState.exercises.find((e) => e.id === exerciseId);
  if (!ex) return;

  const modal = document.getElementById("exercise-detail-modal");
  const modalContent = document.getElementById("exercise-modal-body");

  if (!modal || !modalContent) return;

  const stepsHtml = ex.steps.map((step) => `<li>${step}</li>`).join("");

  modalContent.innerHTML = `
    <div style="text-align: center; margin-bottom: 12px;">
      <div style="font-size: 48px; margin-bottom: 4px;">${ex.imageEmoji || "🏃"}</div>
      <h3 style="font-size: 18px; font-weight: 700;">${ex.name}</h3>
      <div style="margin-top: 4px;">
        <span class="badge badge-primary">${ex.category}</span>
        <span class="badge badge-secondary">ระดับ: ${ex.level}</span>
      </div>
    </div>

    <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 12px; line-height: 1.5;">
      ${ex.description}
    </p>

    <div style="background: var(--bg-subtle); padding: 10px; border-radius: var(--radius-sm); margin-bottom: 12px; font-size: 13px;">
      <div>🎯 <strong>กล้ามเนื้อที่ได้:</strong> ${ex.targetMuscles}</div>
      <div>⏱️ <strong>ระยะเวลาแนะนำ:</strong> ${ex.duration} นาที (~${ex.calories} แคลอรี)</div>
    </div>

    <div style="font-weight: 700; font-size: 14px; margin-bottom: 6px;">📋 วิธีทำทีละขั้นตอน:</div>
    <ol class="modal-steps-list">
      ${stepsHtml}
    </ol>

    <div style="background: var(--warning-light); padding: 8px 12px; border-radius: var(--radius-sm); font-size: 12px; color: var(--warning-text); margin-bottom: 14px;">
      💡 <strong>คำแนะนำ:</strong> ${ex.tips}
    </div>

    <div style="display: flex; gap: 8px;">
      <button class="btn btn-outline" onclick="closeExerciseDetailModal()">ปิดหน้าต่าง</button>
      <button class="btn btn-primary" onclick="quickAddExerciseToPlan('${ex.id}'); closeExerciseDetailModal();">
        + เพิ่มลงในแผนนี้
      </button>
    </div>
  `;

  modal.classList.add("show");
}

function closeExerciseDetailModal() {
  const modal = document.getElementById("exercise-detail-modal");
  if (modal) modal.classList.remove("show");
}

function quickAddExerciseToPlan(exerciseId) {
  if (!AppState.currentPlanDraft.selectedExerciseIds.includes(exerciseId)) {
    AppState.currentPlanDraft.selectedExerciseIds.push(exerciseId);
  }
  showMockSimulationNotice(
    "เพิ่มท่าลงร่างแผนเรียบร้อย",
    "สามารถไปที่หน้า 'สร้างแผน' เพื่อจัดตารางเวลาได้"
  );
}

// ==========================================================================
// 7. จัดการหน้าจอ 6 & 7: สร้างและตรวจสอบแผน (Screen 6 & 7: Create & Confirm)
// ==========================================================================

function renderCreatePlanForm() {
  const nameInput = document.getElementById("plan-name-input");
  const dateInput = document.getElementById("plan-date-input");
  const timeInput = document.getElementById("plan-time-input");
  const notesInput = document.getElementById("plan-notes-input");

  if (nameInput) {
    if (!AppState.currentPlanDraft.name) {
      AppState.currentPlanDraft.name = "แผนออกกำลังกายช่วงเย็น";
    }
    nameInput.value = AppState.currentPlanDraft.name;
    nameInput.oninput = (e) => {
      AppState.currentPlanDraft.name = e.target.value;
      if (e.target.value.trim()) nameInput.classList.remove("is-invalid");
    };
  }

  if (dateInput) {
    if (!dateInput.value) {
      const todayStr = new Date().toISOString().split("T")[0];
      dateInput.value = todayStr;
      AppState.currentPlanDraft.date = todayStr;
    }
    dateInput.oninput = (e) => {
      AppState.currentPlanDraft.date = e.target.value;
      if (e.target.value) dateInput.classList.remove("is-invalid");
    };
  }

  if (timeInput) {
    timeInput.value = AppState.currentPlanDraft.time || "17:00";
    timeInput.oninput = (e) => {
      AppState.currentPlanDraft.time = e.target.value;
    };
  }

  if (notesInput) {
    notesInput.value = AppState.currentPlanDraft.notes || "";
    notesInput.oninput = (e) => {
      AppState.currentPlanDraft.notes = e.target.value;
    };
  }

  renderSelectedExercisesInDraft();
}

function renderSelectedExercisesInDraft() {
  const container = document.getElementById("selected-exercises-list");
  const totalDurationEl = document.getElementById("draft-total-duration");
  if (!container) return;

  const selectedList = AppState.currentPlanDraft.selectedExerciseIds
    .map((id) => AppState.exercises.find((e) => e.id === id))
    .filter(Boolean);

  let totalMinutes = 0;

  if (selectedList.length === 0) {
    container.innerHTML = `
      <div style="text-align: center; color: var(--danger); font-size: 13px; padding: 12px 0;">
        ⚠️ ยังไม่ได้เลือกท่าออกกำลังกาย (กรุณากดปุ่ม "+ เพิ่มท่า" ด้านล่าง)
      </div>
    `;
  } else {
    container.innerHTML = selectedList
      .map((ex, index) => {
        totalMinutes += ex.duration;
        return `
        <div class="selected-item-row">
          <div>
            <strong>${index + 1}. ${ex.name}</strong>
            <span style="color: var(--text-muted); font-size: 12px; margin-left: 6px;">(${ex.duration} นาที)</span>
          </div>
          <button class="selected-item-remove" onclick="removeExerciseFromDraft('${ex.id}')" title="ลบท่านี้">✕</button>
        </div>
      `;
      })
      .join("");
  }

  if (totalDurationEl) {
    totalDurationEl.textContent = `เวลารวม: ${totalMinutes} นาที`;
  }
}

function removeExerciseFromDraft(exerciseId) {
  AppState.currentPlanDraft.selectedExerciseIds = AppState.currentPlanDraft.selectedExerciseIds.filter(
    (id) => id !== exerciseId
  );
  renderSelectedExercisesInDraft();
}

function setupCreatePlanSubmit() {
  const btnReview = document.getElementById("btn-review-plan");
  const createPlanForm = document.getElementById("form-create-plan");

  if (createPlanForm) {
    createPlanForm.addEventListener("submit", (e) => {
      const nameInput = document.getElementById("plan-name-input");
      const dateInput = document.getElementById("plan-date-input");
      let isValid = true;

      if (!nameInput.value.trim()) {
        nameInput.classList.add("is-invalid");
        isValid = false;
      } else {
        nameInput.classList.remove("is-invalid");
      }

      if (!dateInput.value) {
        dateInput.classList.add("is-invalid");
        isValid = false;
      } else {
        dateInput.classList.remove("is-invalid");
      }

      if (!isValid) {
        e.preventDefault();
        return;
      }

      // ดึงรายชื่อท่าที่เลือกลงใน hidden input
      const selectedList = AppState.currentPlanDraft.selectedExerciseIds
        .map((id) => AppState.exercises.find((e) => e.id === id))
        .filter(Boolean);
      const exNames = selectedList.map(e => e.name).join(", ");
      const hiddenEx = document.getElementById("plan-exercises-hidden");
      if (hiddenEx) hiddenEx.value = exNames;
      
      // ปล่อยให้ส่งข้อมูลไปยัง form_handler.php
    });
  }

  if (btnReview) {
    btnReview.addEventListener("click", () => {
      const nameInput = document.getElementById("plan-name-input");
      const dateInput = document.getElementById("plan-date-input");
      const timeInput = document.getElementById("plan-time-input");
      const notesInput = document.getElementById("plan-notes-input");

      let isValid = true;

      // ตรวจสอบชื่อแผน
      if (!nameInput.value.trim()) {
        nameInput.classList.add("is-invalid");
        isValid = false;
      } else {
        nameInput.classList.remove("is-invalid");
      }

      // ตรวจสอบวันที่
      if (!dateInput.value) {
        dateInput.classList.add("is-invalid");
        isValid = false;
      } else {
        dateInput.classList.remove("is-invalid");
      }

      // ตรวจสอบว่าเลือกท่าอย่างน้อย 1 ท่า
      if (AppState.currentPlanDraft.selectedExerciseIds.length === 0) {
        alert("กรุณาเลือกท่าออกกำลังกายอย่างน้อย 1 ท่า");
        isValid = false;
      }

      if (isValid) {
        AppState.currentPlanDraft.name = nameInput.value.trim();
        AppState.currentPlanDraft.date = dateInput.value;
        AppState.currentPlanDraft.time = timeInput.value;
        AppState.currentPlanDraft.notes = notesInput.value.trim();

        // นำทางไปหน้าจอ 7 เพื่อตรวจสอบและยืนยันแผน
        navigateTo("screen-confirm-plan");
      }
    });
  }
}

/**
 * เรนเดอร์หน้าจอ 7: ตรวจสอบและยืนยันแผน (Screen 7: Review & Confirm)
 */
function renderConfirmPlanView() {
  const draft = AppState.currentPlanDraft;
  const planNameEl = document.getElementById("confirm-plan-name");
  const planDateEl = document.getElementById("confirm-plan-date");
  const planTimeEl = document.getElementById("confirm-plan-time");
  const exercisesContainer = document.getElementById("confirm-exercise-list");
  const totalTimeEl = document.getElementById("confirm-total-time");
  const notesEl = document.getElementById("confirm-notes");

  if (planNameEl) planNameEl.textContent = draft.name;
  if (planDateEl) planDateEl.textContent = draft.date;
  if (planTimeEl) planTimeEl.textContent = `${draft.time} น.`;
  if (notesEl) notesEl.textContent = draft.notes || "-";

  const selectedList = draft.selectedExerciseIds
    .map((id) => AppState.exercises.find((e) => e.id === id))
    .filter(Boolean);

  let totalMinutes = 0;
  if (exercisesContainer) {
    exercisesContainer.innerHTML = selectedList
      .map((ex, index) => {
        totalMinutes += ex.duration;
        return `
        <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed var(--border-color); font-size: 13px;">
          <span>${index + 1}. ${ex.name}</span>
          <span style="font-weight: 600;">${ex.duration} นาที</span>
        </div>
      `;
      })
      .join("");
  }

  if (totalTimeEl) totalTimeEl.textContent = `${totalMinutes} นาที`;
}

function setupConfirmPlanActions() {
  const btnBack = document.getElementById("btn-back-to-edit");
  const btnConfirm = document.getElementById("btn-save-plan-confirm");

  if (btnBack) {
    btnBack.addEventListener("click", () => {
      navigateTo("screen-create-plan");
    });
  }

  if (btnConfirm) {
    btnConfirm.addEventListener("click", () => {
      const draft = AppState.currentPlanDraft;
      const selectedList = draft.selectedExerciseIds
        .map((id) => AppState.exercises.find((e) => e.id === id))
        .filter(Boolean);
      const exNames = selectedList.map(e => e.name).join(", ");
      const hiddenEx = document.getElementById("plan-exercises-hidden");
      if (hiddenEx) hiddenEx.value = exNames;

      // ซิงค์ค่าลงฟอร์ม
      const nameInput = document.getElementById("plan-name-input");
      const dateInput = document.getElementById("plan-date-input");
      const timeInput = document.getElementById("plan-time-input");
      const notesInput = document.getElementById("plan-notes-input");
      if (nameInput) nameInput.value = draft.name;
      if (dateInput) dateInput.value = draft.date;
      if (timeInput) timeInput.value = draft.time;
      if (notesInput) notesInput.value = draft.notes;

      const planForm = document.getElementById("form-create-plan");
      if (planForm) {
        // ส่งข้อมูลไปยัง PHP Form Handler
        planForm.submit();
        return;
      }
    });
  }
}

// ==========================================================================
// 8. จัดการหน้าจอ 8: ตารางแผนของฉัน (Screen 8: My Schedule)
// ==========================================================================

function renderScheduleList() {
  const container = document.getElementById("schedule-cards-list");
  if (!container) return;

  if (AppState.plans.length === 0) {
    container.innerHTML = `
      <div style="text-align: center; padding: 30px 10px; color: var(--text-muted);">
        ยังไม่มีแผนการออกกำลังกาย<br>
        <button class="btn btn-primary btn-sm" style="margin-top: 10px;" onclick="navigateTo('screen-create-plan')">+ สร้างแผนใหม่</button>
      </div>
    `;
    return;
  }

  container.innerHTML = AppState.plans
    .map((plan) => {
      const isDone = plan.status === "completed";
      const badgeClass = isDone ? "badge-secondary" : "badge-primary";
      const statusText = isDone ? "✓ ทำสำเร็จแล้ว" : "รอดำเนินการ";

      const exNames = plan.exerciseIds
        .map((id) => {
          const ex = AppState.exercises.find((e) => e.id === id);
          return ex ? ex.name.split(" ")[0] : "";
        })
        .filter(Boolean)
        .join(", ");

      return `
      <div class="card schedule-card ${isDone ? "completed" : ""}">
        <div class="schedule-card-header">
          <span class="schedule-time-badge">
            📅 ${plan.dayName} (${plan.date || "เร็วๆ นี้"}) • ⏰ ${plan.time} น.
          </span>
          <span class="badge ${badgeClass}">${statusText}</span>
        </div>
        <div style="font-weight: 700; font-size: 15px; margin-bottom: 4px;">
          ${plan.name}
        </div>
        <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 10px;">
          ท่า: ${exNames} | เวลารวม: ${plan.totalDuration} นาที
          ${plan.notes ? `<br><em>หมายเหตุ: ${plan.notes}</em>` : ""}
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <button class="btn btn-outline btn-sm" onclick="viewPlanDetail('${plan.id}')">รายละเอียด</button>
          ${
            !isDone
              ? `<button class="btn btn-secondary btn-sm" onclick="startWorkoutLog('${plan.id}')">✓ บันทึกว่าทำเสร็จ</button>`
              : `<button class="btn btn-outline btn-sm" onclick="startWorkoutLog('${plan.id}')">ดู/แก้ไขผลที่บันทึก</button>`
          }
          <button class="btn btn-danger-outline btn-sm" onclick="deletePlanMock('${plan.id}')" title="ลบแผน">ลบ</button>
        </div>
      </div>
    `;
    })
    .join("");
}

function viewPlanDetail(planId) {
  const plan = AppState.plans.find((p) => p.id === planId);
  if (!plan) return;

  const exList = plan.exerciseIds
    .map((id) => {
      const ex = AppState.exercises.find((e) => e.id === id);
      return ex ? `• ${ex.name} (${ex.duration} นาที)` : "";
    })
    .filter(Boolean)
    .join("\n");

  alert(
    `📋 ข้อมูลแผน: ${plan.name}\n` +
      `วัน-เวลา: ${plan.dayName} ${plan.time} น.\n` +
      `สถานะ: ${plan.status === "completed" ? "ทำสำเร็จแล้ว" : "ยังไม่ได้ทำ"}\n\n` +
      `รายการท่า:\n${exList}\n\n` +
      `เวลารวม: ${plan.totalDuration} นาที\n` +
      `หมายเหตุ: ${plan.notes || "ไม่มี"}`
  );
}

function deletePlanMock(planId) {
  if (confirm("ต้องการลบแผนนี้ออกจากตารางจำลองใช่หรือไม่?")) {
    AppState.plans = AppState.plans.filter((p) => p.id !== planId);
    showMockSimulationNotice(
      "ลบแผนออกจากหน่วยความจำ",
      "แผนถูกลบออกจากหน้าจอเรียบร้อยแล้ว (ยังไม่มีการเชื่อมต่อ Database จริง)"
    );
    renderScheduleList();
    renderDashboard();
  }
}

// ==========================================================================
// 9. จัดการหน้าจอ 9: บันทึกผลการออกกำลังกาย (Screen 9: Log Workout)
// ==========================================================================

function startWorkoutLog(planId) {
  AppState.activeLoggingPlanId = planId;
  const plan = AppState.plans.find((p) => p.id === planId);
  if (!plan) return;

  const modal = document.getElementById("log-workout-modal");
  const planTitleEl = document.getElementById("log-modal-plan-name");
  const planMetaEl = document.getElementById("log-modal-plan-meta");
  const durationInput = document.getElementById("log-actual-duration");
  const notesInput = document.getElementById("log-modal-notes");

  if (planTitleEl) planTitleEl.textContent = plan.name;
  if (planMetaEl)
    planMetaEl.textContent = `ตารางเวลา: ${plan.dayName} ${plan.time} น. (แผนกำหนด ${plan.totalDuration} นาที)`;
  if (durationInput) durationInput.value = plan.log ? plan.log.actualDuration : plan.totalDuration;
  if (notesInput) notesInput.value = plan.log ? plan.log.note : "";

  if (modal) modal.classList.add("show");
}

function closeLogWorkoutModal() {
  const modal = document.getElementById("log-workout-modal");
  if (modal) modal.classList.remove("show");
}

function setupLogWorkoutSubmit() {
  const btnSubmit = document.getElementById("btn-submit-workout-log");
  if (!btnSubmit) return;

  btnSubmit.addEventListener("click", () => {
    const durationInput = document.getElementById("log-actual-duration");
    const statusSelect = document.getElementById("log-status-select");
    const feelingSelect = document.getElementById("log-feeling-select");
    const notesInput = document.getElementById("log-modal-notes");

    const durationVal = parseInt(durationInput.value, 10);
    if (isNaN(durationVal) || durationVal <= 0) {
      durationInput.classList.add("is-invalid");
      return;
    }
    durationInput.classList.remove("is-invalid");

    const targetPlan = AppState.plans.find((p) => p.id === AppState.activeLoggingPlanId);
    if (targetPlan) {
      const isCompleted = statusSelect.value === "ทำสำเร็จ";
      targetPlan.status = isCompleted ? "completed" : "pending";
      targetPlan.log = {
        completedAt: new Date().toLocaleString("th-TH"),
        actualDuration: durationVal,
        feeling: feelingSelect.value,
        note: notesInput.value.trim()
      };

      // อัปเดตสถิติจำลอง
      AppState.stats.completedDaysThisWeek = AppState.plans.filter((p) => p.status === "completed").length;
      AppState.stats.totalMinutesThisWeek += durationVal;

      closeLogWorkoutModal();

      // แสดงการแจ้งเตือนจำลองอย่างชัดเจน (ตามข้อกำหนด: ไม่แสดงว่าบันทึกลง Database จริง)
      showMockSimulationNotice(
        "บันทึกผลการออกกำลังกายใน Mock State",
        `แผน: ${targetPlan.name}, เวลาที่ทำจริง: ${durationVal} นาที, ความรู้สึก: ${feelingSelect.value} (ยังไม่มีการเชื่อมต่อ Backend / Database จริง)`
      );

      // รีเฟรชตารางและแดชบอร์ด
      renderScheduleList();
      renderDashboard();
    }
  });
}

// ==========================================================================
// 10. จัดการหน้าจอ 10: ความคืบหน้าและสถิติ (Screen 10: Progress & Stats)
// ==========================================================================

function renderStatsView() {
  const targetDays = AppState.stats.targetDaysPerWeek || 5;
  const completedDays = AppState.plans.filter((p) => p.status === "completed").length;
  const percentage = Math.min(100, Math.round((completedDays / targetDays) * 100));

  const countEl = document.getElementById("stats-summary-count");
  const barEl = document.getElementById("stats-progress-bar");
  const minutesEl = document.getElementById("stats-total-minutes");
  const historyListEl = document.getElementById("stats-history-list");

  if (countEl) countEl.textContent = `ทำสำเร็จ ${completedDays} จาก ${targetDays} วัน`;
  if (barEl) {
    barEl.style.width = `${percentage}%`;
    barEl.textContent = `${percentage}%`;
  }
  if (minutesEl) minutesEl.textContent = `เวลารวมสัปดาห์นี้: ${AppState.stats.totalMinutesThisWeek} นาที`;

  if (historyListEl) {
    const completedPlans = AppState.plans.filter((p) => p.status === "completed");
    if (completedPlans.length === 0) {
      historyListEl.innerHTML = `<div style="text-align: center; color: var(--text-muted); padding: 16px;">ยังไม่มีประวัติการทำเสร็จ</div>`;
    } else {
      historyListEl.innerHTML = completedPlans
        .map(
          (p) => `
        <div class="history-item">
          <div>
            <strong>• ${p.dayName} (${p.date || "สัปดาห์นี้"}): ${p.name}</strong>
            <div style="font-size: 12px; color: var(--text-muted);">
              ความรู้สึก: ${p.log ? p.log.feeling : "สบายดี"} ${p.log && p.log.note ? `| หมายเหตุ: ${p.log.note}` : ""}
            </div>
          </div>
          <span class="badge badge-secondary">${p.log ? p.log.actualDuration : p.totalDuration} นาที</span>
        </div>
      `
        )
        .join("");
    }
  }
}

// ==========================================================================
// 11. ฟังก์ชันจัดการข้อมูลท่าออกกำลังกายสำหรับผู้ดูแลระบบ (Admin Exercise: FR-10)
// ==========================================================================

function openAdminExerciseModal() {
  const modal = document.getElementById("admin-exercise-modal");
  if (modal) {
    renderAdminExerciseList();
    modal.classList.add("show");
  }
}

function closeAdminExerciseModal() {
  const modal = document.getElementById("admin-exercise-modal");
  if (modal) modal.classList.remove("show");
}

function renderAdminExerciseList() {
  const listEl = document.getElementById("admin-exercise-list-body");
  if (!listEl) return;

  listEl.innerHTML = AppState.exercises
    .map(
      (ex) => `
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid var(--border-color); font-size: 13px;">
      <div>
        <strong>${ex.name}</strong>
        <div style="color: var(--text-muted); font-size: 11px;">${ex.category} • ${ex.level} • ${ex.duration} นาที</div>
      </div>
      <button class="btn btn-danger-outline btn-sm" onclick="adminDeleteExercise('${ex.id}')">ลบ</button>
    </div>
  `
    )
    .join("");
}

function adminDeleteExercise(exerciseId) {
  if (confirm("ต้องการลบท่านี้ออกจากคลังจำลองใช่หรือไม่?")) {
    AppState.exercises = AppState.exercises.filter((e) => e.id !== exerciseId);
    renderAdminExerciseList();
    renderExerciseList();
    showMockSimulationNotice(
      "ลบท่าออกกำลังกายจาก Mock Data",
      "ลบท่าเรียบร้อยแล้ว (ยังไม่ได้เชื่อมต่อ Database จริง)"
    );
  }
}

function setupAdminAddExerciseForm() {
  const btnAdd = document.getElementById("btn-admin-add-exercise");
  if (!btnAdd) return;

  btnAdd.addEventListener("click", () => {
    const nameInput = document.getElementById("admin-ex-name");
    const catSelect = document.getElementById("admin-ex-cat");
    const durInput = document.getElementById("admin-ex-dur");
    const levelSelect = document.getElementById("admin-ex-level");

    if (!nameInput.value.trim()) {
      nameInput.classList.add("is-invalid");
      return;
    }
    nameInput.classList.remove("is-invalid");

    const dur = parseInt(durInput.value, 10) || 5;

    const newEx = {
      id: "ex_" + Date.now(),
      name: nameInput.value.trim(),
      category: catSelect.value,
      level: levelSelect.value,
      duration: dur,
      calories: dur * 5,
      targetMuscles: "กล้ามเนื้อทั่วไป",
      imageEmoji: "🏋️",
      description: "ท่าออกกำลังกายใหม่ที่เพิ่มโดยผู้ดูแลระบบจำลอง",
      steps: ["เตรียมร่างกายและทรงตัว", "ปฏิบัติตามคำแนะนำอย่างถูกต้อง"],
      tips: "หายใจอย่างสม่ำเสมอ"
    };

    AppState.exercises.unshift(newEx);
    nameInput.value = "";
    renderAdminExerciseList();
    renderExerciseList();

    showMockSimulationNotice(
      "เพิ่มท่าออกกำลังกายใหม่ (ผู้ดูแลระบบ)",
      `ท่า "${newEx.name}" ถูกเพิ่มเข้าสู่รายการจำลองเรียบร้อยแล้ว (ยังไม่มีการบันทึกลง Database จริงตามข้อกำหนด)`
    );
  });
}

// ==========================================================================
// 12. การเริ่มต้นระบบ (Initialization)
// ==========================================================================

document.addEventListener("DOMContentLoaded", () => {
  // ตั้งค่าปุ่ม Bottom Navigation
  const navButtons = document.querySelectorAll(".nav-item");
  navButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetScreen = btn.getAttribute("data-target");
      if (targetScreen) navigateTo(targetScreen);
    });
  });

  // ตั้งค่าปุ่มลัดอื่นๆ
  document.querySelectorAll("[data-navigate]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = btn.getAttribute("data-navigate");
      if (target) navigateTo(target);
    });
  });

  // ผูกการทำงานของฟอร์มต่างๆ
  setupLoginForm();
  setupProfileSubmit();
  setupExerciseFilters();
  setupCreatePlanSubmit();
  setupConfirmPlanActions();
  setupLogWorkoutSubmit();
  setupAdminAddExerciseForm();

  // จัดการการเปลี่ยน URL Hash เพื่อให้กด Back/Forward หรือแชร์ลิงก์ได้
  window.addEventListener("hashchange", () => {
    const hash = window.location.hash.replace("#", "");
    if (hash) {
      const screenId = hash.startsWith("screen-") ? hash : `screen-${hash}`;
      if (document.getElementById(screenId)) {
        navigateTo(screenId);
      }
    }
  });

  // ปุ่มสลับโหมดมุมมอง Full-Width vs Phone Frame บนเดสก์ท็อป
  const btnToggleView = document.getElementById("btn-toggle-view");
  if (btnToggleView) {
    btnToggleView.addEventListener("click", () => {
      document.body.classList.toggle("full-width-mode");
      btnToggleView.textContent = document.body.classList.contains("full-width-mode")
        ? "📱 โหมดมือถือ"
        : "🖥️ โหมดขยาย";
    });
  }

  // เริ่มต้นที่หน้าจอ 1 (หน้าเริ่มต้น / Welcome) เป็นค่าเริ่มต้น หรือตาม Hash ถ้ามี
  const initialHash = window.location.hash.replace("#", "");
  if (initialHash && document.getElementById(`screen-${initialHash}`)) {
    navigateTo(`screen-${initialHash}`);
  } else {
    navigateTo("screen-login");
  }
});
