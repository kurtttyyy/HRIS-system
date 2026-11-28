<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>PeopleHub - Insert Employees</title>
  @include('components.employeePageTransition')
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    .employee-import-icon { position: relative; isolation: isolate; }
    .employee-import-icon-ring { position: absolute; inset: -7px; border: 3px solid transparent; border-top-color: #10b981; border-right-color: #a7f3d0; border-radius: 999px; opacity: 0; }
    .employee-import-icon i { position: absolute; left: 50%; top: 50%; opacity: 0; transform: translate(-50%, -50%) scale(.65); transition: opacity .2s ease, transform .3s cubic-bezier(.22,.9,.2,1); }
    .employee-import-icon .employee-import-idle { opacity: 1; transform: translate(-50%, -50%) scale(1); }
    .employee-import-zone.has-file .employee-import-idle,
    .employee-import-zone.is-importing .employee-import-icon i { opacity: 0; transform: translate(-50%, -50%) scale(.65); }
    .employee-import-zone.has-file:not(.is-importing) .employee-import-file,
    .employee-import-zone.stage-validating .employee-import-check,
    .employee-import-zone.stage-reading .employee-import-reading,
    .employee-import-zone.stage-importing .employee-import-users,
    .employee-import-zone.stage-saving .employee-import-saving { opacity: 1; transform: translate(-50%, -50%) scale(1); }
    .employee-import-zone.is-importing .employee-import-icon-ring { opacity: 1; animation: employee-import-spin .9s linear infinite; }
    .employee-import-zone.stage-reading .employee-import-reading { animation: employee-import-pulse .9s ease-in-out infinite; }
    .employee-import-progress-bar { transition: width .6s cubic-bezier(.22,.9,.2,1); }

    html[data-theme="dark"] #employee_document_report .employee-import-report {
      background: #111c30;
      border-color: #334155;
    }
    html[data-theme="dark"] #employee_found_heading,
    html[data-theme="dark"] #employee_document_report .employee-import-eyebrow {
      color: #6ee7b7;
    }
    html[data-theme="dark"] #employee_missing_heading {
      color: #fcd34d;
    }
    html[data-theme="dark"] #employee_document_report .employee-import-report ul {
      color: #e2e8f0;
      scrollbar-color: #64748b #111c30;
    }
    html[data-theme="dark"] #employee_document_report .employee-import-report li {
      background-color: #1e293b !important;
    }
    html[data-theme="dark"] #employee_document_report [data-spreadsheet-only] {
      background: #172b42;
      border-color: #31516d;
      color: #dbeafe;
    }
    html[data-theme="dark"] #employee_document_report .employee-import-modes {
      background: #0b1425;
      box-shadow: inset 0 0 0 1px #334155;
    }
    html[data-theme="dark"] #employee_document_report [data-upload-mode][aria-pressed="false"] {
      color: #cbd5e1 !important;
    }
    html[data-theme="dark"] #employee_document_report [data-upload-mode][aria-pressed="false"]:hover {
      background: #1e293b;
    }
    html[data-theme="dark"] #employee_document_report .employee-import-zone {
      background: #142538;
      border-color: #4d8d83;
    }
    html[data-theme="dark"] #employee_document_report .employee-import-zone:is(:hover, :focus-within, .has-file) {
      background: #193448;
      border-color: #6ee7b7;
    }
    html[data-theme="dark"] #employee_document_report .employee-import-icon {
      background: #16463f;
      color: #a7f3d0;
    }
    html[data-theme="dark"] #employee_document_report .employee-import-help {
      color: #cbd5e1 !important;
    }
    html[data-theme="dark"] #employee_document_report :is([data-employee-file-name], #employee_import_percent) {
      color: #a7f3d0;
    }
    html[data-theme="dark"] #employee_document_report #employee_selection_error {
      color: #fda4af;
    }
    html[data-theme="dark"] #employee_document_report #employee_upload_issues {
      background: #302033;
      border-color: #634052;
    }
    html[data-theme="dark"] #employee_document_report #employee_upload_issues :is(h3, ul) {
      color: #ffe4e6;
    }
    @keyframes employee-import-spin { to { transform: rotate(360deg); } }
    @keyframes employee-import-pulse { 50% { transform: translate(-50%, -50%) scale(1.12); } }
    @media (max-width: 640px) {
      .employee-import-zone { min-height: 0 !important; padding: 1rem !important; }
      .employee-import-zone-content { display: grid; grid-template-columns: 2.75rem minmax(0,1fr); gap: .2rem .85rem; width: 100%; text-align: left; }
      .employee-import-icon { grid-row: 1 / 4; width: 2.75rem !important; height: 2.75rem !important; border-radius: .8rem !important; }
      .employee-import-title, .employee-import-help, [data-employee-file-name] { grid-column: 2; margin-top: 0 !important; }
      .employee-import-title { font-size: .9rem !important; }
      .employee-import-help { font-size: .75rem !important; }
      .employee-import-progress { margin-top: .85rem !important; }
      .employee-import-submit { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
      .employee-import-icon-ring, .employee-import-icon i, .employee-import-progress-bar { animation: none !important; transition: none !important; }
    }
  </style>
</head>
<body class="min-h-screen bg-[linear-gradient(180deg,#f8fbff_0%,#f7fafc_50%,#eefbf6_100%)] text-slate-800">
  <div class="flex min-h-screen">
    @include('components.adminSideBar')

    <main class="flex-1 ml-16 transition-all duration-300">
      <header class="relative z-40 px-4 py-4 md:px-8 md:py-5">
        <div class="relative overflow-hidden rounded-[2rem] border border-emerald-950/70 bg-[linear-gradient(135deg,#020617_0%,#111827_62%,#064e3b_100%)] px-6 py-6 text-white shadow-[0_24px_60px_rgba(3,19,29,0.34)] md:px-8">
          <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(45,212,191,0.15),transparent_32%),radial-gradient(circle_at_bottom_right,rgba(110,231,183,0.14),transparent_34%)]"></div>
          <div class="relative flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <div>
              <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] text-emerald-50">
                <i class="fa-solid fa-file-excel"></i>
                Employee Import
              </div>
              <h1 class="mt-4 text-3xl font-black tracking-tight md:text-4xl">Insert Employees from Excel</h1>
              <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-50/85">Upload an employee spreadsheet securely for processing in the HRIS workspace.</p>
            </div>
            <a href="{{ route('admin.adminEmployee', array_filter(['tab_session' => request()->query('tab_session')])) }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold transition hover:bg-white/20">
              <i class="fa-solid fa-arrow-left"></i>
              Back to Employees
            </a>
          </div>
        </div>
      </header>

      <div id="employee_document_report" class="mx-auto grid max-w-[1800px] items-start gap-5 px-4 pb-10 md:px-8 xl:grid-cols-[minmax(220px,1fr)_minmax(0,2fr)_minmax(220px,1fr)]" aria-live="polite">
        <section class="employee-import-report order-2 min-w-0 rounded-[2rem] border border-emerald-200 bg-emerald-50 p-5 xl:order-1">
          <h3 id="employee_found_heading" class="font-bold text-emerald-900">Employees with files</h3>
          <ul id="employee_found_list" class="mt-4 max-h-[70vh] space-y-2 overflow-y-auto text-sm text-emerald-900"></ul>
        </section>
        <section class="order-1 min-w-0 w-full rounded-[2rem] border border-white/80 bg-white/95 p-6 shadow-[0_22px_55px_rgba(15,23,42,0.08)] md:p-8 xl:order-2">
          @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
              <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-700">
              <i class="fa-solid fa-circle-exclamation mr-2"></i>{{ $errors->first() }}
            </div>
          @endif

          @include('components.employeeImportWarnings')

          <div>
            <p class="employee-import-eyebrow text-xs font-bold uppercase tracking-[0.18em] text-emerald-600">Upload Area</p>
            <h2 class="mt-2 text-2xl font-black text-slate-900">Choose an employee spreadsheet</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Accepted formats are `.xlsx` and `.csv`, with a maximum file size of 10 MB.</p>
            <div data-spreadsheet-only class="mt-4 rounded-2xl border border-sky-100 bg-sky-50 px-4 py-3 text-sm leading-6 text-sky-900">
              <strong>Worksheet:</strong> The importer uses <code>Employees {{ now('Asia/Manila')->year }}</code> first, then <code>201 file</code> or <code>Employee Information</code>. It also recognizes older <code>Employees YYYY</code> tabs, choosing the latest year if none of the preferred tabs exists. Otherwise, it uses the first worksheet. The current-year tab name updates automatically each year. Required columns are <code>Name</code> and <code>ID number</code>. Each valid row creates an internal employee record immediately. Directly imported employees are not placed in the applicant process, and no temporary-password email is sent. Other employee, government ID, salary, license, and education columns are saved too.
            </div>
          </div>

          <form id="employee_import_form" method="POST" action="{{ route('admin.employeeImport.upload') }}" enctype="multipart/form-data" class="mt-7" novalidate>
            @csrf
            @if (request()->filled('tab_session'))
              <input type="hidden" name="tab_session" value="{{ request()->query('tab_session') }}">
            @endif

            <div class="employee-import-modes mb-5 inline-flex rounded-full bg-slate-100 p-1" role="group" aria-label="Upload source">
              <button type="button" data-upload-mode="file" aria-pressed="true" class="rounded-full bg-emerald-600 px-5 py-2 text-sm font-bold text-white">Upload file</button>
              <button type="button" data-upload-mode="folder" aria-pressed="false" class="rounded-full px-5 py-2 text-sm font-bold text-slate-600">Upload folder</button>
            </div>
            <p id="employee_folder_help" class="mb-4 hidden text-sm text-slate-500">Choose a folder containing school years, 1st and 2nd Semester, employee names, and the 31 numbered document categories. Employee and category folders may appear in either order. Files named with an employee's full name are also supported. Unmatched or ambiguous names are skipped silently. PDF, Word, Excel, CSV and images are accepted, up to 10 MB each.</p>
            <p id="employee_selection_error" role="alert" class="mb-4 hidden text-sm font-semibold text-rose-700"></p>

            <label for="employee_file" class="employee-import-zone group relative flex min-h-72 cursor-pointer flex-col items-center justify-center rounded-[1.75rem] border-2 border-dashed border-emerald-200 bg-emerald-50/50 px-6 py-10 text-center transition hover:border-emerald-400 hover:bg-emerald-50">
              <span class="employee-import-zone-content flex flex-col items-center">
                <span class="employee-import-icon flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-100 text-2xl text-emerald-700 transition group-hover:scale-105">
                  <span class="employee-import-icon-ring"></span>
                  <i class="employee-import-idle fa-solid fa-file-arrow-up"></i>
                  <i class="employee-import-file fa-solid fa-file-excel"></i>
                  <i class="employee-import-check fa-solid fa-list-check"></i>
                  <i class="employee-import-reading fa-solid fa-magnifying-glass-chart"></i>
                  <i class="employee-import-users fa-solid fa-users-gear"></i>
                  <i class="employee-import-saving fa-solid fa-shield-halved"></i>
                </span>
                <span class="employee-import-title mt-5 text-lg font-black text-slate-900">Drop your Excel file here</span>
                <span class="employee-import-help mt-2 text-sm text-slate-500">or click to browse from your computer</span>
                <span data-employee-file-name class="mt-4 hidden max-w-full truncate rounded-full bg-white px-4 py-2 text-sm font-semibold text-emerald-700 shadow-sm"></span>
              </span>
              <div id="employee_import_progress" class="employee-import-progress mt-6 hidden w-full max-w-lg rounded-2xl border border-emerald-100 bg-white/95 p-4 text-left shadow-sm" aria-live="polite">
                <div class="flex items-center justify-between gap-3 text-xs font-bold">
                  <span id="employee_import_status" class="text-slate-700">Ready to import</span>
                  <span id="employee_import_percent" class="tabular-nums text-emerald-700">0%</span>
                </div>
                <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100">
                  <div id="employee_import_progress_bar" class="employee-import-progress-bar h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400" style="width:0%"></div>
                </div>
                <p id="employee_import_detail" class="mt-2 text-xs text-slate-500">Keep this page open while employee records are processed.</p>
              </div>
              <input id="employee_file" name="employee_file" type="file" accept=".xlsx,.csv" required class="absolute inset-0 cursor-pointer opacity-0">
              <input id="employee_folder" type="file" webkitdirectory multiple disabled aria-label="Choose employee documents folder" class="absolute inset-0 hidden cursor-pointer opacity-0">
            </label>

            <div class="mt-6 flex justify-end">
              <button id="employee_import_submit" type="submit" class="employee-import-submit inline-flex items-center justify-center gap-2 rounded-full bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                Upload Employee File
              </button>
            </div>
          </form>
          <p id="employee_document_report_help" class="mt-5 text-sm leading-6 text-slate-500">Saved files currently in employee profiles. Empty folders do not count as uploaded files.</p>
          <section id="employee_upload_issues" class="mt-5 hidden rounded-2xl border border-rose-200 bg-rose-50 p-5" aria-live="polite">
            <h3 class="font-bold text-rose-900">Why files were skipped</h3>
            <ul id="employee_upload_issue_list" class="mt-4 max-h-96 space-y-3 overflow-y-auto text-sm text-rose-900"></ul>
          </section>
        </section>
        <section class="employee-import-report order-3 min-w-0 rounded-[2rem] border border-amber-200 bg-amber-50 p-5">
          <h3 id="employee_missing_heading" class="font-bold text-amber-900">Employees without files</h3>
          <ul id="employee_missing_list" class="mt-4 max-h-[70vh] space-y-2 overflow-y-auto text-sm text-amber-900"></ul>
        </section>
      </div>
    </main>
  </div>

  <script>
    const employeeImportForm = document.getElementById('employee_import_form');
    const employeeFileInput = document.getElementById('employee_file');
    const employeeFolderInput = document.getElementById('employee_folder');
    const employeeSelectionError = document.getElementById('employee_selection_error');
    const employeeUploadModes = document.querySelectorAll('[data-upload-mode]');
    let employeeUploadMode = 'file';
    const employeeFileName = document.querySelector('[data-employee-file-name]');
    const employeeImportZone = document.querySelector('.employee-import-zone');
    const employeeImportProgress = document.getElementById('employee_import_progress');
    const employeeImportStatus = document.getElementById('employee_import_status');
    const employeeImportPercent = document.getElementById('employee_import_percent');
    const employeeImportProgressBar = document.getElementById('employee_import_progress_bar');
    const employeeImportDetail = document.getElementById('employee_import_detail');
    const employeeImportSubmit = document.getElementById('employee_import_submit');
    let employeeImportStarted = false;
    let employeeImportTimers = [];
    const documentEmployees = @json($documentEmployees);
    const renderEmployeeDocumentReport = (results = null, complete = true) => {
      const found = document.getElementById('employee_found_list');
      const missing = document.getElementById('employee_missing_list');
      found.replaceChildren();
      missing.replaceChildren();
      let foundCount = 0, missingCount = 0;
      documentEmployees.forEach((employee) => {
        const result = results?.get(employee.id);
        const hasFiles = results ? Boolean(result && (result.stored + result.existing)) : employee.files > 0;
        const row = document.createElement('li');
        row.className = 'rounded-xl bg-white/80 px-3 py-2';
        row.textContent = `${employee.name} — ${results
          ? (hasFiles ? `${result.stored} uploaded, ${result.existing} already saved` : (complete ? 'No matching files in selected folder' : 'Not confirmed; upload incomplete'))
          : `${employee.files} saved file(s)`}`;
        (hasFiles ? found : missing).append(row);
        if (hasFiles) foundCount++; else missingCount++;
      });
      document.getElementById('employee_found_heading').textContent = `${results ? 'Employees matched' : 'Employees with files'} (${foundCount})`;
      document.getElementById('employee_missing_heading').textContent = `${results ? (complete ? 'No matching files found' : 'Not confirmed') : 'Employees without files'} (${missingCount})`;
      document.getElementById('employee_document_report_help').textContent = results
        ? 'Results for this folder upload. Already saved files count as found. Employees may have other documents saved in their profiles. Empty folders are not included by the browser.'
        : 'Saved files currently in employee profiles. Empty folders do not count as uploaded files.';
      if (!foundCount) found.textContent = 'No employees to show.';
      if (!missingCount) missing.textContent = 'No employees to show.';
    };
    renderEmployeeDocumentReport();

    const clearEmployeeImportTimers = () => {
      employeeImportTimers.forEach((timer) => window.clearTimeout(timer));
      employeeImportTimers = [];
    };

    const setEmployeeImportStage = (stage, status, percent, detail) => {
      employeeImportZone?.classList.remove('stage-validating', 'stage-reading', 'stage-importing', 'stage-saving');
      if (stage) employeeImportZone?.classList.add(stage);
      employeeImportProgress?.classList.remove('hidden');
      if (employeeImportStatus) employeeImportStatus.textContent = status;
      if (employeeImportPercent) employeeImportPercent.textContent = `${percent}%`;
      if (employeeImportProgressBar) employeeImportProgressBar.style.width = `${percent}%`;
      if (employeeImportDetail) employeeImportDetail.textContent = detail;
    };

    const queueEmployeeImportStage = (delay, stage, status, percent, detail) => {
      employeeImportTimers.push(window.setTimeout(
        () => setEmployeeImportStage(stage, status, percent, detail),
        delay
      ));
    };

    employeeFileInput?.addEventListener('change', () => {
      const file = employeeFileInput.files?.[0];
      if (!employeeFileName) return;
      clearEmployeeImportTimers();
      employeeImportStarted = false;
      employeeImportZone?.classList.remove('is-importing', 'stage-validating', 'stage-reading', 'stage-importing', 'stage-saving');
      employeeImportZone?.classList.toggle('has-file', Boolean(file));
      employeeImportProgress?.classList.add('hidden');
      if (employeeImportProgressBar) employeeImportProgressBar.style.width = '0%';
      if (employeeImportSubmit) {
        employeeImportSubmit.disabled = false;
        employeeImportSubmit.innerHTML = '<i class="fa-solid fa-cloud-arrow-up"></i> Upload Employee File';
      }
      employeeFileInput.setCustomValidity('');
      employeeFileName.textContent = file ? file.name : '';
      employeeFileName.classList.toggle('hidden', !file);
      const validExtension = !file || /\.(xlsx|csv)$/i.test(file.name);
      const validSize = !file || file.size <= 10 * 1024 * 1024;
      if (!validExtension || !validSize) {
        employeeFileInput.setCustomValidity(!validExtension ? 'Choose an .xlsx or .csv spreadsheet.' : 'The spreadsheet must be 10 MB or smaller.');
      }
      employeeSelectionError.textContent = employeeFileInput.validationMessage;
      employeeSelectionError.classList.toggle('hidden', !file || employeeFileInput.validity.valid);
    });

    employeeUploadModes.forEach((button) => button.addEventListener('click', () => {
      if (employeeImportStarted) return;
      employeeUploadMode = button.dataset.uploadMode;
      const folderMode = employeeUploadMode === 'folder';
      employeeFileInput.value = '';
      employeeFolderInput.value = '';
      employeeFileInput.setCustomValidity('');
      employeeFileInput.dispatchEvent(new Event('change'));
      employeeSelectionError.classList.add('hidden');
      employeeFileInput.classList.toggle('hidden', folderMode);
      employeeFolderInput.classList.toggle('hidden', !folderMode);
      employeeFolderInput.disabled = !folderMode;
      employeeImportZone.htmlFor = folderMode ? 'employee_folder' : 'employee_file';
      document.getElementById('employee_folder_help').classList.toggle('hidden', !folderMode);
      document.querySelectorAll('[data-spreadsheet-only]').forEach((element) => element.classList.toggle('hidden', folderMode));
      employeeFileInput.required = !folderMode;
      employeeImportSubmit.innerHTML = '<i class="fa-solid fa-cloud-arrow-up"></i> ' + (folderMode ? 'Upload Employee Documents' : 'Upload Employee File');
      document.querySelector('.employee-import-title').textContent = folderMode ? 'Click to choose a folder' : 'Drop your Excel file here';
      document.querySelector('.employee-import-help').textContent = folderMode ? 'Read both semesters and match documents to existing employees' : 'or click to browse from your computer';
      employeeUploadModes.forEach((modeButton) => {
        const active = modeButton === button;
        modeButton.setAttribute('aria-pressed', String(active));
        modeButton.classList.toggle('bg-emerald-600', active);
        modeButton.classList.toggle('text-white', active);
        modeButton.classList.toggle('text-slate-600', !active);
      });
    }));

    employeeFolderInput.addEventListener('change', () => {
      employeeSelectionError.classList.add('hidden');
      employeeFileName.textContent = `${employeeFolderInput.files.length} files selected`;
      employeeFileName.classList.toggle('hidden', !employeeFolderInput.files.length);
      employeeImportZone.classList.toggle('has-file', Boolean(employeeFolderInput.files.length));
    });

    const uploadEmployeeFolder = async () => {
      const files = Array.from(employeeFolderInput.files);
      if (!files.length) {
        employeeSelectionError.textContent = 'Choose a folder first.';
        employeeSelectionError.classList.remove('hidden');
        return;
      }
      employeeImportStarted = true;
      employeeImportSubmit.disabled = true;
      employeeUploadModes.forEach((button) => { button.disabled = true; });
      employeeFolderInput.disabled = true;
      employeeImportZone.classList.add('is-importing');
      let stored = 0, skipped = 0;
      const employeeResults = new Map();
      const issueList = document.getElementById('employee_upload_issue_list');
      issueList.replaceChildren();
      document.getElementById('employee_upload_issues').classList.add('hidden');
      const shownIssues = new Set();
      const categoryIssueRows = new Map();
      const addUploadIssue = (issue) => {
        const parts = (issue.path || '').replace(/\\/g, '/').split('/');
        const employeeFolder = parts.slice(0, -1).find((part) => part.includes(',') && !/^\d/.test(part));
        const employeeName = employeeFolder?.split(/(?:\.\s*-\s*|\s+-\s*)/)[0].trim();
        const category = parts.slice(0, -1).find((part) => /^\d{1,2}[\s.\-_)]+/.test(part) && !/^(?:1st|2nd|1|2)\s*(?:semester|sem)\b/i.test(part));
        let summary;
        if (issue.reason === 'unmatched') {
          summary = `${employeeName || 'Employee folder'} — name does not match${issue.suggestions?.length ? `. System record: ${issue.suggestions.join(' / ')}` : ' any employee record'}.`;
        } else if (issue.reason === 'ambiguous') {
          summary = `${employeeName || 'Employee folder'} — matches multiple employees. Include the full middle name.`;
        } else if (issue.reason === 'structure') {
          const hasYear = parts.some((part) => /\b20\d{2}\s*-\s*20\d{2}\b/.test(part));
          const hasSemester = parts.some((part) => /^(?:1st|first|1|2nd|second|2)\s*(?:semester|sem)\b/i.test(part));
          summary = !hasYear ? 'School-year folder is missing or invalid.'
            : !hasSemester ? 'Semester folder is missing or invalid.'
            : `${category || 'Document category'} — category folder name is not recognized.`;
        } else {
          summary = 'Unsupported file format.';
        }
        if (issue.reason === 'structure' && category) {
          const number = Number.parseInt(category, 10);
          const expectedCategories = @json(\App\Support\EmployeeDocumentFolder::CATEGORIES);
          const expected = expectedCategories[number]?.replaceAll('/', '-');
          const key = category;
          let entry = categoryIssueRows.get(key);
          if (!entry) {
            document.getElementById('employee_upload_issues').classList.remove('hidden');
            const row = document.createElement('li');
            row.className = 'rounded-xl bg-white p-3 [overflow-wrap:anywhere]';
            const reason = document.createElement('p');
            reason.textContent = `Folder ${number}: category name does not match${[17, 25].includes(number) ? ' because it uses “or” instead of the expected separator' : ''}.`;
            const correction = document.createElement('p');
            correction.className = 'mt-1';
            correction.textContent = expected ? `Rename to: ${number} ${expected}` : `Unrecognized category: ${category}`;
            const owners = document.createElement('p');
            owners.className = 'mt-2 font-semibold';
            row.append(reason, correction, owners);
            issueList.append(row);
            entry = { owners, names: new Set() };
            categoryIssueRows.set(key, entry);
          }
          entry.names.add(employeeName || parts.slice(0, -1).filter((part) => part !== category).at(-1) || 'Employee not identified');
          entry.owners.textContent = `Affected employees: ${Array.from(entry.names).join('; ')}`;
          return;
        }
        if (shownIssues.has(summary)) return;
        shownIssues.add(summary);
        document.getElementById('employee_upload_issues').classList.remove('hidden');
        const row = document.createElement('li');
        row.className = 'rounded-xl bg-white p-3 [overflow-wrap:anywhere]';
        row.textContent = summary;
        issueList.append(row);
      };
      let uploadComplete = false;
      const reasons = { structure: 0, unmatched: 0, ambiguous: 0, unsupported: 0, duplicate: 0 };
      try {
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          if (!/\.(pdf|docx?|xlsx?|csv|jpe?g|png|webp)$/i.test(file.name)) {
            skipped++; reasons.unsupported++;
            addUploadIssue({ path: file.webkitRelativePath || file.name, message: 'Unsupported file format. Use PDF, Word, Excel, CSV or an accepted image format.' });
            continue;
          }
          if (file.size > 10 * 1024 * 1024) throw new Error(`${file.name} exceeds the 10 MB limit.`);
          const data = new FormData();
          data.append('_token', employeeImportForm.querySelector('[name="_token"]').value);
          data.append('documents[0]', file);
          data.append('paths[0]', file.webkitRelativePath || file.name);
          const response = await fetch(@json(route('admin.employeeImport.folder')), {
            method: 'POST', body: data, headers: { Accept: 'application/json' },
          });
          const result = await response.json();
          if (!response.ok) throw new Error(result.message || 'Folder upload failed. Please retry.');
          (result.issues || []).forEach(addUploadIssue);
          stored += result.stored;
          skipped += result.skipped;
          (result.employees || []).forEach((employee) => {
            const previous = employeeResults.get(employee.id) || { stored: 0, existing: 0 };
            employeeResults.set(employee.id, { stored: previous.stored + employee.stored, existing: previous.existing + employee.existing });
          });
          Object.keys(result.reasons || {}).forEach((reason) => { reasons[reason] += result.reasons[reason]; });
          setEmployeeImportStage('stage-importing', 'Matching and storing employee documents', Math.round((i + 1) / files.length * 100), `${i + 1} of ${files.length} files processed. ${stored} documents saved.`);
        }
        uploadComplete = true;
        const details = [
          reasons.structure ? `${reasons.structure} missing a recognized school year, semester or category` : '',
          reasons.unmatched ? `${reasons.unmatched} with no matching employee name` : '',
          reasons.ambiguous ? `${reasons.ambiguous} matching multiple employees` : '',
          reasons.unsupported ? `${reasons.unsupported} unsupported file formats` : '',
          reasons.duplicate ? `${reasons.duplicate} already uploaded for this employee, category and semester` : '',
        ].filter(Boolean).join('; ');
        setEmployeeImportStage('', stored ? 'Folder upload complete' : 'No documents saved', 100, `${stored} documents saved. ${skipped} files skipped.${details ? ' Reasons: ' + details + '.' : ''}`);
      } catch (error) {
        employeeSelectionError.textContent = `${error.message} ${stored} documents already saved; you can retry the folder.`;
        employeeSelectionError.classList.remove('hidden');
      } finally {
        renderEmployeeDocumentReport(employeeResults, uploadComplete);
        employeeImportStarted = false;
        employeeImportSubmit.disabled = false;
        employeeUploadModes.forEach((button) => { button.disabled = false; });
        employeeFolderInput.disabled = false;
        employeeImportZone.classList.remove('is-importing', 'stage-importing');
      }
    };

    employeeImportForm?.addEventListener('submit', (event) => {
      if (employeeUploadMode === 'folder') {
        event.preventDefault();
        if (!employeeImportStarted) uploadEmployeeFolder();
        return;
      }
      if (employeeImportStarted) {
        event.preventDefault();
        return;
      }

      if (!employeeImportForm.checkValidity()) {
        event.preventDefault();
        employeeSelectionError.textContent = employeeFileInput.files.length ? employeeFileInput.validationMessage : 'Choose a spreadsheet or a folder containing the required spreadsheet first.';
        employeeSelectionError.classList.remove('hidden');
        return;
      }
      employeeImportStarted = true;
      clearEmployeeImportTimers();
      employeeImportZone?.classList.add('is-importing');
      employeeImportSubmit.disabled = true;
      employeeUploadModes.forEach((button) => { button.disabled = true; });
      employeeFolderInput.disabled = true;
      employeeImportSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Importing employees...';

      setEmployeeImportStage('stage-validating', 'Validating spreadsheet', 12, 'Checking the format and required columns.');
      queueEmployeeImportStage(550, 'stage-reading', 'Reading worksheet', 34, 'Opening the employee worksheet and mapping its columns.');
      queueEmployeeImportStage(1450, 'stage-importing', 'Importing employee records', 62, 'Creating or updating valid employee accounts row by row.');
      queueEmployeeImportStage(3000, 'stage-importing', 'Importing employee records', 78, 'Processing employee, government, salary, license, and education details.');
      queueEmployeeImportStage(5200, 'stage-saving', 'Saving import results', 92, 'Finalizing records and securely storing the source spreadsheet.');
    });
  </script>
</body>
</html>
