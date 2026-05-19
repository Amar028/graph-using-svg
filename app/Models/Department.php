<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'permission_path',
        'department_type_id',
        'is_leaf',
        'is_active',
        'hidden_at',
    ];

    protected $casts = [
        'is_leaf' => 'boolean',
        'is_active' => 'boolean',
        'hidden_at' => 'datetime',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    public function activeChildren(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function departmentType(): BelongsTo
    {
        return $this->belongsTo(DepartmentType::class);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($department) {
            if (empty($department->slug)) {
                $department->slug = Str::slug($department->name);
            }
            $department->permission_path = $department->generatePermissionPath();
        });

        static::updating(function ($department) {
            if ($department->isDirty('parent_id')) {
                $department->generatePermissionPath();
                $department->rebuildChildrenPaths();
            }
        });
    }

    public function generatePermissionPath(bool $save = false): string
    {
        $parts = [];
        $parent = $this->parent;
        while ($parent) {
            $parts[] = $parent->slug;
            $parent = $parent->parent;
        }
        
        $parts[] = $this->slug;
        $this->permission_path = 'org.' . implode('.', $parts);
        
        if ($save) {
            $this->save();
        }
        
        return $this->permission_path;
    }

    public function rebuildChildrenPaths(): void
    {
        $descendants = static::where('permission_path', 'like', $this->permission_path . '.%')
            ->orderByRaw('LENGTH(permission_path)')
            ->get();

        foreach ($descendants as $descendant) {
            $descendant->generatePermissionPath(true);
        }
    }

    public function hide(): void
    {
        $this->is_active = false;
        $this->hidden_at = now();
        $this->save();

        static::where('permission_path', 'like', $this->permission_path . '.%')
            ->where('is_active', true)
            ->update([
                'is_active' => false,
                'hidden_at' => now(),
            ]);
    }

    public function restore(): void
    {
        $this->is_active = true;
        $this->hidden_at = null;
        $this->save();
    }

    public function moveTo(?int $parentId): void
    {
        $this->parent_id = $parentId;
        $this->generatePermissionPath(true);
        $this->rebuildChildrenPaths();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function getBreadcrumbAttribute(): array
    {
        $path = [];
        $current = $this;
        while ($current) {
            array_unshift($path, $current);
            $current = $current->parent;
        }
        return $path;
    }
}