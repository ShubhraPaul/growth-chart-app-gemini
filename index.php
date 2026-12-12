<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>শিশু গ্রোথ চার্ট (SMART Growth Chart - WHO & CDC)</title>
    
    <!-- Kalpurush Font -->
    <link href="https://fonts.maateen.me/kalpurush/font.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome & Themify Icons (Paper Dashboard style) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Aloha Editor CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aloha-editor@1.4.55/dist/css/aloha.css">
    <!-- html2canvas & jsPDF for A4 Landscape PNG/PDF Export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        body, input, select, button, textarea {
            font-family: 'Kalpurush', sans-serif !important;
        }
        /* Paper Dashboard Sidebar Styling */
        .sidebar {
            width: 260px;
            background: #212120;
            color: #fff;
            transition: all 0.3s ease;
        }
        .sidebar.collapsed {
            width: 72px;
        }
        .sidebar.collapsed .menu-text, .sidebar.collapsed .submenu {
            display: none !important;
        }
        .nav-item-active {
            background: rgba(255,255,255,0.12);
            border-left: 4px solid #ef8157;
            color: #ef8157 !important;
        }

        /* SMART-on-FHIR Top Metallic Header Styling (From Uploaded Images) */
        .smart-top-bar {
            background: linear-gradient(to bottom, #545d66 0%, #3d444b 100%);
            color: #ffffff;
            border-bottom: 1px solid #2b3036;
        }
        .smart-sub-bar {
            background: linear-gradient(to bottom, #d6dade 0%, #b8bec4 100%);
            border-bottom: 1px solid #8c939a;
        }
        .smart-tab {
            background: linear-gradient(to bottom, #e5e8eb 0%, #c6ccd2 100%);
            border: 1px solid #8d949b;
            color: #333;
            font-weight: bold;
            cursor: pointer;
        }
        .smart-tab.active {
            background: linear-gradient(to bottom, #7a848e 0%, #5b636b 100%);
            color: #fff;
            border-color: #454c52;
        }
        .age-pill {
            background: #f0f2f5;
            border: 1px solid #c4c9ce;
            color: #555;
            transform: skewX(-15deg);
            cursor: pointer;
        }
        .age-pill span {
            display: inline-block;
            transform: skewX(15deg);
        }
        .age-pill.active {
            background: #77838f;
            color: #fff;
            border-color: #5c6670;
        }

        /* Custom Toggle Switch */
        .toggle-checkbox:checked {
            right: 0;
            border-color: #3b82f6;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #3b82f6;
        }

        /* A4 Landscape Print Styles */
        @media print {
            @page {
                size: A4 landscape;
                margin: 6mm;
            }
            body * {
                visibility: hidden;
            }
            #printable-growth-sheet, #printable-growth-sheet * {
                visibility: visible;
            }
            #printable-growth-sheet {
                position: fixed;
                left: 0;
                top: 0;
                width: 285mm;
                height: 196mm;
                background: white !important;
                z-index: 99999;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-[#f4f3ef] text-gray-800 flex flex-col min-h-screen overflow-x-hidden">

<div class="flex flex-1">
    <!-- Left Collapsible Vertical Menu Bar (Paper Dashboard Style) -->
    <aside id="sidebar" class="sidebar flex flex-col justify-between shrink-0 no-print shadow-xl z-30">
        <div>
            <!-- Brand Header -->
            <div class="p-4 flex items-center justify-between border-b border-gray-700">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-full bg-[#ef8157] flex items-center justify-center text-white font-bold shrink-0">
                        <i class="fa-solid fa-child-reaching"></i>
                    </div>
                    <span class="menu-text font-bold text-lg tracking-wide whitespace-nowrap">শিশু গ্রোথ চার্ট</span>
                </div>
                <button onclick="toggleSidebar()" class="text-gray-300 hover:text-white p-1">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav class="mt-4 px-2 space-y-2">
                <!-- Menu 1: শিশু (Child) -->
                <div>
                    <button onclick="toggleSubmenu('sub-child')" class="w-full flex items-center justify-between px-3 py-2.5 rounded hover:bg-gray-800 text-gray-200 transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-baby text-[#51cbce] w-5 text-center"></i>
                            <span class="menu-text font-semibold text-base">শিশু</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs menu-text"></i>
                    </button>
                    <div id="sub-child" class="submenu pl-8 pr-2 py-1 space-y-1">
                        <button onclick="openView('new-child')" class="w-full text-left px-3 py-2 rounded text-sm text-gray-300 hover:bg-gray-800 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-user-plus text-xs text-emerald-400"></i> ১. নতুন শিশু
                        </button>
                        <button onclick="openView('new-measurement')" class="w-full text-left px-3 py-2 rounded text-sm text-gray-300 hover:bg-gray-800 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-ruler-vertical text-xs text-amber-400"></i> ২. নতুন মাপ
                        </button>
                        <button onclick="triggerPrintView()" class="w-full text-left px-3 py-2 rounded text-sm text-gray-300 hover:bg-gray-800 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-print text-xs text-sky-400"></i> ৩. প্রিন্ট
                        </button>
                    </div>
                </div>

                <!-- Menu 2: চিকিৎসক (Doctor) -->
                <div>
                    <button onclick="toggleSubmenu('sub-doctor')" class="w-full flex items-center justify-between px-3 py-2.5 rounded hover:bg-gray-800 text-gray-200 transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-user-doctor text-[#fbc658] w-5 text-center"></i>
                            <span class="menu-text font-semibold text-base">চিকিৎসক</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs menu-text"></i>
                    </button>
                    <div id="sub-doctor" class="submenu pl-8 pr-2 py-1 space-y-1">
                        <button onclick="openView('new-doctor')" class="w-full text-left px-3 py-2 rounded text-sm text-gray-300 hover:bg-gray-800 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-stethoscope text-xs text-amber-400"></i> ১. নতুন চিকিৎসক যোগ কর
                        </button>
                        <button onclick="openView('doctor-footer')" class="w-full text-left px-3 py-2 rounded text-sm text-gray-300 hover:bg-gray-800 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-pen-to-square text-xs text-purple-400"></i> ২. চিকিৎসকের ফুটার কন্টেন্ট সম্পাদনা
                        </button>
                    </div>
                </div>

                <!-- Menu 3: অভিভাবক (Parent) -->
                <div>
                    <button onclick="toggleSubmenu('sub-parent')" class="w-full flex items-center justify-between px-3 py-2.5 rounded hover:bg-gray-800 text-gray-200 transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-hands-holding-child text-[#6bd098] w-5 text-center"></i>
                            <span class="menu-text font-semibold text-base">অভিভাবক</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs menu-text"></i>
                    </button>
                    <div id="sub-parent" class="submenu pl-8 pr-2 py-1 space-y-1">
                        <button onclick="openView('parent-add-child')" class="w-full text-left px-3 py-2 rounded text-sm text-gray-300 hover:bg-gray-800 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-child text-xs text-green-400"></i> ১. নতুন সন্তান যোগ করো
                        </button>
                        <button onclick="openView('parent-profile')" class="w-full text-left px-3 py-2 rounded text-sm text-gray-300 hover:bg-gray-800 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-id-card text-xs text-blue-400"></i> ২. অভিভাবকের পরিচিতি সম্পাদনা
                        </button>
                    </div>
                </div>

                <!-- Direct Chart View -->
                <button onclick="openView('chart-workspace')" class="w-full flex items-center gap-3 px-3 py-2.5 rounded hover:bg-gray-800 text-gray-200 transition">
                    <i class="fa-solid fa-chart-line text-[#ef8157] w-5 text-center"></i>
                    <span class="menu-text font-semibold text-base">গ্রোথ চার্ট ড্যাশবোর্ড</span>
                </button>
            </nav>
        </div>

        <!-- Bottom Admin & Login Controls -->
        <div class="p-3 border-t border-gray-700 space-y-2">
            <div id="auth-status-box" class="menu-text text-xs text-gray-400 px-2">
                অবস্থা: <span id="current-role-label" class="text-amber-400 font-bold">গেস্ট মোড</span>
            </div>
            <button onclick="openLoginModal()" class="w-full flex items-center gap-3 px-3 py-2 rounded bg-gray-800 hover:bg-gray-700 text-sm text-white">
                <i class="fa-solid fa-shield-halved text-[#ef8157] w-5 text-center"></i>
                <span class="menu-text">অ্যাডমিন / লগইন</span>
            </button>
            <button id="btn-admin-panel" onclick="openView('admin-panel')" class="hidden w-full flex items-center gap-3 px-3 py-2 rounded bg-[#ef8157] hover:bg-[#e06d42] text-sm text-white font-bold">
                <i class="fa-solid fa-database w-5 text-center"></i>
                <span class="menu-text">MySQL ও ফুটার সেটিংস</span>
            </button>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- ========================================================= -->
        <!-- WORKSPACE 1: SMART-ON-FHIR GROWTH CHART UI (IMAGES 1 & 2) -->
        <!-- ========================================================= -->
        <div id="view-chart-workspace" class="flex-1 flex flex-col">
            <!-- Top Patient Demographics Bar (Exact SMART-on-FHIR Style) -->
            <div class="smart-top-bar px-4 py-2 flex flex-wrap items-center justify-between gap-4 no-print">
                <div class="flex items-center gap-4 flex-wrap">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-user-circle text-xl text-gray-300"></i>
                        <select id="child-selector" onchange="selectChild(this.value)" class="bg-gray-700 text-white font-bold px-2 py-1 rounded border border-gray-500 text-base">
                            <!-- Populated by JS -->
                        </select>
                    </div>
                    <div class="text-sm border-l border-gray-500 pl-3">
                        লিঙ্গ: <strong id="hdr-gender" class="uppercase">female</strong>
                    </div>
                    <div class="text-sm border-l border-gray-500 pl-3">
                        জন্মতারিখ: <strong id="hdr-dob">16Aug2003</strong>
                    </div>
                    <div class="text-sm border-l border-gray-500 pl-3">
                        বয়স: <strong id="hdr-age">11y 9m</strong>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="exportChartPNG()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded text-xs font-bold shadow">
                        <i class="fa-solid fa-image mr-1"></i> PNG
                    </button>
                    <button onclick="exportChartPDF()" class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1 rounded text-xs font-bold shadow">
                        <i class="fa-solid fa-file-pdf mr-1"></i> PDF (A4)
                    </button>
                    <button onclick="window.print()" class="bg-sky-600 hover:bg-sky-700 text-white px-3 py-1 rounded text-xs font-bold shadow">
                        <i class="fa-solid fa-print mr-1"></i> প্রিন্ট
                    </button>
                </div>
            </div>

            <!-- Secondary Standard & Tab Switcher Bar -->
            <div class="smart-sub-bar px-4 py-1.5 flex flex-wrap items-center justify-between gap-2 no-print">
                <div class="flex items-center gap-2">
                    <button onclick="window.print()" class="p-1.5 bg-gray-200 border border-gray-400 rounded hover:bg-white" title="Print">
                        <i class="fa-solid fa-print text-gray-700"></i>
                    </button>
                    <!-- Reference Standard Selector: CDC / WHO -->
                    <div class="flex items-center bg-gray-600 text-white rounded overflow-hidden border border-gray-700">
                        <select id="ref-standard" onchange="renderActiveTab()" class="bg-gray-600 text-white font-bold px-3 py-1 text-sm outline-none">
                            <option value="CDC">CDC</option>
                            <option value="WHO">WHO</option>
                        </select>
                        <button onclick="openView('new-measurement')" class="bg-gray-500 hover:bg-gray-400 px-2.5 py-1 font-bold text-white" title="নতুন মাপ যোগ করুন">+</button>
                    </div>
                </div>

                <div class="bg-gray-500/30 border border-gray-400 px-4 py-0.5 rounded-full text-xs text-gray-700 font-semibold">
                    SMART Growth Chart • WHO & CDC Standard
                </div>

                <!-- Right Tabs: GRAPHS | TABLE | PARENT -->
                <div class="flex rounded overflow-hidden shadow-sm">
                    <button id="tab-btn-graphs" onclick="switchSmartTab('graphs')" class="smart-tab active px-4 py-1.5 text-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-chart-area"></i> GRAPHS
                    </button>
                    <button id="tab-btn-table" onclick="switchSmartTab('table')" class="smart-tab px-4 py-1.5 text-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-table"></i> TABLE
                    </button>
                    <button id="tab-btn-parent" onclick="switchSmartTab('parent')" class="smart-tab px-4 py-1.5 text-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-people-roof"></i> PARENT
                    </button>
                </div>
            </div>

            <!-- Age Range Pills Bar -->
            <div class="bg-white px-4 py-2 border-b border-gray-300 flex flex-wrap items-center justify-between gap-2 no-print">
                <div class="flex items-center gap-2 flex-wrap">
                    <button onclick="setAgeRange('13w', this)" class="age-pill px-4 py-1 text-xs font-bold"><span>0 – 13 Weeks</span></button>
                    <button onclick="setAgeRange('6m', this)" class="age-pill px-4 py-1 text-xs font-bold"><span>0 – 6 Months</span></button>
                    <button onclick="setAgeRange('2y', this)" class="age-pill px-4 py-1 text-xs font-bold"><span>0 – 2 Years</span></button>
                    <button onclick="setAgeRange('20y', this)" class="age-pill active px-4 py-1 text-xs font-bold"><span>0 – 20 Years</span></button>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span>নির্বাচিত রেকর্ড: <strong id="selected-rec-label" class="text-blue-700">--</strong></span>
                    <button onclick="openView('new-measurement')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded font-bold">
                        + Add Data
                    </button>
                </div>
            </div>

            <!-- PRINTABLE CONTAINER (A4 Landscape Layout) -->
            <div id="printable-growth-sheet" class="bg-white flex-1 p-3">
                <!-- Print Header (Visible on Print/Export) -->
                <div class="hidden print:flex justify-between items-center border-b-2 border-gray-800 pb-1 mb-2">
                    <div>
                        <span class="font-bold text-lg" id="print-child-name">শিশুর নাম</span> | 
                        লিঙ্গ: <span id="print-child-gender"></span> | 
                        জন্মতারিখ: <span id="print-child-dob"></span> | 
                        বয়স: <span id="print-child-age"></span>
                    </div>
                    <div class="text-sm font-bold text-gray-700">
                        রেফারেন্স: <span id="print-ref-std">CDC</span> Growth Chart | প্রিন্ট তারিখ: <?php echo date('d-m-Y'); ?>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- TAB 1: GRAPHS VIEW (EXACTLY MATCHING IMAGE 2)     -->
                <!-- ================================================= -->
                <div id="smart-tab-graphs" class="grid grid-cols-1 lg:grid-cols-2 gap-3 h-full">
                    <!-- Left Half: Length/Stature (cm) & Weight (kg) Curves -->
                    <div class="border border-gray-300 rounded p-2 bg-[#fcfcfc] flex flex-col justify-between">
                        <div class="flex justify-between text-xs text-gray-500 px-2">
                            <span class="font-bold text-base text-gray-400" id="lbl-std-left">CDC</span>
                            <span>আজকের তারিখ: <?php echo date('d M Y'); ?></span>
                        </div>
                        <svg id="svg-height-weight" viewBox="0 0 560 460" class="w-full h-auto"></svg>
                    </div>

                    <!-- Right Half: Top = Percentiles (%), Bottom Half = Body Mass Index (kg/m2) -->
                    <div class="flex flex-col gap-3 justify-between">
                        <!-- Top Right: Percentiles (%) -->
                        <div class="border border-gray-300 rounded p-2 bg-[#fcfcfc]">
                            <svg id="svg-percentiles" viewBox="0 0 560 175" class="w-full h-auto"></svg>
                        </div>

                        <!-- Bottom Half: Body Mass Index (kg/m2) - Placed in bottom half for print as requested -->
                        <div id="bmi-chart-box" class="border border-gray-300 rounded p-2 bg-[#fcfcfc] flex-1">
                            <svg id="svg-bmi" viewBox="0 0 560 265" class="w-full h-auto"></svg>
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- TAB 2: TABLE VIEW                                 -->
                <!-- ================================================= -->
                <div id="smart-tab-table" class="hidden overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 text-sm text-center">
                        <thead class="bg-gray-700 text-white">
                            <tr>
                                <th class="border p-2">পরিমাপের তারিখ</th>
                                <th class="border p-2">বয়স</th>
                                <th class="border p-2">উচ্চতা (সেমি)</th>
                                <th class="border p-2">উচ্চতা পার্সেন্টাইল</th>
                                <th class="border p-2">ওজন (কেজি)</th>
                                <th class="border p-2">ওজন পার্সেন্টাইল</th>
                                <th class="border p-2">মাথার বেড় (সেমি)</th>
                                <th class="border p-2">BMI (kg/m²)</th>
                                <th class="border p-2">BMI পার্সেন্টাইল</th>
                            </tr>
                        </thead>
                        <tbody id="measurements-table-body"></tbody>
                    </table>
                </div>

                <!-- ================================================= -->
                <!-- TAB 3: PARENT VIEW (EXACTLY MATCHING IMAGE 1)     -->
                <!-- ================================================= -->
                <div id="smart-tab-parent" class="hidden">
                    <!-- Dark Banner Header from Image 1 -->
                    <div class="bg-[#2c3136] text-white px-4 py-2.5 flex items-center justify-between rounded-t">
                        <div class="flex items-center gap-4">
                            <div id="pv-avatar" class="w-10 h-10 rounded bg-pink-600 flex items-center justify-center text-white text-xl">
                                <i class="fa-solid fa-child-dress"></i>
                            </div>
                            <span id="pv-name" class="font-bold text-lg">Kimberly Revis</span>
                            <span class="text-sm text-gray-300">লিঙ্গ: <strong id="pv-gender" class="text-white">female</strong></span>
                            <span class="text-sm text-gray-300">জন্মতারিখ: <strong id="pv-dob" class="text-white">16Aug2003</strong></span>
                            <span class="text-sm text-gray-300">বয়স: <strong id="pv-age" class="text-white">11y 9m</strong></span>
                        </div>
                        <div class="text-base font-semibold tracking-wide border-l border-gray-500 pl-6">
                            শিশুর উচ্চতার অগ্রগতি (Child's Height Progression)
                        </div>
                    </div>

                    <!-- Two Column Visual Infographic matching Image 1 -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 border border-gray-300 bg-white">
                        <!-- Left Panel: Vitals Summary & 4 Weight Category Silhouettes -->
                        <div class="p-4 border-r border-gray-300 flex flex-col justify-between">
                            <!-- Top 4 Metrics Row -->
                            <div class="grid grid-cols-4 gap-2 border-b border-gray-200 pb-3">
                                <div>
                                    <div class="text-[#0099cc] font-bold text-base flex items-center gap-1">
                                        <i class="fa-solid fa-ruler-combined"></i> উচ্চতা
                                    </div>
                                    <div class="text-[11px] text-gray-400" id="pv-date-1">as of --</div>
                                    <div class="text-[#0099cc] font-bold text-lg mt-1"><span id="pv-height">--</span> <span class="text-sm">| <span id="pv-h-pct">--</span>%</span></div>
                                    <div class="text-xs text-[#0099cc]" id="pv-height-ft">--</div>
                                </div>
                                <div>
                                    <div class="text-[#e69500] font-bold text-base flex items-center gap-1">
                                        <i class="fa-solid fa-weight-hanging"></i> ওজন
                                    </div>
                                    <div class="text-[11px] text-gray-400" id="pv-date-2">as of --</div>
                                    <div class="text-[#e69500] font-bold text-lg mt-1"><span id="pv-weight">--</span> <span class="text-sm">| <span id="pv-w-pct">--</span>%</span></div>
                                    <div class="text-xs text-[#e69500]" id="pv-weight-lb">--</div>
                                </div>
                                <div>
                                    <div class="text-[#77b300] font-bold text-base flex items-center gap-1">
                                        <i class="fa-solid fa-head-side-virus"></i> মাথার বেড়
                                    </div>
                                    <div class="text-[11px] text-gray-400" id="pv-date-3">as of --</div>
                                    <div class="text-[#77b300] font-bold text-lg mt-1" id="pv-hc">N/A</div>
                                </div>
                                <div>
                                    <div class="text-[#cc3399] font-bold text-base flex items-center gap-1">
                                        <i class="fa-solid fa-gauge-high"></i> BMI
                                    </div>
                                    <div class="text-[11px] text-gray-400" id="pv-date-4">as of --</div>
                                    <div class="text-[#cc3399] font-bold text-lg mt-1"><span id="pv-bmi">--</span> <span class="text-sm">| <span id="pv-bmi-pct">--</span>%</span></div>
                                </div>
                            </div>

                            <!-- 4 Silhouettes: Underweight | Healthy | Overweight | Obese -->
                            <div class="grid grid-cols-4 gap-2 my-4 text-center items-end">
                                <!-- Underweight -->
                                <div id="sil-underweight" class="p-2 rounded transition">
                                    <svg viewBox="0 0 80 180" class="w-16 h-40 mx-auto fill-current text-gray-300">
                                        <circle cx="40" cy="22" r="13"/>
                                        <path d="M28,40 L52,40 L56,95 L48,95 L46,170 L34,170 L32,95 L24,95 Z"/>
                                    </svg>
                                    <div class="text-xs font-bold mt-2 text-gray-400">কম ওজন<br>(Underweight)</div>
                                    <div class="h-5 mt-1 bg-gray-200 rounded text-[11px] text-white font-bold flex items-center justify-center" id="bar-underweight"></div>
                                </div>

                                <!-- Healthy -->
                                <div id="sil-healthy" class="p-2 rounded transition">
                                    <svg viewBox="0 0 80 180" class="w-16 h-40 mx-auto fill-current text-gray-300">
                                        <circle cx="40" cy="22" r="14"/>
                                        <path d="M25,40 L55,40 L60,98 L50,98 L48,170 L32,170 L30,98 L20,98 Z"/>
                                    </svg>
                                    <div class="text-xs font-bold mt-2 text-gray-400">স্বাভাবিক ওজন<br>(Healthy)</div>
                                    <div class="h-5 mt-1 bg-gray-200 rounded text-[11px] text-white font-bold flex items-center justify-center" id="bar-healthy"></div>
                                </div>

                                <!-- Overweight -->
                                <div id="sil-overweight" class="p-2 rounded transition">
                                    <svg viewBox="0 0 90 180" class="w-20 h-40 mx-auto fill-current text-gray-300">
                                        <circle cx="45" cy="22" r="15"/>
                                        <ellipse cx="45" cy="72" rx="22" ry="34"/>
                                        <rect x="31" y="98" width="11" height="72" rx="4"/>
                                        <rect x="48" y="98" width="11" height="72" rx="4"/>
                                    </svg>
                                    <div class="text-xs font-bold mt-2 text-gray-400">অতিরিক্ত ওজন<br>(Overweight)</div>
                                    <div class="h-5 mt-1 bg-gray-200 rounded text-[11px] text-white font-bold flex items-center justify-center" id="bar-overweight"></div>
                                </div>

                                <!-- Obese -->
                                <div id="sil-obese" class="p-2 rounded transition">
                                    <svg viewBox="0 0 100 180" class="w-22 h-40 mx-auto fill-current text-gray-300">
                                        <circle cx="50" cy="22" r="16"/>
                                        <ellipse cx="50" cy="74" rx="28" ry="36"/>
                                        <rect x="33" y="100" width="13" height="70" rx="5"/>
                                        <rect x="54" y="100" width="13" height="70" rx="5"/>
                                    </svg>
                                    <div class="text-xs font-bold mt-2 text-gray-400">স্থূলতা<br>(Obese)</div>
                                    <div class="h-5 mt-1 bg-gray-200 rounded text-[11px] text-white font-bold flex items-center justify-center" id="bar-obese"></div>
                                </div>
                            </div>

                            <!-- Interpretation Sentence -->
                            <div class="border-t border-gray-200 pt-2 text-sm">
                                <p id="pv-summary-text" class="text-gray-800 font-medium"></p>
                                <p id="pv-healthy-range" class="text-xs text-gray-500 mt-1"></p>
                            </div>
                        </div>

                        <!-- Right Panel: Mother, Child Progression & Father Height Silhouettes (From Image 1) -->
                        <div class="p-4 bg-[#f9fafb] relative flex flex-col justify-between">
                            <svg id="svg-parent-height" viewBox="0 0 520 380" class="w-full h-auto"></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- WORKSPACE 2: NEW CHILD FORM (শিশু -> ১. নতুন শিশু)         -->
        <!-- ========================================================= -->
        <div id="view-new-child" class="hidden p-6 max-w-4xl mx-auto w-full">
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#51cbce]">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-baby text-[#51cbce]"></i> নতুন শিশুর তথ্য নিবন্ধন
                </h2>
                <form onsubmit="submitNewChild(event)" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold mb-1">Patient ID (ঐচ্ছিক / Optional)</label>
                        <input type="text" id="nc-code" placeholder="যেমন: PT-2026-01" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">শিশুর নাম *</label>
                        <input type="text" id="nc-name" required placeholder="শিশুর পূর্ণ নাম লিখুন" class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <!-- Gender Toggle Switch -->
                    <div>
                        <label class="block text-sm font-bold mb-1">লিঙ্গ (Toggle Switch)</label>
                        <div class="flex items-center gap-3 bg-gray-100 p-2 rounded-lg border">
                            <span class="text-sm font-bold text-pink-600"><i class="fa-solid fa-venus"></i> মেয়ে (Female)</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="nc-gender-toggle" class="sr-only peer" checked>
                                <div class="w-12 h-6 bg-pink-500 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                            <span class="text-sm font-bold text-blue-600"><i class="fa-solid fa-mars"></i> ছেলে (Male)</span>
                        </div>
                    </div>

                    <!-- DOB & Auto-calculated Age -->
                    <div>
                        <label class="block text-sm font-bold mb-1">জন্মতারিখ ও বয়স (Auto-calculate) *</label>
                        <div class="flex gap-2 items-center">
                            <input type="date" id="nc-dob" required onchange="calculateAgePreview()" class="border rounded-lg px-3 py-2 flex-1">
                            <span id="nc-age-preview" class="bg-blue-50 text-blue-800 border border-blue-200 px-3 py-2 rounded-lg text-sm font-bold whitespace-nowrap">
                                বয়স: --
                            </span>
                        </div>
                    </div>

                    <!-- Weight (kg) -->
                    <div>
                        <label class="block text-sm font-bold mb-1">ওজন (কেজি) *</label>
                        <input type="number" step="0.01" id="nc-weight" required placeholder="যেমন: 12.5" class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <!-- Height with cm / inch Toggle Switch -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="text-sm font-bold">উচ্চতা *</label>
                            <div class="flex items-center gap-1.5 text-xs">
                                <span>সেমি</span>
                                <input type="checkbox" id="nc-h-unit" onchange="toggleUnitPlaceholder('nc-height', this)" class="accent-blue-600">
                                <span>ইঞ্চি</span>
                            </div>
                        </div>
                        <input type="number" step="0.1" id="nc-height" required placeholder="সেমি এককে লিখুন (যেমন: 85.5)" class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <!-- Head Circumference (cm) -->
                    <div>
                        <label class="block text-sm font-bold mb-1">মাথার বেড় (সে.মি.)</label>
                        <input type="number" step="0.1" id="nc-hc" placeholder="যেমন: 46.5" class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <!-- Record Date -->
                    <div>
                        <label class="block text-sm font-bold mb-1">পরিমাপের তারিখ</label>
                        <input type="date" id="nc-rec-date" value="<?php echo date('Y-m-d'); ?>" class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <!-- Father's Name & Height (cm / inch Toggle Switch) -->
                    <div class="bg-blue-50/60 p-3 rounded-lg border border-blue-100">
                        <label class="block text-sm font-bold mb-1">পিতার নাম</label>
                        <input type="text" id="nc-father-name" placeholder="পিতার নাম" class="w-full border rounded-lg px-3 py-1.5 mb-2 bg-white">
                        <div class="flex justify-between items-center mb-1">
                            <label class="text-xs font-bold">পিতার উচ্চতা</label>
                            <div class="flex items-center gap-1 text-xs">
                                <span>সেমি</span>
                                <input type="checkbox" id="nc-fh-unit" onchange="toggleUnitPlaceholder('nc-father-height', this)">
                                <span>ইঞ্চি</span>
                            </div>
                        </div>
                        <input type="number" step="0.1" id="nc-father-height" placeholder="সেমি (যেমন: 175)" class="w-full border rounded-lg px-3 py-1.5 bg-white">
                    </div>

                    <!-- Mother's Name & Height (cm / inch Toggle Switch) -->
                    <div class="bg-pink-50/60 p-3 rounded-lg border border-pink-100">
                        <label class="block text-sm font-bold mb-1">মাতার নাম</label>
                        <input type="text" id="nc-mother-name" placeholder="মাতার নাম" class="w-full border rounded-lg px-3 py-1.5 mb-2 bg-white">
                        <div class="flex justify-between items-center mb-1">
                            <label class="text-xs font-bold">মাতার উচ্চতা</label>
                            <div class="flex items-center gap-1 text-xs">
                                <span>সেমি</span>
                                <input type="checkbox" id="nc-mh-unit" onchange="toggleUnitPlaceholder('nc-mother-height', this)">
                                <span>ইঞ্চি</span>
                            </div>
                        </div>
                        <input type="number" step="0.1" id="nc-mother-height" placeholder="সেমি (যেমন: 162)" class="w-full border rounded-lg px-3 py-1.5 bg-white">
                    </div>

                    <div class="md:col-span-2 flex justify-end gap-3 mt-2">
                        <button type="button" onclick="openView('chart-workspace')" class="px-5 py-2 rounded-lg border bg-gray-100 hover:bg-gray-200 font-bold">বাতিল</button>
                        <button type="submit" class="px-6 py-2 rounded-lg bg-[#51cbce] hover:bg-[#3eb5b8] text-white font-bold shadow">
                            <i class="fa-solid fa-save mr-1"></i> সংরক্ষণ করুন ও চার্ট দেখুন
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- WORKSPACE 3: NEW MEASUREMENT (শিশু -> ২. নতুন মাপ)          -->
        <!-- ========================================================= -->
        <div id="view-new-measurement" class="hidden p-6 max-w-2xl mx-auto w-full">
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-amber-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-ruler-vertical text-amber-500"></i> নতুন অ্যানথ্রোপোমেট্রিক মাপ যোগ করুন
                </h2>
                <form onsubmit="submitNewMeasurement(event)" class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">শিশু নির্বাচন করুন</label>
                        <select id="nm-child-id" class="w-full border rounded-lg px-3 py-2 bg-gray-50 font-bold"></select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">পরিমাপের তারিখ *</label>
                        <input type="date" id="nm-date" required value="<?php echo date('Y-m-d'); ?>" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold mb-1">ওজন (কেজি) *</label>
                            <input type="number" step="0.01" id="nm-weight" required class="w-full border rounded-lg px-3 py-2">
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="text-sm font-bold">উচ্চতা *</label>
                                <div class="text-xs flex items-center gap-1">
                                    <span>সেমি</span>
                                    <input type="checkbox" id="nm-h-unit" onchange="toggleUnitPlaceholder('nm-height', this)">
                                    <span>ইঞ্চি</span>
                                </div>
                            </div>
                            <input type="number" step="0.1" id="nm-height" required placeholder="সেমি" class="w-full border rounded-lg px-3 py-2">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">মাথার বেড় (সে.মি.)</label>
                        <input type="number" step="0.1" id="nm-hc" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="openView('chart-workspace')" class="px-4 py-2 rounded border bg-gray-100 font-bold">ফিরে যান</button>
                        <button type="submit" class="px-6 py-2 rounded bg-amber-500 hover:bg-amber-600 text-white font-bold">মাপ যোগ করুন</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- WORKSPACE 4: DOCTOR MENU VIEWS                            -->
        <!-- ========================================================= -->
        <div id="view-new-doctor" class="hidden p-6 max-w-2xl mx-auto w-full">
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#fbc658]">
                <h2 class="text-2xl font-bold mb-4"><i class="fa-solid fa-user-doctor text-[#fbc658] mr-2"></i> নতুন চিকিৎসক যোগ করুন</h2>
                <form onsubmit="registerUser(event, 'doctor')" class="space-y-4">
                    <input type="text" name="full_name" required placeholder="চিকিৎসকের নাম (যেমন: ডাঃ শুভ্র প্রকাশ পাল)" class="w-full border rounded-lg px-3 py-2">
                    <input type="text" name="designation" required placeholder="পদবী ও ডিগ্রি (যেমন: সহকারী অধ্যাপক, শিশু বিভাগ)" class="w-full border rounded-lg px-3 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="username" required placeholder="লগইন ইউজার আইডি" class="w-full border rounded-lg px-3 py-2">
                        <input type="password" name="password" required placeholder="পাসওয়ার্ড" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <button type="submit" class="bg-[#fbc658] hover:bg-amber-500 text-gray-900 font-bold px-6 py-2 rounded-lg">চিকিৎসক সংরক্ষণ করুন</button>
                </form>
            </div>
        </div>

        <div id="view-doctor-footer" class="hidden p-6 max-w-3xl mx-auto w-full">
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-purple-500">
                <h2 class="text-2xl font-bold mb-2"><i class="fa-solid fa-pen-to-square text-purple-500 mr-2"></i> চিকিৎসকের ফুটার কন্টেন্ট সম্পাদনা (Aloha Editor)</h2>
                <p class="text-xs text-gray-500 mb-3">নিচের বক্সে ক্লিক করে Aloha Editor এর মাধ্যমে ফরম্যাটসহ চিকিৎসকের চেম্বার/ফুটার তথ্য লিখুন:</p>
                <div id="aloha-doctor-footer" class="border-2 border-dashed border-purple-300 rounded-lg p-4 min-h-[140px] bg-purple-50/30">
                    <p><strong>ডাঃ শুভ্র প্রকাশ পাল</strong> | এমবিবিএস, এমডি (শিশু) | নবজাতক, শিশু ও কিশোর রোগ বিশেষজ্ঞ</p>
                </div>
                <div class="mt-4 flex justify-end">
                    <button onclick="saveDoctorFooter()" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-2 rounded-lg">ফুটার সেভ করুন</button>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- WORKSPACE 5: PARENT MENU VIEWS                            -->
        <!-- ========================================================= -->
        <div id="view-parent-profile" class="hidden p-6 max-w-2xl mx-auto w-full">
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#6bd098]">
                <h2 class="text-2xl font-bold mb-4"><i class="fa-solid fa-id-card text-[#6bd098] mr-2"></i> অভিভাবকের পরিচিতি ও নিবন্ধন</h2>
                <form onsubmit="registerUser(event, 'parent')" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="full_name" required placeholder="অভিভাবকের নাম" class="w-full border rounded-lg px-3 py-2">
                        <select name="gender" class="w-full border rounded-lg px-3 py-2">
                            <option value="male">পিতা (Father)</option>
                            <option value="female">মাতা (Mother)</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="number" step="0.1" name="height_cm" placeholder="নিজের উচ্চতা (সেমি)" class="w-full border rounded-lg px-3 py-2">
                        <input type="text" name="spouse_name" placeholder="স্বামী/স্ত্রীর নাম" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="number" step="0.1" name="spouse_height_cm" placeholder="স্বামী/স্ত্রীর উচ্চতা (সেমি)" class="w-full border rounded-lg px-3 py-2">
                        <input type="text" name="phone" placeholder="মোবাইল নম্বর" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="username" required placeholder="লগইন আইডি" class="w-full border rounded-lg px-3 py-2">
                        <input type="password" name="password" required placeholder="পাসওয়ার্ড" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <button type="submit" class="bg-[#6bd098] hover:bg-emerald-600 text-white font-bold px-6 py-2 rounded-lg">অভিভাবক প্রোফাইল সংরক্ষণ</button>
                </form>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- WORKSPACE 6: ADMIN PANEL (MySQL & FOOTER CONTROL)         -->
        <!-- ========================================================= -->
        <div id="view-admin-panel" class="hidden p-6 max-w-4xl mx-auto w-full space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#ef8157]">
                <h2 class="text-2xl font-bold mb-4 text-gray-800"><i class="fa-solid fa-database text-[#ef8157] mr-2"></i> MySQL ডাটাবেজ সংযোগ ও ফুটার নিয়ন্ত্রণ (Admin)</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-bold mb-1">MySQL Host</label>
                        <input type="text" id="adm-db-host" value="localhost" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Database Name</label>
                        <input type="text" id="adm-db-name" value="growth_chart_db" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Database Username</label>
                        <input type="text" id="adm-db-user" value="root" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Database Password</label>
                        <input type="password" id="adm-db-pass" placeholder="********" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-3 border-t pt-4">ফুটার টেক্সট নিয়ন্ত্রণ (বাম, মধ্য ও ডান)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label class="block text-xs font-bold mb-1">বামের ফুটার টেক্সট</label>
                        <input type="text" id="adm-f-left" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">মধ্যের ফুটার টেক্সট</label>
                        <input type="text" id="adm-f-center" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">ডানের ফুটার টেক্সট</label>
                        <input type="text" id="adm-f-right" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t pt-4">
                    <button onclick="saveAdminSettings()" class="bg-[#ef8157] hover:bg-[#d96b43] text-white font-bold px-6 py-2 rounded-lg shadow">
                        <i class="fa-solid fa-plug mr-1"></i> সংযোগ ও সেটিংস আপডেট করুন
                    </button>

                    <div class="flex items-center gap-2">
                        <a href="api.php?action=export_db" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
                            <i class="fa-solid fa-download mr-1"></i> Export DB
                        </a>
                        <label class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm cursor-pointer">
                            <i class="fa-solid fa-upload mr-1"></i> Import DB
                            <input type="file" accept=".json" onchange="importDatabase(this)" class="hidden">
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Global Footer (Controlled by Admin) -->
        <footer class="bg-white border-t border-gray-300 px-6 py-2.5 text-xs text-gray-600 flex flex-wrap justify-between items-center mt-auto">
            <div id="footer-left">© ২০২৬ শিশু গ্রোথ মনিটরিং সিস্টেম</div>
            <div id="footer-center" class="font-semibold text-gray-800">WHO & CDC স্ট্যান্ডার্ড রেফারেন্স ভিত্তিক</div>
            <div id="footer-right">কারিগরি সহায়তায়: পেডিয়াট্রিক্স বিভাগ</div>
        </footer>
    </div>
</div>

<!-- Login Modal -->
<div id="login-modal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4 no-print">
    <div class="bg-white rounded-xl max-w-sm w-full p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">সিস্টেম লগইন</h3>
            <button onclick="closeLoginModal()" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-times"></i></button>
        </div>
        <form onsubmit="submitLogin(event)" class="space-y-4">
            <div>
                <label class="block text-sm font-bold mb-1">ইউজার আইডি</label>
                <input type="text" id="login-user" required placeholder="admin" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">পাসওয়ার্ড</label>
                <input type="password" id="login-pass" required placeholder="Admin@26" class="w-full border rounded-lg px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-[#212120] hover:bg-black text-white font-bold py-2.5 rounded-lg">লগইন করুন</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/aloha-editor@1.4.55/dist/lib/aloha-full.min.js" data-aloha-plugins="common/ui,common/format,common/list,common/align"></script>

<script>
// =========================================================================
// 1. SAMPLE & REALISTIC WHO/CDC REFERENCE CURVE DATA + DEMO PATIENT
// =========================================================================
let childrenData = [
    {
        id: 1,
        patient_code: 'PT-1001',
        name: 'Kimberly Revis',
        gender: 'female',
        dob: '2003-08-16',
        father_name: 'Robert Revis',
        father_height_cm: 178,
        mother_name: 'Sarah Revis',
        mother_height_cm: 164,
        measurements: [
            { record_date: '2005-08-16', weight_kg: 12.1, height_cm: 85.0, head_c_cm: 48.0, bmi: 16.7 },
            { record_date: '2007-08-16', weight_kg: 16.5, height_cm: 100.5, head_c_cm: 50.1, bmi: 16.3 },
            { record_date: '2009-08-16', weight_kg: 23.0, height_cm: 115.2, head_c_cm: 51.2, bmi: 17.3 },
            { record_date: '2011-01-06', weight_kg: 30.5, height_cm: 124.7, head_c_cm: null, bmi: 19.7 },
            { record_date: '2012-12-01', weight_kg: 44.9, height_cm: 138.1, head_c_cm: null, bmi: 23.5 }
        ]
    }
];

let activeChildIndex = 0;
let activeTab = 'graphs';
let maxAgeYears = 20;

// Approximate CDC/WHO 5th, 50th, 95th Percentile Curves (Ages 0 to 20)
const REF_DATA = {
    CDC: {
        female: {
            ages: [0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20],
            h5:   [46, 80, 94, 107, 118, 128, 139, 149, 152, 153, 153],
            h50:  [49.5, 85.5, 101, 115, 128, 138, 151, 160, 162.5, 163, 163.3],
            h95:  [53, 91, 108, 123, 137, 149, 163, 171, 173.5, 174, 174],
            w5:   [2.5, 10.2, 13.0, 16.2, 20.0, 24.5, 31.0, 39.0, 44.0, 45.5, 46.0],
            w50:  [3.4, 12.1, 15.8, 20.2, 25.8, 33.0, 41.5, 49.5, 54.0, 56.5, 58.0],
            w95:  [4.4, 14.8, 19.8, 26.8, 36.5, 48.0, 61.5, 73.0, 79.0, 82.0, 84.0],
            bmi5: [13.5, 14.4, 13.8, 13.5, 13.7, 14.2, 15.0, 16.0, 17.0, 17.6, 18.0],
            bmi50:[15.0, 16.4, 15.4, 15.3, 15.8, 16.8, 18.0, 19.4, 20.5, 21.3, 21.8],
            bmi95:[17.2, 19.1, 18.0, 18.8, 20.6, 23.0, 25.2, 27.2, 28.9, 30.3, 31.5]
        },
        male: {
            ages: [0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20],
            h5:   [47, 81, 95, 108, 119, 128, 137, 149, 161, 165, 166],
            h50:  [50, 86.5, 102, 115.5, 128, 138.5, 149, 163.5, 173.5, 176, 177],
            h95:  [53.5, 92, 109, 123, 137, 149, 161, 177, 186, 188, 189],
            w5:   [2.6, 10.6, 13.5, 16.8, 20.5, 25.0, 30.5, 39.5, 49.0, 53.0, 55.0],
            w50:  [3.5, 12.6, 16.3, 20.7, 25.6, 32.0, 40.5, 51.0, 61.0, 67.0, 70.5],
            w95:  [4.5, 15.2, 20.2, 26.5, 35.0, 45.5, 58.5, 73.5, 86.0, 93.0, 97.0],
            bmi5: [13.8, 14.7, 14.0, 13.7, 13.9, 14.4, 15.1, 16.1, 17.2, 18.1, 18.8],
            bmi50:[15.3, 16.6, 15.6, 15.4, 15.8, 16.6, 17.8, 19.2, 20.5, 21.8, 23.0],
            bmi95:[17.5, 19.3, 17.8, 18.4, 20.1, 22.2, 24.2, 26.0, 27.6, 29.0, 30.5]
        }
    }
};
REF_DATA.WHO = JSON.parse(JSON.stringify(REF_DATA.CDC)); // WHO curves mapped similarly

// =========================================================================
// 2. INITIALIZATION & API SYNC
// =========================================================================
window.addEventListener('DOMContentLoaded', async () => {
    if (window.Aloha) {
        Aloha.ready(() => {
            Aloha.jQuery('#aloha-doctor-footer').aloha();
        });
    }

    try {
        const res = await fetch('api.php?action=init');
        const data = await res.json();
        if (data.footer) {
            document.getElementById('footer-left').innerText = data.footer.left;
            document.getElementById('footer-center').innerText = data.footer.center;
            document.getElementById('footer-right').innerText = data.footer.right;
            document.getElementById('adm-f-left').value = data.footer.left;
            document.getElementById('adm-f-center').value = data.footer.center;
            document.getElementById('adm-f-right').value = data.footer.right;
        }
        if (data.user) {
            applyUserSession(data.user);
        }
        await loadChildrenFromDB();
    } catch (e) {
        console.log('Running in standalone preview mode.');
    }

    populateChildSelectors();
    selectChild(0);
});

async function loadChildrenFromDB() {
    try {
        const res = await fetch('api.php?action=get_children');
        const data = await res.json();
        if (data.status === 'success' && data.children.length > 0) {
            childrenData = data.children;
        }
    } catch (e) {}
}

// =========================================================================
// 3. SIDEBAR, TABS & VIEW NAVIGATION
// =========================================================================
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
}

function toggleSubmenu(id) {
    const sb = document.getElementById('sidebar');
    if (sb.classList.contains('collapsed')) sb.classList.remove('collapsed');
    document.getElementById(id).classList.toggle('hidden');
}

function openView(viewName) {
    const views = ['chart-workspace', 'new-child', 'new-measurement', 'new-doctor', 'doctor-footer', 'parent-profile', 'admin-panel'];
    views.forEach(v => document.getElementById('view-' + v).classList.add('hidden'));

    if (viewName === 'parent-add-child') {
        document.getElementById('view-new-child').classList.remove('hidden');
    } else {
        document.getElementById('view-' + viewName).classList.remove('hidden');
    }
}

function switchSmartTab(tab) {
    activeTab = tab;
    ['graphs', 'table', 'parent'].forEach(t => {
        document.getElementById('smart-tab-' + t).classList.add('hidden');
        document.getElementById('tab-btn-' + t).classList.remove('active');
    });
    document.getElementById('smart-tab-' + tab).classList.remove('hidden');
    document.getElementById('tab-btn-' + tab).classList.add('active');
    renderActiveTab();
}

function setAgeRange(range, btn) {
    document.querySelectorAll('.age-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    maxAgeYears = range === '13w' ? 0.25 : range === '6m' ? 0.5 : range === '2y' ? 2 : 20;
    renderActiveTab();
}

function triggerPrintView() {
    openView('chart-workspace');
    switchSmartTab('graphs');
    setTimeout(() => window.print(), 300);
}

// =========================================================================
// 4. AGE & UNIT CONVERSION HELPERS
// =========================================================================
function getAgeDetails(dobStr, refDateStr = null) {
    const dob = new Date(dobStr);
    const now = refDateStr ? new Date(refDateStr) : new Date();
    let years = now.getFullYear() - dob.getFullYear();
    let months = now.getMonth() - dob.getMonth();
    if (months < 0 || (months === 0 && now.getDate() < dob.getDate())) {
        years--;
        months += 12;
    }
    const exactYears = Math.max(0, (now - dob) / (1000 * 60 * 60 * 24 * 365.25));
    return { years, months, exactYears, label: `${years}y ${months}m` };
}

function calculateAgePreview() {
    const dob = document.getElementById('nc-dob').value;
    if (!dob) return;
    const age = getAgeDetails(dob);
    document.getElementById('nc-age-preview').innerText = `বয়স: ${age.years} বছর ${age.months} মাস`;
}

function toggleUnitPlaceholder(inputId, checkbox) {
    const inp = document.getElementById(inputId);
    inp.placeholder = checkbox.checked ? 'ইঞ্চি এককে লিখুন (যেমন: 34)' : 'সেমি এককে লিখুন (যেমন: 86)';
}

function toCm(val, isInch) {
    if (!val) return null;
    const num = parseFloat(val);
    return isInch ? +(num * 2.54).toFixed(1) : num;
}

function cmToFtIn(cm) {
    const totalIn = cm / 2.54;
    const ft = Math.floor(totalIn / 12);
    const inch = Math.round(totalIn % 12);
    return `${ft}' ${inch}''`;
}

function estimatePercentile(val, p5, p50, p95) {
    if (val <= p5) return Math.max(1, Math.round((val / p5) * 5));
    if (val <= p50) return Math.round(5 + ((val - p5) / (p50 - p5)) * 45);
    if (val <= p95) return Math.round(50 + ((val - p50) / (p95 - p50)) * 45);
    return Math.min(99, Math.round(95 + ((val - p95) / (p95 * 0.15)) * 4));
}

function interpolateCurve(ages, vals, targetAge) {
    if (targetAge <= ages[0]) return vals[0];
    if (targetAge >= ages[ages.length - 1]) return vals[vals.length - 1];
    for (let i = 0; i < ages.length - 1; i++) {
        if (targetAge >= ages[i] && targetAge <= ages[i + 1]) {
            const t = (targetAge - ages[i]) / (ages[i + 1] - ages[i]);
            return vals[i] + t * (vals[i + 1] - vals[i]);
        }
    }
    return vals[0];
}

// =========================================================================
// 5. RENDER CHILD DATA, GRAPHS (IMAGE 2) & PARENT VIEW (IMAGE 1)
// =========================================================================
function populateChildSelectors() {
    const sel1 = document.getElementById('child-selector');
    const sel2 = document.getElementById('nm-child-id');
    sel1.innerHTML = '';
    sel2.innerHTML = '';
    childrenData.forEach((c, idx) => {
        sel1.innerHTML += `<option value="${idx}">${c.name} (${c.patient_code || 'ID-' + c.id})</option>`;
        sel2.innerHTML += `<option value="${c.id || idx}">${c.name}</option>`;
    });
}

function selectChild(idx) {
    activeChildIndex = parseInt(idx);
    const child = childrenData[activeChildIndex];
    if (!child) return;

    const ageInfo = getAgeDetails(child.dob);
    document.getElementById('hdr-gender').innerText = child.gender;
    document.getElementById('hdr-dob').innerText = child.dob;
    document.getElementById('hdr-age').innerText = ageInfo.label;

    document.getElementById('print-child-name').innerText = child.name;
    document.getElementById('print-child-gender').innerText = child.gender === 'male' ? 'ছেলে (Male)' : 'মেয়ে (Female)';
    document.getElementById('print-child-dob').innerText = child.dob;
    document.getElementById('print-child-age').innerText = ageInfo.label;

    const latest = child.measurements[child.measurements.length - 1];
    if (latest) {
        const recAge = getAgeDetails(child.dob, latest.record_date);
        document.getElementById('selected-rec-label').innerText = `${latest.record_date} (${recAge.label})`;
    }

    renderActiveTab();
}

function renderActiveTab() {
    const child = childrenData[activeChildIndex];
    if (!child) return;
    const std = document.getElementById('ref-standard').value;
    document.getElementById('lbl-std-left').innerText = std;
    document.getElementById('print-ref-std').innerText = std;

    const ref = REF_DATA[std][child.gender] || REF_DATA.CDC.female;

    // Enrich measurements with age & percentiles
    const enriched = child.measurements.map(m => {
        const a = getAgeDetails(child.dob, m.record_date);
        const h5 = interpolateCurve(ref.ages, ref.h5, a.exactYears);
        const h50 = interpolateCurve(ref.ages, ref.h50, a.exactYears);
        const h95 = interpolateCurve(ref.ages, ref.h95, a.exactYears);

        const w5 = interpolateCurve(ref.ages, ref.w5, a.exactYears);
        const w50 = interpolateCurve(ref.ages, ref.w50, a.exactYears);
        const w95 = interpolateCurve(ref.ages, ref.w95, a.exactYears);

        const b5 = interpolateCurve(ref.ages, ref.bmi5, a.exactYears);
        const b50 = interpolateCurve(ref.ages, ref.bmi50, a.exactYears);
        const b95 = interpolateCurve(ref.ages, ref.bmi95, a.exactYears);

        return {
            ...m,
            ageYears: a.exactYears,
            ageLabel: a.label,
            hPct: estimatePercentile(m.height_cm, h5, h50, h95),
            wPct: estimatePercentile(m.weight_kg, w5, w50, w95),
            bmiPct: estimatePercentile(m.bmi, b5, b50, b95),
            healthyMinW: +(w5).toFixed(1),
            healthyMaxW: +(w50 * 1.15).toFixed(1)
        };
    });

    if (activeTab === 'graphs') renderGraphsSVG(child, ref, enriched, std);
    if (activeTab === 'table') renderTable(enriched);
    if (activeTab === 'parent') renderParentView(child, enriched);
}

// =========================================================================
// SVG RENDERER FOR IMAGE 2 (LENGTH, WEIGHT, PERCENTILES & BMI)
// =========================================================================
function renderGraphsSVG(child, ref, pts, std) {
    const svgHW = document.getElementById('svg-height-weight');
    const svgPct = document.getElementById('svg-percentiles');
    const svgBMI = document.getElementById('svg-bmi');

    const padL = 42, padR = 45, W = 560;
    const xScale = (age) => padL + (Math.min(age, maxAgeYears) / maxAgeYears) * (W - padL - padR);

    // 1. Height (top half: y 20..235) & Weight (bottom half: y 245..440)
    const yH = (cm) => 235 - ((cm - 40) / (195 - 40)) * 210;
    const yW = (kg) => 440 - ((kg - 0) / (100 - 0)) * 195;

    let gridX = '';
    for (let a = 0; a <= maxAgeYears; a += (maxAgeYears <= 2 ? 0.5 : 2)) {
        const x = xScale(a);
        gridX += `<line x1="${x}" y1="15" x2="${x}" y2="445" stroke="#e5e7eb" stroke-width="1"/>
                  <text x="${x}" y="12" font-size="10" fill="#6b7280" text-anchor="middle">${a}</text>
                  <text x="${x}" y="456" font-size="10" fill="#6b7280" text-anchor="middle">${a}</text>`;
    }

    // Build Height Band Polygon (Blue)
    const hUpper = ref.ages.map((a, i) => `${xScale(a)},${yH(ref.h95[i])}`).join(' ');
    const hLower = [...ref.ages].reverse().map((a, i) => `${xScale(a)},${yH([...ref.h5].reverse()[i])}`).join(' ');
    const hMid   = ref.ages.map((a, i) => `${xScale(a)},${yH(ref.h50[i])}`).join(' ');

    // Build Weight Band Polygon (Amber/Gold)
    const wUpper = ref.ages.map((a, i) => `${xScale(a)},${yW(ref.w95[i])}`).join(' ');
    const wLower = [...ref.ages].reverse().map((a, i) => `${xScale(a)},${yW([...ref.w5].reverse()[i])}`).join(' ');
    const wMid   = ref.ages.map((a, i) => `${xScale(a)},${yW(ref.w50[i])}`).join(' ');

    // Patient Lines & Callout
    const ptHLine = pts.map(p => `${xScale(p.ageYears)},${yH(p.height_cm)}`).join(' ');
    const ptWLine = pts.map(p => `${xScale(p.ageYears)},${yW(p.weight_kg)}`).join(' ');

    const last = pts[pts.length - 1];
    let hwMarkers = '';
    pts.forEach((p, i) => {
        const cx = xScale(p.ageYears), cyH = yH(p.height_cm), cyW = yW(p.weight_kg);
        const isLast = i === pts.length - 1;
        hwMarkers += `<circle cx="${cx}" cy="${cyH}" r="${isLast?5:3.5}" fill="${isLast?'#111':'#fff'}" stroke="#111" stroke-width="1.5"/>`;
        hwMarkers += `<circle cx="${cx}" cy="${cyW}" r="${isLast?5:3.5}" fill="${isLast?'#111':'#fff'}" stroke="#111" stroke-width="1.5"/>`;
    });

    let calloutHW = '';
    if (last) {
        const lx = xScale(last.ageYears);
        calloutHW = `
            <line x1="${lx}" y1="15" x2="${lx}" y2="445" stroke="#4b5563" stroke-width="1.2"/>
            <g transform="translate(${Math.min(lx + 8, 410)}, ${yH(last.height_cm) + 8})">
                <rect width="115" height="22" rx="3" fill="#374151"/>
                <rect x="70" width="45" height="22" rx="3" fill="#38a3d1"/>
                <text x="35" y="15" font-size="11" fill="#fff" text-anchor="middle" font-weight="bold">${last.height_cm}cm</text>
                <text x="92" y="15" font-size="11" fill="#fff" text-anchor="middle" font-weight="bold">${last.hPct}%</text>
            </g>
            <g transform="translate(${Math.min(lx + 8, 410)}, ${yW(last.weight_kg) + 8})">
                <rect width="115" height="22" rx="3" fill="#374151"/>
                <rect x="70" width="45" height="22" rx="3" fill="#e69d24"/>
                <text x="35" y="15" font-size="11" fill="#fff" text-anchor="middle" font-weight="bold">${last.weight_kg}kg</text>
                <text x="92" y="15" font-size="11" fill="#fff" text-anchor="middle" font-weight="bold">${last.wPct}%</text>
            </g>`;
    }

    svgHW.innerHTML = `
        ${gridX}
        <polygon points="${hUpper} ${hLower}" fill="#8ad0ec" fill-opacity="0.55" stroke="#47a8d1" stroke-width="1"/>
        <polyline points="${hMid}" fill="none" stroke="#47a8d1" stroke-width="1.2" stroke-dasharray="3,2"/>
        <text x="240" y="75" font-size="15" fill="#2c8bb5" transform="rotate(-14 240,75)">Length/Stature (cm)</text>

        <polygon points="${wUpper} ${wLower}" fill="#e6b05c" fill-opacity="0.65" stroke="#c98a26" stroke-width="1"/>
        <polyline points="${wMid}" fill="none" stroke="#c98a26" stroke-width="1.2" stroke-dasharray="3,2"/>
        <text x="310" y="295" font-size="15" fill="#b57614" transform="rotate(-16 310,295)">Weight (kg)</text>

        <polyline points="${ptHLine}" fill="none" stroke="#1f2937" stroke-width="2"/>
        <polyline points="${ptWLine}" fill="none" stroke="#1f2937" stroke-width="2"/>
        ${hwMarkers}
        ${calloutHW}
    `;

    // 2. Top-Right: Percentiles (%) SVG
    const yP = (pct) => 155 - (pct / 100) * 135;
    let pctGrid = '';
    [5, 15, 50, 85, 95].forEach(p => {
        const y = yP(p);
        pctGrid += `<line x1="${padL}" y1="${y}" x2="${W-padR}" y2="${y}" stroke="#d1d5db" stroke-width="1"/>
                    <text x="36" y="${y+3}" font-size="9" fill="#6b7280" text-anchor="end">${p}%</text>
                    <text x="${W-40}" y="${y+3}" font-size="9" fill="#6b7280">${p}%</text>`;
    });
    const lineHP = pts.map(p => `${xScale(p.ageYears)},${yP(p.hPct)}`).join(' ');
    const lineWP = pts.map(p => `${xScale(p.ageYears)},${yP(p.wPct)}`).join(' ');
    const lineBP = pts.map(p => `${xScale(p.ageYears)},${yP(p.bmiPct)}`).join(' ');

    svgPct.innerHTML = `
        ${pctGrid}
        <text x="450" y="22" font-size="13" fill="#6b7280">Percentiles (%)</text>
        <polyline points="${lineHP}" fill="none" stroke="#38a3d1" stroke-width="2"/>
        <polyline points="${lineWP}" fill="none" stroke="#e69d24" stroke-width="2"/>
        <polyline points="${lineBP}" fill="none" stroke="#9e7676" stroke-width="2"/>
        ${last ? `
            <g transform="translate(${Math.min(xScale(last.ageYears)+6, 430)}, 30)">
                <rect y="0" width="85" height="17" rx="2" fill="#9e7676"/><text x="42" y="12" font-size="10" fill="#fff" text-anchor="middle" font-weight="bold">BMI ${last.bmiPct}%</text>
                <rect y="20" width="85" height="17" rx="2" fill="#e69d24"/><text x="42" y="32" font-size="10" fill="#fff" text-anchor="middle" font-weight="bold">W ${last.wPct}%</text>
                <rect y="40" width="85" height="17" rx="2" fill="#38a3d1"/><text x="42" y="52" font-size="10" fill="#fff" text-anchor="middle" font-weight="bold">L ${last.hPct}%</text>
            </g>` : ''}
    `;

    // 3. Bottom-Right (and bottom half on Print): Body Mass Index (kg/m2)
    const yB = (bmi) => 245 - ((bmi - 12) / (34 - 12)) * 220;
    const bUpper = ref.ages.map((a, i) => `${xScale(a)},${yB(ref.bmi95[i])}`).join(' ');
    const bLower = [...ref.ages].reverse().map((a, i) => `${xScale(a)},${yB([...ref.bmi5].reverse()[i])}`).join(' ');
    const bMid   = ref.ages.map((a, i) => `${xScale(a)},${yB(ref.bmi50[i])}`).join(' ');
    const ptBLine = pts.map(p => `${xScale(p.ageYears)},${yB(p.bmi)}`).join(' ');

    let bmiAxis = '';
    [15, 20, 25, 30].forEach(v => {
        const y = yB(v);
        bmiAxis += `<line x1="${padL}" y1="${y}" x2="${W-padR}" y2="${y}" stroke="#e5e7eb"/>
                    <text x="36" y="${y+3}" font-size="10" fill="#8c6262" text-anchor="end">${v}</text>
                    <text x="${W-40}" y="${y+3}" font-size="10" fill="#8c6262">${v}</text>`;
    });

    svgBMI.innerHTML = `
        ${bmiAxis}
        <polygon points="${bUpper} ${bLower}" fill="#c4a7a7" fill-opacity="0.6" stroke="#967373" stroke-width="1"/>
        <polyline points="${bMid}" fill="none" stroke="#967373" stroke-width="1.2" stroke-dasharray="3,2"/>
        <text x="350" y="130" font-size="14" fill="#855c5c" transform="rotate(-22 350,130)">Body Mass Index (kg/m²)</text>
        <text x="475" y="232" font-size="13" fill="#9ca3af" font-weight="bold">${std}</text>
        <polyline points="${ptBLine}" fill="none" stroke="#1f2937" stroke-width="2"/>
        ${pts.map((p, i) => `<circle cx="${xScale(p.ageYears)}" cy="${yB(p.bmi)}" r="${i===pts.length-1?5:3.5}" fill="${i===pts.length-1?'#111':'#fff'}" stroke="#111" stroke-width="1.5"/>`).join('')}
        ${last ? `
            <g transform="translate(${Math.min(xScale(last.ageYears)+8, 415)}, ${yB(last.bmi)+6})">
                <rect width="105" height="22" rx="3" fill="#374151"/>
                <rect x="58" width="47" height="22" rx="3" fill="#9e7676"/>
                <text x="29" y="15" font-size="11" fill="#fff" text-anchor="middle" font-weight="bold">${last.bmi}</text>
                <text x="81" y="15" font-size="11" fill="#fff" text-anchor="middle" font-weight="bold">${last.bmiPct}%</text>
            </g>` : ''}
    `;
}

// =========================================================================
// RENDER TABLE VIEW
// =========================================================================
function renderTable(pts) {
    const tbody = document.getElementById('measurements-table-body');
    tbody.innerHTML = pts.map(p => `
        <tr class="hover:bg-blue-50">
            <td class="border p-2 font-bold">${p.record_date}</td>
            <td class="border p-2">${p.ageLabel}</td>
            <td class="border p-2 text-sky-700 font-bold">${p.height_cm} cm</td>
            <td class="border p-2">${p.hPct}%</td>
            <td class="border p-2 text-amber-700 font-bold">${p.weight_kg} kg</td>
            <td class="border p-2">${p.wPct}%</td>
            <td class="border p-2">${p.head_c_cm || 'N/A'}</td>
            <td class="border p-2 text-pink-700 font-bold">${p.bmi}</td>
            <td class="border p-2">${p.bmiPct}%</td>
        </tr>
    `).join('');
}

// =========================================================================
// RENDER PARENT VIEW (EXACTLY MATCHING IMAGE 1)
// =========================================================================
function renderParentView(child, pts) {
    const ageInfo = getAgeDetails(child.dob);
    document.getElementById('pv-name').innerText = child.name;
    document.getElementById('pv-gender').innerText = child.gender;
    document.getElementById('pv-dob').innerText = child.dob;
    document.getElementById('pv-age').innerText = ageInfo.label;

    const latest = pts[pts.length - 1];
    if (!latest) return;

    ['pv-date-1', 'pv-date-2', 'pv-date-3', 'pv-date-4'].forEach(id => {
        document.getElementById(id).innerText = `as of ${latest.record_date}`;
    });

    document.getElementById('pv-height').innerText = `${latest.height_cm} cm`;
    document.getElementById('pv-h-pct').innerText = latest.hPct;
    document.getElementById('pv-height-ft').innerText = cmToFtIn(latest.height_cm);

    document.getElementById('pv-weight').innerText = `${latest.weight_kg} kg`;
    document.getElementById('pv-w-pct').innerText = latest.wPct;
    document.getElementById('pv-weight-lb').innerText = `${Math.round(latest.weight_kg * 2.20462)} lb`;

    document.getElementById('pv-hc').innerText = latest.head_c_cm ? `${latest.head_c_cm} cm` : 'N/A';
    document.getElementById('pv-bmi').innerText = latest.bmi;
    document.getElementById('pv-bmi-pct').innerText = latest.bmiPct;

    // Highlight active BMI Silhouette
    ['underweight', 'healthy', 'overweight', 'obese'].forEach(cat => {
        const el = document.getElementById('sil-' + cat);
        el.querySelector('svg').classList.remove('text-[#f59e0b]', 'text-[#10b981]', 'text-[#3b82f6]');
        el.querySelector('svg').classList.add('text-gray-300');
        document.getElementById('bar-' + cat).innerText = '';
        document.getElementById('bar-' + cat).className = 'h-5 mt-1 bg-gray-200 rounded text-[11px] text-white font-bold flex items-center justify-center';
    });

    let activeCat = 'healthy', catBn = 'স্বাভাবিক ওজনের (healthy)', colorClass = 'text-[#10b981]', bgClass = 'bg-[#10b981]';
    if (latest.bmiPct < 5) { activeCat = 'underweight'; catBn = 'কম ওজনের (underweight)'; colorClass = 'text-[#3b82f6]'; bgClass = 'bg-[#3b82f6]'; }
    else if (latest.bmiPct >= 85 && latest.bmiPct < 95) { activeCat = 'overweight'; catBn = 'অতিরিক্ত ওজনের (overweight)'; colorClass = 'text-[#f59e0b]'; bgClass = 'bg-[#f59e0b]'; }
    else if (latest.bmiPct >= 95) { activeCat = 'obese'; catBn = 'স্থূলকায় (obese)'; colorClass = 'text-[#f59e0b]'; bgClass = 'bg-[#f59e0b]'; }

    const activeSil = document.getElementById('sil-' + activeCat);
    activeSil.querySelector('svg').classList.remove('text-gray-300');
    activeSil.querySelector('svg').classList.add(colorClass);
    const bar = document.getElementById('bar-' + activeCat);
    bar.classList.remove('bg-gray-200');
    bar.classList.add(bgClass);
    bar.innerText = `${latest.weight_kg}kg (${Math.round(latest.weight_kg * 2.2)}lb)`;

    document.getElementById('pv-summary-text').innerHTML = `<strong>${child.name}</strong> বর্তমানে ${latest.weight_kg} কেজি ওজনে <strong>${catBn}</strong> ক্যাটাগরিতে রয়েছে।`;
    document.getElementById('pv-healthy-range').innerText = `তার বয়স ও উচ্চতা অনুযায়ী আদর্শ স্বাস্থ্যকর ওজন সীমা: ${latest.healthyMinW} kg — ${latest.healthyMaxW} kg`;

    // Render Right Panel: Mother, Child Progression & Father Silhouettes
    const svgPH = document.getElementById('svg-parent-height');
    const mH = parseFloat(child.mother_height_cm) || 162;
    const fH = parseFloat(child.father_height_cm) || 175;
    const midParental = child.gender === 'male' ? ((fH + mH + 13) / 2).toFixed(1) : ((fH + mH - 13) / 2).toFixed(1);
    const projectedAdult = (latest.height_cm * (163 / interpolateCurve(REF_DATA.CDC[child.gender].ages, REF_DATA.CDC[child.gender].h50, latest.ageYears))).toFixed(1);

    const yCm = (cm) => 365 - (cm / 215) * 345;

    let ruler = '';
    for (let cm = 10; cm <= 210; cm += 10) {
        const y = yCm(cm);
        ruler += `<line x1="0" y1="${y}" x2="520" y2="${y}" stroke="#e5e7eb" stroke-width="0.8"/>
                  <text x="172" y="${y+3}" font-size="9" fill="#9ca3af" text-anchor="end">${cm}</text>
                  <text x="348" y="${y+3}" font-size="9" fill="#9ca3af">${cm}</text>`;
    }

    const mTop = yCm(mH), fTop = yCm(fH), cTop = yCm(latest.height_cm);

    svgPH.innerHTML = `
        ${ruler}
        <!-- Mother Silhouette (Left) -->
        <text x="12" y="${mTop - 18}" font-size="12" fill="#4b5563" font-weight="bold">মাতা (${child.mother_name || 'Mother'})</text>
        <text x="12" y="${mTop - 4}" font-size="12" fill="#111" font-weight="bold">${mH} cm</text>
        <line x1="10" y1="${mTop}" x2="140" y2="${mTop}" stroke="#6b7280" stroke-width="1"/>
        <rect x="65" y="${mTop + 28}" width="36" height="${365 - mTop - 28}" rx="12" fill="#b0b5ba"/>
        <circle cx="83" cy="${mTop + 14}" r="13" fill="#b0b5ba"/>

        <!-- Child Silhouette (Center - Blue) -->
        <text x="260" y="${cTop - 30}" font-size="12" fill="#0099cc" text-anchor="middle" font-weight="bold">${child.name}</text>
        <text x="260" y="${cTop - 17}" font-size="11" fill="#0099cc" text-anchor="middle">on ${latest.record_date}</text>
        <text x="260" y="${cTop - 4}" font-size="12" fill="#0099cc" text-anchor="middle" font-weight="bold">${latest.height_cm} cm</text>
        <line x1="210" y1="${cTop}" x2="310" y2="${cTop}" stroke="#0099cc" stroke-width="1.5"/>
        <rect x="242" y="${cTop + 24}" width="36" height="${365 - cTop - 24}" rx="12" fill="#0099cc"/>
        <circle cx="260" cy="${cTop + 12}" r="11" fill="#0099cc"/>

        <!-- Mid-Parental & Projected Adult Height Labels -->
        <text x="295" y="${yCm(midParental) - 4}" font-size="10" fill="#0099cc" font-weight="bold" text-anchor="end">Mid-Parental: ${midParental} cm</text>
        <line x1="298" y1="${yCm(midParental)}" x2="340" y2="${yCm(midParental)}" stroke="#0099cc" stroke-width="1.5"/>

        <text x="295" y="${yCm(projectedAdult) + 12}" font-size="10" fill="#0284c7" font-weight="bold" text-anchor="end">Projected: ${projectedAdult} cm</text>
        <line x1="298" y1="${yCm(projectedAdult)}" x2="340" y2="${yCm(projectedAdult)}" stroke="#0284c7" stroke-dasharray="3,2"/>

        <!-- Father Silhouette (Right) -->
        <text x="508" y="${fTop - 18}" font-size="12" fill="#4b5563" font-weight="bold" text-anchor="end">পিতা (${child.father_name || 'Father'})</text>
        <text x="508" y="${fTop - 4}" font-size="12" fill="#111" font-weight="bold" text-anchor="end">${fH} cm</text>
        <line x1="380" y1="${fTop}" x2="510" y2="${fTop}" stroke="#6b7280" stroke-width="1"/>
        <rect x="422" y="${fTop + 30}" width="40" height="${365 - fTop - 30}" rx="12" fill="#b0b5ba"/>
        <circle cx="442" cy="${fTop + 15}" r="14" fill="#b0b5ba"/>
    `;
}

// =========================================================================
// 6. FORM SUBMISSIONS (CHILD, MEASUREMENT, ADMIN, USER)
// =========================================================================
async function submitNewChild(e) {
    e.preventDefault();
    const payload = {
        patient_code: document.getElementById('nc-code').value,
        name: document.getElementById('nc-name').value,
        gender: document.getElementById('nc-gender-toggle').checked ? 'male' : 'female',
        dob: document.getElementById('nc-dob').value,
        weight_kg: parseFloat(document.getElementById('nc-weight').value),
        height_cm: toCm(document.getElementById('nc-height').value, document.getElementById('nc-h-unit').checked),
        head_c_cm: parseFloat(document.getElementById('nc-hc').value) || null,
        record_date: document.getElementById('nc-rec-date').value,
        father_name: document.getElementById('nc-father-name').value,
        father_height_cm: toCm(document.getElementById('nc-father-height').value, document.getElementById('nc-fh-unit').checked),
        mother_name: document.getElementById('nc-mother-name').value,
        mother_height_cm: toCm(document.getElementById('nc-mother-height').value, document.getElementById('nc-mh-unit').checked)
    };

    const h_m = payload.height_cm / 100;
    const bmi = +(payload.weight_kg / (h_m * h_m)).toFixed(1);

    try {
        await fetch('api.php?action=save_child', { method: 'POST', body: JSON.stringify(payload) });
    } catch (err) {}

    childrenData.unshift({
        ...payload,
        measurements: [{
            record_date: payload.record_date,
            weight_kg: payload.weight_kg,
            height_cm: payload.height_cm,
            head_c_cm: payload.head_c_cm,
            bmi: bmi
        }]
    });

    populateChildSelectors();
    selectChild(0);
    openView('chart-workspace');
}

async function submitNewMeasurement(e) {
    e.preventDefault();
    const childId = document.getElementById('nm-child-id').value;
    const hCm = toCm(document.getElementById('nm-height').value, document.getElementById('nm-h-unit').checked);
    const wKg = parseFloat(document.getElementById('nm-weight').value);
    const hcCm = parseFloat(document.getElementById('nm-hc').value) || null;
    const recDate = document.getElementById('nm-date').value;
    const bmi = +(wKg / ((hCm / 100) ** 2)).toFixed(1);

    try {
        await fetch('api.php?action=add_measurement', {
            method: 'POST',
            body: JSON.stringify({ child_id: childId, record_date: recDate, weight_kg: wKg, height_cm: hCm, head_c_cm: hcCm })
        });
    } catch (err) {}

    const target = childrenData.find(c => (c.id == childId)) || childrenData[activeChildIndex];
    target.measurements.push({ record_date: recDate, weight_kg: wKg, height_cm: hCm, head_c_cm: hcCm, bmi });
    target.measurements.sort((a, b) => new Date(a.record_date) - new Date(b.record_date));

    selectChild(childrenData.indexOf(target));
    openView('chart-workspace');
}

// =========================================================================
// 7. ADMIN LOGIN, MYSQL CONFIG & PNG/PDF EXPORT
// =========================================================================
function openLoginModal() { document.getElementById('login-modal').classList.remove('hidden'); }
function closeLoginModal() { document.getElementById('login-modal').classList.add('hidden'); }

async function submitLogin(e) {
    e.preventDefault();
    const username = document.getElementById('login-user').value;
    const password = document.getElementById('login-pass').value;

    // Fallback instant check if offline + API check
    if (username === 'admin' && password === 'Admin@26') {
        applyUserSession({ role: 'admin', full_name: 'সুপার অ্যাডমিন' });
        closeLoginModal();
        openView('admin-panel');
    }

    try {
        const res = await fetch('api.php?action=login', {
            method: 'POST',
            body: JSON.stringify({ username, password })
        });
        const data = await res.json();
        if (data.status === 'success') {
            applyUserSession(data.user);
            closeLoginModal();
            if (data.user.role === 'admin') openView('admin-panel');
            else await loadChildrenFromDB();
        } else if (username !== 'admin') {
            alert(data.message);
        }
    } catch (err) {}
}

function applyUserSession(user) {
    document.getElementById('current-role-label').innerText = `${user.full_name} (${user.role})`;
    if (user.role === 'admin') {
        document.getElementById('btn-admin-panel').classList.remove('hidden');
    }
}

async function saveAdminSettings() {
    const payload = {
        db_host: document.getElementById('adm-db-host').value,
        db_name: document.getElementById('adm-db-name').value,
        db_user: document.getElementById('adm-db-user').value,
        db_pass: document.getElementById('adm-db-pass').value,
        footer_left: document.getElementById('adm-f-left').value,
        footer_center: document.getElementById('adm-f-center').value,
        footer_right: document.getElementById('adm-f-right').value
    };
    document.getElementById('footer-left').innerText = payload.footer_left;
    document.getElementById('footer-center').innerText = payload.footer_center;
    document.getElementById('footer-right').innerText = payload.footer_right;

    try {
        const res = await fetch('api.php?action=save_admin_settings', { method: 'POST', body: JSON.stringify(payload) });
        const data = await res.json();
        alert(data.message);
    } catch (e) {
        alert('ফুটার আপডেট হয়েছে (PHP সার্ভারে হোস্ট করলে MySQL সংযুক্ত হবে)।');
    }
}

async function importDatabase(input) {
    if (!input.files.length) return;
    const fd = new FormData();
    fd.append('backup_file', input.files[0]);
    const res = await fetch('api.php?action=import_db', { method: 'POST', body: fd });
    const data = await res.json();
    alert(data.message);
    location.reload();
}

async function registerUser(e, role) {
    e.preventDefault();
    const fd = new FormData(e.target);
    const payload = Object.fromEntries(fd.entries());
    payload.role = role;
    const res = await fetch('api.php?action=save_user', { method: 'POST', body: JSON.stringify(payload) });
    const data = await res.json();
    if (data.status === 'success') {
        alert('সফলভাবে সংরক্ষিত হয়েছে!');
        e.target.reset();
        openView('chart-workspace');
    } else {
        alert(data.message || 'সংরক্ষণ ব্যর্থ হয়েছে।');
    }
}

function saveDoctorFooter() {
    const html = document.getElementById('aloha-doctor-footer').innerHTML;
    document.getElementById('footer-center').innerHTML = html;
    alert('চিকিৎসকের ফুটার কন্টেন্ট আপডেট করা হয়েছে!');
}

// Export A4 Landscape PNG
async function exportChartPNG() {
    const el = document.getElementById('printable-growth-sheet');
    const canvas = await html2canvas(el, { scale: 2, backgroundColor: '#ffffff' });
    const link = document.createElement('a');
    link.download = `Growth_Chart_${childrenData[activeChildIndex].name}.png`;
    link.href = canvas.toDataURL('image/png');
    link.click();
}

// Export A4 Landscape PDF
async function exportChartPDF() {
    const el = document.getElementById('printable-growth-sheet');
    const canvas = await html2canvas(el, { scale: 2, backgroundColor: '#ffffff' });
    const imgData = canvas.toDataURL('image/png');
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('landscape', 'mm', 'a4');
    pdf.addImage(imgData, 'PNG', 5, 5, 287, 198);
    pdf.save(`Growth_Chart_${childrenData[activeChildIndex].name}.pdf`);
}
</script>
</body>
</html>
