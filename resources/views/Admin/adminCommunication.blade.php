<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Communication | Admin Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        html body main .conversation-directory-card:hover,
        html body main .conversation-directory-card:focus-within {
            outline: 2px solid #6ee7b7;
            outline-offset: -2px;
        }


        html body main [data-directory-avatar][data-directory-avatar][data-directory-avatar] {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 50%;
            background-color: #047857 !important;
            background-image: linear-gradient(135deg, #047857, #0e7490) !important;
            border: 2px solid #5eead4 !important;
            color: #fff !important;
        }

        html #admin-chat-panel [data-message-input-shell],
        html #admin-chat-panel textarea[name="body"] {
            background-color: #fff !important;
            color: #0f172a !important;
            caret-color: #0f172a;
            color-scheme: light;
        }
        html #admin-chat-panel textarea[name="body"]::placeholder {
            color: #64748b !important;
            opacity: 1;
        }

        body{font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;transition:margin-left .3s ease}
        main{transition:margin-left .3s ease}
        aside~main{margin-left:4rem}
        aside:hover~main{margin-left:18rem}
        .admin-display{font-family:"Arial Black","Segoe UI",Tahoma,Geneva,Verdana,sans-serif;letter-spacing:-.03em}
        .messenger-shell{background:linear-gradient(180deg,#171717 0%,#202020 100%)}
        .messenger-sidebar{background:linear-gradient(180deg,#161616 0%,#1c1c1c 100%)}
        .messenger-thread{background:radial-gradient(circle at top right, rgba(88,28,135,.25), transparent 24%),linear-gradient(180deg,#202020 0%,#181818 100%)}
        .messenger-scroll::-webkit-scrollbar{width:8px}
        .messenger-scroll::-webkit-scrollbar-thumb{background:#4b5563;border-radius:999px}
        .messenger-scroll::-webkit-scrollbar-track{background:transparent}
        .communication-reveal{opacity:0;transform:translateY(18px);transition:opacity .28s ease,transform .28s ease;will-change:opacity,transform}
        .communication-reveal.reveal-from-top{transform:translateY(-18px)}
        .communication-reveal.is-visible{animation:communication-fade-up .42s cubic-bezier(.22,.9,.2,1) forwards;animation-delay:var(--communication-delay,0ms)}
        .communication-card-motion{transition:transform .24s ease,box-shadow .24s ease,border-color .24s ease,background-color .24s ease}
        .communication-card-motion:hover{transform:translateY(-5px);box-shadow:0 18px 36px rgba(15,23,42,.12)}
        .communication-icon-pop{animation:communication-pop-in .65s cubic-bezier(.22,.9,.2,1) both;animation-delay:var(--communication-delay,0ms)}
        @keyframes communication-fade-up{to{opacity:1;transform:translateY(0)}}
        @keyframes communication-pop-in{0%{opacity:0;transform:scale(.82) rotate(-4deg)}100%{opacity:1;transform:scale(1) rotate(0)}}
        @media (prefers-reduced-motion:reduce){
            .communication-reveal,.communication-icon-pop{animation:none;opacity:1;transform:none}
            .communication-card-motion{transition:none}
            .communication-card-motion:hover{transform:none}
        }
        @media (max-width:1279px){
            #admin-chat-panel{position:fixed;inset:1rem;z-index:80;height:calc(100vh - 2rem)!important;min-height:0!important}
        }
        .communication-mobile-header,.communication-mobile-people,.communication-mobile-nav,.communication-mobile-empty,.communication-mobile-notifications{display:none}
        @media (max-width:767px){
            [data-admin-chat-message-form] textarea[name="body"]{font-size:16px!important}
            body{background:#f8fafc!important;color:#0f172a}
            .admin-header-shell,[data-admin-sidebar-toggle]{display:none!important}
            #admin-communication-app>main{width:100%!important;margin-left:0!important}
            #admin-communication-page{padding:0 0 5rem!important;row-gap:0!important;background:#f8fafc}
            #admin-communication-page.space-y-8>:not([hidden])~:not([hidden]){margin-top:0!important}
            .communication-mobile-header{display:block;padding:.85rem 1rem .55rem}
            .communication-mobile-title-row{display:flex;align-items:center;justify-content:space-between;gap:1rem}
            .communication-mobile-title{font-size:1.55rem;font-weight:800;letter-spacing:-.04em;color:#0f172a}
            .communication-mobile-compose{display:inline-flex;height:2.5rem;width:2.5rem;align-items:center;justify-content:center;border-radius:999px;background:#e2e8f0;color:#334155}
            .communication-mobile-search{position:relative;margin-top:.65rem}
            .communication-mobile-search i{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#94a3b8}
            .communication-mobile-search input{width:100%;border:1px solid #e2e8f0;border-radius:999px;background:#fff;padding:.65rem 1rem .65rem 2.75rem;font-size:.85rem;color:#0f172a;outline:none}
            .communication-mobile-search input::placeholder{color:#94a3b8}
            .communication-mobile-people{display:flex;gap:.8rem;overflow-x:auto;padding:.35rem 1rem .9rem;scrollbar-width:none}
            .communication-mobile-people::-webkit-scrollbar{display:none}
            .communication-mobile-person{width:4.25rem;flex:0 0 4.25rem;text-align:center}
            .communication-mobile-avatar{display:flex;height:3.75rem;width:3.75rem;align-items:center;justify-content:center;border-radius:999px;background:linear-gradient(145deg,#334155,#059669);font-size:.85rem;font-weight:800;color:#fff;box-shadow:0 0 0 2px #f8fafc,0 0 0 3px #cbd5e1}
            .communication-mobile-person p{margin-top:.4rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.68rem;color:#475569}
            #admin-communication-page>.grid{display:block!important}
            #admin-communication-page>.grid>section{min-height:0!important;border:0!important;border-radius:0!important;background:#f8fafc!important;padding:0 .55rem!important;box-shadow:none!important}
            #admin-communication-page>.grid>section>.space-y-4>div:first-child{display:none}
            #admin-communication-page>.grid>section>.space-y-4{padding:.15rem .45rem .35rem}
            #admin-communication-page>.grid>section>.space-y-4>:not([hidden])~:not([hidden]){margin-top:.35rem!important}
            #admin-communication-page>.grid>section>.space-y-4>div:last-child{gap:.45rem}
            #admin-communication-page>.grid>section>.space-y-4>div:last-child>div{display:none}
            #admin-all-filter,#admin-unread-filter{border-color:#e2e8f0!important;background:#fff!important;color:#334155!important;padding:.45rem .8rem!important}
            #admin-communication-directory-grid{margin-top:.15rem!important;gap:0!important;overflow:visible!important;padding:0!important}
            [data-communication-directory-card]{position:relative;border:0!important;border-radius:.85rem!important;background:transparent!important;padding:.65rem .55rem!important;box-shadow:none!important;ring:0!important}
            [data-communication-directory-card][data-has-messages="false"]{display:none!important}
            #admin-communication-page[data-mobile-tab="people"] [data-communication-directory-card][data-has-messages="false"]{display:block!important}
            #admin-communication-page[data-mobile-tab="people"] #admin-communication-page-filters{display:none!important}
            #admin-communication-page[data-mobile-tab="notifications"]>.grid{display:none!important}
            [data-communication-directory-card]:active{background:#e2e8f0!important}
            [data-communication-directory-card] .communication-icon-pop{height:3.35rem!important;width:3.35rem!important;border-radius:999px!important;font-size:.85rem!important}
            [data-admin-employee-name-row] p{font-size:.92rem!important;color:#0f172a!important}
            [data-admin-employee-name-row] [data-admin-name-unread]{padding:.15rem .4rem!important;font-size:.58rem!important}
            [data-communication-directory-card] .text-slate-500,[data-admin-message-preview]{color:#9ca3af!important}
            [data-communication-directory-card] [data-admin-chat-connect]{position:absolute!important;inset:0!important;z-index:4!important;opacity:0!important}
            #admin-communication-empty{border-color:#e2e8f0!important;background:#fff!important;color:#64748b!important}
            .communication-mobile-empty{display:flex;min-height:9rem;align-items:center;justify-content:center;padding:1.5rem;text-align:center;color:#64748b}
            .communication-mobile-empty i{display:block;margin-bottom:.65rem;font-size:1.5rem;color:#64748b}
            .communication-mobile-empty p{font-size:.82rem;font-weight:600}
            .communication-mobile-notifications{display:block;padding:.35rem .75rem}
            .communication-notification-row{display:flex;gap:.75rem;border-radius:.9rem;padding:.75rem;color:#0f172a;text-decoration:none}
            .communication-notification-row:active{background:#e2e8f0}
            .communication-notification-icon{display:flex;height:2.7rem;width:2.7rem;flex:0 0 2.7rem;align-items:center;justify-content:center;border-radius:999px;background:#dbeafe;color:#2563eb}
            .communication-notification-copy{min-width:0;flex:1}
            .communication-notification-title{font-size:.82rem;font-weight:700;line-height:1.35}
            .communication-notification-message{margin-top:.15rem;font-size:.68rem;line-height:1.4;color:#9ca3af}
            .communication-notification-date{margin-top:.2rem;font-size:.6rem;color:#60a5fa}
            #admin-conversation-workspace{min-height:0!important}
            [data-admin-chat-placeholder]{display:none!important}
            #admin-chat-panel{inset:0!important;height:100dvh!important;min-height:0!important;border:0!important;border-radius:0!important}
            .communication-mobile-nav{position:fixed;bottom:0;left:0;right:0;z-index:60;display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid #e2e8f0;background:rgba(255,255,255,.96);padding:.5rem .25rem max(.5rem,env(safe-area-inset-bottom));backdrop-filter:blur(16px)}
            .communication-mobile-nav a,.communication-mobile-nav button{display:flex;flex-direction:column;align-items:center;gap:.2rem;border:0;background:transparent;font-size:.6rem;color:#9ca3af}
            .communication-mobile-nav i{font-size:1.05rem}
            .communication-mobile-nav a.is-active{color:#60a5fa}
            html[data-theme="dark"] body{background:#050505!important;color:#f8fafc}
            html[data-theme="dark"] #admin-communication-page,
            html[data-theme="dark"] #admin-communication-page>.grid>section{background:#050505!important}
            html[data-theme="dark"] .communication-mobile-title{color:#fff}
            html[data-theme="dark"] .communication-mobile-compose{background:#242424;color:#f8fafc}
            html[data-theme="dark"] .communication-mobile-search input{border-color:#242424;background:#242424;color:#fff}
            html[data-theme="dark"] .communication-mobile-avatar{box-shadow:0 0 0 2px #050505,0 0 0 3px #334155}
            html[data-theme="dark"] .communication-mobile-person p{color:#cbd5e1}
            html[data-theme="dark"] #admin-all-filter,
            html[data-theme="dark"] #admin-unread-filter{border-color:#303030!important;background:#202020!important;color:#e5e7eb!important}
            html[data-theme="dark"] [data-communication-directory-card]:active{background:#171717!important}
            html[data-theme="dark"] [data-admin-employee-name-row] p{color:#f8fafc!important}
            html[data-theme="dark"] #admin-communication-empty{border-color:#303030!important;background:#141414!important;color:#9ca3af!important}
            html[data-theme="dark"] .communication-mobile-empty{color:#9ca3af}
            html[data-theme="dark"] .communication-notification-row{color:#f8fafc}
            html[data-theme="dark"] .communication-notification-row:active{background:#171717}
            html[data-theme="dark"] .communication-notification-icon{background:#1e293b;color:#60a5fa}
            html[data-theme="dark"] .communication-mobile-nav{border-top-color:#242424;background:rgba(5,5,5,.96)}
        }
        .chat-typing-indicator{display:flex;align-items:center;gap:.55rem;border-top:1px solid #e2e8f0;background:#f8fafc;padding:.5rem 1.25rem;font-size:.72rem;font-weight:600;color:#64748b}
        .chat-typing-dots{display:inline-flex;align-items:center;gap:.2rem;border-radius:999px;background:#e2e8f0;padding:.45rem .6rem}
        .chat-typing-dots span{width:.35rem;height:.35rem;border-radius:999px;background:#64748b;animation:chat-typing-bounce 1.15s ease-in-out infinite}
        .chat-typing-dots span:nth-child(2){animation-delay:.15s}.chat-typing-dots span:nth-child(3){animation-delay:.3s}
        @keyframes chat-typing-bounce{0%,60%,100%{transform:translateY(0);opacity:.45}30%{transform:translateY(-.25rem);opacity:1}}
</style>
</head>
<body class="bg-[radial-gradient(circle_at_top,_#f8fafc,_#eef2ff_40%,_#f8fafc_100%)] text-slate-900">
@php
    $directoryMembers = collect($employees ?? []);
    $conversationSummaries = collect($conversationSummaries ?? []);
    $selectedParticipant = $selectedParticipant ?? null;
    $selectedConversation = $selectedConversation ?? null;
    $messages = collect(optional($selectedConversation)->messages ?? []);
    $lastOwnMessageId = (int) optional($messages->filter(fn ($message) => (int) ($message->sender_user_id ?? 0) === (int) auth()->id())->last())->id;
    $unreadMessageCount = (int) $directoryMembers->sum(fn ($member) => (int) ($member->unread_message_count ?? 0));
    $mobileConversationCount = $directoryMembers->filter(fn ($member) => (bool) ($member->has_conversation_messages ?? false))->count();
    $mobileTab = request()->routeIs('admin.communicationPeople')
        ? 'people'
        : (request()->routeIs('admin.communicationNotifications') ? 'notifications' : 'chats');
@endphp
<div id="admin-communication-app" class="flex min-h-screen">
    @include('components.adminSideBar')
    <main class="flex-1 transition-all duration-300">
        @include('components.adminHeader.dashboardHeader', [
            'headerTitle' => 'Communication Hub',
            'headerSubtitle' => 'Open employee threads, send updates, and keep conversations in one place.',
            'headerSearchPlaceholder' => 'Search employees or conversations...',
            'headerSearchInputId' => 'admin-communication-search',
        ])
        <div id="admin-communication-page" data-mobile-tab="{{ $mobileTab }}" class="space-y-8 p-4 pt-20 md:p-8">
            <header class="communication-mobile-header">
                <div class="communication-mobile-title-row">
                    <h1 class="communication-mobile-title">{{ $mobileTab === 'people' ? 'People' : ($mobileTab === 'notifications' ? 'Notifications' : 'Messages') }}</h1>
                    <span class="communication-mobile-compose {{ $mobileTab === 'notifications' ? 'invisible' : '' }}" aria-hidden="true"><i class="fa-regular fa-pen-to-square"></i></span>
                </div>
                <label class="communication-mobile-search {{ $mobileTab === 'notifications' ? 'hidden' : '' }}">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input id="admin-communication-mobile-search" type="search" placeholder="{{ $mobileTab === 'people' ? 'Search people' : 'Search conversations' }}" autocomplete="off" aria-label="Search {{ $mobileTab === 'people' ? 'people' : 'conversations' }}">
                </label>
            </header>
            @if ($mobileTab === 'notifications')
                <div id="communication-mobile-notifications" class="communication-mobile-notifications" data-summary-url="{{ route('admin.adminNotifications.summary') }}">
                    <div class="communication-mobile-empty"><div><i class="fa-regular fa-bell"></i><p>Loading notifications...</p></div></div>
                </div>
            @endif
            @if ($mobileTab === 'chats' && $directoryMembers->count() > 1)
            <div class="communication-mobile-people" aria-label="Employee shortcuts">
                @foreach ($directoryMembers->take(10) as $employee)
                    @php
                        $mobileEmployeeName = trim(implode(' ', array_filter([$employee->first_name ?? null, $employee->last_name ?? null]))) ?: ($employee->email ?? 'Employee');
                        $mobileEmployeeInitials = strtoupper(substr(trim((string) ($employee->first_name ?? 'E')), 0, 1).substr(trim((string) ($employee->last_name ?? '')), 0, 1));
                    @endphp
                    <a href="{{ route('admin.adminCommunication', array_filter(['user' => $employee->id, 'tab_session' => request()->query('tab_session')])) }}#admin-chat-panel" data-admin-chat-connect class="communication-mobile-person">
                        <span class="communication-mobile-avatar">{{ $mobileEmployeeInitials ?: 'EM' }}</span>
                        <p>{{ $mobileEmployeeName }}</p>
                    </a>
                @endforeach
            </div>
            @endif
            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif
            @if (session('warning'))
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">{{ session('warning') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif
            <div class="grid gap-5 xl:grid-cols-[23rem_minmax(0,1fr)]">
            <section class="communication-reveal flex min-h-[38rem] flex-col rounded-[2rem] border border-slate-200 bg-white/95 p-5 shadow-sm xl:h-[calc(100vh-11rem)] xl:min-h-0" style="--communication-delay:0ms">
                <div id="admin-communication-page-filters" class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-700">Conversations</p>
                        <h3 class="mt-2 text-xl font-black tracking-tight text-slate-900">Messages</h3>
                        <p class="mt-1 text-sm text-slate-500">Select an employee to open a conversation.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button id="admin-online-filter" type="button" aria-pressed="false"
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 hover:border-emerald-400 aria-pressed:border-emerald-700 aria-pressed:bg-emerald-700 aria-pressed:text-white">
                            <i class="fa-solid fa-user-group" aria-hidden="true"></i>
                            Online
                        </button>
                        <button
                            id="admin-all-filter"
                            type="button"
                            aria-pressed="true"
                            class="inline-flex items-center gap-2 rounded-full border border-slate-900 bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm"
                            style="--communication-delay:80ms"
                        >
                            <i class="fa-solid fa-users" aria-hidden="true"></i>
                            All
                        </button>
                        <button
                            id="admin-unread-filter"
                            type="button"
                            aria-pressed="false"
                            class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 {{ $unreadMessageCount === 0 ? 'cursor-not-allowed opacity-60' : 'hover:border-rose-300 hover:bg-rose-100' }}"
                            style="--communication-delay:90ms"
                            @disabled($unreadMessageCount === 0)
                        >
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            Unread
                            <span id="admin-unread-count" data-unread-total="{{ $unreadMessageCount }}" class="inline-flex min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-bold text-white">
                                {{ $unreadMessageCount > 99 ? '99+' : $unreadMessageCount }}
                            </span>
                        </button>
                    </div>
                </div>
                <div id="admin-communication-directory-grid" class="messenger-scroll mt-4 flex min-h-0 flex-1 flex-col gap-2 overflow-y-auto pr-1">
                    @foreach ($directoryMembers as $employee)
                        @php
                            $employeeName = trim(implode(' ', array_filter([$employee->first_name ?? null, $employee->middle_name ?? null, $employee->last_name ?? null])));
                            $employeeName = $employeeName !== '' ? $employeeName : (string) ($employee->email ?? 'Employee');
                            $employeeInitials = strtoupper(substr(trim((string) ($employee->first_name ?? 'E')), 0, 1).substr(trim((string) ($employee->last_name ?? '')), 0, 1));
                            $department = trim((string) ($employee->department ?? optional($employee->employee)->department ?? 'General'));
                            $position = trim((string) ($employee->position ?? optional($employee->employee)->position ?? 'Employee'));
                            $isSelfEmployeeCard = (int) ($employee->id ?? 0) === (int) auth()->id();
                            $employeeUnreadCount = (int) ($employee->unread_message_count ?? 0);
                            $employeeHasUnreadMessages = (bool) ($employee->has_unread_messages ?? false);
                        @endphp
                        <article
                            data-communication-directory-card
                            data-employee-id="{{ (int) ($employee->id ?? 0) }}"
                            data-name="{{ strtolower($employeeName) }}"
                            data-email="{{ strtolower((string) ($employee->email ?? '')) }}"
                            data-position="{{ strtolower($position) }}"
                            data-department="{{ strtolower($department) }}"
                            data-unread="{{ $employeeHasUnreadMessages ? 'true' : 'false' }}"
                            data-online="{{ $employee->is_online ? 'true' : 'false' }}"
                            data-unread-count="{{ $employeeUnreadCount }}"
                            data-has-messages="{{ ($employee->has_conversation_messages ?? false) ? 'true' : 'false' }}"
                            class="communication-card-motion communication-reveal rounded-2xl border p-3 shadow-sm conversation-directory-card border-slate-200 bg-slate-50/70"
                            style="--communication-delay: {{ 110 + (($loop->index % 6) * 35) }}ms;"
                        >
                            <div class="flex items-center gap-3">
                                <div data-directory-avatar class="communication-icon-pop flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-slate-900 to-emerald-600 text-sm font-black text-white" style="--communication-delay: {{ 140 + (($loop->index % 6) * 35) }}ms;">{{ $employeeInitials !== '' ? $employeeInitials : 'EM' }}</div>
                                <div class="min-w-0 flex-1">
                                  <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div data-admin-employee-name-row class="flex flex-wrap items-center gap-2">
                                            <p class="truncate text-sm font-black text-slate-900">{{ $employeeName }}</p>
                                            @if ($employeeHasUnreadMessages)
                                                <span data-admin-unread-badge data-admin-name-unread class="inline-flex items-center rounded-full bg-rose-500 px-2.5 py-1 text-[11px] font-bold text-white">{{ $employeeUnreadCount > 99 ? '99+' : $employeeUnreadCount }} unread</span>
                                            @endif
                                        </div>
                                        <p class="truncate text-xs text-slate-500">{{ $position }} - {{ $department !== '' ? $department : 'General' }}</p>
                                    </div>
                                    <span data-chat-presence="directory-{{ $employee->id }}" class="mt-0.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $employee->is_online ? 'bg-emerald-400 ring-2 ring-emerald-100' : 'bg-slate-400 ring-2 ring-slate-100' }}" title="{{ $employee->is_online ? 'Online' : 'Offline' }}"></span>
                                  </div>
                                  <div class="mt-2 flex items-center justify-between gap-2">
                                    <p data-admin-message-preview class="truncate text-xs {{ $employeeHasUnreadMessages ? 'font-semibold text-slate-700' : 'text-slate-400' }}">{{ $employee->latest_message_preview ?: ($employee->email ?: 'No messages yet') }}</p>
                                @if ($isSelfEmployeeCard)
                                    <span class="text-[11px] font-semibold text-slate-400">Current account</span>
                                @else
                                    <a href="{{ route('admin.adminCommunication', array_filter(['user' => $employee->id, 'tab_session' => request()->query('tab_session')])) }}#admin-chat-panel" data-admin-chat-connect class="relative inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                        @if ($employeeHasUnreadMessages)
                                            <span data-admin-unread-badge data-admin-connect-unread class="absolute -right-2 -top-2 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">
                                                {{ $employeeUnreadCount > 99 ? '99+' : $employeeUnreadCount }}
                                            </span>
                                        @endif
                                        <i class="fa-solid fa-comment"></i>Open
                                    </a>
                                @endif
                                  </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($mobileTab === 'chats' && $mobileConversationCount === 0)
                    <div class="communication-mobile-empty">
                        <div>
                            <i class="fa-regular fa-message" aria-hidden="true"></i>
                            <p>No messages yet</p>
                        </div>
                    </div>
                @endif
                <div id="admin-communication-empty" class="mt-6 hidden rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                    No employee matched your search.
                </div>
            </section>

            <div id="admin-conversation-workspace" class="min-h-[38rem] xl:h-[calc(100vh-11rem)]">
            @if ($selectedParticipant)
                            @php
                                $participantName = trim(implode(' ', array_filter([$selectedParticipant->first_name ?? null, $selectedParticipant->middle_name ?? null, $selectedParticipant->last_name ?? null])));
                                $participantName = $participantName !== '' ? $participantName : (string) ($selectedParticipant->email ?? 'Employee');
                                $participantInitials = strtoupper(substr(trim((string) ($selectedParticipant->first_name ?? 'E')), 0, 1).substr(trim((string) ($selectedParticipant->last_name ?? '')), 0, 1));
                            @endphp
                            <div id="admin-chat-panel" class="flex h-full min-h-[38rem] w-full flex-col overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_rgba(15,23,42,0.12)]">
                            <div class="border-b border-slate-200 bg-white px-4 py-3">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="relative flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-slate-300 to-slate-500 text-sm font-black text-slate-950">{{ $participantInitials !== '' ? $participantInitials : 'EM' }}
                                            <span data-chat-presence="header-dot-{{ $selectedParticipant->id }}" title="{{ $selectedParticipant->is_online ? 'Online' : 'Offline' }}" class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white {{ $selectedParticipant->is_online ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-xl font-bold text-slate-900">{{ $participantName }}</p>
                                            <p data-chat-presence="header-label-{{ $selectedParticipant->id }}" class="text-sm text-slate-500">{{ $selectedParticipant->is_online ? 'Online' : 'Offline' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 text-violet-400">
                                        <button type="button" data-admin-chat-close class="inline-flex h-9 w-9 items-center justify-center rounded-full text-violet-500 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Close chat">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="admin-message-thread" class="messenger-scroll min-h-0 flex-1 space-y-4 overflow-y-auto bg-slate-50 px-4 py-4 md:px-6">
                                @if ($selectedConversation?->has_older_messages)
                                    <div class="flex justify-center">
                                        <a href="{{ request()->fullUrlWithQuery(['message_limit' => $selectedConversation->next_message_limit]) }}" data-admin-chat-connect class="rounded-full bg-white px-4 py-2 text-xs font-bold text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-100">Load older messages</a>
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
                                            <div class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-slate-300 to-slate-500 text-[9px] font-bold text-slate-950">{{ $participantInitials !== '' ? $participantInitials : 'EM' }}</div>
                                        @endunless
                                        <div class="flex max-w-[78%] flex-col {{ $isOwnMessage ? 'items-end' : 'items-start' }}">
                                        <div class="w-fit max-w-full rounded-[1.45rem] px-4 py-2.5 shadow-sm {{ $isOwnMessage ? 'bg-gradient-to-r from-blue-600 to-violet-600 text-white' : 'border border-slate-200 bg-white text-slate-800' }}">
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
                                                        <a href="{{ route('admin.communication.attachment.view', array_filter(['attachment' => $attachment->id, 'tab_session' => request()->query('tab_session')])) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl bg-black/20">
                                                            <img loading="lazy" decoding="async" src="{{ route('admin.communication.attachment.view', array_filter(['attachment' => $attachment->id, 'tab_session' => request()->query('tab_session')])) }}" alt="{{ $attachment->name ?: 'Chat image' }}" class="{{ $isGif ? ($messageImageCount === 1 ? 'h-40 w-40 max-w-full object-contain' : 'h-24 w-full object-contain') : ($messageImageCount === 1 ? 'h-64 w-60 max-w-full object-contain' : 'h-32 w-full object-cover') }}">
                                                        </a>
                                                    @endforeach
                                                    @if (!empty($message->attachment_path))
                                                        @php
                                                            $legacyAttachmentIsGif = strtolower((string) ($message->attachment_mime ?? '')) === 'image/gif'
                                                                || str_ends_with(strtolower((string) ($message->attachment_name ?? '')), '.gif');
                                                        @endphp
                                                        <a href="{{ route('admin.communication.message.attachment', array_filter(['message' => $message->id, 'tab_session' => request()->query('tab_session')])) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl bg-black/20">
                                                            <img loading="lazy" decoding="async" src="{{ route('admin.communication.message.attachment', array_filter(['message' => $message->id, 'tab_session' => request()->query('tab_session')])) }}" alt="{{ $message->attachment_name ?: 'Chat image' }}" class="{{ $legacyAttachmentIsGif ? ($messageImageCount === 1 ? 'h-40 w-40 max-w-full object-contain' : 'h-24 w-full object-contain') : ($messageImageCount === 1 ? 'h-64 w-60 max-w-full object-contain' : 'h-32 w-full object-cover') }}">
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
                                    <div class="flex min-h-[16rem] items-center justify-center">
                                        <div class="max-w-sm text-center">
                                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600"><i class="fa-solid fa-comments text-xl"></i></div>
                                            <h4 class="mt-4 text-lg font-black text-slate-900">Start the conversation.</h4>
                                            <p class="mt-2 text-sm leading-6 text-slate-500">Send the first message and the employee will be able to respond from their own communication page.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <div id="admin-chat-typing-indicator" class="chat-typing-indicator hidden" role="status" aria-live="polite">
                                <span class="chat-typing-dots" aria-hidden="true"><span></span><span></span><span></span></span>
                                <span>{{ $selectedParticipant->first_name ?? 'The employee' }} is typing...</span>
                            </div>
                            <form method="POST" action="{{ route('admin.communication.send') }}" data-admin-chat-message-form class="border-t border-slate-200 bg-white px-4 py-3">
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
                <div data-admin-chat-placeholder class="flex h-full min-h-[38rem] items-center justify-center rounded-[2rem] border border-dashed border-slate-300 bg-white/75 p-8 text-center shadow-sm">
                    <div class="max-w-sm">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-100 to-cyan-100 text-3xl text-emerald-700"><i class="fa-solid fa-comments"></i></div>
                        <h3 class="mt-6 text-2xl font-black text-slate-900">Your conversations</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Choose an employee from the list to read previous messages or start a new conversation.</p>
                    </div>
                </div>
            @endif
            </div>
            </div>
        </div>
        <nav class="communication-mobile-nav" aria-label="Mobile communication navigation">
            <a href="{{ route('admin.adminCommunication') }}" class="{{ $mobileTab === 'chats' ? 'is-active' : '' }}"><i class="fa-solid fa-comment"></i><span>Chats</span></a>
            <a href="{{ route('admin.communicationPeople') }}" class="{{ $mobileTab === 'people' ? 'is-active' : '' }}"><i class="fa-solid fa-user-group"></i><span>People</span></a>
            <a href="{{ route('admin.communicationNotifications') }}" class="{{ $mobileTab === 'notifications' ? 'is-active' : '' }}"><i class="fa-solid fa-bell"></i><span>Notifications</span></a>
            <button type="button" data-communication-menu aria-label="Open menu"><i class="fa-solid fa-bars"></i><span>Menu</span></button>
        </nav>
    </main>
</div>
<script>
(function(){
    const list = document.getElementById('communication-mobile-notifications');
    if (!list) return;

    fetch(list.dataset.summaryUrl, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
    })
        .then((response) => {
            if (!response.ok) throw new Error('Notification request failed.');
            return response.json();
        })
        .then((payload) => {
            const items = Array.isArray(payload.items) ? payload.items : [];
            list.replaceChildren();

            if (!items.length) {
                const empty = document.createElement('div');
                empty.className = 'communication-mobile-empty';
                empty.innerHTML = '<div><i class="fa-regular fa-bell" aria-hidden="true"></i><p>No notifications yet</p></div>';
                list.appendChild(empty);
                return;
            }

            items.forEach((item) => {
                const row = document.createElement('a');
                row.className = 'communication-notification-row';
                row.href = item.href || '#';

                const icon = document.createElement('span');
                icon.className = 'communication-notification-icon';
                const iconElement = document.createElement('i');
                iconElement.className = item.icon || 'fa-regular fa-bell';
                icon.appendChild(iconElement);

                const copy = document.createElement('span');
                copy.className = 'communication-notification-copy';
                const title = document.createElement('span');
                title.className = 'communication-notification-title block';
                title.textContent = item.title || item.label || 'Notification';
                const message = document.createElement('span');
                message.className = 'communication-notification-message block';
                message.textContent = item.message || item.description || '';
                const date = document.createElement('span');
                date.className = 'communication-notification-date block';
                date.textContent = item.date_human || 'Live';
                copy.append(title, message, date);
                row.append(icon, copy);
                list.appendChild(row);
            });
        })
        .catch(() => {
            list.innerHTML = '<div class="communication-mobile-empty"><div><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i><p>Unable to load notifications</p></div></div>';
        });
})();

(function(){
    document.addEventListener('click', function(event){
        const menuButton = event.target.closest('[data-communication-menu]');
        if (!menuButton) return;
        document.querySelector('[data-admin-sidebar-toggle]')?.click();
    });
})();

(function(){
    const initCommunicationPageAnimation = () => {
        const page = document.getElementById('admin-communication-page');
        if (!page) return;

        const revealItems = Array.from(page.querySelectorAll('.communication-reveal'));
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
        document.addEventListener('DOMContentLoaded', initCommunicationPageAnimation, { once: true });
    } else {
        initCommunicationPageAnimation();
    }
})();

function initializeAdminChatPanel() {
    const thread = document.getElementById('admin-message-thread');
    if (thread) {
        thread.scrollTop = thread.scrollHeight;
    }
}

async function loadAdminChatPanel(url, historyMode = 'push') {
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
    const incomingPanel = parsedDocument.getElementById('admin-chat-panel');
    if (!incomingPanel) {
        throw new Error('Chat panel was not returned.');
    }

    const panel = document.importNode(incomingPanel, true);
    const currentPanel = document.getElementById('admin-chat-panel');
    const workspace = document.getElementById('admin-conversation-workspace');
    if (currentPanel) {
        currentPanel.replaceWith(panel);
    } else if (workspace) {
        workspace.replaceChildren(panel);
    } else {
        throw new Error('Conversation workspace was not found.');
    }

    initializeAdminChatPanel();
    window.refreshAdminCommunicationUnreadCount?.();

    const nextUrl = new URL(url, window.location.href);
    nextUrl.hash = 'admin-chat-panel';
    if (historyMode === 'replace') {
        history.replaceState({}, '', nextUrl);
    } else {
        history.pushState({}, '', nextUrl);
    }
}

initializeAdminChatPanel();

const adminChatCsrfUrl = @json(route('csrf.token'));
async function refreshAdminChatCsrfToken(form) {
    const response = await fetch(adminChatCsrfUrl, {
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
    const closeButton = event.target.closest('[data-admin-chat-close]');
    if (closeButton) {
        event.preventDefault();
        closeButton.closest('#admin-chat-panel')?.remove();

        const cleanUrl = new URL(window.location.href);
        cleanUrl.searchParams.delete('user');
        cleanUrl.searchParams.delete('conversation');
        cleanUrl.searchParams.delete('reset_chat');
        cleanUrl.hash = '';
        window.location.assign(cleanUrl.toString());
        return;
    }

    const link = event.target.closest('a[data-admin-chat-connect]');
    if (!link || event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    event.preventDefault();
    if (link.dataset.loading === 'true') return;

    const originalContent = link.innerHTML;
    link.dataset.loading = 'true';
    link.setAttribute('aria-busy', 'true');
    link.classList.add('pointer-events-none', 'opacity-70');
    link.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>Opening...';
    let chatLoaded = false;

    try {
        await loadAdminChatPanel(link.href);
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
            const card = link.closest('[data-communication-directory-card]');
            const readCount = Number(card?.dataset.unreadCount || 0);
            card?.querySelectorAll('[data-admin-unread-badge]').forEach((badge) => badge.remove());
            if (card) {
                card.dataset.unread = 'false';
                card.dataset.unreadCount = '0';
            }

            const unreadCount = document.getElementById('admin-unread-count');
            const unreadFilter = document.getElementById('admin-unread-filter');
            if (unreadCount && readCount > 0) {
                const nextTotal = Math.max(Number(unreadCount.dataset.unreadTotal || 0) - readCount, 0);
                unreadCount.dataset.unreadTotal = String(nextTotal);
                unreadCount.textContent = nextTotal > 99 ? '99+' : String(nextTotal);
                window.updateAdminCommunicationUnreadCount?.(nextTotal);
                if (nextTotal === 0 && unreadFilter) {
                    unreadFilter.disabled = true;
                    unreadFilter.classList.add('cursor-not-allowed', 'opacity-60');
                }
            }

            document.getElementById('admin-communication-search')?.dispatchEvent(new Event('input'));
        }
    }
});

document.addEventListener('submit', async function (event) {
    const form = event.target.closest('form[data-admin-chat-message-form]');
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

    form.querySelector('[data-admin-chat-send-error]')?.remove();
    let messageSaved = false;

    try {
        const freshToken = await refreshAdminChatCsrfToken(form);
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

        if (!data.chat_url) {
            throw new Error('The message was sent, but the chat could not be refreshed.');
        }

        messageSaved = true;
        await loadAdminChatPanel(data.chat_url, 'replace');
    } catch (error) {
        const errorMessage = messageSaved
            ? 'Message sent. Reopen the chat to refresh the conversation.'
            : (error.message || 'The message could not be sent. Please try again.');
        const errorNotice = document.createElement('p');
        errorNotice.dataset.adminChatSendError = 'true';
        errorNotice.className = 'mb-2 rounded-lg bg-rose-500/15 px-3 py-2 text-xs font-medium text-rose-300';
        errorNotice.textContent = errorMessage;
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

(function(){
    const searchInput = document.getElementById('admin-communication-search');
    const mobileSearchInput = document.getElementById('admin-communication-mobile-search');
    const cards = Array.from(document.querySelectorAll('[data-communication-directory-card]'));
    const emptyMessage = document.getElementById('admin-communication-empty');
    const directoryGrid = document.getElementById('admin-communication-directory-grid');
    const allFilter = document.getElementById('admin-all-filter');
    const onlineFilter = document.getElementById('admin-online-filter');
    const unreadFilter = document.getElementById('admin-unread-filter');
    if (!searchInput || !directoryGrid) return;
    let activeFilter = 'all';

    const applyDirectorySearch = () => {
        const query = (searchInput.value || '').toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach((card) => {
            const searchableText = [
                card.dataset.name || '',
                card.dataset.email || '',
                card.dataset.position || '',
                card.dataset.department || '',
            ].join(' ');

            const matchesSearch = query === '' || searchableText.includes(query);
            const matchesFilter = activeFilter === 'all' || card.dataset[activeFilter] === 'true';
            const matches = matchesSearch && matchesFilter;
            card.classList.toggle('hidden', !matches);
            if (matches) visibleCount += 1;
        });

        const hasVisibleCards = visibleCount > 0;
        directoryGrid.classList.toggle('hidden', !hasVisibleCards);
        if (emptyMessage) {
            emptyMessage.classList.toggle('hidden', hasVisibleCards);
            const emptyMessages = {
                all: 'No employee matched your search.',
                online: 'No online employees matched your search.',
                unread: 'No employees with unread messages matched your search.',
            };
            emptyMessage.textContent = emptyMessages[activeFilter];
        }
    };

    searchInput.addEventListener('input', () => {
        if (mobileSearchInput && mobileSearchInput.value !== searchInput.value) mobileSearchInput.value = searchInput.value;
        applyDirectorySearch();
    });
    mobileSearchInput?.addEventListener('input', () => {
        searchInput.value = mobileSearchInput.value;
        applyDirectorySearch();
    });
    const updateFilterButtons = () => {
        const allSelected = activeFilter === 'all';
        const unreadOnly = activeFilter === 'unread';
        allFilter?.setAttribute('aria-pressed', String(allSelected));
        onlineFilter?.setAttribute('aria-pressed', String(activeFilter === 'online'));
        unreadFilter?.setAttribute('aria-pressed', unreadOnly ? 'true' : 'false');

        allFilter?.classList.toggle('border-slate-900', allSelected);
        allFilter?.classList.toggle('bg-slate-900', allSelected);
        allFilter?.classList.toggle('text-white', allSelected);
        allFilter?.classList.toggle('shadow-sm', allSelected);
        allFilter?.classList.toggle('border-slate-200', !allSelected);
        allFilter?.classList.toggle('bg-slate-50', !allSelected);
        allFilter?.classList.toggle('text-slate-600', !allSelected);

        unreadFilter.classList.toggle('border-rose-600', unreadOnly);
        unreadFilter.classList.toggle('bg-rose-600', unreadOnly);
        unreadFilter.classList.toggle('text-white', unreadOnly);
        unreadFilter.classList.toggle('shadow-md', unreadOnly);
        unreadFilter.classList.toggle('border-rose-200', !unreadOnly);
        unreadFilter.classList.toggle('bg-rose-50', !unreadOnly);
        unreadFilter.classList.toggle('text-rose-700', !unreadOnly);
    };

    [[allFilter, 'all'], [onlineFilter, 'online'], [unreadFilter, 'unread']].forEach(([button, filter]) => {
        button?.addEventListener('click', () => {
            activeFilter = filter;
            updateFilterButtons();
            applyDirectorySearch();
        });
    });
    updateFilterButtons();
    applyDirectorySearch();
})();

(function () {
    let pollInFlight = false;

    const synchronizeUnreadButton = (incomingDocument) => {
        const currentCount = document.getElementById('admin-unread-count');
        const incomingCount = incomingDocument.getElementById('admin-unread-count');
        const unreadFilter = document.getElementById('admin-unread-filter');
        if (!currentCount || !incomingCount || !unreadFilter) return;

        const previousTotal = Number(currentCount.dataset.unreadTotal || 0);
        const nextTotal = Number(incomingCount.dataset.unreadTotal || 0);
        currentCount.dataset.unreadTotal = String(nextTotal);
        currentCount.textContent = nextTotal > 99 ? '99+' : String(nextTotal);
        window.updateAdminCommunicationUnreadCount?.(nextTotal);

        unreadFilter.disabled = nextTotal === 0;
        unreadFilter.classList.toggle('cursor-not-allowed', nextTotal === 0);
        unreadFilter.classList.toggle('opacity-60', nextTotal === 0);
        unreadFilter.classList.toggle('hover:border-rose-300', nextTotal > 0);
        unreadFilter.classList.toggle('hover:bg-rose-100', nextTotal > 0);

        if (nextTotal > previousTotal) {
            unreadFilter.classList.add('ring-4', 'ring-rose-200');
            window.setTimeout(() => unreadFilter.classList.remove('ring-4', 'ring-rose-200'), 900);
        }
    };

    const synchronizeDirectoryCards = (incomingDocument) => {
        document.querySelectorAll('[data-communication-directory-card]').forEach((card) => {
            const employeeId = card.dataset.employeeId || '';
            if (!employeeId) return;

            const incomingCard = incomingDocument.querySelector(
                `[data-communication-directory-card][data-employee-id="${employeeId}"]`
            );
            if (!incomingCard) return;

            card.dataset.unread = incomingCard.dataset.unread || 'false';
            card.dataset.online = incomingCard.dataset.online || 'false';
            card.dataset.hasMessages = incomingCard.dataset.hasMessages || 'false';
            card.dataset.unreadCount = incomingCard.dataset.unreadCount || '0';

            const currentNameRow = card.querySelector('[data-admin-employee-name-row]');
            const incomingNameBadge = incomingCard.querySelector('[data-admin-name-unread]');
            currentNameRow?.querySelector('[data-admin-name-unread]')?.remove();
            if (currentNameRow && incomingNameBadge) {
                currentNameRow.appendChild(document.importNode(incomingNameBadge, true));
            }

            const currentConnect = card.querySelector('[data-admin-chat-connect]');
            const incomingConnectBadge = incomingCard.querySelector('[data-admin-connect-unread]');
            currentConnect?.querySelector('[data-admin-connect-unread]')?.remove();
            if (currentConnect && incomingConnectBadge) {
                currentConnect.prepend(document.importNode(incomingConnectBadge, true));
            }

            const currentPreview = card.querySelector('[data-admin-message-preview]');
            const incomingPreview = incomingCard.querySelector('[data-admin-message-preview]');
            if (currentPreview && incomingPreview) {
                currentPreview.textContent = incomingPreview.textContent;
                currentPreview.className = incomingPreview.className;
            }
        });

        document.getElementById('admin-communication-search')?.dispatchEvent(new Event('input'));
    };

    const synchronizeOpenThread = (incomingDocument) => {
        const currentThread = document.getElementById('admin-message-thread');
        const incomingThread = incomingDocument.getElementById('admin-message-thread');
        if (!currentThread || !incomingThread || currentThread.innerHTML === incomingThread.innerHTML) return;

        const wasNearBottom = currentThread.scrollHeight - currentThread.scrollTop - currentThread.clientHeight < 80;
        currentThread.innerHTML = incomingThread.innerHTML;
        if (wasNearBottom) {
            currentThread.scrollTop = currentThread.scrollHeight;
        }
    };

    const pollAdminCommunication = async () => {
        if (pollInFlight || document.hidden) return;
        if (document.querySelector('[data-admin-chat-connect][data-loading="true"]')) return;
        if (document.querySelector('[data-admin-chat-message-form][data-sending="true"]')) return;

        pollInFlight = true;
        try {
            const response = await fetch(window.location.href, {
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
            synchronizeUnreadButton(incomingDocument);
            synchronizeDirectoryCards(incomingDocument);
            synchronizeOpenThread(incomingDocument);
            window.refreshAdminCommunicationUnreadCount?.();
        } catch (error) {
            // Keep the current page usable and try again on the next interval.
        } finally {
            pollInFlight = false;
        }
    };

    window.setInterval(pollAdminCommunication, 4000);
    const visibleUnreadCount = document.getElementById('admin-unread-count');
    if (visibleUnreadCount) {
        window.updateAdminCommunicationUnreadCount?.(
            Number(visibleUnreadCount.dataset.unreadTotal || visibleUnreadCount.textContent || 0)
        );
    }
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) pollAdminCommunication();
    });
})();
</script>
@include('components.chatImageUploadScript')
@include('components.chatEmojiPickerScript')
@include('components.chatTypingIndicatorScript', ['typingRoute' => route('admin.communication.typing'), 'typingFormSelector' => '[data-admin-chat-message-form]', 'typingIndicatorId' => 'admin-chat-typing-indicator'])
</body>
</html>
