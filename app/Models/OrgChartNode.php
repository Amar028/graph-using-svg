<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrgChartNode extends Model
{
    protected $table = 'org_chart_nodes';

    protected $fillable = [
        'parent_id',
        'node_type_id',
        'name',
        'slug',
        'side',
        'direction',
        'is_leaf'
    ];

    protected $casts = [
        'is_leaf' => 'boolean'
    ];

    /**
     * Parent node.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(OrgChartNode::class, 'parent_id');
    }

    /**
     * Immediate children nodes.
     */
    public function children(): HasMany
    {
        return $this->hasMany(OrgChartNode::class, 'parent_id');
    }

    /**
     * Dynamic styling properties.
     */
    public function nodeType(): BelongsTo
    {
        return $this->belongsTo(OrgChartNodeType::class, 'node_type_id');
    }
}
