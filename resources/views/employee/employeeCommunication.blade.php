<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Directory | Employee Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        html body main .conversation-directory-card:hover,
        html body main .conversation-directory-card:focus-within {
            outline: 2px solid #6ee7b7;
            outline-offset: -2px;
        }


        html #employee-communication-page [data-directory-avatar] {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 50%;
            background-color: #047857 !important;
            background-image: linear-gradient(135deg, #047857, #0e7490) !important;
            border: 2px solid #5eead4 !important;
            color: #fff !important;
        }

        html #chat-panel [data-message-input-shell],
        html #chat-panel textarea[name="body"] {
            background-color: #fff !important;
            color: #0f172a !important;
            caret-color: #0f172a;
            color-scheme: light;
        }
        html #chat-panel textarea[name="body"]::placeholder {
            color: #64748b !important;
            opacity: 1;
        }

        body{font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;transition:margin-left .3s ease}
        main{transition:margin-left .3s ease}
        aside:not(:hover)~main{margin-left:4rem}
        aside:hover~main{margin-left:14rem}
        .messenger-shell{background:linear-gradient(180deg,#171717 0%,#202020 100%)}
        .messenger-sidebar{background:linear-gradient(180deg,#161616 0%,#1c1c1c 100%)}
        .messenger-thread{background:radial-gradient(circle at top right, rgba(88,28,135,.25), transparent 24%),linear-gradient(180deg,#202020 0%,#181818 100%)}
        .messenger-scroll::-webkit-scrollbar{width:8px}
        .messenger-scroll::-webkit-scrollbar-thumb{background:#4b5563;border-radius:999px}
        .messenger-scroll::-webkit-scrollbar-track{background:transparent}
        #employee-communication-page .employee-communication-reveal{opacity:0;transform:translateY(24px);transition:opacity .7s ease,transform .7s cubic-bezier(.22,1,.36,1);transition-delay:var(--employee-communication-delay,0ms)}
        #employee-communication-page .employee-communication-reveal.is-visible{opacity:1;transform:translateY(0)}
        #employee-communication-page .employee-communication-card-motion{transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
        #employee-communication-page .employee-communication-card-motion:hover{transform:translateY(-4px);box-shadow:0 18px 36px rgba(15,23,42,.12)}
        #employee-communication-page .employee-communication-icon-pop{opacity:0;transform:scale(.86) rotate(-4deg);transition:opacity .55s ease,transform .55s cubic-bezier(.22,1,.36,1);transition-delay:var(--employee-communication-delay,120ms)}
        #employee-communication-page .is-visible .employee-communication-icon-pop,#employee-communication-page .employee-communication-icon-pop.is-visible{opacity:1;transform:scale(1) rotate(0deg)}
        #chat-panel.employee-communication-chat-pop{animation:employee-communication-chat-pop .45s cubic-bezier(.22,1,.36,1) both}
        @keyframes employee-communication-chat-pop{from{opacity:0;transform:translateY(18px) scale(.96)}to{opacity:1;transform:translateY(0) scale(1)}}
        @media (prefers-reduced-motion:reduce){#employee-communication-page .employee-communication-reveal,#employee-communication-page .employee-communication-icon-pop,#employee-communication-page .employee-communication-card-motion{opacity:1;transform:none;transition:none}#chat-panel.employee-communication-chat-pop{animation:none}}
        @media (max-width:1279px){#chat-panel{position:fixed;inset:1rem;z-index:80;width:auto;height:calc(100dvh - 2rem)!important;min-height:0!important}}
        .employee-communication-mobile-header,.employee-communication-mobile-people{display:none}
        @media (min-width:1280px){
            #employee-communication-page{container-type:inline-size}
            @container (min-width:58rem){
                #employee-communication-page>.employee-conversation-layout{grid-template-columns:minmax(17rem,22rem) minmax(0,1fr)}
                .employee-conversation-layout>section,#employee-conversation-workspace{height:max(38rem,calc(100dvh - 8rem))}
            }
        }
        @media (max-width:767px){
            [data-chat-message-form] textarea[name="body"]{font-size:16px!important}
            body{background:#f8fafc!important;color:#0f172a}
            aside~main,aside:not(:hover)~main,aside:hover~main{width:100%!important;min-width:0;margin-left:0!important}
            .employee-communication-header{display:none!important}
            #employee-communication-page{padding:0 0 1.5rem!important;background:#f8fafc}
            .employee-communication-mobile-header{display:block;padding:.9rem 1rem .55rem 4.75rem;background:linear-gradient(135deg,#020617 0%,#020617 42%,#111827 68%,#064e3b 100%)}
            .employee-communication-mobile-title-row{display:flex;align-items:center;justify-content:space-between;gap:1rem}
            .employee-communication-mobile-title{font-size:1.55rem;font-weight:800;letter-spacing:-.04em;color:#fff}
            .employee-communication-mobile-compose{display:inline-flex;height:2.5rem;width:2.5rem;align-items:center;justify-content:center;border-radius:999px;background:#e2e8f0;color:#334155}
            .employee-communication-mobile-search{position:relative;display:block;margin-top:.65rem}
            .employee-communication-mobile-search i{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#94a3b8}
            .employee-communication-mobile-search input{width:100%;border:1px solid #e2e8f0;border-radius:999px;background:#fff;padding:.7rem 1rem .7rem 2.75rem;font-size:.85rem;color:#0f172a;outline:none}
            .employee-communication-mobile-people{display:flex;gap:.8rem;overflow-x:auto;padding:.35rem 1rem .9rem;scrollbar-width:none}
            .employee-communication-mobile-people::-webkit-scrollbar{display:none}
            .employee-communication-mobile-person{width:4.25rem;flex:0 0 4.25rem;text-align:center;text-decoration:none}
            .employee-communication-mobile-avatar{position:relative;display:flex;height:3.75rem;width:3.75rem;align-items:center;justify-content:center;border-radius:999px;background:linear-gradient(145deg,#334155,#059669);font-size:.85rem;font-weight:800;color:#fff;box-shadow:0 0 0 2px #f8fafc,0 0 0 3px #cbd5e1}
            .employee-communication-mobile-avatar>[data-chat-presence]{position:absolute;right:.1rem;bottom:.1rem;width:.65rem;height:.65rem;border:2px solid #f8fafc;border-radius:999px}
            .employee-communication-mobile-person p{margin-top:.4rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.68rem;color:#475569}
            #employee-communication-page>.grid{display:block!important}
            #employee-communication-page>.grid>section{min-height:0!important;height:auto!important;border:0!important;border-radius:0!important;background:#f8fafc!important;padding:0 .75rem!important;box-shadow:none!important;backdrop-filter:none!important}
            #employee-communication-page>.grid>section>.space-y-4{padding:.15rem .25rem .35rem}
            #employee-communication-page>.grid>section>.space-y-4>div:first-child,
            #employee-communication-page>.grid>section>.space-y-4 label{display:none!important}
            #employee-communication-page>.grid>section>.space-y-4>div:last-child{gap:.4rem}
            .directory-filter{padding:.45rem .8rem!important;border:1px solid #e2e8f0!important;background:#fff!important;color:#334155!important}
            #employee-communication-page>.grid>section>.mt-4{display:none!important}
            #directory-grid{margin-top:.25rem!important;gap:0!important;overflow:visible!important;padding:0!important}
            .directory-card{position:relative;border:0!important;border-radius:.85rem!important;background:transparent!important;padding:.7rem .55rem!important;box-shadow:none!important;--tw-ring-shadow:0 0 #0000!important}
            .directory-card:active{background:#e2e8f0!important}
            .directory-card .employee-communication-icon-pop{height:3.35rem!important;width:3.35rem!important;border-radius:999px!important;font-size:.85rem!important}
            [data-employee-admin-name-row] h4{font-size:.92rem!important;color:#0f172a!important}
            [data-employee-admin-name-row] [data-employee-name-unread]{padding:.15rem .4rem!important;font-size:.58rem!important}
            .directory-card [data-employee-message-preview]{color:#9ca3af!important}
            .directory-card [data-chat-connect]{position:absolute!important;inset:0!important;z-index:4!important;opacity:0!important}
            #employee-conversation-workspace{min-height:0!important;height:auto!important}
            [data-employee-chat-placeholder]{display:none!important}
            #chat-panel{inset:0!important;width:100%!important;height:100dvh!important;min-height:0!important;border:0!important;border-radius:0!important}
            #chat-panel>div:first-child{padding:.7rem .85rem!important}
            #chat-panel>div:first-child p:first-child{font-size:1rem!important}
            #message-thread{padding:.85rem!important}
            html[data-theme="dark"] body,
            html[data-theme="dark"] #employee-communication-page,
            html[data-theme="dark"] #employee-communication-page>.grid>section{background:#050505!important;color:#f8fafc}
            html[data-theme="dark"] .employee-communication-mobile-title{color:#fff}
            html[data-theme="dark"] .employee-communication-mobile-compose{background:#242424;color:#f8fafc}
            html[data-theme="dark"] .employee-communication-mobile-search input{border-color:#242424;background:#242424;color:#fff}
            html[data-theme="dark"] .employee-communication-mobile-avatar{box-shadow:0 0 0 2px #050505,0 0 0 3px #334155}
            html[data-theme="dark"] .employee-communication-mobile-avatar::after{border-color:#050505}
            html[data-theme="dark"] .employee-communication-mobile-person p{color:#cbd5e1}
            html[data-theme="dark"] .directory-filter{border-color:#303030!important;background:#202020!important;color:#e5e7eb!important}
            html[data-theme="dark"] .directory-card:active{background:#171717!important}
            html[data-theme="dark"] [data-employee-admin-name-row] h4{color:#f8fafc!important}
        }
        .chat-typing-indicator{display:flex;align-items:center;gap:.55rem;border-top:1px solid #e2e8f0;background:#f8fafc;padding:.5rem 1.25rem;font-size:.72rem;font-weight:600;color:#64748b}
        .chat-typing-dots{display:inline-flex;align-items:center;gap:.2rem;border-radius:999px;background:#e2e8f0;padding:.45rem .6rem}
        .chat-typing-dots span{width:.35rem;height:.35rem;border-radius:999px;background:#64748b;animation:chat-typing-bounce 1.15s ease-in-out infinite}
        .chat-typing-dots span:nth-child(2){animation-delay:.15s}.chat-typing-dots span:nth-child(3){animation-delay:.3s}
        @keyframes chat-typing-bounce{0%,60%,100%{transform:translateY(0);opacity:.45}30%{transform:translateY(-.25rem);opacity:1}}
</style>
</head>
<body class="bg-[radial-gradient(circle_at_top,_#f0fdf4,_#eff6ff_35%,_#f8fafc_75%)] text-slate-900">
@php
    $directoryMembers = collect($admins ?? []);
    $conversationSummaries = collect($conversationSummaries ?? []);
    $selectedParticipant = $selectedParticipant ?? null;
    $selectedConversation = $selectedConversation ?? null;
    $messages = collect(optional($selectedConversation)->messages ?? []);
    $lastOwnMessageId = (int) optional($messages->filter(fn ($message) => (int) ($message->sender_user_id ?? 0) === (int) auth()->id())->last())->id;
    $onlineCount = $directoryMembers->filter(fn ($member) => $member->is_online)->count();
@endphp
<div class="flex min-h-screen">
    @include('components.employeeSideBar')
    <main class="ml-16 min-w-0 flex-1 transition-all duration-300">
        @include('components.employeeHeader.communicationHeader')
        <div id="employee-communication-page" class="px-4 pb-8 pt-6 md:px-8 md:pb-10">
            <header class="employee-communication-mobile-header">
                <div class="employee-communication-mobile-title-row">
                    <h1 class="employee-communication-mobile-title">Messages</h1>
                    <span class="employee-communication-mobile-compose" aria-hidden="true"><i class="fa-regular fa-pen-to-square"></i></span>
                </div>
                <label class="employee-communication-mobile-search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input id="employee-communication-mobile-search" type="search" placeholder="Search conversations" autocomplete="off" aria-label="Search conversations">
                </label>
            </header>
            @if ($directoryMembers->isNotEmpty())
                <div class="employee-communication-mobile-people" aria-label="Administrator shortcuts">
                    @foreach ($directoryMembers->take(10) as $mobileAdmin)
                        @php
                            $mobileAdminName = trim(implode(' ', array_filter([$mobileAdmin->first_name ?? null, $mobileAdmin->last_name ?? null]))) ?: ($mobileAdmin->email ?? 'Administrator');
                            $mobileAdminInitials = strtoupper(substr(trim((string) ($mobileAdmin->first_name ?? 'A')), 0, 1).substr(trim((string) ($mobileAdmin->last_name ?? '')), 0, 1));
                        @endphp
                        <a href="{{ route('employee.employeeCommunication', array_filter(['user' => $mobileAdmin->id, 'tab_session' => request()->query('tab_session')])) }}#chat-panel" data-chat-connect class="employee-communication-mobile-person">
                            <span class="employee-communication-mobile-avatar">
                                {{ $mobileAdminInitials ?: 'AD' }}
                                <span data-chat-presence="mobile-{{ $mobileAdmin->id }}" title="{{ $mobileAdmin->is_online ? 'Online' : 'Offline' }}" class="{{ $mobileAdmin->is_online ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                            </span>
                            <p>{{ $mobileAdminName }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
            @if (session('success'))
                <div class="employee-communication-reveal mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" style="--employee-communication-delay: 0ms;">{{ session('success') }}</div>
            @endif
            @if (session('warning'))
                <div class="employee-communication-reveal mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700" style="--employee-communication-delay: 0ms;">{{ session('warning') }}</div>
            @endif
            @if ($errors->any())
                <div class="employee-communication-reveal mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" style="--employee-communication-delay: 0ms;">{{ $errors->first() }}</div>
            @endif

            <div class="employee-conversation-layout grid min-w-0 gap-5">
            <section class="employee-communication-reveal flex min-h-0 min-w-0 flex-col rounded-[2rem] border border-white/70 bg-white/90 p-5 shadow-[0_18px_60px_rgba(15,23,42,0.08)] backdrop-blur-xl" style="--employee-communication-delay: 0ms;">
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-700">Conversations</p>
                        <h3 class="mt-2 text-xl font-black tracking-tight text-slate-900">HR Messages</h3>
                        <p class="mt-1 text-sm text-slate-500">Choose an administrator to start or continue a chat.</p>
                    </div>
                    <div class="space-y-3">
                        <label class="employee-communication-card-motion group flex flex-1 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <i class="fa fa-search text-slate-400"></i>
                            <input id="directory-search" type="text" placeholder="Search by employee name, role, or account type" class="w-full bg-transparent text-sm text-slate-700 outline-none placeholder:text-slate-400">
                        </label>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="directory-filter rounded-full bg-slate-900 px-3 py-2 text-xs font-semibold text-white" data-filter="all">All <span class="ml-1 text-white/70">{{ $directoryMembers->count() }}</span></button>
                            <button type="button" class="directory-filter rounded-full bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700" data-filter="available">Online <span id="directory-online-count" class="ml-1">{{ $onlineCount }}</span></button>
                            <button type="button" class="directory-filter rounded-full bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600" data-filter="other">Offline</button>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Directory</p>
                    <div class="inline-flex items-center gap-2 text-xs text-slate-500">
                        <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                        <span id="directory-results-count">{{ $directoryMembers->count() }}</span>
                        <span>visible member<span id="directory-results-plural">{{ $directoryMembers->count() === 1 ? '' : 's' }}</span></span>
                    </div>
                </div>
                <div id="directory-grid" class="messenger-scroll mt-3 flex min-h-0 flex-1 flex-col gap-2 overflow-y-auto pr-1">
                    @foreach($admins as $admin)
                        @php
                            $fullName = trim(implode(' ', array_filter([$admin->first_name ?? '', $admin->middle_name ?? '', $admin->last_name ?? ''])));
                            $initials = strtoupper(substr((string) ($admin->first_name ?? ''), 0, 1) . substr((string) ($admin->last_name ?? ''), 0, 1));
                            $isOnline = $admin->is_online;
                            $jobRole = trim((string) ($admin->job_role ?? 'Administrator'));
                            $role = trim((string) ($admin->role ?? 'Admin'));
                            $email = trim((string) ($admin->email ?? ''));
                            $adminUnreadCount = (int) ($admin->unread_message_count ?? 0);
                            $adminHasUnreadMessages = (bool) ($admin->has_unread_messages ?? false);
                        @endphp
                        <article class="directory-card employee-communication-card-motion employee-communication-reveal rounded-2xl border p-3 shadow-sm conversation-directory-card border-slate-200 bg-slate-50/70" style="--employee-communication-delay: {{ 160 + (($loop->index % 6) * 40) }}ms;" data-admin-id="{{ (int) ($admin->id ?? 0) }}" data-name="{{ strtolower($fullName) }}" data-role="{{ strtolower($jobRole.' '.$role) }}" data-status="{{ $isOnline ? 'available' : 'other' }}" data-unread="{{ $adminHasUnreadMessages ? 'true' : 'false' }}" data-unread-count="{{ $adminUnreadCount }}">
                            <div class="flex items-center gap-3">
                                    <div data-directory-avatar class="employee-communication-icon-pop flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 via-teal-500 to-sky-500 text-sm font-black text-white">{{ $initials !== '' ? $initials : 'AD' }}</div>
                                    <div class="min-w-0 flex-1">
                                      <div class="flex items-start justify-between gap-2">
                                       <div class="min-w-0">
                                        <div data-employee-admin-name-row class="mt-1 flex flex-wrap items-center gap-2">
                                            <h4 class="truncate text-sm font-black leading-tight text-slate-900">{{ $fullName !== '' ? $fullName : 'Admin User' }}</h4>
                                            @if ($adminHasUnreadMessages)
                                                 <span data-unread-badge data-employee-name-unread class="inline-flex items-center rounded-full bg-rose-500 px-2.5 py-1 text-[11px] font-bold text-white">{{ $adminUnreadCount > 99 ? '99+' : $adminUnreadCount }} unread</span>
                                             @endif
                                        </div>
                                        <p class="truncate text-xs font-medium text-slate-500">{{ $jobRole }} - {{ $role !== '' ? $role : 'Admin' }}</p>
                                       </div>
                                       <span data-chat-presence="directory-{{ $admin->id }}" title="{{ $admin->is_online ? 'Online' : 'Offline' }}" class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $admin->is_online ? 'bg-emerald-400 ring-2 ring-emerald-100' : 'bg-slate-400 ring-2 ring-slate-100' }}"></span>
                                      </div>
                                      <div class="mt-2 flex items-center justify-between gap-2">
                                        <p data-employee-message-preview class="truncate text-xs {{ $adminHasUnreadMessages ? 'font-semibold text-slate-700' : 'text-slate-400' }}">{{ $admin->latest_message_preview ?: ($email !== '' ? $email : 'No messages yet') }}</p>
                                        <a href="{{ route('employee.employeeCommunication', array_filter(['user' => $admin->id, 'tab_session' => request()->query('tab_session')])) }}#chat-panel" data-chat-connect class="relative inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                          @if ($adminHasUnreadMessages)<span data-unread-badge data-employee-connect-unread class="absolute -right-2 -top-2 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $adminUnreadCount > 99 ? '99+' : $adminUnreadCount }}</span>@endif
                                          <i class="fa fa-comment"></i>Open
                                        </a>
                                      </div>
                                    </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <div id="employee-conversation-workspace" class="min-w-0">
            @if ($selectedParticipant)
                            @php
                                $participantName = trim(implode(' ', array_filter([$selectedParticipant->first_name ?? null, $selectedParticipant->middle_name ?? null, $selectedParticipant->last_name ?? null])));
                                $participantName = $participantName !== '' ? $participantName : (string) ($selectedParticipant->email ?? 'Admin');
                                $participantInitials = strtoupper(substr(trim((string) ($selectedParticipant->first_name ?? 'A')), 0, 1).substr(trim((string) ($selectedParticipant->last_name ?? '')), 0, 1));
                            @endphp
                            <div id="chat-panel" class="employee-communication-chat-pop flex h-full min-h-[38rem] w-full flex-col overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_rgba(15,23,42,0.12)] transition duration-200">
                            <div class="border-b border-slate-200 bg-white px-4 py-3">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="relative flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-slate-300 to-slate-500 text-sm font-black text-slate-950">{{ $participantInitials !== '' ? $participantInitials : 'AD' }}
                                            <span data-chat-presence="header-dot-{{ $selectedParticipant->id }}" title="{{ $selectedParticipant->is_online ? 'Online' : 'Offline' }}" class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white {{ $selectedParticipant->is_online ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-xl font-bold text-slate-900">{{ $participantName }}</p>
                                            <p data-chat-presence="header-label-{{ $selectedParticipant->id }}" class="text-sm text-slate-500">{{ $selectedParticipant->is_online ? 'Online' : 'Offline' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 text-violet-400">
                                        <button id="chat-panel-close" type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-violet-500 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Close chat"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div id="message-thread" class="messenger-scroll min-h-0 flex-1 space-y-4 overflow-y-auto bg-slate-50 px-4 py-4 md:px-6">
                                @if ($selectedConversation?->has_older_messages)
                                    <div class="flex justify-center">
                                        <a href="{{ request()->fullUrlWithQuery(['message_limit' => $selectedConversation->next_message_limit]) }}" data-chat-connect class="rounded-full bg-white px-4 py-2 text-xs font-bold text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-100">Load older messages</a>
                                    </div>
                                @endif
                                @forelse ($messages as $message)
                                    @php
                                        $isOwnMessage = (int) ($message->sender_user_id ?? 0) === (int) auth()->id();
                                        $senderName = trim(implode(' ', array_filter([$message->sender->first_name ?? null, $message->sender->last_name ?? null])));
                                        $senderName = $senderName !== '' ? $senderName : ($isOwnMessage ? 'You' : $participantName);
                                    @endphp
                                    <div data-message-id="{{ (int) ($message->id ?? 0) }}" class="flex items-end gap-2 {{ $isOwnMessage ? 'justify-end' : 'justify-start' }}">
                                        @unless ($isOwnMessage)
                                            <div class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-slate-300 to-slate-500 text-[9px] font-bold text-slate-950">{{ $participantInitials !== '' ? $participantInitials : 'AD' }}</div>
                                         @endunless
                                         <div class="flex max-w-[78%] flex-col {{ $isOwnMessage ? 'items-end' : 'items-start' }}">
                                         <div class="w-fit max-w-full rounded-[1.45rem] px-4 py-2.5 shadow-sm {{ $isOwnMessage ? 'bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white' : 'border border-slate-200 bg-white text-slate-800' }}">
                                             @php
                                                 $messageAttachments = collect($message->attachments ?? []);
                                                 $messageImageCount = $messageAttachments->count() + (!empty($message->attachment_path) ? 1 : 0);
                                                 $singleAttachment = $messageImageCount === 1
                                                     ? ($messageAttachments->first() ?? $message)
                                                     : null;
                                                 $singleAttachmentMime = strtolower((string) ($singleAttachment->mime ?? $singleAttachment->attachment_mime ?? ''));
                                                 $singleAttachmentName = strtolower((string) ($singleAttachment->name ?? $singleAttachment->attachment_name ?? ''));
                                                 $singleAttachmentIsGif = $singleAttachment
                                                     && ($singleAttachmentMime === 'image/gif' || str_ends_with($singleAttachmentName, '.gif'));
                                             @endphp
                                             @if ($messageImageCount > 0)
                                                 <div class="mb-2 grid {{ $messageImageCount === 1 ? ($singleAttachmentIsGif ? 'w-40 max-w-full grid-cols-1' : 'w-60 max-w-full grid-cols-1') : 'grid-cols-2' }} gap-1.5">
                                                     @foreach ($messageAttachments as $attachment)
                                                         @php
                                                             $isGif = strtolower((string) ($attachment->mime ?? '')) === 'image/gif'
                                                                 || str_ends_with(strtolower((string) ($attachment->name ?? '')), '.gif');
                                                         @endphp
                                                         <a href="{{ route('employee.communication.attachment.view', array_filter(['attachment' => $attachment->id, 'preview' => 1, 'tab_session' => request()->query('tab_session')])) }}" class="block overflow-hidden rounded-xl bg-black/20">
                                                             <img loading="lazy" decoding="async" src="{{ route('employee.communication.attachment.view', array_filter(['attachment' => $attachment->id, 'tab_session' => request()->query('tab_session')])) }}" alt="{{ $attachment->name ?: 'Chat image' }}" class="{{ $isGif ? ($messageImageCount === 1 ? 'h-40 w-40 max-w-full object-contain' : 'h-24 w-full object-contain') : ($messageImageCount === 1 ? 'h-64 w-60 max-w-full object-contain' : 'h-32 w-full object-cover') }}">
                                                         </a>
                                                     @endforeach
                                                     @if (!empty($message->attachment_path))
                                                         @php
                                                             $legacyAttachmentIsGif = strtolower((string) ($message->attachment_mime ?? '')) === 'image/gif'
                                                                 || str_ends_with(strtolower((string) ($message->attachment_name ?? '')), '.gif');
                                                         @endphp
                                                         <a href="{{ route('employee.communication.message.attachment', array_filter(['message' => $message->id, 'preview' => 1, 'tab_session' => request()->query('tab_session')])) }}" class="block overflow-hidden rounded-xl bg-black/20">
                                                             <img loading="lazy" decoding="async" src="{{ route('employee.communication.message.attachment', array_filter(['message' => $message->id, 'tab_session' => request()->query('tab_session')])) }}" alt="{{ $message->attachment_name ?: 'Chat image' }}" class="{{ $legacyAttachmentIsGif ? ($messageImageCount === 1 ? 'h-40 w-40 max-w-full object-contain' : 'h-24 w-full object-contain') : ($messageImageCount === 1 ? 'h-64 w-60 max-w-full object-contain' : 'h-32 w-full object-cover') }}">
                                                         </a>
                                                     @endif
                                                 </div>
                                             @endif
                                              @if (trim((string) ($message->body ?? '')) !== '')
                                                  <p class="whitespace-pre-line text-sm leading-6">{{ $message->body }}</p>
                                              @endif
                                          </div>
                                          @if ($isOwnMessage && (int) ($message->id ?? 0) === $lastOwnMessageId)
                                              <p data-message-receipt class="mr-1 mt-1 text-right text-[10px] font-semibold text-slate-500" title="{{ $message->read_at ? 'Read '.$message->read_at->format('M j, Y g:i A') : 'Not read yet' }}">{{ $message->read_at ? 'Seen' : 'Sent' }}</p>
                                          @endif
                                          </div>
                                    </div>
                                @empty
                                    <div data-chat-empty-state class="flex min-h-[16rem] items-center justify-center">
                                        <div class="max-w-sm text-center">
                                            <div class="employee-communication-icon-pop is-visible mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600"><i class="fa-solid fa-comment-dots text-xl"></i></div>
                                            <h4 class="mt-4 text-lg font-black text-slate-900">Start the conversation.</h4>
                                            <p class="mt-2 text-sm leading-6 text-slate-500">Your first message creates the chat thread and lets the admin reply from their own inbox.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <div id="employee-chat-typing-indicator" class="chat-typing-indicator hidden" role="status" aria-live="polite">
                                <span class="chat-typing-dots" aria-hidden="true"><span></span><span></span><span></span></span>
                                <span>{{ $selectedParticipant->first_name ?? 'The administrator' }} is typing...</span>
                            </div>
                             <form method="POST" action="{{ route('employee.communication.send') }}" data-chat-message-form class="border-t border-slate-200 bg-white px-4 py-3">
                                @csrf
                                @if (request()->filled('tab_session'))
                                    <input type="hidden" name="tab_session" value="{{ request()->query('tab_session') }}">
                                @endif
                                 <input type="hidden" name="participant_user_id" value="{{ $selectedParticipant->id }}">
                                 @if ($selectedConversation)<input type="hidden" name="conversation_id" value="{{ $selectedConversation->id }}">@endif
                                 <div data-chat-image-preview class="mb-3 hidden rounded-2xl bg-slate-100 p-2">
                                     <div class="flex items-center gap-2 overflow-x-auto pb-1">
                                         <button type="button" data-chat-image-trigger class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white text-xl text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-50" aria-label="Add more images">
                                             <i class="fa-regular fa-square-plus"></i>
                                         </button>
                                         <div data-chat-image-preview-list class="flex items-center gap-2"></div>
                                     </div>
                                 </div>
                                 <div class="flex items-end gap-3">
                                     <button type="button" data-chat-image-trigger class="flex items-center pb-2 text-blue-500 transition hover:text-blue-400" aria-label="Choose an image">
                                         <i class="fa-regular fa-image"></i>
                                     </button>
                                     <input data-chat-image-input name="attachments[]" type="file" accept="image/jpeg,image/png,image/gif,image/webp" multiple class="hidden">
                                     <div data-message-input-shell class="relative flex-1 rounded-full bg-white py-2 pl-4 pr-2 ring-1 ring-slate-200">
                                         <div class="flex items-center gap-2">
                                             <textarea name="body" rows="1" maxlength="4000" class="min-w-0 flex-1 resize-none bg-transparent text-sm text-slate-800 outline-none placeholder:text-slate-400" placeholder="Aa">{{ old('body') }}</textarea>
                                             <button type="button" data-chat-emoji-trigger class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-fuchsia-500 transition hover:bg-fuchsia-500/15 hover:text-fuchsia-400" aria-label="Choose an emoji" aria-expanded="false">
                                                 <i class="fa-solid fa-face-smile text-lg"></i>
                                             </button>
                                         </div>
                                         <div data-chat-emoji-picker class="absolute bottom-full right-0 z-20 mb-2 hidden w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl">
                                             <div class="grid grid-cols-6 gap-1" aria-label="Emoji picker">
                                                 @foreach (['😀','😂','😊','😍','🥰','😎','🤗','🤔','😢','😭','😅','😴','👍','👏','🙏','💪','❤️','🎉'] as $emoji)
                                                     <button type="button" data-chat-emoji="{{ $emoji }}" class="flex h-8 w-8 items-center justify-center rounded-lg text-xl transition hover:bg-slate-100">{{ $emoji }}</button>
                                                 @endforeach
                                             </div>
                                         </div>
                                     </div>
                                     <div class="flex items-center pb-2 text-blue-500">
                                         <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-r from-blue-600 to-violet-600 text-white"><i class="fa-solid fa-paper-plane text-xs"></i></button>
                                     </div>
                                 </div>
                            </form>
                            </div>
            @else
                <div data-employee-chat-placeholder class="flex h-full min-h-48 items-center justify-center rounded-[2rem] border border-dashed border-slate-300 bg-white/75 p-8 text-center shadow-sm">
                    <div class="max-w-sm">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-100 to-cyan-100 text-3xl text-emerald-700"><i class="fa-solid fa-comments"></i></div>
                        <h3 class="mt-6 text-2xl font-black text-slate-900">Your conversations</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Choose an administrator from the list to read messages or ask HR for assistance.</p>
                    </div>
                </div>
            @endif
            </div>
            </div>
        </div>
    </main>
</div>
<script>
const initEmployeeCommunicationAnimation=()=>{const page=document.getElementById('employee-communication-page');if(!page)return;const animatedItems=page.querySelectorAll('.employee-communication-reveal');if(!('IntersectionObserver'in window)){animatedItems.forEach((item)=>item.classList.add('is-visible'));return}const observer=new IntersectionObserver((entries)=>{entries.forEach((entry)=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target)}})},{threshold:.14,rootMargin:'0px 0px -40px 0px'});animatedItems.forEach((item)=>observer.observe(item))};if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',initEmployeeCommunicationAnimation,{once:true})}else{initEmployeeCommunicationAnimation()}
const sidebar=document.querySelector('aside');const main=document.querySelector('main');if(sidebar&&main){sidebar.addEventListener('mouseenter',function(){main.classList.remove('ml-16');main.classList.add('ml-56')});sidebar.addEventListener('mouseleave',function(){main.classList.remove('ml-56');main.classList.add('ml-16')})}
const searchInput=document.getElementById('directory-search');const mobileSearchInput=document.getElementById('employee-communication-mobile-search');const filterButtons=Array.from(document.querySelectorAll('.directory-filter'));const directoryCards=Array.from(document.querySelectorAll('.directory-card'));const resultsCount=document.getElementById('directory-results-count');const resultsPlural=document.getElementById('directory-results-plural');let activeFilter='all';
function applyDirectoryFilters(){const query=(searchInput?.value||'').trim().toLowerCase();let visibleCount=0;directoryCards.forEach((card)=>{const name=card.dataset.name||'';const role=card.dataset.role||'';const status=card.dataset.status||'';const matchesQuery=query===''||name.includes(query)||role.includes(query);const matchesStatus=activeFilter==='all'||status===activeFilter;const isVisible=matchesQuery&&matchesStatus;card.classList.toggle('hidden',!isVisible);if(isVisible){visibleCount+=1}});if(resultsCount){resultsCount.textContent=String(visibleCount)}if(resultsPlural){resultsPlural.textContent=visibleCount===1?'':'s'}}
 filterButtons.forEach((button)=>{button.addEventListener('click',function(){activeFilter=button.dataset.filter||'all';filterButtons.forEach((item)=>{item.classList.remove('bg-slate-900','text-white','bg-emerald-600');item.classList.add('bg-slate-100','text-slate-600')});if(activeFilter==='available'){button.classList.remove('bg-slate-100','text-slate-600','bg-emerald-50','text-emerald-700');button.classList.add('bg-emerald-600','text-white')}else{button.classList.remove('bg-slate-100','text-slate-600');button.classList.add('bg-slate-900','text-white')}filterButtons.forEach((item)=>{if(item!==button&&item.dataset.filter==='available'){item.classList.remove('bg-emerald-600','text-white');item.classList.add('bg-emerald-50','text-emerald-700')}});applyDirectoryFilters()})});if(searchInput){searchInput.addEventListener('input',applyDirectoryFilters)}if(mobileSearchInput){mobileSearchInput.addEventListener('input',()=>{if(searchInput)searchInput.value=mobileSearchInput.value;applyDirectoryFilters()})}applyDirectoryFilters();
 function initializeEmployeeChatPanel() {
     const thread = document.getElementById('message-thread');
     if (thread) {
         thread.scrollTop = thread.scrollHeight;
     }

     const closeBtn = document.getElementById('chat-panel-close');
     const panel = document.getElementById('chat-panel');
     if (closeBtn && panel) {
         closeBtn.addEventListener('click', function () {
             const workspace = document.getElementById('employee-conversation-workspace');
             const cleanUrl = new URL(window.location.href);
             cleanUrl.searchParams.delete('user');
             cleanUrl.searchParams.delete('conversation');
             cleanUrl.searchParams.set('reset_chat', '1');
             cleanUrl.searchParams.delete('message_limit');
             cleanUrl.hash = '';

             document.querySelectorAll('.directory-card[data-admin-id]').forEach((card) => {
                 card.classList.remove('border-emerald-300', 'bg-emerald-50', 'ring-2', 'ring-emerald-100');
                 card.classList.add('border-slate-200', 'bg-slate-50/70');
             });

             panel.classList.add('pointer-events-none', 'opacity-0', 'translate-y-2');
             window.setTimeout(() => {
                 if (workspace) {
                     workspace.innerHTML = `
                         <div data-employee-chat-placeholder class="flex h-full min-h-48 items-center justify-center rounded-[2rem] border border-dashed border-slate-300 bg-white/75 p-8 text-center shadow-sm">
                             <div class="max-w-sm">
                                 <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-100 to-cyan-100 text-3xl text-emerald-700"><i class="fa-solid fa-comments"></i></div>
                                 <h3 class="mt-6 text-2xl font-black text-slate-900">Your conversations</h3>
                                 <p class="mt-3 text-sm leading-6 text-slate-500">Choose an administrator from the list to read messages or ask HR for assistance.</p>
                             </div>
                         </div>`;
                 } else {
                     panel.remove();
                 }
             }, 180);

             history.replaceState({}, '', cleanUrl.toString());
         }, { once: true });
     }
 }

 async function loadEmployeeChatPanel(url, historyMode = 'push') {
     const response = await fetch(url, {
         method: 'GET',
         headers: {
             'X-Requested-With': 'XMLHttpRequest',
             'Accept': 'text/html',
         },
         credentials: 'same-origin',
     });

     if (!response.ok) {
         throw new Error('Chat request failed.');
     }

     const html = await response.text();
     const parsedDocument = new DOMParser().parseFromString(html, 'text/html');
     const incomingPanel = parsedDocument.getElementById('chat-panel');
     if (!incomingPanel) {
         throw new Error('Chat panel was not returned.');
     }

     const panel = document.importNode(incomingPanel, true);
     const currentPanel = document.getElementById('chat-panel');
     const workspace = document.getElementById('employee-conversation-workspace');
     if (currentPanel) {
         currentPanel.replaceWith(panel);
     } else if (workspace) {
         workspace.replaceChildren(panel);
     } else {
         throw new Error('Conversation workspace was not found.');
     }

     initializeEmployeeChatPanel();

     const nextUrl = new URL(url, window.location.href);
     nextUrl.hash = 'chat-panel';
     if (historyMode === 'replace') {
         history.replaceState({}, '', nextUrl);
     } else {
         history.pushState({}, '', nextUrl);
     }
 }

 function appendSentEmployeeMessage(message) {
     const thread = document.getElementById('message-thread');
     if (!thread || !message?.id) return;
     if (thread.querySelector(`[data-message-id="${message.id}"]`)) return;

     thread.querySelector('[data-chat-empty-state]')?.remove();
     thread.querySelectorAll('[data-message-receipt]').forEach((existingReceipt) => existingReceipt.remove());

     const row = document.createElement('div');
     row.dataset.messageId = String(message.id);
     row.className = 'flex items-end gap-2 justify-end';

     const messageStack = document.createElement('div');
     messageStack.className = 'flex max-w-[78%] flex-col items-end';

     const bubble = document.createElement('div');
     bubble.className = 'w-fit max-w-full rounded-[1.45rem] bg-gradient-to-r from-violet-600 to-fuchsia-500 px-4 py-2.5 text-white shadow-sm';

     const attachments = Array.isArray(message.attachments) ? message.attachments : [];
     if (attachments.length > 0) {
         const isGifAttachment = (attachment) => {
             const mime = String(attachment?.mime || '').toLowerCase();
             const name = String(attachment?.name || '').toLowerCase();
             return mime === 'image/gif' || name.endsWith('.gif');
         };
         const singleAttachmentIsGif = attachments.length === 1 && isGifAttachment(attachments[0]);
         const imageGrid = document.createElement('div');
         imageGrid.className = `mb-2 grid gap-1.5 ${attachments.length === 1 ? (singleAttachmentIsGif ? 'w-40 max-w-full grid-cols-1' : 'w-60 max-w-full grid-cols-1') : 'grid-cols-2'}`;

         attachments.forEach((attachment) => {
             const imageLink = document.createElement('a');
             imageLink.href = attachment.preview_url || attachment.url;
             imageLink.className = 'block overflow-hidden rounded-xl bg-black/20';

             const image = document.createElement('img');
             image.src = attachment.url;
             image.alt = attachment.name || 'Chat image';
             image.loading = 'lazy';
             image.decoding = 'async';
             image.className = isGifAttachment(attachment)
                 ? (attachments.length === 1 ? 'h-40 w-40 max-w-full object-contain' : 'h-24 w-full object-contain')
                 : (attachments.length === 1 ? 'h-64 w-60 max-w-full object-contain' : 'h-32 w-full object-cover');
             imageLink.appendChild(image);
             imageGrid.appendChild(imageLink);
         });

         bubble.appendChild(imageGrid);
     }

     if ((message.body || '').trim() !== '') {
         const text = document.createElement('p');
         text.className = 'whitespace-pre-line text-sm leading-6';
         text.textContent = message.body;
         bubble.appendChild(text);
     }

     const receipt = document.createElement('p');
     receipt.dataset.messageReceipt = 'true';
     receipt.className = 'mr-1 mt-1 text-right text-[10px] font-semibold text-slate-500';
     receipt.textContent = 'Sent';

     messageStack.appendChild(bubble);
     messageStack.appendChild(receipt);
     row.appendChild(messageStack);
     thread.appendChild(row);
     thread.scrollTop = thread.scrollHeight;
 }

 initializeEmployeeChatPanel();

 const employeeChatCsrfUrl = @json(route('csrf.token'));
 async function refreshEmployeeChatCsrfToken(form) {
     const response = await fetch(employeeChatCsrfUrl, {
         method: 'GET',
         headers: {
             'X-Requested-With': 'XMLHttpRequest',
             'Accept': 'application/json',
         },
         credentials: 'same-origin',
         cache: 'no-store',
     });
     const data = await response.json().catch(() => ({}));
     const token = response.ok && typeof data.token === 'string' ? data.token : '';
     if (token) {
         const tokenInput = form.querySelector('input[name="_token"]');
         if (tokenInput) tokenInput.value = token;
         document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', token);
     }
     return token;
 }

 document.addEventListener('click', async function (event) {
     const link = event.target.closest('a[data-chat-connect]');
     if (!link || event.defaultPrevented || event.button !== 0) return;
     if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

     event.preventDefault();
     if (link.dataset.loading === 'true') return;

     const originalContent = link.innerHTML;
     link.dataset.loading = 'true';
     link.setAttribute('aria-busy', 'true');
     link.classList.add('pointer-events-none', 'opacity-70');
     link.innerHTML = '<i class="fa fa-spinner fa-spin"></i>Opening...';
     let chatLoaded = false;

     try {
         await loadEmployeeChatPanel(link.href);
         chatLoaded = true;
     } catch (error) {
         window.location.assign(link.href);
         return;
     } finally {
         link.dataset.loading = 'false';
         link.removeAttribute('aria-busy');
         link.classList.remove('pointer-events-none', 'opacity-70');
         link.innerHTML = originalContent;
         if (chatLoaded) {
             const card = link.closest('.directory-card');
             card?.querySelectorAll('[data-unread-badge]').forEach((badge) => badge.remove());
             if (card) {
                 card.dataset.unread = 'false';
                 card.dataset.unreadCount = '0';
             }
         }
     }
 });

 document.addEventListener('submit', async function (event) {
     const form = event.target.closest('form[data-chat-message-form]');
     if (!form) return;

     event.preventDefault();

     const textarea = form.querySelector('textarea[name="body"]');
     const attachmentInput = form.querySelector('[data-chat-image-input]');
     const submitButton = form.querySelector('button[type="submit"]');
     const messageBody = (textarea?.value || '').trim();
     const hasAttachment = Boolean(attachmentInput?.files?.length);
     if (!messageBody && !hasAttachment) {
         textarea?.focus();
         return;
     }

     if (form.dataset.sending === 'true') return;
     form.dataset.sending = 'true';

     const originalButtonContent = submitButton?.innerHTML || '';
     if (submitButton) {
         submitButton.disabled = true;
         submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs"></i>';
         submitButton.classList.add('cursor-not-allowed', 'opacity-70');
     }

     form.querySelector('[data-chat-send-error]')?.remove();

     try {
         const freshToken = await refreshEmployeeChatCsrfToken(form);
         const formData = new FormData(form);
         if (freshToken) formData.set('_token', freshToken);
         const response = await fetch(form.action, {
             method: 'POST',
             headers: {
                 'X-Requested-With': 'XMLHttpRequest',
                 'Accept': 'application/json',
                 ...(freshToken ? { 'X-CSRF-TOKEN': freshToken } : {}),
             },
             credentials: 'same-origin',
             body: formData,
         });

         const data = await response.json().catch(() => ({}));
         if (!response.ok) {
             const firstError = data.errors && typeof data.errors === 'object'
                 ? Object.values(data.errors).flat().find(Boolean)
                 : '';
             throw new Error(firstError || data.message || 'The message could not be sent.');
         }

         if (!data.chat_url || !data.sent_message) {
             throw new Error('The message was sent, but its confirmation was incomplete.');
         }

         appendSentEmployeeMessage(data.sent_message);
         if (textarea) {
             textarea.value = '';
         }
         window.resetChatImagePreview?.(form);

         let conversationInput = form.querySelector('input[name="conversation_id"]');
         if (!conversationInput) {
             conversationInput = document.createElement('input');
             conversationInput.type = 'hidden';
             conversationInput.name = 'conversation_id';
             form.appendChild(conversationInput);
         }
         conversationInput.value = String(data.conversation_id || '');

         const nextUrl = new URL(data.chat_url, window.location.href);
         nextUrl.hash = 'chat-panel';
         history.replaceState({}, '', nextUrl);
     } catch (error) {
         const errorNotice = document.createElement('p');
         errorNotice.dataset.chatSendError = 'true';
         errorNotice.className = 'mb-2 rounded-lg bg-rose-500/15 px-3 py-2 text-xs font-medium text-rose-300';
         errorNotice.textContent = error.message || 'The message could not be sent. Please try again.';
         form.prepend(errorNotice);
     } finally {
         form.dataset.sending = 'false';
         if (submitButton) {
             submitButton.disabled = false;
             submitButton.innerHTML = originalButtonContent;
             submitButton.classList.remove('cursor-not-allowed', 'opacity-70');
         }
     }
 });

 (function () {
     let pollInFlight = false;

     const synchronizeEmployeeSidebar = (incomingDocument) => {
         const currentNav = document.querySelector('[data-employee-communication-nav]');
         const incomingNav = incomingDocument.querySelector('[data-employee-communication-nav]');
         if (currentNav && incomingNav && currentNav.innerHTML !== incomingNav.innerHTML) {
             currentNav.innerHTML = incomingNav.innerHTML;
         }
     };

     const synchronizeAdminCards = (incomingDocument) => {
         document.querySelectorAll('.directory-card[data-admin-id]').forEach((card) => {
             const adminId = card.dataset.adminId || '';
             if (!adminId) return;

             const incomingCard = incomingDocument.querySelector(
                 `.directory-card[data-admin-id="${adminId}"]`
             );
             if (!incomingCard) return;
             card.dataset.status = incomingCard.dataset.status;

             const previousUnreadCount = Number(card.dataset.unreadCount || 0);
             const nextUnreadCount = Number(incomingCard.dataset.unreadCount || 0);
             card.dataset.unread = incomingCard.dataset.unread || 'false';
             card.dataset.unreadCount = String(nextUnreadCount);

             const currentNameRow = card.querySelector('[data-employee-admin-name-row]');
             const incomingNameBadge = incomingCard.querySelector('[data-employee-name-unread]');
             currentNameRow?.querySelector('[data-employee-name-unread]')?.remove();
             if (currentNameRow && incomingNameBadge) {
                 currentNameRow.appendChild(document.importNode(incomingNameBadge, true));
             }

             const currentConnect = card.querySelector('[data-chat-connect]');
             const incomingConnectBadge = incomingCard.querySelector('[data-employee-connect-unread]');
             currentConnect?.querySelector('[data-employee-connect-unread]')?.remove();
             if (currentConnect && incomingConnectBadge) {
                 currentConnect.prepend(document.importNode(incomingConnectBadge, true));
             }

             const currentPreview = card.querySelector('[data-employee-message-preview]');
             const incomingPreview = incomingCard.querySelector('[data-employee-message-preview]');
             if (currentPreview && incomingPreview) {
                 currentPreview.textContent = incomingPreview.textContent;
                 currentPreview.className = incomingPreview.className;
             }

             if (nextUnreadCount > previousUnreadCount) {
                 card.classList.add('ring-4', 'ring-rose-200');
                 window.setTimeout(() => card.classList.remove('ring-4', 'ring-rose-200'), 900);
             }
         });
     };

     const synchronizeEmployeeThread = (incomingDocument) => {
         const currentThread = document.getElementById('message-thread');
         const incomingThread = incomingDocument.getElementById('message-thread');
         if (!currentThread || !incomingThread) return;

         if (currentThread.innerHTML === incomingThread.innerHTML) {
             return;
         }

         const wasNearBottom = currentThread.scrollHeight - currentThread.scrollTop - currentThread.clientHeight < 80;
         currentThread.innerHTML = incomingThread.innerHTML;
         if (wasNearBottom) {
             currentThread.scrollTop = currentThread.scrollHeight;
         }
     };

     const pollEmployeeCommunication = async () => {
         if (pollInFlight || document.hidden) return;
         if (document.querySelector('[data-chat-connect][data-loading="true"]')) return;
         if (document.querySelector('[data-chat-message-form][data-sending="true"]')) return;

         pollInFlight = true;
         try {
             const pollUrl = new URL(window.location.href);
             pollUrl.searchParams.set('background_poll', '1');
             pollUrl.hash = '';

             const response = await fetch(pollUrl, {
                 method: 'GET',
                 headers: {
                     'X-Requested-With': 'XMLHttpRequest',
                     'Accept': 'text/html',
                 },
                 credentials: 'same-origin',
                 cache: 'no-store',
             });
             if (!response.ok) return;

             const html = await response.text();
             const incomingDocument = new DOMParser().parseFromString(html, 'text/html');
            document.querySelectorAll('[data-chat-presence]').forEach((current) => {
                const incoming = incomingDocument.querySelector(`[data-chat-presence="${current.dataset.chatPresence}"]`);
                if (!incoming) return;
                current.className = incoming.className;
                current.textContent = incoming.textContent;
                current.title = incoming.title;
            });
             synchronizeEmployeeSidebar(incomingDocument);
             synchronizeAdminCards(incomingDocument);
             const onlineCount = document.getElementById('directory-online-count');
             if (onlineCount) {
                 onlineCount.textContent = String(directoryCards.filter((card) => card.dataset.status === 'available').length);
             }
             applyDirectoryFilters();
             synchronizeEmployeeThread(incomingDocument);
         } catch (error) {
             // Keep the page usable and try again on the next interval.
         } finally {
             pollInFlight = false;
         }
     };

     window.setInterval(pollEmployeeCommunication, 4000);
     document.addEventListener('visibilitychange', () => {
         if (!document.hidden) pollEmployeeCommunication();
     });
 })();
</script>
@include('components.chatImageUploadScript')
@include('components.chatEmojiPickerScript')
@include('components.chatTypingIndicatorScript', ['typingRoute' => route('employee.communication.typing'), 'typingFormSelector' => '[data-chat-message-form]', 'typingIndicatorId' => 'employee-chat-typing-indicator'])
</body>
</html>
