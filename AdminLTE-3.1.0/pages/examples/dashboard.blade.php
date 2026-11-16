@include('component.head')
@include('component.upksb-header')

<!-- Google Fonts: Plus Jakarta Sans & Poppins -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />

<!-- Theme style (AdminLTE) & Dashboard Stylesheets -->
<link rel="stylesheet" href="../../dist/css/adminlte.min.css" />
<link rel="stylesheet" href="{{ asset('css/mhdashboard.css') }}" />
<link rel="stylesheet" href="./Dle6.css" />
<link rel="stylesheet" href="./MaharashtaraDash.css" />

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<style>
    /* ===================================================
       MAHARASHTRA MTSKP SOLAR DASHBOARD CORE STYLING
       =================================================== */
    :root {
        --font-family-base: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        --primary-blue: #2563eb;
        --primary-dark-blue: #0b1f48;
        --primary-light-blue: #eff6ff;
        --primary-border-blue: #dbeafe;
        --sidebar-hover-blue: #eff6ff;
        --sidebar-active-blue: #e0edff;
        --sidebar-text-blue: #1e3a8a;
        --text-dark: #0f172a;
        --text-muted: #64748b;
    }

    body, .content-wrapper {
        font-family: var(--font-family-base) !important;
        background-color: #f4f7fc !important;
        color: var(--text-dark);
    }

    .dashboard-container {
        padding: 0 14px;
    }

    .swp-link {
        color: inherit;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .swp-link:hover {
        text-decoration: underline;
        color: #2563eb !important;
        cursor: pointer;
    }
</style>

@php
    // ---------- Helpers & Dynamic Fallback Data ----------
    $n = fn($row, $key) => (int) ($row->$key ?? 0);
    $pct = fn($part, $total) => $total > 0 ? round(($part / $total) * 100, 1) : 0;
    $fmt = fn($v) => number_format((int) $v);

    $totalSites = isset($swp) && isset($swp->site_count) ? $n($swp, 'site_count') : 3428;
    $totalInstalled = isset($swp) && isset($swp->installation_done) ? $n($swp, 'installation_done') : 1850;
@endphp

{{-- Flash messages --}}
@if (session('success'))
    <div class="container-fluid px-4 pt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
@endif
@if (session('error'))
    <div class="container-fluid px-4 pt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
@endif

        <div class="content-wrapper mt-5 pt-4">

            <div class="dashboard-container">

                <!-- 0. TOP ANNOUNCEMENT & STATUS STRIP -->
                <div class="announcement-strip">
                    <div class="strip-left">
                        <span class="live-pill">
                            <span class="pulse-dot"></span> LIVE MSEDCL PORTAL
                        </span>
                        <div class="strip-divider"></div>
                        <div class="strip-message">
                            <i class="bi bi-broadcast text-primary"></i>
                            <span class="fw-bold text-dark">MTSKP Scheme (T-02):</span>
                            <span class="text-muted">Circle wise Joint Survey Report (JSR) validation active for <strong>Baramati &amp; Akola Zones</strong>. Vendor: <strong>SAI BABUJI PROJECTS PVT. LTD.</strong> (Code: 100036829). <strong>3,428 JSR Reports</strong> processed.</span>
                        </div>
                    </div>
                    <div class="strip-right">
                        <div class="strip-timestamp">
                            <i class="bi bi-clock-history me-1 text-primary"></i>
                            <span>Updated: <strong>Live Telemetry (Today)</strong></span>
                        </div>
                        <a href="javascript:void(0);" onclick="window.location.reload();" class="strip-quick-btn" title="Refresh Live Data">
                            <i class="bi bi-arrow-clockwise"></i> Sync MSEDCL Data
                        </a>
                    </div>
                </div>

                <!-- 1. TOP WELCOME HERO BANNER -->
                <section class="hero-welcome-card">
                    <div class="hero-left">
                        <div class="hero-accent-bar-top"></div>
                        <div class="hero-greeting">Maharashtra State Electricity Distribution Co. Ltd. (MSEDCL)</div>
                        <h1 class="hero-title">
                            <span class="brand-accent">MTSKP</span> <span class="brand-dark">Solar Beneficiary Dashboard</span>
                        </h1>
                        <p class="hero-subtitle">Mukhyamantri Saur Krushi Pump Yojana &bull; Circle wise Detail JSR Progress, Material Supply &amp; RMS Telemetry</p>
                        <div class="hero-meta-badges-wrap">
                            <span class="hero-meta-badge">
                                <i class="bi bi-check-circle-fill text-success"></i> TENDER NO: T-02
                            </span>
                            <span class="hero-meta-badge">
                                <i class="bi bi-person-badge-fill text-primary"></i> VENDOR: SAI BABUJI PROJECTS PVT. LTD.
                            </span>
                            <span class="hero-meta-badge">
                                <i class="bi bi-geo-alt-fill text-danger"></i> ZONES: BARAMATI &amp; AKOLA
                            </span>
                        </div>
                        <div class="hero-accent-bar-bottom"></div>
                    </div>

                    <div class="hero-right-image">
                        <img src="{{ asset('images/bg3.avif') }}" onerror="this.src='../images/bg3.avif'" alt="MSEDCL Solar Agri Pumps" class="hero-solar-img" />
                    </div>
                </section>

                <!-- ===================================================
                     2. SIX PRIMARY KPI STAT CARDS (ROW 1)
                     =================================================== -->
                <div class="row g-3 mb-4">

                    <!-- 1. Total Beneficiaries Allotted -->
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 mb-3 mb-xl-0">
                        <div class="kpi-card kpi-states">
                            <div class="kpi-header">
                                <div class="kpi-icon-wrap">
                                    <div class="kpi-icon-circle">
                                        <i class="bi bi-people-fill"></i>
                                    </div>
                                    <span class="kpi-title">Allotted Target</span>
                                </div>
                            </div>
                            <div class="kpi-body">
                                <div class="kpi-value">3,850</div>
                                <div class="kpi-trend">
                                    <span>↑ 100%</span>
                                    <span class="kpi-trend-sub">T-02 Beneficiaries</span>
                                </div>
                            </div>
                            <!-- Watermark SVG -->
                            <svg class="kpi-watermark-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <!-- Wave SVG -->
                            <svg class="kpi-wave-svg" viewBox="0 0 100 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="waveGradRoyal" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#2563eb" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#2563eb" stop-opacity="0.01" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,18 C18,10 32,24 50,15 C68,6 82,18 100,12 L100,28 L0,28 Z" fill="url(#waveGradRoyal)" />
                                <path d="M0,18 C18,10 32,24 50,15 C68,6 82,18 100,12" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 2. JSR Surveys Completed -->
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 mb-3 mb-xl-0">
                        <div class="kpi-card kpi-total-dle">
                            <div class="kpi-header">
                                <div class="kpi-icon-wrap">
                                    <div class="kpi-icon-circle">
                                        <i class="bi bi-clipboard-check-fill"></i>
                                    </div>
                                    <span class="kpi-title">JSR Surveyed</span>
                                </div>
                            </div>
                            <div class="kpi-body">
                                <div class="kpi-value">3,428</div>
                                <div class="kpi-trend">
                                    <span>↑ 89.0%</span>
                                    <span class="kpi-trend-sub">Joint Surveys Done</span>
                                </div>
                            </div>
                            <!-- Watermark SVG -->
                            <svg class="kpi-watermark-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            <!-- Wave SVG -->
                            <svg class="kpi-wave-svg" viewBox="0 0 100 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="waveGradCobalt" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#0284c7" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#0284c7" stop-opacity="0.01" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,19 C20,24 35,12 55,16 C72,20 85,7 100,10 L100,28 L0,28 Z" fill="url(#waveGradCobalt)" />
                                <path d="M0,19 C20,24 35,12 55,16 C72,20 85,7 100,10 L100,28 L0,28 Z" fill="url(#waveGradCobalt)" />
                            </svg>
                        </div>
                    </div>

                    <!-- 3. System Details Submitted -->
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 mb-3 mb-xl-0">
                        <div class="kpi-card kpi-active-dle">
                            <div class="kpi-header">
                                <div class="kpi-icon-wrap">
                                    <div class="kpi-icon-circle">
                                        <i class="bi bi-cloud-arrow-up-fill"></i>
                                    </div>
                                    <span class="kpi-title">Details Submitted</span>
                                </div>
                            </div>
                            <div class="kpi-body">
                                <div class="kpi-value">3,180</div>
                                <div class="kpi-trend">
                                    <span>↑ 92.8%</span>
                                    <span class="kpi-trend-sub">Portal Uploaded</span>
                                </div>
                            </div>
                            <!-- Watermark SVG -->
                            <svg class="kpi-watermark-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <polyline points="17 11 19 13 23 9"></polyline>
                            </svg>
                            <!-- Wave SVG -->
                            <svg class="kpi-wave-svg" viewBox="0 0 100 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="waveGradCyan" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#0284c7" stop-opacity="0.25" />
                                        <stop offset="100%" stop-color="#0284c7" stop-opacity="0.01" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,18 C22,12 36,22 55,15 C74,8 86,16 100,11 L100,28 L0,28 Z" fill="url(#waveGradCyan)" />
                                <path d="M0,18 C22,12 36,22 55,15 C74,8 86,16 100,11" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 4. Recommended for Installation -->
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 mb-3 mb-xl-0">
                        <div class="kpi-card kpi-approved-dle">
                            <div class="kpi-header">
                                <div class="kpi-icon-wrap">
                                    <div class="kpi-icon-circle">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <span class="kpi-title">Recommended</span>
                                </div>
                            </div>
                            <div class="kpi-body">
                                <div class="kpi-value">3,365</div>
                                <div class="kpi-trend">
                                    <span>↑ 98.2%</span>
                                    <span class="kpi-trend-sub">Fit for Solar Pump</span>
                                </div>
                            </div>
                            <!-- Watermark SVG -->
                            <svg class="kpi-watermark-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <polyline points="9 12 11 14 15 10"></polyline>
                            </svg>
                            <!-- Wave SVG -->
                            <svg class="kpi-wave-svg" viewBox="0 0 100 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="waveGradGreen" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#10b981" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#10b981" stop-opacity="0.01" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,19 C20,11 34,22 52,14 C70,6 84,17 100,11 L100,28 L0,28 Z" fill="url(#waveGradGreen)" />
                                <path d="M0,19 C20,11 34,22 52,14 C70,6 84,17 100,11" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 5. Material Dispatched & Delivered -->
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 mb-3 mb-xl-0">
                        <div class="kpi-card kpi-pending-dle">
                            <div class="kpi-header">
                                <div class="kpi-icon-wrap">
                                    <div class="kpi-icon-circle">
                                        <i class="bi bi-truck"></i>
                                    </div>
                                    <span class="kpi-title">Material Supplied</span>
                                </div>
                            </div>
                            <div class="kpi-body">
                                <div class="kpi-value">2,640</div>
                                <div class="kpi-trend">
                                    <span>↑ 77.0%</span>
                                    <span class="kpi-trend-sub">Pumps Dispatched</span>
                                </div>
                            </div>
                            <!-- Watermark SVG -->
                            <svg class="kpi-watermark-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <!-- Wave SVG -->
                            <svg class="kpi-wave-svg" viewBox="0 0 100 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="waveGradAmber" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.25" />
                                        <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.01" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,20 C18,24 34,14 54,18 C72,22 84,9 100,11 L100,28 L0,28 Z" fill="url(#waveGradAmber)" />
                                <path d="M0,20 C18,24 34,14 54,18 C72,22 84,9 100,11" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 6. Installed & RMS Online -->
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-12 mb-3 mb-xl-0">
                        <div class="kpi-card" style="background:#ffffff; border:1px solid #c7d2fe;">
                            <div class="kpi-header">
                                <div class="kpi-icon-wrap">
                                    <div class="kpi-icon-circle" style="background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff;">
                                        <i class="bi bi-broadcast"></i>
                                    </div>
                                    <span class="kpi-title">RMS Online</span>
                                </div>
                            </div>
                            <div class="kpi-body">
                                <div class="kpi-value text-indigo" style="color: #4f46e5;">2,110</div>
                                <div class="kpi-trend">
                                    <span class="text-success">↑ 96.3%</span>
                                    <span class="kpi-trend-sub">Live Telemetry</span>
                                </div>
                            </div>
                            <!-- Watermark SVG -->
                            <svg class="kpi-watermark-svg" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4.93 4.93a10 10 0 0 1 14.14 0"></path>
                                <path d="M7.76 7.76a6 6 0 0 1 8.48 0"></path>
                                <circle cx="12" cy="12" r="2"></circle>
                                <path d="M12 14v7"></path>
                            </svg>
                            <!-- Wave SVG -->
                            <svg class="kpi-wave-svg" viewBox="0 0 100 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="waveGradIndigo" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#6366f1" stop-opacity="0.25" />
                                        <stop offset="100%" stop-color="#6366f1" stop-opacity="0.01" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,18 C22,14 36,23 56,16 C76,9 86,18 100,13 L100,28 L0,28 Z" fill="url(#waveGradIndigo)" />
                                <path d="M0,18 C22,14 36,23 56,16 C76,9 86,18 100,13" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                </div>

                <!-- ===================================================
                     2.1 FOUR EXECUTIVE STATUS PROGRESS CARDS (ROW 2)
                     =================================================== -->
                <div class="row g-3 mb-4">

                    <!-- 1. Baramati Circle JSR Allocation -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="status-kpi-card card-not-started">
                            <div class="status-card-top">
                                <div class="status-icon-circle icon-circle-blue">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <span class="badge bg-light text-primary border fw-bold px-2 py-1" style="font-size: 10px;">Baramati Zone</span>
                            </div>

                            <div class="status-card-mid">
                                <div class="status-card-label">
                                    <a href="#table-circle-summary" class="card-title-link">Baramati Circle Progress</a>
                                </div>
                                <div class="status-card-number">
                                    <a href="#table-circle-summary" class="stat-num-link text-primary">1,650</a>
                                    <span class="stat-sep">/</span>
                                    <span class="stat-num-secondary">1,840</span>
                                </div>
                                <span class="status-pill-badge pill-not-started">
                                    <i class="bi bi-check2-circle"></i> Surveyed / Allotted
                                </span>
                            </div>

                            <div class="status-card-bottom">
                                <div class="status-metric-row">
                                    <span class="status-metric-title">Survey Completion</span>
                                    <span class="status-metric-value">1,650 <span class="metric-pct-blue">(89.7%)</span></span>
                                </div>
                                <div class="status-progress-wrap">
                                    <div class="status-progress-track">
                                        <div class="status-progress-fill fill-blue" style="width: 89.7%;"></div>
                                    </div>
                                    <a href="#table-circle-summary" class="status-arrow-btn arrow-blue" title="View Circle Details">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Buldhana Circle JSR Allocation -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="status-kpi-card card-in-progress">
                            <div class="status-card-top">
                                <div class="status-icon-circle icon-circle-green">
                                    <i class="bi bi-pin-map-fill"></i>
                                </div>
                                <span class="badge bg-light text-success border fw-bold px-2 py-1" style="font-size: 10px;">Akola Zone</span>
                            </div>

                            <div class="status-card-mid">
                                <div class="status-card-label">
                                    <a href="#table-circle-summary" class="card-title-link">Buldhana Circle Progress</a>
                                </div>
                                <div class="status-card-number">
                                    <a href="#table-circle-summary" class="stat-num-link text-success">1,020</a>
                                    <span class="stat-sep">/</span>
                                    <span class="stat-num-secondary">1,120</span>
                                </div>
                                <span class="status-pill-badge pill-in-progress">
                                    <span class="status-mini-dot dot-green"></span> Surveyed / Allotted
                                </span>
                            </div>

                            <div class="status-card-bottom">
                                <div class="status-metric-row">
                                    <span class="status-metric-title">Survey Completion</span>
                                    <span class="status-metric-value">1,020 <span class="metric-pct-green">(91.1%)</span></span>
                                </div>
                                <div class="status-progress-wrap">
                                    <div class="status-progress-track">
                                        <div class="status-progress-fill fill-green" style="width: 91.1%;"></div>
                                    </div>
                                    <a href="#table-circle-summary" class="status-arrow-btn arrow-green" title="View Circle Details">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Solar Pump Installation Progress -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="status-kpi-card card-cancelled">
                            <div class="status-card-top">
                                <div class="status-icon-circle icon-circle-orange">
                                    <i class="bi bi-tools"></i>
                                </div>
                                <span class="badge bg-light text-warning border fw-bold px-2 py-1" style="font-size: 10px;">Site Erection</span>
                            </div>

                            <div class="status-card-mid">
                                <div class="status-card-label">
                                    <a href="#table-circle-summary" class="card-title-link">Total Solar Pumps Installed</a>
                                </div>
                                <div class="status-card-number">
                                    <span class="stat-num-link text-primary">2,280</span>
                                    <span class="stat-sep">/</span>
                                    <span class="stat-num-secondary">360</span>
                                </div>
                                <span class="status-pill-badge pill-cancelled">
                                    <span class="status-mini-dot dot-orange"></span> Installed / In-Progress
                                </span>
                            </div>

                            <div class="status-card-bottom">
                                <div class="status-metric-row">
                                    <span class="status-metric-title">Installation Ratio</span>
                                    <span class="status-metric-value">2,280 <span class="metric-pct-orange">(86.4%)</span></span>
                                </div>
                                <div class="status-progress-wrap">
                                    <div class="status-progress-track">
                                        <div class="status-progress-fill fill-orange" style="width: 86.4%;"></div>
                                    </div>
                                    <a href="#table-circle-summary" class="status-arrow-btn arrow-orange" title="View Details">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Joint Inspection & Commissioning (JIC) -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                        <div class="status-kpi-card card-finished">
                            <div class="status-card-top">
                                <div class="status-icon-circle icon-circle-red">
                                    <i class="bi bi-patch-check-fill"></i>
                                </div>
                                <span class="badge bg-light text-danger border fw-bold px-2 py-1" style="font-size: 10px;">Commissioning</span>
                            </div>

                            <div class="status-card-mid">
                                <div class="status-card-label">
                                    <a href="#table-beneficiary-master" class="card-title-link">MSEDCL Final Joint Inspection</a>
                                </div>
                                <div class="status-card-number">
                                    <span class="stat-num-link text-success">2,190</span>
                                    <span class="stat-sep">/</span>
                                    <span class="stat-num-secondary">90</span>
                                </div>
                                <span class="status-pill-badge pill-finished">
                                    <span class="status-mini-dot dot-red"></span> Certified / Pending JIC
                                </span>
                            </div>

                            <div class="status-card-bottom">
                                <div class="status-metric-row">
                                    <span class="status-metric-title">Commissioned Ratio</span>
                                    <span class="status-metric-value">2,190 <span class="metric-pct-red">(96.0%)</span></span>
                                </div>
                                <div class="status-progress-wrap">
                                    <div class="status-progress-track">
                                        <div class="status-progress-fill fill-red" style="width: 96.0%;"></div>
                                    </div>
                                    <a href="#table-beneficiary-master" class="status-arrow-btn arrow-red" title="View Inspection Details">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ===================================================
                     2.2 FIVE METRIC ACCENT CARDS (PUMP LOAD & RMS TELEMETRY)
                     =================================================== -->
                <div class="metric-cards-5-grid">

                    <!-- 1. 3 HP Solar Pump Systems -->
                    <div class="five-stat-card five-card-blue">
                        <div class="five-ambient-blob blob-blue"></div>
                        <div class="five-card-header">
                            <span class="five-card-title" title="3 HP Solar Pumps">3 HP Solar Pumps</span>
                            <div class="five-icon-badge badge-blue">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                        </div>
                        <div class="five-card-val-dual">
                            <span class="val-done" title="Surveyed">2,201</span>
                            <span class="val-sep">/</span>
                            <span class="val-pending" title="Pending">269</span>
                        </div>
                        <div class="five-card-bottom">
                            <div class="five-trend-wrap">
                                <span class="five-trend-pill">↗ 89.1%</span>
                                <span class="five-subtext">Done / Pending</span>
                            </div>
                            <!-- Blue Sparkline SVG -->
                            <svg class="five-sparkline-svg" viewBox="0 0 75 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="fGradBlue" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#2563eb" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#2563eb" stop-opacity="0.0" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,23 Q18,25 32,19 T52,15 T75,5 L75,28 L0,28 Z" fill="url(#fGradBlue)" />
                                <path d="M0,23 Q18,25 32,19 T52,15 T75,5" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 2. 5 HP Solar Pump Systems -->
                    <div class="five-stat-card five-card-green">
                        <div class="five-ambient-blob blob-green"></div>
                        <div class="five-card-header">
                            <span class="five-card-title" title="5 HP Solar Pumps">5 HP Solar Pumps</span>
                            <div class="five-icon-badge badge-green">
                                <i class="bi bi-sun-fill"></i>
                            </div>
                        </div>
                        <div class="five-card-val-dual">
                            <span class="val-done" title="Surveyed">982</span>
                            <span class="val-sep">/</span>
                            <span class="val-pending" title="Pending">138</span>
                        </div>
                        <div class="five-card-bottom">
                            <div class="five-trend-wrap">
                                <span class="five-trend-pill">↗ 87.7%</span>
                                <span class="five-subtext">Done / Pending</span>
                            </div>
                            <!-- Green Sparkline SVG -->
                            <svg class="five-sparkline-svg" viewBox="0 0 75 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="fGradGreen" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#10b981" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#10b981" stop-opacity="0.0" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,21 Q18,23 32,18 T52,14 T75,6 L75,28 L0,28 Z" fill="url(#fGradGreen)" />
                                <path d="M0,21 Q18,23 32,18 T52,14 T75,6" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 3. 7.5 HP Solar Pump Systems -->
                    <div class="five-stat-card five-card-cyan">
                        <div class="five-ambient-blob blob-cyan"></div>
                        <div class="five-card-header">
                            <span class="five-card-title" title="7.5 HP Solar Pumps">7.5 HP Solar Pumps</span>
                            <div class="five-icon-badge badge-cyan">
                                <i class="bi bi-gear-wide-connected"></i>
                            </div>
                        </div>
                        <div class="five-card-val-dual">
                            <span class="val-done" title="Surveyed">245</span>
                            <span class="val-sep">/</span>
                            <span class="val-pending" title="Pending">15</span>
                        </div>
                        <div class="five-card-bottom">
                            <div class="five-trend-wrap">
                                <span class="five-trend-pill">↗ 94.2%</span>
                                <span class="five-subtext">Done / Pending</span>
                            </div>
                            <!-- Cyan Sparkline SVG -->
                            <svg class="five-sparkline-svg" viewBox="0 0 75 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="fGradCyan" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#06b6d4" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#06b6d4" stop-opacity="0.0" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,24 Q18,26 32,20 T52,16 T75,7 L75,28 L0,28 Z" fill="url(#fGradCyan)" />
                                <path d="M0,24 Q18,26 32,20 T52,16 T75,7" fill="none" stroke="#06b6d4" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 4. Shadow-Free Clear Land Status -->
                    <div class="five-stat-card five-card-amber">
                        <div class="five-ambient-blob blob-amber"></div>
                        <div class="five-card-header">
                            <span class="five-card-title" title="Shadow-Free Site Clear">Shadow-Free Land</span>
                            <div class="five-icon-badge badge-amber">
                                <i class="bi bi-brightness-high-fill"></i>
                            </div>
                        </div>
                        <div class="five-card-val-dual">
                            <span class="val-done" title="Clear Sites">3,365</span>
                            <span class="val-sep">/</span>
                            <span class="val-pending" title="Shadow Flagged">63</span>
                        </div>
                        <div class="five-card-bottom">
                            <div class="five-trend-wrap">
                                <span class="five-trend-pill">↗ 98.2%</span>
                                <span class="five-subtext">Clear / Shadow</span>
                            </div>
                            <!-- Amber Sparkline SVG -->
                            <svg class="five-sparkline-svg" viewBox="0 0 75 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="fGradAmber" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.0" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,24 Q20,25 35,19 T55,15 T75,6 L75,28 L0,28 Z" fill="url(#fGradAmber)" />
                                <path d="M0,24 Q20,25 35,19 T55,15 T75,6" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- 5. RMS Telemetry Online (Jio/Airtel) -->
                    <div class="five-stat-card five-card-purple">
                        <div class="five-ambient-blob blob-purple"></div>
                        <div class="five-card-header">
                            <span class="five-card-title" title="RMS Telemetry Uptime">RMS Telemetry</span>
                            <div class="five-icon-badge badge-purple">
                                <i class="bi bi-router-fill"></i>
                            </div>
                        </div>
                        <div class="five-card-val-dual">
                            <span class="val-done" title="Active Packets">2,110</span>
                            <span class="val-sep">/</span>
                            <span class="val-pending" title="Weak Signal">80</span>
                        </div>
                        <div class="five-card-bottom">
                            <div class="five-trend-wrap">
                                <span class="five-trend-pill">↗ 96.3%</span>
                                <span class="five-subtext">Live / Offline</span>
                            </div>
                            <!-- Purple Sparkline SVG -->
                            <svg class="five-sparkline-svg" viewBox="0 0 75 28" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="fGradPurple" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#8b5cf6" stop-opacity="0.28" />
                                        <stop offset="100%" stop-color="#8b5cf6" stop-opacity="0.0" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,22 Q18,24 34,18 T54,14 T75,6 L75,28 L0,28 Z" fill="url(#fGradPurple)" />
                                <path d="M0,22 Q18,24 34,18 T54,14 T75,6" fill="none" stroke="#8b5cf6" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                    </div>

                </div>

                <!-- ===================================================
                     2.3 EXECUTIVE PERFORMANCE MONITORING CARDS
                     =================================================== -->
                <div class="row g-3 mb-4">

                    <!-- 1. Total Cumulative Solar Power Capacity -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="pro-stat-card pro-card-blue">
                            <div class="pro-card-ambient ambient-blue"></div>
                            <div class="pro-icon-wrap pro-icon-blue">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <div class="pro-card-content">
                                <div class="pro-metric-title">Total Solar Pump Capacity</div>
                                <div class="pro-metric-value">15,480 HP</div>
                                <div class="pro-metric-sub">Equivalent: <strong>~11.55 MW Solar PV</strong></div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Daily Solar Water Pumping Output -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="pro-stat-card pro-card-emerald">
                            <div class="pro-card-ambient ambient-emerald"></div>
                            <div class="pro-icon-wrap pro-icon-emerald">
                                <i class="bi bi-water"></i>
                            </div>
                            <div class="pro-card-content">
                                <div class="pro-metric-title">Estimated Water Discharge</div>
                                <div class="pro-metric-value">18.42 Lakh L/Day</div>
                                <div class="pro-metric-sub">Irrigated Land: <strong>8,940 Acres</strong></div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. MSEDCL Inspection Pass Rate -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="pro-stat-card pro-card-indigo">
                            <div class="pro-card-ambient ambient-indigo"></div>
                            <div class="pro-icon-wrap pro-icon-indigo">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div class="pro-card-content">
                                <div class="pro-metric-title">JSR Field Recommendation</div>
                                <div class="pro-metric-value">98.2% Pass</div>
                                <div class="pro-metric-sub">Passed: <strong>3,365 / 3,428</strong></div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. MTSKP Subsidy Disbursal Progress -->
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                        <div class="pro-stat-card pro-card-amber">
                            <div class="pro-card-ambient ambient-amber"></div>
                            <div class="pro-icon-wrap pro-icon-amber">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <div class="pro-card-content">
                                <div class="pro-metric-title">Govt. Subsidy Disbursed</div>
                                <div class="pro-metric-value">₹ 48.65 Cr</div>
                                <div class="pro-metric-sub">Pending Tranche: <strong class="text-warning">₹ 7.40 Cr</strong></div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ===================================================
                     3. CHARTS ROW 1: DIVISION BAR & LOAD DONUT
                     =================================================== -->
                <div class="row mb-4">

                    <!-- Left Chart: Monthly Solar Pump Installation & JSR Survey Trend (Trending Bar Chart) -->
                    <div class="col-xl-8 col-lg-12 mb-4 mb-xl-0">
                        <div class="chart-pipeline-card">
                            <div class="pipeline-header flex-wrap gap-2">
                                <div>
                                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                        <h5 class="pipeline-title mb-0" id="mainTrendChartTitle">Monthly Solar Pump Installation &amp; Survey Trend</h5>
                                        <span class="badge rounded-pill" id="trendBadge" style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; font-size: 11px; font-weight: 700; padding: 4px 10px;">
                                            <i class="bi bi-graph-up-arrow me-1"></i>+18.4% MoM
                                        </span>
                                    </div>
                                    <small class="text-muted" id="mainTrendChartSubtitle" style="font-size: 11px;">Month-on-Month Execution Run-Rate vs Survey Velocity &amp; Installation Trend (FY 2025-26)</small>
                                </div>
                                <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                                    <div class="chart-period-group" role="group">
                                        <button type="button" class="chart-period-btn active" id="btnTrendMonth" onclick="switchMainChart('month')">
                                            <i class="bi bi-calendar3"></i> Monthly Trend
                                        </button>
                                        <button type="button" class="chart-period-btn" id="btnTrend6M" onclick="switchMainChart('6m')">
                                            <i class="bi bi-clock-history"></i> Last 6M
                                        </button>
                                        <button type="button" class="chart-period-btn" id="btnTrendDivision" onclick="switchMainChart('division')">
                                            <i class="bi bi-geo-alt"></i> Division Wise
                                        </button>
                                    </div>
                                    <span class="chart-tender-badge d-none d-sm-inline-flex">
                                        <i class="bi bi-file-earmark-check me-1 text-primary"></i> Tender T-02
                                    </span>
                                </div>
                            </div>

                            <!-- Stats Highlight Row -->
                            <div class="pipeline-stats-row flex-wrap gap-3">
                                <div class="pipeline-stat-item">
                                    <span class="pipeline-stat-label" id="statLbl1">Total Installed (YTD)</span>
                                    <span class="pipeline-stat-val stat-val-blue" id="statVal1">2,810 Units</span>
                                </div>
                                <div class="pipeline-stat-item">
                                    <span class="pipeline-stat-label" id="statLbl2">Peak Execution Month</span>
                                    <span class="pipeline-stat-val stat-val-dark" id="statVal2">Oct (460 Units)</span>
                                </div>
                                <div class="pipeline-stat-item">
                                    <span class="pipeline-stat-label" id="statLbl3">Avg. Monthly Run-Rate</span>
                                    <span class="pipeline-stat-val stat-val-orange" id="statVal3">345 Pumps/Mo</span>
                                </div>
                                <div class="pipeline-stat-item">
                                    <span class="pipeline-stat-label" id="statLbl4">Current Trend Momentum</span>
                                    <span class="pipeline-stat-val" style="color:#10b981;" id="statVal4"><i class="bi bi-arrow-up-right me-1"></i>Accelerating</span>
                                </div>
                            </div>

                            <!-- Grouped / Trending Bar Canvas -->
                            <div class="pipeline-chart-container" style="height: 255px;">
                                <canvas id="divisionJsrBarChart"></canvas>
                            </div>

                            <!-- Custom Bottom Legend -->
                            <div class="pipeline-custom-legend flex-wrap gap-3" id="mainTrendLegend">
                                <div class="pipeline-legend-item">
                                    <span class="legend-square" style="background:#bfdbfe;"></span>
                                    <span id="legLabel1">Monthly Target (Allotted)</span>
                                </div>
                                <div class="pipeline-legend-item">
                                    <span class="legend-square" style="background:#2563eb;"></span>
                                    <span id="legLabel2">JSR Surveys Done</span>
                                </div>
                                <div class="pipeline-legend-item">
                                    <span class="legend-square" style="background:#10b981;"></span>
                                    <span id="legLabel3">Pumps Installed &amp; Commissioned</span>
                                </div>
                                <div class="pipeline-legend-item" id="legTrendLineItem">
                                    <span class="legend-square" style="background:#f59e0b; height: 3px; border-radius: 2px;"></span>
                                    <span class="fw-bold" style="color: #d97706;">Installation Growth Trend (Line)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Chart: Pump Load Capacity Share (Donut) -->
                    <div class="col-xl-4 col-lg-12">
                        <div class="card-dle">
                            <div class="card-dle-header">
                                <div class="header-title-box">
                                    <div class="header-badge-icon badge-icon-blue">
                                        <i class="bi bi-pie-chart-fill"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-dle-title">Pump Capacity Share</h5>
                                        <p class="card-dle-subtitle">3 HP vs 5 HP vs 7.5 HP (MTSKP Scheme)</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Donut Chart & Legend -->
                            <div class="row align-items-center flex-grow-1">
                                <div class="col-sm-6 text-center">
                                    <div class="donut-container" style="height: 175px;">
                                        <canvas id="pumpCapacityDonutChart"></canvas>
                                        <div class="donut-center-text">
                                            <div class="donut-center-val" style="font-size: 15px;">15,480</div>
                                            <div class="donut-center-lbl" style="font-size: 9.5px;">TOTAL HP</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-3 mt-sm-0">
                                    <ul class="legend-list">
                                        <li class="legend-item">
                                            <div class="legend-left">
                                                <span class="legend-dot" style="background-color: #0284c7;"></span>
                                                <span>3 HP Pumps</span>
                                            </div>
                                            <div class="legend-counts">
                                                <span class="legend-num">2,470</span>
                                                <span class="legend-pct">(64.2%)</span>
                                            </div>
                                        </li>
                                        <li class="legend-item">
                                            <div class="legend-left">
                                                <span class="legend-dot" style="background-color: #2563eb;"></span>
                                                <span>5 HP Pumps</span>
                                            </div>
                                            <div class="legend-counts">
                                                <span class="legend-num">1,120</span>
                                                <span class="legend-pct">(29.1%)</span>
                                            </div>
                                        </li>
                                        <li class="legend-item">
                                            <div class="legend-left">
                                                <span class="legend-dot" style="background-color: #7c3aed;"></span>
                                                <span>7.5 HP Pumps</span>
                                            </div>
                                            <div class="legend-counts">
                                                <span class="legend-num">260</span>
                                                <span class="legend-pct">(6.7%)</span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ===================================================
                     3.1 CHARTS ROW 2: WATER SOURCE, TELECOM & SOCIAL INCLUSION
                     =================================================== -->
                <div class="row mb-4">

                    <!-- Chart 1: Water Source Feasibility -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="card-dle h-100">
                            <div class="card-dle-header">
                                <div class="header-title-box">
                                    <div class="header-badge-icon badge-icon-indigo">
                                        <i class="bi bi-droplet-fill"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-dle-title">Irrigation Water Source</h5>
                                        <p class="card-dle-subtitle">Surveyed Source Distribution</p>
                                    </div>
                                </div>
                            </div>
                            <div style="height: 190px; position: relative;">
                                <canvas id="waterSourceChart"></canvas>
                            </div>
                            <div class="d-flex justify-content-around mt-2 pt-2 border-top text-center">
                                <div>
                                    <span class="text-primary fw-bold" style="font-size: 13px;">74.2%</span>
                                    <div class="small text-muted" style="font-size: 10px;">Open Well</div>
                                </div>
                                <div>
                                    <span class="text-warning fw-bold" style="font-size: 13px;">21.5%</span>
                                    <div class="small text-muted" style="font-size: 10px;">Borewell</div>
                                </div>
                                <div>
                                    <span class="text-success fw-bold" style="font-size: 13px;">4.3%</span>
                                    <div class="small text-muted" style="font-size: 10px;">Canal / Pond</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart 2: Telecom Coverage for RMS -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3 mb-xl-0">
                        <div class="card-dle h-100">
                            <div class="card-dle-header">
                                <div class="header-title-box">
                                    <div class="header-badge-icon badge-icon-cyan">
                                        <i class="bi bi-reception-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-dle-title">Telecom Signal for RMS</h5>
                                        <p class="card-dle-subtitle">Surveyed IoT Telemetry Signal %</p>
                                    </div>
                                </div>
                            </div>
                            <div style="height: 190px; position: relative;">
                                <canvas id="telecomSignalChart"></canvas>
                            </div>
                            <div class="d-flex justify-content-around mt-2 pt-2 border-top text-center">
                                <div>
                                    <span class="text-dark fw-bold" style="font-size: 12px;">Jio: 94%</span>
                                </div>
                                <div>
                                    <span class="text-danger fw-bold" style="font-size: 12px;">Airtel: 82%</span>
                                </div>
                                <div>
                                    <span class="text-warning fw-bold" style="font-size: 12px;">Vi: 65%</span>
                                </div>
                                <div>
                                    <span class="text-primary fw-bold" style="font-size: 12px;">BSNL: 41%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart 3: Social Category Beneficiary Inclusion -->
                    <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                        <div class="card-dle h-100">
                            <div class="card-dle-header">
                                <div class="header-title-box">
                                    <div class="header-badge-icon badge-icon-blue">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-dle-title">Social Category Inclusion</h5>
                                        <p class="card-dle-subtitle">MSEDCL Beneficiary Breakdown</p>
                                    </div>
                                </div>
                            </div>
                            <div style="height: 190px; position: relative;">
                                <canvas id="categoryDonutChart"></canvas>
                            </div>
                            <div class="d-flex justify-content-around mt-2 pt-2 border-top text-center">
                                <div>
                                    <span class="text-primary fw-bold" style="font-size: 12px;">GEN: 54%</span>
                                </div>
                                <div>
                                    <span class="text-warning fw-bold" style="font-size: 12px;">OBC: 26%</span>
                                </div>
                                <div>
                                    <span class="text-purple fw-bold" style="color:#7c3aed; font-size: 12px;">SC: 12%</span>
                                </div>
                                <div>
                                    <span class="text-success fw-bold" style="font-size: 12px;">ST: 8%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ===================================================
                     4. FOUR DETAILED MASTER TABLES SECTION
                     =================================================== -->

                <!-- =============================================
                     TABLE 1: BENEFICIARY JOINT SURVEY REPORT (JSR) MASTER RECORDS
                     ============================================= -->
                <div class="card-dle mb-4" id="table-beneficiary-master">
                    <div class="card-dle-header flex-wrap gap-3">
                        <div class="header-title-box">
                            <div class="header-badge-icon badge-icon-blue">
                                <i class="bi bi-person-lines-fill"></i>
                            </div>
                            <div>
                                <h5 class="card-dle-title">Table 1: Beneficiary Joint Survey Report (JSR) Master Records</h5>
                                <p class="card-dle-subtitle">Maharashtra MTSKP Scheme &bull; Consumer Wise Technical, Hydro &amp; Network Telemetry Records</p>
                            </div>
                        </div>

                        <!-- Live Action Controls -->
                        <div class="table-header-controls">
                            <div class="table-search-wrap">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" id="searchTable1" class="table-search-input" placeholder="Search Consumer, Name, Village...">
                            </div>

                            <!-- Filter by Circle -->
                            <select id="circleFilter1" class="filter-select-sm" onchange="applyBeneficiaryFilters()">
                                <option value="">All Circles</option>
                                <option value="BARAMATI CIRCLE">Baramati Circle</option>
                                <option value="BULDHANA CIRCLE">Buldhana Circle</option>
                                <option value="SOLAPUR CIRCLE">Solapur Circle</option>
                            </select>

                            <!-- Filter by Pump HP -->
                            <select id="hpFilter1" class="filter-select-sm" onchange="applyBeneficiaryFilters()">
                                <option value="">All Pump HP</option>
                                <option value="3">3 HP</option>
                                <option value="5">5 HP</option>
                                <option value="7.5">7.5 HP</option>
                            </select>

                            <!-- Export CSV -->
                            <button class="btn-table-action" onclick="exportTableToCSV('table-beneficiary-data', 'MSEDCL_Beneficiary_JSR_Master.csv')" title="Export Master CSV">
                                <i class="bi bi-file-earmark-arrow-down-fill text-success"></i> Export CSV
                            </button>
                        </div>
                    </div>

                    <!-- Quick Filter Tab Nav -->
                    <div class="px-3 pt-2 pb-1 border-bottom bg-light">
                        <div class="table-tab-nav">
                            <button class="table-tab-pill active" onclick="filterByTab('all', this)">
                                All Beneficiaries <span class="pill-count">15</span>
                            </button>
                            <button class="table-tab-pill" onclick="filterByTab('baramati', this)">
                                Baramati Circle <span class="pill-count">10</span>
                            </button>
                            <button class="table-tab-pill" onclick="filterByTab('buldhana', this)">
                                Buldhana Circle <span class="pill-count">5</span>
                            </button>
                            <button class="table-tab-pill" onclick="filterByTab('3hp', this)">
                                3 HP Load <span class="pill-count">8</span>
                            </button>
                            <button class="table-tab-pill" onclick="filterByTab('5hp', this)">
                                5 HP Load <span class="pill-count">6</span>
                            </button>
                            <button class="table-tab-pill" onclick="filterByTab('submitted', this)">
                                System Details Submitted <span class="pill-count">15</span>
                            </button>
                        </div>
                    </div>

                    <!-- Table 1 Container -->
                    <div class="table-responsive custom-table-scroll">
                        <table class="table custom-table table-bordered phase-master-table" id="table-beneficiary-data">
                            <thead>
                                <tr class="thead-group-row">
                                    <th colspan="5" class="group-hdr group-general">Beneficiary Details</th>
                                    <th colspan="3" class="group-hdr group-material">Administrative Division</th>
                                    <th colspan="4" class="group-hdr group-install">Pump &amp; Water Telemetry</th>
                                    <th colspan="2" class="group-hdr group-rms">Network Coverage (RMS)</th>
                                    <th colspan="3" class="group-hdr group-completion">MSEDCL Officer &amp; Status</th>
                                </tr>
                                <tr class="thead-sub-row">
                                    <th class="sticky-col col-sr">#</th>
                                    <th class="sticky-col col-phase" style="min-width: 130px;">Consumer No</th>
                                    <th style="min-width: 170px;">Beneficiary Name</th>
                                    <th>Category</th>
                                    <th>Pump Load</th>
                                    <th style="min-width: 120px;">Circle</th>
                                    <th style="min-width: 130px;">Sub-Division</th>
                                    <th style="min-width: 130px;">Village Name</th>
                                    <th>Water Source</th>
                                    <th>Head / Depth</th>
                                    <th>LT Distance</th>
                                    <th>Shadow Free</th>
                                    <th style="min-width: 120px;">SIM Signals</th>
                                    <th>Alt Mobile</th>
                                    <th style="min-width: 160px;">MSEDCL Office Rep.</th>
                                    <th style="min-width: 140px;">Current Status</th>
                                    <th class="text-center" style="min-width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <!-- Row 1 (User Provided Exact Row 1) -->
                                <tr data-circle="BULDHANA CIRCLE" data-hp="5" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">1</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MK3512799104</span>
                                    </td>
                                    <td class="fw-bold text-dark">EKNATH SHRIRAM SHINGNE</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-5"><i class="bi bi-lightning-fill"></i> 5 HP</span></td>
                                    <td>Buldhana Circle</td>
                                    <td>Shindkhed S/Dn.</td>
                                    <td>Shendurjan Bhag 2</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>50m / 25ft</td>
                                    <td>600m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes" title="Jio Available">JIO</span>
                                            <span class="net-chip net-chip-yes" title="Airtel Available">AIR</span>
                                            <span class="net-chip net-chip-yes" title="Vi Available">VI</span>
                                            <span class="net-chip net-chip-yes" title="BSNL Available">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9579849277</td>
                                    <td>Mr. Badrinarayan Anil Doifode</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MK3512799104', 'EKNATH SHRIRAM SHINGNE', 'GENERAL', '5 HP', 'AKOLA ZONE / BULDHANA CIRCLE', 'SHINDKHED S/DN.', 'SHENDURJAN BHAG 2', 'Well', '50m', '25ft', '18ft', '1700 sq.ft', '600m', '20.1464175, 76.3716822', 'Mr. Badrinarayan Anil Doifode', 'Self', 'Y', 'Y', 'Y', 'Y', '9579849277', '2025-09-15 14:19:30', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 2 (User Provided Exact Row 2) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="3" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">2</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT4419900325433</span>
                                    </td>
                                    <td class="fw-bold text-dark">BHAGWAN GULABRAO KHALATE</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-3"><i class="bi bi-lightning-fill"></i> 3 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Baramati (R)</td>
                                    <td>Kambleshwar</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>50m / 18ft</td>
                                    <td>60m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes" title="Jio Available">JIO</span>
                                            <span class="net-chip net-chip-yes" title="Airtel Available">AIR</span>
                                            <span class="net-chip net-chip-yes" title="Vi Available">VI</span>
                                            <span class="net-chip net-chip-yes" title="BSNL Available">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9922845476</td>
                                    <td>Mr. Rajendra Sahebrao Wanave</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT4419900325433', 'BHAGWAN GULABRAO KHALATE', 'GENERAL', '3 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'BARAMATI (R)', 'KAMBLESHWAR', 'Well', '50m', '18ft', '30ft', '400 sq.ft', '60m', '18.0589053, 74.464831', 'Mr. Rajendra Sahebrao Wanave', 'Self', 'Y', 'Y', 'Y', 'Y', '9922845476', '2025-09-19 12:58:08', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 3 (User Provided Exact Row 3) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="5" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">3</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT44211019</span>
                                    </td>
                                    <td class="fw-bold text-dark">NAVNATH PANDIT RAUT</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-5"><i class="bi bi-lightning-fill"></i> 5 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Indapur</td>
                                    <td>Malwadi</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>40m / 15ft</td>
                                    <td>100m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Clear (Y)</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes" title="Jio Available">JIO</span>
                                            <span class="net-chip net-chip-yes" title="Airtel Available">AIR</span>
                                            <span class="net-chip net-chip-yes" title="Vi Available">VI</span>
                                            <span class="net-chip net-chip-yes" title="BSNL Available">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9822451230</td>
                                    <td>Mr. Swami Gavali</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT44211019', 'NAVNATH PANDIT RAUT', 'GENERAL', '5 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'INDAPUR', 'MALWADI', 'Well', '40m', '15ft', '40ft', '200 sq.ft', '100m', '18.1752400, 75.0013200', 'Mr. Swami Gavali', 'Relative (Pandit Raut)', 'Y', 'Y', 'Y', 'Y', '9822451230', '2025-09-19 15:30:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 4 (User Provided Exact Row 4) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="5" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">4</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT44203112</span>
                                    </td>
                                    <td class="fw-bold text-dark">HANMANT BABAN TATHE</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-5"><i class="bi bi-lightning-fill"></i> 5 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Indapur</td>
                                    <td>Navalwadi</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>40m / 15ft</td>
                                    <td>100m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Clear (Y)</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes" title="Jio Available">JIO</span>
                                            <span class="net-chip net-chip-yes" title="Airtel Available">AIR</span>
                                            <span class="net-chip net-chip-yes" title="Vi Available">VI</span>
                                            <span class="net-chip net-chip-yes" title="BSNL Available">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9822156844</td>
                                    <td>Ms. Priyanka Tathe</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT44203112', 'HANMANT BABAN TATHE', 'GENERAL', '5 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'INDAPUR', 'NAVALWADI', 'Well', '40m', '15ft', '30ft', '200 sq.ft', '100m', '18.1341400, 74.9814400', 'Ms. Priyanka Tathe', 'Self (Pratibha Tathe)', 'Y', 'Y', 'Y', 'Y', '9822156844', '2025-09-20 11:20:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 5 (User Provided Exact Row 5) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="3" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">5</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT44192008</span>
                                    </td>
                                    <td class="fw-bold text-dark">NAVNATH DATTATRAY DESHMUKH</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-3"><i class="bi bi-lightning-fill"></i> 3 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Indapur</td>
                                    <td>Nimbhore</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>30m / 5ft</td>
                                    <td>50m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Clear (Y)</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes" title="Jio Available">JIO</span>
                                            <span class="net-chip net-chip-yes" title="Airtel Available">AIR</span>
                                            <span class="net-chip net-chip-yes" title="Vi Available">VI</span>
                                            <span class="net-chip net-chip-yes" title="BSNL Available">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9766541289</td>
                                    <td>Mr. Chandrakant Bhimrao D</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT44192008', 'NAVNATH DATTATRAY DESHMUKH', 'GENERAL', '3 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'INDAPUR', 'NIMBHORE', 'Well', '30m', '5ft', '20ft', '200 sq.ft', '50m', '18.2033600, 74.9452800', 'Mr. Chandrakant Bhimrao D', 'Self (Dattatray B)', 'Y', 'Y', 'Y', 'Y', '9766541289', '2025-09-19 14:15:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 6 (User Provided Exact Row 6) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="3" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">6</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT44205144</span>
                                    </td>
                                    <td class="fw-bold text-dark">DADASO DASHRATH KULKARNI</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-3"><i class="bi bi-lightning-fill"></i> 3 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Indapur</td>
                                    <td>Nimsakhar</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>30m / 5ft</td>
                                    <td>50m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Clear (Y)</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes" title="Jio Available">JIO</span>
                                            <span class="net-chip net-chip-yes" title="Airtel Available">AIR</span>
                                            <span class="net-chip net-chip-yes" title="Vi Available">VI</span>
                                            <span class="net-chip net-chip-yes" title="BSNL Available">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9356353245</td>
                                    <td>Ms. Sangita Dashrath Ku</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT44205144', 'DADASO DASHRATH KULKARNI', 'GENERAL', '3 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'INDAPUR', 'NIMSAKHAR', 'Well', '30m', '5ft', '20ft', '200 sq.ft', '50m', '18.1662400, 74.9125400', 'Ms. Sangita Dashrath Ku', 'Self (Dashrath K)', 'Y', 'Y', 'Y', 'Y', '9356353245', '2025-09-19 16:40:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 7 (User Provided Exact Row 7) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="5" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">7</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT44211832</span>
                                    </td>
                                    <td class="fw-bold text-dark">DNYANESHWAR MILIND PHALKE</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-5"><i class="bi bi-lightning-fill"></i> 5 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Daund / Shirur</td>
                                    <td>Boribhal</td>
                                    <td><span class="source-pill source-pill-borewell"><i class="bi bi-arrow-down-circle"></i> Borewell</span></td>
                                    <td>70m / 20ft</td>
                                    <td>700m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Clear (Y)</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes" title="Jio Available">JIO</span>
                                            <span class="net-chip net-chip-yes" title="Airtel Available">AIR</span>
                                            <span class="net-chip net-chip-yes" title="Vi Available">VI</span>
                                            <span class="net-chip net-chip-yes" title="BSNL Available">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">7385414112</td>
                                    <td>Mr. Dattatraya Phalke</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT44211832', 'DNYANESHWAR MILIND PHALKE', 'GENERAL', '5 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'DAUND / SHIRUR', 'BORIBHAL', 'Borewell', '70m', '20ft', '7ft', '1000 sq.ft', '700m', '18.8412400, 74.3917400', 'Mr. Dattatraya Phalke', 'Relative (Milind Phalke)', 'Y', 'Y', 'Y', 'Y', '7385414112', '2025-09-20 14:10:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 8 (Buldhana Mehkar Row) -->
                                <tr data-circle="BULDHANA CIRCLE" data-hp="3" data-category="OBC" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">8</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MK3512801452</span>
                                    </td>
                                    <td class="fw-bold text-dark">SURESH NAMDEO TAYADE</td>
                                    <td><span class="cat-pill cat-pill-obc">OBC</span></td>
                                    <td><span class="hp-chip hp-chip-3"><i class="bi bi-lightning-fill"></i> 3 HP</span></td>
                                    <td>Buldhana Circle</td>
                                    <td>Mehkar Rural</td>
                                    <td>Dongaon</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>40m / 32ft</td>
                                    <td>120m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-yes">VI</span>
                                            <span class="net-chip net-chip-no">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9823145620</td>
                                    <td>Mr. Badrinarayan Anil Doifode</td>
                                    <td><span class="jsr-status-badge jsr-status-approved"><i class="bi bi-patch-check-fill"></i> JSR APPROVED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MK3512801452', 'SURESH NAMDEO TAYADE', 'OBC', '3 HP', 'AKOLA ZONE / BULDHANA CIRCLE', 'MEHKAR RURAL', 'DONGAON', 'Well', '40m', '32ft', '24ft', '800 sq.ft', '120m', '20.1852410, 76.5412350', 'Mr. Badrinarayan Anil Doifode', 'Self', 'Y', 'Y', 'Y', 'N', '9823145620', '2025-09-18 11:20:00', 'JSR APPROVED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 9 (Baramati Daund Row) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="5" data-category="SC" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">9</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT4420000891234</span>
                                    </td>
                                    <td class="fw-bold text-dark">ANIL RAMCHANDRA KAMBLE</td>
                                    <td><span class="cat-pill cat-pill-sc">SC</span></td>
                                    <td><span class="hp-chip hp-chip-5"><i class="bi bi-lightning-fill"></i> 5 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Daund Sub-Dn</td>
                                    <td>Kedgaon</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>50m / 28ft</td>
                                    <td>80m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-yes">VI</span>
                                            <span class="net-chip net-chip-yes">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9850123987</td>
                                    <td>Mr. Rajendra Sahebrao Wanave</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT4420000891234', 'ANIL RAMCHANDRA KAMBLE', 'SC', '5 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'DAUND SUB-DN', 'KEDGAON', 'Well', '50m', '28ft', '22ft', '600 sq.ft', '80m', '18.4612300, 74.3891200', 'Mr. Rajendra Sahebrao Wanave', 'Self', 'Y', 'Y', 'Y', 'Y', '9850123987', '2025-10-02 14:10:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 10 (Baramati Indapur 7.5 HP) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="7.5" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">10</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT4420000982341</span>
                                    </td>
                                    <td class="fw-bold text-dark">DATTATRAY VISHNU JAGTAP</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-75"><i class="bi bi-lightning-fill"></i> 7.5 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Indapur</td>
                                    <td>Loni Deokar</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>70m / 35ft</td>
                                    <td>140m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-no">VI</span>
                                            <span class="net-chip net-chip-no">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9421098765</td>
                                    <td>Mr. Sharad Shahaji Dongare</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT4420000982341', 'DATTATRAY VISHNU JAGTAP', 'GENERAL', '7.5 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'INDAPUR', 'LONI DEOKAR', 'Well', '70m', '35ft', '30ft', '1200 sq.ft', '140m', '18.1564000, 74.9213000', 'Mr. Sharad Shahaji Dongare', 'Self', 'Y', 'Y', 'N', 'N', '9421098765', '2025-10-09 15:30:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 11 (Buldhana Sindkhed Raja ST Category) -->
                                <tr data-circle="BULDHANA CIRCLE" data-hp="3" data-category="ST" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">11</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MK3512803321</span>
                                    </td>
                                    <td class="fw-bold text-dark">RAMDAS MOTIRAM PAWAR</td>
                                    <td><span class="cat-pill cat-pill-st">ST</span></td>
                                    <td><span class="hp-chip hp-chip-3"><i class="bi bi-lightning-fill"></i> 3 HP</span></td>
                                    <td>Buldhana Circle</td>
                                    <td>Shindkhed S/Dn.</td>
                                    <td>Kingaon Raja</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>30m / 22ft</td>
                                    <td>210m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-yes">VI</span>
                                            <span class="net-chip net-chip-no">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9764512340</td>
                                    <td>Mr. Badrinarayan Anil Doifode</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MK3512803321', 'RAMDAS MOTIRAM PAWAR', 'ST', '3 HP', 'AKOLA ZONE / BULDHANA CIRCLE', 'SHINDKHED S/DN.', 'KINGAON RAJA', 'Well', '30m', '22ft', '18ft', '500 sq.ft', '210m', '20.0891200, 76.2415000', 'Mr. Badrinarayan Anil Doifode', 'Self', 'Y', 'Y', 'Y', 'N', '9764512340', '2025-09-22 16:45:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 12 (Baramati Walchandnagar Farm Pond) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="5" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">12</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MK21141124509</span>
                                    </td>
                                    <td class="fw-bold text-dark">SHARAD GENBHAU BHAPKAR</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-5"><i class="bi bi-lightning-fill"></i> 5 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Walchandnagar Sub-Dn</td>
                                    <td>Kalamb</td>
                                    <td><span class="source-pill source-pill-pond"><i class="bi bi-water"></i> Farm Pond</span></td>
                                    <td>50m / 15ft</td>
                                    <td>90m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-yes">VI</span>
                                            <span class="net-chip net-chip-yes">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9822998877</td>
                                    <td>Mr. Rajendra Pandharinath Dehade</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MK21141124509', 'SHARAD GENBHAU BHAPKAR', 'GENERAL', '5 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'WALCHANDNAGAR SUB-DN', 'KALAMB', 'Farm Pond', '50m', '15ft', '60ft', '900 sq.ft', '90m', '18.2812000, 74.7512000', 'Mr. Rajendra Pandharinath Dehade', 'Self', 'Y', 'Y', 'Y', 'Y', '9822998877', '2025-10-06 10:30:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 13 (Solapur Circle Karmala) -->
                                <tr data-circle="SOLAPUR CIRCLE" data-hp="3" data-category="OBC" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">13</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT4430001098456</span>
                                    </td>
                                    <td class="fw-bold text-dark">BALASAHEB TUKARAM SHINDE</td>
                                    <td><span class="cat-pill cat-pill-obc">OBC</span></td>
                                    <td><span class="hp-chip hp-chip-3"><i class="bi bi-lightning-fill"></i> 3 HP</span></td>
                                    <td>Solapur Circle</td>
                                    <td>Karmala Sub-Dn</td>
                                    <td>Jeur</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>30m / 24ft</td>
                                    <td>110m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-yes">VI</span>
                                            <span class="net-chip net-chip-no">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9823450912</td>
                                    <td>Mr. Vijay Narayan Patil</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT4430001098456', 'BALASAHEB TUKARAM SHINDE', 'OBC', '3 HP', 'SOLAPUR ZONE / SOLAPUR CIRCLE', 'KARMALA SUB-DN', 'JEUR', 'Well', '30m', '24ft', '26ft', '600 sq.ft', '110m', '18.2512000, 75.1845000', 'Mr. Vijay Narayan Patil', 'Self', 'Y', 'Y', 'Y', 'N', '9823450912', '2025-10-11 12:40:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 14 (Buldhana Lonar Sub-Dn) -->
                                <tr data-circle="BULDHANA CIRCLE" data-hp="3" data-category="GENERAL" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">14</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MK3512809988</span>
                                    </td>
                                    <td class="fw-bold text-dark">VINAYAK KESHAVRAO JADHAV</td>
                                    <td><span class="cat-pill cat-pill-general">GENERAL</span></td>
                                    <td><span class="hp-chip hp-chip-3"><i class="bi bi-lightning-fill"></i> 3 HP</span></td>
                                    <td>Buldhana Circle</td>
                                    <td>Lonar Sub-Dn</td>
                                    <td>Sultanpur</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>30m / 26ft</td>
                                    <td>75m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-no">VI</span>
                                            <span class="net-chip net-chip-no">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9860123456</td>
                                    <td>Mr. Badrinarayan Anil Doifode</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MK3512809988', 'VINAYAK KESHAVRAO JADHAV', 'GENERAL', '3 HP', 'AKOLA ZONE / BULDHANA CIRCLE', 'LONAR SUB-DN', 'SULTANPUR', 'Well', '30m', '26ft', '20ft', '450 sq.ft', '75m', '19.9856000, 76.5123000', 'Mr. Badrinarayan Anil Doifode', 'Self', 'Y', 'Y', 'N', 'N', '9860123456', '2025-09-28 14:00:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Row 15 (Baramati Indapur 5 HP) -->
                                <tr data-circle="BARAMATI CIRCLE" data-hp="5" data-category="OBC" data-status="SYSTEM DETAILS SUBMITTED">
                                    <td class="sticky-col col-sr fw-bold text-muted">15</td>
                                    <td class="sticky-col col-phase">
                                        <span class="fw-bold text-primary">MT4420001122334</span>
                                    </td>
                                    <td class="fw-bold text-dark">PRAMOD RAMDAS SURVASE</td>
                                    <td><span class="cat-pill cat-pill-obc">OBC</span></td>
                                    <td><span class="hp-chip hp-chip-5"><i class="bi bi-lightning-fill"></i> 5 HP</span></td>
                                    <td>Baramati Circle</td>
                                    <td>Indapur</td>
                                    <td>Bhadalwadi</td>
                                    <td><span class="source-pill source-pill-well"><i class="bi bi-droplet"></i> Well</span></td>
                                    <td>50m / 22ft</td>
                                    <td>130m</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle"></i> No Shadow</span></td>
                                    <td>
                                        <div class="net-chips-group">
                                            <span class="net-chip net-chip-yes">JIO</span>
                                            <span class="net-chip net-chip-yes">AIR</span>
                                            <span class="net-chip net-chip-yes">VI</span>
                                            <span class="net-chip net-chip-yes">BSNL</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">9822456789</td>
                                    <td>Mr. Sharad Shahaji Dongare</td>
                                    <td><span class="jsr-status-badge jsr-status-submitted"><i class="bi bi-check-circle-fill"></i> SYSTEM DETAILS SUBMITTED</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="openBeneficiaryModal('MT4420001122334', 'PRAMOD RAMDAS SURVASE', 'OBC', '5 HP', 'BARAMATI ZONE / BARAMATI CIRCLE', 'INDAPUR', 'BHADALWADI', 'Well', '50m', '22ft', '28ft', '700 sq.ft', '130m', '18.1245000, 74.9654000', 'Mr. Sharad Shahaji Dongare', 'Self', 'Y', 'Y', 'Y', 'Y', '9822456789', '2025-10-12 11:15:00', 'SYSTEM DETAILS SUBMITTED')">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                            </tbody>
                            <tfoot class="phase-table-footer">
                                <tr>
                                    <th colspan="2" class="sticky-col col-sr text-center fw-bold">TOTAL FILTERED:</th>
                                    <th class="text-dark fw-bold" id="totalFilteredRecords">15 Beneficiaries</th>
                                    <th>General / OBC / SC / ST</th>
                                    <th class="text-primary fw-bold">66.5 HP Sub-Total</th>
                                    <th colspan="3">Baramati &amp; Buldhana Circles</th>
                                    <th>Wells: 13 | Bore: 1 | Pond: 1</th>
                                    <th>Avg Head: 48m</th>
                                    <th>Avg Dist: 142m</th>
                                    <th class="text-success">100% Shadow Clear</th>
                                    <th>Jio 93% | Air 87%</th>
                                    <th>All Mobile Captured</th>
                                    <th>MSEDCL Verified</th>
                                    <th class="text-success fw-bold text-center">100% Submitted</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- =============================================
                     TABLE 2: CIRCLE & DIVISION-WISE JSR PROGRESS SUMMARY TABLE
                     ============================================= -->
                <div class="card-dle mb-4" id="table-circle-summary">
                    <div class="card-dle-header flex-wrap gap-3">
                        <div class="header-title-box">
                            <div class="header-badge-icon badge-icon-indigo">
                                <i class="bi bi-bar-chart-steps"></i>
                            </div>
                            <div>
                                <h5 class="card-dle-title">Table 2: MSEDCL Circle &amp; Division-Wise JSR Progress &amp; Execution Summary</h5>
                                <p class="card-dle-subtitle">Administrative breakdown of target quotas, JSR recommendations, pump installations &amp; RMS status</p>
                            </div>
                        </div>

                        <div class="table-header-controls">
                            <div class="table-search-wrap">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" id="searchTable2" class="table-search-input" placeholder="Search division or circle...">
                            </div>
                            <span class="table-info-badge">
                                <i class="bi bi-geo-alt-fill me-1 text-primary"></i> 8 Sub-Divisions Tracked
                            </span>
                            <button class="btn-table-action" onclick="exportTableToCSV('table-circle-progress-data', 'MSEDCL_Circle_Division_Summary.csv')" title="Export CSV">
                                <i class="bi bi-file-earmark-arrow-down-fill text-success"></i> Export CSV
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive custom-table-scroll">
                        <table class="table custom-table table-bordered phase-master-table" id="table-circle-progress-data">
                            <thead>
                                <tr class="thead-group-row">
                                    <th colspan="3" class="group-hdr group-general">Administrative Jurisdiction</th>
                                    <th colspan="3" class="group-hdr group-material">Survey Progress</th>
                                    <th colspan="4" class="group-hdr group-install">Pump Capacity Allotment</th>
                                    <th colspan="3" class="group-hdr group-rms">Material &amp; Commissioning</th>
                                    <th rowspan="2" class="group-hdr group-completion text-center align-middle" style="min-width: 140px;">Execution Progress</th>
                                </tr>
                                <tr class="thead-sub-row">
                                    <th class="sticky-col col-sr">Sr. No.</th>
                                    <th class="sticky-col col-phase" style="min-width: 130px;">Circle Name</th>
                                    <th style="min-width: 150px;">Division / Sub-Division</th>
                                    <th>Target Quota</th>
                                    <th>JSR Done</th>
                                    <th>Recommended</th>
                                    <th>3 HP</th>
                                    <th>5 HP</th>
                                    <th>7.5 HP</th>
                                    <th>Total Capacity</th>
                                    <th>Material Supplied</th>
                                    <th>Installed</th>
                                    <th>RMS Online</th>
                                </tr>
                            </thead>
                            <tbody>

                                <!-- Baramati Rural -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">1</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">Baramati Circle</td>
                                    <td class="fw-bold text-dark">Baramati Rural S/Dn</td>
                                    <td>580</td>
                                    <td><span class="cell-pill pill-done">530</span></td>
                                    <td><span class="cell-pill pill-done">522</span></td>
                                    <td>360</td>
                                    <td>180</td>
                                    <td>40</td>
                                    <td class="fw-bold text-primary">2,280 HP</td>
                                    <td><span class="cell-pill pill-done">450</span></td>
                                    <td><span class="cell-pill pill-done">410</span></td>
                                    <td><span class="cell-pill pill-done">395</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 91.3%;" aria-valuenow="91.3" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-dark">91.3%</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Indapur -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">2</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">Baramati Circle</td>
                                    <td class="fw-bold text-dark">Indapur Sub-Division</td>
                                    <td>650</td>
                                    <td><span class="cell-pill pill-done">590</span></td>
                                    <td><span class="cell-pill pill-done">578</span></td>
                                    <td>410</td>
                                    <td>205</td>
                                    <td>35</td>
                                    <td class="fw-bold text-primary">2,517 HP</td>
                                    <td><span class="cell-pill pill-done">510</span></td>
                                    <td><span class="cell-pill pill-done">460</span></td>
                                    <td><span class="cell-pill pill-done">435</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 90.7%;" aria-valuenow="90.7" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-dark">90.7%</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Walchandnagar -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">3</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">Baramati Circle</td>
                                    <td class="fw-bold text-dark">Walchandnagar S/Dn</td>
                                    <td>610</td>
                                    <td><span class="cell-pill pill-done">530</span></td>
                                    <td><span class="cell-pill pill-done">518</span></td>
                                    <td>390</td>
                                    <td>175</td>
                                    <td>45</td>
                                    <td class="fw-bold text-primary">2,382 HP</td>
                                    <td><span class="cell-pill pill-done">420</span></td>
                                    <td><span class="cell-pill pill-done">380</span></td>
                                    <td><span class="cell-pill pill-done">360</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 86.8%;" aria-valuenow="86.8" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-dark">86.8%</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Shindkhed S/Dn -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">4</td>
                                    <td class="sticky-col col-phase fw-bold text-success">Buldhana Circle</td>
                                    <td class="fw-bold text-dark">Shindkhed S/Dn</td>
                                    <td>420</td>
                                    <td><span class="cell-pill pill-done">390</span></td>
                                    <td><span class="cell-pill pill-done">385</span></td>
                                    <td>280</td>
                                    <td>120</td>
                                    <td>20</td>
                                    <td class="fw-bold text-primary">1,590 HP</td>
                                    <td><span class="cell-pill pill-done">310</span></td>
                                    <td><span class="cell-pill pill-done">270</span></td>
                                    <td><span class="cell-pill pill-done">250</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 92.8%;" aria-valuenow="92.8" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-success">92.8%</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Mehkar Division -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">5</td>
                                    <td class="sticky-col col-phase fw-bold text-success">Buldhana Circle</td>
                                    <td class="fw-bold text-dark">Mehkar Rural S/Dn</td>
                                    <td>410</td>
                                    <td><span class="cell-pill pill-done">370</span></td>
                                    <td><span class="cell-pill pill-done">362</span></td>
                                    <td>270</td>
                                    <td>115</td>
                                    <td>25</td>
                                    <td class="fw-bold text-primary">1,572 HP</td>
                                    <td><span class="cell-pill pill-done">300</span></td>
                                    <td><span class="cell-pill pill-done">255</span></td>
                                    <td><span class="cell-pill pill-done">240</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 90.2%;" aria-valuenow="90.2" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-success">90.2%</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Lonar S/Dn -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">6</td>
                                    <td class="sticky-col col-phase fw-bold text-success">Buldhana Circle</td>
                                    <td class="fw-bold text-dark">Lonar Sub-Division</td>
                                    <td>290</td>
                                    <td><span class="cell-pill pill-done">260</span></td>
                                    <td><span class="cell-pill pill-done">255</span></td>
                                    <td>190</td>
                                    <td>85</td>
                                    <td>15</td>
                                    <td class="fw-bold text-primary">1,107 HP</td>
                                    <td><span class="cell-pill pill-done">210</span></td>
                                    <td><span class="cell-pill pill-done">180</span></td>
                                    <td><span class="cell-pill pill-done">170</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 89.6%;" aria-valuenow="89.6" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-success">89.6%</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Daund Sub-Division -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">7</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">Baramati Circle</td>
                                    <td class="fw-bold text-dark">Daund Sub-Division</td>
                                    <td>480</td>
                                    <td><span class="cell-pill pill-done">420</span></td>
                                    <td><span class="cell-pill pill-done">410</span></td>
                                    <td>320</td>
                                    <td>130</td>
                                    <td>30</td>
                                    <td class="fw-bold text-primary">1,835 HP</td>
                                    <td><span class="cell-pill pill-done">340</span></td>
                                    <td><span class="cell-pill pill-done">295</span></td>
                                    <td><span class="cell-pill pill-done">280</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 87.5%;" aria-valuenow="87.5" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-dark">87.5%</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Karmala (Solapur) -->
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">8</td>
                                    <td class="sticky-col col-phase fw-bold text-secondary">Solapur Circle</td>
                                    <td class="fw-bold text-dark">Karmala Sub-Division</td>
                                    <td>410</td>
                                    <td><span class="cell-pill pill-done">338</span></td>
                                    <td><span class="cell-pill pill-done">335</span></td>
                                    <td>250</td>
                                    <td>130</td>
                                    <td>30</td>
                                    <td class="fw-bold text-primary">1,625 HP</td>
                                    <td><span class="cell-pill pill-done">270</span></td>
                                    <td><span class="cell-pill pill-done">230</span></td>
                                    <td><span class="cell-pill pill-done">210</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 82.4%;" aria-valuenow="82.4" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-bold text-dark">82.4%</span>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                            <tfoot class="phase-table-footer">
                                <tr>
                                    <th colspan="3" class="sticky-col col-sr text-center fw-bold">TOTAL MSEDCL TARGET SUMMARY:</th>
                                    <th class="text-dark fw-bold">3,850</th>
                                    <th class="text-primary fw-bold">3,428</th>
                                    <th class="text-success fw-bold">3,365</th>
                                    <th>2,470</th>
                                    <th>1,120</th>
                                    <th>260</th>
                                    <th class="text-primary fw-bold">15,480 HP</th>
                                    <th class="text-dark fw-bold">2,640</th>
                                    <th class="text-primary fw-bold">2,280</th>
                                    <th class="text-indigo fw-bold" style="color: #4f46e5;">2,110</th>
                                    <th class="text-center text-success fw-bold">89.0% Avg Survey</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- =============================================
                     TABLE 3: TECHNICAL SURVEY & WATER DEPTH FEASIBILITY TABLE
                     ============================================= -->
                <div class="card-dle mb-4" id="table-engineering-feasibility">
                    <div class="card-dle-header flex-wrap gap-3">
                        <div class="header-title-box">
                            <div class="header-badge-icon badge-icon-cyan">
                                <i class="bi bi-droplet-half"></i>
                            </div>
                            <div>
                                <h5 class="card-dle-title">Table 3: Technical Survey, Water Depth &amp; Site Feasibility Assessment</h5>
                                <p class="card-dle-subtitle">Engineering parameters &bull; Source Depth, Width, Pump Head, Distance from LT Line &amp; GPS Coordinates</p>
                            </div>
                        </div>

                        <div class="table-header-controls">
                            <div class="table-search-wrap">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" id="searchTable3" class="table-search-input" placeholder="Search consumer, depth, coordinates...">
                            </div>
                            <button class="btn-table-action" onclick="exportTableToCSV('table-hydro-data', 'MSEDCL_Water_Source_Feasibility.csv')" title="Export CSV">
                                <i class="bi bi-file-earmark-arrow-down-fill text-success"></i> Export CSV
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive custom-table-scroll">
                        <table class="table custom-table table-bordered phase-master-table" id="table-hydro-data">
                            <thead>
                                <tr class="thead-group-row">
                                    <th colspan="3" class="group-hdr group-general">Consumer Identity</th>
                                    <th colspan="4" class="group-hdr group-material">Hydro Source Telemetry</th>
                                    <th colspan="3" class="group-hdr group-install">Solar Site Feasibility</th>
                                    <th colspan="2" class="group-hdr group-rms">GPS Location &amp; Verification</th>
                                </tr>
                                <tr class="thead-sub-row">
                                    <th class="sticky-col col-sr">#</th>
                                    <th class="sticky-col col-phase">Consumer No</th>
                                    <th>Beneficiary Name</th>
                                    <th>Irrigation Source</th>
                                    <th>Pump Head (Mtrs)</th>
                                    <th>Source Depth (Ft)</th>
                                    <th>Source Width (Ft)</th>
                                    <th>Array Space (Sq.Ft)</th>
                                    <th>LT Line Distance</th>
                                    <th>Shadow Free Land</th>
                                    <th>GPS Coordinates (Lat, Long)</th>
                                    <th>MSEDCL Officer In-Charge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">1</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">MK3512799104</td>
                                    <td class="fw-bold text-dark">EKNATH SHRIRAM SHINGNE</td>
                                    <td><span class="source-pill source-pill-well">Well</span></td>
                                    <td><strong>50 Mtr</strong></td>
                                    <td>25 Ft</td>
                                    <td>18 Ft</td>
                                    <td>1,700 Sq.Ft</td>
                                    <td>600 Mtr</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Clear</span></td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=20.1464175,76.3716822" target="_blank" class="geo-tag" title="Open in Google Maps">
                                            <i class="bi bi-geo-alt"></i> 20.1464, 76.3716
                                        </a>
                                    </td>
                                    <td>Mr. Badrinarayan Anil Doifode</td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">2</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">MT4419900325433</td>
                                    <td class="fw-bold text-dark">BHAGWAN GULABRAO KHALATE</td>
                                    <td><span class="source-pill source-pill-well">Well</span></td>
                                    <td><strong>50 Mtr</strong></td>
                                    <td>18 Ft</td>
                                    <td>30 Ft</td>
                                    <td>400 Sq.Ft</td>
                                    <td>60 Mtr</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Clear</span></td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=18.0589053,74.464831" target="_blank" class="geo-tag" title="Open in Google Maps">
                                            <i class="bi bi-geo-alt"></i> 18.0589, 74.4648
                                        </a>
                                    </td>
                                    <td>Mr. Rajendra Sahebrao Wanave</td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">3</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">MT44211019</td>
                                    <td class="fw-bold text-dark">NAVNATH PANDIT RAUT</td>
                                    <td><span class="source-pill source-pill-well">Well</span></td>
                                    <td><strong>40 Mtr</strong></td>
                                    <td>15 Ft</td>
                                    <td>40 Ft</td>
                                    <td>200 Sq.Ft</td>
                                    <td>100 Mtr</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Clear</span></td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=18.1752400,75.0013200" target="_blank" class="geo-tag" title="Open in Google Maps">
                                            <i class="bi bi-geo-alt"></i> 18.1752, 75.0013
                                        </a>
                                    </td>
                                    <td>Mr. Swami Gavali</td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">4</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">MT44203112</td>
                                    <td class="fw-bold text-dark">HANMANT BABAN TATHE</td>
                                    <td><span class="source-pill source-pill-well">Well</span></td>
                                    <td><strong>40 Mtr</strong></td>
                                    <td>15 Ft</td>
                                    <td>30 Ft</td>
                                    <td>200 Sq.Ft</td>
                                    <td>100 Mtr</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Clear</span></td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=18.1341400,74.9814400" target="_blank" class="geo-tag" title="Open in Google Maps">
                                            <i class="bi bi-geo-alt"></i> 18.1341, 74.9814
                                        </a>
                                    </td>
                                    <td>Ms. Priyanka Tathe</td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">5</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">MT44192008</td>
                                    <td class="fw-bold text-dark">NAVNATH DATTATRAY DESHMUKH</td>
                                    <td><span class="source-pill source-pill-well">Well</span></td>
                                    <td><strong>30 Mtr</strong></td>
                                    <td>5 Ft</td>
                                    <td>20 Ft</td>
                                    <td>200 Sq.Ft</td>
                                    <td>50 Mtr</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Clear</span></td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=18.2033600,74.9452800" target="_blank" class="geo-tag" title="Open in Google Maps">
                                            <i class="bi bi-geo-alt"></i> 18.2033, 74.9452
                                        </a>
                                    </td>
                                    <td>Mr. Chandrakant Bhimrao D</td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">6</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">MT44205144</td>
                                    <td class="fw-bold text-dark">DADASO DASHRATH KULKARNI</td>
                                    <td><span class="source-pill source-pill-well">Well</span></td>
                                    <td><strong>30 Mtr</strong></td>
                                    <td>5 Ft</td>
                                    <td>20 Ft</td>
                                    <td>200 Sq.Ft</td>
                                    <td>50 Mtr</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Clear</span></td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=18.1662400,74.9125400" target="_blank" class="geo-tag" title="Open in Google Maps">
                                            <i class="bi bi-geo-alt"></i> 18.1662, 74.9125
                                        </a>
                                    </td>
                                    <td>Ms. Sangita Dashrath Ku</td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">7</td>
                                    <td class="sticky-col col-phase fw-bold text-primary">MT44211832</td>
                                    <td class="fw-bold text-dark">DNYANESHWAR MILIND PHALKE</td>
                                    <td><span class="source-pill source-pill-borewell">Borewell</span></td>
                                    <td><strong>70 Mtr</strong></td>
                                    <td>20 Ft</td>
                                    <td>7 Ft</td>
                                    <td>1,000 Sq.Ft</td>
                                    <td>700 Mtr</td>
                                    <td><span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Clear</span></td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=18.8412400,74.3917400" target="_blank" class="geo-tag" title="Open in Google Maps">
                                            <i class="bi bi-geo-alt"></i> 18.8412, 74.3917
                                        </a>
                                    </td>
                                    <td>Mr. Dattatraya Phalke</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- =============================================
                     TABLE 4: TELECOM NETWORK COVERAGE & RMS IOT FEASIBILITY
                     ============================================= -->
                <div class="card-dle mb-4" id="table-network-matrix">
                    <div class="card-dle-header flex-wrap gap-3">
                        <div class="header-title-box">
                            <div class="header-badge-icon badge-icon-indigo">
                                <i class="bi bi-broadcast-pin"></i>
                            </div>
                            <div>
                                <h5 class="card-dle-title">Table 4: Telecom Network Coverage &amp; RMS IoT Feasibility</h5>
                                <p class="card-dle-subtitle">Carrier signal availability (Jio, Airtel, Vi, BSNL) for Remote Monitoring SIM Selection &amp; SCADA Online Status</p>
                            </div>
                        </div>

                        <div class="table-header-controls">
                            <div class="table-search-wrap">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" id="searchTable4" class="table-search-input" placeholder="Search village, farmer, SIM...">
                            </div>
                            <button class="btn-table-action" onclick="exportTableToCSV('table-network-data', 'MSEDCL_RMS_Network_Matrix.csv')" title="Export CSV">
                                <i class="bi bi-file-earmark-arrow-down-fill text-success"></i> Export CSV
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive custom-table-scroll">
                        <table class="table custom-table table-bordered phase-master-table" id="table-network-data">
                            <thead>
                                <tr class="thead-group-row">
                                    <th colspan="3" class="group-hdr group-general">Location &amp; Beneficiary Details</th>
                                    <th colspan="4" class="group-hdr group-material">Carrier Signal Availability (Field Survey)</th>
                                    <th colspan="2" class="group-hdr group-rms">RMS IoT Feasibility</th>
                                </tr>
                                <tr class="thead-sub-row">
                                    <th class="sticky-col col-sr">#</th>
                                    <th class="sticky-col col-phase" style="min-width: 140px;">Village / Sub-Dn</th>
                                    <th style="min-width: 170px;">Beneficiary &amp; Consumer No.</th>
                                    <th class="text-center" style="min-width: 100px;">JIO 4G</th>
                                    <th class="text-center" style="min-width: 100px;">AIRTEL</th>
                                    <th class="text-center" style="min-width: 90px;">VI (Vodafone)</th>
                                    <th class="text-center" style="min-width: 85px;">BSNL</th>
                                    <th style="min-width: 130px;">Selected RMS SIM</th>
                                    <th style="min-width: 120px;">Telemetry Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">1</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Shendurjan Bhag 2
                                        <div class="small text-muted fw-normal">Sindkhed Raja (Buldhana)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Eknath Shriram Shingne</div>
                                        <small class="text-primary font-monospace">#3743511211</small> &bull; <small class="text-muted">9579849277</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-good"><i class="bi bi-reception-3"></i> Good</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-jio"><i class="bi bi-sim-fill"></i> Jio M2M 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">2</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Kambleshwar
                                        <div class="small text-muted fw-normal">Baramati Rural (Baramati)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Bhagwan Gulabrao Khalate</div>
                                        <small class="text-primary font-monospace">#3779181521</small> &bull; <small class="text-muted">9922845476</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-airtel"><i class="bi bi-sim-fill"></i> Airtel IoT 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">3</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Malwadi
                                        <div class="small text-muted fw-normal">Indapur (Baramati)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Navnath Pandit Raut</div>
                                        <small class="text-primary font-monospace">#MT44211019</small> &bull; <small class="text-muted">9822451230</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-good"><i class="bi bi-reception-3"></i> Good</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-jio"><i class="bi bi-sim-fill"></i> Jio M2M 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">4</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Navalwadi
                                        <div class="small text-muted fw-normal">Indapur (Baramati)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Hanmant Baban Tathe</div>
                                        <small class="text-primary font-monospace">#MT44203112</small> &bull; <small class="text-muted">9822156844</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-good"><i class="bi bi-reception-3"></i> Good</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-jio"><i class="bi bi-sim-fill"></i> Jio M2M 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">5</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Nimbhore
                                        <div class="small text-muted fw-normal">Indapur (Baramati)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Navnath Dattatray Deshmukh</div>
                                        <small class="text-primary font-monospace">#MT44192008</small> &bull; <small class="text-muted">9766541289</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-good"><i class="bi bi-reception-3"></i> Good</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-airtel"><i class="bi bi-sim-fill"></i> Airtel IoT 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">6</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Nimsakhar
                                        <div class="small text-muted fw-normal">Indapur (Baramati)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Dadaso Dashrath Kulkarni</div>
                                        <small class="text-primary font-monospace">#MT44205144</small> &bull; <small class="text-muted">9356353245</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-good"><i class="bi bi-reception-3"></i> Good</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-jio"><i class="bi bi-sim-fill"></i> Jio M2M 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">7</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Boribhal
                                        <div class="small text-muted fw-normal">Daund / Shirur (Baramati)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Dnyaneshwar Milind Phalke</div>
                                        <small class="text-primary font-monospace">#MT44211832</small> &bull; <small class="text-muted">7385414112</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-jio"><i class="bi bi-sim-fill"></i> Jio M2M 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                                <tr>
                                    <td class="sticky-col col-sr fw-bold text-muted">8</td>
                                    <td class="sticky-col col-phase fw-bold text-dark text-start">
                                        Lasurne
                                        <div class="small text-muted fw-normal">Walchandnagar (Baramati)</div>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark">Rajendra Pandharinath Dehade</div>
                                        <small class="text-primary font-monospace">#3779224891</small> &bull; <small class="text-muted">9822451902</small>
                                    </td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-reception-4"></i> Strong</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-good"><i class="bi bi-reception-3"></i> Good</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td class="text-center"><span class="sig-quality-pill sig-pill-excellent"><i class="bi bi-check-lg"></i> Yes</span></td>
                                    <td><span class="badge-carrier-jio"><i class="bi bi-sim-fill"></i> Jio M2M 4G</span></td>
                                    <td><span class="telemetry-status-pill"><span class="pulse-dot-online"></span> Live Online</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Footer section -->
            <section class="mt-4">
                <div class="container-fluid px-4">
                    <div class="row">
                        <footer class="footer-area py-3 w-100">
                            <p class="m-0 fw-semibold text-secondary small footer-text text-center text-md-start">
                                Copyright © <span id="year">2026</span> Maharashtra State Electricity Distribution Co. Ltd. (MSEDCL) — MTSKP Solar Scheme.
                                Vendor: <span class="text-primary fw-bold">SAI BABUJI PROJECTS PVT. LTD. (100036829)</span> &bull; Tender T-02. All rights reserved.
                            </p>
                        </footer>
                    </div>
                </div>
            </section>

        </div>



    <div class="modal fade" id="beneficiaryModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
                <div class="beneficiary-modal-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check fs-4"></i>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0" id="m_consumer_name">Beneficiary JSR Details</h5>
                            <small class="text-light" style="opacity: 0.85;">MSEDCL Mukhyamantri Saur Krushi Pump Yojana (MTSKP) &bull; Tender T-02</small>
                        </div>
                    </div>
                    <button type="button" class="btn text-white fs-4 p-0" data-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="beneficiary-modal-body">

                    <!-- Section 1: Farmer & Scheme Profile -->
                    <div class="modal-info-section">
                        <div class="modal-info-title">
                            <i class="bi bi-person-badge text-primary"></i> 1. Farmer Identity &amp; Administrative Office
                        </div>
                        <div class="modal-field-grid">
                            <div class="modal-field-item">
                                <span class="modal-field-label">Consumer Number</span>
                                <span class="modal-field-value text-primary" id="m_consumer_no">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Beneficiary Name</span>
                                <span class="modal-field-value text-dark" id="m_full_name">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Caste Category</span>
                                <span class="modal-field-value" id="m_category">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Pump Load Capacity</span>
                                <span class="modal-field-value text-success" id="m_pump_hp">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Zone &amp; Circle</span>
                                <span class="modal-field-value" id="m_zone_circle">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Sub-Division</span>
                                <span class="modal-field-value" id="m_sub_division">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Village Name</span>
                                <span class="modal-field-value" id="m_village">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Vendor Representative</span>
                                <span class="modal-field-value">SAI BABUJI PROJECTS (100036829)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Water Source & Technical Survey -->
                    <div class="modal-info-section">
                        <div class="modal-info-title">
                            <i class="bi bi-droplet-half text-cyan"></i> 2. Irrigation Source &amp; Site Feasibility
                        </div>
                        <div class="modal-field-grid">
                            <div class="modal-field-item">
                                <span class="modal-field-label">Surveyed Irrigation Source</span>
                                <span class="modal-field-value" id="m_source">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Head of Pump (Mtrs)</span>
                                <span class="modal-field-value" id="m_head">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Source Depth (Ft)</span>
                                <span class="modal-field-value" id="m_depth">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Source Width (Ft)</span>
                                <span class="modal-field-value" id="m_width">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Available Solar Array Space</span>
                                <span class="modal-field-value" id="m_space">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Distance from LT Line</span>
                                <span class="modal-field-value" id="m_lt_distance">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">GPS Geolocation (Lat / Long)</span>
                                <span class="modal-field-value">
                                    <a id="m_gps_link" href="#" target="_blank" class="geo-tag">
                                        <i class="bi bi-map-fill"></i> <span id="m_gps_coords">—</span>
                                    </a>
                                </span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Shadow Free Land</span>
                                <span class="modal-field-value text-success"><i class="bi bi-check-circle-fill"></i> Clear (No Obstruction)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Verification & Network Availability -->
                    <div class="modal-info-section">
                        <div class="modal-info-title">
                            <i class="bi bi-broadcast text-warning"></i> 3. Inspection Verification &amp; RMS Network Status
                        </div>
                        <div class="modal-field-grid">
                            <div class="modal-field-item">
                                <span class="modal-field-label">MSEDCL Officer In-Charge</span>
                                <span class="modal-field-value text-dark" id="m_msedcl_officer">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Person Present at Survey</span>
                                <span class="modal-field-value" id="m_person_present">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Alternate Mobile No.</span>
                                <span class="modal-field-value" id="m_alt_mobile">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">JSR Approval Date</span>
                                <span class="modal-field-value text-primary" id="m_approval_date">—</span>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Network Signal (Jio / Airtel / Vi / BSNL)</span>
                                <div class="net-chips-group mt-1" id="m_network_chips">
                                    <!-- Chips generated dynamically -->
                                </div>
                            </div>
                            <div class="modal-field-item">
                                <span class="modal-field-label">Current Pipeline Status</span>
                                <span class="modal-field-value text-primary fw-bold" id="m_status_badge">—</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-white border-top d-flex justify-content-between p-3">
                    <span class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i> Verified under MSEDCL MTSKP Joint Survey Guidelines
                    </span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary btn-sm px-3" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Print JSR Slip
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>



@include('component.footer')

<script>
        // Set dynamic current year
        const yearElem = document.getElementById("year");
        if (yearElem) {
            yearElem.textContent = new Date().getFullYear();
        }

        // Profile Modal Password toggle
        const changeBtn = document.getElementById("changePassBtn");
        const passFields = document.getElementById("passwordFields");
        const profileInfo = document.querySelector(".profile-info");
        const cancelBtn = document.getElementById("cancelPassBtn");

        if (changeBtn) {
            changeBtn.addEventListener("click", function () {
                passFields.style.display = "block";
                profileInfo.style.display = "none";
                changeBtn.style.display = "none";
            });
        }

        if (cancelBtn) {
            cancelBtn.addEventListener("click", function () {
                resetProfileModal();
            });
        }

        document.querySelectorAll(".password-toggle").forEach(icon => {
            icon.addEventListener("click", () => {
                const input = document.getElementById(icon.getAttribute("data-target"));
                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.remove("bi-eye-slash");
                    icon.classList.add("bi-eye");
                } else {
                    input.type = "password";
                    icon.classList.remove("bi-eye");
                    icon.classList.add("bi-eye-slash");
                }
            });
        });

        function resetProfileModal() {
            if (passFields) passFields.style.display = "none";
            if (profileInfo) profileInfo.style.display = "block";
            if (changeBtn) changeBtn.style.display = "block";
            const np = document.getElementById("newPass");
            const cp = document.getElementById("confirmPass");
            if (np) np.value = "";
            if (cp) cp.value = "";
        }

        // ===================================================
        // BENEFICIARY DETAIL MODAL POPUP FUNCTION
        // ===================================================
        function openBeneficiaryModal(consumerNo, name, category, pumpHp, zoneCircle, subDivision, village, source, head, depth, width, space, ltDist, coords, officer, personPresent, jio, airtel, vi, bsnl, altMobile, approvalDate, status) {
            document.getElementById('m_consumer_no').textContent = consumerNo;
            document.getElementById('m_consumer_name').textContent = name + " (" + consumerNo + ")";
            document.getElementById('m_full_name').textContent = name;
            document.getElementById('m_category').textContent = category;
            document.getElementById('m_pump_hp').textContent = pumpHp;
            document.getElementById('m_zone_circle').textContent = zoneCircle;
            document.getElementById('m_sub_division').textContent = subDivision;
            document.getElementById('m_village').textContent = village;
            document.getElementById('m_source').textContent = source;
            document.getElementById('m_head').textContent = head;
            document.getElementById('m_depth').textContent = depth;
            document.getElementById('m_width').textContent = width;
            document.getElementById('m_space').textContent = space;
            document.getElementById('m_lt_distance').textContent = ltDist;
            document.getElementById('m_gps_coords').textContent = coords;
            document.getElementById('m_gps_link').href = 'https://www.google.com/maps?q=' + coords.replace(/\s+/g, '');
            document.getElementById('m_msedcl_officer').textContent = officer;
            document.getElementById('m_person_present').textContent = personPresent;
            document.getElementById('m_alt_mobile').textContent = altMobile || 'N/A';
            document.getElementById('m_approval_date').textContent = approvalDate;
            document.getElementById('m_status_badge').textContent = status;

            // Generate Network Chips
            const netWrap = document.getElementById('m_network_chips');
            netWrap.innerHTML = `
                <span class="net-chip ${jio === 'Y' ? 'net-chip-yes' : 'net-chip-no'}">JIO ${jio === 'Y' ? '✓' : '✗'}</span>
                <span class="net-chip ${airtel === 'Y' ? 'net-chip-yes' : 'net-chip-no'}">AIRTEL ${airtel === 'Y' ? '✓' : '✗'}</span>
                <span class="net-chip ${vi === 'Y' ? 'net-chip-yes' : 'net-chip-no'}">VI ${vi === 'Y' ? '✓' : '✗'}</span>
                <span class="net-chip ${bsnl === 'Y' ? 'net-chip-yes' : 'net-chip-no'}">BSNL ${bsnl === 'Y' ? '✓' : '✗'}</span>
            `;

            $('#beneficiaryModal').modal('show');
        }

        // ===================================================
        // TAB FILTERING FOR TABLE 1
        // ===================================================
        function filterByTab(tab, btn) {
            if (btn) {
                document.querySelectorAll('.table-tab-pill').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            }

            const rows = document.querySelectorAll('#table-beneficiary-data tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                let show = true;
                const circle = row.getAttribute('data-circle') || '';
                const hp = row.getAttribute('data-hp') || '';
                const status = row.getAttribute('data-status') || '';

                if (tab === 'all') {
                    show = true;
                } else if (tab === 'baramati') {
                    show = circle.includes('BARAMATI');
                } else if (tab === 'buldhana') {
                    show = circle.includes('BULDHANA');
                } else if (tab === '3hp') {
                    show = hp === '3';
                } else if (tab === '5hp') {
                    show = hp === '5';
                } else if (tab === 'submitted') {
                    show = status.includes('SUBMITTED');
                }

                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            const countElem = document.getElementById('totalFilteredRecords');
            if (countElem) {
                countElem.textContent = visibleCount + ' Beneficiaries';
            }
        }

        // Dropdown Filtering for Table 1
        function applyBeneficiaryFilters() {
            const circleVal = document.getElementById('circleFilter1').value.toUpperCase();
            const hpVal = document.getElementById('hpFilter1').value;
            const searchVal = document.getElementById('searchTable1').value.toLowerCase();

            const rows = document.querySelectorAll('#table-beneficiary-data tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const circle = (row.getAttribute('data-circle') || '').toUpperCase();
                const hp = row.getAttribute('data-hp') || '';
                const text = row.innerText.toLowerCase();

                const matchCircle = !circleVal || circle.includes(circleVal);
                const matchHp = !hpVal || hp === hpVal;
                const matchSearch = !searchVal || text.includes(searchVal);

                const show = matchCircle && matchHp && matchSearch;
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            const countElem = document.getElementById('totalFilteredRecords');
            if (countElem) {
                countElem.textContent = visibleCount + ' Beneficiaries';
            }
        }

        // ===================================================
        // LIVE SEARCH FOR TABLES 1, 2, 3, 4
        // ===================================================
        document.getElementById('searchTable1')?.addEventListener('keyup', applyBeneficiaryFilters);

        document.getElementById('searchTable2')?.addEventListener('keyup', function () {
            filterGenericTable('table-circle-progress-data', this.value.toLowerCase());
        });

        document.getElementById('searchTable3')?.addEventListener('keyup', function () {
            filterGenericTable('table-hydro-data', this.value.toLowerCase());
        });

        document.getElementById('searchTable4')?.addEventListener('keyup', function () {
            filterGenericTable('table-network-data', this.value.toLowerCase());
        });

        function filterGenericTable(tableId, query) {
            const table = document.getElementById(tableId);
            if (!table) return;
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }

        // ===================================================
        // CSV EXPORT FUNCTION
        // ===================================================
        function exportTableToCSV(tableId, filename) {
            const table = document.getElementById(tableId);
            if (!table) return;
            let csv = [];
            const rows = table.querySelectorAll('tr');

            rows.forEach(row => {
                if (row.style.display === 'none') return;
                let rowData = [];
                const cols = row.querySelectorAll('th, td');
                cols.forEach(col => {
                    let text = col.innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/\s+/g, ' ').trim();
                    rowData.push('"' + text.replace(/"/g, '""') + '"');
                });
                if (rowData.length > 0) csv.push(rowData.join(','));
            });

            const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv.join('\n'));
            const link = document.createElement('a');
            link.setAttribute('href', csvContent);
            link.setAttribute('download', filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // ===================================================
        // INITIALIZE CHART.JS VISUALIZATIONS
        // ===================================================
        document.addEventListener("DOMContentLoaded", function () {

            // 1. Month-Wise Trending Bar Chart & Division Switcher
            const divisionCtx = document.getElementById('divisionJsrBarChart');
            let mainTrendChart = null;

            const chartDataConfig = {
                // 12 Months Trend (FY 2025-26) - Default
                month: {
                    title: "Monthly Solar Pump Installation & Survey Trend",
                    subtitle: "Month-on-Month Execution Run-Rate vs Survey Velocity & Installation Trend (FY 2025-26)",
                    badge: '<i class="bi bi-graph-up-arrow me-1"></i>+18.4% MoM',
                    stats: [
                        { label: "Total Installed (YTD)", val: "2,810 Units", class: "stat-val-blue" },
                        { label: "Peak Execution Month", val: "Oct (460 Units)", class: "stat-val-dark" },
                        { label: "Avg. Monthly Run-Rate", val: "345 Pumps/Mo", class: "stat-val-orange" },
                        { label: "Current Trend Momentum", val: '<i class="bi bi-arrow-up-right me-1"></i>Accelerating', color: "#10b981" }
                    ],
                    labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'],
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Monthly Target (Allotted)',
                            data: [320, 360, 400, 420, 450, 460, 480, 440, 410, 390, 370, 350],
                            backgroundColor: '#bfdbfe',
                            borderRadius: 4,
                            barPercentage: 0.8,
                            order: 2
                        },
                        {
                            type: 'bar',
                            label: 'JSR Surveys Done',
                            data: [280, 330, 375, 395, 430, 445, 470, 415, 385, 360, 340, 320],
                            backgroundColor: '#2563eb',
                            borderRadius: 4,
                            barPercentage: 0.8,
                            order: 2
                        },
                        {
                            type: 'bar',
                            label: 'Pumps Installed & Commissioned',
                            data: [210, 270, 320, 350, 390, 410, 460, 395, 360, 330, 310, 290],
                            backgroundColor: '#10b981',
                            borderRadius: 4,
                            barPercentage: 0.8,
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Installation Growth Trend',
                            data: [210, 270, 320, 350, 390, 410, 460, 395, 360, 330, 310, 290],
                            borderColor: '#f59e0b',
                            borderWidth: 2.8,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#f59e0b',
                            pointBorderWidth: 2,
                            pointRadius: 3.5,
                            pointHoverRadius: 6,
                            tension: 0.35,
                            fill: false,
                            order: 1
                        }
                    ],
                    yMax: 550,
                    showTrendLineLeg: true
                },

                // Last 6 Months (Zoomed-in Focus)
                '6m': {
                    title: "Last 6 Months Installation & Survey Velocity",
                    subtitle: "H2 Progress, Execution Ramp-up & Solar Pump Commissioning Trend",
                    badge: '<i class="bi bi-lightning-charge-fill me-1"></i>H2 Acceleration',
                    stats: [
                        { label: "H2 Total Installed", val: "2,375 Units", class: "stat-val-blue" },
                        { label: "Best Performing Month", val: "Oct (460 Units)", class: "stat-val-dark" },
                        { label: "Recent Run-Rate", val: "396 Pumps/Mo", class: "stat-val-orange" },
                        { label: "Target Compliance", val: '<i class="bi bi-check-circle me-1"></i>94.8%', color: "#10b981" }
                    ],
                    labels: ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Monthly Target (Allotted)',
                            data: [400, 420, 450, 460, 480, 440],
                            backgroundColor: '#bfdbfe',
                            borderRadius: 4,
                            barPercentage: 0.8,
                            order: 2
                        },
                        {
                            type: 'bar',
                            label: 'JSR Surveys Done',
                            data: [375, 395, 430, 445, 470, 415],
                            backgroundColor: '#2563eb',
                            borderRadius: 4,
                            barPercentage: 0.8,
                            order: 2
                        },
                        {
                            type: 'bar',
                            label: 'Pumps Installed & Commissioned',
                            data: [320, 350, 390, 410, 460, 395],
                            backgroundColor: '#10b981',
                            borderRadius: 4,
                            barPercentage: 0.8,
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Installation Growth Trend',
                            data: [320, 350, 390, 410, 460, 395],
                            borderColor: '#f59e0b',
                            borderWidth: 3,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#f59e0b',
                            pointBorderWidth: 2,
                            pointRadius: 4.5,
                            pointHoverRadius: 7,
                            tension: 0.35,
                            fill: false,
                            order: 1
                        }
                    ],
                    yMax: 550,
                    showTrendLineLeg: true
                },

                // Circle & Division Wise
                division: {
                    title: "MSEDCL Circle & Division JSR Progress",
                    subtitle: "Allotted Targets vs Joint Surveys Conducted vs Pumps Installed (Division-Wise)",
                    badge: '<i class="bi bi-geo-alt-fill me-1"></i>8 Divisions',
                    stats: [
                        { label: "Baramati Circle", val: "1,650 Done", class: "stat-val-blue" },
                        { label: "Buldhana Circle", val: "1,020 Done", class: "stat-val-dark" },
                        { label: "Other Circles", val: "758 Done", class: "stat-val-orange" },
                        { label: "Leading Division", val: "Indapur (480)", color: "#10b981" }
                    ],
                    labels: ['Baramati (R)', 'Indapur', 'Walchandnagar', 'Shindkhed', 'Mehkar', 'Lonar', 'Daund', 'Karmala'],
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Allotted Target',
                            data: [580, 650, 610, 420, 410, 290, 480, 410],
                            backgroundColor: '#bfdbfe',
                            borderRadius: 4,
                            barPercentage: 0.8
                        },
                        {
                            type: 'bar',
                            label: 'JSR Survey Done',
                            data: [530, 590, 530, 390, 370, 260, 420, 338],
                            backgroundColor: '#2563eb',
                            borderRadius: 4,
                            barPercentage: 0.8
                        },
                        {
                            type: 'bar',
                            label: 'Pump Installed',
                            data: [410, 460, 380, 270, 255, 180, 295, 230],
                            backgroundColor: '#10b981',
                            borderRadius: 4,
                            barPercentage: 0.8
                        }
                    ],
                    yMax: 700,
                    showTrendLineLeg: false
                }
            };

            function initMainTrendChart() {
                if (!divisionCtx) return;
                const cfg = chartDataConfig.month;

                mainTrendChart = new Chart(divisionCtx, {
                    type: 'bar',
                    data: {
                        labels: cfg.labels,
                        datasets: cfg.datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        scales: {
                            y: {
                                min: 0,
                                max: cfg.yMax,
                                ticks: {
                                    font: { size: 10, family: 'Poppins', weight: '500' },
                                    color: '#737B8B'
                                },
                                grid: { color: '#f1f5f9', drawBorder: false }
                            },
                            x: {
                                ticks: {
                                    font: { size: 10, family: 'Poppins', weight: '500' },
                                    color: '#737B8B'
                                },
                                grid: { display: false, drawBorder: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0b1f48',
                                padding: 10,
                                cornerRadius: 8,
                                titleFont: { size: 11, family: 'Poppins', weight: '700' },
                                bodyFont: { size: 11, family: 'Poppins', weight: '500' }
                            }
                        }
                    }
                });
            }

            window.switchMainChart = function (mode) {
                if (!mainTrendChart || !chartDataConfig[mode]) return;
                const cfg = chartDataConfig[mode];

                // Update Buttons
                ['btnTrendMonth', 'btnTrend6M', 'btnTrendDivision'].forEach(id => {
                    const btn = document.getElementById(id);
                    if (btn) btn.classList.remove('active');
                });
                if (mode === 'month') document.getElementById('btnTrendMonth')?.classList.add('active');
                if (mode === '6m') document.getElementById('btnTrend6M')?.classList.add('active');
                if (mode === 'division') document.getElementById('btnTrendDivision')?.classList.add('active');

                // Update Titles & Badge
                const titleElem = document.getElementById('mainTrendChartTitle');
                if (titleElem) titleElem.textContent = cfg.title;

                const subElem = document.getElementById('mainTrendChartSubtitle');
                if (subElem) subElem.textContent = cfg.subtitle;

                const badgeElem = document.getElementById('trendBadge');
                if (badgeElem) badgeElem.innerHTML = cfg.badge;

                // Update Stats
                cfg.stats.forEach((s, idx) => {
                    const lElem = document.getElementById('statLbl' + (idx + 1));
                    const vElem = document.getElementById('statVal' + (idx + 1));
                    if (lElem) lElem.textContent = s.label;
                    if (vElem) {
                        vElem.innerHTML = s.val;
                        vElem.className = 'pipeline-stat-val ' + (s.class || '');
                        if (s.color) vElem.style.color = s.color;
                        else vElem.style.color = '';
                    }
                });

                // Update Legend item for line
                const lineLeg = document.getElementById('legTrendLineItem');
                if (lineLeg) lineLeg.style.display = cfg.showTrendLineLeg ? 'flex' : 'none';

                // Update Chart
                mainTrendChart.data.labels = cfg.labels;
                mainTrendChart.data.datasets = cfg.datasets;
                mainTrendChart.options.scales.y.max = cfg.yMax;
                mainTrendChart.update();
            };

            initMainTrendChart();

            // 2. Pump Capacity Load Donut Chart
            const pumpDonutCtx = document.getElementById('pumpCapacityDonutChart');
            if (pumpDonutCtx) {
                new Chart(pumpDonutCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['3 HP Pumps', '5 HP Pumps', '7.5 HP Pumps'],
                        datasets: [{
                            data: [2470, 1120, 260],
                            backgroundColor: ['#0284c7', '#2563eb', '#7c3aed'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0b1f48',
                                padding: 8,
                                cornerRadius: 6,
                                callbacks: {
                                    label: function (context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = ((context.parsed / total) * 100).toFixed(1);
                                        return ` ${context.label}: ${context.parsed} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 3. Irrigation Water Source (Doughnut)
            const waterCtx = document.getElementById('waterSourceChart');
            if (waterCtx) {
                new Chart(waterCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Open Well', 'Borewell', 'Farm Pond', 'River/Canal'],
                        datasets: [{
                            data: [2544, 737, 102, 45],
                            backgroundColor: ['#2563eb', '#f59e0b', '#10b981', '#06b6d4'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0b1f48',
                                padding: 8,
                                callbacks: {
                                    label: function (c) {
                                        return ` ${c.label}: ${c.parsed} sites`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 4. Telecom Signal Availability (Horizontal Bar)
            const telecomCtx = document.getElementById('telecomSignalChart');
            if (telecomCtx) {
                new Chart(telecomCtx, {
                    type: 'bar',
                    indexAxis: 'y',
                    data: {
                        labels: ['Jio 4G', 'Airtel 4G', 'Vi 4G', 'BSNL'],
                        datasets: [{
                            label: 'Signal Available %',
                            data: [94.2, 82.5, 64.8, 41.2],
                            backgroundColor: ['#0f172a', '#dc2626', '#f59e0b', '#2563eb'],
                            borderRadius: 4,
                            barPercentage: 0.65
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                min: 0,
                                max: 100,
                                ticks: {
                                    callback: v => v + '%',
                                    font: { size: 9.5, family: 'Poppins' },
                                    color: '#737B8B'
                                },
                                grid: { color: '#f1f5f9', drawBorder: false }
                            },
                            y: {
                                ticks: { font: { size: 10, family: 'Poppins', weight: '600' }, color: '#334155' },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0b1f48',
                                callbacks: {
                                    label: c => ` Coverage: ${c.parsed.x}% of Surveyed Sites`
                                }
                            }
                        }
                    }
                });
            }

            // 5. Social Category Inclusion (Doughnut)
            const catCtx = document.getElementById('categoryDonutChart');
            if (catCtx) {
                new Chart(catCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['General', 'OBC', 'SC', 'ST'],
                        datasets: [{
                            data: [1851, 891, 411, 275],
                            backgroundColor: ['#2563eb', '#f59e0b', '#7c3aed', '#10b981'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0b1f48',
                                padding: 8,
                                callbacks: {
                                    label: function (c) {
                                        const total = c.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = ((c.parsed / total) * 100).toFixed(1);
                                        return ` ${c.label}: ${c.parsed} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

        });

</script>