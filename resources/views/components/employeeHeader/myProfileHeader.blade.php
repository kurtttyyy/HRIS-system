<header class="employee-profile-header sticky top-0 z-40 px-4 py-4 backdrop-blur-xl md:px-8 md:py-5">
    <div class="employee-profile-header__inner flex items-center justify-between gap-4 rounded-[1.5rem] border border-white/10 px-5 py-4 text-white shadow-sm">
        <div class="employee-profile-header__copy">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-100">Profile Workspace</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight">My Profile</h2>
            <p class="mt-1 text-sm text-slate-200">View your details and update your profile photo.</p>
        </div>

        <div class="employee-profile-header__actions flex items-center gap-2">
            @include('components.themeToggle')
            <a href="{{ route('employee.employeeNotifications') }}" class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-white transition hover:bg-white/20" aria-label="Open notifications">
                <span data-employee-notification-badge data-fallback-count="0" class="hidden pointer-events-none absolute right-1 top-1 flex h-5 w-5 items-center justify-center rounded-full bg-rose-500 text-xs font-bold text-white">
                    0
                </span>
                <i class="pointer-events-none fa fa-bell fa-lg"></i>
            </a>

            <div class="relative group">
                <button type="button" aria-label="Account options" class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-white transition hover:bg-white/20">
                    <i class="fa fa-user text-lg"></i>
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
    </div>
</header>
<style>
    .employee-profile-header__inner {
        background: linear-gradient(115deg, #263643, #30534c);
    }
    html[data-theme="dark"] .employee-profile-header__inner {
        background: linear-gradient(115deg, #17242d, #203d38);
    }
    html[data-theme="dark"] main .employee-profile-header .employee-profile-header__actions > a,
    html[data-theme="dark"] main .employee-profile-header .employee-profile-header__actions > .group > button {
        background-color: #29423f !important;
    }

    @media (max-width: 767px) {
        .employee-profile-header {
            position: relative;
            padding: .7rem .75rem .25rem 4.5rem;
            border-bottom: 0;
            background: transparent;
            backdrop-filter: none;
        }

        .employee-profile-header__inner {
            min-height: 4.25rem;
            padding: .65rem .75rem;
            gap: .65rem;
            border: 0;
            border-radius: .95rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .06), 0 8px 24px rgba(15, 23, 42, .04);
        }

        .employee-profile-header__copy { min-width: 0; }
        .employee-profile-header__copy > p:first-child { display: none; }
        .employee-profile-header__copy h2 {
            margin-top: 0;
            font-size: 1.1rem;
            line-height: 1.35;
        }
        .employee-profile-header__copy h2 + p {
            display: none;
        }

        .employee-profile-header__actions {
            flex: 0 0 auto;
            gap: .35rem;
        }
        .employee-profile-header__actions [data-theme-toggle] {
            min-width: 2.35rem !important;
            width: 2.35rem;
            height: 2.35rem;
            padding: 0;
            justify-content: center;
            border-radius: .75rem;
        }
        .employee-profile-header__actions [data-theme-toggle] > span:first-child {
            width: 2.35rem;
            height: 2.35rem;
        }
        .employee-profile-header__actions [data-theme-toggle] > span:nth-child(2),
        .employee-profile-header__actions [data-theme-toggle] > span:last-child {
            display: none;
        }
        .employee-profile-header__actions > a,
        .employee-profile-header__actions > .group > button {
            display: flex;
            width: 2.35rem;
            height: 2.35rem;
            padding: 0;
            align-items: center;
            justify-content: center;
            border-radius: .75rem;
        }

    }
</style>
<script>
    (function () {
        const badge = document.querySelector('[data-employee-notification-badge]');
        if (!badge) return;
        const summaryUrl = @json(route('employee.employeeNotifications.summary'));
        const readKey = 'employee_notifications_read_v1';
        const unreadKey = 'employee_notifications_unread_v1';
        const fallbackCount = Number.parseInt(badge.getAttribute('data-fallback-count') || '0', 10) || 0;
        const renderBadge = (count) => {
            if (count > 0) {
                badge.textContent = String(count);
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        };
        const computeUnreadCount = (items) => {
            let readLookup = {};
            try {
                const raw = localStorage.getItem(readKey);
                const parsed = raw ? JSON.parse(raw) : {};
                readLookup = parsed && typeof parsed === 'object' ? parsed : {};
            } catch (error) {
                readLookup = {};
            }
            return (Array.isArray(items) ? items : []).reduce((count, item) => {
                const id = item?.id ? String(item.id) : '';
                return count + (id && !readLookup[id] ? 1 : 0);
            }, 0);
        };
        const syncBadge = async () => {
            try {
                const response = await fetch(summaryUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
                if (!response.ok) throw new Error('Unable to load notification summary.');
                const payload = await response.json();
                const unreadCount = computeUnreadCount(payload?.items ?? []);
                localStorage.setItem(unreadKey, String(unreadCount));
                renderBadge(unreadCount);
            } catch (error) {
                const storedUnread = Number.parseInt(localStorage.getItem(unreadKey) || '', 10);
                renderBadge(Number.isFinite(storedUnread) ? storedUnread : fallbackCount);
            }
        };
        syncBadge();
        window.addEventListener('storage', function (event) {
            if (event.key === unreadKey) {
                const nextCount = Number.parseInt(event.newValue || '', 10);
                renderBadge(Number.isFinite(nextCount) ? nextCount : fallbackCount);
            }
        });
    })();
</script>
