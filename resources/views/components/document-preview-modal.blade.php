<!-- Reusable Document Preview Modal -->
<div id="modal-document-preview" onclick="if(event.target === this) closeDocumentPreview()" class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-gray-200 max-w-5xl w-full max-h-[92vh] flex flex-col overflow-hidden shadow-2xl">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between gap-4 bg-white shrink-0">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 text-[#166534] border border-emerald-200">
                        Preview Dokumen
                    </span>
                    <span id="doc_preview_ext_badge" class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-gray-100 text-gray-700 border border-gray-200 uppercase"></span>
                </div>
                <h3 id="doc_preview_title" class="text-base sm:text-lg font-extrabold text-gray-900 truncate mt-1">Preview Dokumen</h3>
                <p id="doc_preview_meta" class="text-xs text-gray-500 truncate"></p>
            </div>

            <button type="button" onclick="closeDocumentPreview()" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 flex items-center justify-center transition-colors shrink-0" title="Tutup Preview">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Toolbar: Navigasi Halaman PDF & Kontrol Zoom -->
        <div id="doc_preview_toolbar" class="hidden px-6 py-2.5 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <!-- PDF Page Navigation -->
            <div id="doc_preview_pdf_nav" class="hidden flex items-center gap-2">
                <button type="button" id="pdf_prev_btn" onclick="changePdfPage(-1)" class="px-3 py-1.5 rounded-xl bg-white border border-gray-300 hover:bg-gray-100 text-xs font-bold text-gray-700 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                    &larr; Sebelumnya
                </button>
                <span class="px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-xs font-mono font-bold text-gray-800">
                    Hal <span id="pdf_page_num">1</span> / <span id="pdf_page_count">1</span>
                </span>
                <button type="button" id="pdf_next_btn" onclick="changePdfPage(1)" class="px-3 py-1.5 rounded-xl bg-white border border-gray-300 hover:bg-gray-100 text-xs font-bold text-gray-700 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                    Berikutnya &rarr;
                </button>
            </div>

            <!-- Zoom Controls -->
            <div id="doc_preview_zoom_controls" class="flex items-center gap-1.5 ml-auto">
                <button type="button" onclick="adjustPreviewZoom(-0.2)" class="w-8 h-8 rounded-xl bg-white border border-gray-300 hover:bg-gray-100 text-sm font-bold text-gray-700 flex items-center justify-center transition-colors" title="Perkecil">
                    &minus;
                </button>
                <span id="doc_preview_zoom_label" class="px-2.5 py-1 rounded-xl bg-white border border-gray-200 text-xs font-mono font-bold text-gray-800 min-w-[54px] text-center">
                    100%
                </span>
                <button type="button" onclick="adjustPreviewZoom(0.2)" class="w-8 h-8 rounded-xl bg-white border border-gray-300 hover:bg-gray-100 text-sm font-bold text-gray-700 flex items-center justify-center transition-colors" title="Perbesar">
                    +
                </button>
                <button type="button" onclick="resetPreviewZoom()" class="px-3 py-1.5 rounded-xl bg-white border border-gray-300 hover:bg-gray-100 text-xs font-bold text-gray-700 transition-colors">
                    Reset
                </button>
            </div>
        </div>

        <!-- Viewport -->
        <div id="doc_preview_viewport" class="flex-1 overflow-auto bg-neutral-900 p-4 sm:p-6 flex items-center justify-center min-h-[360px]">
            <!-- Loading State -->
            <div id="doc_preview_loading" class="hidden flex flex-col items-center gap-3 text-gray-300">
                <svg class="w-8 h-8 animate-spin text-emerald-400" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-xs font-semibold">Memuat pratinjau dokumen...</span>
            </div>

            <!-- Image Viewer (JPG / JPEG / PNG) -->
            <div id="doc_preview_image_wrap" class="hidden flex items-center justify-center">
                <img id="doc_preview_image" src="" alt="Preview Dokumen" class="max-h-[68vh] max-w-full w-auto object-contain rounded-xl shadow-2xl bg-black">
            </div>

            <!-- PDF.js Canvas Viewer -->
            <div id="doc_preview_pdf_wrap" class="hidden flex items-center justify-center">
                <canvas id="doc_preview_pdf_canvas" class="rounded-xl shadow-2xl bg-white"></canvas>
            </div>

            <!-- Fallback Native PDF Iframe Viewer -->
            <div id="doc_preview_iframe_wrap" class="hidden w-full h-[68vh]">
                <iframe id="doc_preview_pdf_iframe" src="" class="w-full h-full rounded-xl bg-white border-0" title="Preview Dokumen PDF"></iframe>
            </div>

            <!-- Unsupported Format Message -->
            <div id="doc_preview_unsupported" class="hidden max-w-md w-full bg-white rounded-2xl p-6 text-center space-y-3 shadow-xl">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h4 class="text-sm font-extrabold text-gray-900">Dokumen Tidak Dapat Dipreview</h4>
                <p id="doc_preview_unsupported_msg" class="text-xs text-gray-600 leading-relaxed">
                    Format berkas ini tidak didukung untuk preview langsung di browser. Silakan unggah berkas berformat JPG, JPEG, PNG, atau PDF.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3.5 border-t border-gray-200 bg-white flex flex-wrap items-center justify-between gap-3 shrink-0">
            <p class="text-[11px] text-gray-500">
                File yang sudah dipilih tetap tersimpan pada formulir setelah preview ditutup.
            </p>
            <button type="button" onclick="closeDocumentPreview()" class="px-5 py-2 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold transition-colors">
                Tutup Preview
            </button>
        </div>
    </div>
</div>
