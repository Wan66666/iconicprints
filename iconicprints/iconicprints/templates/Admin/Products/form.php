<?php
$isEdit = !empty($product->id);
$this->assign('title', $isEdit ? 'Edit Product' : 'Add Product');
?>

<style>
    body, h1, h2, h3, h4, h5, h6, p, label, input, textarea, select, option, strong, small, div, span {
        color: #000 !important;
    }

    input, textarea, select {
        color: #000 !important;
    }

    .black-btn {
        background-color: #000;
        color: #fff !important;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-size: 1rem;
        transition: background-color 0.2s ease;
        cursor: pointer;
        min-width: 180px;
    }

    .black-btn:hover {
        background-color: #333;
    }

    .file-upload-btn {
        background-color: #000 !important;
        color: #fff !important;
    }

    .file-upload-btn:hover {
        background-color: #333 !important;
        color: #fff !important;
    }

    .outline-btn {
        background-color: #fff;
        color: #000 !important;
        border: 1px solid #000;
        border-radius: 6px;
        padding: 10px 20px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        transition: background-color 0.2s ease;
    }

    .outline-btn:hover {
        background-color: #000;
        color: #fff !important;
    }
</style>

<h2 style="color:#000;"><?= $isEdit ? 'Edit' : 'Add' ?> Product</h2>

<?= $this->Flash->render() ?>

