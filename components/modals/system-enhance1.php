<!-- System Enhancement Configuration Modal -->
<div id="system-enhancement-modal" class="fixed inset-0 z-[150] hidden overflow-hidden flex items-center justify-center p-4 antialiased">
    <!-- Backdrop Blur Overlay with Click-to-Close -->
    <div class="fixed inset-0 transition-opacity duration-300 bg-blue-950/70 backdrop-blur-md modal-overlay" aria-hidden="true" onclick="window.closeEnhancementModal()"></div>
    
    <!-- Modal Content Box with Glow Accents -->
    <div class="relative w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden text-left bg-white dark:bg-blue-950 rounded-2xl shadow-[0_0_50px_-12px_rgba(37,99,235,0.25)] border border-gray-200/30 dark:border-blue-800/40 transform transition-all duration-300 scale-95 opacity-0" id="enhancement-modal-card">
        
        <!-- Header Section -->
        <div class="flex-shrink-0 px-6 py-5 border-b border-gray-100 dark:border-blue-900/60 bg-white dark:bg-blue-950 relative">
            <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-blue-500/20 to-transparent"></div>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-blue-50 dark:bg-blue-900/40 rounded-xl text-blue-600 dark:text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-extrabold text-gray-900 dark:text-blue-50 tracking-tight">System Enhancements</h3>
                        <p class="text-gray-500 dark:text-blue-300 text-sm font-medium">Configure runtime parameters, threshold policies, and casting values</p>
                    </div>
                </div>
                <!-- Dismissal Trigger Button -->
                <button type="button" onclick="window.closeEnhancementModal()" class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-blue-900/50 rounded-lg transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Form Body Container Layout -->
        <form id="enhancement-settings-form" action="main.php" method="POST" class="flex-1 overflow-y-auto px-6 py-6 pb-12 space-y-6 custom-scrollbar bg-slate-50/30 dark:bg-blue-950/20">
            <input type="hidden" name="action" value="update_system_enhancements">

            <form id="enhancement-settings-form" class="flex-1 overflow-y-auto px-6 py-6 space-y-6 custom-scrollbar">
            
            <div class="bg-gray-50/50 dark:bg-blue-900/10 p-5 rounded-xl border border-gray-100 dark:border-blue-900/50 space-y-4">
                <h4 class="text-sm font-semibold text-orange-600 dark:text-orange-400 uppercase tracking-wider border-b border-gray-100 dark:border-blue-900 pb-2 flex items-center gap-2">
                    <i class="fas fa-user-plus text-xs"></i> 01. Expanded Registration Field Configuration
                </h4>
                
                <div class="space-y-3">
                    <span class="block text-xs font-medium text-white-700 dark:text-gray-300 uppercase tracking-widest">Intern Identity Breakdown Structure</span>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Last Name</label>
                            <input type="text" name="internLastName" placeholder="Doe" class="w-full px-3 py-2 text-sm bg-white dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-lg text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">First Name</label>
                            <input type="text" name="internFirstName" placeholder="John" class="w-full px-3 py-2 text-sm bg-white dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-lg text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Middle Name</label>
                            <input type="text" name="internMiddleName" placeholder="Smith" class="w-full px-3 py-2 text-sm bg-white dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-lg text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Suffix</label>
                            <input type="text" name="internSuffix" placeholder="Jr. / Sr." class="w-full px-3 py-2 text-sm bg-white dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-lg text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Designated Project Assignment</label>
                        <select name="assignedProjectBureau" class="w-full px-3 py-2 text-sm bg-white dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-lg text-black-900 dark:text-black-100 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                            <option value="" disabled selected>-- Select Target Bureau --</option>
                            <option value="National ICT Policy, Planning and Standards Bureau">National ICT Policy, Planning and Standards Bureau</option>
                            <option value="Finance Service">Finance Services</option>
                            <option value="Administrative Services">Administrative Services</option>
                            <option value="Cybersecurity Bureau/Philippine National Public Key Infrastructure">Cybersecurity Bureau/Philippine National Public Key Infrastructure</option>
                            <option value="ORD">Executive Office (ORD)</option>
                            <option value="AFD">Executive Office (AFD)</option>
                            <option value="TOD">Executive Office (TOD)</option>
                            <option value="ICT Literacy and Competency Development Bureau">ICT Literacy and Competency Development Bureau</option>
                            <option value="EGov">EGov</option>
                            <option value="MISS">Management Information Systems</option>
                            <option value="Zamboanga City Office (Location: Talon-Talon)">Zamboanga City Office (Location: Talon-Talon)</option>
                            <option value="IIDB">ICT Industry and Development Bureau</option>
                            <option value="DRRM/GECS (Location: Talon-Talon)">DRRM/GECS (Location: Talon-Talon)</option>
                            <option value="Records Unit">Records Unit</option>
                            <option value="Supply Unit">Supply Unit</option>
                            <option value="Comms Unit">Comms Unit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Assigned Supervisor Name & Title</label>
                        <input type="text" name="supervisorName" placeholder="Engr. Jane Doe, Mitchell" class="w-full px-3 py-2 text-sm bg-white dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-lg text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- PANEL 01: BULK CAST PM OUT OVERRIDE -->
            <div class="bg-white dark:bg-blue-900/20 p-5 rounded-xl border border-gray-100 dark:border-blue-900/40 shadow-sm space-y-4">
                <div class="flex items-center space-x-2 border-b border-gray-100 dark:border-blue-900/40 pb-2">
                    <span class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        02. Bulk Cast PM Out Override
                    </span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">Select Intern</label>
                        <select id="internSelector" onchange="window.addInternToCastList()" class="w-full px-3.5 py-2.5 text-sm bg-gray-50 dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-xl text-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 transition-all cursor-pointer">
                            <option value="" selected disabled>Choose an intern...</option>
                            <?php 
                            try {
                                if (isset($conn)) {
                                    $query = "SELECT Intern_id, Intern_Name FROM interns ORDER BY Intern_Name ASC";
                                    $result = $conn->query($query);
                                    if ($result) {
                                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value='{$row['Intern_id']}' data-name='".htmlspecialchars($row['Intern_Name'], ENT_QUOTES)."'>".htmlspecialchars($row['Intern_Name'])."</option>";
                                        }
                                    }
                                }
                            } catch (Exception $e) {
                                echo "<option disabled>Error loading records</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">Selected List</label>
                        <textarea id="selectedInternsDisplay" readonly placeholder="Names will appear here..." class="w-full bg-gray-100 dark:bg-blue-900/20 border border-gray-200 dark:border-blue-800/80 p-3 rounded-xl text-sm text-gray-600 dark:text-gray-300 cursor-not-allowed min-h-[42px] max-h-[120px] outline-none resize-none custom-scrollbar"></textarea>
                        <input type="hidden" name="intern_id_csv" id="internIdsHidden">
                        <button type="button" onclick="window.clearInternCastSelection()" class="text-xs text-red-500 mt-1 hover:text-red-600 font-medium flex items-center gap-1 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v4M4 7h16"/></svg>
                            Clear Selection
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">Effective Date</label>
                        <input type="date" name="target_date" id="cast_target_date" required value="<?php echo date('Y-m-d'); ?>" class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-xl text-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">Cast Status</label>
                        <select name="is_active" class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-xl text-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 transition-all cursor-pointer">
                            <option value="1" selected>Active (Apply Limit)</option>
                            <option value="0">Disabled (Return to Default)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">New PM Out</label>
                        <input type="time" name="new_pm_timeout" required class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-xl text-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- PANEL 02: DAILY HOUR TRACKING POLICY LIMIT -->
            <div class="bg-white dark:bg-blue-900/20 p-5 rounded-xl border border-gray-100 dark:border-blue-900/40 shadow-sm space-y-4">
                <div class="flex items-center space-x-2 border-b border-gray-100 dark:border-blue-900/40 pb-2">
                    <span class="text-xs font-bold text-orange-600 dark:text-orange-400 uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        03. Change Daily Hour Limit Rules
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">Limit Effective Date</label>
                        <input type="date" name="effective_date" required value="<?php echo date('Y-m-d'); ?>" class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-xl text-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">New Hour Target Cap</label>
                        <input type="number" step="0.5" name="new_hour_limit" placeholder="8.0" required class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-xl text-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                    </div>
                </div>
                <div>
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mt-6 transition-all duration-300 hover:shadow-xl">
    
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-5 py-3">
                    <div class="flex items-center">
                        <h3 class="text-sm font-bold text-white flex items-center tracking-wide uppercase">
                            <i class="fas fa-clock mr-2"></i>
                            Daily Requirement
                        </h3>
                    </div>
                </div>

                <div class="px-6 py-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 mr-4 shadow-sm border border-blue-100">
                            <i class="fas fa-stopwatch text-xl"></i>
                        </div>
                        <div>
                <?php 
                    $today = date('Y-m-d');
                    $display_limit = 8.0; // The ultimate "Safety" default

                    if (isset($conn)) {
                        // 1. Check for historical limits active today or earlier
                        $stmt = $conn->prepare("SELECT setting_value FROM settings_history 
                                            WHERE setting_key = 'max_daily_hours' 
                                            AND effective_date <= ? 
                                            ORDER BY effective_date DESC LIMIT 1");
                        $stmt->execute([$today]);
                        $history_val = $stmt->fetchColumn();
                        
                        if ($history_val !== false) {
                            $display_limit = (float)$history_val;
                        } else {
                            // 2. Fallback: Check the global system settings if history is empty
                            $sys_stmt = $conn->prepare("SELECT setting_value FROM system_settings 
                                                    WHERE setting_key = 'max_daily_hours' LIMIT 1");
                            $sys_stmt->execute();
                            $sys_val = $sys_stmt->fetchColumn();
                            
                            if ($sys_val !== false) {
                                $display_limit = (float)$sys_val;
                            }
                        }
                    }
                ?>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Active Limit</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-2xl font-black text-gray-800">
                        <?php echo ($display_limit == (int)$display_limit) ? (int)$display_limit : number_format($display_limit, 1); ?>
                    </span>
                    <span class="text-xs font-bold text-gray-500 uppercase">
                        <?php echo ($display_limit > 1) ? 'hours' : 'hour'; ?>
                    </span>
                </div>
            </div>
                    </div>
                </div>
                </div>
                </div>
            </div>

            <!-- PANEL 03: INDIVIDUAL INTERN DTR EXPORT -->
            <div class="bg-white dark:bg-blue-900/20 p-5 rounded-xl border border-gray-100 dark:border-blue-900/40 shadow-sm space-y-4">
                <div class="flex items-center space-x-2 border-b border-gray-100 dark:border-blue-900/40 pb-2">
                    <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        04. Individual Export & DTR Management Hub
                    </span>
                </div>

                <div class="p-4 bg-slate-50/70 dark:bg-blue-950 rounded-xl border border-gray-200/50 dark:border-blue-900/50 text-center max-w-md mx-auto">
                    <p class="text-[10px] text-gray-400 dark:text-blue-400 uppercase font-bold tracking-widest mb-0.5">Active Target Selection</p>
                    <h4 id="export-student-name" class="text-lg font-extrabold text-gray-800 dark:text-blue-50 tracking-tight mb-4">John Doe (Sample Preview)</h4>
                    
                    <div class="space-y-3">
                        <button type="button" id="view-form6-btn" class="w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition-all duration-200 shadow-md shadow-indigo-600/10 active:scale-[0.99]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            View Form 6 (DTR)
                        </button>
                        <div class="relative flex py-1 items-center">
                            <div class="flex-grow border-t border-gray-200 dark:border-blue-900/60"></div>
                            <span class="flex-shrink mx-3 text-gray-400 dark:text-blue-400/60 text-[10px] uppercase font-bold tracking-wider">or</span>
                            <div class="flex-grow border-t border-gray-200 dark:border-blue-900/60"></div>
                        </div>
                        <button type="button" id="confirm-export" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition-all duration-200 shadow-md shadow-blue-600/10 active:scale-[0.99]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download CSV Spreadsheet
                        </button>
                    </div>
                    <p class="text-[11px] text-gray-400 dark:text-blue-400/60 mt-3 font-mono" id="export-filename">intern_timesheet.csv</p>
                </div>
            </div>

            <!-- PANEL 04: GLOBAL COHORT MASTER EXPORT -->
            <div class="bg-white dark:bg-blue-900/20 p-5 rounded-xl border border-gray-100 dark:border-blue-900/40 shadow-sm space-y-4">
                <div class="flex items-center space-x-2 border-b border-gray-100 dark:border-blue-900/40 pb-2">
                    <span class="text-xs font-bold text-green-600 dark:text-green-400 uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                        05. Global Master Analytics Export
                    </span>
                </div>

                <div class="p-4 bg-slate-50/70 dark:bg-blue-950 rounded-xl border border-gray-200/50 dark:border-blue-900/50 text-center max-w-md mx-auto">
                    <p class="text-[10px] text-gray-400 dark:text-green-400 uppercase font-bold tracking-widest mb-0.5">Full System Summary Report</p>
                    <h4 class="text-lg font-extrabold text-gray-800 dark:text-blue-50 tracking-tight mb-4">Daily Time Record DICT Internship</h4>
                    <button type="button" id="confirm-master-export" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition-all duration-200 shadow-md shadow-green-600/10 active:scale-[0.99]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Download Master CSV Dataset
                    </button>
                    <p class="text-[11px] text-gray-400 dark:text-blue-400/60 mt-3 font-mono">Daily_Time_Record_DICT_Internship.csv</p>
                </div>
            </div>

            <!-- PANEL 05: SYSTEM CORE OPERATIONS & AUTOMATED TIMING LAWS -->
            <div class="bg-white dark:bg-blue-900/20 p-5 rounded-xl border border-gray-100 dark:border-blue-900/40 shadow-sm space-y-5">
                <div class="flex items-center space-x-2 border-b border-gray-100 dark:border-blue-900/40 pb-2">
                    <span class="text-xs font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        06. Core Time Accounting Laws & Reminder Engines
                    </span>
                </div>

                <!-- Part A: 12:00 PM Break Cut-off Rules -->
                <div class="p-4 bg-teal-50/40 dark:bg-teal-950/20 border border-teal-100 dark:border-teal-900/40 rounded-xl space-y-1.5">
                    <div class="flex items-center gap-2 text-teal-700 dark:text-teal-400">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.344l-.707-.707M8 12a4 4 0 118 0 4 4 0 01-8 0z"/></svg>
                        <h5 class="text-xs font-bold uppercase tracking-wider">12:00 PM Midday Lunch Break Isolation</h5>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-blue-300/90 leading-relaxed pl-6">
                        Timestamps that run into or bridge across the <b>12:00 PM</b> block trigger an automatic <b>60-minute break deduction</b> during summary compilation. This isolates the lunch window cleanly without requiring a secondary manual punch event.
                    </p>
                </div>

                <!-- NEW Part B: Comprehensive Adjustment Calculations for Absolute Accuracy -->
                <div class="p-4 bg-sky-50/40 dark:bg-sky-950/20 border border-sky-100 dark:border-sky-900/40 rounded-xl space-y-2">
                    <div class="flex items-center gap-2 text-sky-700 dark:text-sky-400">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 11h.01M12 7h.01M9 10h.01M15 10h.01M12 4a8 8 0 110 16 8 8 0 010-16z"/></svg>
                        <h5 class="text-xs font-bold uppercase tracking-wider">Total Time Adjustment Matrix & Precision Math</h5>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-blue-300/90 leading-relaxed pl-6">
                        To maintain raw record auditing accuracy, the computation layer runs an integrated pipeline:
                    </p>
                    <ul class="text-[11px] space-y-1.5 pl-10 list-disc text-gray-500 dark:text-blue-300/70">
                        <li><strong class="text-gray-700 dark:text-blue-200">Cast PM Priority Override:</strong> If a targeted override schedule is active (<span class="font-mono">Panel 01</span>), the system swaps out standard physical afternoon departure logs with the custom time configuration before running calculations.</li>
                        <li><strong class="text-gray-700 dark:text-blue-200">Dynamic Floor/Ceiling Interception:</strong> Net hours are checked against the active target rules (<span class="font-mono">Panel 02</span>). Calculated values will scale up smoothly but are securely cropped when reaching the exact hour ceiling cap limit parameter.</li>
                        <li><strong class="text-gray-700 dark:text-blue-200">Sequential Processing Pipeline:</strong> <code class="bg-gray-100 dark:bg-blue-900 px-1 rounded text-amber-600">[Raw/Cast PM Time]</code> &rarr; <code class="bg-gray-100 dark:bg-blue-900 px-1 rounded text-amber-600">[-60 Min Midday Break]</code> &rarr; <code class="bg-gray-100 dark:bg-blue-900 px-1 rounded text-amber-600">[Apply Max Cap]</code> = Final Accountable Value. This prevents cumulative edge-case math errors across reports.</li>
                    </ul>
                </div>

                <!-- Part C: Notification and Target Trackers -->
                <div class="p-4 bg-fuchsia-50/40 dark:bg-fuchsia-950/20 border border-fuchsia-100 dark:border-fuchsia-900/40 rounded-xl space-y-3">
                    <div class="flex items-center gap-2 text-fuchsia-700 dark:text-fuchsia-400 border-b border-fuchsia-100 dark:border-fuchsia-900/30 pb-1.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <h5 class="text-xs font-bold uppercase tracking-wider">Automated Notification Reminders</h5>
                    </div>

                    <div class="space-y-3 pl-2">
                        <div class="flex items-start gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-fuchsia-500 mt-1.5 flex-shrink-0"></div>
                            <div>
                                <span class="text-xs font-bold text-gray-700 dark:text-blue-100 block">Target Shift Completion Alerts</span>
                                <p class="text-[11px] text-gray-500 dark:text-blue-300/70 leading-normal">Fires a real-time system reminder immediately when an intern successfully reaches their targeted required hours for the current calendar date.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-fuchsia-500 mt-1.5 flex-shrink-0"></div>
                            <div>
                                <span class="text-xs font-bold text-gray-700 dark:text-blue-100 block">Half-Day Shift Detection Exceptions</span>
                                <p class="text-[11px] text-gray-500 dark:text-blue-300/70 leading-normal">Automatically logs a partial check and registers flag overrides if checkout cycles occur at or inside the 4-hour or 5-hourruntime marker.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-fuchsia-500 mt-1.5 flex-shrink-0"></div>
                            <div>
                                <span class="text-xs font-bold text-gray-700 dark:text-blue-100 block">Under-Time Policy Reminders</span>
                                <p class="text-[11px] text-gray-500 dark:text-blue-300/70 leading-normal">Generates system warnings and console tracking entries if an intern proceeds to check out before completing standard operational hours.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL 06: SECURITY AUTHORITY SIGNATURE -->
            <div class="bg-white dark:bg-blue-900/20 p-5 rounded-xl border border-gray-100 dark:border-blue-900/40 shadow-sm space-y-3">
                <div class="flex items-center space-x-2 border-b border-gray-100 dark:border-blue-900/40 pb-2">
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        07. Authority Verification
                    </span>
                </div>
                <div class="max-w-xs">
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider mb-1.5">Security PIN</label>
                    <input type="password" name="admin_pin" id="admin_pin_input" placeholder="••••" required class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-blue-900/40 border border-gray-200 dark:border-blue-800 rounded-xl text-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all tracking-widest">
                    <p class="text-[10px] text-gray-400 mt-2 italic px-1">
                            Only the administrator can access with PIN for this action.
                        </p>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Core Script Pipeline Engine -->
<script>
(function() {
    let selectedInternIds = [];
    let selectedInternNames = [];

    window.openEnhancementModal = function() {
        const modalContainer = document.getElementById('system-enhancement-modal');
        const modalCard = document.getElementById('enhancement-modal-card');
        if (modalContainer && modalCard) {
            modalContainer.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; 
            setTimeout(() => {
                modalCard.classList.remove('scale-95', 'opacity-0');
                modalCard.classList.add('scale-100', 'opacity-100');
            }, 20);
        }
    };

    window.closeEnhancementModal = function() {
        const modalContainer = document.getElementById('system-enhancement-modal');
        const modalCard = document.getElementById('enhancement-modal-card');
        if (modalContainer && modalCard) {
            modalCard.classList.remove('scale-100', 'opacity-100');
            modalCard.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modalContainer.classList.add('hidden');
                document.body.style.overflow = 'auto'; 
            }, 250);
        }
    };

    window.addInternToCastList = function() {
        const selector = document.getElementById('internSelector');
        if (!selector) return;

        const selectedOption = selector.options[selector.selectedIndex];
        const id = selector.value;
        const name = selectedOption.getAttribute('data-name');
        if (!id) return;

        if (!selectedInternIds.includes(id)) {
            selectedInternIds.push(id);
            selectedInternNames.push(name);
            updateCastDisplayLayout();
        }
        selector.selectedIndex = 0;
    };

    window.clearInternCastSelection = function() {
        selectedInternIds = [];
        selectedInternNames = [];
        updateCastDisplayLayout();
    };

    function updateCastDisplayLayout() {
        const displayArea = document.getElementById('selectedInternsDisplay');
        const hiddenInput = document.getElementById('internIdsHidden');
        if (displayArea && hiddenInput) {
            displayArea.value = selectedInternNames.join(', ');
            hiddenInput.value = selectedInternIds.join(',');
        }
    }
})();
</script>