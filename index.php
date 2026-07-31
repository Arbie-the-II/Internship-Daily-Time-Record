<?php 
include './main.php';
// Set up our initial variables - we'll use these later
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DICT Internship Timesheet</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="./assets/images/Dict.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="./assets/css/index.css">

  <?php
  $has_active_timein = false;
  $active_timein_session = false;

  

  if (!empty($selected_intern_id) && isset($current_timesheet) && is_array($current_timesheet)) {
      if (!isTimeEmpty($current_timesheet['am_timein']) && isTimeEmpty($current_timesheet['am_timeOut'])) {
          $has_active_timein = true;
      } else if (!isTimeEmpty($current_timesheet['pm_timein']) && isTimeEmpty($current_timesheet['pm_timeout'])) {
          $has_active_timein = true;
      }

      if (isset($_SESSION['timein_timestamp']) && $has_active_timein) {
          $active_timein_session = true;
      }

      if (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) {
          $has_active_pause = true;
      }
  }

  $system_settings = [];
  try {
      $settings_stmt = $conn->query("SELECT * FROM system_settings");
      while ($row = $settings_stmt->fetch(PDO::FETCH_ASSOC)) {
          $system_settings[$row['setting_key']] = $row['setting_value'];
      }
  } catch (Exception $e) {}

  $company_name = $system_settings['company_name'] ?? 'DICT Internship Timesheet';
  $company_header = $system_settings['company_header'] ?? 'Department of Information and Communication Technology';
  $logo_path = $system_settings['logo_path'] ?? './assets/images/Dict.png';

  // --- INTERCEPT MODAL SCHEDULE SUBMISSIONS IMMEDIATELY ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_individual_schedule') {
    global $conn;
    
    // FIX: Gracefully evaluate both matching key parameters to ensure context isn't lost
    $target_intern = isset($_POST['intern_id']) ? (int)$_POST['intern_id'] : (isset($_POST['schedule_intern_id']) ? (int)$_POST['schedule_intern_id'] : 0);
    $effective_date = !empty($_POST['effective_date']) ? date('Y-m-d', strtotime($_POST['effective_date'])) : date('Y-m-d');
    $selected_days = isset($_POST['days']) ? $_POST['days'] : [];
    
    if ($target_intern > 0) {
        // Transpile array to clean database comma-separated values (e.g. "1,3,5")
        $clean_days_csv = !empty($selected_days) ? implode(',', array_map('intval', $selected_days)) : '1,2,3,4,5';
        
        try {
            // FIX: Removed `no_absences` column entirely to support your table drop optimization safely
            $insert_sql = $conn->prepare("INSERT INTO `schedules` (`intern_id`, `schedule`, `effective_date`) VALUES (:intern_id, :schedule, :effective_date)");
            $insert_sql->bindParam(':intern_id', $target_intern, PDO::PARAM_INT);
            $insert_sql->bindParam(':schedule', $clean_days_csv, PDO::PARAM_STR);
            $insert_sql->bindParam(':effective_date', $effective_date, PDO::PARAM_STR);
            
            if ($insert_sql->execute()) {
                // Redirect back cleanly using the exact active context URL
                echo "<script>
                    alert('Schedule rule updated safely! History preserved.');
                    window.location.replace('index.php?intern_id=" . $target_intern . "');
                </script>";
                exit;
            }
        } catch (PDOException $e) {
            echo "<script>alert('Database Error Details: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}

// Rest of your index.php follow up rules below...
$has_active_pause = false;
  ?>

  <?php if($active_timein_session): ?>
    <input type="hidden" id="php-timein-timestamp" value="<?php echo $_SESSION['timein_timestamp']; ?>">
  <?php endif; ?>
  

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const hasActiveTimin = <?php echo $has_active_timein ? 'true' : 'false'; ?>;
      const selectedInternId = "<?php echo $selected_intern_id ?? ''; ?>";
      if (hasActiveTimin && selectedInternId) {
        sessionStorage.setItem('timein_intern_id', selectedInternId);
      }
    });
  </script>
