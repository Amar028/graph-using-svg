<div class="folder-browser" x-data>
    <style>
        .folder-browser {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
            padding: 12px 16px;
            background: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .breadcrumb-link {
            color: #0066cc;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.2s;
        }
        .breadcrumb-link:hover {
            background: #e9ecef;
            text-decoration: underline;
        }
        .breadcrumb-separator {
            color: #6c757d;
        }
        .breadcrumb-current {
            color: #212529;
            font-weight: 500;
            padding: 4px 8px;
        }
        .upload-section {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .upload-section h3 {
            margin: 0 0 16px;
            font-size: 16px;
            color: #212529;
        }
        .upload-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group label {
            font-size: 13px;
            color: #495057;
            font-weight: 500;
        }
        .form-group input[type="text"],
        .form-group input[type="file"] {
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 14px;
            min-width: 200px;
        }
        .form-group input[type="file"] {
            min-width: auto;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary {
            background: #0066cc;
            color: white;
        }
        .btn-primary:hover {
            background: #0052a3;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
        }
        .item-card {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }
        .item-card:hover {
            border-color: #0066cc;
            box-shadow: 0 2px 8px rgba(0, 102, 204, 0.15);
            transform: translateY(-2px);
        }
        .item-card.department {
            border-left: 3px solid #0066cc;
        }
        .item-card.financial-year {
            border-left: 3px solid #28a745;
        }
        .item-card.document {
            border-left: 3px solid #ffc107;
            cursor: default;
        }
        .item-card.document:hover {
            transform: none;
            box-shadow: none;
        }
        .item-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }
        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: #212529;
            word-break: break-word;
        }
        .item-meta {
            font-size: 12px;
            color: #6c757d;
            margin-top: 4px;
        }
        .item-actions {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 12px;
        }
        .item-actions a,
        .item-actions button {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 4px;
            text-decoration: none;
            border: 1px solid #dee2e6;
            background: #fff;
            color: #495057;
            cursor: pointer;
        }
        .item-actions a:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
        }
        .item-actions .btn-delete {
            background: #fff5f5;
            border-color: #dc3545;
            color: #dc3545;
        }
        .item-actions .btn-delete:hover {
            background: #dc3545;
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }
        .error-message {
            background: #fff5f5;
            border: 1px solid #dc3545;
            color: #dc3545;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .loading {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
    </style>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div class="error-message">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div><?php echo e($error); ?></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <nav class="breadcrumb">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $breadcrumb; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="breadcrumb-item">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index > 0): ?>
                    <span class="breadcrumb-separator">/</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($crumb['index']) && $index === count($breadcrumb) - 1): ?>
                    <span class="breadcrumb-current"><?php echo e($crumb['name']); ?></span>
                <?php elseif(isset($crumb['index'])): ?>
                    <a href="#" class="breadcrumb-link" wire:click="goToBreadcrumb(<?php echo e($index); ?>)"><?php echo e($crumb['name']); ?></a>
                <?php else: ?>
                    <a href="#" class="breadcrumb-link" wire:click="goHome()"><?php echo e($crumb['name']); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </nav>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentDepartmentId && $currentFinancialYear): ?>
        <?php
            $dept = \App\Models\Department::find($currentDepartmentId);
            $canWrite = $dept && (\Illuminate\Support\Facades\Auth::user()?->can("rw.{$dept->permission_path}.*") ?? false);
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canWrite): ?>
            <div class="upload-section">
                <h3>Upload Document</h3>
                <form wire:submit.prevent="uploadDocument" class="upload-form">
                    <div class="form-group">
                        <label for="uploadTitle">Document Title</label>
                        <input type="text" id="uploadTitle" wire:model="uploadTitle" placeholder="Enter document title" required>
                    </div>
                    <div class="form-group">
                        <label for="uploadFile">File</label>
                        <input type="file" id="uploadFile" wire:model="uploadFile" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['uploadFile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #dc3545; font-size: 12px;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($items) === 0): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📂</div>
            <div>No items found</div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$currentDepartmentId): ?>
                <div style="font-size: 13px; margin-top: 8px;">No departments available. Contact administrator.</div>
            <?php elseif($currentFinancialYear): ?>
                <div style="font-size: 13px; margin-top: 8px;">No documents in this financial year.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php else: ?>
        <div class="items-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['type'] === 'department'): ?>
                    <div class="item-card department" wire:click="selectDepartment(<?php echo e($item['id']); ?>)">
                        <div class="item-icon">📁</div>
                        <div class="item-name"><?php echo e($item['name']); ?></div>
                        <div class="item-meta"><?php echo e($item['is_leaf'] ? 'Leaf' : 'Folder'); ?></div>
                    </div>
                <?php elseif($item['type'] === 'financial_year'): ?>
                    <div class="item-card financial-year" wire:click="selectFinancialYear('<?php echo e($item['name']); ?>')">
                        <div class="item-icon">📅</div>
                        <div class="item-name"><?php echo e($item['name']); ?></div>
                        <div class="item-meta">Financial Year</div>
                    </div>
                <?php elseif($item['type'] === 'document'): ?>
                    <div class="item-card document">
                        <div class="item-icon">📄</div>
                        <div class="item-name"><?php echo e($item['title']); ?></div>
                        <div class="item-meta">By <?php echo e($item['uploaded_by']); ?> &bull; <?php echo e($item['created_at']->format('M d, Y')); ?></div>
                        <div class="item-actions">
                            <a href="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($item['file_path'])); ?>" target="_blank">View</a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['can_delete'] ?? false): ?>
                                <button class="btn-delete" wire:click="deleteDocument(<?php echo e($item['id']); ?>)" onclick="return confirm('Delete this document?')">Delete</button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH D:\laravel_projects\cpdocs\resources\views\livewire\folder-browser.blade.php ENDPATH**/ ?>