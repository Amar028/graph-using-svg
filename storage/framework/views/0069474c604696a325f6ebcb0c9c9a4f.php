<?php 
    $type = $dept->departmentType;
    $isDirector = str_contains($dept->name, 'Director') || str_contains($dept->name, 'Chairman') || str_contains($dept->name, 'President');
    $bgColor = $isDirector && !$dept->parent_id ? '#1e3a5f' : ($type?->color ?? '#ccc');
    $txtColor = $isDirector && !$dept->parent_id ? '#FFFFFF' : ($type?->text_color ?? '#333');
?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dept->is_leaf): ?>
    <div class="org-box" style="background:<?php echo e($bgColor); ?>;color:<?php echo e($txtColor); ?>;border-color:<?php echo e($bgColor); ?>;white-space:nowrap;"><?php echo e($dept->name); ?></div>
<?php else: ?>
    <div class="org-node" style="display:inline-block;">
        <div class="org-box" style="background:<?php echo e($bgColor); ?>;color:<?php echo e($txtColor); ?>;border-color:<?php echo e($bgColor); ?>;white-space:nowrap;"><?php echo e($dept->name); ?></div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dept->children->count() > 0): ?>
            <div class="org-children" style="margin-left:10px;padding-left:10px;border-left:1px solid #ccc;display:inline-block;vertical-align:top;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dept->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php echo $__env->make('livewire.partials.org-item-compact', ['dept' => $child], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH D:\laravel_projects\cpdocs\resources\views\livewire\partials\org-item-compact.blade.php ENDPATH**/ ?>