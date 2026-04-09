@if (session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 shadow-sm flex items-start gap-3" role="status">
        <span class="text-lg leading-none">✓</span>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-900 shadow-sm flex items-start gap-3" role="alert">
        <span class="text-lg leading-none">!</span>
        <p class="text-sm font-medium">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-900 shadow-sm" role="alert">
        <p class="font-semibold text-sm">Corrigez les erreurs suivantes :</p>
        <ul class="mt-2 list-disc list-inside text-sm space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
