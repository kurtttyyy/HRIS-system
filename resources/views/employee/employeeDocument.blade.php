<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { font-family: Inter, system-ui, sans-serif; transition: margin-left 0.3s ease; }

        main {
            transition: margin-left 0.3s ease;
        }

        aside:not(:hover) ~ main {
            margin-left: 4rem;
        }

        aside:hover ~ main {
            margin-left: 14rem;
        }

        #employee-document-page .employee-document-reveal {
            opacity: 0;
            transform: translateY(24px);
            transition:
                opacity 0.7s ease,
                transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--employee-document-delay, 0ms);
        }

        #employee-document-page .employee-document-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        #employee-document-page [data-folder-drag] {
            -webkit-touch-callout: none;
        }
        #employee-document-page [data-folder-drag]:has([data-folder-actions][open]) {
            position: relative;
            z-index: 10;
        }
        [data-folder-actions] summary::-webkit-details-marker { display: none; }
        html[data-theme="dark"] [data-folder-action-panel] { background: #1e293b; color: #f1f5f9; }

        #folder-confirmation::backdrop { background: rgb(15 23 42 / 58%); }
        #folder-confirmation[open] { animation: folder-confirmation-pop 180ms ease-out; }
        @keyframes folder-confirmation-pop {
            from { opacity: 0; transform: translateY(8px) scale(.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @media (prefers-reduced-motion: reduce) {
            #folder-confirmation[open] { animation: none; }
        }
        html[data-theme="dark"] #folder-confirmation { background: #1e293b; color: #f1f5f9; }
        html[data-theme="dark"] #folder-confirmation-message { color: #cbd5e1; }

        #employee-document-page .employee-document-card-motion {
            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                border-color 0.25s ease;
        }

        #employee-document-page .employee-document-card-motion:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.12);
        }

        #employee-document-page .employee-document-icon-pop {
            opacity: 0;
            transform: scale(0.86) rotate(-4deg);
            transition:
                opacity 0.55s ease,
                transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--employee-document-delay, 120ms);
        }

        #employee-document-page .is-visible .employee-document-icon-pop,
        #employee-document-page .employee-document-icon-pop.is-visible {
            opacity: 1;
            transform: scale(1) rotate(0deg);
        }

        #employee-document-page .employee-document-progress-fill {
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--employee-document-delay, 180ms);
        }

        #employee-document-page .employee-document-progress-fill.is-visible {
            transform: scaleX(1);
        }

        @media screen and (max-width: 767px) {
            html, body {
                width: 100%;
                max-width: 100%;
                overflow-x: hidden;
            }
            aside ~ main {
                width: 100% !important;
                min-width: 0 !important;
                margin-left: 0 !important;
            }
            #employee-document-page {
                padding: 0.75rem !important;
                gap: 1rem;
            }
            #employee-document-page > section:first-of-type {
                padding: 1rem !important;
                border-radius: 1.25rem !important;
                box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14) !important;
            }
            #employee-document-page > section:first-of-type h3 {
                font-size: 1.25rem;
                line-height: 1.55rem;
            }
            #employee-document-page > section:first-of-type h3 + p {
                display: none;
            }
            #employee-document-page > section:first-of-type .grid.grid-cols-2 {
                gap: 0.4rem;
            }
            #employee-document-page > section:first-of-type .grid.grid-cols-2 > div {
                padding: 0.6rem !important;
                border-radius: 0.75rem !important;
            }
            #employee-document-page > section:first-of-type .grid.grid-cols-2 > div p:first-child {
                font-size: 0.52rem;
            }
            #employee-document-page > section:first-of-type .grid.grid-cols-2 > div p:last-child {
                margin-top: 0.2rem;
                font-size: 1rem;
            }
            #employee-document-page .employee-document-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.6rem;
            }
            #employee-document-page .employee-document-summary-grid > article {
                min-width: 0;
                padding: 0.75rem !important;
                border-radius: 0.9rem !important;
                box-shadow: none;
            }
            #employee-document-page .employee-document-summary-grid > article > div:first-child > div {
                width: 2.1rem;
                height: 2.1rem;
                border-radius: 0.6rem;
            }
            #employee-document-page .employee-document-summary-grid > article > div:first-child > div i {
                font-size: 0.8rem;
            }
            #employee-document-page .employee-document-summary-grid > article > div:first-child > span {
                max-width: calc(100% - 2.3rem);
                overflow: hidden;
                padding: 0.25rem 0.4rem;
                font-size: 0.5rem;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            #employee-document-page .employee-document-summary-grid > article > h3 {
                margin-top: 0.7rem;
                font-size: 1.2rem;
            }
            #employee-document-page .employee-document-summary-grid > article > h3 + p {
                font-size: 0.65rem;
            }
            #employee-document-page .employee-document-summary-grid > article > p:last-child {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #employee-document-page .employee-document-reveal,
            #employee-document-page .employee-document-icon-pop,
            #employee-document-page .employee-document-progress-fill,
            #employee-document-page .employee-document-card-motion {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
</head>
<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    @include('components.employeeSideBar')

    <!-- MAIN -->
    <main class="flex-1 ml-16 transition-all duration-300">
