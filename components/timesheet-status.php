<?php if(!empty($selected_intern_id) && isset($current_timesheet) && $current_timesheet): ?>
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
    <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-4 py-3">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-2">
            <h2 class="text-lg font-semibold text-white flex items-center">
                <i class="fas fa-clipboard-check mr-2"></i>
                Today's Timesheet Status
            </h2>
            <div class="flex flex-col sm:flex-row gap-2">
                <div class="text-sm bg-white bg-opacity-20 text-white px-3 py-1 rounded-full border border-white border-opacity-30">
                    <span class="font-medium">Overall:</span> 
                    <span class="font-bold"><?php echo formatDuration($total_time_rendered); ?></span>
                </div>
                <div class="text-sm bg-white bg-opacity-20 text-white px-3 py-1 rounded-full border border-white border-opacity-30">
                    <span class="font-medium">Required:</span> 
                    <span class="font-bold"><?php echo (is_array($intern_details) && isset($intern_details['Required_Hours_Rendered'])) ? $intern_details['Required_Hours_Rendered'] : '0'; ?> hours</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Morning Status -->
            <div class="bg-gray-50 rounded-lg p-4 border-l-4 <?php echo !isTimeEmpty($current_timesheet['am_timein']) ? 'border-green-500' : 'border-gray-300'; ?> hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-gray-600">Morning Time-In</h3>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center <?php echo !isTimeEmpty($current_timesheet['am_timein']) ? 'bg-green-100 text-green-500' : 'bg-gray-100 text-gray-300'; ?>">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 <?php echo !isTimeEmpty($current_timesheet['am_timein']) ? 'text-green-600' : 'text-gray-400'; ?>">
                    <?php echo formatTime($current_timesheet['am_timein']); ?>
                </p>
            </div>
            
            <!-- Morning Time-Out -->
            <div class="bg-gray-50 rounded-lg p-4 border-l-4 <?php echo !isTimeEmpty($current_timesheet['am_timeOut']) ? 'border-red-500' : 'border-gray-300'; ?> hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-gray-600">Morning Time-Out</h3>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center <?php echo !isTimeEmpty($current_timesheet['am_timeOut']) ? 'bg-red-100 text-red-500' : 'bg-gray-100 text-gray-300'; ?>">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 <?php echo !isTimeEmpty($current_timesheet['am_timeOut']) ? 'text-red-600' : 'text-gray-400'; ?>">
                    <?php echo formatTime($current_timesheet['am_timeOut']); ?>
                </p>
            </div>
            
            <!-- Afternoon Status -->
            <div class="bg-gray-50 rounded-lg p-4 border-l-4 <?php echo !isTimeEmpty($current_timesheet['pm_timein']) ? 'border-green-500' : 'border-gray-300'; ?> hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-gray-600">Afternoon Time-In</h3>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center <?php echo !isTimeEmpty($current_timesheet['pm_timein']) ? 'bg-green-100 text-green-500' : 'bg-gray-100 text-gray-300'; ?>">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 <?php echo !isTimeEmpty($current_timesheet['pm_timein']) ? 'text-green-600' : 'text-gray-400'; ?>">
                    <?php echo formatTime($current_timesheet['pm_timein']); ?>
                </p>
            </div>
            
            <!-- Afternoon Time-Out -->
            <div class="bg-gray-50 rounded-lg p-4 border-l-4 <?php echo !isTimeEmpty($current_timesheet['pm_timeout']) ? 'border-red-500' : 'border-gray-300'; ?> hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-gray-600">Afternoon Time-Out</h3>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center <?php echo !isTimeEmpty($current_timesheet['pm_timeout']) ? 'bg-red-100 text-red-500' : 'bg-gray-100 text-gray-300'; ?>">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 <?php echo !isTimeEmpty($current_timesheet['pm_timeout']) ? 'text-red-600' : 'text-gray-400'; ?>">
                    <?php echo formatTime($current_timesheet['pm_timeout']); ?>
                </p>
            </div>
            
            <!-- Overtime Status - Only show when there's actual overtime activity -->
            <?php 
            $has_overtime_activity = (!isTimeEmpty($current_timesheet['overtime_start']) || 
                                     !isTimeEmpty($current_timesheet['overtime_end']) || 
                                     (isset($_SESSION['overtime_active']) && $_SESSION['overtime_intern_id'] == $selected_intern_id));

            if($has_overtime_activity): 
            ?>x
            <div class="col-span-1 sm:col-span-2 lg:col-span-4">
                <div class="bg-gray-50 rounded-lg p-4 border-l-4 <?php echo (!isTimeEmpty($current_timesheet['overtime_start']) && isTimeEmpty($current_timesheet['overtime_end'])) ? 'border-amber-500' : 'border-amber-300'; ?> hover:shadow-md transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-medium text-gray-600">
                            <?php echo (!isTimeEmpty($current_timesheet['overtime_start']) && isTimeEmpty($current_timesheet['overtime_end'])) ? 'Active Overtime' : 'Overtime Session'; ?>
                        </h3>
                        <div class="w-8 h-8 rounded-full flex items-center justify-center <?php echo (!isTimeEmpty($current_timesheet['overtime_start']) && isTimeEmpty($current_timesheet['overtime_end'])) ? 'bg-amber-100 text-amber-500' : 'bg-amber-100 text-amber-400'; ?>">
                            <i class="fas fa-business-time"></i>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-2">
                        <div>
                            <p class="text-xs text-gray-500">Start Time:</p>
                            <p class="text-lg font-bold <?php echo !isTimeEmpty($current_timesheet['overtime_start']) ? 'text-amber-600' : 'text-gray-400'; ?>">
                                <?php 
                                if(!isTimeEmpty($current_timesheet['overtime_start'])) {
                                    echo formatTime($current_timesheet['overtime_start']);
                                } elseif(isset($_SESSION['overtime_start']) && $_SESSION['overtime_intern_id'] == $selected_intern_id) {
                                    echo formatTime($_SESSION['overtime_start']);
                                } else {
                                    echo '--:--';
                                } 
                                ?>
                            </p>
                        </div>
                        
                        <div>
                            <p class="text-xs text-gray-500">End Time:</p>
                            <p class="text-lg font-bold <?php echo !isTimeEmpty($current_timesheet['overtime_end']) ? 'text-amber-600' : 'text-gray-400'; ?>">
                                <?php echo formatTime($current_timesheet['overtime_end']); ?>
                            </p>
                        </div>
                        
                        <div>
                            <p class="text-xs text-gray-500">Duration:</p>
                            <p class="text-lg font-bold <?php echo !isTimeEmpty($current_timesheet['overtime_hours']) ? 'text-amber-600' : 'text-gray-400'; ?>">
                                <?php 
                                if(!isTimeEmpty($current_timesheet['overtime_hours'])) {
                                    echo formatDuration($current_timesheet['overtime_hours']);
                                } else if(!isTimeEmpty($current_timesheet['overtime_start']) && isTimeEmpty($current_timesheet['overtime_end'])) {
                                    echo '<span id="live-overtime-duration">Ongoing</span>';
                                    echo '<input type="hidden" id="live-overtime-start" value="' . strtotime($current_timesheet['overtime_start']) . '">';
                                } else {
                                    echo '--:--';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if(!isTimeEmpty($current_timesheet['overtime_start']) && isTimeEmpty($current_timesheet['overtime_end'])): ?>
                    <div class="mt-2 pt-2 border-t border-amber-200">
                        <p class="text-xs text-amber-700 flex items-center">
                            <i class="fas fa-info-circle mr-1"></i>
                            Overtime in progress. Time out to complete your overtime session.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Pause Status -->
            <?php if(isset($current_timesheet['pause_duration']) && !isTimeEmpty($current_timesheet['pause_duration']) || 
                      (isset($current_timesheet['pause_start']) && !isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end']))): ?>
            <div class="col-span-1 sm:col-span-2 lg:col-span-4">
                <div class="bg-gray-50 rounded-lg p-4 border-l-4 <?php echo (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) ? 'border-purple-600' : 'border-purple-500'; ?> hover:shadow-md transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-medium text-gray-600">
                            <?php echo (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) ? 'Active Pause' : 'Total Pause Duration'; ?>
                        </h3>
                        <div class="w-8 h-8 rounded-full flex items-center justify-center <?php echo (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) ? 'bg-purple-100 text-purple-600' : 'bg-purple-100 text-purple-500'; ?>">
                            <i class="fas <?php echo (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) ? 'fa-pause-circle' : 'fa-hourglass'; ?>"></i>
                        </div>
                    </div>
                    <p class="text-xl font-bold mt-1 <?php echo (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) ? 'text-purple-600' : 'text-purple-600'; ?>">
                        <?php 
                        if(!isTimeEmpty($current_timesheet['pause_duration'])) {
                            $pause_duration_display = formatDuration($current_timesheet['pause_duration']);
                            
                            if(!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) {
                                // Active pause - will accumulate more time
                                echo $pause_duration_display . ' <span class="text-xs text-purple-600">+ counting</span>';
                                echo '<input type="hidden" id="accumulated-pause-time" value="' . timeToSeconds($current_timesheet['pause_duration']) . '">';
                            } else {
                                echo $pause_duration_display;
                            }
                        } elseif(!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) {
                            echo '<span id="live-pause-duration" class="text-purple-600">00:00:00</span>';
                            echo '<input type="hidden" id="live-pause-start" value="' . strtotime($current_timesheet['pause_start']) . '">';
                        } else {
                            echo '--:--';
                        }
                        ?>
                    </p>
                    
                    <?php
                    // Display number of pauses today
                    try {
                        // First check if the table exists
                        $table_check = $conn->query("SHOW TABLES LIKE 'pause_history'");
                        if ($table_check->rowCount() > 0) {
                            $pause_count_stmt = $conn->prepare("SELECT COUNT(*) as pause_count FROM pause_history 
                                                      WHERE intern_id = :intern_id AND DATE(created_at) = CURRENT_DATE()");
                            $pause_count_stmt->bindParam(':intern_id', $selected_intern_id);
                            $pause_count_stmt->execute();
                            $pause_count = $pause_count_stmt->fetch(PDO::FETCH_ASSOC)['pause_count'];
                            
                            if($pause_count > 0 || (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end']))): 
                                $current_count = (!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) ? 1 : 0;
                                $total_count = $pause_count + $current_count;
                            ?>
                            <p class="text-xs text-gray-500 mt-1">
                                <span class="bg-purple-100 text-purple-800 px-1.5 py-0.5 rounded-full text-xs">
                                    <?php echo $total_count; ?> pause<?php echo $total_count > 1 ? 's' : ''; ?> today
                                </span>
                            </p>
                            <?php endif;
                        }
                    } catch (Exception $e) {
                        // Ignore errors
                    }
                    ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Hours Summary -->
        <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="bg-gradient-to-r from-primary-50 to-primary-100 rounded-lg p-4 border-l-4 border-primary-500 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-primary-700">Morning Hours</h3>
                    <div class="w-8 h-8 rounded-full bg-primary-200 flex items-center justify-center text-primary-600">
                        <i class="fas fa-sun"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 text-primary-800">
                    <?php 
  // Get seconds from the raw In and Out times instead of the pre-calculated column
  $ts_in = strtotime($current_timesheet['am_timein']);
  $ts_out = strtotime($current_timesheet['am_timeOut']);
  $cap = strtotime(date('Y-m-d', $ts_in) . ' 12:00:00');
  
  $seconds = max(0, min($ts_out, $cap) - $ts_in);
  
  if ($seconds >= 18000) {
      echo "5hr";
  } else {
      echo formatDuration($current_timesheet['am_hours_worked']);
  }
?>
                </p>
            </div>
            
            <div class="bg-gradient-to-r from-primary-50 to-primary-100 rounded-lg p-4 border-l-4 border-primary-500 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-primary-700">Afternoon Hours</h3>
                    <div class="w-8 h-8 rounded-full bg-primary-200 flex items-center justify-center text-primary-600">
                        <i class="fas fa-moon"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 text-primary-800">
    <?php 
    if(!isTimeEmpty($current_timesheet['pm_timein']) && !isTimeEmpty($current_timesheet['pm_timeout'])): 
        
        $row_date = date('Y-m-d', strtotime($current_timesheet['created_at']));
        $intern_id = $current_timesheet['intern_id']; 

        // 1. Fetch Custom Limit (The "Cast" feature)
        $custom_stmt = $conn->prepare("SELECT custom_pm_out, is_active FROM intern_custom_limits 
                                    WHERE intern_id = ? AND effective_date <= ? 
                                    ORDER BY effective_date DESC LIMIT 1");
        $custom_stmt->execute([$intern_id, $row_date]);
        $custom_row = $custom_stmt->fetch(PDO::FETCH_ASSOC);
        $custom_limit = ($custom_row && $custom_row['is_active'] == 1) ? $custom_row['custom_pm_out'] : false;

        if ($custom_limit) {
            $official_end_time = strtotime($row_date . ' ' . $custom_limit);
        } else {
            // 2. Fallback to System Rule (8hrs = 5pm, 9hrs+ = 6pm)
            $hist = $conn->prepare("SELECT setting_value FROM settings_history 
                                    WHERE effective_date <= ? AND setting_key = 'max_daily_hours'
                                    ORDER BY effective_date DESC LIMIT 1");
            $hist->execute([$row_date]);
            $db_rule = $hist->fetchColumn();
            $required_hrs = ($db_rule !== false) ? (float)$db_rule : 8.0;

            // If required hours is 8, cap at 5pm (13 + 4). If 9, cap at 6pm (13 + 5).
            $pm_shift_length = ($required_hrs <= 8) ? 5 : 6; 
            $official_end_time = strtotime($row_date . ' ' . (13 + $pm_shift_length) . ':00:00');
        }

        // 3. Calculation
        $actual_in = strtotime($row_date . ' ' . $current_timesheet['pm_timein']);
        $actual_out = strtotime($row_date . ' ' . $current_timesheet['pm_timeout']);
        $official_start = strtotime($row_date . ' 13:00:00');

        // Apply Caps: Don't start before 1pm, don't end after Official End
        $start_counting = max($actual_in, $official_start);
        $end_counting = min($actual_out, $official_end_time);
        
        $pm_seconds = $end_counting - $start_counting;

        if ($pm_seconds > 0): 
            $h = floor($pm_seconds / 3600);
            $m = floor(($pm_seconds / 60) % 60);
            
            // Format to match your desired look: "4hr 30m" or "4hr"
            if ($h > 0 && $m > 0) {
                echo $h . "hr " . $m . "m";
            } elseif ($h > 0) {
                echo $h . "hr";
            } else {
                echo $m . "m";
            }
        else: 
            echo "-";
        endif;
    else: 
        echo "-";
    endif; 
    ?>
</p>
            </div>
            
            <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-lg p-4 border-l-4 border-amber-500 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-amber-700">Overtime Hours</h3>
                    <div class="w-8 h-8 rounded-full bg-amber-200 flex items-center justify-center text-amber-600">
                        <i class="fas fa-business-time"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 text-amber-800">
                    <?php echo isset($current_timesheet['overtime_hours']) && !isTimeEmpty($current_timesheet['overtime_hours']) ? formatDuration($current_timesheet['overtime_hours']) : '-'; ?>
                </p>
            </div>
            
            <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg p-4 border-l-4 border-purple-500 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-purple-700">Total Pause</h3>
                    <div class="w-8 h-8 rounded-full bg-purple-200 flex items-center justify-center text-purple-600">
                        <i class="fas fa-hourglass"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 text-purple-800">
                    <?php 
                    if(!isTimeEmpty($current_timesheet['pause_duration'])) {
                        $pause_duration_display = formatDuration($current_timesheet['pause_duration']);
                        
                        if(!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) {
                            // Active pause - will accumulate more time
                            echo $pause_duration_display . ' <span class="text-xs text-purple-600">+</span>';
                            echo '<input type="hidden" id="accumulated-pause-time" value="' . timeToSeconds($current_timesheet['pause_duration']) . '">';
                        } else {
                            echo $pause_duration_display;
                        }
                    } elseif(!isTimeEmpty($current_timesheet['pause_start']) && isTimeEmpty($current_timesheet['pause_end'])) {
                        echo '<span id="live-pause-duration" class="text-purple-600">00:00:00</span>';
                        echo '<input type="hidden" id="live-pause-start" value="' . strtotime($current_timesheet['pause_start']) . '">';
                    } else {
                        echo '-';
                    }
                    ?>
                </p>
            </div>
            
        <div class="bg-gradient-to-r from-primary-100 to-primary-200 rounded-lg p-4 border-l-4 border-primary-600 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-primary-800">Total Hours</h3>
                    <div class="w-8 h-8 rounded-full bg-primary-300 flex items-center justify-center text-primary-700">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <p class="text-xl font-bold mt-1 text-primary-900">
                    <?php 
                    if(!isTimeEmpty($current_timesheet['day_total_hours'])) {
                        $total_val = $current_timesheet['day_total_hours'];
                        // Extracting only the hour number from the HH:MM:SS format
                        if (strpos($total_val, ':') !== false) {
                            $parts = explode(':', $total_val);
                            echo (int)$parts[0] . " hr";
                        } else {
                            echo (int)$total_val . " hr";
                        }
                    } else {
                        echo "-";
                    }
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>
<?php elseif(!empty($selected_intern_id)): ?>
<!-- Student selected but no timesheet entries -->
<div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-2">
        <h2 class="text-lg font-semibold text-gray-800">Today's Timesheet Status</h2>
        <div class="flex flex-col sm:flex-row gap-2">
            <div class="text-sm bg-green-50 text-green-800 px-3 py-1 rounded-full border border-green-200">
                <span class="font-medium">Overall Time:</span> 
                <span class="font-bold"><?php echo isset($total_time_rendered) ? formatDuration($total_time_rendered) : '0 hr 0 min'; ?></span>
            </div>
            <div class="text-sm bg-primary-50 text-primary-800 px-3 py-1 rounded-full border border-primary-200">
                <span class="font-medium">Required Hours:</span> 
                <span class="font-bold"><?php echo (is_array($intern_details) && isset($intern_details['Required_Hours_Rendered'])) ? $intern_details['Required_Hours_Rendered'] : '0'; ?> hours</span>
            </div>
        </div>
    </div>
    <div class="p-6 text-center">
        <i class="fas fa-clock text-gray-300 text-4xl mb-3"></i>
        <p class="text-gray-500">No timesheet entries for today</p>
        <p class="text-sm text-gray-400 mt-1">Use the Time In button to start recording hours</p>
    </div>
</div>
<?php endif; ?>
<?php
// =========================================================================
//  STANDALONE WORK SCHEDULER & COUNTER-BASED ABSENCE ENGINE (SAFE DATE extraction)
// =========================================================================
global $conn;
global $selected_intern_id; // Read active tracking identification from context loop

if (!empty($selected_intern_id)) {
    
    // 1. RECOVER CURRENT ACTIVE SCHEDULE
    $sched_stmt = $conn->prepare("SELECT `schedule` FROM `schedules` WHERE `intern_id` = :intern_id AND `effective_date` <= CURRENT_DATE() ORDER BY `effective_date` DESC, `id` DESC LIMIT 1");
    $sched_stmt->bindParam(':intern_id', $selected_intern_id, PDO::PARAM_INT);
    $sched_stmt->execute();
    $latest_schedule_row = $sched_stmt->fetch(PDO::FETCH_ASSOC);

    // Default configuration fallback rule
    $current_schedule_csv = $latest_schedule_row ? $latest_schedule_row['schedule'] : '1,2,3,4,5';
    $current_schedule_array = array_map('intval', explode(',', $current_schedule_csv));

    $day_map = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
    $readable_days = [];
    foreach ($current_schedule_array as $d) {
        if (isset($day_map[$d])) $readable_days[] = $day_map[$d];
    }
    $schedule_display = !empty($readable_days) ? implode(', ', $readable_days) : 'None';

// 2. DYNAMIC ABSENCE COUNTER INITIALIZATION
    $absence_count = 0;

    // --- AUTOMATICALLY DETECT THE INTERN'S 1ST DAY AT WORK USING CREATED_AT DATE ---
    $first_day_stmt = $conn->prepare("SELECT MIN(DATE(`created_at`)) as first_day FROM `timesheet` WHERE `intern_id` = :intern_id AND `created_at` IS NOT NULL");
    $first_day_stmt->bindParam(':intern_id', $selected_intern_id, PDO::PARAM_INT);
    $first_day_stmt->execute();
    $first_day_row = $first_day_stmt->fetch(PDO::FETCH_ASSOC);

    // FIX: If logs do not exist, they have never timed in. Do not calculate historical absences.
    if (!empty($first_day_row['first_day'])) {
        $start_date_str = $first_day_row['first_day'];
        $yesterday_str = date('Y-m-d', strtotime('-1 day'));

        if ($start_date_str <= $yesterday_str) {
            
            // --- SAFE FIX: COLLECT ATTENDANCE LOGGED MATRIX BY EXTRACTING DATE FROM CREATED_AT ---
            $logged_dates = [];
            $history_stmt = $conn->prepare("SELECT DISTINCT DATE(`created_at`) as logged_date FROM `timesheet` WHERE `intern_id` = :intern_id AND DATE(`created_at`) < CURRENT_DATE() AND `created_at` IS NOT NULL");
            $history_stmt->bindParam(':intern_id', $selected_intern_id, PDO::PARAM_INT);
            $history_stmt->execute();
            while ($row = $history_stmt->fetch(PDO::FETCH_ASSOC)) {
                $logged_dates[] = $row['logged_date'];
            }

            // Fetch user schedule adjustments history to maintain accurate back-dated checks
            $timeline_records = [];
            $timeline_stmt = $conn->prepare("SELECT `schedule`, `effective_date` FROM `schedules` WHERE `intern_id` = :intern_id ORDER BY `effective_date` ASC, `id` ASC");
            $timeline_stmt->bindParam(':intern_id', $selected_intern_id, PDO::PARAM_INT);
            $timeline_stmt->execute();
            while ($row = $timeline_stmt->fetch(PDO::FETCH_ASSOC)) {
                $timeline_records[] = $row;
            }

            // --- PRE-LOAD AUTOMATED HOLIDAY REGISTRY FOR COUNTER SCOPE ---
            $counter_holidays = [];
            $start_year = (int)date('Y', strtotime($start_date_str));
            $end_year = (int)date('Y', strtotime($yesterday_str));
            $unique_years = range($start_year, $end_year);
            $months_to_query = [];

            foreach ($unique_years as $target_year) {
                // A. Fetch National via Nager.Date API
                $api_url = "https://date.nager.at/api/v3/PublicHolidays/" . $target_year . "/PH";
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $api_url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 2); 
                curl_setopt($ch, CURLOPT_USERAGENT, 'PHP Intern DTR System Summary');
                $response = curl_exec($ch);
                curl_close($ch);

                if ($response) {
                    $data = json_decode($response, true);
                    if (is_array($data)) {
                        foreach ($data as $h_obj) {
                            if (isset($h_obj['date'])) {
                                $counter_holidays[$h_obj['date']] = true;
                            }
                        }
                    }
                }
                // Inject Fixed Zamboanga City Local Overrides
                $counter_holidays["$target_year-02-26"] = true;
                $counter_holidays["$target_year-10-12"] = true;
            }

            // B. Dynamic monthly tracking mapping generation for AlAdhan API
            $current_check = strtotime($start_date_str);
            $end_check = strtotime($yesterday_str);
            while ($current_check <= $end_check) {
                $m_key = date('n', $current_check);
                $y_key = date('Y', $current_check);
                $months_to_query["$m_key-$y_key"] = ['month' => $m_key, 'year' => $y_key];
                $current_check = strtotime("+1 day", $current_check);
            }

            // C. Populate Muslim Legal Holidays dynamically via AlAdhan API
            foreach ($months_to_query as $mq) {
                $aladhan_url = "https://api.aladhan.com/v1/gToHCalendar/" . $mq['month'] . "/" . $mq['year'] . "?calendarMethod=UAQ";
                $ch = curl_init($aladhan_url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 2);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'Accept-Encoding: ']);
                $aladhan_res = curl_exec($ch);
                curl_close($ch);

                if ($aladhan_res) {
                    $res_arr = json_decode($aladhan_res, true);
                    if (isset($res_arr['code']) && $res_arr['code'] == 200 && is_array($res_arr['data'])) {
                        foreach ($res_arr['data'] as $day_data) {
                            if (isset($day_data['gregorian']['date']) && isset($day_data['hijri'])) {
                                $g_date = date('Y-m-d', strtotime($day_data['gregorian']['date']));
                                $hijri_data = $day_data['hijri'];
                                $hijri_key = str_pad($hijri_data['day'], 2, '0', STR_PAD_LEFT) . '-' . str_pad($hijri_data['month']['number'], 2, '0', STR_PAD_LEFT); 

                                if (in_array($hijri_key, ['01-01', '12-03', '27-07', '01-10', '10-12'])) {
                                    $counter_holidays[$g_date] = true;
                                }
                            }
                        }
                    }
                }
            }

            // 3. CONNECT TO REQUIRED_HOURS_RENDERED AND DISCOVER COMPLETION DATE BOUNDARY
            $req_stmt = $conn->prepare("SELECT `Required_Hours_Rendered` FROM `interns` WHERE `Intern_id` = :intern_id LIMIT 1");
            $req_stmt->execute([':intern_id' => $selected_intern_id]);
            $required_hours_target = (float)$req_stmt->fetchColumn();

            // Accumulate running total using processed DATE(created_at) conversions chronologically
            $progress_stmt = $conn->prepare("SELECT DATE(`created_at`) as log_date, `day_total_hours` FROM `timesheet` WHERE `intern_id` = :intern_id AND `created_at` IS NOT NULL ORDER BY DATE(`created_at`) ASC");
            $progress_stmt->execute([':intern_id' => $selected_intern_id]);
            
            $running_total_hours = 0.0;
            $completion_date = null;
            
            while($p_row = $progress_stmt->fetch(PDO::FETCH_ASSOC)) {
                $hours_rendered = 0.0;
                if (!empty($p_row['day_total_hours'])) {
                    if (strpos($p_row['day_total_hours'], ':') !== false) {
                        $parts = explode(':', $p_row['day_total_hours']);
                        $hours_rendered = (float)$parts[0] + ((float)$parts[1] / 60);
                    } else {
                        $hours_rendered = (float)$p_row['day_total_hours'];
                    }
                }
                
                $running_total_hours += $hours_rendered;
                if ($required_hours_target > 0 && $running_total_hours >= $required_hours_target) {
                    $completion_date = $p_row['log_date'];
                    break; 
                }
            }

            // 4. EXECUTE CALENDAR ABSENCE CALCULATOR ENGINE
            $current_check = strtotime($start_date_str);
            while ($current_check <= $end_check) {
                $check_date_ymd = date('Y-m-d', $current_check);
                
                // CEILING GUARD: Stop processing forward timeline once completion threshold is passed
                if ($completion_date !== null && $check_date_ymd > $completion_date) {
                    break; 
                }

                $check_day_num = (int)date('N', $current_check); 
                $historical_schedule_csv = '1,2,3,4,5'; 
                
                foreach ($timeline_records as $record) {
                    if ($check_date_ymd >= $record['effective_date']) {
                        $historical_schedule_csv = $record['schedule'];
                    }
                }
                $historical_schedule_array = array_map('intval', explode(',', $historical_schedule_csv));

                $is_holiday = isset($counter_holidays[$check_date_ymd]);

                // Track absence if scheduled duty matching day, has no logging stamps, and is not a holiday
                if (in_array($check_day_num, $historical_schedule_array) && !in_array($check_date_ymd, $logged_dates) && !$is_holiday) {
                    $absence_count++;
                }
                $current_check = strtotime("+1 day", $current_check);
            }
        }
    } else {
        // Safe explicit fallback structure if no time in exists
        $absence_count = 0;
    }
?>
<div class="bg-white rounded-xl shadow-md p-4 mb-6 border border-gray-100">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                <i class="fas fa-calendar-alt text-lg"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-gray-800">Weekly Schedule</h3>
                <p class="text-xs text-gray-500 mt-0.5">
                    Assigned Days: <span class="text-primary-600 font-semibold bg-primary-50/70 px-2 py-0.5 rounded-md border border-primary-100/40 ml-1"><?php echo htmlspecialchars($schedule_display); ?></span>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto sm:justify-end justify-between border-t sm:border-t-0 pt-3 sm:pt-0 border-gray-100">
            <div class="text-sm bg-red-50 text-red-800 px-3 py-1.5 rounded-full border border-red-200 flex items-center gap-1.5 font-medium shadow-sm">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                <span>Total Absences:</span>
                <span class="font-bold text-red-700 bg-white px-1.5 py-0.5 rounded-md border border-red-200 text-xs shadow-sm ml-0.5"><?php echo $absence_count; ?></span>
            </div>

            <button type="button" onclick="openScheduleModal()" 
                    class="bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold py-2 px-4 rounded-xl text-xs flex items-center gap-2 shadow-md shadow-primary-100 transition-all duration-200 transform active:scale-95">
                <i class="fas fa-calendar-check text-white/90"></i>
                <span>Edit Schedule</span>
            </button>
        </div>
        
    </div>
</div>
<?php 
}
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const wrapper = document.getElementById('timesheet-loading-bar-wrapper');
    const countdownText = document.getElementById('loading-countdown-text');
    
    if (wrapper && countdownText) {
        let secondsLeft = 3; // Shift target baseline limit down to 3 seconds
        
        // Handle text ticker update every 1 second
        const countdownInterval = setInterval(function() {
            secondsLeft--;
            countdownText.textContent = secondsLeft + 's';
            
            if (secondsLeft <= 0) {
                clearInterval(countdownInterval);
                countdownText.textContent = "Updated";
                
                // Smoothly fade out the bar layout component
                setTimeout(() => {
                    wrapper.style.transition = 'all 400ms ease';
                    wrapper.style.opacity = '0';
                    wrapper.style.transform = 'translateY(-5px)';
                    
                    // Wipe the element completely from the document tree
                    setTimeout(() => {
                        wrapper.remove();
                    }, 400);
                }, 300);
            }
        }, 1000);
    }
});
</script>