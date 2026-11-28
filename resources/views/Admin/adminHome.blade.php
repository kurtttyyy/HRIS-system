<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>PeopleHub - HR Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <style>
    body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; transition: margin-left 0.3s ease; }
    main { transition: margin-left 0.3s ease; }
    aside ~ main { margin-left: 16rem; }
    .admin-display {
      font-family: "Arial Black", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      letter-spacing: 0;
    }
    .admin-kicker {
      letter-spacing: 0.22em;
    }
    @media (max-width: 767px) {
      .admin-home-content {
        padding: 0.75rem !important;
        padding-top: 0.75rem !important;
      }
      .admin-command-header {
        border-radius: 1.25rem;
        padding: 1rem;
      }
      .admin-command-header .admin-kicker {
        padding: 0.25rem 0.55rem;
        font-size: 0.6rem;
      }
      .admin-command-header .admin-display {
        font-size: 1.7rem;
        line-height: 1.18;
      }
      .admin-command-header > .relative {
        gap: 1rem;
      }
      .admin-command-header > .relative > div:first-child {
        gap: 0.75rem;
      }
      .quick-actions-section {
        border-radius: 1.25rem !important;
        padding: 1rem !important;
      }
      .quick-actions-section > div:first-child {
        gap: 0.35rem;
      }
      .quick-actions-section h2 {
        margin-top: 0.35rem !important;
        font-size: 1.25rem !important;
        line-height: 1.3 !important;
      }
      .quick-actions-section > div:first-child > p {
        font-size: 0.75rem !important;
      }
      .quick-actions-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 0.75rem !important;
        margin-top: 1rem !important;
      }
      .quick-action-card {
        min-height: 8.75rem;
        border-radius: 1rem !important;
        padding: 0.875rem !important;
      }
      .quick-action-card > div:first-child {
        width: 2.5rem !important;
        height: 2.5rem !important;
        border-radius: 0.75rem !important;
      }
      .quick-action-card > div:first-child i {
        font-size: 1rem !important;
      }
      .quick-action-card h3 {
        margin-top: 0.8rem !important;
        font-size: 0.875rem !important;
        line-height: 1.25 !important;
      }
      .quick-action-card p {
        display: none;
      }
    }
    .dashboard-reveal {
      opacity: 0;
      transform: translateY(18px);
      transition: opacity 0.28s ease, transform 0.28s ease;
      will-change: opacity, transform;
    }
    .dashboard-reveal.reveal-from-top {
      transform: translateY(-18px);
    }
    .dashboard-reveal.is-visible {
      animation: dashboard-fade-up 0.42s cubic-bezier(0.22, 0.9, 0.2, 1) forwards;
      animation-delay: var(--dashboard-delay, 0ms);
    }
    .dashboard-card-motion {
      transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease, background-color 0.24s ease;
    }
    .dashboard-card-motion:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 26px rgba(15, 23, 42, 0.09);
    }
    .dashboard-icon-pop {
      animation: dashboard-pop-in 0.65s cubic-bezier(0.22, 0.9, 0.2, 1) both;
      animation-delay: var(--dashboard-delay, 0ms);
    }
    .dashboard-focus-pulse {
      animation: none;
    }
    .dashboard-progress-fill {
      transform-origin: left center;
      transform: scaleX(0);
      transition: transform 0.28s ease;
      will-change: transform;
    }
    .dashboard-progress-fill.is-visible {
      animation: dashboard-progress-grow 0.5s cubic-bezier(0.22, 0.9, 0.2, 1) both;
      animation-delay: var(--dashboard-delay, 90ms);
    }
    .dashboard-table-row {
      transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }
    .dashboard-table-row:hover {
      transform: translateX(4px);
      box-shadow: inset 3px 0 0 rgba(16, 185, 129, 0.55);
    }
    [data-recent-employees-card] {
      background: linear-gradient(145deg, #f0fdf9 0, #fff 210px);
      box-shadow: 0 16px 48px -32px rgba(15, 118, 110, .35);
    }
    .employee-directory-link {
      display: inline-flex; align-items: center; gap: 9px; flex-shrink: 0;
      border: 1px solid #cce7df; border-radius: 14px; padding: 11px 15px;
      background: #fff; color: #047857; font-size: 12px; font-weight: 700;
      transition: background .2s, box-shadow .2s;
    }
    .employee-directory-link:hover { background: #ecfdf5; box-shadow: 0 4px 12px #064e3b0d; }
    .recent-employee-row { animation: employee-row-arrive .45s ease both; animation-delay: var(--row-delay, 0ms); }
    .recent-employee-row td { transition: background .2s; }
    .recent-employee-row:hover td, .recent-employee-row:focus-within td { background: #f0fdf9; }
    .recent-employee-row:focus-within { box-shadow: inset 3px 0 #059669; }
    .employee-profile-link { color: #0f172a; text-decoration: none; border-radius: 4px; }
    .employee-profile-link:hover { color: #047857; }
    .employee-profile-link:focus-visible, .employee-directory-link:focus-visible { outline: 3px solid #10b981; outline-offset: 5px; }
    .recent-employee-avatar { box-shadow: 0 4px 10px -4px #2563eb60; transition: transform .25s, box-shadow .25s; }
    .recent-employee-row:hover .recent-employee-avatar { transform: scale(1.08) rotate(-3deg); box-shadow: 0 6px 14px -5px #2563eb80; }
    @keyframes employee-row-arrive { from { opacity: 0; } to { opacity: 1; } }
    @media (max-width: 640px) {
      [data-recent-employees-card] { padding: 16px; border-radius: 24px; }
      .employee-directory-link { padding: 9px 12px; }
    }
    @media (prefers-reduced-motion: reduce) {
      .recent-employee-row { animation: none; }
      .recent-employee-row td, .recent-employee-avatar, .employee-directory-link { transition: none; }
      .recent-employee-row:hover .recent-employee-avatar { transform: none; }
    }
    .home-leave-approve-out {
      animation: home-leave-approve-out 0.48s cubic-bezier(0.2, 0.9, 0.2, 1) forwards;
      pointer-events: none;
    }
    .home-leave-decline-out {
      animation: home-leave-decline-out 0.5s cubic-bezier(0.22, 0.8, 0.24, 1) forwards;
      pointer-events: none;
    }
    .home-leave-approve-out::after,
    .home-leave-decline-out::after {
      border-radius: inherit;
      content: "";
      inset: 0;
      pointer-events: none;
      position: absolute;
    }
    .home-leave-approve-out::after {
      animation: home-leave-approve-glow 0.48s ease-out forwards;
      box-shadow: inset 0 0 0 2px rgba(16, 185, 129, 0.45);
    }
    .home-leave-decline-out::after {
      animation: home-leave-decline-glow 0.5s ease-out forwards;
      box-shadow: inset 0 0 0 2px rgba(244, 63, 94, 0.34);
    }
    .home-leave-enter {
      animation: home-leave-enter-up 0.36s cubic-bezier(0.2, 0.85, 0.22, 1) both;
    }
    [data-recent-employees-card].is-loading {
      opacity: 0.62;
      transform: translateY(4px);
      pointer-events: none;
    }
    .recent-employees-swap-in {
      animation: recent-employees-swap-in 0.32s cubic-bezier(0.2, 0.85, 0.22, 1) both;
    }
    @keyframes dashboard-fade-up {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes dashboard-pop-in {
      0% {
        opacity: 0;
        transform: scale(0.82) rotate(-4deg);
      }
      100% {
        opacity: 1;
        transform: scale(1) rotate(0);
      }
    }
    @keyframes dashboard-soft-pulse {
      0%, 100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.24);
      }
      50% {
        box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
      }
    }
    @keyframes dashboard-progress-grow {
      from { transform: scaleX(0); }
      to { transform: scaleX(1); }
    }
    @keyframes home-leave-approve-out {
      0% {
        opacity: 1;
        transform: translateY(0) scale(1);
        background-color: rgba(248, 250, 252, 0.7);
      }
      45% {
        opacity: 1;
        transform: translateY(-8px) scale(1.01);
        background-color: rgba(236, 253, 245, 0.96);
      }
      100% {
        opacity: 0;
        transform: translateY(-18px) scale(0.96);
        background-color: rgba(236, 253, 245, 0.7);
      }
    }
    @keyframes home-leave-decline-out {
      0% {
        opacity: 1;
        transform: translateX(0) scale(1);
        background-color: rgba(248, 250, 252, 0.7);
      }
      24% {
        transform: translateX(-7px) rotate(-0.45deg);
        background-color: rgba(255, 241, 242, 0.95);
      }
      48% {
        opacity: 1;
        transform: translateX(5px) rotate(0.35deg);
      }
      100% {
        opacity: 0;
        transform: translateX(24px) scale(0.96);
        background-color: rgba(255, 241, 242, 0.7);
      }
    }
    @keyframes home-leave-approve-glow {
      from { opacity: 0.95; }
      to { opacity: 0; }
    }
    @keyframes home-leave-decline-glow {
      from { opacity: 0.9; }
      to { opacity: 0; }
    }
    @keyframes home-leave-enter-up {
      0% {
        opacity: 0;
        transform: translateY(18px) scale(0.98);
      }
      100% {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    @keyframes recent-employees-swap-in {
      0% {
        opacity: 0;
        transform: translateY(12px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @media (prefers-reduced-motion: reduce) {
      .dashboard-reveal,
      .dashboard-icon-pop,
      .dashboard-focus-pulse,
      .dashboard-progress-fill,
      .home-leave-approve-out,
      .home-leave-decline-out,
      .home-leave-enter,
      .recent-employees-swap-in,
      .home-leave-approve-out::after,
      .home-leave-decline-out::after {
        animation: none;
        opacity: 1;
        transform: none;
      }
      .dashboard-card-motion,
      .dashboard-table-row {
        transition: none;
      }
      .dashboard-card-motion:hover,
      .dashboard-table-row:hover {
        transform: none;
      }
    }
  </style>
</head>
<body class="bg-[radial-gradient(circle_at_top,_#f8fafc,_#eef2ff_40%,_#f8fafc_100%)] text-slate-900">
@php
  $employeeChange = (float) ($monthlyEmployeePercentChange ?? 0);
  $employeeChangeDirection = $employeeChange > 0 ? 'up' : ($employeeChange < 0 ? 'down' : 'flat');
  $employeeChangeClass = $employeeChangeDirection === 'up'
    ? 'text-emerald-300'
    : ($employeeChangeDirection === 'down' ? 'text-rose-300' : 'text-slate-300');
  $employeeChangeArrow = $employeeChangeDirection === 'up'
    ? '↑'
    : ($employeeChangeDirection === 'down' ? '↓' : '→');
  $employeeChangeSign = $employeeChange > 0 ? '+' : '';
  $totalDepartmentEmployees = max((int) ($departments->sum('count') ?? 0), 1);
@endphp

<div class="flex min-h-screen">
  @include('components.adminSideBar')

  <main class="flex-1 ml-16 transition-all duration-300">
    @include('components.adminHeader.dashboardHeader', ['compactMobileHeader' => true])

    <div class="admin-home-content space-y-6 p-4 pt-20 md:p-8">
      <section class="admin-command-header dashboard-reveal relative overflow-hidden rounded-[2rem] border border-slate-200 bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 px-6 py-6 text-white shadow-[0_24px_60px_rgba(15,23,42,0.18)] md:px-8">
        <div class="absolute -left-10 top-4 h-28 w-28 rounded-full bg-emerald-400/15 blur-3xl"></div>
        <div class="absolute right-10 top-0 h-24 w-24 rounded-full bg-sky-300/15 blur-3xl"></div>

        <div class="relative grid gap-6 xl:grid-cols-[1.5fr_0.8fr] xl:items-end">
          <div class="space-y-4">
            <div class="admin-kicker inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-3 py-1 text-xs font-semibold uppercase text-emerald-100">
              Admin Command Center
            </div>
            <div>
              <h1 class="admin-display max-w-3xl text-3xl leading-tight text-white md:text-4xl">Lead hiring, leave requests, and approvals from one dashboard.</h1>
              <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-200">
                Watch workforce changes, review urgent requests, and move quickly between the HR tasks that matter most today.
              </p>
            </div>

            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
              <div class="dashboard-card-motion dashboard-reveal rounded-[1.35rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-sm" style="--dashboard-delay: 30ms;">
                <p class="admin-kicker text-[11px] font-semibold uppercase text-slate-300">Employees</p>
                <p class="admin-display mt-2 text-3xl text-white">{{ number_format($totalEmployeeCount ?? 0) }}</p>
                <p class="mt-1 text-xs {{ $employeeChangeClass }}">{{ $employeeChangeArrow }} {{ $employeeChangeSign }}{{ number_format($employeeChange, 1) }}% this month</p>
              </div>
              <div class="dashboard-card-motion dashboard-reveal rounded-[1.35rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-sm" style="--dashboard-delay: 60ms;">
                <p class="admin-kicker text-[11px] font-semibold uppercase text-slate-300">On Leave</p>
                <p class="admin-display mt-2 text-3xl text-white">{{ number_format($onLeaveTodayCount ?? 0) }}</p>
                <p class="mt-1 text-xs text-amber-200">{{ number_format($pendingLeaveRequestCount ?? 0) }} pending requests</p>
              </div>
              <div class="dashboard-card-motion dashboard-reveal rounded-[1.35rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-sm" style="--dashboard-delay: 90ms;">
                <p class="admin-kicker text-[11px] font-semibold uppercase text-slate-300">Open Roles</p>
                <p class="admin-display mt-2 text-3xl text-white">{{ number_format($openPositionsCount ?? 0) }}</p>
                <p class="mt-1 text-xs text-sky-200">{{ number_format($openPositionApplicationsCount ?? 0) }} applications</p>
              </div>
              <div class="dashboard-card-motion dashboard-reveal rounded-[1.35rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-sm" style="--dashboard-delay: 120ms;">
                <p class="admin-kicker text-[11px] font-semibold uppercase text-slate-300">Departments</p>
                <p class="admin-display mt-2 text-3xl text-white">{{ number_format($departments->count() ?? 0) }}</p>
                <p class="mt-1 text-xs text-emerald-200">Active workforce groups</p>
              </div>
            </div>
          </div>

          <div class="dashboard-reveal rounded-[1.5rem] border border-white/10 bg-white/10 p-4 backdrop-blur-sm" style="--dashboard-delay: 80ms;">
            <div class="flex items-center justify-between gap-3">
              <div>
                <p class="admin-kicker text-xs font-semibold uppercase text-emerald-100">Today's Focus</p>
                <h2 class="admin-display mt-1 text-xl text-white">Items needing attention</h2>
              </div>
              <div class="dashboard-icon-pop dashboard-focus-pulse flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-emerald-100" style="--dashboard-delay: 110ms;">
                <i class="fa-solid fa-list-check"></i>
              </div>
            </div>
            <div class="mt-5 space-y-3">
              <div class="dashboard-card-motion flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3"><div><p class="text-sm font-semibold text-white">Pending leave approvals</p><p class="text-xs text-slate-300">Requests waiting for admin action</p></div><span class="rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-700">{{ number_format($pendingLeaveRequestCount ?? 0) }}</span></div>
              <div class="dashboard-card-motion flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3"><div><p class="text-sm font-semibold text-white">Active hiring pipeline</p><p class="text-xs text-slate-300">Applicants attached to open roles</p></div><span class="rounded-full bg-sky-100 px-3 py-1 text-sm font-semibold text-sky-700">{{ number_format($openPositionApplicationsCount ?? 0) }}</span></div>
              <div class="dashboard-card-motion flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3"><div><p class="text-sm font-semibold text-white">Department coverage</p><p class="text-xs text-slate-300">Teams currently represented</p></div><span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-700">{{ number_format($departments->count() ?? 0) }}</span></div>
            </div>
          </div>
        </div>
      </section>

      <figure class="m-0 min-w-0 rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm md:p-8">
        <figcaption class="flex items-start gap-4">
          <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700" aria-hidden="true">
            <i class="fa-solid fa-chart-line"></i>
          </span>
          <div class="min-w-0">
            <h2 class="admin-display text-xl leading-tight text-slate-900 lg:text-2xl">Monthly workforce activity</h2>
            <p class="mt-2 text-sm leading-5 text-slate-600">Employee registrations, resignations, and job applications in {{ $employeeAccountChartYear }}.</p>
          </div>
        </figcaption>

        @php
          $activitySeries = [
              'accounts' => ['New employee accounts', '#3730a3', null],
              'resignations' => ['Resignations', '#b91c1c', '8 4'],
              'applications' => ['Job applications', '#047857', '2 4'],
          ];
          $accountChartStep = max(1, (int) ceil(max(array_map('max', $monthlyActivity)) / 4));
          $accountChartMax = $accountChartStep * 4;
          $accountChartPoints = [];
          $accountChartMonths = array_keys($monthlyActivity['accounts']);
          $activityTooltips = [];
          $latestAccountCount = null;
          $latestAccountY = null;
          foreach ($monthlyActivity as $series => $counts) {
              foreach ($accountChartMonths as $index => $month) {
                  if ($counts[$month] !== null) {
                      $accountChartPoints[$series][$month] = [5 + $index * 10, 100 - ($counts[$month] / $accountChartMax * 100)];
                  }
              }
          }
          if (!empty($accountChartPoints['accounts'])) {
              $latestMonth = array_key_last($accountChartPoints['accounts']);
              $latestAccountCount = $monthlyActivity['accounts'][$latestMonth];
              $latestAccountY = $accountChartPoints['accounts'][$latestMonth][1];
          }
          foreach ($accountChartMonths as $month) {
              $lines = ["{$month} {$employeeAccountChartYear}"];
              foreach ($activitySeries as $series => [$label]) {
                  $count = $monthlyActivity[$series][$month];
                  if ($count === null) {
                      continue;
                  }
                  $lines[] = $label.': '.number_format($count);
              }
              $days = $dailyActivity[$month] ?? [];
              ksort($days);
              foreach ($days as $date => $counts) {
                  $dailyCounts = [];
                  foreach ($counts as $series => $count) {
                      $dailyCounts[] = number_format($count).' '.strtolower($activitySeries[$series][0]);
                  }
                  $lines[] = \Illuminate\Support\Carbon::parse($date)->format('M j, Y').' — '.implode(', ', $dailyCounts);
              }
              $activityTooltips[$month] = implode("\n", $lines);
          }
        @endphp
        <ul class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-xs font-medium text-slate-700">
          @foreach($activitySeries as [$label, $color, $dash])
            <li class="flex items-center gap-2">
              <svg width="24" height="8" aria-hidden="true">
                <line x1="1" x2="23" y1="4" y2="4" stroke="{{ $color }}" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="{{ $dash ?? 'none' }}" />
              </svg>
              {{ $label }}
            </li>
          @endforeach
        </ul>
        <div class="mt-4 overflow-x-auto rounded-2xl border border-slate-200 bg-slate-50 px-4 pt-6 pb-4 sm:px-5" aria-hidden="true">
          <div class="grid min-w-[28rem] grid-cols-[minmax(0,1fr)_auto]">
            <div class="relative h-56 border-r border-b border-slate-600 sm:h-64">
              <svg class="absolute inset-0 h-full w-full overflow-visible" viewBox="0 0 120 100" preserveAspectRatio="none" focusable="false">
                <defs>
                  <pattern id="employee-accounts-grid" width="2" height="5" patternUnits="userSpaceOnUse">
                    <path d="M 2 0 H 0 V 5" fill="none" stroke="#e2e8f0" vector-effect="non-scaling-stroke" />
                  </pattern>
                </defs>
                <rect width="120" height="100" fill="url(#employee-accounts-grid)" />
                @foreach([0, 25, 50, 75, 100] as $gridLine)
                  <line x1="0" x2="120" y1="{{ $gridLine }}" y2="{{ $gridLine }}" stroke="#cbd5e1" vector-effect="non-scaling-stroke" />
                @endforeach
                @for($column = 0; $column < 120; $column += 10)
                  <line x1="{{ $column }}" x2="{{ $column }}" y1="0" y2="100" stroke="#cbd5e1" vector-effect="non-scaling-stroke" />
                @endfor
                @foreach($activitySeries as $series => [$label, $color, $dash])
                  @php
                    $points = $accountChartPoints[$series] ?? [];
                  @endphp
                  @if(count($points) > 1)
                    <polyline points="{{ implode(' ', array_map(fn ($point) => implode(',', $point), $points)) }}" fill="none" stroke="{{ $color }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="{{ $dash ?? 'none' }}" vector-effect="non-scaling-stroke" />
                  @endif
                @endforeach
              </svg>
              @foreach($activitySeries as $series => [$label, $color, $dash])
                @foreach($accountChartPoints[$series] ?? [] as $month => [$x, $y])
                  <span class="group absolute grid h-5 w-5 -translate-x-1/2 -translate-y-1/2 place-items-center"
                        style="left: {{ $x / 120 * 100 }}%; top: {{ $y }}%;"
                        title="{{ $activityTooltips[$month] }}">
                    <span class="pointer-events-none h-2 w-2 rounded-full {{ count($accountChartPoints[$series]) === 1 ? '' : 'opacity-0 group-hover:opacity-100' }}"
                          style="background-color: {{ $color }};"></span>
                  </span>
                @endforeach
              @endforeach
            </div>
            <div class="relative min-w-10 pl-2 text-xs leading-none tabular-nums text-slate-600">
              @for($tick = 4; $tick >= 0; $tick--)
                @php
                  $tickY = 100 - $tick * 25;
                @endphp
                <span class="absolute left-0 h-px w-1 bg-slate-600" style="top: {{ $tickY }}%;"></span>
                <span class="relative block h-0 whitespace-nowrap"
                      style="top: {{ $tickY }}%; transform: translateY(-0.5em); {{ $latestAccountY !== null && abs($tickY - $latestAccountY) < 8 ? 'visibility: hidden;' : '' }}">
                  {{ number_format($tick * $accountChartStep) }}
                </span>
              @endfor
              @if($latestAccountCount !== null)
                <span class="invisible block h-0 whitespace-nowrap px-1.5 font-semibold">{{ number_format($latestAccountCount) }}</span>
                <span class="absolute left-0 -translate-y-1/2 whitespace-nowrap rounded-r bg-indigo-800 px-1.5 py-1 font-semibold text-white"
                      style="top: {{ $latestAccountY }}%;">{{ number_format($latestAccountCount) }}</span>
              @endif
            </div>
            <div class="grid grid-cols-12 text-center text-xs text-slate-600">
              @foreach($accountChartMonths as $month)
                <span class="relative pt-2 before:absolute before:top-0 before:left-1/2 before:h-1 before:w-px before:bg-slate-600">{{ $month }}</span>
              @endforeach
            </div>
          </div>
        </div>
        <details class="mt-4 text-sm text-slate-600">
          <summary class="w-fit cursor-pointer font-medium text-slate-700">Monthly counts</summary>
          <div class="mt-3 overflow-x-auto">
            <table class="w-full text-left tabular-nums">
              <thead>
                <tr>
                  <th scope="col" class="p-2">Month</th>
                  @foreach($activitySeries as [$label])
                    <th scope="col" class="p-2">{{ $label }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                @foreach($accountChartMonths as $month)
                  <tr class="border-t border-slate-200">
                    <th scope="row" class="p-2 font-medium">{{ $month }}</th>
                    @foreach($monthlyActivity as $counts)
                      <td class="p-2">{{ $counts[$month] === null ? '—' : number_format($counts[$month]) }}</td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </details>
      </figure>

      <section class="quick-actions-section dashboard-reveal rounded-[2rem] border border-slate-200 bg-white/85 p-6 shadow-sm backdrop-blur-sm" style="--dashboard-delay: 120ms;">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
          <div><p class="admin-kicker text-xs font-semibold uppercase text-sky-700">Quick Actions</p><h2 class="admin-display mt-2 text-2xl text-slate-900">Jump into the next admin task.</h2></div>
          <p class="text-sm text-slate-500">Shortcuts for the tools you use most often.</p>
        </div>
        <div class="quick-actions-grid mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
          <a href="{{ route('admin.adminEmployee') }}" class="quick-action-card dashboard-card-motion dashboard-reveal group rounded-[1.5rem] border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5" style="--dashboard-delay: 150ms;"><div class="dashboard-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500 text-white shadow-lg shadow-emerald-500/25" style="--dashboard-delay: 170ms;"><i class="fa-solid fa-user-plus text-2xl"></i></div><h3 class="admin-display mt-5 text-lg text-slate-900">Manage Employees</h3><p class="mt-2 text-sm leading-6 text-slate-500">Review employee records and keep profiles organized.</p></a>
          <a href="{{ route('admin.adminApplicant') }}" class="quick-action-card dashboard-card-motion dashboard-reveal group rounded-[1.5rem] border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5" style="--dashboard-delay: 190ms;"><div class="dashboard-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-500 text-white shadow-lg shadow-sky-500/25" style="--dashboard-delay: 210ms;"><i class="fa-solid fa-id-card-clip text-2xl"></i></div><h3 class="admin-display mt-5 text-lg text-slate-900">Review Applicants</h3><p class="mt-2 text-sm leading-6 text-slate-500">Track incoming applications and move qualified candidates through the pipeline.</p></a>
          <a href="{{ route('admin.adminPosition') }}" class="quick-action-card dashboard-card-motion dashboard-reveal group rounded-[1.5rem] border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-5" style="--dashboard-delay: 270ms;"><div class="dashboard-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500 text-white shadow-lg shadow-violet-500/25" style="--dashboard-delay: 290ms;"><i class="fa-solid fa-briefcase text-2xl"></i></div><h3 class="admin-display mt-5 text-lg text-slate-900">Open Positions</h3><p class="mt-2 text-sm leading-6 text-slate-500">Maintain job openings and see how many applicants are attached to each role.</p></a>
          <a href="{{ route('admin.adminPayslip') }}" class="quick-action-card dashboard-card-motion dashboard-reveal group rounded-[1.5rem] border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5" style="--dashboard-delay: 310ms;"><div class="dashboard-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-lg shadow-amber-500/25" style="--dashboard-delay: 330ms;"><i class="fa-solid fa-money-check-dollar text-2xl"></i></div><h3 class="admin-display mt-5 text-lg text-slate-900">Manage Payslips</h3><p class="mt-2 text-sm leading-6 text-slate-500">Upload, process, and review employee payslip records.</p></a>
        </div>
      </section>

      <section class="grid grid-cols-1 items-stretch gap-6 xl:grid-cols-[minmax(0,1.7fr)_minmax(22rem,0.8fr)]">
        <div class="min-w-0 self-start xl:flex">
          <div data-recent-employees-card class="dashboard-reveal min-w-0 w-full rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm transition duration-200 xl:flex xl:flex-col" style="--dashboard-delay: 180ms;">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
              <div>
                <p class="admin-kicker text-xs font-semibold uppercase text-emerald-700">Workforce</p>
                <h3 class="admin-display mt-2 text-2xl text-slate-900">Recent Employees</h3>
                <p class="mt-2 text-sm text-slate-500">The people behind your organization. Select a name to explore their profile.</p>
              </div>
              <a href="{{ route('admin.adminEmployee') }}" class="employee-directory-link">Employee directory <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
            </div>

            <div class="overflow-x-auto rounded-[1.5rem] border border-slate-200">
              <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500">
                  <tr class="xl:h-14">
                    <th class="px-5 py-4 text-left font-semibold">Employee</th>
                    <th class="px-5 py-4 text-left font-semibold">Department</th>
                    <th class="px-5 py-4 text-left font-semibold">Status</th>
                    <th class="px-5 py-4 text-left font-semibold">Join Date</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                  @forelse($accept as $acc)
                  @php
                    $profilePhotoDocument = optional($acc->applicant)->documents
                      ?->first(function ($doc) {
                        return strtoupper(trim((string) ($doc->type ?? ''))) === 'PROFILE_PHOTO' && !empty($doc->filepath);
                      });
                    if (!$profilePhotoDocument) {
                      $profilePhotoDocument = optional($acc->applicant)->documents
                        ?->first(function ($doc) {
                          $mime = strtolower(trim((string) ($doc->mime_type ?? '')));
                          $filename = strtolower(trim((string) ($doc->filename ?? '')));
                          return !empty($doc->filepath) && (str_starts_with($mime, 'image/') || preg_match('/\.(png|jpe?g|gif|webp)$/i', $filename));
                        });
                    }
                    $profilePhotoUrl = $profilePhotoDocument?->filepath ? asset('storage/'.$profilePhotoDocument->filepath) : null;
                    $employeeProfileUrl = route('admin.adminEmployee', ['user_id' => $acc->id, 'tab' => 'overview', 'profile_only' => 1]);
                    $employeeDisplayName = trim($acc->first_name.' '.$acc->middle_name.' '.$acc->last_name);
                  @endphp
                  <tr class="recent-employee-row dashboard-table-row bg-white" style="--row-delay: {{ $loop->index * 40 }}ms;">
                    <td class="px-5 py-3 align-middle">
                      <div class="flex items-center gap-3">
                        <div class="recent-employee-avatar flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-sm font-bold text-white">
                          @if($profilePhotoUrl)
                            <img src="{{ $profilePhotoUrl }}" alt="" loading="lazy" class="h-full w-full object-cover" />
                          @else
                            {{ $acc->initials }}
                          @endif
                        </div>
                        <div class="min-w-0">
                          <a data-employee-profile-link href="{{ $employeeProfileUrl }}" class="employee-profile-link font-semibold" aria-label="View profile for {{ $employeeDisplayName }}">{{ $employeeDisplayName }}</a>
                          <p class="truncate text-xs text-slate-500">{{ $acc->email }}</p>
                        </div>
                      </div>
                    </td>
                    <td class="px-5 py-3 align-middle text-slate-600">{{ $acc->dashboard_department ?? 'Unassigned' }}</td>
                    <td class="px-5 py-3 align-middle"><span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Active</span></td>
                    <td class="whitespace-nowrap px-5 py-3 align-middle text-slate-600">{{ $acc->employee?->formatted_employement_date ?? $acc->applicant?->formatted_date_hired ?? '-' }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" class="px-5 py-10 text-center text-slate-500"><i class="fa-solid fa-users mb-3 block text-2xl text-emerald-300" aria-hidden="true"></i>No recent employees found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            @if ($accept instanceof \Illuminate\Pagination\AbstractPaginator)
              <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-600">
                  Showing
                  <span class="font-bold text-slate-900">{{ $accept->firstItem() ?? 0 }}</span>
                  to
                  <span class="font-bold text-slate-900">{{ $accept->lastItem() ?? 0 }}</span>
                  of
                  <span class="font-bold text-slate-900">{{ $accept->total() }}</span>
                  recent employees
                </p>
                <div class="flex items-center gap-2">
                  @if ($accept->onFirstPage())
                    <span class="inline-flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-300">
                      <i class="fa-solid fa-chevron-left text-xs"></i>
                    </span>
                  @else
                    <a data-recent-employees-page href="{{ $accept->previousPageUrl() }}" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700">
                      <i class="fa-solid fa-chevron-left text-xs"></i>
                    </a>
                  @endif

                  <span class="rounded-xl bg-white px-3 py-2 text-sm font-bold text-slate-700">
                    {{ $accept->currentPage() }} / {{ $accept->lastPage() }}
                  </span>

                  @if ($accept->hasMorePages())
                    <a data-recent-employees-page href="{{ $accept->nextPageUrl() }}" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700">
                      <i class="fa-solid fa-chevron-right text-xs"></i>
                    </a>
                  @else
                    <span class="inline-flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-300">
                      <i class="fa-solid fa-chevron-right text-xs"></i>
                    </span>
                  @endif
                </div>
              </div>
            @endif
          </div>

        </div>

        <div class="space-y-6">
          <div class="dashboard-reveal rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm" style="--dashboard-delay: 240ms;">
            <div class="mb-5 flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Urgent Queue</p>
                <h3 class="mt-2 text-2xl font-black text-slate-900">Leave Requests</h3>
              </div>
              <span data-home-leave-count class="flex h-9 min-w-[2.25rem] items-center justify-center rounded-full bg-rose-500 px-2 text-sm font-bold text-white">{{ (int) ($pendingLeaveRequestCount ?? 0) }}</span>
            </div>

            <div data-home-leave-list class="max-h-[26rem] space-y-4 overflow-y-auto pr-2" tabindex="0" role="region" aria-label="Pending leave requests">
              @forelse (($pendingLeaveRequestsForHome ?? collect()) as $request)
                @php
                  $requestName = trim((string) ($request->employee_name ?? ''));
                  if ($requestName === '') {
                    $requestName = 'Unknown Employee';
                  }
                  $nameParts = preg_split('/\s+/', $requestName) ?: [];
                  $initials = '';
                  foreach (array_slice($nameParts, 0, 2) as $part) {
                    $initials .= strtoupper(substr($part, 0, 1));
                  }
                  $initials = $initials !== '' ? $initials : 'NA';
                  $leaveType = (string) ($request->leave_type ?: 'Leave Request');
                  $startDate = $request->filing_date
                    ? \Carbon\Carbon::parse($request->filing_date)->startOfDay()
                    : \Carbon\Carbon::parse($request->created_at)->startOfDay();
                  $days = (float) ($request->number_of_working_days ?? 0);
                  if ($days <= 0) {
                    $days = max(
                      (float) ($request->days_with_pay ?? 0),
                      (float) ($request->applied_total ?? 0)
                    );
                  }
                  $rangeDays = max((int) ceil($days), 1);
                  $endDate = $startDate->copy()->addDays($rangeDays - 1);
                  $dateLabel = $startDate->isSameDay($endDate)
                    ? $startDate->format('M d, Y')
                    : $startDate->format('M d').' - '.$endDate->format('M d, Y');
                @endphp
                <div data-home-leave-card data-leave-request-id="{{ $request->id }}" class="dashboard-card-motion relative overflow-hidden rounded-[1.5rem] border border-slate-200 bg-slate-50/70 p-4 transition duration-200">
                  <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                      <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-sm font-bold text-white">{{ $initials }}</div>
                      <div>
                        <p class="font-semibold text-slate-900">{{ $requestName }}</p>
                        <p class="text-xs text-slate-500">{{ $leaveType }} - {{ $dateLabel }}</p>
                      </div>
                    </div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Pending</span>
                  </div>
                  <div class="mt-4 flex gap-2">
                    <form data-home-leave-status-form class="flex-1" method="POST" action="{{ route('admin.updateLeaveRequestStatus', $request->id) }}">
                      @csrf
                      <input type="hidden" name="status" value="Approved">
                      <input type="hidden" name="redirect_back" value="1">
                      <button type="submit" class="w-full rounded-xl bg-emerald-500 py-2 text-sm font-semibold text-white transition hover:bg-emerald-600">Approve</button>
                    </form>
                    <form data-home-leave-status-form class="flex-1" method="POST" action="{{ route('admin.updateLeaveRequestStatus', $request->id) }}">
                      @csrf
                      <input type="hidden" name="status" value="Rejected">
                      <input type="hidden" name="redirect_back" value="1">
                      <button type="submit" class="w-full rounded-xl bg-slate-200 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">Decline</button>
                    </form>
                  </div>
                </div>
              @empty
                <div data-home-leave-empty class="rounded-[1.5rem] border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                  No pending leave requests.
                </div>
              @endforelse
            </div>
          </div>

          <div class="dashboard-reveal rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm" style="--dashboard-delay: 260ms;">
            <div class="mb-4 flex items-end justify-between gap-4">
              <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-700">Distribution</p>
                <h3 class="mt-2 text-2xl font-black text-slate-900">Department Overview</h3>
              </div>
              <span class="shrink-0 rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">
                {{ number_format($departments->count()) }} teams
              </span>
            </div>

            <div class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-slate-50/70 px-4 text-sm xl:max-h-72 xl:overflow-y-auto">
              @php
                $colors = ['#10b981', '#3b82f6', '#f97316', '#8b5cf6', '#ec4899', '#14b8a6'];
                $colorIndex = 0;
              @endphp

              @forelse($departments as $dept)
                @php
                  $percentage = $totalDepartmentEmployees > 0
                    ? ($dept['count'] / $totalDepartmentEmployees) * 100
                    : 0;
                  $color = $colors[$colorIndex % count($colors)];
                  $colorIndex++;
                @endphp
                <div class="dashboard-card-motion py-2.5">
                  <div class="flex items-center justify-between gap-3">
                    <span class="min-w-0 truncate font-semibold text-slate-800" title="{{ $dept['name'] }}">{{ $dept['name'] }}</span>
                    <span class="shrink-0 text-xs font-medium text-slate-500">{{ $dept['count'] }} / {{ round($percentage) }}%</span>
                  </div>
                  <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-white">
                    <div class="dashboard-progress-fill h-1.5 rounded-full" style="width: {{ $percentage }}%; background-color: {{ $color }};"></div>
                  </div>
                </div>
              @empty
                <p class="py-8 text-center text-slate-400">No department data available.</p>
              @endforelse
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
</div>

<div id="photo-lightbox" class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/80 p-6">
  <img id="photo-lightbox-img" src="" alt="Zoomed employee photo" class="max-h-full max-w-full rounded-lg object-contain shadow-2xl" />
</div>

<script>
  const sidebar = document.querySelector('aside');
  const main = document.querySelector('main');
  if (sidebar && main) {
    sidebar.addEventListener('mouseenter', function() {
      main.classList.remove('ml-16');
      main.classList.add('ml-64');
    });
    sidebar.addEventListener('mouseleave', function() {
      main.classList.remove('ml-64');
      main.classList.add('ml-16');
    });
  }

  const lightbox = document.getElementById('photo-lightbox');
  const lightboxImg = document.getElementById('photo-lightbox-img');

  const closeLightbox = () => {
    if (!lightbox || !lightboxImg) return;
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    lightboxImg.src = '';
  };

  document.addEventListener('click', (event) => {
    const photo = event.target.closest('.zoomable-profile-photo');
    if (!photo || !lightbox || !lightboxImg) return;

    const src = photo.getAttribute('src') || '';
    if (!src) return;
    lightboxImg.src = src;
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
  });

  lightbox?.addEventListener('click', (event) => {
    if (event.target === lightbox) closeLightbox();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeLightbox();
  });

  const replaceRecentEmployeesCard = async (url, shouldPushState = true) => {
    const currentCard = document.querySelector('[data-recent-employees-card]');
    if (!currentCard) return;

    currentCard.classList.add('is-loading');

    try {
      const response = await fetch(url, {
        headers: {
          Accept: 'text/html',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });

      if (!response.ok) {
        throw new Error('Unable to load recent employees.');
      }

      const html = await response.text();
      const documentFragment = new DOMParser().parseFromString(html, 'text/html');
      const nextCard = documentFragment.querySelector('[data-recent-employees-card]');
      if (!nextCard) {
        throw new Error('Recent employees content was not found.');
      }

      nextCard.classList.add('is-visible', 'recent-employees-swap-in');
      currentCard.replaceWith(nextCard);

      window.setTimeout(() => {
        nextCard.classList.remove('recent-employees-swap-in');
      }, 420);

      if (shouldPushState) {
        window.history.pushState({ recentEmployeesUrl: url }, '', url);
      }
    } catch (error) {
      currentCard.classList.remove('is-loading');
      window.location.href = url;
    }
  };

  document.addEventListener('click', (event) => {
    const pageLink = event.target.closest('[data-recent-employees-page]');
    if (!pageLink) return;

    event.preventDefault();
    replaceRecentEmployeesCard(pageLink.href);
  });



  window.addEventListener('popstate', () => {
    replaceRecentEmployeesCard(window.location.href, false);
  });

  const leaveList = document.querySelector('[data-home-leave-list]');
  const leaveCountBadge = document.querySelector('[data-home-leave-count]');
  const leaveCsrfToken = leaveList?.querySelector('input[name="_token"]')?.value
    || document.querySelector('meta[name="csrf-token"]')?.content
    || '';

  const setLeaveCount = (count) => {
    const safeCount = Math.max(count, 0);
    if (leaveCountBadge) leaveCountBadge.textContent = String(safeCount);
    window.updateAdminPendingLeaveCount?.(safeCount);
  };

  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;',
  }[character]));

  const renderLeaveEmptyState = (pendingCount) => {
    if (!leaveList) return;
    leaveList.innerHTML = `
      <div data-home-leave-empty class="rounded-[1.5rem] border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
        ${pendingCount > 0 ? 'More pending leave requests are available in Leave Management.' : 'No pending leave requests.'}
      </div>
    `;
  };

  const renderLeaveCard = (request) => {
    const actionUrl = escapeHtml(request.action_url || '');
    return `
      <div data-home-leave-card data-leave-request-id="${escapeHtml(request.id)}" class="dashboard-card-motion relative overflow-hidden rounded-[1.5rem] border border-slate-200 bg-slate-50/70 p-4 transition duration-200">
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-sm font-bold text-white">${escapeHtml(request.initials || 'NA')}</div>
            <div>
              <p class="font-semibold text-slate-900">${escapeHtml(request.employee_name || 'Unknown Employee')}</p>
              <p class="text-xs text-slate-500">${escapeHtml(request.leave_type || 'Leave Request')} - ${escapeHtml(request.date_label || '')}</p>
            </div>
          </div>
          <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Pending</span>
        </div>
        <div class="mt-4 flex gap-2">
          <form data-home-leave-status-form class="flex-1" method="POST" action="${actionUrl}">
            <input type="hidden" name="_token" value="${escapeHtml(leaveCsrfToken)}">
            <input type="hidden" name="status" value="Approved">
            <input type="hidden" name="redirect_back" value="1">
            <button type="submit" class="w-full rounded-xl bg-emerald-500 py-2 text-sm font-semibold text-white transition hover:bg-emerald-600">Approve</button>
          </form>
          <form data-home-leave-status-form class="flex-1" method="POST" action="${actionUrl}">
            <input type="hidden" name="_token" value="${escapeHtml(leaveCsrfToken)}">
            <input type="hidden" name="status" value="Rejected">
            <input type="hidden" name="redirect_back" value="1">
            <button type="submit" class="w-full rounded-xl bg-slate-200 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">Decline</button>
          </form>
        </div>
      </div>
    `;
  };

  const captureLeaveCardPositions = () => {
    if (!leaveList || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return new Map();
    }

    return new Map(Array.from(leaveList.querySelectorAll('[data-home-leave-card]')).map((card) => [
      card.dataset.leaveRequestId,
      card.getBoundingClientRect(),
    ]));
  };

  const animateLeaveQueueMoveUp = (previousPositions) => {
    if (!leaveList || !previousPositions.size || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }

    leaveList.querySelectorAll('[data-home-leave-card]').forEach((card, index) => {
      const previousPosition = previousPositions.get(card.dataset.leaveRequestId);
      const currentPosition = card.getBoundingClientRect();

      if (previousPosition) {
        const deltaY = previousPosition.top - currentPosition.top;
        if (Math.abs(deltaY) < 1) return;

        card.animate([
          { transform: `translateY(${deltaY}px)` },
          { transform: 'translateY(0)' },
        ], {
          duration: 360,
          easing: 'cubic-bezier(0.2, 0.85, 0.22, 1)',
        });
        return;
      }

      card.classList.add('home-leave-enter');
      card.style.animationDelay = `${Math.min(index * 45, 120)}ms`;
      window.setTimeout(() => {
        card.classList.remove('home-leave-enter');
        card.style.animationDelay = '';
      }, 520);
    });
  };

  let leaveQueueSignature = null;
  let leaveQueueRefreshing = false;
  let leaveDecisionPending = false;
  let leaveQueueRevision = 0;

  const renderLeaveQueue = (requests, pendingCount, previousPositions = new Map()) => {
    if (!leaveList) return;
    leaveQueueSignature = JSON.stringify([requests, pendingCount]);
    setLeaveCount(pendingCount);
    if (!Array.isArray(requests) || requests.length === 0) {
      renderLeaveEmptyState(pendingCount);
      return;
    }
    const scrollTop = leaveList.scrollTop;
    leaveList.innerHTML = requests.map(renderLeaveCard).join('');
    leaveList.scrollTop = scrollTop;
    requestAnimationFrame(() => animateLeaveQueueMoveUp(previousPositions));
  };

  const refreshHomeLeaveQueue = async () => {
    if (!leaveList || document.hidden || leaveQueueRefreshing || leaveDecisionPending) return;
    leaveQueueRefreshing = true;
    const revision = leaveQueueRevision;
    try {
      const response = await fetch(@json(route('admin.homeLeaveQueue')), {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
        cache: 'no-store',
      });
      if (!response.ok) return;
      const data = await response.json();
      if (leaveDecisionPending || revision !== leaveQueueRevision || !Array.isArray(data.pending_requests)) return;
      const count = Number.parseInt(data.pending_count ?? '0', 10) || 0;
      if (JSON.stringify([data.pending_requests, count]) === leaveQueueSignature) return;
      // Preserve keyboard focus until the user finishes interacting with the queue.
      if (leaveList.contains(document.activeElement)) return;
      renderLeaveQueue(data.pending_requests, count, captureLeaveCardPositions());
    } catch (error) {
      // Keep the queue usable and retry on the next interval.
    } finally {
      leaveQueueRefreshing = false;
    }
  };

  window.setInterval(refreshHomeLeaveQueue, 5000);
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) refreshHomeLeaveQueue();
  });

  const playLeaveDecisionAnimation = (card, decision) => new Promise((resolve) => {
    if (!card || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      resolve();
      return;
    }

    const animationClass = decision === 'approved'
      ? 'home-leave-approve-out'
      : 'home-leave-decline-out';

    card.classList.add(animationClass);
    window.setTimeout(resolve, decision === 'approved' ? 480 : 500);
  });

  leaveList?.addEventListener('submit', async (event) => {
    const form = event.target.closest('[data-home-leave-status-form]');
    if (!form) return;

    event.preventDefault();

    if (leaveDecisionPending) return;
    leaveDecisionPending = true;
    leaveQueueRevision += 1;

    const card = form.closest('[data-home-leave-card]');
    const buttons = Array.from(card?.querySelectorAll('button[type="submit"]') || []);
    const submitButton = event.submitter || form.querySelector('button[type="submit"]');
    const originalLabel = submitButton?.textContent || '';
    const formData = new FormData(form);
    const decision = String(formData.get('status') || '').toLowerCase();

    buttons.forEach((button) => {
      button.disabled = true;
      button.classList.add('cursor-wait', 'opacity-70');
    });
    if (submitButton) {
      submitButton.textContent = decision === 'approved' ? 'Approving...' : 'Declining...';
    }

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });

      if (!response.ok) {
        throw new Error('Unable to update leave request.');
      }

      const data = await response.json();
      if (submitButton) {
        submitButton.textContent = decision === 'approved' ? 'Approved' : 'Declined';
      }
      const previousPositions = captureLeaveCardPositions();
      await playLeaveDecisionAnimation(card, decision);
      renderLeaveQueue(data.pending_requests || [], Number.parseInt(data.pending_count ?? '0', 10) || 0, previousPositions);
    } catch (error) {
      buttons.forEach((button) => {
        button.disabled = false;
        button.classList.remove('cursor-wait', 'opacity-70');
      });
      if (submitButton) {
        submitButton.textContent = originalLabel;
      }
      alert(error.message || 'Unable to update leave request. Please try again.');
    } finally {
      leaveDecisionPending = false;
    }
  });

  const revealOnScroll = () => {
    const revealItems = Array.from(document.querySelectorAll('.dashboard-reveal, .dashboard-progress-fill'));
    if (!revealItems.length) return;

    if (!('IntersectionObserver' in window)) {
      revealItems.forEach((item) => item.classList.add('is-visible'));
      return;
    }

    let lastScrollY = window.scrollY;
    let scrollDirection = 'down';

    window.addEventListener('scroll', () => {
      const currentScrollY = window.scrollY;
      scrollDirection = currentScrollY < lastScrollY ? 'up' : 'down';
      lastScrollY = currentScrollY;
    }, { passive: true });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.toggle('reveal-from-top', scrollDirection === 'up');
          entry.target.classList.add('is-visible');
          return;
        }

        entry.target.classList.remove('is-visible');
      });
    }, {
      root: null,
      threshold: 0.12,
      rootMargin: '-8% 0px -8% 0px',
    });

    revealItems.forEach((item) => observer.observe(item));
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', revealOnScroll, { once: true });
  } else {
    revealOnScroll();
  }
</script>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
