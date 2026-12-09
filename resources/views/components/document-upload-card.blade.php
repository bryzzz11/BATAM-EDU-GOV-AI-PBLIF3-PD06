@props([
    'doc',
    'fileBtnClass' => 'file:bg-[#166534] file:text-white hover:file:bg-green-800',
    'hoverBgClass' => 'hover:bg-green-50/20',
    'iconColorClass' => 'text-[#166534]',
])

<div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 bg-gray-50 {{ $hoverBgClass }} transition-all text-center relative group" data-doc-card="{{ $doc['name'] }}">
    <div class="max-w-md mx-auto space-y-3">
        <div class="w-12 h-12 rounded-2xl bg-white {{ $iconColorClass }} shadow-sm flex items-center justify-center mx-auto border border-gray-200 group-hover:scale-105 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center justify-center gap-2">
                <h4 class="text-sm font-bold text-gray-900">
                    {{ $doc['label'] }}
                    @if($doc['required'])<span class="text-red-500">*</span>@endif
                </h4>
                @if($doc['required'])
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200">Wajib</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-200 text-gray-700 border border-gray-300">Opsional</span>
                @endif
            </div>
            <p class="text-xs text-gray-500">{{ $doc['desc'] }}</p>
            <div class="flex flex-wrap items-center justify-center gap-2 pt-0.5 text-[11px] font-semibold text-gray-600">
                <span class="px-2 py-0.5 rounded-md bg-white border border-gray-200">Format: {{ $doc['format_label'] }}</span>
                <span class="px-2 py-0.5 rounded-md bg-white border border-gray-200">Maks. {{ $doc['max_mb'] }}MB</span>
            </div>
        </div>

        <input type="file"
               name="{{ $doc['name'] }}"
               id="{{ $doc['name'] }}"
               accept="{{ $doc['accept'] }}"
               @if($doc['required']) required @endif
               onchange="handleDocumentFileChange(this, 'preview_{{ $doc['name'] }}', '{{ $doc['mimes'] }}', {{ $doc['max_mb'] }}, '{{ $doc['academic_type'] ?? '' }}')"
               class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold {{ $fileBtnClass }} file:cursor-pointer cursor-pointer">

        <div id="preview_{{ $doc['name'] }}" class="hidden text-xs font-semibold text-green-700 bg-green-50 p-2 rounded-lg border border-green-200 text-center"></div>

        <!-- Tombol Aksi Dokumen: Lihat, Ganti, Hapus -->
        <div class="pt-1 flex flex-wrap items-center justify-center gap-2">
            <button type="button"
                    id="btn_view_{{ $doc['name'] }}"
                    disabled
                    onclick="openDocumentPreview(event, '{{ $doc['name'] }}', '{{ addslashes($doc['label']) }}')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100 transition-all opacity-50 cursor-not-allowed disabled:pointer-events-none">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>Lihat Dokumen</span>
            </button>

            <button type="button"
                    id="btn_replace_{{ $doc['name'] }}"
                    onclick="triggerDocumentReplace(event, '{{ $doc['name'] }}')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition-all cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Ganti Dokumen</span>
            </button>

            <button type="button"
                    id="btn_delete_{{ $doc['name'] }}"
                    disabled
                    onclick="removeDocumentFile(event, '{{ $doc['name'] }}', 'preview_{{ $doc['name'] }}')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition-all opacity-50 cursor-not-allowed disabled:pointer-events-none">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                <span>Hapus</span>
            </button>
        </div>
    </div>
</div>
