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

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <nav class="breadcrumb">
        @foreach($breadcrumb as $index => $crumb)
            <div class="breadcrumb-item">
                @if($index > 0)
                    <span class="breadcrumb-separator">/</span>
                @endif
                @if(isset($crumb['index']) && $index === count($breadcrumb) - 1)
                    <span class="breadcrumb-current">{{ $crumb['name'] }}</span>
                @elseif(isset($crumb['index']))
                    <a href="#" class="breadcrumb-link" wire:click="goToBreadcrumb({{ $index }})">{{ $crumb['name'] }}</a>
                @else
                    <a href="#" class="breadcrumb-link" wire:click="goHome()">{{ $crumb['name'] }}</a>
                @endif
            </div>
        @endforeach
    </nav>

    @if($currentDepartmentId && $currentFinancialYear)
        @php
            $dept = \App\Models\Department::find($currentDepartmentId);
            $canWrite = $dept && (\Illuminate\Support\Facades\Auth::user()?->can("rw.{$dept->permission_path}.*") ?? false);
        @endphp
        @if($canWrite)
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
                @error('uploadFile') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
            </div>
        @endif
    @endif

    @if(count($items) === 0)
        <div class="empty-state">
            <div class="empty-state-icon">📂</div>
            <div>No items found</div>
            @if(!$currentDepartmentId)
                <div style="font-size: 13px; margin-top: 8px;">No departments available. Contact administrator.</div>
            @elseif($currentFinancialYear)
                <div style="font-size: 13px; margin-top: 8px;">No documents in this financial year.</div>
            @endif
        </div>
    @else
        <div class="items-grid">
            @foreach($items as $item)
                @if($item['type'] === 'department')
                    <div class="item-card department" wire:click="selectDepartment({{ $item['id'] }})">
                        <div class="item-icon">📁</div>
                        <div class="item-name">{{ $item['name'] }}</div>
                        <div class="item-meta">{{ $item['is_leaf'] ? 'Leaf' : 'Folder' }}</div>
                    </div>
                @elseif($item['type'] === 'financial_year')
                    <div class="item-card financial-year" wire:click="selectFinancialYear('{{ $item['name'] }}')">
                        <div class="item-icon">📅</div>
                        <div class="item-name">{{ $item['name'] }}</div>
                        <div class="item-meta">Financial Year</div>
                    </div>
                @elseif($item['type'] === 'document')
                    <div class="item-card document">
                        <div class="item-icon">📄</div>
                        <div class="item-name">{{ $item['title'] }}</div>
                        <div class="item-meta">By {{ $item['uploaded_by'] }} &bull; {{ $item['created_at']->format('M d, Y') }}</div>
                        <div class="item-actions">
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item['file_path']) }}" target="_blank">View</a>
                            @if($item['can_delete'] ?? false)
                                <button class="btn-delete" wire:click="deleteDocument({{ $item['id'] }})" onclick="return confirm('Delete this document?')">Delete</button>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>