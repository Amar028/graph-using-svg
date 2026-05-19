<?php

namespace App\Livewire;

use App\Helpers\FinancialYearHelper;
use App\Models\Department;
use App\Models\Document;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class FolderBrowser extends Component
{
    use WithFileUploads;

    public $currentDepartmentId = null;
    public $currentFinancialYear = null;
    public $breadcrumb = [];
    public $uploadFile;
    public $uploadTitle;
    public $items = [];

    protected $queryString = ['currentDepartmentId', 'currentFinancialYear'];

    protected $listeners = ['refresh' => '$refresh'];

    public function mount(): void
    {
        $this->updateBreadcrumb();
    }

    public function selectDepartment(int $departmentId): void
    {
        $department = Department::findOrFail($departmentId);

        if (!$this->canRead($department->permission_path)) {
            $this->addError('access', 'You do not have permission to access this department.');
            return;
        }

        if ($department->is_leaf && !$department->is_active) {
            $this->addError('access', 'This department is no longer available.');
            return;
        }

        $this->currentDepartmentId = $departmentId;
        $this->currentFinancialYear = null;
        $this->updateBreadcrumb();
    }

    public function selectFinancialYear(string $fy): void
    {
        $this->currentFinancialYear = $fy;
        $this->updateBreadcrumb();
    }

    public function goToBreadcrumb(int $index): void
    {
        if ($index === 0) {
            $this->currentDepartmentId = null;
            $this->currentFinancialYear = null;
        } elseif ($index < count($this->breadcrumb) - 1) {
            $item = $this->breadcrumb[$index];
            if (isset($item['department_id'])) {
                $this->currentDepartmentId = $item['department_id'];
                $this->currentFinancialYear = null;
            }
        }
        $this->updateBreadcrumb();
    }

    public function goHome(): void
    {
        $this->currentDepartmentId = null;
        $this->currentFinancialYear = null;
        $this->updateBreadcrumb();
    }

    private function updateBreadcrumb(): void
    {
        $items = [['name' => 'Home', 'type' => 'home', 'index' => 0]];

        if ($this->currentDepartmentId) {
            $department = Department::find($this->currentDepartmentId);
            if ($department) {
                $path = [];
                $breadcrumbIndex = 1;
                $current = $department;
                while ($current) {
                    if ($current->is_active) {
                        $path[] = [
                            'name' => $current->name,
                            'department_id' => $current->id,
                            'type' => 'department',
                            'index' => $breadcrumbIndex
                        ];
                        $breadcrumbIndex++;
                    }
                    $current = $current->parent;
                }
                $items = array_merge($items, $path);
            }
        }

        if ($this->currentFinancialYear) {
            $items[] = [
                'name' => $this->currentFinancialYear,
                'type' => 'financial_year',
                'index' => count($items)
            ];
        }

        $this->breadcrumb = $items;
    }

    private function getUserPermissions(): array
    {
        $cacheKey = 'user_permissions_' . auth()->id();
        
        return Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return auth()->user()->getAllPermissions()
                ->pluck('name')
                ->toArray();
        });
    }

    private function canRead(string $path): bool
    {
        $perms = $this->getUserPermissions();
        $prefix = "r.{$path}.";
        $writePrefix = "rw.{$path}.";
        
        foreach ($perms as $perm) {
            if (str_starts_with($perm, $prefix) || str_starts_with($perm, $writePrefix)) {
                return true;
            }
        }
        return false;
    }

    private function canWrite(string $path): bool
    {
        $perms = $this->getUserPermissions();
        $prefix = "rw.{$path}.";
        
        foreach ($perms as $perm) {
            if (str_starts_with($perm, $prefix)) {
                return true;
            }
        }
        return false;
    }

    private function filterByPermission($departments): array
    {
        return $departments->filter(function ($dept) {
            return $this->canRead($dept->permission_path);
        })->values()->all();
    }

    public function uploadDocument(): void
    {
        $this->validate([
            'uploadFile' => 'required|file|max:10240',
            'uploadTitle' => 'required|string|max:255',
        ]);

        if (!$this->currentDepartmentId || !$this->currentFinancialYear) {
            $this->addError('upload', 'Select a department and financial year first.');
            return;
        }

        $department = Department::find($this->currentDepartmentId);
        if (!$department || !$this->canWrite($department->permission_path)) {
            $this->addError('upload', 'No write permission.');
            return;
        }

        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $this->uploadFile->getClientOriginalName());
        $path = $this->uploadFile->storeAs('documents', $fileName, 'public');

        Document::create([
            'title' => $this->uploadTitle,
            'file_path' => $path,
            'department_id' => $this->currentDepartmentId,
            'financial_year' => $this->currentFinancialYear,
            'uploaded_by' => auth()->id(),
        ]);

        $this->uploadFile = null;
        $this->uploadTitle = null;
        $this->dispatch('refresh');
    }

    public function deleteDocument(int $documentId): void
    {
        $document = Document::findOrFail($documentId);
        
        if (!$this->canWrite($document->department->permission_path)) {
            $this->addError('delete', 'No write permission.');
            return;
        }

        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        $this->dispatch('refresh');
    }

    public function render()
    {
        if (!$this->currentDepartmentId) {
            $departments = Department::active()
                ->root()
                ->with('parent')
                ->get();
            
            $this->items = collect($this->filterByPermission($departments))->map(function ($dept) {
                return [
                    'type' => 'department',
                    'id' => $dept->id,
                    'name' => $dept->name,
                    'is_leaf' => $dept->is_leaf,
                    'permission_path' => $dept->permission_path,
                ];
            })->all();
        } elseif (!$this->currentFinancialYear) {
            $department = Department::with('activeChildren')->find($this->currentDepartmentId);
            
            if (!$department) {
                $this->items = [];
                return view('livewire.folder-browser', ['items' => []]);
            }

            if ($department->is_leaf) {
                $fys = FinancialYearHelper::getFinancialYears(2019);
                $this->items = collect($fys)->map(function ($fy) {
                    return [
                        'type' => 'financial_year',
                        'name' => $fy,
                    ];
                })->all();
            } else {
                $this->items = collect($this->filterByPermission($department->activeChildren))->map(function ($dept) {
                    return [
                        'type' => 'department',
                        'id' => $dept->id,
                        'name' => $dept->name,
                        'is_leaf' => $dept->is_leaf,
                        'permission_path' => $dept->permission_path,
                    ];
                })->all();
            }
        } else {
            $documents = Document::where('department_id', $this->currentDepartmentId)
                ->where('financial_year', $this->currentFinancialYear)
                ->with('uploader')
                ->get();

            $department = Department::find($this->currentDepartmentId);
            $canWrite = $department && $this->canWrite($department->permission_path);

            $this->items = $documents->map(function ($doc) use ($canWrite) {
                return [
                    'type' => 'document',
                    'id' => $doc->id,
                    'title' => $doc->title,
                    'file_path' => $doc->file_path,
                    'uploaded_by' => $doc->uploader?->name ?? 'Unknown',
                    'created_at' => $doc->created_at,
                    'can_delete' => $canWrite,
                ];
            })->all();
        }

        return view('livewire.folder-browser', ['items' => $this->items]);
    }
}