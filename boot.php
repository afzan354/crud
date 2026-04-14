<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pro Bootstrap Grid Builder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdfaf5;
            font-family: sans-serif;
        }

        .builder-canvas {
            padding: 30px;
            min-height: 500px;
        }

        #grid-canvas {
            display: grid;
            margin-bottom: 20px;
            user-select: none;
            grid-auto-rows: minmax(80px, auto);
        }

        .grid-cell {
            min-height: 80px;
            background-color: #c0b9b3;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            position: relative;
        }

        .grid-cell:hover {
            background-color: #a8a29d;
        }

        .grid-cell.active-block {
            cursor: auto;
            display: block;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            position: relative;
            border: 2px solid transparent;
        }

        .active-block-label {
            font-size: 16px;
            font-weight: bold;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            text-align: center;
        }

        .btn-action-block {
            position: absolute;
            width: 26px;
            height: 26px;
            border: none;
            border-radius: 50%;
            font-size: 12px;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            color: #fff;
        }

        .btn-delete {
            top: -10px;
            right: -10px;
            background-color: #dc3545;
        }

        .btn-delete:hover {
            background-color: #bb2d3b;
        }

        .btn-color {
            top: -10px;
            left: -10px;
            background-color: #198754;
        }

        .btn-color:hover {
            background-color: #157347;
        }

        .resize-handle {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 25px;
            height: 25px;
            cursor: nwse-resize;
            background: linear-gradient(135deg, transparent 50%, rgba(0, 0, 0, 0.3) 50%);
            border-bottom-right-radius: 6px;
            z-index: 10;
        }

        .sidebar {
            background: #fff;
            padding: 20px;
            border-left: 1px solid #ddd;
            height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            width: 380px;
            overflow-y: auto;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.05);
        }

        .main-content {
            margin-right: 380px;
        }
    </style>
</head>

