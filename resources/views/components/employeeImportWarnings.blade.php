          @if (session('import_warnings'))
            <details open class="mb-6 overflow-hidden rounded-2xl border border-amber-200 bg-amber-50 text-sm text-amber-900">
              <summary class="cursor-pointer px-5 py-4 font-bold">{{ session('import_skipped_count', count(session('import_warnings'))) }} row(s) were not imported</summary>
              <div class="overflow-x-auto border-t border-amber-200 bg-white">
                <table class="w-full min-w-[680px] text-left">
                  <thead class="bg-amber-50 text-xs uppercase tracking-wider text-amber-800">
                    <tr>
                      <th class="px-4 py-3">Excel row</th>
                      <th class="px-4 py-3">Employee name</th>
                      <th class="px-4 py-3">Employee ID</th>
                      <th class="px-4 py-3">Reason not imported</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-amber-100 text-slate-700">
                    @foreach (session('import_warnings') as $warning)
                      @php
                        $isDetailedWarning = is_array($warning);
                        $rowNumber = $isDetailedWarning ? ($warning['row'] ?? '—') : '—';
                        $employeeName = $isDetailedWarning ? ($warning['name'] ?? '—') : '—';
                        $employeeId = $isDetailedWarning ? ($warning['employee_id'] ?? '—') : '—';
                        $reason = $isDetailedWarning ? ($warning['reason'] ?? 'Unknown error') : $warning;
                      @endphp
                      <tr class="align-top">
                        <td class="whitespace-nowrap px-4 py-3 font-bold text-amber-700">{{ $rowNumber }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $employeeName }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $employeeId }}</td>
                        <td class="px-4 py-3 text-rose-700">{{ $reason }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              @if (session('import_skipped_count', 0) > count(session('import_warnings')))
                <p class="border-t border-amber-200 px-5 py-3 font-semibold">Showing the first {{ count(session('import_warnings')) }} row errors.</p>
              @endif
            </details>
          @endif
