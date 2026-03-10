<x-filament-panels::page>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    </script>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-screen" x-data="pdfAnnotator({ 
            url: '{{ $this->record->pdf_url }}', 
            annotations: @js($this->existingAnnotations) 
        })" x-init="initPdf()" @annotation-saved.window="refreshAnnotations($wire.getExistingAnnotationsProperty())"
        @annotation-deleted.window="refreshAnnotations($wire.getExistingAnnotationsProperty())">

        <div class="lg:col-span-2 bg-gray-100 dark:bg-gray-900 overflow-y-auto p-4 rounded-xl border border-gray-300 dark:border-gray-700 relative"
            id="pdf-wrapper" style="height: 800px;">
            <div id="pdf-container" class="relative">
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-300 dark:border-gray-700 flex flex-col gap-4">

            <h2 class="text-xl font-bold">Extraction Tools</h2>

            <div x-show="hasSelection" x-transition
                class="p-4 bg-blue-50 dark:bg-blue-900 rounded-lg border border-blue-200">
                <p class="text-sm font-semibold mb-2">Selected Text:</p>
                <p class="text-xs italic mb-3 opacity-75" x-text="selectedTextPreview"></p>

                <div class="flex flex-col gap-2">
                    <button @click="saveHighlight(null)"
                        class="px-3 py-2 bg-yellow-400 text-black rounded text-sm font-bold hover:bg-yellow-500 transition">
                        Highlight Only
                    </button>

                    <div class="text-xs font-bold text-gray-500 mt-2 uppercase">Or Extract as Variable:</div>

                    <div class="grid grid-cols-1 gap-2 max-h-60 overflow-y-auto">
                        @foreach($variables as $var)
                            <button @click="saveHighlight({{ $var['id'] }})"
                                class="text-left px-3 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-primary-500 hover:text-white rounded text-sm transition">
                                {{ $var['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto">
                <h3 class="font-bold mb-2">Saved Extractions</h3>
                <template x-for="ann in annotations" :key="ann.id">
                    <div class="mb-2 p-3 rounded border text-sm relative group"
                        :class="ann.variable_name ? 'bg-red-50 dark:bg-red-900/20 border-red-200' : 'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200'">

                        <div class="flex justify-between items-start">
                            <span x-show="ann.variable_name" class="text-xs font-bold text-red-600 dark:text-red-400"
                                x-text="ann.variable_name"></span>
                            <span x-show="!ann.variable_name"
                                class="text-xs font-bold text-yellow-600 dark:text-yellow-400">Highlight</span>

                            <button @click="$wire.deleteAnnotation(ann.id)" class="text-red-500 hover:text-red-700">
                                <x-heroicon-o-trash class="w-4 h-4" />
                            </button>
                        </div>

                        <p class="mt-1 line-clamp-3 opacity-80" x-text="ann.text"></p>
                        <div class="mt-1 text-xs text-gray-400">Page <span x-text="ann.page"></span></div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('pdfAnnotator', ({ url, annotations }) => ({
                pdfDoc: null,
                scale: 1.5,
                annotations: annotations,
                hasSelection: false,
                selectedTextPreview: '',
                currentSelection: null, // { page, rects, text }

                async initPdf() {
                    const loadingTask = pdfjsLib.getDocument(url);
                    this.pdfDoc = await loadingTask.promise;
                    this.renderAllPages();
                },

                async refreshAnnotations(newAnnotations) {
                    // Refetch from Livewire promise if needed, or just set data
                    this.annotations = await newAnnotations;
                    // Clear and re-draw highlights
                    document.querySelectorAll('.custom-highlight').forEach(el => el.remove());
                    this.drawExistingAnnotations();
                },

                async renderAllPages() {
                    const container = document.getElementById('pdf-container');
                    for (let num = 1; num <= this.pdfDoc.numPages; num++) {
                        await this.renderPage(num, container);
                    }
                    this.drawExistingAnnotations();

                    // Listen for text selection
                    document.addEventListener('selectionchange', () => this.handleSelection());
                },

                async renderPage(num, container) {
                    const page = await this.pdfDoc.getPage(num);
                    const viewport = page.getViewport({ scale: this.scale });

                    // Create Page Wrapper
                    const pageDiv = document.createElement('div');
                    pageDiv.className = 'relative mb-4 shadow-md bg-white';
                    pageDiv.style.width = `${viewport.width}px`;
                    pageDiv.style.height = `${viewport.height}px`;
                    pageDiv.setAttribute('data-page-number', num);
                    container.appendChild(pageDiv);

                    // Canvas for PDF content
                    const canvas = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    pageDiv.appendChild(canvas);

                    // Render PDF
                    await page.render({ canvasContext: context, viewport: viewport }).promise;

                    // Text Layer (for selection)
                    const textContent = await page.getTextContent();
                    const textLayerDiv = document.createElement('div');
                    textLayerDiv.className = 'textLayer absolute inset-0 leading-none';
                    // PDF.js CSS requires these vars usually, but we inject basic style
                    textLayerDiv.style.width = `${viewport.width}px`;
                    textLayerDiv.style.height = `${viewport.height}px`;
                    pageDiv.appendChild(textLayerDiv);

                    // Render Text
                    pdfjsLib.renderTextLayer({
                        textContentSource: textContent,
                        container: textLayerDiv,
                        viewport: viewport,
                        textDivs: []
                    });
                },

                handleSelection() {
                    const selection = window.getSelection();
                    if (!selection.rangeCount || selection.isCollapsed) {
                        this.hasSelection = false;
                        return;
                    }

                    const range = selection.getRangeAt(0);
                    const text = selection.toString().trim();
                    if (!text) return;

                    // Find which page this belongs to
                    let container = range.commonAncestorContainer;
                    if (container.nodeType === 3) container = container.parentNode; // Text node -> Element

                    const pageDiv = container.closest('[data-page-number]');
                    if (!pageDiv) return; // Selected outside PDF

                    const pageNumber = parseInt(pageDiv.getAttribute('data-page-number'));
                    const pageRect = pageDiv.getBoundingClientRect();
                    const rects = Array.from(range.getClientRects()).map(r => ({
                        top: r.top - pageRect.top,
                        left: r.left - pageRect.left,
                        width: r.width,
                        height: r.height
                    }));

                    this.currentSelection = {
                        page: pageNumber,
                        rects: rects,
                        text: text
                    };

                    this.selectedTextPreview = text.substring(0, 100) + (text.length > 100 ? '...' : '');
                    this.hasSelection = true;
                },

                saveHighlight(variableId) {
                    if (!this.currentSelection) return;

                    // Send to Livewire
                    this.$wire.saveAnnotation(
                        this.currentSelection.page,
                        this.currentSelection.rects,
                        this.currentSelection.text,
                        variableId
                    );

                    // Clear selection UI
                    window.getSelection().removeAllRanges();
                    this.hasSelection = false;
                },

                drawExistingAnnotations() {
                    this.annotations.forEach(ann => {
                        const pageDiv = document.querySelector(`[data-page-number="${ann.page}"]`);
                        if (!pageDiv) return;

                        ann.rects.forEach(rect => {
                            const el = document.createElement('div');
                            el.className = 'custom-highlight absolute pointer-events-none mix-blend-multiply opacity-40';
                            el.style.backgroundColor = ann.color;
                            el.style.top = `${rect.top}px`;
                            el.style.left = `${rect.left}px`;
                            el.style.width = `${rect.width}px`;
                            el.style.height = `${rect.height}px`;
                            pageDiv.appendChild(el);
                        });
                    });
                }
            }));
        });
    </script>

    <style>
        .textLayer {
            opacity: 0.2;
            /* Make text invisible but selectable */
            mix-blend-mode: multiply;
        }

        .textLayer span {
            color: transparent;
            position: absolute;
            white-space: pre;
            cursor: text;
            transform-origin: 0% 0%;
        }

        /* Selection color */
        ::selection {
            background: rgba(0, 0, 255, 0.2);
        }
    </style>
</x-filament-panels::page>