<div class="organogram">
    <style>
        .organogram { font-family: 'Segoe UI', Arial, sans-serif; padding: 20px; }
        .org-node { margin: 0; }
        .org-level { margin: 10px 0 20px 0; }
        .org-level-label { font-size: 12px; text-transform: uppercase; color: #666; margin-bottom: 10px; font-weight: 600; }
        .org-row { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-start; }
        .org-box {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 13px;
            text-align: center;
            min-width: 100px;
            border: 1px solid;
        }
        .org-box.root { background: #1e3a5f; color: white; border-color: #1e3a5f; font-size: 14px; }
        .org-box.Asset { background: #00B0F0; color: white; border-color: #00A0E0; }
        .org-box.Basin { background: #B4C7E7; color: #333; border-color: #A4B7D7; }
        .org-box.Plant { background: #1F6B75; color: white; border-color: #1F5B65; }
        .org-box.Institute { background: #A6A6A6; color: white; border-color: #969696; }
        .org-box.Trust { background: #FFFFFF; color: #333; border-color: #ccc; }
        .org-box.Services/Others { background: #D6E4F0; color: #333; border-color: #C6D4E0; }
        .org-children { margin-left: 30px; padding-left: 20px; border-left: 2px solid #e5e7eb; margin-top: 10px; }
    </style>
    
    <div style="margin-bottom:20px;display:flex;gap:15px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:5px;"><div style="width:20px;height:20px;background:#00B0F0;border-radius:3px;"></div> Asset</div>
        <div style="display:flex;align-items:center;gap:5px;"><div style="width:20px;height:20px;background:#B4C7E7;border-radius:3px;"></div> Basin</div>
        <div style="display:flex;align-items:center;gap:5px;"><div style="width:20px;height:20px;background:#1F6B75;border-radius:3px;"></div> Plant</div>
        <div style="display:flex;align-items:center;gap:5px;"><div style="width:20px;height:20px;background:#A6A6A6;border-radius:3px;"></div> Institute</div>
        <div style="display:flex;align-items:center;gap:5px;"><div style="width:20px;height:20px;background:#D6E4F0;border-radius:3px;"></div> Services/Others</div>
    </div>

    <div class="org-tree">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="org-node">
                <div class="org-box root"><?php echo e($dept->name); ?></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$dept->is_leaf && $dept->children->count() > 0): ?>
                    <div class="org-children">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dept->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php echo $__env->make('livewire.partials.org-item', ['dept' => $child], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</div><?php /**PATH D:\laravel_projects\cpdocs\resources\views\livewire\organogram.blade.php ENDPATH**/ ?>