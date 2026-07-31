<?php
/**
 * Export Handler - Consolidated and Precision-Formatted
 */

require_once 'connection/conn.php'; 
require_once 'utilities/exportInterns_utils.php'; 

// Helper function to format seconds to "hr : m"// Helper function to format seconds to "hr m" (Updated)
$format_duration = function($secs) {
    if ($secs <= 0) return "-";
    // Changed "hr : " to "hr " and "m"
    return floor($secs / 3600) . "hr " . floor(($secs / 60) % 60) . "m";
};

// --- 1. Master Export ---
if (isset($_POST['export_master_report'])) {
    $filename = "Daily_Time_Record_DICT_Internship_" . date('Y-m-d') . ".csv";
    $query = "SELECT i.Intern_id, i.Intern_Name, i.Intern_School, t.created_at, t.am_timein, 
                     t.am_timeOut, t.pm_timein, t.pm_timeout, t.overtime_hours
              FROM interns i 
              LEFT JOIN timesheet t ON i.Intern_id = t.intern_id 
              ORDER BY i.Intern_Name ASC, t.created_at DESC";
              
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $output = fopen('php://temp', 'r+');
    fputcsv($output, ['Date', 'Student Name', 'School', 'AM Time In', 'AM Time Out', 'PM Time In', 'PM Time Out', 'AM Hours', 'PM Hours', 'Overtime Hours', 'Total Hours']);
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (empty($row['created_at'])) {
            fputcsv($output, ['-', $row['Intern_Name'], $row['Intern_School'], '-', '-', '-', '-', '-', '-', '-', '-']);
            continue;
        }

        $row_date = date('Y-m-d', strtotime($row['created_at']));
        $intern_id = $row['Intern_id'];
        
        // Settings for limit
        $hist = $conn->prepare("SELECT setting_value FROM settings_history WHERE effective_date <= ? AND setting_key = 'max_daily_hours' ORDER BY effective_date DESC LIMIT 1");
        $hist->execute([$row_date]);
        $day_limit = (float)($hist->fetchColumn() ?: 8.0);

        // AM Logic
        $am_seconds = 0;
        if (!empty($row['am_timein']) && $row['am_timein'] !== '00:00:00') {
            $am_in = max(strtotime($row_date . ' ' . $row['am_timein']), strtotime($row_date . ' 07:00:00'));
            $am_out = min(strtotime($row_date . ' ' . $row['am_timeOut']), strtotime($row_date . ' 12:00:00'));
            $am_seconds = min(max(0, $am_out - $am_in), (($day_limit <= 8) ? 4 : 5) * 3600);
        }

        // PM Logic
        $pm_seconds = 0;
        if (!empty($row['pm_timein']) && $row['pm_timein'] !== '00:00:00') {
            $custom_stmt = $conn->prepare("SELECT custom_pm_out, is_active FROM intern_custom_limits WHERE intern_id = ? AND effective_date <= ? ORDER BY effective_date DESC LIMIT 1");
            $custom_stmt->execute([$intern_id, $row_date]);
            $custom = $custom_stmt->fetch(PDO::FETCH_ASSOC);

            $off_end = ($custom && $custom['is_active'] == 1) ? strtotime($row_date . ' ' . $custom['custom_pm_out']) : strtotime($row_date . ' ' . (13 + (($day_limit <= 8) ? 5 : 6)) . ':00:00');
            $pm_in = max(strtotime($row_date . ' ' . $row['pm_timein']), strtotime($row_date . ' 13:00:00'));
            $pm_out = min(strtotime($row_date . ' ' . $row['pm_timeout']), $off_end + 1800);
            $pm_seconds = max(0, $pm_out - $pm_in);
        }

        $total_seconds = min(($am_seconds + $pm_seconds), ($day_limit * 3600));

        fputcsv($output, [
            $row_date, $row['Intern_Name'], $row['Intern_School'], 
            formatTimeForCSV($row['am_timein']), formatTimeForCSV($row['am_timeOut']), 
            formatTimeForCSV($row['pm_timein']), formatTimeForCSV($row['pm_timeout']),
            $format_duration($am_seconds), $format_duration($pm_seconds), 
            formatDurationForCSV($row['overtime_hours']), $format_duration($total_seconds)
        ]);
    }
    rewind($output);
    outputCSVForDownload($filename, stream_get_contents($output));
    fclose($output);
}

