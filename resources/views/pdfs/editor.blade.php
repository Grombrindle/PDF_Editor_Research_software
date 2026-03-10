<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Editor - {{ $pdf->title }}</title>

    <!-- ✅ EXACT COPY: Official PDF.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/web/pdf_viewer.css">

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

        /* ✅ EXACT TEXT LAYER FROM REFERENCE */
        .textLayer {
            opacity: 1;
            mix-blend-mode: multiply;
        }

        .textLayer ::selection {
            background: rgba(52, 152, 219, 0.3);
        }

        .canvas-container {
            margin: 0 auto 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background: white;
            position: relative;
            overflow: hidden;
        }

        canvas {
            display: block;
            width: 100%;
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

        #container {
            position: absolute;
            top: 50px;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            background: #525659;
        }

        #pdf-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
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
            flex-direction: column;
            gap: 10px;
        }

        .sidebar-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        #page-filter {
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 0.85rem;
            width: 100px;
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
            cursor: pointer;
        }

        .annotation-item:hover {
            border-color: #3498db;
            background: #e3f2fd;
        }

        .annotation-item.active {
            border-color: #2ecc71;
            background: #d4edda;
            box-shadow: 0 0 10px rgba(46, 204, 113, 0.3);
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

        .highlight-overlay {
            position: absolute;
            left: 0;
            top: 0;
            z-index: 15;
            pointer-events: none !important;
        }

        .highlight-box {
            position: absolute;
            pointer-events: auto !important;
            mix-blend-mode: multiply;
            opacity: 0.6;
            border-radius: 2px;
            transition: opacity 0.2s;
            cursor: pointer;
        }

        .highlight-box.active {
            opacity: 0.9 !important;
            box-shadow: 0 0 12px rgba(46, 204, 113, 0.6);
            border: 2px solid #2ecc71;
        }

        .highlight-box.hover {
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
            cursor: pointer !important;
            z-index: 25;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s;
        }

        .comment-marker.active {
            transform: scale(1.5);
            background: #2ecc71;
            box-shadow: 0 0 10px rgba(46, 204, 113, 0.7);
        }

        .comment-marker:hover {
            transform: scale(1.2);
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
    </style>
</head>

<body>
    <div id="toolbar">
        <h1>📄 {{ $pdf->title }}
            <small style="color: #bdc3c7; margin-left: 10px;">
                ({{ $pdf->study->title }})
            </small>
        </h1>
        <div id="toolbar-buttons">
            <button id="sidebar-toggle" class="btn">◀ Annotations</button>
            <a href="{{ url()->previous() }}" class="btn">← Back to Study</a>
        </div>
    </div>
    <div id="container">
        <div id="pdf-container">
            <div id="pdf-viewer"></div>
        </div>
        <div id="sidebar">
            <div id="sidebar-header">
                <div class="sidebar-controls">
                    <span>Annotations</span>
                    <button id="add-annotation-btn" class="btn btn-sm">+ Add Note</button>
                </div>
                <!-- ✅ NEW: Page Filter Dropdown -->
                <div style="display:flex; align-items:center; gap:10px; font-size:0.9rem; color:#555;">
                    <label for="page-filter">Show Page:</label>
                    <select id="page-filter">
                        <option value="all">All Pages</option>
                        <!-- Options populated by JS -->
                    </select>
                </div>
            </div>
            <div id="annotation-list"></div>
            <div id="new-annotation">
                <div id="annotation-form">
                    <div class="form-group">
                        <label>Type</label>
                        <select id="annotation-type">
                            <option value="highlight">Highlight</option>
                            <option value="comment">Comment</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <select id="annotation-color">
                            <option value="#FFFF00">Yellow</option>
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
    <div id="annotation-tooltip">
        <div id="tooltip-selected-text"></div>
        <div id="tooltip-comment"></div>
        <div id="tooltip-meta">
            <span id="tooltip-user"></span>
            <span id="tooltip-time"></span>
        </div>
    </div>
    <div id="loading" class="loading">
        <div class="spinner"></div>
        <div>Loading PDF...</div>
    </div>
    <script>
        const state = {
            pdfId: {{ $pdf->id }},
            studyId: {{ $pdf->study_id }},
            pdfUrl: '{{ $pdf->pdf_url }}',
            apiUrl: `/api/pdfs/{{ $pdf->id }}/annotations`,
            currentPage: 1,
            totalPages: 0,
            selectedText: null,
            selectionRect: null,
            csrfToken: '{{ csrf_token() }}',
            pdfDoc: null,
            scale: 1.5,
            overlay: null,
            annotations: [],
            activeAnnotationId: null,
            filterPage: 'all' // ✅ NEW: Track sidebar filter
        };

        // ✅ EXACT COPY: PDF Initialization from reference file
        async function initPDF() {
            try {
                const loadingTask = pdfjsLib.getDocument({
                    url: state.pdfUrl,
                    cMapUrl: 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/cmaps/',
                    cMapPacked: true,
                });
                state.pdfDoc = await loadingTask.promise;
                state.totalPages = state.pdfDoc.numPages;
                document.getElementById('loading').style.display = 'none';

                // ✅ FIX: Render ALL pages at once so user can scroll
                await renderAllPages();

                loadAnnotations();
            } catch (error) {
                console.error('Error loading PDF:', error);
                showError('Failed to load PDF');
                document.getElementById('loading').style.display = 'none';
            }
        }

        // ✅ NEW: Render all pages vertically
        async function renderAllPages() {
            const viewer = document.getElementById('pdf-viewer');
            viewer.innerHTML = ''; // Clear initially

            // Populate Filter Dropdown
            const filterSelect = document.getElementById('page-filter');
            for (let i = 1; i <= state.totalPages; i++) {
                const option = document.createElement('option');
                option.value = i;
                option.textContent = i;
                filterSelect.appendChild(option);
            }

            for (let i = 1; i <= state.totalPages; i++) {
                await renderPage(i, viewer);
            }

            // Setup scroll listener to update sidebar
            setupScrollListener();
        }

        // ✅ UPDATED: Page Rendering (Appends instead of replacing)
        async function renderPage(pageNum, viewerContainer) {
            if (!state.pdfDoc) return;
            const page = await state.pdfDoc.getPage(pageNum);
            const viewport = page.getViewport({ scale: state.scale });

            // 1. Setup Container
            const container = document.createElement('div');
            container.className = 'canvas-container';
            container.id = `page-container-${pageNum}`; // Added ID for easy lookup
            container.style.width = `${viewport.width}px`;
            container.style.height = `${viewport.height}px`;
            container.style.setProperty('--scale-factor', state.scale);

            // 2. Setup Canvas
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            // 3. Setup Text Layer
            const textLayer = document.createElement('div');
            textLayer.className = 'textLayer';
            textLayer.style.width = `${viewport.width}px`;
            textLayer.style.height = `${viewport.height}px`;

            // 4. Setup Highlight Overlay
            const overlay = document.createElement('div');
            overlay.className = 'highlight-overlay';
            overlay.id = `overlay-${pageNum}`; // Added ID for easy lookup
            overlay.style.width = `${viewport.width}px`;
            overlay.style.height = `${viewport.height}px`;

            // Assemble DOM
            container.appendChild(canvas);
            container.appendChild(textLayer);
            container.appendChild(overlay);

            // ✅ FIX: Append to viewer instead of replacing
            viewerContainer.appendChild(container);

            // Render Canvas
            await page.render({ canvasContext: context, viewport: viewport }).promise;

            // ✅ EXACT COPY: Draw Text Layer
            const textContent = await page.getTextContent();
            await pdfjsLib.renderTextLayer({
                textContentSource: textContent,
                container: textLayer,
                viewport: viewport,
                textDivs: []
            }).promise;

            // Store overlay reference for this page
            state[`overlay-${pageNum}`] = overlay;
        }

        // Draw annotations for a specific page
        function drawAnnotationsForPage(pageNum) {
            // Clear only the specific page overlay
            const overlay = state[`overlay-${pageNum}`];
            if (!overlay) return;

            overlay.innerHTML = '';

            const pageAnnotations = state.annotations.filter(a => a.page_number === pageNum);

            pageAnnotations.forEach(annotation => {
                if (!annotation.coordinates) return;

                // Create highlight box
                const el = document.createElement('div');
                el.className = `highlight-box ${state.activeAnnotationId == annotation.id ? 'active' : ''}`;
                el.style.backgroundColor = annotation.color;
                el.style.left = `${annotation.coordinates.x}px`;
                el.style.top = `${annotation.coordinates.y}px`;
                el.style.width = `${annotation.coordinates.width}px`;
                el.style.height = `${annotation.coordinates.height}px`;
                el.style.pointerEvents = 'auto';
                el.dataset.annotationId = annotation.id;

                // ✅ HOVER TOOLTIP
                el.onmouseover = (e) => {
                    showAnnotationTooltip(annotation, e);
                    el.classList.add('hover');
                };
                el.onmouseout = () => {
                    document.getElementById('annotation-tooltip').style.display = 'none';
                    el.classList.remove('hover');
                };

                // ✅ CLICK NAVIGATION
                el.onclick = (e) => {
                    e.stopPropagation();
                    activateAnnotation(annotation.id);
                };

                overlay.appendChild(el);

                // Draw comment marker if needed
                if (annotation.type === 'comment') {
                    const marker = document.createElement('div');
                    marker.className = `comment-marker ${state.activeAnnotationId == annotation.id ? 'active' : ''}`;
                    marker.style.left = `${(annotation.coordinates.x + annotation.coordinates.width / 2) - 8}px`;
                    marker.style.top = `${annotation.coordinates.y - 8}px`;
                    marker.dataset.annotationId = annotation.id;
                    marker.onmouseover = (e) => showAnnotationTooltip(annotation, e);
                    marker.onmouseout = () => document.getElementById('annotation-tooltip').style.display = 'none';
                    marker.onclick = (e) => {
                        e.stopPropagation();
                        activateAnnotation(annotation.id);
                    };
                    overlay.appendChild(marker);
                }
            });
        }

        // ✅ SHOW HOVER TOOLTIP WITH COMMENT
        function showAnnotationTooltip(annotation, mouseEvent) {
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
            timeEl.textContent = new Date(annotation.created_at).toLocaleString();

            // Position tooltip near mouse
            const containerRect = document.getElementById('pdf-viewer').getBoundingClientRect();
            let left = mouseEvent.clientX;
            let top = mouseEvent.clientY - 100;

            // Prevent overflow
            const tooltipRect = tooltip.getBoundingClientRect();
            if (left + tooltipRect.width > window.innerWidth - 20) left = window.innerWidth - tooltipRect.width - 20;
            if (top < containerRect.top + 20) top = mouseEvent.clientY + 20;
            if (top + tooltipRect.height > window.innerHeight - 20) top = window.innerHeight - tooltipRect.height - 20;

            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;
            tooltip.style.display = 'block';
        }

        // ✅ FIXED: Text Selection Logic for Multiple Pages
        document.getElementById('pdf-viewer').addEventListener('mouseup', (e) => {
            const selection = window.getSelection();
            const text = selection.toString();

            if (text.length > 2) {
                // ✅ FIX: Find the specific container where selection happened
                const container = e.target.closest('.canvas-container');
                if (!container) return;

                // ✅ FIX: Extract page number from container ID (e.g., "page-container-2" -> 2)
                const pageNum = parseInt(container.id.replace('page-container-', ''));
                state.currentPage = pageNum; // Update state to match selected page

                const range = selection.getRangeAt(0);
                const rect = range.getBoundingClientRect();
                const containerRect = container.getBoundingClientRect();

                // ✅ FIX: Calculate coordinates relative to THIS specific container
                state.selectionRect = {
                    x: rect.left - containerRect.left,
                    y: rect.top - containerRect.top,
                    width: rect.width,
                    height: rect.height
                };
                state.selectedText = text;

                // Show tooltip near mouse
                const tooltip = document.getElementById('selection-tooltip');
                tooltip.style.left = `${rect.left}px`;
                tooltip.style.top = `${rect.bottom + 5}px`;
                tooltip.classList.add('show');

                // Show form immediately
                document.getElementById('annotation-form').style.display = 'block';
                document.getElementById('add-annotation-btn').style.display = 'none';
                document.getElementById('annotation-comment').placeholder = `"${text.substring(0, 20)}..."`;

                // Update sidebar filter to show current page
                document.getElementById('page-filter').value = pageNum;
                state.filterPage = pageNum;
                updateSidebar();
            } else {
                document.getElementById('selection-tooltip').classList.remove('show');
            }
        });

        // ✅ SIMPLIFIED: CLICK SIDEBAR ANNOTATION → NAVIGATE TO PAGE
        function activateAnnotation(id) {
            const annotation = state.annotations.find(a => a.id == id);
            if (!annotation) return;

            // Update sidebar UI
            document.querySelectorAll('.annotation-item').forEach(item => {
                item.classList.remove('active');
            });
            document.querySelector(`.annotation-item[data-id="${id}"]`)?.classList.add('active');

            // ✅ FIX: Simply scroll to the page container
            const pageContainer = document.getElementById(`page-container-${annotation.page_number}`);
            if (pageContainer) {
                // Scroll the main container to bring this page into view
                document.getElementById('pdf-container').scrollTo({
                    top: pageContainer.offsetTop - 20, // -20 for a little padding
                    behavior: 'smooth'
                });

                // Ensure highlights are drawn for this page
                drawAnnotationsForPage(annotation.page_number);

                // Highlight the specific annotation box briefly
                setTimeout(() => {
                    const highlightEl = document.querySelector(`.highlight-box[data-annotation-id="${id}"]`);
                    if (highlightEl) {
                        highlightEl.classList.add('active');
                        setTimeout(() => highlightEl.classList.remove('active'), 1500);
                    }
                }, 600); // Wait for scroll to finish
            }
        }

        // ✅ UPDATED: Scroll Listener to update Current Page
        function setupScrollListener() {
            const pdfContainer = document.getElementById('pdf-container');
            pdfContainer.addEventListener('scroll', () => {
                const scrollPos = pdfContainer.scrollTop;

                // Find which page is currently most visible
                for (let i = 1; i <= state.totalPages; i++) {
                    const container = document.getElementById(`page-container-${i}`);
                    if (!container) continue;

                    const containerTop = container.offsetTop;
                    const containerHeight = container.offsetHeight;

                    // If the top of the container is within the view (or just passed)
                    if (scrollPos >= containerTop - 100 && scrollPos < containerTop + containerHeight - 100) {
                        if (state.currentPage !== i) {
                            state.currentPage = i;

                            // ✅ FIX: Only auto-update filter if user hasn't manually selected "All Pages"
                            // If filter is 'all', we do NOT change the dropdown or the list.
                            if (state.filterPage !== 'all') {
                                document.getElementById('page-filter').value = i;
                                state.filterPage = i;
                                updateSidebar();
                            }
                        }
                        break;
                    }
                }
            });
        }

        // Annotation Functions
        function loadAnnotations() {
            fetch(state.apiUrl, { headers: { 'X-CSRF-TOKEN': state.csrfToken } })
                .then(res => res.json())
                .then(data => {
                    state.annotations = data;
                    updateSidebar();

                    // Draw annotations for all pages that have them
                    for (let i = 1; i <= state.totalPages; i++) {
                        drawAnnotationsForPage(i);
                    }
                })
                .catch(err => {
                    console.error('Load annotations error:', err);
                    showError('Failed to load annotations');
                });
        }

        function saveAnnotation() {
            const data = {
                page_number: state.currentPage,
                type: document.getElementById('annotation-type').value,
                color: document.getElementById('annotation-color').value,
                comment: document.getElementById('annotation-comment').value.trim(),
                selected_text: state.selectedText,
                coordinates: state.selectionRect
            };

            fetch(state.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': state.csrfToken
                },
                body: JSON.stringify(data)
            })
                .then(res => res.json())
                .then(newAnno => {
                    state.annotations.push(newAnno);
                    document.getElementById('annotation-form').style.display = 'none';
                    document.getElementById('add-annotation-btn').style.display = 'block';
                    document.getElementById('annotation-comment').value = '';
                    window.getSelection().removeAllRanges();
                    document.getElementById('selection-tooltip').classList.remove('show');

                    updateSidebar();
                    drawAnnotationsForPage(state.currentPage);
                })
                .catch(err => {
                    console.error('Save error:', err);
                    showError('Failed to save annotation');
                });
        }

        function updateSidebar() {
            const list = document.getElementById('annotation-list');

            // ✅ FILTER: Show annotations based on dropdown selection
            let currentPageAnnotations;
            if (state.filterPage === 'all') {
                currentPageAnnotations = state.annotations;
            } else {
                currentPageAnnotations = state.annotations.filter(a => a.page_number == state.filterPage);
            }

            if (currentPageAnnotations.length === 0) {
                const msg = state.filterPage === 'all'
                    ? 'No annotations found'
                    : `No annotations on page ${state.filterPage}`;
                list.innerHTML = `<div style="padding:20px;color:#7f8c8d;text-align:center">${msg}</div>`;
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

                const isActive = state.activeAnnotationId == a.id ? 'active' : '';

                return `
<div class="annotation-item ${isActive}" data-id="${a.id}">
    <div class="annotation-header">
        <span class="annotation-type">${a.type.charAt(0).toUpperCase() + a.type.slice(1)}</span>
        <div style="display:flex;align-items:center;gap:10px">
            <span class="annotation-page">Page ${a.page_number}</span>
            <button class="delete-btn" data-id="${a.id}" title="Delete">×</button>
        </div>
    </div>
    ${content}
    <div class="annotation-meta">${a.user?.name || 'User'} • ${new Date(a.created_at).toLocaleString()}</div>
</div>
`;
            }).join('');

            // Sidebar click handlers
            list.querySelectorAll('.annotation-item').forEach(item => {
                item.addEventListener('click', (e) => {
                    if (!e.target.closest('.delete-btn')) {
                        activateAnnotation(item.dataset.id);
                    }
                });
            });

            list.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (confirm('Delete this annotation?')) {
                        deleteAnnotation(btn.dataset.id);
                    }
                });
            });
        }

        function deleteAnnotation(id) {
            fetch(`${state.apiUrl}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': state.csrfToken }
            })
                .then(() => {
                    state.annotations = state.annotations.filter(a => a.id != id);
                    state.activeAnnotationId = null;
                    updateSidebar();
                    drawAnnotationsForPage(state.currentPage);
                })
                .catch(err => {
                    console.error('Delete error:', err);
                    showError('Failed to delete annotation');
                });
        }

        // Helpers
        function escapeHtml(unsafe) {
            if (!unsafe) return '';
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function showError(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error';
            errorDiv.textContent = message;
            document.body.appendChild(errorDiv);
            setTimeout(() => errorDiv.remove(), 3000);
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function () {
            const saveBtn = document.getElementById('save-annotation');
            if (saveBtn) saveBtn.addEventListener('click', saveAnnotation);

            const cancelBtn = document.getElementById('cancel-annotation');
            if (cancelBtn) cancelBtn.addEventListener('click', () => {
                document.getElementById('annotation-form').style.display = 'none';
                document.getElementById('add-annotation-btn').style.display = 'block';
                document.getElementById('annotation-comment').value = '';
                document.getElementById('selection-tooltip').classList.remove('show');
            });

            const addBtn = document.getElementById('add-annotation-btn');
            if (addBtn) addBtn.addEventListener('click', () => {
                state.selectedText = null;
                state.selectionRect = null;
                document.getElementById('annotation-form').style.display = 'block';
                document.getElementById('add-annotation-btn').style.display = 'none';
            });

            const sidebarToggle = document.getElementById('sidebar-toggle');
            if (sidebarToggle) sidebarToggle.addEventListener('click', () => {
                const sidebar = document.getElementById('sidebar');
                const btn = document.getElementById('sidebar-toggle');
                if (sidebar && btn) {
                    sidebar.classList.toggle('collapsed');
                    btn.innerHTML = sidebar.classList.contains('collapsed') ? 'Annotations ▶' : '◀ Annotations';
                }
            });

            // ✅ NEW: Filter Dropdown Listener
            const filterSelect = document.getElementById('page-filter');
            if (filterSelect) {
                filterSelect.addEventListener('change', (e) => {
                    state.filterPage = e.target.value;
                    // If filtering by specific page, update current page state for consistency
                    if (state.filterPage !== 'all') {
                        state.currentPage = parseInt(state.filterPage);
                    }
                    updateSidebar();
                });
            }

            document.addEventListener('click', (e) => {
                if (!e.target.closest('#selection-tooltip') &&
                    !e.target.closest('.annotation-item') &&
                    !e.target.closest('#annotation-form')) {
                    document.getElementById('selection-tooltip').classList.remove('show');
                }
                // Hide annotation tooltip on document click
                if (!e.target.closest('.highlight-box') && !e.target.closest('.comment-marker')) {
                    document.getElementById('annotation-tooltip').style.display = 'none';
                }
            });

            initPDF();
        });
    </script>
</body>

</html>