<div class="table-container" style="padding:16px;">
    <?= $this->Form->create($product, ['type' => 'file']) ?>

    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div>
            <?= $this->Form->control('name', ['label'=>'Name']) ?>
        </div>
        <div>
            <?= $this->Form->control('slug', ['label'=>'Slug', 'help'=>'Lowercase-with-dashes']) ?>
        </div>
    </div>

    <?= $this->Form->control('description', ['type'=>'textarea', 'rows'=>5]) ?>

    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div><?= $this->Form->control('size') ?></div>
        <div><?= $this->Form->control('material') ?></div>
    </div>

    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div>
            <?= $this->Form->control('price_cents', [
                'label' => 'Price (cents)',
                'type' => 'number',
                'min' => 0
            ]) ?>
        </div>
        <div>
            <?= $this->Form->control('is_active', ['type'=>'checkbox', 'label'=>'Active on site']) ?>
        </div>
    </div>

    <!-- Image upload section -->
    <div style="margin-top:20px;padding:20px;background:#f8f9fa;border-radius:8px;border:2px solid #e0e0e0;">
        <h3 style="margin:0 0 16px 0;color:#000;">Product Image</h3>

        <!-- Custom image name input -->
        <div style="margin-bottom:16px;">
            <label style="display:block;font-weight:600;margin-bottom:6px;color:#000;">
                Image Filename (without extension)
            </label>
            <input
                type="text"
                id="custom-image-name"
                name="custom_image_name"
                placeholder="e.g. feather-flag-green or metal-sign-large"
                style="width:100%;padding:10px;font-size:1rem;border:1px solid #ccc;border-radius:6px;"
                pattern="[a-z0-9\-]+"
                title="Only lowercase letters, numbers, and hyphens allowed"
            >
            <small style="color:#666;display:block;margin-top:4px;">
                Only use lowercase letters, numbers, and hyphens (e.g., flag-green, metal-sign-01)
            </small>
        </div>

        <!-- File upload button -->
        <div style="display:flex;gap:12px;align-items:flex-start;">
            <label for="image-file" class="file-upload-btn" style="background:#000 !important;color:#fff !important;padding:10px 18px;border-radius:6px;font-weight:600;cursor:pointer;display:inline-block;transition:background 0.2s;">
                Choose Image
            </label>

            <?= $this->Form->control('image_file', [
                'type' => 'file',
                'label' => false,
                'accept' => 'image/jpeg,image/png,image/webp,image/gif',
                'id' => 'image-file',
                'style' => 'display:none'
            ]) ?>

            <!-- File info display -->
            <div id="file-info" style="flex:1;">
                <small style="color:#666;">No file chosen</small>
                <div style="margin-top:6px;font-size:0.85rem;color:#888;">
                    JPG, PNG, WEBP, or GIF (max 5 MB)
                </div>
            </div>
        </div>

        <!-- Preview section -->
        <div id="image-preview" style="margin-top:16px;display:none;">
            <img id="preview-img" src="" alt="Preview"
                 style="max-width:300px;max-height:300px;border:1px solid #ddd;border-radius:6px;box-shadow:0 2px 4px rgba(0,0,0,0.1);">
            <div style="margin-top:8px;">
                <button type="button" id="remove-image"
                        style="background:#dc3545;color:#fff;border:none;padding:6px 12px;border-radius:4px;font-size:0.9rem;cursor:pointer;">
                    Remove Image
                </button>
            </div>
            <div id="final-filename" style="margin-top:8px;padding:8px;background:#fff;border:1px solid #ddd;border-radius:4px;">
                <strong style="color:#000;">Will be saved as:</strong>
                <span id="final-name" style="color:#007bff;font-family:monospace;"></span>
            </div>
        </div>

        <?php
        $imgUrl = $currentImageUrl ?? $product->image_url ?? null;
        ?>
        <?php if (!empty($imgUrl)): ?>
            <div id="current-image" style="margin-top:16px;padding:12px;background:#fff;border-radius:6px;border:1px solid #ddd;">
                <small style="color:#666;font-weight:600;">Current Image:</small>
                <div style="margin-top:8px;">
                    <img src="<?= $this->Url->image($imgUrl) ?>"
                         alt="Current product image"
                         style="max-width:200px;max-height:200px;border:1px solid #ddd;border-radius:4px;">
                </div>
                <small style="color:#888;display:block;margin-top:6px;">
                    Current path:
                    <code style="background:#f0f0f0;padding:2px 6px;border-radius:3px;"><?= h($imgUrl) ?></code><br>
                    Filename:
                    <code style="background:#f0f0f0;padding:2px 6px;border-radius:3px;"><?= h(basename($imgUrl)) ?></code>
                </small>
            </div>
        <?php endif; ?>


        <script>
        (function () {
            const input = document.getElementById('image-file');
            const fileInfo = document.getElementById('file-info');
            const previewContainer = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');
            const removeBtn = document.getElementById('remove-image');
            const currentImage = document.getElementById('current-image');
            const customNameInput = document.getElementById('custom-image-name');
            const finalNameSpan = document.getElementById('final-name');

            const MAX_SIZE = 5 * 1024 * 1024;
            const VALID_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

            let currentExtension = '';


            customNameInput.addEventListener('input', function() {

                // Remove invalid characters and convert to lowercase
                this.value = this.value.toLowerCase().replace(/[^a-z0-9\-]/g, '');
                updateFinalFilename();
            });

            input.addEventListener('change', function() {
                const file = this.files[0];

                if (!file) {
                    resetDisplay();
                    return;
                }

                if (!VALID_TYPES.includes(file.type)) {
                    alert('Please select a valid image file (JPG, PNG, WEBP, or GIF)');
                    this.value = '';
                    resetDisplay();
                    return;
                }

                if (file.size > MAX_SIZE) {
                    const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                    alert(`File is too large (${sizeMB} MB). Maximum size is 5 MB.`);
                    this.value = '';
                    resetDisplay();
                    return;
                }

                currentExtension = getFileExtension(file.name);
                displayFile(file);
            });

            function displayFile(file) {
                const sizeKB = (file.size / 1024).toFixed(1);
                const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                const sizeDisplay = file.size > 1024 * 1024 ? `${sizeMB} MB` : `${sizeKB} KB`;

                fileInfo.innerHTML = `
                    <div style="color:#000;font-weight:600;">✓ ${file.name}</div>
                    <div style="margin-top:4px;font-size:0.85rem;color:#666;">
                        ${sizeDisplay} • ${currentExtension.toUpperCase()}
                    </div>
                `;

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewContainer.style.display = 'block';

                    if (currentImage) {
                        currentImage.style.display = 'none';
                    }

                    updateFinalFilename();
                };
                reader.readAsDataURL(file);
            }

            function updateFinalFilename() {
                if (!currentExtension) return;

                const customName = customNameInput.value.trim();
                const finalName = customName || 'auto-generated-uuid';
                finalNameSpan.textContent = finalName + '.' + currentExtension;
            }

            function resetDisplay() {
                fileInfo.innerHTML = `
                    <small style="color:#666;">No file chosen</small>
                    <div style="margin-top:6px;font-size:0.85rem;color:#888;">
                        JPG, PNG, WEBP, or GIF (max 5 MB)
                    </div>
                `;
                previewContainer.style.display = 'none';
                previewImg.src = '';
                currentExtension = '';

                if (currentImage) {
                    currentImage.style.display = 'block';
                }
            }

            function getFileExtension(filename) {
                return filename.slice((filename.lastIndexOf('.') - 1 >>> 0) + 2);
            }

            removeBtn.addEventListener('click', function() {
                input.value = '';
                resetDisplay();
            });
        })();
    </script>

    <?= $this->Form->control('categories._ids', [
        'label' => 'Categories',
        'options' => $categoryOptions,
        'multiple' => true,
        'style' => 'margin-top:12px;'
    ]) ?>

    <div style="margin-top:20px; display:flex; gap:10px;">
        <?= $this->Form->button($isEdit ? 'Update Product' : 'Create Product', ['class'=>'black-btn']) ?>
        <?= $this->Html->link('Cancel', ['action'=>'index'], ['class'=>'outline-btn']) ?>
    </div>

    <?= $this->Form->end() ?>
</div>