// --- 2. Individual Export ---
if (isset($_POST['export_csv']) && isset($_POST['intern_id'])) {
    $intern_id = $_POST['intern_id'];
    $stmt = $conn->prepare("SELECT Intern_Name, Intern_School FROM interns WHERE Intern_id = ?");
    $stmt->execute([$intern_id]);
    $intern = $stmt->fetch();
    
    $filename = str_replace(' ', '_', $intern['Intern_Name']) . "_timesheet_" . date('Y-m-d') . ".csv";
    $stmt = $conn->prepare("SELECT * FROM timesheet WHERE intern_id = ? ORDER BY created_at DESC");
    $stmt->execute([$intern_id]);

    $output = fopen('php://temp', 'r+');
    fputcsv($output, ['Date', 'Student Name', 'School', 'AM Time In', 'AM Time Out', 'PM Time In', 'PM Time Out', 'AM Hours', 'PM Hours', 'Overtime Hours', 'Total Hours']);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $row_date = date('Y-m-d', strtotime($row['created_at']));
        $hist = $conn->prepare("SELECT setting_value FROM settings_history WHERE effective_date <= ? AND setting_key = 'max_daily_hours' ORDER BY effective_date DESC LIMIT 1");
        $hist->execute([$row_date]);
        $day_limit = (float)($hist->fetchColumn() ?: 8.0);

        // AM & PM Logic same as Master
        $am_seconds = 0; $pm_seconds = 0;
        if (!empty($row['am_timein']) && $row['am_timein'] !== '00:00:00') {
            $am_in = max(strtotime($row_date . ' ' . $row['am_timein']), strtotime($row_date . ' 07:00:00'));
            $am_out = min(strtotime($row_date . ' ' . $row['am_timeOut']), strtotime($row_date . ' 12:00:00'));
            $am_seconds = min(max(0, $am_out - $am_in), (($day_limit <= 8) ? 4 : 5) * 3600);
        }
        
        $custom_stmt = $conn->prepare("SELECT custom_pm_out, is_active FROM intern_custom_limits WHERE intern_id = ? AND effective_date <= ? ORDER BY effective_date DESC LIMIT 1");
        $custom_stmt->execute([$intern_id, $row_date]);
        $custom = $custom_stmt->fetch(PDO::FETCH_ASSOC);
        $off_end = ($custom && $custom['is_active'] == 1) ? strtotime($row_date . ' ' . $custom['custom_pm_out']) : strtotime($row_date . ' ' . (13 + (($day_limit <= 8) ? 5 : 6)) . ':00:00');
        $pm_in = max(strtotime($row_date . ' ' . $row['pm_timein']), strtotime($row_date . ' 13:00:00'));
        $pm_out = min(strtotime($row_date . ' ' . $row['pm_timeout']), $off_end + 1800);
        $pm_seconds = max(0, $pm_out - $pm_in);

        $total_seconds = min(($am_seconds + $pm_seconds), ($day_limit * 3600));

        fputcsv($output, [
            $row_date, $intern['Intern_Name'], $intern['Intern_School'],
            formatTimeForCSV($row['am_timein']), formatTimeForCSV($row['am_timeOut']),
            formatTimeForCSV($row['pm_timein']), formatTimeForCSV($row['pm_timeout']),
            $format_duration($am_seconds), $format_duration($pm_seconds),
            formatDurationForCSV($row['overtime_hours']), $format_duration($total_seconds)
        ]);
    }
    rewind($output);
    outputCSVForDownload($filename, stream_get_contents($output));
    fclose($output);
}