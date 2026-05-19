<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ONGC Organogram</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Segoe UI, Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #0055a5; font-size: 28px; font-weight: bold; }
        .header span { font-size: 14px; color: #666; }
        
        .org-chart { 
            display: flex; 
            flex-direction: column; 
            align-items: center;
            overflow-x: auto;
            padding: 20px;
        }
        
        .tree-node { 
            display: flex; 
            flex-direction: column; 
            align-items: center;
        }
        
        .node {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 11px;
            text-align: center;
            border: 2px solid;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }
        
        .node:hover { 
            transform: scale(1.05); 
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
        }
        
        .child-count { 
            font-size: 9px; 
            opacity: 0.8; 
            margin-left: 4px; 
        }
        
        .children { 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            padding-top: 20px;
            position: relative;
        }
        
        .children::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            width: 2px;
            height: 20px;
            background: #999;
        }
        
        .children-row { 
            display: flex; 
            flex-wrap: wrap; 
            justify-content: center; 
            gap: 15px; 
            padding-top: 20px;
            position: relative;
        }
        
        .children-row::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: #999;
        }
        
        .children-row > .tree-node { 
            position: relative; 
        }
        
        .children-row > .tree-node::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 50%;
            width: 2px;
            height: 20px;
            background: #999;
        }
        
        .children-row > .tree-node:first-child::before {
            left: 50%;
            width: 50%;
        }
        
        .children-row > .tree-node:last-child::before {
            left: 0;
            width: 50%;
        }
        
        .children-row > .tree-node:only-child::before {
            display: none;
        }
        
        .split-container { 
            display: flex; 
            align-items: flex-start; 
            gap: 30px; 
        }
        
        .split-side { 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            gap: 10px; 
        }
        
        .split-divider { 
            width: 2px; 
            min-height: 100px; 
            background: #999; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ONGC</h1>
        <span>ORGANOGRAM 2025</span>
    </div>

    <div class="org-chart">
        <?php $root = $departments->first(); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($root): ?>
            <?php echo $__env->make('livewire.partials.org-chart-node', ['department' => $root], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</body>
</html>
<?php /**PATH D:\laravel_projects\cpdocs\resources\views\livewire\organogram-graph.blade.php ENDPATH**/ ?>