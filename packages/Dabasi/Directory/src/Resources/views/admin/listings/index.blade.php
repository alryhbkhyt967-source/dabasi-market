<x-admin::layouts>
    <x-slot:title>
        دليل الأنشطة - دباسي
    </x-slot>

    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-3 max-sm:flex-wrap">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">طلبات دليل الأنشطة</h1>
                <p class="mt-1 text-sm text-gray-500">مراجعة الأنشطة قبل ظهورها في دليل دباسي.</p>
            </div>
            <span class="rounded-lg bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-800">{{ $listings->total() }} نشاط</span>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif

        <form method="GET" class="grid grid-cols-1 gap-3 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 md:grid-cols-3">
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="ابحث بالاسم أو المدينة أو رقم النشاط" class="rounded-lg border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                <option value="">كل الحالات</option>
                @foreach (['pending' => 'قيد المراجعة', 'approved' => 'معتمد', 'rejected' => 'مرفوض', 'suspended' => 'موقوف'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-gray-900 px-4 py-2 font-semibold text-white">تطبيق البحث</button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <table class="w-full min-w-[900px] text-right text-sm">
                <thead class="bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="p-3">النشاط</th>
                        <th class="p-3">التصنيف</th>
                        <th class="p-3">الموقع</th>
                        <th class="p-3">صاحب النشاط</th>
                        <th class="p-3">الحالة</th>
                        <th class="p-3">الإجراء</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($listings as $listing)
                        <tr>
                            <td class="p-3">
                                <div class="font-semibold text-gray-800 dark:text-white">{{ $listing->name }}</div>
                                <div class="mt-1 max-w-xs text-xs text-gray-500">{{ $listing->description }}</div>
                            </td>
                            <td class="p-3">{{ $listing->category?->name ?? '—' }}</td>
                            <td class="p-3">{{ $listing->city }} · {{ $listing->country_code }}</td>
                            <td class="p-3">
                                <div>{{ trim(($listing->owner?->first_name ?? '').' '.($listing->owner?->last_name ?? '')) ?: '—' }}</div>
                                <div class="text-xs text-gray-500">{{ $listing->owner?->email }}</div>
                            </td>
                            <td class="p-3">
                                @php($statusLabels = ['pending' => 'قيد المراجعة', 'approved' => 'معتمد', 'rejected' => 'مرفوض', 'suspended' => 'موقوف'])
                                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-200">{{ $statusLabels[$listing->status] ?? $listing->status }}</span>
                                @if ($listing->moderation_note)
                                    <p class="mt-1 max-w-xs text-xs text-red-600">{{ $listing->moderation_note }}</p>
                                @endif
                            </td>
                            <td class="p-3">
                                <div class="flex flex-wrap gap-2">
                                    @if ($listing->status === 'pending')
                                        @foreach (['approve' => 'اعتماد', 'reject' => 'رفض'] as $decision => $label)
                                            <form method="POST" action="{{ route('admin.dabasi.listings.moderate', $listing->public_id) }}" class="flex flex-wrap gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="decision" value="{{ $decision }}">
                                                @if ($decision === 'reject')
                                                    <input name="moderation_note" required placeholder="سبب الرفض" class="w-28 rounded border px-2 py-1 text-xs dark:bg-gray-800">
                                                @endif
                                                <button class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $decision === 'approve' ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">{{ $label }}</button>
                                            </form>
                                        @endforeach
                                    @elseif ($listing->status === 'approved')
                                        <form method="POST" action="{{ route('admin.dabasi.listings.moderate', $listing->public_id) }}" class="flex flex-wrap gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="decision" value="suspend">
                                            <input name="moderation_note" required placeholder="سبب الإيقاف" class="w-28 rounded border px-2 py-1 text-xs dark:bg-gray-800">
                                            <button class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">إيقاف</button>
                                        </form>
                                    @elseif ($listing->status === 'suspended')
                                        <form method="POST" action="{{ route('admin.dabasi.listings.moderate', $listing->public_id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="decision" value="restore">
                                            <button class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">إعادة النشر</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">لا توجد إجراءات</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-gray-500">لا توجد أنشطة تطابق البحث حالياً.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $listings->links() }}</div>
    </div>
</x-admin::layouts>
