<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Editor - {{ $study->title }}</title>
    <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js"></script>
    <style>
        :root {
            --sidebar-width: 320px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
        }

        #toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 50px;
            background: #2c3e50;
            color: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        #toolbar h1 {
            font-size: 1.3rem;
            font-weight: 500;
        }

        #toolbar-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.2s;
        }

        .btn:hover {
            background: #2980b9;
        }

        .btn-secondary {
            background: #95a5a6;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-danger {
            background: #e74c3c;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-debug {
            background: #9b59b6;
            padding: 4px 10px;
            font-size: 0.75rem;
        }

        .btn-debug:hover {
            background: #8e44ad;
        }

        #container {
            position: absolute;
            top: 50px;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            background: white;
        }

        #pdf-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f9f9f9;
        }

        #sidebar {
            width: var(--sidebar-width);
            border-left: 1px solid #ddd;
            background: white;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        #sidebar.collapsed {
            transform: translateX(100%);
        }

        #sidebar-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #annotation-list {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }

        .annotation-item {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 12px;
            background: #f8f9fa;
            transition: all 0.2s;
        }

        .annotation-item:hover {
            border-color: #3498db;
            background: #e3f2fd;
        }

        .annotation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .annotation-type {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
        }

        .annotation-page {
            background: #3498db;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .annotation-text {
            color: #555;
            margin: 6px 0;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .annotation-comment {
            background: white;
            padding: 8px;
            border-radius: 4px;
            margin-top: 6px;
            font-style: italic;
            color: #2c3e50;
            border-left: 3px solid #3498db;
        }

        .annotation-meta {
            font-size: 0.75rem;
            color: #7f8c8d;
            margin-top: 8px;
        }

        .delete-btn {
            color: #e74c3c;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.2s;
        }

        .delete-btn:hover {
            background: #fadbd8;
        }

        #new-annotation {
            padding: 15px;
            border-top: 1px solid #eee;
        }

        #annotation-form {
            display: none;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
            font-size: 0.95rem;
        }

        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .canvas-container {
            margin: 0 auto 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background: white;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
            --scale-factor: 1.5 !important;
        }

        canvas {
            display: block;
            margin: 0 auto;
            max-width: 100%;
        }

        /* Text Layer */
        .textLayer {
            position: absolute;
            left: 0;
            top: 0;
            right: 0;
            bottom: 0;
            opacity: 1 !important;
            color: transparent !important;
            pointer-events: auto !important;
            z-index: 10;
        }

        .textLayer>span {
            color: transparent !important;
            position: absolute !important;
            white-space: pre !important;
            cursor: text !important;
        }

        /* Highlight overlay - CRITICAL: pointer-events: none to allow text selection */
        .highlight-overlay {
            position: absolute;
            left: 0;
            top: 0;
            z-index: 15;
            pointer-events: none !important;
            /* LETS TEXT SELECTION PASS THROUGH */
        }

        .highlight-box {
            position: absolute;
            pointer-events: none !important;
            /* CRITICAL: Don't block text selection */
            mix-blend-mode: multiply;
            opacity: 0.6;
            border-radius: 2px;
            transition: opacity 0.2s;
        }

        /* Visual feedback on hover (applied via JS) */
        .highlight-box.hover-active {
            opacity: 0.85 !important;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
        }

        .comment-marker {
            position: absolute;
            width: 16px;
            height: 16px;
            background: #3498db;
            border-radius: 50%;
            pointer-events: auto !important;
            /* Markers can be clicked */
            cursor: pointer !important;
            z-index: 25;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s;
        }

        .comment-marker:hover {
            transform: scale(1.2);
        }

        /* Annotation Hover Tooltip */
        #annotation-tooltip {
            display: none;
            position: fixed;
            background: white;
            border: 2px solid #3498db;
            border-radius: 8px;
            padding: 12px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            max-width: 400px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 0.95rem;
            line-height: 1.6;
            pointer-events: none;
            animation: fadeInTooltip 0.2s ease-out;
        }

        #annotation-tooltip::before {
            content: '';
            position: absolute;
            bottom: 100%;
            left: 16px;
            border-width: 10px;
            border-style: solid;
            border-color: transparent transparent #3498db transparent;
        }

        #tooltip-selected-text {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 6px;
            font-size: 1rem;
            line-height: 1.4;
        }

        #tooltip-comment {
            color: #2c3e50;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 6px;
            font-style: italic;
            margin: 8px 0;
            border-left: 3px solid #3498db;
        }

        #tooltip-meta {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #eee;
            font-size: 0.85rem;
            color: #7f8c8d;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        @keyframes fadeInTooltip {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #selection-tooltip {
            position: fixed;
            background: #3498db;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            display: none;
            z-index: 2000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            font-weight: 500;
            pointer-events: none;
        }

        #selection-tooltip.show {
            display: block;
            animation: fadeIn 0.2s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loading {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3000;
            flex-direction: column;
            gap: 15px;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .error {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #e74c3c;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 4000;
            animation: slideIn 0.3s;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Debug panel */
        #debug-panel {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: rgba(0, 0, 0, 0.85);
            color: white;
            padding: 15px;
            border-radius: 8px;
            z-index: 5000;
            font-size: 0.85rem;
            max-width: 400px;
        }

        #debug-panel h3 {
            margin: 0 0 10px 0;
            font-size: 1rem;
            color: #3498db;
        }

        #debug-panel button {
            margin: 5px 5px 5px 0;
            padding: 4px 10px;
            font-size: 0.75rem;
            background: #3498db;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        #debug-panel button:hover {
            background: #2980b9;
        }

        #debug-log {
            margin-top: 10px;
            max-height: 200px;
            overflow-y: auto;
            font-family: monospace;
            font-size: 0.75rem;
            background: rgba(0, 0, 0, 0.3);
            padding: 8px;
            border-radius: 4px;
        }

        .debug-entry {
            margin: 4px 0;
            padding: 4px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body>
    <!-- Add this right after the opening body tag -->
    <div
        style="position: fixed; top: 60px; right: 20px; background: #fff; padding: 15px; border: 2px solid #3498db; border-radius: 8px; z-index: 9999; font-size: 12px;">
        <strong>📄 Study Info:</strong><br>
        ID: {{ $study->id }}<br>
        Title: {{ $study->title }}<br>
        PDF Path: {{ $study->pdf }}<br>
        PDF URL: {{ $study->pdf_url }}<br>
        <small style="color: #7f8c8d;">(Remove this in production)</small>
    </div>
    <div id="toolbar">
        <h1>📄 {{ $study->title }}</h1>
        <div id="toolbar-buttons">
            <button id="sidebar-toggle" class="btn">◀ Annotations</button>
            <a href="{{ url()->previous() }}" class="btn">← Back</a>
        </div>
    </div>

    <div id="container">
        <div id="pdf-container">
            <div id="pdf-viewer"></div>
        </div>

        <div id="sidebar">
            <div id="sidebar-header">
                <span>Annotations (Page <span id="current-page">1</span>)</span>
                <button id="add-annotation-btn" class="btn btn-sm">+ Add Note</button>
            </div>
            <div id="annotation-list"></div>

            <div id="new-annotation">
                <div id="annotation-form">
                    <div class="form-group">
                        <label>Type</label>
                        <select id="annotation-type">
                            <option value="highlight">Highlight</option>
                            <option value="comment">Comment</option>
                            <option value="underline">Underline</option>
                            <option value="squiggly">Squiggly</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <select id="annotation-color">
                            <option value="#FFFF00">Yellow (Highlight)</option>
                            <option value="#FFA500">Orange</option>
                            <option value="#FF0000">Red</option>
                            <option value="#00FF00">Green</option>
                            <option value="#0000FF">Blue</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Comment</label>
                        <textarea id="annotation-comment" placeholder="Add note about this selection..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button id="save-annotation" class="btn">Save Annotation</button>
                        <button id="cancel-annotation" class="btn btn-secondary">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="selection-tooltip">✏️ Annotate selection</div>

    <div id="loading" class="loading">
        <div class="spinner"></div>
        <div>Loading PDF...</div>
    </div>

    <!-- Annotation Hover Tooltip -->
    <div id="annotation-tooltip">
        <div id="tooltip-selected-text"></div>
        <div id="tooltip-comment"></div>
        <div id="tooltip-meta">
            <span id="tooltip-user"></span>
            <span id="tooltip-time"></span>
        </div>
    </div>

    <!-- Debug Panel -->
    <div id="debug-panel">
        <h3>🔍 Debug Tools</h3>
        <button onclick="window.testPDFLoad()">Test PDF Load</button>
        <button onclick="window.testOverlay()">Test Overlay Exists</button>
        <button onclick="window.testHighlight()">Add Test Highlight</button>
        <button onclick="window.testCoordinates()">Log Coordinates</button>
        <button onclick="window.clearDebugLog()">Clear Log</button>
        <div id="debug-log"></div>
    </div>

    <script>
        // App state
        const state = {
            studyId: {{ $study->id }},
            pdfUrl: '{{ $study->pdf_url }}',
            apiUrl: `/api/studies/{{ $study->id }}/annotations`,
            currentPage: 1,
            totalPages: 0,
            selectedText: null,
            selectionRect: null,
            selectionRange: null,
            csrfToken: '{{ csrf_token() }}',
            pdfDoc: null,
            scale: 1.5,
            currentCanvas: null,
            currentContext: null,
            viewport: null,
            annotations: [],
            textItems: [],
            overlay: null,
            highlights: [], // Store highlight data for coordinate detection
            commentMarkers: []
        };

        // Debug logging
        function debugLog(message, data = null) {
            const log = document.getElementById('debug-log');
            const entry = document.createElement('div');
            entry.className = 'debug-entry';
            const timestamp = new Date().toLocaleTimeString();
            entry.innerHTML = `[${timestamp}] ${message}`;
            if (data) {
                entry.innerHTML += `<br><small>${JSON.stringify(data)}</small>`;
            }
            log.appendChild(entry);
            log.scrollTop = log.scrollHeight;
            console.log(message, data);
        }

        // Initialize PDF
        async function initPDF() {
            try {
                debugLog('🚀 Initializing PDF...', { url: state.pdfUrl });
                const loadingTask = pdfjsLib.getDocument(state.pdfUrl);
                state.pdfDoc = await loadingTask.promise;
                state.totalPages = state.pdfDoc.numPages;
                debugLog('✅ PDF loaded', { pages: state.totalPages });

                document.getElementById('loading').style.display = 'none';
                renderPage(state.currentPage);
                loadAnnotations();
            } catch (error) {
                debugLog('❌ PDF load error:', error);
                showError('Failed to load PDF. Check console for details.');
                document.getElementById('loading').style.display = 'none';
            }
        }

        // Render a page
        async function renderPage(pageNum) {
            if (!state.pdfDoc) {
                debugLog('⚠️ No PDF document loaded');
                return;
            }

            try {
                debugLog(`📄 Rendering page ${pageNum}...`);
                const page = await state.pdfDoc.getPage(pageNum);
                const viewport = page.getViewport({ scale: state.scale });
                state.viewport = viewport;
                debugLog('📐 Viewport created', { width: viewport.width, height: viewport.height });

                // Create canvas
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                state.currentCanvas = canvas;
                state.currentContext = context;

                // Create div container
                const container = document.createElement('div');
                container.className = 'canvas-container';
                container.style.width = `${viewport.width}px`;
                container.style.height = `${viewport.height}px`;
                container.appendChild(canvas);

                // Clear previous content
                const viewer = document.getElementById('pdf-viewer');
                viewer.innerHTML = '';
                viewer.appendChild(container);

                // Render PDF page
                await page.render({
                    canvasContext: context,
                    viewport: viewport
                }).promise;
                debugLog('🖼️ Canvas rendered');

                // Get text content
                const textContent = await page.getTextContent();
                state.textItems = textContent.items;
                debugLog('📝 Text content loaded', { items: textContent.items.length });

                // Create text layer
                const textLayer = document.createElement('div');
                textLayer.className = 'textLayer';
                textLayer.style.width = `${viewport.width}px`;
                textLayer.style.height = `${viewport.height}px`;
                container.appendChild(textLayer);

                // Render text layer
                const textLayerRenderTask = pdfjsLib.renderTextLayer({
                    textContentSource: textContent,
                    container: textLayer,
                    viewport: viewport,
                    textDivs: []
                });

                await textLayerRenderTask.promise;
                debugLog('🔤 Text layer rendered');

                state.currentPage = pageNum;
                document.getElementById('current-page').textContent = pageNum;

                // Scroll to top
                document.getElementById('pdf-container').scrollTop = 0;

                // Create overlay AFTER text layer
                const overlay = document.createElement('div');
                overlay.className = 'highlight-overlay';
                overlay.style.width = `${viewport.width}px`;
                overlay.style.height = `${viewport.height}px`;
                container.appendChild(overlay);
                state.overlay = overlay;
                debugLog('✨ Overlay created and appended');

                // Draw existing annotations
                setTimeout(() => {
                    drawAnnotationsForPage(pageNum);
                }, 100);

            } catch (error) {
                debugLog('❌ Render error:', error);
                showError('Failed to render page');
            }
        }

        // Draw annotations on the page
        function drawAnnotationsForPage(pageNum) {
            const pageAnnotations = state.annotations.filter(a => a.page_number === pageNum);
            debugLog(`🎨 Drawing ${pageAnnotations.length} annotations for page ${pageNum}`);

            // Clear existing overlays
            if (state.overlay) {
                state.overlay.innerHTML = '';
                debugLog('🗑️ Cleared existing overlays');
            } else {
                debugLog('⚠️ No overlay found!');
            }

            // Reset highlight tracking
            state.highlights = [];
            state.commentMarkers = [];

            pageAnnotations.forEach(annotation => {
                if (annotation.coordinates && annotation.type === 'highlight') {
                    drawHighlight(annotation);
                } else if (annotation.type === 'comment') {
                    drawCommentMarker(annotation);
                }
            });

            // Enable hover detection after drawing
            enableHighlightHoverDetection();
        }

        // Draw a highlight box (pointer-events: none to allow text selection)
        function drawHighlight(annotation) {
            if (!state.overlay || !annotation.coordinates) {
                debugLog('⚠️ Cannot draw highlight - missing overlay or coordinates');
                return;
            }

            const coords = annotation.coordinates;
            const color = annotation.color || '#FFFF00';

            debugLog('🟡 Drawing highlight', coords);

            const highlight = document.createElement('div');
            highlight.className = 'highlight-box';
            highlight.style.backgroundColor = color;
            highlight.style.left = `${coords.x}px`;
            highlight.style.top = `${coords.y}px`;
            highlight.style.width = `${coords.width}px`;
            highlight.style.height = `${coords.height}px`;

            // Store annotation data
            highlight.dataset.annotationId = annotation.id;
            highlight.dataset.comment = annotation.comment || '';
            highlight.dataset.selectedText = annotation.selected_text || '';
            highlight.dataset.userName = annotation.user?.name || 'User';
            highlight.dataset.createdAt = annotation.created_at || '';

            // Store in state for coordinate detection
            state.highlights.push({
                element: highlight,
                coords: coords,
                annotation: annotation
            });

            state.overlay.appendChild(highlight);
            debugLog('✅ Highlight added to DOM');
        }

        // Draw a comment marker
        function drawCommentMarker(annotation) {
            if (!state.overlay || !annotation.coordinates) {
                debugLog('⚠️ Cannot draw comment marker - missing overlay or coordinates');
                return;
            }

            const coords = annotation.coordinates;
            debugLog('💬 Drawing comment marker', coords);

            const marker = document.createElement('div');
            marker.className = 'comment-marker';
            marker.style.left = `${(coords.x + coords.width / 2) - 8}px`;
            marker.style.top = `${coords.y - 8}px`;

            state.overlay.appendChild(marker);
            debugLog('✅ Comment marker added to DOM');
        }

        // Enable hover detection for highlights (without blocking text selection)
        function enableHighlightHoverDetection() {
            if (!state.overlay) return;

            let currentHighlight = null;
            let tooltipTimer = null;

            // Get container (parent of overlay)
            const container = state.overlay.parentElement;
            if (!container) return;

            // Mouse move handler
            const handleMouseMove = (e) => {
                // Get mouse position relative to container
                const rect = container.getBoundingClientRect();
                const mouseX = e.clientX - rect.left;
                const mouseY = e.clientY - rect.top;

                // Check if mouse is over any highlight
                let hoveredHighlight = null;

                for (const highlightData of state.highlights) {
                    const coords = highlightData.coords;
                    if (mouseX >= coords.x &&
                        mouseX <= coords.x + coords.width &&
                        mouseY >= coords.y &&
                        mouseY <= coords.y + coords.height) {
                        hoveredHighlight = highlightData;
                        break;
                    }
                }

                // If hovering over a different highlight
                if (hoveredHighlight !== currentHighlight) {
                    // Clear previous tooltip timer
                    if (tooltipTimer) {
                        clearTimeout(tooltipTimer);
                        tooltipTimer = null;
                    }

                    // Hide tooltip if leaving a highlight
                    if (currentHighlight) {
                        currentHighlight.element.classList.remove('hover-active');
                        document.getElementById('annotation-tooltip').style.display = 'none';
                    }

                    // Show tooltip for new highlight (with slight delay)
                    if (hoveredHighlight) {
                        currentHighlight = hoveredHighlight;
                        currentHighlight.element.classList.add('hover-active');

                        tooltipTimer = setTimeout(() => {
                            showHighlightTooltip(currentHighlight.annotation, e);
                        }, 200); // 200ms delay to avoid flickering
                    } else {
                        currentHighlight = null;
                    }
                }
            };

            // Mouse leave handler
            const handleMouseLeave = () => {
                if (tooltipTimer) {
                    clearTimeout(tooltipTimer);
                    tooltipTimer = null;
                }
                if (currentHighlight) {
                    currentHighlight.element.classList.remove('hover-active');
                    currentHighlight = null;
                }
                document.getElementById('annotation-tooltip').style.display = 'none';
            };

            // Add event listeners
            container.addEventListener('mousemove', handleMouseMove);
            container.addEventListener('mouseleave', handleMouseLeave);
        }

        // Show tooltip for a highlight
        function showHighlightTooltip(annotation, mouseEvent) {
            const tooltip = document.getElementById('annotation-tooltip');
            const selectedTextEl = document.getElementById('tooltip-selected-text');
            const commentEl = document.getElementById('tooltip-comment');
            const userEl = document.getElementById('tooltip-user');
            const timeEl = document.getElementById('tooltip-time');

            // Set content
            if (annotation.selected_text) {
                selectedTextEl.textContent = `"${annotation.selected_text}"`;
                selectedTextEl.style.display = 'block';
            } else {
                selectedTextEl.style.display = 'none';
            }

            if (annotation.comment) {
                commentEl.textContent = annotation.comment;
                commentEl.style.display = 'block';
            } else {
                commentEl.style.display = 'none';
            }

            userEl.textContent = annotation.user?.name || 'User';
            timeEl.textContent = formatDate(annotation.created_at);

            // Position tooltip near mouse
            const container = state.overlay.parentElement;
            const containerRect = container.getBoundingClientRect();

            let left = mouseEvent.clientX;
            let top = mouseEvent.clientY - 100; // Above mouse

            // Keep in viewport
            const tooltipRect = tooltip.getBoundingClientRect();
            if (left + tooltipRect.width > window.innerWidth - 20) {
                left = window.innerWidth - tooltipRect.width - 20;
            }
            if (top < containerRect.top + 20) {
                top = mouseEvent.clientY + 20; // Below mouse if top is offscreen
            }
            if (top + tooltipRect.height > window.innerHeight - 20) {
                top = window.innerHeight - tooltipRect.height - 20;
            }

            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;
            tooltip.style.display = 'block';
        }

        // Text selection handler
        document.getElementById('pdf-viewer').addEventListener('mouseup', (e) => {
            const selection = window.getSelection();
            const selectedText = selection.toString().trim();

            if (selectedText.length > 2) {
                state.selectedText = selectedText;
                state.selectionRange = selection.getRangeAt(0);

                const rect = state.selectionRange.getBoundingClientRect();
                debugLog('🖱️ Text selected', { text: selectedText.substring(0, 30) + '...', rect });

                // Show tooltip near selection
                const tooltip = document.getElementById('selection-tooltip');
                tooltip.style.left = `${rect.left + window.scrollX - 50}px`;
                tooltip.style.top = `${rect.bottom + window.scrollY + 10}px`;
                tooltip.classList.add('show');

                // Calculate selection rect relative to viewport
                const containerRect = document.querySelector('.canvas-container').getBoundingClientRect();
                state.selectionRect = {
                    x: rect.left - containerRect.left,
                    y: rect.top - containerRect.top,
                    width: rect.width,
                    height: rect.height
                };
                debugLog('📏 Selection coordinates calculated', state.selectionRect);

                // Auto-show annotation form
                setTimeout(() => {
                    if (state.selectedText) {
                        showAnnotationForm();
                    }
                }, 300);
            } else {
                hideTooltip();
            }
        });

        function hideTooltip() {
            document.getElementById('selection-tooltip').classList.remove('show');
            state.selectedText = null;
            state.selectionRect = null;
            state.selectionRange = null;
        }

        // UI Functions
        function showAnnotationForm() {
            document.getElementById('annotation-form').style.display = 'block';
            document.getElementById('add-annotation-btn').style.display = 'none';

            if (state.selectedText) {
                document.getElementById('annotation-comment').placeholder =
                    `Comment on: "${state.selectedText.substring(0, 30)}..."`;
            }
        }

        document.getElementById('add-annotation-btn').addEventListener('click', () => {
            state.selectedText = null;
            state.selectionRect = null;
            state.selectionRange = null;
            showAnnotationForm();
        });

        document.getElementById('cancel-annotation').addEventListener('click', () => {
            document.getElementById('annotation-form').style.display = 'none';
            document.getElementById('add-annotation-btn').style.display = 'block';
            document.getElementById('annotation-comment').value = '';
            hideTooltip();
        });

        document.getElementById('sidebar-toggle').addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            const btn = document.getElementById('sidebar-toggle');

            if (sidebar.classList.contains('collapsed')) {
                sidebar.classList.remove('collapsed');
                btn.innerHTML = '◀ Annotations';
            } else {
                sidebar.classList.add('collapsed');
                btn.innerHTML = 'Annotations ▶';
            }
        });

        // Annotation Functions
        function loadAnnotations() {
            debugLog('📥 Loading annotations...');
            fetch(state.apiUrl, {
                headers: { 'X-CSRF-TOKEN': state.csrfToken }
            })
                .then(res => {
                    debugLog('📡 Annotations API response', { status: res.status });
                    return res.json();
                })
                .then(annotations => {
                    state.annotations = annotations;
                    debugLog('✅ Annotations loaded', { count: annotations.length });
                    updateAnnotationList();
                    drawAnnotationsForPage(state.currentPage);
                })
                .catch(err => {
                    debugLog('❌ Load annotations error:', err);
                    showError('Failed to load annotations');
                });
        }

        function updateAnnotationList() {
            const list = document.getElementById('annotation-list');
            const currentPageAnnotations = state.annotations.filter(a => a.page_number === state.currentPage);

            if (currentPageAnnotations.length === 0) {
                list.innerHTML = '<div style="padding:20px;color:#7f8c8d;text-align:center">No annotations on this page</div>';
                return;
            }

            list.innerHTML = currentPageAnnotations.map(a => {
                let content = '';
                if (a.selected_text) {
                    content += `<div class="annotation-text"><em>"${escapeHtml(a.selected_text)}"</em></div>`;
                }
                if (a.comment) {
                    content += `<div class="annotation-comment">${escapeHtml(a.comment)}</div>`;
                }

                return `
                    <div class="annotation-item" data-id="${a.id}">
                        <div class="annotation-header">
                            <span class="annotation-type">
                                ${a.type.charAt(0).toUpperCase() + a.type.slice(1)}
                            </span>
                            <div style="display:flex;align-items:center;gap:10px">
                                <span class="annotation-page">Page ${a.page_number}</span>
                                <button class="delete-btn" data-id="${a.id}" title="Delete">×</button>
                            </div>
                        </div>
                        ${content}
                        <div class="annotation-meta">
                            ${a.user?.name || 'User'} • ${formatDate(a.created_at)}
                        </div>
                    </div>
                `;
            }).join('');

            // Add delete handlers
            list.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (confirm('Delete this annotation?')) {
                        deleteAnnotation(btn.dataset.id);
                    }
                });
            });
        }

        function saveAnnotation() {
            const type = document.getElementById('annotation-type').value;
            const color = document.getElementById('annotation-color').value;
            const comment = document.getElementById('annotation-comment').value.trim();

            const data = {
                page_number: state.currentPage,
                type: type,
                color: color,
                selected_text: state.selectedText || null,
                comment: comment || null
            };

            // Add coordinates if available
            if (state.selectionRect) {
                data.coordinates = state.selectionRect;
            }

            debugLog('💾 Saving annotation...', data);

            fetch(state.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': state.csrfToken
                },
                body: JSON.stringify(data)
            })
                .then(res => {
                    if (!res.ok) throw new Error('Save failed');
                    return res.json();
                })
                .then(newAnnotation => {
                    debugLog('✅ Annotation saved', newAnnotation);
                    // Add to state
                    state.annotations.push(newAnnotation);

                    // Reset UI
                    document.getElementById('annotation-form').style.display = 'none';
                    document.getElementById('add-annotation-btn').style.display = 'block';
                    document.getElementById('annotation-comment').value = '';
                    hideTooltip();

                    // Update UI
                    updateAnnotationList();
                    drawAnnotationsForPage(state.currentPage);
                })
                .catch(err => {
                    debugLog('❌ Save error:', err);
                    showError('Failed to save annotation');
                });
        }

        function deleteAnnotation(id) {
            debugLog('🗑️ Deleting annotation...', { id });
            fetch(`${state.apiUrl}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': state.csrfToken }
            })
                .then(res => {
                    if (!res.ok) throw new Error('Delete failed');

                    // Remove from state
                    state.annotations = state.annotations.filter(a => a.id != id);

                    // Update UI
                    updateAnnotationList();
                    drawAnnotationsForPage(state.currentPage);
                    debugLog('✅ Annotation deleted');
                })
                .catch(err => {
                    debugLog('❌ Delete error:', err);
                    showError('Failed to delete annotation');
                });
        }

        // Helper functions
        function escapeHtml(unsafe) {
            if (!unsafe) return '';
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleString();
        }

        function showError(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error';
            errorDiv.textContent = message;
            document.body.appendChild(errorDiv);

            setTimeout(() => {
                errorDiv.remove();
            }, 3000);
        }

        // Event Listeners
        document.getElementById('save-annotation').addEventListener('click', saveAnnotation);

        // Document click to hide tooltip
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#selection-tooltip') &&
                !e.target.closest('.annotation-item') &&
                !e.target.closest('#annotation-form')) {
                hideTooltip();
            }
        });

        // Initialize
        window.addEventListener('DOMContentLoaded', initPDF);

        // ========== DEBUG FUNCTIONS ==========

        window.testPDFLoad = function () {
            debugLog('🔍 Testing PDF load...');
            if (state.pdfDoc) {
                debugLog('✅ PDF is loaded', { pages: state.pdfDoc.numPages });
                alert('PDF is loaded successfully! Pages: ' + state.pdfDoc.numPages);
            } else {
                debugLog('❌ PDF is NOT loaded');
                alert('PDF is NOT loaded!');
            }
        };

        window.testOverlay = function () {
            debugLog('🔍 Testing overlay...');
            if (state.overlay) {
                debugLog('✅ Overlay exists', {
                    width: state.overlay.style.width,
                    height: state.overlay.style.height,
                    children: state.overlay.children.length
                });
                alert('Overlay exists! Children: ' + state.overlay.children.length);
            } else {
                debugLog('❌ Overlay does NOT exist');
                alert('Overlay does NOT exist!');
            }
        };

        window.testHighlight = function () {
            debugLog('🔍 Adding TEST highlight...');
            if (!state.overlay) {
                debugLog('❌ No overlay found!');
                alert('No overlay found!');
                return;
            }

            const testHighlight = document.createElement('div');
            testHighlight.className = 'highlight-box';
            testHighlight.style.backgroundColor = '#FF0000';
            testHighlight.style.left = '100px';
            testHighlight.style.top = '100px';
            testHighlight.style.width = '200px';
            testHighlight.style.height = '30px';
            testHighlight.style.border = '3px solid green';
            testHighlight.style.opacity = '0.8';
            testHighlight.style.zIndex = '30';
            testHighlight.textContent = 'TEST HIGHLIGHT';
            testHighlight.style.color = 'white';
            testHighlight.style.textAlign = 'center';
            testHighlight.style.lineHeight = '30px';
            testHighlight.style.fontWeight = 'bold';
            testHighlight.style.pointerEvents = 'none'; // Must be none for text selection

            state.overlay.appendChild(testHighlight);
            debugLog('✅ Test highlight added!', {
                position: '100px, 100px',
                size: '200x30px',
                color: '#FF0000'
            });
            alert('Test highlight added! Try selecting text THROUGH it.');
        };

        window.testCoordinates = function () {
            debugLog('🔍 Current state coordinates:', {
                selectionRect: state.selectionRect,
                currentPage: state.currentPage,
                overlay: state.overlay ? 'exists' : 'null',
                annotations: state.annotations.length,
                highlights: state.highlights.length
            });

            const info = `
                Current Page: ${state.currentPage}
                Selection Rect: ${state.selectionRect ? JSON.stringify(state.selectionRect) : 'null'}
                Overlay: ${state.overlay ? 'EXISTS' : 'MISSING'}
                Total Annotations: ${state.annotations.length}
                Highlights Tracked: ${state.highlights.length}
            `;

            alert(info);
        };

        window.clearDebugLog = function () {
            document.getElementById('debug-log').innerHTML = '';
            debugLog('🧹 Debug log cleared');
        };
    </script>
</body>

</html>