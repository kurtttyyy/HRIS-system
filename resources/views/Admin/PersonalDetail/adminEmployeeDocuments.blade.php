<!-- Documents -->
<div x-show="tab === 'documents'" x-transition class="employee-documents w-full space-y-4 p-4 sm:p-6">
    <style>
        .employee-documents,
        .doc-archive-panel {
            container-type: inline-size;
        }
        @container (min-width: 46rem) {
            .employee-documents-layout {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }
        }
        @container (min-width: 18rem) {
            .doc-folder-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .doc-archive-panel {
            display: flex;
            flex-direction: column;
            min-height: 0;
            background:
                radial-gradient(circle at top right, rgba(14, 165, 233, 0.12), transparent 34%),
                radial-gradient(circle at bottom left, rgba(245, 158, 11, 0.08), transparent 30%),
                linear-gradient(180deg, #fbfffd 0%, #f7fafc 100%);
        }

        .doc-archive-list {
            align-content: start;
            padding: 0.35rem;
        }

        .employee-documents textarea {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .employee-documents textarea::-webkit-scrollbar {
            display: none;
        }

        .doc-folder-card {
            position: relative;
            overflow: hidden;
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }

        .doc-folder-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.72), rgba(255, 255, 255, 0));
            pointer-events: none;
            opacity: 0.9;
        }

        .doc-folder-card:hover {
            transform: translateY(-4px);
        }

        .doc-folder-unfiled {
            background: linear-gradient(180deg, rgba(255, 251, 235, 0.98), rgba(255, 255, 255, 1));
            border-color: rgba(245, 158, 11, 0.45);
            box-shadow: 0 10px 26px rgba(245, 158, 11, 0.12);
        }

        .doc-folder-regular {
            background: linear-gradient(180deg, rgba(240, 249, 255, 0.98), rgba(255, 255, 255, 1));
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 0 10px 26px rgba(14, 165, 233, 0.1);
        }

        .doc-folder-count {
            position: absolute;
            top: -0.35rem;
            right: -0.35rem;
            min-width: 1.25rem;
            justify-content: center;
            border-radius: 999px;
            padding: 0.23rem 0.32rem;
            font-size: 0.74rem;
            font-weight: 800;
            line-height: 1;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .doc-folder-count-amber {
            background: #fff7ed;
            color: #b45309;
            border: 1px solid #fed7aa;
        }

        .doc-folder-count-sky {
            background: #f0f9ff;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .doc-folder-icon {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85), 0 8px 18px rgba(15, 23, 42, 0.1);
        }

        html[data-theme="dark"] .doc-archive-panel,
        html[data-theme="dark"] .doc-folder-card {
            background: #18253a;
        }
        html[data-theme="dark"] .doc-folder-card {
            border-color: #475569;
            box-shadow: none;
        }
        html[data-theme="dark"] .doc-folder-card::before {
            opacity: 0;
        }
        html[data-theme="dark"] .doc-folder-card + div > button {
            color: #bae6fd;
        }
        html[data-theme="dark"] .doc-folder-card + div > button:hover {
            background-color: #334155;
        }
        html[data-theme="dark"] .employee-document-upload-picker {
            background: #111c30;
            border-color: #56768a;
        }
        html[data-theme="dark"] .employee-documents .bg-white.text-amber-700,
        html[data-theme="dark"] .employee-document-upload-picker .bg-white.text-emerald-600 {
            color: #e2e8f0;
        }
        html[data-theme="dark"] .employee-documents :is(.text-amber-700, .text-rose-700, .text-emerald-700):not([class*="bg-"]) {
            color: #e2e8f0;
        }
    </style>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="employee-documents-layout grid items-start gap-4">
        <div class="min-w-0 space-y-4">
            <form action="{{ route('admin.saveRequiredDocuments') }}" method="POST" class="employee-profile-section-card rounded-2xl p-4 sm:p-5">
                @csrf
                <input type="hidden" name="applicant_id" :value="selectedEmployee?.applicant?.id">
                <input type="hidden" name="user_id" :value="selectedEmployee?.id">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-amber-700">
                            Requirement Rules
                        </div>
                        <h3 class="mt-4 text-xl font-black tracking-tight text-slate-900">Required documents notice</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Define what the employee still needs to submit and add an admin note for follow-up.
                        </p>
                    </div>
                    <span
                        class="inline-flex w-fit shrink-0 rounded-full border border-rose-200 bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700"
                        x-show="(selectedEmployee?.applicant?.missing_documents ?? []).length"
                        x-text="`${(selectedEmployee?.applicant?.missing_documents ?? []).length} Missing`"
                    ></span>
                </div>

                <div class="mt-5 space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Required Document Types</label>
                        <textarea
                            name="required_documents"
                            rows="7"
                            x-model="selectedEmployee.applicant.required_documents_text"
                            placeholder="One per line, e.g.&#10;NBI Clearance&#10;TOR&#10;Medical Certificate"
                            class="min-h-[13rem] w-full resize-y rounded-2xl border border-amber-200 bg-white/95 px-4 py-3 text-sm leading-6 text-slate-700 outline-none transition focus:border-amber-400 focus:ring-2 focus:ring-amber-100"
                        ></textarea>
                        <p class="mt-1 text-xs text-slate-500">Enter one document type per line.</p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Admin Notice</label>
                        <textarea
                            name="document_notice"
                            rows="3"
                            x-model="selectedEmployee.applicant.document_notice"
                            placeholder="Example: Please submit missing documents before month end."
                            class="w-full rounded-2xl border border-amber-200 bg-white/95 px-4 py-3 text-sm leading-6 text-slate-700 outline-none transition focus:border-amber-400 focus:ring-2 focus:ring-amber-100"
                        ></textarea>
                    </div>
                </div>

                <div x-show="(selectedEmployee?.applicant?.missing_documents ?? []).length" class="mt-5 rounded-[1.25rem] border border-rose-200 bg-white/95 p-4 shadow-sm">
                    <p class="text-sm font-semibold text-rose-700">Missing Documents</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <template x-for="requiredDoc in (selectedEmployee?.applicant?.missing_documents ?? [])" :key="requiredDoc">
                            <span class="inline-flex items-center gap-2 rounded-full bg-rose-100 px-3 py-1 text-xs font-medium text-rose-700">
                                <span x-text="requiredDoc"></span>
                                <button
                                    type="button"
                                    class="text-rose-700 transition hover:text-rose-900"
                                    title="Remove missing requirement"
                                    @click.prevent="removeMissingDocumentNeed(requiredDoc)"
                                >
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </span>
                        </template>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Click the `x`, then save to apply the change permanently.</p>
                </div>

                <div class="mt-5 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-600 disabled:cursor-not-allowed disabled:opacity-50"
                        :disabled="!selectedEmployee?.applicant?.id"
                    >
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        Save Notice
                    </button>
                </div>
            </form>

            <form action="{{ route('admin.addDocument') }}" method="POST" enctype="multipart/form-data" class="employee-profile-section-card rounded-2xl p-4 sm:p-5">
                @csrf

                <input type="hidden" name="applicant_id" :value="selectedEmployee?.applicant?.id">
                <input type="hidden" name="user_id" :value="selectedEmployee?.id">

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-700">
                            Upload Desk
                        </div>
                        <h3 class="mt-4 text-xl font-black tracking-tight text-slate-900">Upload new document</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Add a named document to this employee profile for preview and download.
                        </p>
                    </div>
                    <div class="hidden aspect-square h-14 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 sm:flex">
                        <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                    </div>
                </div>

                <div class="mt-5">
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Document Name</label>
                    <input
                        type="text"
                        name="document_name"
                        placeholder="e.g. Resume, Offer Letter"
                        required
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-2 focus:ring-emerald-100"
                    >
                </div>

                <label class="employee-document-upload-picker mt-5 block cursor-pointer overflow-hidden rounded-[1.5rem] border-2 border-dashed border-emerald-200 bg-emerald-50 px-4 py-6 text-center transition hover:border-emerald-400">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl bg-white text-emerald-600 shadow-sm">
                        <i class="fa-solid fa-file-arrow-up text-2xl"></i>
                    </div>
                    <h4 class="mt-4 text-lg font-bold text-slate-900">Choose a document file</h4>
                    <p class="mt-2 text-sm text-slate-500">PDF, DOC, and DOCX files are supported.</p>

                    <input
                        type="file"
                        name="documents"
                        accept=".pdf,.doc,.docx"
                        required
                        class="mt-5 block w-full text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-emerald-500 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-600"
                    >
                </label>

                <div class="mt-5 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        <i class="fa-solid fa-upload text-xs"></i>
                        Save Document
                    </button>
                </div>
            </form>
        </div>

        <div class="doc-archive-panel employee-profile-section-card rounded-2xl p-4 sm:p-5">
            <div class="border-b border-slate-200/80 pb-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-600">
                        Archive
                    </div>
                    <span class="whitespace-nowrap rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600"
                          x-text="currentDocumentCount() + (Number(currentDocumentCount()) === 1 ? ' file' : ' files')"></span>
                </div>
                <h3 class="mt-3 text-xl font-bold leading-tight tracking-tight text-slate-900 [overflow-wrap:anywhere]" x-text="selectedDocumentFolderKey() === 'all' ? 'Document folders' : selectedDocumentFolderName()"></h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    <span x-show="selectedDocumentFolderKey() === 'all'">Open a folder to review the files saved by the employee.</span>
                    <span x-show="selectedDocumentFolderKey() !== 'all'">Browse subfolders and review files in this folder.</span>
                </p>
            </div>

            <p x-show="employeeDocumentMoveStatus" x-text="employeeDocumentMoveStatus" role="status" class="mt-3 text-sm font-semibold text-emerald-700"></p>

            <div x-show="selectedDocumentFolderKey() !== 'all'" class="mt-4">
                <button
                    type="button"
                    @click="openDocumentFolder(parentDocumentFolderKey())"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </button>
            </div>

            <div x-show="selectedDocumentFolderKey() === 'all' || applicantChildFolders().length > 0" class="doc-archive-list doc-folder-grid mt-4 grid grid-cols-1 gap-3">
                <button
                    x-show="selectedDocumentFolderKey() === 'all'"
                    type="button"
                    @click="openDocumentFolder('unfiled')"
                    class="doc-folder-card doc-folder-unfiled group min-h-[9.25rem] rounded-[1.35rem] border p-4 text-left"
                >
                    <div class="relative z-[1] flex h-full flex-col justify-between gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="text-base font-bold text-slate-900">Unfiled</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-1 items-center justify-center">
                            <div class="doc-folder-icon relative flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                                <i class="fa-solid fa-inbox"></i>
                                <span class="doc-folder-count doc-folder-count-amber inline-flex items-center" x-text="selectedEmployee?.applicant?.unfiled_count ?? 0"></span>
                            </div>
                        </div>
                    </div>
                </button>

                <template x-for="folder in applicantChildFolders()" :key="folder.key">
                  <div class="relative min-w-0">
                    <button
                        type="button"
                        @click="openDocumentFolder(folder.key)"
                        class="doc-folder-card doc-folder-regular group min-h-[9.25rem] w-full rounded-[1.35rem] border p-4 text-left"
                    >
                        <div class="relative z-[1] flex h-full flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="truncate text-base font-bold text-slate-900" :class="{ 'mr-8': folder.id }" x-text="folder.name" :title="folder.name"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-1 items-center justify-center">
                                <div class="doc-folder-icon relative flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                                    <i class="fa-solid fa-folder"></i>
                                    <span class="doc-folder-count doc-folder-count-sky inline-flex items-center"
                                          x-text="(folder.count ?? 0) + applicantChildFolders(folder.key).length"></span>
                                </div>
                            </div>
                        </div>
                    </button>
                    <div x-data="{ actionsOpen: false }" x-show="folder.id" @click.outside="actionsOpen = false"
                         @keydown.escape.stop="if (actionsOpen) { actionsOpen = false; $refs.folderActions.focus() }"
                         class="absolute right-3 top-3 z-[2]">
                        <button type="button" x-ref="folderActions" @click="actionsOpen = !actionsOpen"
                                :aria-expanded="actionsOpen" :aria-label="'Actions for ' + folder.name"
                                class="flex h-8 w-8 items-center justify-center rounded-full text-sky-800 hover:bg-sky-100 focus-visible:ring-2 focus-visible:ring-sky-500">
                            <i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i>
                        </button>
                        <div x-show="actionsOpen" x-cloak class="absolute right-0 mt-1 w-36 rounded-xl border border-slate-200 bg-white p-1 shadow-lg">
                            <button type="button" @click="actionsOpen = false; $refs.folderActions.focus(); openEmployeeDocumentMove(folder, true, @js(csrf_token()))"
                                    class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-sky-50">
                                Move folder
                            </button>
                        </div>
                    </div>
                  </div>
                </template>

                <div
                    x-show="selectedDocumentFolderKey() === 'all' && applicantChildFolders().length === 0 && ((selectedEmployee?.applicant?.unfiled_count ?? 0) === 0)"
                    class="col-span-full rounded-[1.25rem] border border-dashed border-slate-300 bg-white px-5 py-10 text-center shadow-sm"
                >
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                        <i class="fa-regular fa-folder-open text-xl"></i>
                    </div>
                    <p class="mt-4 text-sm font-semibold text-slate-700">No folders or files yet.</p>
                    <p class="mt-1 text-xs text-slate-500">Once the employee uploads files into folders, they will appear here.</p>
                </div>
            </div>

            <div x-show="selectedDocumentFolderKey() !== 'all'" class="doc-archive-list mt-3 space-y-3">
                <template x-for="doc in displayedApplicantDocuments()" :key="doc.id">
                    <div class="rounded-[1.25rem] border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-[0_14px_28px_rgba(15,23,42,0.08)]">
                        <div class="flex flex-col gap-3">
                            <div class="flex min-w-0 items-start gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[linear-gradient(180deg,#ffe4e6,#fff1f2)] text-rose-600">
                                    <i class="fa-solid fa-file-lines"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold leading-5 text-slate-900 [overflow-wrap:anywhere]" x-text="doc.type"></p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500 [overflow-wrap:anywhere]" x-text="doc.filename"></p>
                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                            Uploaded
                                        </span>
                                        <span
                                            x-show="documentIsNew(doc)"
                                            class="inline-flex rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700"
                                        >
                                            New
                                        </span>
                                        <span
                                            x-show="documentIsPreviousApplication(doc)"
                                            class="inline-flex rounded-full border border-slate-300 bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700"
                                        >
                                            Previous Application
                                        </span>
                                    </div>
                                    <div class="mt-2 flex flex-wrap gap-2 text-xs text-slate-500">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1" x-text="doc.formatted_size ?? doc.size"></span>
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1" x-text="doc.formatted_created_at ?? 'No upload date'"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                                <button type="button" @click="openEmployeeDocumentMove(doc, false, @js(csrf_token()))"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700"
                                        title="Move file" :aria-label="`Move ${doc.filename || 'file'}`">
                                    <i class="fa-solid fa-folder-tree" aria-hidden="true"></i>
                                </button>
                                <a
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:-translate-y-0.5 hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700"
                                    :href="`/system/personal/detail/employee/documents/${doc.id}/preview`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="View document"
                                    :aria-label="`View ${doc.filename || doc.type || 'document'}`"
                                >
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                </a>
                                <a
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700"
                                :href="`/system/personal/detail/employee/documents/${doc.id}/download`"
                                title="Download document"
                                >
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <button
                                    type="button"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-rose-600 transition hover:border-rose-200 hover:bg-rose-50 disabled:opacity-50"
                                    title="Delete document"
                                    :aria-label="`Delete ${doc.filename || doc.type || 'document'}`"
                                    :disabled="deletingEmployeeDocument"
                                    @click="confirmEmployeeDocumentDeletion(doc, @js(csrf_token()))"
                                >
                                    <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <div
                    x-show="displayedApplicantDocuments().length === 0 && applicantChildFolders().length === 0"
                    class="rounded-[1.25rem] border border-dashed border-slate-300 bg-white px-5 py-10 text-center shadow-sm"
                >
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                        <i class="fa-regular fa-folder-open text-xl"></i>
                    </div>
                    <p class="mt-4 text-sm font-semibold text-slate-700">No files inside this folder.</p>
                    <p class="mt-1 text-xs text-slate-500">Select another folder or wait for uploaded files to appear here.</p>
                </div>
            </div>
        </div>
    </div>

    <dialog x-ref="employeeDocumentMoveDialog" aria-labelledby="employee-document-move-title"
            @cancel="if (movingEmployeeDocument) $event.preventDefault()"
            @close="employeeDocumentMove = null"
            class="fixed inset-0 m-auto w-11/12 max-w-md rounded-2xl border-0 bg-white p-6 text-slate-900 shadow-xl backdrop:bg-black/40">
        <form @submit.prevent="moveEmployeeDocument()" class="space-y-4">
            <h3 id="employee-document-move-title" class="text-lg font-bold" x-text="employeeDocumentMove?.isFolder ? 'Move folder' : 'Move file'"></h3>
            <p class="break-words text-sm text-slate-600" x-text="employeeDocumentMove?.item?.name ?? employeeDocumentMove?.item?.filename"></p>
            <label for="employee-document-move-destination" class="block text-sm font-semibold">Destination</label>
            <select id="employee-document-move-destination" x-model="employeeDocumentDestination" :disabled="movingEmployeeDocument" required class="w-full rounded-xl border border-slate-300 p-2.5 text-sm">
                <option value="">Choose a destination</option>
                <option value="0" x-text="employeeDocumentMove?.isFolder ? 'Main folders' : 'Unfiled'"></option>
                <template x-for="folder in employeeDocumentMoveFolders()" :key="folder.id">
                    <option :value="String(folder.id)" x-text="folder.path"></option>
                </template>
            </select>
            <p x-show="employeeDocumentMoveError" x-text="employeeDocumentMoveError" role="alert" class="text-sm text-rose-700"></p>
            <div class="flex justify-end gap-2">
                <button type="button" @click="$refs.employeeDocumentMoveDialog.close()" :disabled="movingEmployeeDocument" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold">Cancel</button>
                <button type="submit" :disabled="movingEmployeeDocument || employeeDocumentDestination === ''" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">Move</button>
            </div>
        </form>
    </dialog>
</div>
