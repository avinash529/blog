{{-- resources/views/components/alert.blade.php --}}

@if(session('success'))
<div class="mb-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 font-semibold text-emerald-800 shadow-sm" data-reveal>
   {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-4 rounded-2xl border border-red-500/20 bg-red-500/10 px-4 py-3 font-semibold text-red-800 shadow-sm" data-reveal>
   {{ session('error') }}
</div>
@endif