</head>
<body class="bg-gray-50 min-h-screen">
  <div class="container mx-auto px-4 py-6">
    <?php include './components/header.php'; ?>
    <?php include './components/alert-message.php'; ?>
    <?php include './components/pause-status.php'; ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <!-- Sidebar -->
      <div class="lg:col-span-3">
        <?php include './components/sidebar-actions.php'; ?>
      </div>

      <!-- Main -->
      <div class="lg:col-span-9">
        <?php include './components/time-management.php'; ?>
        <?php include './components/timesheet-status.php'; ?>
      </div>
    </div>

    <?php include './components/timesheet-records.php'; ?>
  </div>

  <!-- Modals -->
  <?php 
    include './components/modals/delete-modal.php';
    include './components/modals/reset-modal.php';
    include './components/modals/delete-all-modal.php';
    include './components/modals/export-modal.php';
    include './components/modals/overtime-modal.php';
    include './components/modals/pause-modal.php';
    include './components/modals/settings-modal.php'; 
    include './components/modals/note-modal.php';
    include './components/modals/time-adjustment-modal.php'; 
    include './components/modals/about-us-modal.php';
    include './components/modals/face-scanner-modal.php'; 
    include './components/modals/camera-capture-modal.php';
    include './components/modals/photo-gallery-modal.php';
    include './components/modals/admin-limit-modal.php';
    include './components/modals/cast-pm-out-modal.php';
    include './components/modals/exportInternDTR-modal.php';
    include './components/modals/system-enhance1.php';
    include './components/modals/edit-schedule-modal.php';
  ?>

  <!-- Scripts -->
  <link rel="stylesheet" href="./assets/css/face-scanner.css">
  <script src="./assets/js/utils.js"></script>
  <script src="./assets/js/core.js"></script>
  <script src="./assets/js/live-counters.js"></script>
  <script src="./assets/js/delete-student.js"></script>
  <script src="./assets/js/reset-entries.js"></script>
  <script src="./assets/js/export.js?v=<?php echo filemtime('./assets/js/export.js'); ?>"></script>
  <script src="./assets/js/overtime.js"></script>
  <script src="./assets/js/pause.js"></script>
  <script src="./assets/js/settings.js"></script>
  <script src="./assets/js/notes.js"></script>
  <script src="./assets/js/time-adjustments.js"></script>
  <script src="./assets/js/button-controls.js"></script>
  <script src="./assets/js/overtime-counter.js"></script>
  <script src="./assets/js/about-us.js"></script>
  <script src="./assets/js/index.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
  <script src="./assets/js/face-scanner.js"></script>
  <script src="./assets/js/camera-capture.js"></script>
  <script src="./assets/js/photo-gallery.js"></script>
  <script src="./assets/js/exportForm6.js"></script>

  <!-- JS for Export Modal -->
  <script>
    function openDownloadModal() {
      document.getElementById('downloadModal').classList.remove('hidden');
    }

    function closeDownloadModal() {
      document.getElementById('downloadModal').classList.add('hidden');
    }

    function openAdminModal() {
    const modal = document.getElementById('adminLimitModal');
    const overlay = document.getElementById('adminLimitOverlay');
    const content = document.getElementById('adminLimitContent');
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        overlay.classList.add('opacity-100');
        content.classList.remove('scale-90');
        content.classList.add('scale-100');
    }, 10);
}

function closeAdminModal() {
    const overlay = document.getElementById('adminLimitOverlay');
    const content = document.getElementById('adminLimitContent');
    
    overlay.classList.remove('opacity-100');
    content.classList.add('scale-90');
    
    setTimeout(() => {
        document.getElementById('adminLimitModal').classList.add('hidden');
    }, 300);
}

    function sendToGoogleSheet() {
      fetch('export_to_sheets.php')
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          closeDownloadModal();
        })
        .catch(err => {
          alert("Failed to send to Google Sheet.");
          console.error(err);
        });
    }
function openCastPmModal() {
    const modal = document.getElementById('castPmModal');
    const overlay = document.getElementById('castPmOverlay');
    const content = document.getElementById('castPmContent');
    
    modal.classList.remove('hidden');
    
    setTimeout(() => {
        overlay.classList.add('opacity-100');
        content.classList.remove('scale-90');
        content.classList.add('scale-100');
    }, 10);
}

function closeCastPmModal() {
    const overlay = document.getElementById('castPmOverlay');
    const content = document.getElementById('castPmContent');
    
    overlay.classList.remove('opacity-100');
    content.className = "bg-white rounded-2xl shadow-2xl max-w-md w-full mx-auto overflow-hidden transform transition-all duration-300 scale-90";
    
    setTimeout(() => {
        document.getElementById('castPmModal').classList.add('hidden');
    }, 300);
}

// --- Individualized Schedule Tracking Modal Trigger Engine ---
function openScheduleModal() {
    const modal = document.getElementById('editScheduleModal');
    const overlay = document.getElementById('scheduleModalOverlay');
    const content = document.getElementById('scheduleModalContent');
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        overlay.classList.add('opacity-100');
        content.classList.remove('scale-90');
        content.classList.add('scale-100');
    }, 10);
}

// --- Close Schedule Tracking Modal ---
function closeScheduleModal() {
    const modal = document.getElementById('editScheduleModal');
    const overlay = document.getElementById('scheduleModalOverlay');
    const content = document.getElementById('scheduleModalContent');
    
    overlay.classList.remove('opacity-100');
    content.classList.add('scale-90');
    content.classList.remove('scale-100');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}
  </script>
</body>
</html>