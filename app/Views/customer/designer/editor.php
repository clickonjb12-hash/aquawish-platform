<link rel="stylesheet" href="<?php echo assetUrl('/css/designer.css'); ?>">
<script src="<?php echo assetUrl('/js/libs/fabric.min.js'); ?>"></script>

<div class="designer-container" id="designerContainer">
    <!-- Header -->
    <div class="designer-header">
        <div class="designer-header-left">
            <a href="<?php echo baseUrl('/designer'); ?>" class="btn-back">← Back</a>
            <h1>Label Designer</h1>
        </div>
        <div class="designer-header-right">
            <button class="btn btn-secondary" onclick="previewDesign()">👁️ Preview</button>
            <button class="btn btn-primary" onclick="saveDesign()">💾 Save Draft</button>
            <button class="btn btn-success" onclick="submitDesign()">✓ Continue to Order</button>
        </div>
    </div>

    <div class="designer-content">
        <!-- Sidebar Toolbar -->
        <div class="designer-sidebar">
            <!-- Template Selection -->
            <div class="panel">
                <h3>Template</h3>
                <select id="templateSelect" onchange="changeTemplate()" class="form-control">
                    <option value="">-- Select Template --</option>
                    <?php foreach ($templates as $template): ?>
                        <option value="<?php echo $template['id']; ?>"><?php echo htmlspecialchars($template['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tools -->
            <div class="panel">
                <h3>Tools</h3>
                <div class="tool-group">
                    <button class="tool-btn" onclick="activateTextTool()" title="Add Text (T)">
                        <span class="tool-icon">A</span> Text
                    </button>
                    <button class="tool-btn" onclick="activateImageTool()" title="Add Image (I)">
                        <span class="tool-icon">🖼️</span> Image
                    </button>
                    <button class="tool-btn" onclick="activateShapeTool('circle')" title="Circle">
                        <span class="tool-icon">●</span> Circle
                    </button>
                    <button class="tool-btn" onclick="activateShapeTool('rect')" title="Rectangle">
                        <span class="tool-icon">■</span> Rectangle
                    </button>
                </div>
                <div style="margin-top: 10px;">
                    <button class="btn btn-secondary btn-sm w-full" onclick="clearCanvas()">Clear All</button>
                </div>
            </div>

            <!-- Text Properties -->
            <div class="panel" id="textPanel" style="display: none;">
                <h3>Text Properties</h3>
                <div class="form-group">
                    <label>Font Size</label>
                    <input type="range" id="fontSize" min="10" max="100" value="20" onchange="updateTextProperty('fontSize', this.value)" class="form-control">
                    <span id="fontSizeValue">20</span>px
                </div>
                <div class="form-group">
                    <label>Font Color</label>
                    <input type="color" id="textColor" value="#000000" onchange="updateTextProperty('fill', this.value)" class="form-control">
                </div>
                <div class="form-group">
                    <label>Font Family</label>
                    <select id="fontFamily" onchange="updateTextProperty('fontFamily', this.value)" class="form-control">
                        <option value="Arial">Arial</option>
                        <option value="Georgia">Georgia</option>
                        <option value="Times New Roman">Times New Roman</option>
                        <option value="Courier New">Courier New</option>
                        <option value="Verdana">Verdana</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Text Alignment</label>
                    <div class="flex gap-2">
                        <button class="btn btn-sm" onclick="updateTextProperty('textAlign', 'left')">◄</button>
                        <button class="btn btn-sm" onclick="updateTextProperty('textAlign', 'center')">■</button>
                        <button class="btn btn-sm" onclick="updateTextProperty('textAlign', 'right')">►</button>
                    </div>
                </div>
            </div>

            <!-- Fill & Stroke -->
            <div class="panel">
                <h3>Fill & Stroke</h3>
                <div class="form-group">
                    <label>Fill Color</label>
                    <input type="color" id="fillColor" value="#ffffff" onchange="updateElementProperty('fill', this.value)" class="form-control">
                </div>
                <div class="form-group">
                    <label>Stroke Color</label>
                    <input type="color" id="strokeColor" value="#000000" onchange="updateElementProperty('stroke', this.value)" class="form-control">
                </div>
                <div class="form-group">
                    <label>Stroke Width</label>
                    <input type="number" id="strokeWidth" min="0" max="20" value="1" onchange="updateElementProperty('strokeWidth', this.value)" class="form-control">
                </div>
            </div>

            <!-- Upload Image -->
            <div class="panel">
                <h3>Upload Image</h3>
                <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                    <div style="text-align: center;">
                        <div style="font-size: 24px;">📤</div>
                        <p>Click to upload image</p>
                        <small>JPG, PNG, GIF</small>
                    </div>
                </div>
                <input type="file" id="imageInput" accept="image/*" style="display: none;" onchange="addImageToCanvas()">
            </div>

            <!-- Layers -->
            <div class="panel">
                <h3>Layers</h3>
                <div class="flex gap-2">
                    <button class="btn btn-sm" onclick="bringForward()" title="Bring Forward">↑</button>
                    <button class="btn btn-sm" onclick="sendBackward()" title="Send Backward">↓</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteSelected()" title="Delete">🗑️</button>
                </div>
            </div>
        </div>

        <!-- Canvas Area -->
        <div class="designer-canvas-wrapper">
            <div class="bottle-preview">
                <div class="bottle-body">
                    <canvas id="designCanvas" width="400" height="300" style="border: 1px solid #ccc; background: white;"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Sidebar - Preview -->
        <div class="designer-sidebar-right">
            <div class="panel">
                <h3>Preview</h3>
                <div id="preview" style="width: 100%; height: 200px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 10px;"></div>
                <p class="text-sm text-gray-600">Your design will appear here</p>
            </div>

            <div class="panel">
                <h3>Draft Name</h3>
                <input type="text" id="draftName" placeholder="Enter draft name" class="form-control" value="<?php echo $draft ? htmlspecialchars($draft['name']) : 'My Design'; ?>">
            </div>

            <div class="panel">
                <h3>Information</h3>
                <p class="text-sm">
                    <strong>Canvas Size:</strong> 400x300px<br>
                    <strong>Format:</strong> Bottle Label<br>
                    <strong>Resolution:</strong> 300 DPI
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Form for Upload -->
<form id="uploadForm" style="display: none;" enctype="multipart/form-data">
    <input type="file" id="imageFile" accept="image/*">
</form>

<style>
.designer-container {
    display: flex;
    flex-direction: column;
    height: 100vh;
    background: #f5f5f5;
}

.designer-header {
    background: white;
    border-bottom: 1px solid #e5e7eb;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.designer-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.designer-header-right {
    display: flex;
    gap: 0.5rem;
}

.btn-back {
    text-decoration: none;
    color: #2563eb;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    transition: background 0.2s;
}

.btn-back:hover {
    background: #f3f4f6;
}

.designer-content {
    display: flex;
    flex: 1;
    overflow: hidden;
    gap: 1rem;
    padding: 1rem;
}

.designer-sidebar {
    width: 280px;
    background: white;
    border-radius: 0.5rem;
    overflow-y: auto;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.designer-canvas-wrapper {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.bottle-preview {
    text-align: center;
}

.panel {
    padding: 1rem;
    border-bottom: 1px solid #e5e7eb;
}

.panel h3 {
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: #111827;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.tool-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.tool-btn {
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    cursor: pointer;
    font-size: 0.75rem;
    background: white;
    transition: all 0.2s;
}

.tool-btn:hover {
    background: #f3f4f6;
    border-color: #2563eb;
}

.tool-icon {
    display: block;
    font-size: 1.25rem;
    margin-bottom: 0.25rem;
}

.form-control {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
}

.form-group {
    margin-bottom: 0.75rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.25rem;
    font-size: 0.75rem;
    font-weight: 500;
    color: #374151;
}

.upload-area {
    border: 2px dashed #d1d5db;
    border-radius: 0.375rem;
    padding: 1rem;
    cursor: pointer;
    transition: all 0.2s;
    background: #f9fafb;
}

.upload-area:hover {
    border-color: #2563eb;
    background: #eff6ff;
}

.designer-sidebar-right {
    width: 280px;
    background: white;
    border-radius: 0.5rem;
    overflow-y: auto;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.flex {
    display: flex;
}

.gap-2 {
    gap: 0.5rem;
}

.w-full {
    width: 100%;
}

.btn-success {
    background-color: #10b981;
    color: white;
}

.btn-success:hover {
    background-color: #059669;
}

#fontSizeValue {
    margin-left: 0.5rem;
}

@media (max-width: 1024px) {
    .designer-sidebar-right {
        display: none;
    }
}

@media (max-width: 768px) {
    .designer-sidebar {
        width: 200px;
    }
    .designer-header {
        flex-direction: column;
        gap: 1rem;
    }
    .designer-header-right {
        width: 100%;
    }
    .btn {
        font-size: 0.75rem;
        padding: 0.5rem 1rem;
    }
}
</style>

<script>
// Fabric.js Canvas Setup
let canvas = new fabric.Canvas('designCanvas', {
    backgroundColor: '#ffffff',
    preserveObjectStacking: true
});

let currentTool = null;
let isDrawingMode = false;

// Load existing draft if available
<?php if ($draft): ?>
    const draftData = <?php echo json_encode(json_decode($draft['canvas_data'], true) ?? []); ?>;
    if (draftData && draftData.objects) {
        canvas.loadFromJSON(draftData, function() {
            canvas.renderAll();
        });
    }
<?php endif; ?>

// Auto-save every 30 seconds
setInterval(() => {
    autoSaveDraft();
}, 30000);

function activateTextTool() {
    const text = new fabric.Text('Click to edit', {
        left: 100,
        top: 100,
        fontSize: 20,
        fontFamily: 'Arial',
        fill: '#000000'
    });
    canvas.add(text);
    canvas.setActiveObject(text);
    canvas.renderAll();
    document.getElementById('textPanel').style.display = 'block';
}

function activateImageTool() {
    document.getElementById('imageInput').click();
}

function activateShapeTool(shape) {
    if (shape === 'circle') {
        const circle = new fabric.Circle({
            radius: 50,
            fill: '#ffffff',
            stroke: '#000000',
            strokeWidth: 1,
            left: 100,
            top: 100
        });
        canvas.add(circle);
    } else if (shape === 'rect') {
        const rect = new fabric.Rect({
            width: 100,
            height: 100,
            fill: '#ffffff',
            stroke: '#000000',
            strokeWidth: 1,
            left: 100,
            top: 100
        });
        canvas.add(rect);
    }
    canvas.renderAll();
}

function addImageToCanvas() {
    const file = document.getElementById('imageInput').files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        fabric.Image.fromURL(e.target.result, function(img) {
            img.scaleToWidth(150);
            canvas.add(img);
            canvas.setActiveObject(img);
            canvas.renderAll();
        });
    };
    reader.readAsDataURL(file);
}

function updateTextProperty(prop, value) {
    const obj = canvas.getActiveObject();
    if (obj) {
        obj.set(prop, value);
        canvas.renderAll();
    }
}

function updateElementProperty(prop, value) {
    const obj = canvas.getActiveObject();
    if (obj) {
        obj.set(prop, value);
        canvas.renderAll();
    }
}

function deleteSelected() {
    const obj = canvas.getActiveObject();
    if (obj) {
        canvas.remove(obj);
        canvas.renderAll();
    }
}

function bringForward() {
    const obj = canvas.getActiveObject();
    if (obj) {
        canvas.bringForward(obj);
        canvas.renderAll();
    }
}

function sendBackward() {
    const obj = canvas.getActiveObject();
    if (obj) {
        canvas.sendBackwards(obj);
        canvas.renderAll();
    }
}

function clearCanvas() {
    if (confirm('Clear all elements? This cannot be undone.')) {
        canvas.clear();
    }
}

function changeTemplate() {
    const templateId = document.getElementById('templateSelect').value;
    if (templateId) {
        AquaWish.ajax.get('/api/templates/' + templateId, function(err, response) {
            if (!err && response.success && response.data.config) {
                canvas.loadFromJSON(response.data.config, function() {
                    canvas.renderAll();
                });
            }
        });
    }
}

function previewDesign() {
    const previewDiv = document.getElementById('preview');
    canvas.toBlob(function(blob) {
        const url = URL.createObjectURL(blob);
        previewDiv.innerHTML = '<img src="' + url + '" style="width: 100%; height: 100%; object-fit: contain;">';
    });
}

function autoSaveDraft() {
    const draftData = {
        name: document.getElementById('draftName').value || 'My Design',
        canvas: canvas.toJSON(),
        draft_id: '<?php echo $draft ? $draft['id'] : ''; ?>'
    };

    AquaWish.ajax.post('/api/drafts/save', JSON.stringify(draftData), function(err, response) {
        if (!err && response.success) {
            console.log('Draft auto-saved');
            if (!document.querySelector('[data-draft-id]')) {
                document.body.setAttribute('data-draft-id', response.draft_id);
            }
        }
    });
}

function saveDesign() {
    const draftData = {
        name: document.getElementById('draftName').value || 'My Design',
        canvas: canvas.toJSON(),
        draft_id: '<?php echo $draft ? $draft['id'] : ''; ?>'
    };

    AquaWish.ajax.post('/api/drafts/save', JSON.stringify(draftData), function(err, response) {
        if (!err && response.success) {
            AquaWish.message.success('Design saved successfully');
        } else {
            AquaWish.message.error('Failed to save design');
        }
    });
}

function submitDesign() {
    const draftData = {
        name: document.getElementById('draftName').value || 'My Design',
        canvas: canvas.toJSON()
    };

    AquaWish.ajax.post('/api/designer/submit', JSON.stringify(draftData), function(err, response) {
        if (!err && response.success) {
            window.location.href = response.redirect;
        } else {
            AquaWish.message.error('Failed to submit design');
        }
    });
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 't' || e.key === 'T') activateTextTool();
    if (e.key === 'i' || e.key === 'I') activateImageTool();
    if (e.key === 'Delete') deleteSelected();
});

// Update UI on object selection
canvas.on('object:added', function() {
    console.log('Object added');
});

canvas.on('selection:created', function() {
    document.getElementById('textPanel').style.display = 'block';
});
</script>
