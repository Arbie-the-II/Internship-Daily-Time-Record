<?php
// Inherit global system variables initialized by index.php / main.php
global $conn;
global $selected_intern_id; 

// If an intern profile is active, lookup their last saved settings to check the boxes accurately
if (!empty($selected_intern_id)) {
    try {
        $modal_sched_stmt = $conn->prepare("SELECT `schedule` FROM `schedules` WHERE `intern_id` = :intern_id AND `effective_date` <= CURRENT_DATE() ORDER BY `effective_date` DESC, `id` DESC LIMIT 1");
        $modal_sched_stmt->bindParam(':intern_id', $selected_intern_id, PDO::PARAM_INT);
        $modal_sched_stmt->execute();
        $modal_row = $modal_sched_stmt->fetch(PDO::FETCH_ASSOC);

        // If no records are found in the schedules table yet, fall back to Mon-Fri (1,2,3,4,5)
        $modal_schedule_csv = $modal_row ? $modal_row['schedule'] : '1,2,3,4,5';
        $modal_schedule_array = array_map('intval', explode(',', $modal_schedule_csv));
    } catch (PDOException $e) {
        $modal_schedule_array = [1, 2, 3, 4, 5]; // Safety fallback
    }
} else {
    $modal_schedule_array = [1, 2, 3, 4, 5]; // Default fallback if no intern selected
}
?>

<div id="editScheduleModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300 opacity-0" id="scheduleModalOverlay">
        
        <div id="scheduleModalContent" class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-auto overflow-hidden transform transition-all duration-300 scale-90">
            
            <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4 text-white">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold flex items-center uppercase tracking-wider">
                        <i class="fas fa-calendar-alt mr-2.5 text-base"></i>
                        Adjust Intern Shift Schedule
                    </h3>
                    <button type="button" onclick="closeScheduleModal()" class="text-white/80 hover:text-white transition-colors focus:outline-none">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            </div>
            
            <div class="px-6 py-6">
                <form id="individualScheduleForm" action="index.php?intern_id=<?php echo (int)$selected_intern_id; ?>" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="update_individual_schedule">
                    <input type="hidden" name="intern_id" value="<?php echo (int)$selected_intern_id; ?>">

                    <div>
                        <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Effective Start Date</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">
                                <i class="fas fa-calendar-day"></i>
                            </span>
                            <input type="date" name="effective_date" required value="<?php echo date('Y-m-d'); ?>" 
                                   class="w-full bg-gray-50 border border-gray-300 focus:border-primary-500 focus:bg-white p-2.5 pl-9 rounded-xl transition-all outline-none text-xs text-gray-700">
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">The schedule rules engine evaluates active shifts onward from this starting date calendar target.</p>
                    </div>

                    <div>
                        <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Select Assigned Active Workdays</label>
                        <div class="grid grid-cols-2 gap-2 p-3 bg-gray-50 rounded-xl border border-gray-200">
                            <?php 
                            // ISO-8601 Day Numeric Matrix Mapping Array (1 = Monday, 7 = Sunday)
                            $days_matrix = [
                                1 => 'Monday',
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday',
                                7 => 'Sunday'
                            ];
                            
                            foreach ($days_matrix as $val => $name):
                                $is_checked = in_array($val, $modal_schedule_array) ? 'checked' : '';
                            ?>
                            <label class="inline-flex items-center cursor-pointer select-none py-1">
                                <input type="checkbox" name="days[]" value="<?php echo $val; ?>" <?php echo $is_checked; ?> 
                                       class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                <span class="ml-2 text-xs font-medium text-gray-700"><?php echo $name; ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-2 border-t border-gray-100">
                <button type="button" onclick="closeScheduleModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-bold py-2.5 px-5 rounded-xl transition duration-200">
                    Cancel
                </button>
                <button type="submit" form="individualScheduleForm" class="bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold py-2.5 px-6 rounded-xl shadow-md shadow-primary-100 transition duration-200">
                    Apply Schedule Update
                </button>
            </div>
            
        </div>
    </div>
</div>