<body>

    <div class="main-content">
        <div class="builder-canvas">
            <h4>🖥️ Pro Visual Grid Builder</h4>
            <p class="text-muted small">Buat layout idamanmu. Kode sudah 100% Auto-Responsive di Mobile.</p>
            <div id="grid-canvas"></div>
        </div>
    </div>

    <div class="sidebar">
        <h5 class="mb-3">⚙️ Pengaturan Layout</h5>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label small fw-bold">Tipe Container</label>
                <select id="inputContainer" class="form-select form-select-sm" onchange="updateCode()">
                    <option value="container-fluid" selected>Fluid (Full)</option>
                    <option value="container">Normal (Tengah)</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label small fw-bold">Tinggi Layout</label>
                <select id="inputHeightMode" class="form-select form-select-sm border-primary" onchange="updateCode()">
                    <option value="full" selected>Full Screen (100vh)</option>
                    <option value="auto">Auto (Fix Pixel)</option>
                </select>
            </div>
        </div>

        <hr>
        <h6 class="mb-2 text-muted">Pengaturan Grid System</h6>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label small">Jml Kolom (X)</label>
                <input type="number" id="inputCols" class="form-control form-control-sm" value="12" min="1" max="24">
            </div>
            <div class="col-6">
                <label class="form-label small">Jml Baris (Y)</label>
                <input type="number" id="inputRows" class="form-control form-control-sm" value="6" min="1" max="20">
            </div>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label small">Jarak/Gutter</label>
                <select id="inputGutter" class="form-select form-select-sm" onchange="applyGridSettings(false)">
                    <option value="0">g-0 (0px)</option>
                    <option value="4" selected>g-1 (4px)</option>
                    <option value="8">g-2 (8px)</option>
                    <option value="16">g-3 (16px)</option>
                    <option value="24">g-4 (24px)</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label small">Breakpoint (Desktop)</label>
                <select id="inputBreakpoint" class="form-select form-select-sm" onchange="updateCode()">
                    <option value="-sm">sm (Tablet)</option>
                    <option value="-md" selected>md (Laptop)</option>
                    <option value="-lg">lg (Desktop)</option>
                </select>
            </div>
        </div>

        <button class="btn btn-primary btn-sm w-100 mb-2" onclick="applyGridSettings(true)">🔄 Terapkan Ukuran Grid</button>
        <button class="btn btn-outline-danger btn-sm w-100 mb-4" onclick="resetCanvas()">🗑️ Bersihkan Kanvas</button>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="m-0">📝 Kode Bootstrap</h5>
            <button class="btn btn-success btn-sm" onclick="copyCode()">📋 Copy</button>
        </div>
        <textarea id="outputCode" class="form-control text-monospace bg-dark text-light" style="font-size: 12px;" rows="18" readonly></textarea>
    </div>

    <script>
        const colorPalette = [{
                class: 'bg-white text-dark border',
                name: 'Light'
            },
            {
                class: 'bg-primary text-white',
                name: 'Primary'
            },
            {
                class: 'bg-success text-white',
                name: 'Success'
            },
            {
                class: 'bg-warning text-dark',
                name: 'Warning'
            },
            {
                class: 'bg-danger text-white',
                name: 'Danger'
            },
            {
                class: 'bg-info text-dark',
                name: 'Info'
            },
            {
                class: 'bg-dark text-white',
                name: 'Dark'
            }
        ];

        let gridCols = 12,
            gridRows = 6,
            currentGutterPx = 4;
        let isResizing = false,
            activeResizeCell = null,
            startMouseX = 0,
            startMouseY = 0;
        let initialColSpan = 1,
            initialRowSpan = 1,
            initialColIndex = 0,
            initialRowIndex = 0;
        let cellBaseWidth = 0,
            cellBaseHeight = 0;

        document.addEventListener("DOMContentLoaded", () => applyGridSettings(true));

        function applyGridSettings(rebuildGrid = false) {
            if (rebuildGrid) {
                gridCols = parseInt(document.getElementById("inputCols").value) || 12;
                gridRows = parseInt(document.getElementById("inputRows").value) || 6;
            }
            currentGutterPx = parseInt(document.getElementById("inputGutter").value);
            const canvas = document.getElementById("grid-canvas");
            canvas.style.gap = `${currentGutterPx}px`;

            if (rebuildGrid) initBuilderGrid();
            else updateCode();
        }

        function initBuilderGrid() {
            const canvas = document.getElementById("grid-canvas");
            canvas.innerHTML = "";
            canvas.style.gridTemplateColumns = `repeat(${gridCols}, 1fr)`;

            for (let r = 0; r < gridRows; r++) {
                for (let c = 0; c < gridCols; c++) {
                    const cell = document.createElement("div");
                    cell.className = "grid-cell";
                    cell.id = `cell-${r}-${c}`;
                    cell.dataset.row = r;
                    cell.dataset.col = c;
                    cell.dataset.colSpan = 1;
                    cell.dataset.rowSpan = 1;
                    cell.dataset.colorIndex = 0;
                    cell.innerHTML = "<span>+</span>";
                    cell.addEventListener("click", () => handleCellClick(cell));
                    canvas.appendChild(cell);
                }
            }
            updateCode();
        }

        function handleCellClick(cell) {
            if (!cell.classList.contains("active-block") && !isResizing) activateBlock(cell);
        }

        function activateBlock(cell) {
            cell.classList.add("active-block");
            cell.innerHTML = "";
            applyColorToCell(cell, 0);

            const label = document.createElement("div");
            label.className = "active-block-label";
            updateLabelText(cell, label);
            cell.appendChild(label);

            const btnColor = document.createElement("button");
            btnColor.className = "btn-action-block btn-color";
            btnColor.innerText = "🎨";
            btnColor.addEventListener("click", (e) => {
                e.stopPropagation();
                cycleColor(cell);
            });
            cell.appendChild(btnColor);

            const btnDelete = document.createElement("button");
            btnDelete.className = "btn-action-block btn-delete";
            btnDelete.innerText = "✕";
            btnDelete.addEventListener("click", (e) => {
                e.stopPropagation();
                deactivateBlock(cell);
            });
            cell.appendChild(btnDelete);

            const resizeHandle = document.createElement("div");
            resizeHandle.className = "resize-handle";
            resizeHandle.addEventListener("mousedown", (e) => startResizing(e, cell));
            cell.appendChild(resizeHandle);

            refreshGridVisibility();
            updateCode();
        }

        function deactivateBlock(cell) {
            cell.className = "grid-cell";
            cell.style.gridColumn = `span 1`;
            cell.style.gridRow = `span 1`;
            cell.dataset.colSpan = 1;
            cell.dataset.rowSpan = 1;
            cell.dataset.colorIndex = 0;
            cell.innerHTML = "<span>+</span>";
            refreshGridVisibility();
            updateCode();
        }

        function cycleColor(cell) {
            let nextIndex = (parseInt(cell.dataset.colorIndex) + 1) % colorPalette.length;
            applyColorToCell(cell, nextIndex);
            updateCode();
        }

        function applyColorToCell(cell, colorIndex) {
            let oldColorClass = colorPalette[parseInt(cell.dataset.colorIndex)].class;
            oldColorClass.split(' ').forEach(cls => cell.classList.remove(cls));
            cell.dataset.colorIndex = colorIndex;
            let newColorClass = colorPalette[colorIndex].class;
            newColorClass.split(' ').forEach(cls => cell.classList.add(cls));
        }

        function updateLabelText(cell, labelElem) {
            let col = cell.dataset.colSpan;
            let bp = document.getElementById("inputBreakpoint").value;
            let text = `col-12<br>col${bp}-${col}`; // Tampilkan class mobile dan desktop di label
            if (!labelElem) labelElem = cell.querySelector('.active-block-label');
            if (labelElem) labelElem.innerHTML = text;
        }

        // --- LOGIKA 2D DRAG ---
        function startResizing(e, cell) {
            e.preventDefault();
            e.stopPropagation();
            isResizing = true;
            activeResizeCell = cell;
            startMouseX = e.clientX;
            startMouseY = e.clientY;
            initialColSpan = parseInt(cell.dataset.colSpan);
            initialRowSpan = parseInt(cell.dataset.rowSpan);
            initialColIndex = parseInt(cell.dataset.col);
            initialRowIndex = parseInt(cell.dataset.row);

            cellBaseWidth = cell.offsetWidth / initialColSpan + (currentGutterPx / initialColSpan);
            cellBaseHeight = cell.offsetHeight / initialRowSpan + (currentGutterPx / initialRowSpan);

            document.addEventListener('mousemove', handleMouseMove);
            document.addEventListener('mouseup', stopResizing);
        }

        function handleMouseMove(e) {
            if (!isResizing) return;
            let newColSpan = initialColSpan + Math.round((e.clientX - startMouseX) / cellBaseWidth);
            let newRowSpan = initialRowSpan + Math.round((e.clientY - startMouseY) / cellBaseHeight);

            if (newColSpan < 1) newColSpan = 1;
            if (newColSpan > gridCols - initialColIndex) newColSpan = gridCols - initialColIndex;
            if (newRowSpan < 1) newRowSpan = 1;
            if (newRowSpan > gridRows - initialRowIndex) newRowSpan = gridRows - initialRowIndex;

            let isCollision = false;
            for (let r = initialRowIndex; r < initialRowIndex + newRowSpan; r++) {
                for (let c = initialColIndex; c < initialColIndex + newColSpan; c++) {
                    if (r === initialRowIndex && c === initialColIndex) continue;
                    let targetCell = document.getElementById(`cell-${r}-${c}`);
                    if (targetCell && targetCell.classList.contains('active-block') && targetCell.style.display !== 'none') {
                        isCollision = true;
                        break;
                    }
                }
                if (isCollision) break;
            }

            if (!isCollision) {
                let changed = false;
                if (parseInt(activeResizeCell.dataset.colSpan) !== newColSpan) {
                    activeResizeCell.dataset.colSpan = newColSpan;
                    activeResizeCell.style.gridColumn = `span ${newColSpan}`;
                    changed = true;
                }
                if (parseInt(activeResizeCell.dataset.rowSpan) !== newRowSpan) {
                    activeResizeCell.dataset.rowSpan = newRowSpan;
                    activeResizeCell.style.gridRow = `span ${newRowSpan}`;
                    changed = true;
                }
                if (changed) {
                    updateLabelText(activeResizeCell);
                    refreshGridVisibility();
                    updateCode();
                }
            }
        }

        function stopResizing() {
            isResizing = false;
            activeResizeCell = null;
            document.removeEventListener('mousemove', handleMouseMove);
            document.removeEventListener('mouseup', stopResizing);
        }

        function refreshGridVisibility() {
            for (let r = 0; r < gridRows; r++) {
                for (let c = 0; c < gridCols; c++) {
                    let cell = document.getElementById(`cell-${r}-${c}`);
                    if (cell) cell.style.display = cell.classList.contains('active-block') ? 'block' : 'flex';
                }
            }
            for (let r = 0; r < gridRows; r++) {
                for (let c = 0; c < gridCols; c++) {
                    let cell = document.getElementById(`cell-${r}-${c}`);
                    if (cell && cell.classList.contains('active-block')) {
                        let cSpan = parseInt(cell.dataset.colSpan),
                            rSpan = parseInt(cell.dataset.rowSpan);
                        for (let y = 0; y < rSpan; y++) {
                            for (let x = 0; x < cSpan; x++) {
                                if (x === 0 && y === 0) continue;
                                let coveredCell = document.getElementById(`cell-${r + y}-${c + x}`);
                                if (coveredCell) coveredCell.style.display = 'none';
                            }
                        }
                    }
                }
            }
        }

        function resetCanvas() {
            applyGridSettings(true);
        }

        function updateCode() {
            let containerType = document.getElementById("inputContainer").value;
            let heightMode = document.getElementById("inputHeightMode").value;
            let gutterSelect = document.getElementById("inputGutter");
            let gutterClass = gutterSelect.options[gutterSelect.selectedIndex].text.split(' ')[0];
            let bp = document.getElementById("inputBreakpoint").value;

            // KUNCI RESPONSIVE: Kita tambahkan blok <style> agar di HP (max-width: 768px), tinggi kotak reset ke 'auto' (100px)
            let bootstrapHTML = `\n`;
            bootstrapHTML += `<style>\n`;
            bootstrapHTML += `  @media (max-width: 768px) {\n`;
            bootstrapHTML += `    .responsive-grid-box { min-height: 120px !important; height: auto !important; }\n`;
            bootstrapHTML += `  }\n`;
            bootstrapHTML += `</style>\n\n`;

            let wrapperClass = heightMode === 'full' ? ' min-vh-100 d-flex flex-column justify-content-center' : '';
            bootstrapHTML += `<div class="${containerType}${wrapperClass}">\n`;
            let skipCells = new Set();

            for (let r = 0; r < gridRows; r++) {
                let rowHasBlocks = false;
                let rowHTML = `    <div class="row ${gutterClass} mb-2">\n`;

                for (let c = 0; c < gridCols; c++) {
                    if (skipCells.has(`${r}-${c}`)) continue;

                    const cell = document.getElementById(`cell-${r}-${c}`);
                    if (cell && cell.classList.contains("active-block")) {
                        rowHasBlocks = true;
                        let colSpan = parseInt(cell.dataset.colSpan);
                        let rowSpan = parseInt(cell.dataset.rowSpan);
                        let colorClass = colorPalette[parseInt(cell.dataset.colorIndex)].class;

                        if (rowSpan > 1) {
                            for (let rr = 1; rr < rowSpan; rr++) {
                                for (let cc = 0; cc < colSpan; cc++) {
                                    skipCells.add(`${r + rr}-${c + cc}`);
                                }
                            }
                        }

                        let minHeightStyle = '';
                        if (heightMode === 'full') {
                            let vhPercentage = (rowSpan / gridRows) * 100;
                            minHeightStyle = ` style="min-height: calc(${vhPercentage}vh - ${currentGutterPx * 1.5}px);"`;
                        } else {
                            let customHeight = (rowSpan * 80) + ((rowSpan - 1) * currentGutterPx);
                            minHeightStyle = ` style="min-height: ${customHeight}px;"`;
                        }

                        // KUNCI RESPONSIVE 2: Tambahkan class `col-12` agar mutlak 100% di HP, dan `col-md-X` untuk Desktop
                        // Serta class `responsive-grid-box` untuk diikat ke CSS Media Query di atas
                        rowHTML += `        <div class="col-12 col${bp}-${colSpan}">\n`;
                        rowHTML += `            <div class="p-3 rounded h-100 ${colorClass} d-flex flex-column align-items-center justify-content-center responsive-grid-box"${minHeightStyle}>\n`;
                        rowHTML += `                <span class="fw-bold">col${bp}-${colSpan}</span>\n`;
                        rowHTML += `                <small class="text-white-50 d-block d${bp}-none">(Mobile: col-12)</small>\n`;
                        rowHTML += `            </div>\n`;
                        rowHTML += `        </div>\n`;

                        c += (colSpan - 1);
                    }
                }
                rowHTML += `    </div>\n`;

                if (rowHasBlocks) bootstrapHTML += rowHTML;
            }

            bootstrapHTML += `</div>`;
            document.getElementById("outputCode").value = bootstrapHTML.includes("class=\"col") ? bootstrapHTML : "";
            document.querySelectorAll('.active-block').forEach(cell => updateLabelText(cell));
        }

        function copyCode() {
            const codeText = document.getElementById("outputCode");
            codeText.select();
            navigator.clipboard.writeText(codeText.value).then(() => alert("Kode berhasil di-copy!")).catch(err => alert("Gagal copy kode"));
        }
    </script>

</body>

</html>