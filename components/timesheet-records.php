<div class="bg-white rounded-xl shadow-md overflow-hidden mt-4">
    <div class="p-4 bg-blue-50 border-blue-600 border-b-2 flex items-center">
        <i class="fas fa-table text-primary-600 mr-2"></i>
        <h2 class="text-lg font-semibold text-gray-800">Timesheet Records</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 ">
            <thead class="bg-blue-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">AM Time In</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">AM Time Out</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">PM Time In</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">PM Time Out</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">AM Hours</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">PM Hours</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">OT Hours</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">Pause</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">Total Hours</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">Notes</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-black uppercase tracking-wider">Photos</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if(!empty($selected_intern_id)): ?>
                    <?php 
                    // 1. Fetch all existing logs from database into an associative array indexed by render_date
                    $db_logs = [];
                    $timesheet_stmt->execute();
                    while($row = $timesheet_stmt->fetch(PDO::FETCH_ASSOC)) {
                        if($row['render_date'] != NULL && $row['render_date'] != '0000-00-00') {
                            $db_logs[$row['render_date']] = $row;
                        }
                    }

                    // --- STEP 2: RECOVER REQUIRED TARGET HOURS ---
                    $required_hours_target = 0;
                    if (is_array($intern_details) && isset($intern_details['Required_Hours_Rendered'])) {
                        $required_hours_target = (float)$intern_details['Required_Hours_Rendered'];
                    }

                    // --- STEP 3: DYNAMIC TIMELINE START DATE RESOLUTION (GUARDED) ---
                    $first_log_stmt = $conn->prepare("SELECT MIN(DATE(`created_at`)) as initial_date FROM `timesheet` WHERE `intern_id` = :intern_id");
                    $first_log_stmt->execute([':intern_id' => $selected_intern_id]);
                    $first_log_row = $first_log_stmt->fetch(PDO::FETCH_ASSOC);

                    $calendar_days = [];
                    $years_present = [];

                    if (!empty($first_log_row['initial_date'])) {
                        $startDate = strtotime($first_log_row['initial_date']);
                        $endDate = strtotime(date('Y-m-d'));
                        
                        for ($currentTimestamp = $startDate; $currentTimestamp <= $endDate; $currentTimestamp += 86400) {
                            $c_date = date('Y-m-d', $currentTimestamp);
                            $calendar_days[] = $c_date;
                            $years_present[date('Y', $currentTimestamp)] = true;
                        }
                    } else {
                        $years_present[date('Y')] = true; 
                    }

                    // --- STEP 4: HYBRID AUTOMATED HOLIDAY ENGINE (Nager.Date + AlAdhan + Local Overrides) ---
                    $holiday_registry = [];
                    $months_to_fetch = [];
                    
                    foreach (array_keys($years_present) as $target_year) {
                        $api_url = "https://date.nager.at/api/v3/PublicHolidays/" . $target_year . "/PH";
                        
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, $api_url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 2); 
                        curl_setopt($ch, CURLOPT_USERAGENT, 'PHP Intern DTR System');
                        $response = curl_exec($ch);
                        curl_close($ch);

                        if ($response) {
                            $data = json_decode($response, true);
                            if (is_array($data)) {
                                foreach ($data as $h_obj) {
                                    if (isset($h_obj['date'])) {
                                        $holiday_registry[$h_obj['date']] = $h_obj['localName'] ?? $h_obj['name'];
                                    }
                                }
                            }
                        }

                        $holiday_registry["$target_year-02-26"] = "Dia de Zamboanga (Local Holiday)";
                        $holiday_registry["$target_year-10-12"] = "Zamboanga Hermosa Festival (Local Holiday)";
                    }

                    foreach ($calendar_days as $loop_date) {
                        $m_key = date('n', strtotime($loop_date)); 
                        $y_key = date('Y', strtotime($loop_date)); 
                        $months_to_fetch["$m_key-$y_key"] = ['month' => $m_key, 'year' => $y_key];
                    }

                    foreach ($months_to_fetch as $m_y_combo) {
                        $m_num = $m_y_combo['month'];
                        $y_num = $m_y_combo['year'];
                        
                        $aladhan_url = "https://api.aladhan.com/v1/gToHCalendar/" . $m_num . "/" . $y_num . "?calendarMethod=UAQ";

                        $ch = curl_init($aladhan_url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
                        curl_setopt($ch, CURLOPT_USERAGENT, 'PHP Intern DTR System');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            'Accept: application/json',
                            'Accept-Encoding: '
                        ]);
                        
                        $aladhan_res = curl_exec($ch);
                        curl_close($ch);

                        if ($aladhan_res) {
                            $res_arr = json_decode($aladhan_res, true);
                            if (isset($res_arr['code']) && $res_arr['code'] == 200 && is_array($res_arr['data'])) {
                                foreach ($res_arr['data'] as $day_data) {
                                    if (isset($day_data['gregorian']['date']) && isset($day_data['hijri'])) {
                                        $g_date = date('Y-m-d', strtotime($day_data['gregorian']['date']));
                                        $hijri_data = $day_data['hijri'];
                                        $h_day   = str_pad($hijri_data['day'], 2, '0', STR_PAD_LEFT);
                                        $h_month = str_pad($hijri_data['month']['number'], 2, '0', STR_PAD_LEFT);
                                        $hijri_key = "$h_day-$h_month"; 

                                        switch ($hijri_key) {
                                            case '01-01':
                                                if (!isset($holiday_registry[$g_date])) $holiday_registry[$g_date] = "Amun Jadid / Islamic New Year (PD 1083 Holiday)";
                                                break;
                                            case '12-03':
                                                if (!isset($holiday_registry[$g_date])) $holiday_registry[$g_date] = "Maulid-an-Nabi (PD 1083 Holiday)";
                                                break;
                                            case '27-07':
                                                if (!isset($holiday_registry[$g_date])) $holiday_registry[$g_date] = "Lailatul Isra Wal Mi'raj (PD 1083 Holiday)";
                                                break;
                                            case '01-10':
                                                if (!isset($holiday_registry[$g_date])) $holiday_registry[$g_date] = "Eid al-Fitr (PD 1083 Holiday)";
                                                break;
                                            case '10-12':
                                                if (!isset($holiday_registry[$g_date])) $holiday_registry[$g_date] = "Eid al-Adha (PD 1083 Holiday)";
                                                break;
                                        }
                                    }
                                }
                            }
                        }
                    }

                    // --- STEP 5: CHRONOLOGICAL ACCUMULATOR TIMELINE SCANNER ---
                    $running_total_hours = 0.0;
                    $completion_date = null;

                    foreach ($calendar_days as $scan_date) {
                        if (isset($db_logs[$scan_date])) {
                            $s_row = $db_logs[$scan_date];
                            
                            $hist = $conn->prepare("SELECT setting_value FROM settings_history WHERE effective_date <= ? AND setting_key = 'max_daily_hours' ORDER BY effective_date DESC LIMIT 1");
                            $hist->execute([$scan_date]);
                            $db_rule = $hist->fetchColumn();
                            $required_hrs = ($db_rule !== false) ? (float)$db_rule : 8.0;

                            $day_seconds = 0;

                            if (!isTimeEmpty($s_row['am_timein']) && !isTimeEmpty($s_row['am_timeOut'])) {
                                $am_in = strtotime($s_row['am_timein']);
                                $am_out = strtotime($s_row['am_timeOut']);
                                $noon = strtotime(date('Y-m-d', $am_in) . ' 12:00:00');
                                $eff_am_out = min($am_out, $noon);
                                $am_limit = ($required_hrs <= 8) ? 4 : 5;
                                $day_seconds += min(max(0, $eff_am_out - $am_in), $am_limit * 3600);
                            }

                            if (!isTimeEmpty($s_row['pm_timein']) && !isTimeEmpty($s_row['pm_timeout'])) {
                                $custom_stmt = $conn->prepare("SELECT custom_pm_out FROM intern_custom_limits WHERE intern_id = ? AND effective_date = ? AND is_active = 1");
                                $custom_stmt->execute([$selected_intern_id, $scan_date]);
                                $c_limit = $custom_stmt->fetchColumn();
                                $pm_start_cap = strtotime($scan_date . ' 13:00:00');
                                $pm_end_cap = $c_limit ? strtotime($scan_date . ' ' . $c_limit) : strtotime($scan_date . ' ' . (13 + (($required_hrs <= 8) ? 5 : 6)) . ':00:00');
                                
                                $act_in = strtotime($scan_date . ' ' . $s_row['pm_timein']);
                                $act_out = strtotime($scan_date . ' ' . $s_row['pm_timeout']);
                                $day_seconds += max(0, min($act_out, $pm_end_cap) - max($act_in, $pm_start_cap));
                            }

                            $running_total_hours += ($day_seconds / 3600);

                            if ($required_hours_target > 0 && $running_total_hours >= $required_hours_target) {
                                $completion_date = $scan_date;
                                break; 
                            }
                        }
                    }

                    // Reverse the calendar sequence back so the layout displays newest rows on top
                    $calendar_days = array_reverse($calendar_days);

                    // 6. Loop through the generated calendar sequence to display rows
                    foreach($calendar_days as $loop_date):
                        // COMPLETION CEILING GUARD: If they met target hours, instantly drop future rows.
                        if ($completion_date !== null && $loop_date > $completion_date) {
                            continue;
                        }

                        // --- FIXED & DYNAMIC: RESOLVE SCHEDULE PER LOOP DATE BASED ON EFFECTIVE DATE ---
                        $parsed_duty_days = [];
                        try {
                            $sched_stmt = $conn->prepare("SELECT schedule FROM schedules 
                                                          WHERE intern_id = :intern_id 
                                                          AND effective_date <= :loop_date 
                                                          ORDER BY effective_date DESC LIMIT 1");
                            $sched_stmt->execute([
                                ':intern_id' => $selected_intern_id,
                                ':loop_date' => $loop_date
                            ]);
                            $schedule_record = $sched_stmt->fetch(PDO::FETCH_ASSOC);

                            if ($schedule_record && !empty($schedule_record['schedule'])) {
                                $parsed_duty_days = array_map('trim', explode(',', $schedule_record['schedule']));
                            } else {
                                $parsed_duty_days = ['1', '2', '3', '4', '5']; // Default Mon-Fri
                            }
                        } catch (Exception $e) {
                            $parsed_duty_days = ['1', '2', '3', '4', '5'];
                        }

                        $day_numeric_id = date('N', strtotime($loop_date));
                        $is_duty_day = in_array($day_numeric_id, $parsed_duty_days);
                        $has_db_record = isset($db_logs[$loop_date]);
                        
                        $is_holiday = isset($holiday_registry[$loop_date]);
                        $holiday_name = $is_holiday ? $holiday_registry[$loop_date] : '';

                        if (!$is_duty_day && !$has_db_record) {
                            continue;
                        }

                        $is_absent = ($is_duty_day && !$has_db_record && !$is_holiday);
                        $holiday_with_no_logs = ($is_holiday && !$has_db_record);

                        // If records exist, map the row database values; otherwise supply fallback templates for the functions
                        if ($has_db_record) {
                            $row = $db_logs[$loop_date];
                        } else {
                            $row = [
                                'record_id' => 0,
                                'intern_id' => $selected_intern_id,
                                'render_date' => $loop_date,
                                'am_timein' => '00:00:00',
                                'am_timeOut' => '00:00:00',
                                'pm_timein' => '00:00:00',
                                'pm_timeout' => '00:00:00',
                                'overtime_hours' => '00:00:00',
                                'overtime_start' => '00:00:00',
                                'overtime_end' => '00:00:00',
                                'pause_duration' => '00:00:00',
                                'pause_reason' => '',
                                'intern_name' => ''
                            ];
                        }
                        
                        // Context row style assignment
                        if ($is_absent) {
                            $row_bg_class = 'bg-amber-50/50 hover:bg-amber-100/30';
                        } elseif ($holiday_with_no_logs) {
                            $row_bg_class = 'bg-slate-50/80 hover:bg-slate-100/60';
                        } else {
                            $row_bg_class = 'hover:bg-gray-50';
                        }
                    ?>
                        <tr class="<?php echo $row_bg_class; ?> transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <?php if($holiday_with_no_logs): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200" title="<?php echo htmlspecialchars($holiday_name); ?>">
                                        <?php echo date('M d, Y', strtotime($row['render_date'])); ?>
                                    </span>
                                <?php elseif($is_absent): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100/80 text-amber-800 border border-amber-200">
                                        <?php echo date('M d, Y', strtotime($row['render_date'])); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                        <?php echo date('M d, Y', strtotime($row['render_date'])); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 font-medium select-none">-</span>
                                <?php else: ?>
                                    <span class="text-gray-700 cursor-pointer hover:text-primary-600 hover:underline" 
                                          onclick="openTimeAdjustmentModal('<?php echo $row['record_id']; ?>', '<?php echo $row['intern_id']; ?>', 'am_timein', '<?php echo formatTime($row['am_timein']); ?>', '<?php echo $row['render_date']; ?>')">
                                        <?php echo formatTime($row['am_timein']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 font-medium select-none">-</span>
                                <?php else: ?>
                                    <span class="text-gray-700 cursor-pointer hover:text-primary-600 hover:underline" 
                                          onclick="openTimeAdjustmentModal('<?php echo $row['record_id']; ?>', '<?php echo $row['intern_id']; ?>', 'am_timeOut', '<?php echo formatTime($row['am_timeOut']); ?>', '<?php echo $row['render_date']; ?>')">
                                        <?php echo formatTime($row['am_timeOut']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 font-medium select-none">-</span>
                                <?php else: ?>
                                    <span class="text-gray-700 cursor-pointer hover:text-primary-600 hover:underline" 
                                          onclick="openTimeAdjustmentModal('<?php echo $row['record_id']; ?>', '<?php echo $row['intern_id']; ?>', 'pm_timein', '<?php echo formatTime($row['pm_timein']); ?>', '<?php echo $row['render_date']; ?>')">
                                        <?php echo formatTime($row['pm_timein']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 font-medium select-none">-</span>
                                <?php else: ?>
                                    <span class="text-gray-700 cursor-pointer hover:text-primary-600 hover:underline" 
                                          onclick="openTimeAdjustmentModal('<?php echo $row['record_id']; ?>', '<?php echo $row['intern_id']; ?>', 'pm_timeout', '<?php echo formatTime($row['pm_timeout']); ?>', '<?php echo $row['render_date']; ?>')">
                                        <?php echo formatTime($row['pm_timeout']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 select-none">-</span>
                                <?php elseif(!isTimeEmpty($row['am_timein']) && !isTimeEmpty($row['am_timeOut'])): ?>
                                    <?php 
                                        $time_in_ts = strtotime($row['am_timein']);
                                        $time_out_ts = strtotime($row['am_timeOut']);
                                        $noon_ts = strtotime(date('Y-m-d', $time_in_ts) . ' 12:00:00');
                                        $effective_out = min($time_out_ts, $noon_ts);
                                        $am_seconds = max(0, $effective_out - $time_in_ts);
                                        $max_am_seconds = 5 * 3600; 
                                        
                                        if ($am_seconds >= $max_am_seconds) {
                                            $am_display = "5hr";
                                        } else {
                                            $h = floor($am_seconds / 3600);
                                            $m = floor(($am_seconds / 60) % 60);
                                            if ($h > 0 && $m > 0) {
                                                $am_display = $h . "hr " . $m . "m";
                                            } elseif ($h > 0) {
                                                $am_display = $h . "hr";
                                            } else {
                                                $am_display = $m . "m";
                                            }
                                        }
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <?php echo $am_display; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 select-none">-</span>
                                <?php elseif(!empty($row['pm_timein']) && $row['pm_timein'] !== '00:00:00' && !empty($row['pm_timeout']) && $row['pm_timeout'] !== '00:00:00'): 
                                    $row_date = date('Y-m-d', strtotime($row['render_date']));
                                    $intern_id = $row['intern_id']; 

                                    $custom_stmt = $conn->prepare("SELECT custom_pm_out, is_active FROM intern_custom_limits 
                                                                WHERE intern_id = ? AND effective_date <= ? 
                                                                ORDER BY effective_date DESC LIMIT 1");
                                    $custom_stmt->execute([$intern_id, $row_date]);
                                    $custom_row = $custom_stmt->fetch(PDO::FETCH_ASSOC);

                                    $custom_limit = ($custom_row && $custom_row['is_active'] == 1) ? $custom_row['custom_pm_out'] : false;
                                    
                                    if ($custom_limit) {
                                        $official_end_time = strtotime($row_date . ' ' . $custom_limit);
                                        $status_icon = 'fa-user-clock'; 
                                        $bg_color = 'bg-purple-100 text-purple-800';
                                    } else {
                                        $hist = $conn->prepare("SELECT setting_value FROM settings_history 
                                                                WHERE effective_date <= ? AND setting_key = 'max_daily_hours'
                                                                ORDER BY effective_date DESC LIMIT 1");
                                        $hist->execute([$row_date]);
                                        $db_rule = $hist->fetchColumn();
                                        $required_hrs = ($db_rule !== false) ? (float)$db_rule : 8.0;

                                        $pm_shift_length = ($required_hrs <= 8) ? 5 : 6; 
                                        $official_end_time = strtotime($row_date . ' ' . (13 + $pm_shift_length) . ':00:00');
                                        $status_icon = ''; 
                                        $bg_color = 'bg-blue-100 text-blue-800';
                                    }

                                    $official_start_time = strtotime($row_date . ' 13:00:00');
                                    $actual_in = strtotime($row_date . ' ' . $row['pm_timein']);
                                    $actual_out = strtotime($row_date . ' ' . $row['pm_timeout']);

                                    $start_counting = max($actual_in, $official_start_time);
                                    $end_counting = min($actual_out, $official_end_time);
                                    $pm_seconds = $end_counting - $start_counting;

                                    if ($pm_seconds > 0): 
                                        $h = floor($pm_seconds / 3600);
                                        $m = floor(($pm_seconds / 60) % 60);
                                        $pm_display = ($h > 0 ? $h . "hr " : "") . ($m > 0 ? "{$m}m" : "");
                                        ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $bg_color; ?>">
                                            <?php if($status_icon): ?><i class="fas <?php echo $status_icon; ?> mr-1 text-[10px]"></i><?php endif; ?>
                                            <?php echo $pm_display; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-gray-400">-</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>                            

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 select-none">-</span>
                                <?php elseif(isset($row['overtime_hours']) && !isTimeEmpty($row['overtime_hours'])): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                        <?php echo formatDuration($row['overtime_hours']); ?>
                                        <span class="ml-1 cursor-help group relative" title="Overtime details">
                                            <i class="fas fa-info-circle"></i>
                                            <div class="hidden group-hover:block absolute z-10 w-48 -ml-24 -mt-32 bg-white shadow-lg rounded-md p-2 text-xs border border-gray-200">
                                                <p class="font-semibold text-gray-700 mb-1">Overtime Details:</p>
                                                <p><span class="font-medium">Start:</span> <?php echo formatTime($row['overtime_start']); ?></p>
                                                <p><span class="font-medium">End:</span> <?php echo formatTime($row['overtime_end']); ?></p>
                                                <p><span class="font-medium">Duration:</span> <?php echo formatDuration($row['overtime_hours']); ?></p>
                                            </div>
                                        </span>
                                    </span>
                                <?php else: ?>
                                    <?php if(!isTimeEmpty($row['overtime_start']) && isTimeEmpty($row['overtime_end'])): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                            In progress
                                        </span>
                                    <?php else: ?>
                                        <span class="text-gray-400 cursor-pointer hover:text-primary-600 hover:underline" 
                                            onclick="openTimeAdjustmentModal('<?php echo $row['record_id']; ?>', '<?php echo $row['intern_id']; ?>', 'overtime_start', '<?php echo formatTime($row['overtime_start'] ?? '00:00:00'); ?>', '<?php echo $row['render_date']; ?>')">
                                            -
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php if($is_absent || $holiday_with_no_logs): ?>
                                    <span class="text-gray-400 select-none">-</span>
                                <?php elseif(isset($row['pause_duration']) && !isTimeEmpty($row['pause_duration'])): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        <?php echo formatDuration($row['pause_duration']); ?>
                                        <?php if(!empty($row['pause_reason'])): ?>
                                            <span class="ml-1 cursor-help" title="<?php echo htmlspecialchars($row['pause_reason']); ?>">
                                                <i class="fas fa-info-circle"></i>
                                            </span>
                                        <?php endif; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                <?php if($holiday_with_no_logs): ?>
                                    <div class="flex items-center justify-center gap-2 select-none">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200" title="<?php echo htmlspecialchars($holiday_name); ?>">
                                            0hr
                                        </span>
                                        <i class="fas fa-calendar-check text-slate-400"></i>
                                        <span class="text-[10px] font-extrabold text-slate-600 tracking-wider uppercase" title="<?php echo htmlspecialchars($holiday_name); ?>">Holiday</span>
                                    </div>
                                <?php elseif($is_absent): ?>
                                    <div class="flex items-center justify-center gap-2 select-none">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                                            0hr
                                        </span>
                                        <i class="fas fa-exclamation-triangle text-amber-500"></i>
                                        <span class="text-[10px] font-extrabold text-amber-600 tracking-wider uppercase">Absent</span>
                                    </div>
                                <?php elseif(!isTimeEmpty($row['am_timein']) || !isTimeEmpty($row['pm_timein'])): ?>
                                    <?php 
                                        $row_date = date('Y-m-d', strtotime($row['render_date']));
                                        $intern_id = $row['intern_id'];
                                        
                                        $hist = $conn->prepare("SELECT setting_value FROM settings_history 
                                                                WHERE effective_date <= ? AND setting_key = 'max_daily_hours'
                                                                ORDER BY effective_date DESC LIMIT 1");
                                        $hist->execute([$row_date]);
                                        $db_rule = $hist->fetchColumn();
                                        $required_hrs = ($db_rule !== false) ? (float)$db_rule : 8.0;

                                        $total_seconds = 0;

                                        if(!isTimeEmpty($row['am_timein']) && !isTimeEmpty($row['am_timeOut'])) {
                                            $time_in_ts = strtotime($row['am_timein']);
                                            $time_out_ts = strtotime($row['am_timeOut']);
                                            $noon_ts = strtotime(date('Y-m-d', $time_in_ts) . ' 12:00:00');
                                            $effective_am_out = min($time_out_ts, $noon_ts);
                                            $am_diff = max(0, $effective_am_out - $time_in_ts);
                                            $am_max_limit = ($required_hrs <= 8) ? 4 : 5;
                                            $total_seconds += min($am_diff, $am_max_limit * 3600);
                                        }

                                        if(!isTimeEmpty($row['pm_timein']) && !isTimeEmpty($row['pm_timeout'])) {
                                            $custom_stmt = $conn->prepare("SELECT custom_pm_out FROM intern_custom_limits 
                                                                          WHERE intern_id = ? AND effective_date = ? AND is_active = 1");
                                            $custom_stmt->execute([$intern_id, $row_date]);
                                            $custom_limit = $custom_stmt->fetchColumn();
                                            $off_start = strtotime($row_date . ' 13:00:00');
                                            
                                            if ($custom_limit) {
                                                $off_end = strtotime($row_date . ' ' . $custom_limit);
                                                $is_casted = true;
                                            } else {
                                                $pm_shift_len = ($required_hrs <= 8) ? 5 : 6;
                                                $off_end = strtotime($row_date . ' ' . (13 + $pm_shift_len) . ':00:00');
                                                $is_casted = false;
                                            }

                                            $act_in  = strtotime($row_date . ' ' . $row['pm_timein']);
                                            $act_out = strtotime($row_date . ' ' . $row['pm_timeout']);
                                            $effective_pm_start = max($act_in, $off_start);
                                            $effective_pm_end   = min($act_out, $off_end);
                                            $total_seconds += max(0, $effective_pm_end - $effective_pm_start);
                                        }

                                        $actual_hrs_decimal = $total_seconds / 3600;
                                        $half_day_target = $required_hrs / 2;
                                        $extension_limit = $half_day_target + 0.5;

                                        $is_completed = ($actual_hrs_decimal >= ($required_hrs - 0.01));
                                        $is_half_day = (!$is_completed && $actual_hrs_decimal >= ($half_day_target - 0.01) && $actual_hrs_decimal <= $extension_limit);

                                        $h = floor($total_seconds / 3600);
                                        $m = floor(($total_seconds / 60) % 60);
                                        
                                        if ($is_completed) {
                                            $display_text = (int)$required_hrs . "hr";
                                        } else {
                                            $display_text = ($h > 0 ? "{$h}hr " : "") . ($m > 0 ? "{$m}m" : "");
                                            if(empty($display_text)) $display_text = "0hr";
                                        }
                                    ?>

                                    <div class="flex items-center justify-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $is_completed ? 'bg-green-100 text-green-800' : ($is_half_day ? 'bg-blue-100 text-blue-800' : 'bg-primary-100 text-primary-800'); ?>">
                                            <?php if(isset($is_casted) && $is_casted): ?>
                                                <i class="fas fa-user-clock mr-1 text-[10px]" title="Custom limit applied"></i>
                                            <?php endif; ?>
                                            <?php echo $display_text; ?>
                                        </span>

                                        <?php if ($is_completed): ?>
                                            <i class="fas fa-check-circle text-green-500"></i>
                                            <span class="text-[10px] font-bold text-green-600 uppercase">Completed</span>
                                        <?php elseif ($is_half_day): ?>
                                            <i class="fas fa-adjust text-orange-500"></i>
                                            <span class="text-[10px] font-bold text-orange-600 uppercase">Half-Day</span>
                                        <?php else: ?>
                                            <i class="fas fa-exclamation-circle text-red-500"></i>
                                            <span class="text-[10px] font-bold text-red-600 uppercase">Under-time</span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>                                

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <?php 
                                $note_exists = false;
                                $note_content = '';
                                $note_id = 0;
                                if (!$is_absent) {
                                    try {
                                        $check_note = $conn->prepare("SELECT id, note_content FROM intern_notes WHERE intern_id = :intern_id AND note_date = :note_date");
                                        $check_note->bindParam(':intern_id', $row['intern_id']);
                                        $check_note->bindParam(':note_date', $row['render_date']);
                                        $check_note->execute();
                                        
                                        if($check_note->rowCount() > 0) {
                                            $note_data = $check_note->fetch(PDO::FETCH_ASSOC);
                                            $note_exists = true;
                                            $note_content = htmlspecialchars($note_data['note_content']);
                                            $note_id = $note_data['id'];
                                        }
                                    } catch (Exception $e) { }
                                }
                                ?>
                                <button 
                                    <?php if (!$is_absent): ?>
                                        onclick="openNoteModal('<?php echo $row['intern_id']; ?>', '<?php echo $row['render_date']; ?>', <?php echo $note_exists ? 'true' : 'false'; ?>, '<?php echo $note_content; ?>', <?php echo $note_id; ?>)" 
                                    <?php endif; ?>
                                    class="relative mx-auto flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-md border <?php echo $note_exists ? 'bg-gradient-to-r from-primary-50 to-primary-100 border-primary-200 text-primary-700' : 'bg-gray-50 hover:bg-gray-100 border-gray-200 text-gray-600'; ?> transition-all duration-200 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-opacity-50 <?php echo $is_absent ? 'opacity-40 cursor-not-allowed pointer-events-none' : ''; ?>"
                                    title="<?php echo $note_exists ? mb_substr($note_content, 0, 30) . (mb_strlen($note_content) > 30 ? '...' : '') : 'Add Note'; ?>"
                                >
                                    <i class="<?php echo $note_exists ? 'fas fa-file-alt text-primary-500' : 'far fa-file-alt text-gray-500'; ?>"></i>
                                    <span class="text-xs font-medium"><?php echo $note_exists ? 'Note' : 'Add Note'; ?></span>
                                    
                                    <?php if($note_exists): ?>
                                    <span class="absolute -top-1.5 -right-1.5 flex h-4 w-4">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-300 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-4 w-4 bg-primary-500"></span>
                                    </span>
                                    <?php endif; ?>
                                </button>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <button 
                                    class="view-photos-btn relative mx-auto flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-md border bg-gray-50 hover:bg-gray-100 border-gray-200 text-gray-600 transition-all duration-200 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-opacity-50 <?php echo $is_absent ? 'opacity-40 cursor-not-allowed pointer-events-none' : ''; ?>"
                                    data-record-id="<?php echo $row['record_id']; ?>"
                                    data-intern-id="<?php echo $row['intern_id']; ?>"
                                    data-date="<?php echo date('M d, Y', strtotime($row['render_date'])); ?>"
                                    data-intern-name="<?php echo htmlspecialchars($row['intern_name']); ?>"
                                >
                                    <i class="fas fa-camera text-primary-500"></i>
                                    <span class="text-xs font-medium">View Photos</span>
                                    
                                    <?php
                                    $photos_count = 0;
                                    if (!$is_absent) {
                                        try {
                                            $table_check = $conn->query("SHOW TABLES LIKE 'timesheet_photos'");
                                            if ($table_check->rowCount() > 0) {
                                                $photos_stmt = $conn->prepare("SELECT COUNT(*) as count FROM timesheet_photos WHERE record_id = :record_id");
                                                $photos_stmt->bindParam(':record_id', $row['record_id']);
                                                $photos_stmt->execute();
                                                $photos_count = $photos_stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                            }
                                        } catch (Exception $e) { }
                                    }
                                    
                                    if($photos_count > 0): 
                                    ?>
                                    <span class="absolute -top-1.5 -right-1.5 flex h-4 w-4">
                                        <span class="relative inline-flex rounded-full h-4 w-4 bg-primary-500 text-white text-xs flex items-center justify-center"><?php echo $photos_count; ?></span>
                                    </span>
                                    <?php endif; ?>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="px-6 py-10 text-center text-sm text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-300 mb-3">
                                    <i class="fas fa-clipboard-list text-3xl"></i>
                                </div>
                                <p class="font-medium text-gray-600">No records found</p>
                                <p class="text-xs mt-1 text-gray-500">Please select a student to view their timesheet data</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>