<div id="employee-document-page" class="p-4 md:p-8 space-y-8 pt-4">
        @php
            $allDocumentCount = $allDocuments->count();
            $folderCount = $folders->count();
            $missingDocumentCount = count($missingDocuments ?? []);
            $uploadedRequiredCount = max($allDocumentCount - $missingDocumentCount, 0);
            $completionBase = max($allDocumentCount + $missingDocumentCount, 1);
            $completionPercent = min((int) round(($uploadedRequiredCount / $completionBase) * 100), 100);
        @endphp

        <section class="employee-document-reveal relative overflow-hidden rounded-[2rem] border border-emerald-950/70 bg-[linear-gradient(135deg,_#020617_0%,_#020617_42%,_#111827_68%,_#064e3b_100%)] p-6 text-white shadow-2xl md:p-8" style="--employee-document-delay: 0ms;">
            <div class="absolute -right-8 -top-10 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-24 w-24 rounded-full bg-emerald-300/10 blur-3xl"></div>
            <div class="relative grid gap-6 xl:grid-cols-[1.7fr_1fr] xl:items-end">
                <div class="space-y-5">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-emerald-100">
                        Document Center
                    </div>
                    <div>
                        <h3 class="text-3xl font-black tracking-tight md:text-5xl">Keep your employee records complete, organized, and easy to retrieve.</h3>
                        <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-50 md:text-base">
                            Upload required files, organize personal folders, and track missing requirements from one document workspace.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                        <div class="employee-document-card-motion employee-document-reveal rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm" style="--employee-document-delay: 80ms;">
                            <p class="text-xs uppercase tracking-wide text-emerald-100">All Documents</p>
                            <p class="mt-2 text-2xl font-black">{{ $allDocumentCount }}</p>
                        </div>
                        <div class="employee-document-card-motion employee-document-reveal rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm" style="--employee-document-delay: 120ms;">
                            <p class="text-xs uppercase tracking-wide text-emerald-100">Folders</p>
                            <p class="mt-2 text-2xl font-black">{{ $folderCount }}</p>
                        </div>
                        <div class="employee-document-card-motion employee-document-reveal rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm" style="--employee-document-delay: 160ms;">
                            <p class="text-xs uppercase tracking-wide text-emerald-100">Missing</p>
                            <p class="mt-2 text-2xl font-black">{{ $missingDocumentCount }}</p>
                        </div>
                        <div class="employee-document-card-motion employee-document-reveal rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm" style="--employee-document-delay: 200ms;">
                            <p class="text-xs uppercase tracking-wide text-emerald-100">Completion</p>
                            <p class="mt-2 text-2xl font-black">{{ $completionPercent }}%</p>
                        </div>
                    </div>
                </div>

                <div class="employee-document-card-motion employee-document-reveal rounded-[1.75rem] border border-white/10 bg-white/10 p-5 backdrop-blur-sm" style="--employee-document-delay: 120ms;">
                    <div class="mb-4 flex justify-end">
                        <div class="relative group">
                            <button class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-white backdrop-blur-sm transition hover:bg-white/20">
                                <i class="fa fa-user"></i>
                            </button>

                            <div class="absolute right-0 z-50 mt-3 invisible w-48 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                                <a href="{{ route('employee.employeeProfile', array_filter(['tab_session' => request()->query('tab_session')])) }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fa fa-user"></i>
                                    My Profile
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    @if (request()->filled('tab_session'))
                                        <input type="hidden" name="tab_session" value="{{ request()->query('tab_session') }}">
                                    @endif
                                    <button type="submit" class="flex w-full items-center gap-3 px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">
                                        <i class="fa fa-sign-out"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-100">Records Snapshot</p>
                    <div class="mt-5 space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-emerald-50">Requirements completed</span>
                                <span class="font-semibold">{{ $completionPercent }}%</span>
                            </div>
                            <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-white/15">
                                <div class="employee-document-progress-fill h-full rounded-full bg-emerald-300" style="width: {{ $completionPercent }}%; --employee-document-delay: 220ms;"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="employee-document-card-motion rounded-2xl bg-white/10 p-4">
                                <p class="text-xs uppercase tracking-wide text-emerald-100">Latest Upload</p>
                                <p class="mt-2 text-sm font-bold text-white">{{ $latestDocument?->type ?: ($latestDocument?->filename ?? 'None yet') }}</p>
                            </div>
                            <div class="employee-document-card-motion rounded-2xl bg-white/10 p-4">
                                <p class="text-xs uppercase tracking-wide text-emerald-100">Viewing</p>
                                <p class="mt-2 text-sm font-bold text-white">{{ $activeFolderLabel }}</p>
                            </div>
                        </div>
                        <p class="text-xs leading-5 text-emerald-50">
                            Keep required files updated to avoid delays in onboarding, payroll processing, and employee record validation.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="employee-document-summary-grid grid grid-cols-2 gap-5 xl:grid-cols-4">
            <article class="employee-document-card-motion employee-document-reveal rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm" style="--employee-document-delay: 120ms;">
                <div class="flex items-start justify-between gap-4">
                    <div class="employee-document-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-lg shadow-slate-900/20" style="--employee-document-delay: 180ms;">
                        <i class="fa-solid fa-folder-open text-2xl"></i>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Workspace</span>
                </div>
                <h3 class="mt-8 text-3xl font-black text-slate-900">{{ $allDocumentCount }}</h3>
                <p class="mt-1 text-sm font-medium text-slate-600">Stored Files</p>
                <p class="mt-4 text-xs leading-5 text-slate-500">Total uploaded files currently saved across your personal folders and unfiled records.</p>
            </article>

            <article class="employee-document-card-motion employee-document-reveal rounded-[1.75rem] border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-6 shadow-sm" style="--employee-document-delay: 160ms;">
                <div class="flex items-start justify-between gap-4">
                    <div class="employee-document-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500 text-white shadow-lg shadow-emerald-500/20" style="--employee-document-delay: 220ms;">
                        <i class="fa-solid fa-circle-check text-2xl"></i>
                    </div>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Ready</span>
                </div>
                <h3 class="mt-8 text-3xl font-black text-slate-900">{{ $uploadedRequiredCount }}</h3>
                <p class="mt-1 text-sm font-medium text-slate-600">Completed Requirements</p>
                <p class="mt-4 text-xs leading-5 text-slate-500">Documents already uploaded and counted toward your required employee file submission.</p>
            </article>

            <article class="employee-document-card-motion employee-document-reveal rounded-[1.75rem] border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-6 shadow-sm" style="--employee-document-delay: 200ms;">
                <div class="flex items-start justify-between gap-4">
                    <div class="employee-document-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-lg shadow-amber-500/20" style="--employee-document-delay: 260ms;">
                        <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                    </div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Needs Action</span>
                </div>
                <h3 class="mt-8 text-3xl font-black text-slate-900">{{ $missingDocumentCount }}</h3>
                <p class="mt-1 text-sm font-medium text-slate-600">Missing Requirements</p>
                <p class="mt-4 text-xs leading-5 text-slate-500">Use the upload panel to submit any missing files listed under your 201 file requirements.</p>
            </article>

            <article class="employee-document-card-motion employee-document-reveal rounded-[1.75rem] border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-6 shadow-sm" style="--employee-document-delay: 240ms;">
                <div class="flex items-start justify-between gap-4">
                    <div class="employee-document-icon-pop flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-500 text-white shadow-lg shadow-sky-500/20" style="--employee-document-delay: 300ms;">
                        <i class="fa-solid fa-folder-tree text-2xl"></i>
                    </div>
                    <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">Organized</span>
                </div>
                <h3 class="mt-8 text-3xl font-black text-slate-900">{{ $folderCount }}</h3>
                <p class="mt-1 text-sm font-medium text-slate-600">Created Folders</p>
                <p class="mt-4 text-xs leading-5 text-slate-500">Custom folders available for grouping personal files, IDs, and supporting employee documents.</p>
            </article>
        </section>

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">

            <!-- 201 FILE -->
            <div id="document-upload-area" class="employee-document-reveal rounded-[2rem] border border-slate-200 bg-white p-5 shadow-sm md:p-6" style="--employee-document-delay: 280ms;">
                <div class="mb-6 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Required Upload</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-900">201 File Submission</h2>
                        <p class="text-sm text-gray-500 mt-2">
                            Upload one document at a time for your employee 201 file.
                        </p>
                    </div>
                    <div class="employee-document-icon-pop relative flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700" style="--employee-document-delay: 340ms;">
                        <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                        @if($missingDocumentCount > 0)
                            <span class="absolute -right-2 -top-2 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold leading-none text-white">
                                !
                            </span>
                        @endif
                    </div>
                </div>

                <div class="employee-document-card-motion mb-6 rounded-[1.5rem] border border-emerald-100 bg-gradient-to-r from-emerald-50 to-white p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-emerald-900">Requirement Progress</p>
                            <p class="mt-1 text-xs text-emerald-700">{{ $uploadedRequiredCount }} completed out of {{ $completionBase }} tracked requirements</p>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-emerald-700">{{ $completionPercent }}%</span>
                    </div>
                    <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-emerald-100">
                        <div class="employee-document-progress-fill h-full rounded-full bg-emerald-500" style="width: {{ $completionPercent }}%; --employee-document-delay: 360ms;"></div>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <section class="rounded-[1.5rem] border border-slate-200 bg-slate-50/80 p-4 md:p-5" aria-labelledby="upload-document-heading">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-sm font-black text-emerald-700">1</span>
                        <div>
                            <h3 id="upload-document-heading" class="font-bold text-slate-900">Upload a required document</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Complete the fields below, then save one file.</p>
                        </div>
                    </div>

                    <form action="{{ route('employee.upload_documents') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label for="document_name" class="mb-1 block text-sm font-medium text-gray-700">Document Name</label>
                            <select
                                id="document_name"
                                name="document_name"
                                required
                                @disabled(empty($missingDocuments))
                                aria-describedby="document-name-help"
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                                <option value="" disabled @selected(!in_array(old('document_name'), $missingDocuments ?? [], true))>{{ empty($missingDocuments) ? 'No missing required documents' : 'Select a missing required document' }}</option>
                                @foreach(($missingDocuments ?? []) as $missingDoc)
                                    <option value="{{ $missingDoc }}" @selected(old('document_name') === $missingDoc)>{{ $missingDoc }}</option>
                                @endforeach
                            </select>
                            <p id="document-name-help" class="mt-2 text-xs text-slate-500">{{ empty($missingDocuments) ? 'All required documents have been submitted.' : 'Only requirements you still need to submit are listed.' }}</p>
                        </div>

                        <div>
                            <label for="folder_key" class="mb-1 block text-sm font-medium text-gray-700">Destination Folder</label>
                            <select
                                id="folder_key"
                                name="folder_key"
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                                <option value="">Unfiled</option>
                                @foreach($folders as $folder)
                                    <option value="{{ $folder['key'] }}" @selected(old('folder_key') === $folder['key'])>
                                        {{ $folder['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="employee-document-card-motion rounded-[1.25rem] border-2 border-dashed border-emerald-200 bg-emerald-50/70 p-4">
                            <label for="uploadFile" class="mb-2 block text-sm font-medium text-gray-700">Attach File</label>
                            <input
                                id="uploadFile"
                                type="file"
                                name="uploadFile"
                                required
                                class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-200"
                            >
                            <p class="mt-2 text-xs text-gray-500">PDF, XLSX, DOC, or DOCX up to 5 MB</p>
                        </div>

                        <button
                            type="submit"
                            @disabled(empty($missingDocuments))
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700 sm:w-auto"
                        >
                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Document
                        </button>
                    </form>
                </section>

                <section id="missing-documents-section" class="mt-5 rounded-[1.5rem] border border-slate-200 bg-white p-4 md:p-5" aria-labelledby="requirements-heading">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-rose-100 text-sm font-black text-rose-700">2</span>
                        <div>
                            <h3 id="requirements-heading" class="font-bold text-slate-900">Requirements needing attention</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Use this checklist when naming your next upload.</p>
                        </div>
                    </div>
                    @if(!empty($missingDocuments))
                        <div class="rounded-[1.25rem] border border-rose-200 bg-rose-50 p-4">
                            <p class="text-xs font-semibold text-rose-700 mb-2">Missing Document(s)</p>
                            <ul class="list-disc ml-5 text-xs text-rose-700 space-y-1">
                                @foreach($missingDocuments as $missingDoc)
                                    <li>{{ $missingDoc }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="rounded-[1.25rem] border border-green-200 bg-green-50 p-4 text-xs text-green-700">
                            Complete: no missing required documents.
                        </div>
                    @endif

                    @if(!empty($documentNotice))
                        <div class="mt-4 rounded-[1.25rem] border border-amber-200 bg-amber-50 p-4">
                            <p class="mb-2 text-xs font-semibold text-amber-700">Admin Notice</p>
                            <p class="text-sm leading-6 text-amber-900">{{ $documentNotice }}</p>
                        </div>
                    @endif
                </section>

                <section class="mt-5 rounded-[1.5rem] border border-slate-200 bg-white p-4 md:p-5" aria-labelledby="latest-upload-heading">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-100 text-sm font-black text-sky-700">3</span>
                        <h3 id="latest-upload-heading" class="font-bold text-slate-900">Latest Upload</h3>
                    </div>
                    @if($latestDocument)
                        <div class="employee-document-card-motion rounded-[1.5rem] border border-green-300 bg-green-50 p-4">
                            <div class="flex items-center gap-3">
                                <span class="employee-document-icon-pop is-visible icon bg-green-200 text-green-600 w-10 h-10 rounded-full flex items-center justify-center">
                                    <i class="fa-solid fa-circle-check text-xl"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-gray-800 truncate">{{ $latestDocument->type ?: ($latestDocument->filename ?? 'Document') }}</p>
                                    <p class="text-sm text-gray-600 truncate">{{ $latestDocument->filename }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Uploaded - {{ $latestDocument->formatted_size }} - {{ $latestDocument->formatted_created_at }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="employee-document-card-motion rounded-[1.5rem] border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                            No uploaded document yet.
                        </div>
                    @endif
                </section>
            </div>

            <!-- PERSONAL DOCUMENTS -->
            <div id="document-folder-area" class="employee-document-reveal rounded-[2rem] border border-slate-200 bg-white p-5 shadow-sm md:p-6" style="--employee-document-delay: 320ms;">
                <div class="flex flex-col gap-4 mb-6 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-700">Personal Workspace</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-900">My Personal Documents</h2>
                        <p class="text-gray-500 text-sm mt-2">
                            Create folders, then upload files into the folder you want.
                        </p>
                    </div>

                    <form action="{{ route('employee.document.folder.store') }}" method="POST" class="employee-document-card-motion flex w-full flex-col gap-2 rounded-[1.5rem] border border-sky-200 bg-sky-50 p-4 lg:w-auto lg:min-w-[20rem]">
                        @csrf
                        <label for="folder_name" class="text-xs font-semibold uppercase tracking-wide text-sky-900">Create Folder</label>
                        <div class="flex gap-2">
                            <input
                                id="folder_name"
                                type="text"
                                name="folder_name"
                                value="{{ old('folder_name') }}"
                                placeholder="e.g. Government IDs"
                                class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                            >
                            <button
                                type="submit"
                                class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700"
                            >
                                <i class="fa-solid fa-folder-plus"></i>
                                Create
                            </button>
                        </div>
                        <label for="new-folder-parent" class="text-xs font-medium text-sky-900">Create in</label>
                        <select id="new-folder-parent" name="parent_folder_id" class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm text-gray-900">
                            <option value="">Top level</option>
                            @foreach ($folders->where('owned', true) as $parentOption)
                                <option value="{{ $parentOption['id'] }}" @selected((string) old('parent_folder_id') === (string) $parentOption['id'])>{{ $parentOption['name'] }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @fragment('document-workspace')
                <div id="document-workspace">
                @php
                    $folderSession = request()->filled('tab_session') ? ['tab_session' => request()->query('tab_session')] : [];
                    $openFolder = $folders->firstWhere('key', $selectedFolderKey);
                    $parentFolder = $openFolder && $openFolder['parent_id'] !== null
                        ? $folders->firstWhere('id', $openFolder['parent_id'])
                        : null;
                    $visibleFolders = $folders->whereStrict('parent_id', $openFolder['id'] ?? null);
                    $subfolderCounts = $folders->whereNotNull('parent_id')->countBy('parent_id');
                @endphp
                <div class="employee-document-card-motion mb-5 rounded-[1.5rem] border border-sky-200 bg-gradient-to-r from-sky-50 to-cyan-50 p-4">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="employee-document-icon-pop is-visible flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-500 text-white shadow-sm">
                                <i class="fa-solid fa-folder-open"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-sky-950">Document Folder</p>
                                <p class="text-xs text-sky-700">
                                    {{ $allDocuments->count() }} {{ \Illuminate\Support\Str::plural('file', $allDocuments->count()) }} across {{ $folders->count() }} {{ \Illuminate\Support\Str::plural('folder', $folders->count()) }}
                                </p>
                            </div>
                        </div>
                        <div class="rounded-xl bg-white/80 px-3 py-2 text-xs font-medium text-sky-900">
                            Viewing: {{ $activeFolderLabel }}
                        </div>
                    </div>
                </div>

                <div class="mb-3 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-700">Browse Area</p>
                        @if ($openFolder)
                            <nav aria-label="Folder navigation" class="mt-2 flex flex-wrap gap-2">
                                <a data-document-folder-link href="{{ route('employee.employeeDocument', $folderSession, false) }}#document-folder-area"
                                    data-folder-move-target="" data-folder-name="All folders"
                                    title="Drop a subfolder here to move it to the top level"
                                    class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-sky-50 px-3 py-2 text-sm font-semibold text-sky-800 hover:bg-sky-100">
                                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to all folders
                                </a>
                                @if ($parentFolder)
                                    <a data-document-folder-link href="{{ route('employee.employeeDocument', ['folder' => $parentFolder['key']] + $folderSession, false) }}#document-folder-area"
                                        @if ($parentFolder['owned'])
                                            data-folder-move-target="{{ $parentFolder['id'] }}" data-folder-name="{{ $parentFolder['name'] }}"
                                        @endif
                                        class="inline-flex items-center gap-2 rounded-xl border border-sky-200 px-3 py-2 text-sm font-semibold text-sky-800 hover:bg-sky-50">
                                        <i class="fa-solid fa-arrow-up" aria-hidden="true"></i> Up to {{ $parentFolder['name'] }}
                                    </a>
                                @endif
                            </nav>
                            @if ($visibleFolders->contains('owned', true))
                                <p class="mt-2 text-xs text-slate-500">To move a subfolder out, drag it onto <strong>Back to all folders</strong>.</p>
                            @endif
                        @endif
                        <h3 class="mt-2 break-words font-bold text-slate-900">{{ $openFolder ? 'Folders in '.$openFolder['name'] : 'Choose a folder' }}</h3>
                    </div>
                    <p class="text-xs text-slate-500">Drag files or folders onto a folder. On touchscreens, hold a folder first.</p>
                </div>

                <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    @unless ($openFolder)
                    <a data-document-folder-link href="{{ route('employee.employeeDocument', $folderSession, false) }}#document-folder-area"
                        data-folder-move-target=""
                        data-folder-name="All folders"
                        title="Drop a folder here to move it to the top level"
                        class="employee-document-card-motion rounded-2xl border p-4 transition {{ $selectedFolderKey === 'all' ? 'border-sky-400 bg-sky-50 shadow-sm' : 'border-gray-200 bg-white hover:border-sky-200 hover:bg-sky-50/50' }}">
                        <div class="flex items-center gap-3">
                            <span class="employee-document-icon-pop is-visible flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                                <i class="fa-solid fa-layer-group"></i>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">All Files</p>
                                <p class="text-xs text-gray-500">{{ $allDocuments->count() }} {{ \Illuminate\Support\Str::plural('file', $allDocuments->count()) }}</p>
                            </div>
                        </div>
                    </a>

                    <a data-document-folder-link href="{{ route('employee.employeeDocument', ['folder' => 'unfiled'] + $folderSession, false) }}#document-folder-area"
                        data-folder-drop-target
                        data-folder-key=""
                        class="employee-document-card-motion rounded-2xl border p-4 transition {{ $selectedFolderKey === 'unfiled' ? 'border-amber-400 bg-amber-50 shadow-sm' : 'border-gray-200 bg-white hover:border-amber-200 hover:bg-amber-50/60' }}">
                        <div class="flex items-center gap-3">
                            <span class="employee-document-icon-pop is-visible flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                                <i class="fa-solid fa-inbox"></i>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Unfiled</p>
                                <p class="text-xs text-gray-500">{{ $unfiledCount }} {{ \Illuminate\Support\Str::plural('file', $unfiledCount) }}</p>
                            </div>
                        </div>
                    </a>

                    @endunless

                    @foreach($visibleFolders as $folder)
                        @php
                            $subfolderCount = $subfolderCounts->get($folder['id'], 0);
                        @endphp
                        <div
                            data-folder-drop-target
                            data-folder-key="{{ $folder['key'] }}"
                            @if ($folder['owned'])
                                draggable="true"
                                data-folder-drag="{{ $folder['id'] }}"
                                data-folder-name="{{ $folder['name'] }}"
                                data-folder-move-target="{{ $folder['id'] }}"
                                data-folder-parent="{{ $folder['parent_id'] }}"
                                data-folder-move-url="{{ route('employee.document.folder.move', ['folderId' => $folder['id']]) }}"
                            @endif
                            class="employee-document-card-motion rounded-2xl border p-4 transition {{ $folder['owned'] ? 'cursor-grab select-none active:cursor-grabbing' : '' }} {{ $selectedFolderKey === $folder['key'] ? 'border-sky-400 bg-sky-50 shadow-sm' : 'border-gray-200 bg-white hover:border-sky-200 hover:bg-sky-50/50' }}"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <a data-document-folder-link draggable="false" href="{{ route('employee.employeeDocument', ['folder' => $folder['key']] + $folderSession, false) }}#document-folder-area" class="flex min-w-0 flex-1 items-center gap-3 overflow-hidden">
                                    <span class="employee-document-icon-pop is-visible flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-sky-600">
                                        <i class="fa-solid fa-folder" data-folder-icon></i>
                                    </span>
                                    <div class="min-w-0 flex-1 overflow-hidden">
                                        <p class="truncate text-sm font-semibold leading-tight text-gray-900" title="{{ $folder['name'] }}">{{ $folder['name'] }}</p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $folder['count'] }} {{ \Illuminate\Support\Str::plural('file', $folder['count']) }}
                                            @if ($subfolderCount) · {{ $subfolderCount }} {{ \Illuminate\Support\Str::plural('subfolder', $subfolderCount) }} @endif
                                        </p>
                                    </div>
                                </a>

                                @if ($folder['owned'])
                                    <details data-folder-actions class="relative shrink-0">
                                        <summary aria-label="Actions for {{ $folder['name'] }}" class="flex h-10 w-10 list-none cursor-pointer items-center justify-center rounded-full bg-slate-100 text-slate-700 hover:bg-sky-100">
                                            <i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i>
                                        </summary>
                                        <div data-folder-action-panel class="absolute right-0 top-full mt-2 w-52 max-w-[70vw] rounded-xl border border-slate-200 bg-white p-1.5 text-sm shadow-xl">
                                            <button type="button" data-folder-action-toggle="rename" class="block w-full rounded-lg px-3 py-2 text-left font-medium hover:bg-sky-100 hover:text-sky-900">Rename</button>
                                            <button type="button" data-folder-action-toggle="move" class="block w-full rounded-lg px-3 py-2 text-left font-medium hover:bg-sky-100 hover:text-sky-900">Move</button>
                                            <form action="{{ route('employee.document.folder.remove', ['folderKey' => $folder['key']]) }}" method="POST" data-folder-delete="{{ $folder['name'] }}"
                                                data-folder-has-contents="{{ $folder['count'] || $subfolderCount ? 'true' : 'false' }}">
                                                @csrf
                                                @if (isset($folderSession['tab_session']))
                                                    <input type="hidden" name="tab_session" value="{{ $folderSession['tab_session'] }}">
                                                @endif
                                                <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left font-medium text-rose-700 hover:bg-rose-50">Remove</button>
                                            </form>
                                            <form data-folder-action-form="rename" class="hidden space-y-2 border-t border-slate-200 p-2"
                                                action="{{ route('employee.document.folder.rename', ['folderId' => $folder['id']]) }}" method="POST">
                                                @csrf
                                                @if (isset($folderSession['tab_session']))
                                                    <input type="hidden" name="tab_session" value="{{ $folderSession['tab_session'] }}">
                                                @endif
                                                <input aria-label="New folder name" name="folder_name" value="{{ $folder['name'] }}" required maxlength="80" class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-slate-900">
                                                <button type="submit" class="rounded-lg bg-sky-700 px-3 py-1.5 font-semibold text-white">Save name</button>
                                            </form>
                                            <form data-folder-action-form="move" class="hidden space-y-2 border-t border-slate-200 p-2">
                                                <select name="destination" aria-label="Move destination" class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-slate-900">
                                                    <option value="" @disabled($folder['parent_id'] === null)>All folders</option>
                                                    @foreach ($folders->where('owned', true)->where('id', '!=', $folder['id']) as $destination)
                                                        <option value="{{ $destination['id'] }}" @disabled($folder['parent_id'] === $destination['id'])>{{ $destination['name'] }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="rounded-lg bg-sky-700 px-3 py-1.5 font-semibold text-white">Choose destination</button>
                                            </form>
                                        </div>
                                    </details>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    @if($visibleFolders->isEmpty())
                        <div class="employee-document-card-motion rounded-[1.5rem] border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500 sm:col-span-2 xl:col-span-3">
                            {{ $openFolder ? 'No subfolders here yet.' : 'No folders yet. Use Create Folder to add one.' }}
                        </div>
                    @endif
                </div>

                <div class="mb-3 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-700">File Area</p>
                        <h3 class="mt-1 font-bold text-slate-900">{{ $activeFolderLabel }}</h3>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $documents->count() }} {{ \Illuminate\Support\Str::plural('file', $documents->count()) }}
                    </span>
                </div>

                <div data-document-file-list class="max-h-[34rem] space-y-3 overflow-y-auto rounded-[1.5rem] border border-slate-200 bg-slate-50/70 p-3 pr-2">
                    @forelse($documents as $document)
                        @php
                            $fileType = strtoupper(pathinfo((string) ($document->filename ?? ''), PATHINFO_EXTENSION));
                            if ($fileType === '') {
                                $fileType = strtoupper(str_replace('application/', '', (string) ($document->mime_type ?? 'FILE')));
                            }
                            $relativePath = trim(str_replace('\\', '/', (string) ($document->filepath ?? '')), '/');
                            $folderBadge = '';
                            $currentFolderKey = '';
                            if (preg_match('#^uploads/applicant-documents/\d+/([^/]+)/#', $relativePath, $matches)) {
                                $currentFolderKey = (($matches[1] ?? '') === 'unfiled') ? '' : (string) ($matches[1] ?? '');
                                if (($matches[1] ?? '') !== 'unfiled') {
                                    $matchedFolder = $folders->firstWhere('key', $matches[1]);
                                    $folderBadge = is_array($matchedFolder) ? (string) ($matchedFolder['name'] ?? '') : '';
                                }
                            }
                        @endphp
                        <div
                            draggable="true"
                            data-document-drag
                            data-document-id="{{ $document->id }}"
                            data-current-folder-key="{{ $currentFolderKey }}"
                            class="employee-document-card-motion rounded-[1.5rem] border border-gray-200 bg-gradient-to-r from-white to-slate-50 p-4 shadow-sm transition hover:border-sky-200 hover:shadow-md"
                        >
                            <div class="flex items-center gap-4">
                            <span class="employee-document-icon-pop is-visible doc-icon bg-sky-100 text-sky-600 w-11 h-11 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-file-lines"></i>
                            </span>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-medium text-gray-800">{{ $document->type ?: ($document->filename ?? 'Document') }}</p>
                                    @if(!empty($document->is_new))
                                        <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-1 text-[11px] font-semibold text-amber-700">New</span>
                                    @endif
                                    @if(!empty($document->is_previous_application))
                                        <span class="rounded-full border border-slate-300 bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-700">Previous Application</span>
                                    @endif
                                    @if($folderBadge !== '' && $selectedFolderKey === 'all')
                                        <span class="rounded-full bg-sky-100 px-2 py-1 text-[11px] font-medium text-sky-700">{{ $folderBadge }}</span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500">{{ $fileType }} - {{ $document->formatted_size }} - {{ $document->formatted_created_at }}</p>
                            </div>
                            <a
                                href="{{ route('employee.employeeDocument.view', ['id' => $document->id] + $folderSession, false) }}"
                                target="_blank"
                                rel="noopener"
                                draggable="false"
                                class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm font-semibold text-sky-800 hover:bg-sky-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600"
                                aria-label="View {{ $document->filename ?: 'file' }} (opens in a new tab)"
                            >
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                <span class="sr-only sm:not-sr-only">View file</span>
                            </a>
                            <div data-document-menu class="relative flex items-center gap-2 group/menu">
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-300"
                                    title="More options"
                                >
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>

                                <div data-document-menu-panel class="invisible absolute right-0 top-full z-20 w-56 overflow-y-auto overscroll-contain rounded-xl border border-gray-200 bg-white p-2 opacity-0 shadow-lg group-hover/menu:visible group-hover/menu:opacity-100 group-focus-within/menu:visible group-focus-within/menu:opacity-100">
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm text-gray-600 hover:bg-gray-50"
                                        data-move-toggle
                                    >
                                        <span class="flex items-center gap-2">
                                            <i class="fa-solid fa-folder-tree w-4"></i>
                                            Move folder
                                        </span>
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </button>

                                    <div class="mt-2 hidden rounded-xl border border-sky-100 bg-sky-50 p-2" data-move-panel>
                                        <p class="mb-2 px-2 text-[11px] font-semibold uppercase tracking-wide text-sky-700">Choose Folder</p>
                                        <form action="{{ route('employee.document.move', ['id' => $document->id]) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="folder_key" value="">
                                            <button
                                                type="submit"
                                                class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs text-gray-600 hover:bg-white"
                                            >
                                                <i class="fa-solid fa-inbox w-4 text-amber-600"></i>
                                                Unfiled
                                            </button>
                                        </form>
                                        @forelse($folders as $folderOption)
                                            <form action="{{ route('employee.document.move', ['id' => $document->id]) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="folder_key" value="{{ $folderOption['key'] }}">
                                                <button
                                                    type="submit"
                                                    class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs text-gray-600 hover:bg-white"
                                                >
                                                    <i class="fa-solid fa-folder w-4 text-sky-600"></i>
                                                    <span class="truncate">{{ $folderOption['name'] }}</span>
                                                </button>
                                            </form>
                                        @empty
                                            <p class="px-2 py-2 text-xs text-gray-500">No folders created yet.</p>
                                        @endforelse
                                    </div>

                                    <button
                                        type="button"
                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-gray-500 hover:bg-gray-50"
                                        onclick="return false;"
                                    >
                                        <i class="fa-solid fa-box-archive w-4"></i>
                                        Archive
                                    </button>

                                    <form action="{{ route('employee.remove_document', ['id' => $document->id]) }}" method="POST" onsubmit="return confirm('Remove this file?');">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50"
                                        >
                                            <i class="fa-solid fa-trash w-4"></i>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                            </div>
                        </div>
                    @empty
                        <div class="employee-document-card-motion rounded-[1.5rem] border border-dashed border-gray-300 bg-gray-50 p-6 text-sm text-gray-500">
                            No files in {{ strtolower($activeFolderLabel) }} yet.
                        </div>
                    @endforelse
                </div>
                </div>
                @endfragment
                <p id="document-folder-status" role="status" class="mt-3 hidden text-sm text-rose-700"></p>
            </div>

        </div>
    </div>
    </main>
</div>

<style>
.nav {
    @apply flex px-4 py-3 rounded-lg hover:bg-gray-100 cursor-pointer;
}
.nav.active {
    @apply bg-indigo-500 text-white;
}
.status {
    @apply flex items-center gap-4 border rounded-xl p-4 mb-3;
}
.uploaded {
    @apply bg-green-50 border-green-200;
}
.pending {
    @apply bg-yellow-50 border-yellow-200;
}
.icon {
    @apply w-9 h-9 rounded-full flex items-center justify-center;
}
.doc {
    @apply flex items-center gap-4 border rounded-xl p-4 mb-4;
}
.doc-icon {
    @apply w-12 h-12 rounded-xl flex items-center justify-center;
}
.view {
    @apply text-indigo-600 font-medium text-sm hover:underline;
}
</style>

<form id="dragMoveForm" method="POST" action="{{ url('employee/document/__DOC_ID__/move') }}" class="hidden">
    @csrf
    <input type="hidden" name="folder_key" id="dragMoveFolderKey" value="">
</form>

<form id="dragMoveFolderForm" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="parent_folder_id" value="">
    <input type="hidden" name="current_folder" value="">
    @if (request()->filled('tab_session'))
        <input type="hidden" name="tab_session" value="{{ request()->input('tab_session') }}">
    @endif
</form>

<dialog id="folder-confirmation" aria-labelledby="folder-confirmation-title" aria-describedby="folder-confirmation-message"
    class="m-auto w-[calc(100%_-_2rem)] max-w-md rounded-3xl border border-slate-200 bg-white p-6 text-slate-900 shadow-2xl">
    <div class="flex items-start gap-4">
        <span id="folder-confirmation-icon" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl" aria-hidden="true"></span>
        <div class="min-w-0">
            <h2 id="folder-confirmation-title" class="text-lg font-bold"></h2>
            <p id="folder-confirmation-message" class="mt-1 break-words text-sm leading-6 text-slate-600"></p>
        </div>
    </div>
    <form method="dialog" class="mt-6 flex justify-end gap-2">
        <button value="cancel" autofocus class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold">Cancel</button>
        <button id="folder-confirmation-action" value="confirm" class="rounded-xl px-4 py-2 text-sm font-semibold text-white"></button>
    </form>
</dialog>

<script>
    const initEmployeeDocumentAnimation = () => {
        const page = document.getElementById('employee-document-page');
        if (!page) return;

        const animatedItems = page.querySelectorAll('.employee-document-reveal, .employee-document-progress-fill');

        if (!('IntersectionObserver' in window)) {
            animatedItems.forEach((item) => item.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.14,
            rootMargin: '0px 0px -40px 0px',
        });

        animatedItems.forEach((item) => observer.observe(item));
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEmployeeDocumentAnimation, { once: true });
    } else {
        initEmployeeDocumentAnimation();
    }

    const sidebar = document.querySelector('aside');
    const main = document.querySelector('main');

    if (sidebar && main) {
        sidebar.addEventListener('mouseenter', function() {
            main.classList.remove('ml-16');
            main.classList.add('ml-56');
        });

        sidebar.addEventListener('mouseleave', function() {
            main.classList.remove('ml-56');
            main.classList.add('ml-16');
        });
    }

    const dragMoveForm = document.getElementById('dragMoveForm');
    const dragMoveFolderKeyInput = document.getElementById('dragMoveFolderKey');
    const moveActionTemplate = dragMoveForm?.getAttribute('action') ?? '';
    let draggedDocumentId = null;
    let draggedCurrentFolderKey = null;

    const bindDocumentWorkspace = (workspace) => {
        const fileList = workspace.querySelector('[data-document-file-list]');
        workspace.querySelectorAll('[data-document-menu]').forEach((menu) => {
            const menuPanel = menu.querySelector('[data-document-menu-panel]');
            const movePanel = menu.querySelector('[data-move-panel]');
            const positionMenu = () => {
                const buttonBounds = menu.getBoundingClientRect();
                const listBounds = fileList.getBoundingClientRect();
                const spaceBelow = Math.max(0, Math.min(listBounds.bottom, window.innerHeight) - buttonBounds.bottom);
                const spaceAbove = Math.max(0, buttonBounds.top - Math.max(listBounds.top, 0));
                const menuHeight = menuPanel.scrollHeight + 2;
                const openAbove = menuHeight > spaceBelow && spaceAbove > spaceBelow;
                menuPanel.classList.toggle('top-full', !openAbove);
                menuPanel.classList.toggle('bottom-full', openAbove);
                menuPanel.style.maxHeight = `${Math.floor(openAbove ? spaceAbove : spaceBelow)}px`;
            };

            menu.addEventListener('pointerenter', positionMenu);
            menu.addEventListener('focusin', positionMenu);
            menu.querySelector('[data-move-toggle]').addEventListener('click', () => {
                movePanel.classList.toggle('hidden');
                positionMenu();
            });
        });

        workspace.querySelectorAll('[data-document-drag]').forEach((card) => {
            card.addEventListener('dragstart', function (event) {
                draggedDocumentId = this.dataset.documentId ?? null;
                draggedCurrentFolderKey = this.dataset.currentFolderKey ?? '';
                this.classList.add('opacity-60', 'scale-[0.99]');
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', draggedDocumentId ?? '');
            });

            card.addEventListener('dragend', function () {
                this.classList.remove('opacity-60', 'scale-[0.99]');
                draggedDocumentId = null;
                draggedCurrentFolderKey = null;
                workspace.querySelectorAll('[data-folder-drop-target]').forEach((target) => {
                    target.classList.remove('ring-2', 'ring-sky-300', 'border-sky-400', 'bg-sky-100');
                });
            });
        });

        workspace.querySelectorAll('[data-folder-drop-target]').forEach((target) => {
            target.addEventListener('dragover', function (event) {
                if (!draggedDocumentId) {
                    return;
                }

                event.preventDefault();
                event.dataTransfer.dropEffect = 'move';
                this.classList.add('ring-2', 'ring-sky-300', 'border-sky-400', 'bg-sky-100');
            });

            target.addEventListener('dragleave', function () {
                this.classList.remove('ring-2', 'ring-sky-300', 'border-sky-400', 'bg-sky-100');
            });

            target.addEventListener('drop', function (event) {
                event.preventDefault();
                this.classList.remove('ring-2', 'ring-sky-300', 'border-sky-400', 'bg-sky-100');

                if (!draggedDocumentId || !dragMoveForm || !dragMoveFolderKeyInput || !moveActionTemplate) {
                    return;
                }

                const targetFolderKey = this.dataset.folderKey ?? '';
                if ((draggedCurrentFolderKey ?? '') === targetFolderKey) {
                    return;
                }

                dragMoveForm.setAttribute('action', moveActionTemplate.replace('__DOC_ID__', draggedDocumentId));
                dragMoveFolderKeyInput.value = targetFolderKey;
                dragMoveForm.submit();
            });
        });
    };

    (() => {
        const workspace = document.getElementById('document-workspace');
        if (!workspace) return;

        const folderMoveForm = document.getElementById('dragMoveFolderForm');
        const confirmation = document.getElementById('folder-confirmation');
        const confirmationAction = document.getElementById('folder-confirmation-action');
        const confirmationIcon = document.getElementById('folder-confirmation-icon');
        let confirmedAction = null;
        let folderMovePending = false;
        const confirmFolderAction = (title, message, action, destructive = false) => {
            document.getElementById('folder-confirmation-title').textContent = title;
            document.getElementById('folder-confirmation-message').textContent = message;
            confirmationAction.textContent = title;
            confirmationAction.classList.toggle('bg-rose-700', destructive);
            confirmationAction.classList.toggle('bg-sky-700', !destructive);
            confirmationIcon.classList.toggle('bg-rose-100', destructive);
            confirmationIcon.classList.toggle('text-rose-700', destructive);
            confirmationIcon.classList.toggle('bg-sky-100', !destructive);
            confirmationIcon.classList.toggle('text-sky-700', !destructive);
            confirmationIcon.classList.toggle('fa-trash-can', destructive);
            confirmationIcon.classList.toggle('fa-folder-open', !destructive);
            confirmationIcon.classList.add('fa-solid');
            confirmedAction = action;
            confirmation.returnValue = 'cancel';
            confirmation.showModal();
        };
        confirmation.addEventListener('close', () => {
            const action = confirmedAction;
            confirmedAction = null;
            if (confirmation.returnValue === 'confirm') action?.();
        });
        workspace.addEventListener('submit', (event) => {
            const form = event.target.closest('[data-folder-delete]');
            if (!form) return;
            event.preventDefault();
            form.closest('[data-folder-actions]').open = false;
            const folderName = form.dataset.folderDelete;
            const message = form.dataset.folderHasContents === 'true'
                ? `Remove “${folderName}”? Its files and subfolders will be hidden from the document list. Stored files will be kept.`
                : `Remove “${folderName}” from the document list?`;
            confirmFolderAction('Remove folder', message, () => form.submit(), true);
        });
        let draggedFolder = null;
        let folderTarget = null;
        let touchHold = null;
        const highlightFolderTarget = (element) => {
            const target = element?.closest('[data-folder-move-target]');
            const targetId = target?.dataset.folderMoveTarget;
            const valid = draggedFolder && target &&
                targetId !== draggedFolder.dataset.folderDrag && targetId !== draggedFolder.dataset.folderParent;
            folderTarget?.classList.remove('ring-2', 'ring-sky-400');
            folderTarget = valid ? target : null;
            folderTarget?.classList.add('ring-2', 'ring-sky-400');
        };
        const startFolderDrag = (folder) => {
            draggedFolder = folder;
            folder.classList.add('opacity-60');
        };
        const animateFolderMove = async (source, destination) => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                !source.isConnected || !destination?.isConnected || typeof source.animate !== 'function') return;

            const sourceIcon = source.querySelector('[data-folder-icon]') ?? source;
            const destinationIcon = destination.querySelector('[data-folder-icon]');
            const start = sourceIcon.getBoundingClientRect();
            const end = (destinationIcon ?? destination).getBoundingClientRect();
            const startX = start.left + start.width / 2;
            const startY = start.top + start.height / 2;
            const offsetX = end.left + end.width / 2 - startX;
            const offsetY = end.top + end.height / 2 - startY;

            const flyingFolder = document.createElement('span');
            flyingFolder.className = 'fa-solid fa-folder pointer-events-none fixed z-[100] text-3xl text-sky-500 drop-shadow-lg';
            flyingFolder.setAttribute('aria-hidden', 'true');
            flyingFolder.style.left = `${startX}px`;
            flyingFolder.style.top = `${startY}px`;
            document.body.append(flyingFolder);
            source.classList.add('invisible');
            destinationIcon?.classList.replace('fa-folder', 'fa-folder-open');

            const moveDuration = 720;
            const arcHeight = Math.min(42, Math.abs(offsetX) * 0.15);
            const smoothStep = (value) => value * value * (3 - 2 * value);
            const flightFrames = Array.from({ length: 25 }, (_, index) => {
                const progress = index / 24;
                const x = offsetX * progress;
                const y = offsetY * progress - arcHeight * 4 * progress * (1 - progress);
                const shrink = smoothStep(Math.max(0, (progress - 0.35) / 0.65));
                const tuck = smoothStep(Math.max(0, (progress - 0.78) / 0.22));

                return {
                    transform: `translate(-50%, -50%) translate(${x}px, ${y}px) scale(${1 - 0.92 * shrink})`,
                    opacity: 1 - tuck,
                };
            });
            const destinationPulse = (destinationIcon ?? destination).animate([
                { scale: 1 },
                { scale: 1.24, offset: 0.72 },
                { scale: 1 },
            ], { duration: moveDuration, easing: 'ease-in-out' });

            try {
                await flyingFolder.animate(flightFrames, {
                    duration: moveDuration,
                    easing: 'ease-in-out',
                    fill: 'forwards',
                }).finished;
            } finally {
                destinationPulse.cancel();
                destinationIcon?.classList.replace('fa-folder-open', 'fa-folder');
                source.classList.remove('invisible');
                flyingFolder.remove();
            }
        };
        const requestFolderMove = (source, destinationId, destinationName, destination) => {
            if (folderMovePending || destinationId === source.dataset.folderParent) return;
            const sourceName = source.dataset.folderName;
            confirmFolderAction('Move folder', `Move “${sourceName}” to “${destinationName}”?`, async () => {
                const data = new FormData(folderMoveForm);
                data.set('parent_folder_id', destinationId);
                data.set('current_folder', new URL(window.location.href).searchParams.get('folder') ?? '');
                folderMovePending = true;
                status.classList.add('hidden');
                try {
                    const response = await fetch(source.dataset.folderMoveUrl, {
                        method: 'POST',
                        headers: { Accept: 'application/json' },
                        body: data,
                    });
                    if (response.status !== 204) {
                        const error = await response.json().catch(() => ({}));
                        throw new Error(error.message || 'Could not move this folder. Please try again.');
                    }
                    await animateFolderMove(source, destination).catch(() => {});
                    await loadWorkspace(new URL(window.location.href), 'move');
                } catch (error) {
                    status.textContent = error.message || 'Could not move this folder. Please try again.';
                    status.classList.remove('hidden');
                } finally {
                    folderMovePending = false;
                }
            });
        };

        const finishFolderDrag = (drop) => {
            const source = draggedFolder;
            const destination = folderTarget;
            highlightFolderTarget(null);
            source?.classList.remove('opacity-60');
            draggedFolder = null;
            if (drop && source && destination) {
                requestFolderMove(source, destination.dataset.folderMoveTarget, destination.dataset.folderName, destination);
            }
        };

        workspace.addEventListener('submit', (event) => {
            const form = event.target.closest('[data-folder-action-form="move"]');
            if (!form) return;
            event.preventDefault();
            const option = form.elements.namedItem('destination').selectedOptions[0];
            if (!option || option.disabled) return;
            const destination = Array.from(workspace.querySelectorAll('[data-folder-move-target]'))
                .find((target) => target.dataset.folderMoveTarget === option.value);
            form.closest('[data-folder-actions]').open = false;
            requestFolderMove(form.closest('[data-folder-drag]'), option.value, option.textContent.trim(), destination);
        });

        document.addEventListener('click', (event) => {
            workspace.querySelectorAll('[data-folder-actions][open]').forEach((menu) => {
                if (!menu.contains(event.target)) menu.open = false;
            });
        });
        workspace.addEventListener('keydown', (event) => {
            const menu = event.target.closest('[data-folder-actions][open]');
            if (event.key !== 'Escape' || !menu) return;
            menu.open = false;
            menu.querySelector('summary').focus();
        });

        workspace.addEventListener('dragstart', (event) => {
            const folder = event.target.closest('[data-folder-drag]');
            if (!folder) return;
            if (touchHold || event.target.closest('[data-folder-actions]')) {
                event.preventDefault();
                return;
            }
            startFolderDrag(folder);
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', folder.dataset.folderDrag);
        });
        workspace.addEventListener('dragover', (event) => {
            if (!draggedFolder) return;
            highlightFolderTarget(event.target);
            if (!folderTarget) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
        });
        workspace.addEventListener('dragleave', (event) => {
            if (draggedFolder && !workspace.contains(event.relatedTarget)) highlightFolderTarget(null);
        });
        workspace.addEventListener('drop', (event) => {
            if (!draggedFolder) return;
            event.preventDefault();
            highlightFolderTarget(event.target);
            finishFolderDrag(true);
        });
        workspace.addEventListener('dragend', () => finishFolderDrag(false));

        const cancelTouchHold = () => {
            if (touchHold) window.clearTimeout(touchHold.timer);
            touchHold = null;
        };
        workspace.addEventListener('touchstart', (event) => {
            const folder = event.target.closest('[data-folder-drag]');
            if (event.touches.length !== 1) {
                cancelTouchHold();
                finishFolderDrag(false);
                return;
            }
            if (!folder || event.target.closest('[data-folder-actions]')) return;
            const { clientX, clientY } = event.touches[0];
            touchHold = {
                clientX, clientY,
                timer: window.setTimeout(() => startFolderDrag(folder), 450),
            };
        }, { passive: true });
        workspace.addEventListener('touchmove', (event) => {
            if (!touchHold) return;
            const { clientX, clientY } = event.touches[0];
            if (draggedFolder) {
                event.preventDefault();
                highlightFolderTarget(document.elementFromPoint(clientX, clientY));
            } else if (Math.hypot(clientX - touchHold.clientX, clientY - touchHold.clientY) > 10) {
                cancelTouchHold();
            }
        }, { passive: false });
        workspace.addEventListener('touchend', (event) => {
            if (touchHold && draggedFolder) {
                event.preventDefault();
                const { clientX, clientY } = event.changedTouches[0];
                highlightFolderTarget(document.elementFromPoint(clientX, clientY));
                finishFolderDrag(true);
            }
            cancelTouchHold();
        }, { passive: false });
        workspace.addEventListener('touchcancel', () => {
            cancelTouchHold();
            finishFolderDrag(false);
        });
        workspace.addEventListener('contextmenu', (event) => {
            if (touchHold) event.preventDefault();
        });

        const tabSession = @json(request()->query('tab_session'));
        const status = document.getElementById('document-folder-status');
        let previousMarkup = workspace.innerHTML;
        let activeRequest = 0;
        let requestPending = false;
        const workspaceInUse = () => folderMovePending || confirmation.open || draggedDocumentId || draggedFolder || touchHold || workspace.matches(':focus-within')
            || workspace.querySelector('[data-folder-actions][open]')
            || workspace.querySelector('[data-document-drag]:hover');

        bindDocumentWorkspace(workspace);

        const loadWorkspace = async (url, navigation = null, focusedLink = null) => {
            if (!navigation && (requestPending || document.hidden || workspaceInUse())) return;
            const requestId = ++activeRequest;
            requestPending = true;
            const refreshUrl = new URL(url);
            refreshUrl.hash = '';
            refreshUrl.searchParams.set('refresh_workspace', '1');
            if (tabSession) refreshUrl.searchParams.set('tab_session', tabSession);
            if (navigation) status.classList.add('hidden');

            try {
                const response = await fetch(refreshUrl, {
                    cache: 'no-store',
                    redirect: 'error',
                    signal: AbortSignal.timeout(10000),
                });
                if (!response.ok) throw new Error('Document request failed');

                const html = await response.text();
                if (requestId !== activeRequest) return;
                const updated = new DOMParser().parseFromString(html, 'text/html').getElementById('document-workspace');
                if (!updated) throw new Error('Document workspace missing');
                if (!navigation && (updated.innerHTML === previousMarkup || document.hidden || workspaceInUse())) return;

                const scrollTop = workspace.querySelector('[data-document-file-list]')?.scrollTop ?? 0;
                const restoreFocus = focusedLink && document.activeElement === focusedLink;
                previousMarkup = updated.innerHTML;
                workspace.replaceChildren(...updated.childNodes);
                workspace.querySelector('[data-document-file-list]').scrollTop = navigation && navigation !== 'move' ? 0 : scrollTop;
                bindDocumentWorkspace(workspace);
                if (restoreFocus) {
                    Array.from(workspace.querySelectorAll('[data-document-folder-link]'))
                        .find((link) => link.href === url.href)?.focus({ preventScroll: true });
                }
                if (navigation === 'push' && url.href !== window.location.href) {
                    history.pushState(null, '', url);
                }
            } catch {
                if (navigation && requestId === activeRequest) {
                    status.textContent = navigation === 'move'
                        ? 'Folder moved, but the list could not be updated.'
                        : 'Could not open this folder. Please try again.';
                    status.classList.remove('hidden');
                }
            } finally {
                if (requestId === activeRequest) requestPending = false;
            }
        };

        workspace.addEventListener('click', (event) => {
            const action = event.target.closest('[data-folder-action-toggle]');
            if (action) {
                action.closest('[data-folder-actions]').querySelectorAll('[data-folder-action-form]').forEach((form) => {
                    const isSelected = form.dataset.folderActionForm === action.dataset.folderActionToggle;
                    form.classList.toggle('hidden', !isSelected);
                    if (isSelected) form.querySelector('input:not([type="hidden"]), select')?.focus();
                });
                return;
            }
            const link = event.target.closest('[data-document-folder-link]');
            if (!link || event.defaultPrevented || event.button !== 0
                || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            event.preventDefault();
            loadWorkspace(new URL(link.href), 'push', link);
        });

        window.addEventListener('popstate', () => loadWorkspace(new URL(window.location.href), 'history'));
        const refreshWorkspace = () => loadWorkspace(new URL(window.location.href));
        window.setInterval(refreshWorkspace, 30000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) refreshWorkspace();
        });
    })();

</script>

</body>
</html>



