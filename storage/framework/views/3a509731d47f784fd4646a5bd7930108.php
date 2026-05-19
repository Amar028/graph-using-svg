<!DOCTYPE html>
<html>
<head>
    <title>Dynamic SVG Org Chart</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, sans-serif;
            overflow: hidden; /* Prevent body scrollbars */
        }
        .wrapper {
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 10px; /* Minimal padding for maximum view space */
            box-sizing: border-box;
            background: radial-gradient(circle at top center, #ffffff 0%, #eef5fc 100%);
        }
        .chart-container {
            width: 100%;
            flex-grow: 1; /* Stretch to fill 100% of the remaining height */
            height: 0;   /* Allow flexbox to govern height */
            overflow: auto;
            text-align: center;
        }
        .zoom-controls {
            position: fixed;
            top: 15px;
            right: 15px;
            display: flex;
            gap: 8px;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        .zoom-controls button {
            background: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 3px;
            padding: 5px 10px;
            cursor: pointer;
            font-weight: bold;
            color: #495057;
            font-size: 12px;
        }
        .zoom-controls button:hover {
            background: #e2e6ea;
        }
        .legend {
            position: fixed;
            bottom: 15px;
            right: 15px;
            display: flex;
            flex-direction: row; /* Horizontal line layout as requested */
            gap: 12px;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            color: #495057;
        }
        .legend-box {
            width: 12px;
            height: 12px;
            border-radius: 2px;
            flex-shrink: 0;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div style="text-align: center; margin-bottom: 8px;">
        <h1 style="color: #a00000; margin: 0; font-size: 1.5rem; font-weight: bold;">Organizational Structure</h1>
    </div>

    <div class="zoom-controls">
        <button onclick="zoomIn()">+</button>
        <button onclick="zoomOut()">-</button>
        <button onclick="resetZoom()">Reset</button>
    </div>
    
    <div class="chart-container" id="chartContainer">
        <svg id="orgChart"></svg>
    </div>

    <div class="legend">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $nodeTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type->type_name !== 'Chairman' && $type->type_name !== 'Director'): ?>
                <div class="legend-item">
                    <div class="legend-box" style="
                        background-color: <?php echo e($type->bg_color); ?>;
                        <?php if($type->border_style === 'dashed'): ?>
                            border: 1.5px dashed <?php echo e($type->border_color); ?>;
                        <?php else: ?>
                            border: 1px solid <?php echo e($type->border_color); ?>;
                        <?php endif; ?>
                    "></div> <?php echo e($type->type_name === 'Services/Others' ? 'Services / Others' : $type->type_name); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</div>

<script>
    const data = <?php echo json_encode($data, 15, 512) ?>;

    // Precise dimensions for the screenshot match
    const NODE_WIDTH = 130;
    const NODE_HEIGHT = 28;
    const DIRECTOR_WIDTH = 165; // Increased from 150 to accommodate long titles
    const DIRECTOR_HEIGHT = 45;
    const CEO_WIDTH = 220;
    const CEO_HEIGHT = 35;
    
    const SPINE_X_OFFSET = 15; // length of horizontal connector line
    const VERT_GAP = 5;       // vertical space between nodes on a spine
    const HORIZ_GAP = 25;      // space between director columns

    // Colors dynamically loaded from database org_chart_node_types table
    const COLORS = {
        <?php $__currentLoopData = $nodeTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            '<?php echo e($type->type_name); ?>': '<?php echo e($type->bg_color); ?>',
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    };

    const TEXT_COLORS = {
        <?php $__currentLoopData = $nodeTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            '<?php echo e($type->type_name); ?>': '<?php echo e($type->text_color); ?>',
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        default: '#333333'
    };

    const BORDER_STYLES = {
        <?php $__currentLoopData = $nodeTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            '<?php echo e($type->type_name); ?>': {
                style: '<?php echo e($type->border_style); ?>',
                color: '<?php echo e($type->border_color); ?>'
            },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    };

    let svgNodes = [];
    let svgEdges = [];

    // Helper: Build the spine layout metrics bottom-up
    // This recursive function calculates the width (leftW, rightW) and height required by a branch of nodes BEFORE placing them.
    function computeSpine(nodes) {
        // Base case: If no children exist, the branch takes up zero space
        if (!nodes || nodes.length === 0) return { height: 0, leftW: 0, rightW: 0, leftItems: [], rightItems: [] };

        // Separate nodes into those branching left from the spine, and those branching right
        let lefts = nodes.filter(n => n.side === 'left');
        let rights = nodes.filter(n => n.side !== 'left'); // anything not explicitly 'left' goes 'right'

        let leftY = 0;       // Tracks vertical height of the left column
        let maxLeftW = 0;    // Tracks maximum horizontal width needed by the left column
        let leftItems = [];  // Stores calculated position data for left nodes
        
        // Calculate metrics for all left-branching nodes
        for (let n of lefts) {
            // Recursively calculate the space required by this node's children
            let childBlock = computeSpine(n.children);
            
            // Base height is just the node itself
            let h = NODE_HEIGHT;
            
            // If the node has children, add their height plus a vertical gap
            if (childBlock.height > 0) {
                h += VERT_GAP + childBlock.height;
            }
            
            // Base width is just the node width
            let w = NODE_WIDTH;
            
            // If the node has children, the width expands to accommodate the widest child branch
            // 20px is the indent where the sub-spine starts dropping from the parent node
            if (childBlock.leftW > 0 || childBlock.rightW > 0) {
                w = Math.max(NODE_WIDTH, 20 + Math.max(childBlock.leftW, childBlock.rightW) + SPINE_X_OFFSET);
            }
            
            // Store the calculated metrics for this specific node
            leftItems.push({ node: n, y: leftY, h, w, childBlock });
            
            // Update the maximum width required by the entire left column
            maxLeftW = Math.max(maxLeftW, w);
            
            // Increment the Y position for the next node in the column
            leftY += h + VERT_GAP;
        }

        let rightY = 0;
        let maxRightW = 0;
        let rightItems = [];
        for (let n of rights) {
            let childBlock = computeSpine(n.children);
            let h = NODE_HEIGHT;
            if (childBlock.height > 0) {
                h += VERT_GAP + childBlock.height;
            }
            let w = NODE_WIDTH;
            if (childBlock.leftW > 0 || childBlock.rightW > 0) {
                w = Math.max(NODE_WIDTH, 20 + Math.max(childBlock.leftW, childBlock.rightW) + SPINE_X_OFFSET);
            }
            rightItems.push({ node: n, y: rightY, h, w, childBlock });
            maxRightW = Math.max(maxRightW, w);
            rightY += h + VERT_GAP;
        }

        return {
            height: Math.max(leftY, rightY) - (Math.max(leftY, rightY) > 0 ? VERT_GAP : 0),
            leftW: maxLeftW,
            rightW: maxRightW,
            leftItems,
            rightItems
        };
    }

    // Helper: Convert metrics into absolute SVG coordinates
    // This recursive function uses the pre-calculated bounding boxes to place nodes on the screen top-down
    function placeSpine(block, spineX, startY) {
        // If this block is empty, do nothing
        if (block.height === 0) return;

        // Tracks how far down the central vertical line needs to be drawn
        let maxConnectorY = startY;

        // Place all nodes on the left side of this spine
        for (let item of block.leftItems) {
            // X coordinate: Spine Center - Connector Length - Node Width
            let nx = spineX - SPINE_X_OFFSET - NODE_WIDTH;
            // Y coordinate: Spine Start Y + the pre-calculated relative Y position
            let ny = startY + item.y;
            
            // Add node to the global rendering array
            svgNodes.push({ ...item.node, x: nx, y: ny, width: NODE_WIDTH, height: NODE_HEIGHT });
            
            // Draw horizontal connector line from the spine to the middle of the node
            let connY = ny + NODE_HEIGHT/2;
            svgEdges.push({ x1: spineX, y1: connY, x2: nx + NODE_WIDTH, y2: connY });
            
            // Update the lowest point the spine line must reach
            if (connY > maxConnectorY) maxConnectorY = connY;

            // If this node has its own children, place their sub-spine
            if (item.childBlock.height > 0) {
                // The sub-spine for a left node drops from the right side of its bottom edge (20px indent)
                let subSpineX = nx + NODE_WIDTH - 20; 
                
                // Draw a short vertical connector from the node's bottom edge down to the start of the sub-spine
                svgEdges.push({ x1: subSpineX, y1: ny + NODE_HEIGHT, x2: subSpineX, y2: ny + NODE_HEIGHT + VERT_GAP });
                
                // Recursively place the child block
                placeSpine(item.childBlock, subSpineX, ny + NODE_HEIGHT + VERT_GAP);
            }
        }

        // Place all nodes on the right side of this spine
        for (let item of block.rightItems) {
            // X coordinate: Spine Center + Connector Length
            let nx = spineX + SPINE_X_OFFSET;
            // Y coordinate: Spine Start Y + the pre-calculated relative Y position
            let ny = startY + item.y;
            
            // Add node to the global rendering array
            svgNodes.push({ ...item.node, x: nx, y: ny, width: NODE_WIDTH, height: NODE_HEIGHT });
            
            // Draw horizontal connector line from the spine to the middle of the node
            let connY = ny + NODE_HEIGHT/2;
            svgEdges.push({ x1: spineX, y1: connY, x2: nx, y2: connY });
            
            // Update the lowest point the spine line must reach
            if (connY > maxConnectorY) maxConnectorY = connY;

            // If this node has its own children, place their sub-spine
            if (item.childBlock.height > 0) {
                // The sub-spine for a right node drops from the left side of its bottom edge (20px indent)
                let subSpineX = nx + 20;
                
                // Draw a short vertical connector from the node's bottom edge down to the start of the sub-spine
                svgEdges.push({ x1: subSpineX, y1: ny + NODE_HEIGHT, x2: subSpineX, y2: ny + NODE_HEIGHT + VERT_GAP });
                
                // Recursively place the child block
                placeSpine(item.childBlock, subSpineX, ny + NODE_HEIGHT + VERT_GAP);
            }
        }

        // Draw the vertical line for this spine stopping exactly at the lowest connector
        svgEdges.push({ x1: spineX, y1: startY, x2: spineX, y2: maxConnectorY });
    }

    // Generate Layout
    if (data) {
        const children = data.children || [];
        // 1. Staff Spine Calculations
        // Filter children of the root: those with direction 'vertical' go to the vertical spine
        const staffNodes = children.filter(c => c.direction !== 'horizontal');
        // Those with direction 'horizontal' are rendered horizontally
        const directorNodes = children.filter(c => c.direction === 'horizontal');

        const staffBlock = computeSpine(staffNodes);
        
        // 2. Director Blocks Calculations
        // Calculate the bounding boxes for all directors horizontally to ensure they don't overlap
        const dirBlocks = directorNodes.map(dir => {
            // Get the bounding block for this director's sub-tree
            const block = computeSpine(dir.children || []);
            
            let spineOffsetX = 0;
            // Balance logic: If a director only has nodes on the right side (pure-right), 
            // the spine drops from the left edge of the director node rather than the center.
            // This centers the entire block of children visually under the director header.
            if (block.leftW === 0 && block.rightW > 0) {
                spineOffsetX = -55; // Offset left: -(DIRECTOR_WIDTH/2 - 20)
            } 
            // Conversely, if pure-left, the spine drops from the right edge
            else if (block.rightW === 0 && block.leftW > 0) {
                spineOffsetX = 55;  // Offset right
            }

            // Calculate how much horizontal space this entire director column needs on the left and right sides
            // The max() ensures we always reserve at least enough space for the director's header box itself
            let reqLeft = Math.max(DIRECTOR_WIDTH/2, (block.leftW > 0 ? block.leftW + SPINE_X_OFFSET : 0) - spineOffsetX);
            let reqRight = Math.max(DIRECTOR_WIDTH/2, (block.rightW > 0 ? block.rightW + SPINE_X_OFFSET : 0) + spineOffsetX);
            
            // Return everything needed to place this director column later
            return { dir, block, reqLeft, reqRight, totalW: reqLeft + reqRight, spineOffsetX };
        });

        // 3. Placing elements
        let totalDirWidth = dirBlocks.reduce((sum, db) => sum + db.totalW, 0) + (dirBlocks.length - 1) * HORIZ_GAP;
        
        // Determine global X center to balance the layout
        let centerX = Math.max(totalDirWidth / 2, staffBlock.leftW + SPINE_X_OFFSET + 50);
        let currentY = 20; // top padding

        // Chairman & CEO
        svgNodes.push({ ...data, x: centerX - CEO_WIDTH/2, y: currentY, width: CEO_WIDTH, height: CEO_HEIGHT });
        let ceoBottom = currentY + CEO_HEIGHT;
        
        // Staff Spine Start
        let staffSpineTop = ceoBottom + 20;

        // Place Staff Spine
        placeSpine(staffBlock, centerX, staffSpineTop);
        let staffBottom = staffSpineTop + staffBlock.height;

        // Director Bus Line Y-coordinate
        let busLineY = staffBottom + 30;
        
        // Draw one continuous central vertical line from CEO bottom all the way to the Director Bus Line
        svgEdges.push({ x1: centerX, y1: ceoBottom, x2: centerX, y2: busLineY });

        // Place Directors
        let currentX = centerX - totalDirWidth / 2;
        let firstDirCenterX = 0;
        let lastDirCenterX = 0;

        for (let i = 0; i < dirBlocks.length; i++) {
            let db = dirBlocks[i];
            let dirCenterX = currentX + db.reqLeft;
            
            if (i === 0) firstDirCenterX = dirCenterX;
            if (i === dirBlocks.length - 1) lastDirCenterX = dirCenterX;

            let dirY = busLineY + 20;
            // Vertical connection from bus line to Director
            svgEdges.push({ x1: dirCenterX, y1: busLineY, x2: dirCenterX, y2: dirY });

            // Place Director Node
            svgNodes.push({ ...db.dir, x: dirCenterX - DIRECTOR_WIDTH/2, y: dirY, width: DIRECTOR_WIDTH, height: DIRECTOR_HEIGHT });

            // Place Director's Sub-Spine
            if (db.block.height > 0) {
                let spineStartY = dirY + DIRECTOR_HEIGHT;
                let actualSpineX = dirCenterX + db.spineOffsetX;

                // Straight vertical connection from the (possibly shifted) point on the director's bottom edge
                svgEdges.push({ x1: actualSpineX, y1: spineStartY, x2: actualSpineX, y2: spineStartY + 15 });
                
                placeSpine(db.block, actualSpineX, spineStartY + 15);
            }

            currentX += db.totalW + HORIZ_GAP;
        }

        // Draw horizontal Bus Line
        if (dirBlocks.length > 1) {
            svgEdges.push({ x1: firstDirCenterX, y1: busLineY, x2: lastDirCenterX, y2: busLineY });
        }

        // 4. Render everything to the SVG element
        const svg = document.getElementById('orgChart');

        // Dynamically calculate SVG dimensions based on content bounding box
        let minSvgX = Math.min(...svgNodes.map(n => n.x), ...svgEdges.map(e => Math.min(e.x1, e.x2)));
        let maxSvgX = Math.max(...svgNodes.map(n => n.x + n.width), ...svgEdges.map(e => Math.max(e.x1, e.x2)));
        let maxSvgY = Math.max(...svgNodes.map(n => n.y + n.height), ...svgEdges.map(e => Math.max(e.y1, e.y2)));

        let padding = 40;
        let baseSvgWidth = maxSvgX + padding * 2;
        let baseSvgHeight = maxSvgY + padding * 2;

        svg.setAttribute('viewBox', `0 0 ${baseSvgWidth} ${baseSvgHeight}`);
        
        let zoomLevel = 1;
        let initialZoom = 1;

        // Calculate initial zoom to fit exactly inside the container width (allow vertical scrolling)
        const container = document.getElementById('chartContainer');
        const containerWidth = container.clientWidth - 40; // 40px padding for safety

        initialZoom = containerWidth / baseSvgWidth;
        if (initialZoom > 1) initialZoom = 1; // Don't scale up if it already fits
        
        zoomLevel = initialZoom;

        window.applyZoom = function() {
            svg.setAttribute('width', baseSvgWidth * zoomLevel);
            svg.setAttribute('height', baseSvgHeight * zoomLevel);
        }

        window.zoomIn = function() {
            zoomLevel += 0.15;
            window.applyZoom();
        }

        window.zoomOut = function() {
            zoomLevel = Math.max(0.1, zoomLevel - 0.15);
            window.applyZoom();
        }

        window.resetZoom = function() {
            zoomLevel = initialZoom;
            window.applyZoom();
        }

        // Apply initial fit-to-screen zoom
        window.applyZoom();
        
        let shiftX = minSvgX < padding ? padding - minSvgX : padding;
        
        const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
        g.setAttribute('transform', `translate(${shiftX}, ${padding})`);

        // Render Edges
        svgEdges.forEach(edge => {
            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('d', `M ${edge.x1} ${edge.y1} L ${edge.x2} ${edge.y2}`);
            path.setAttribute('fill', 'none');
            path.setAttribute('stroke', '#666666'); // Darker grey for solid visible connectors
            path.setAttribute('stroke-width', '1.5');
            g.appendChild(path);
        });

        // Helper to format text lines (for word wrapping inside SVG rects)
        function createText(textStr, x, y, textColor, fontSize, isBold, maxChars) {
            // Create the parent SVG text element
            const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
            text.setAttribute('x', x);
            text.setAttribute('y', y);
            text.setAttribute('text-anchor', 'middle'); // Centers text horizontally at 'x'
            text.setAttribute('dominant-baseline', 'middle'); // Centers text vertically at 'y'
            text.setAttribute('font-size', fontSize);
            if (isBold) text.setAttribute('font-weight', 'bold');
            text.setAttribute('fill', textColor);
            
            // Smart word wrapping algorithm
            const words = textStr.split(' ');
            let lines = [];
            let currentLine = words[0] || '';
            
            // Group words into lines, ensuring no line exceeds the maxChars limit
            for (let i = 1; i < words.length; i++) {
                if (currentLine.length + words[i].length + 1 <= maxChars) {
                    currentLine += " " + words[i]; // Add word to current line
                } else {
                    lines.push(currentLine);       // Push completed line
                    currentLine = words[i];        // Start new line
                }
            }
            if (currentLine) {
                lines.push(currentLine); // Push the final remaining line
            }
            
            // If the text perfectly fits on one line, render it directly and return
            if (lines.length === 1) {
                text.textContent = lines[0];
                return text;
            }
            
            // If text wraps to multiple lines, we must manually adjust their vertical offsets (<tspan dy>)
            const lineHeight = 1.2; // Line height in 'em' units
            
            // Calculate the total height of all lines combined
            const totalHeight = (lines.length - 1) * lineHeight;
            
            // Calculate the starting offset so the entire block remains vertically centered in the box
            const startDy = -(totalHeight / 2);
            
            // Create a <tspan> for each line
            lines.forEach((line, index) => {
                const tspan = document.createElementNS('http://www.w3.org/2000/svg', 'tspan');
                tspan.setAttribute('x', x); // Reset horizontal position for each new line
                
                if (index === 0) {
                    // First line shifts up by the starting offset
                    tspan.setAttribute('dy', `${startDy}em`);
                } else {
                    // Subsequent lines shift down relative to the previous line
                    tspan.setAttribute('dy', `${lineHeight}em`);
                }
                
                tspan.textContent = line;
                text.appendChild(tspan);
            });
            
            return text;
        }

        // Render Nodes
        svgNodes.forEach(node => {
            const group = document.createElementNS('http://www.w3.org/2000/svg', 'g');
            
            const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
            rect.setAttribute('x', node.x);
            rect.setAttribute('y', node.y);
            rect.setAttribute('width', node.width);
            rect.setAttribute('height', node.height);
            rect.setAttribute('rx', '4'); // slightly rounded corners
            
            let bgColor = COLORS[node.type] || COLORS['Services/Others'];
            rect.setAttribute('fill', bgColor);
            
            // Check dynamic border style from database
            let borderConf = BORDER_STYLES[node.type] || { style: 'solid', color: '#dddddd' };
            rect.setAttribute('stroke', borderConf.color);
            
            if (borderConf.style === 'dashed') {
                rect.setAttribute('stroke-dasharray', '4,4');
                rect.setAttribute('stroke-width', '1.5');
            } else {
                rect.setAttribute('stroke-width', '1');
                rect.setAttribute('filter', 'drop-shadow(1px 1px 2px rgba(0,0,0,0.15))'); // slight drop shadow like PPT
            }

            let tColor = TEXT_COLORS[node.type] || '#333333';

            let fontSize = 11;
            let isBold = true;
            let maxChars = 19;

            if (node.name === 'Chairman & CEO') {
                fontSize = 17;
                maxChars = 30;
            } else if (node.direction === 'horizontal') {
                fontSize = 12.5; // Slightly reduced to ensure it fits in 165px box
                maxChars = 21;   // Wrap earlier to prevent bleed
            } else if (node.name.length > 25) {
                // Shrink font for very long names to ensure they fit properly on 2 lines
                fontSize = 9.5;
                maxChars = 22;
            }

            const text = createText(node.name, node.x + node.width / 2, node.y + node.height / 2, tColor, fontSize, isBold, maxChars);

            group.appendChild(rect);
            group.appendChild(text);
            g.appendChild(group);
        });

        svg.appendChild(g);
    }
</script>

</body>
</html><?php /**PATH D:\laravel_projects\cpdocs\resources\views/org-chart/index.blade.php ENDPATH**/ ?>