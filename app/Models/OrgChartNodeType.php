<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrgChartNodeType extends Model
{
    protected $table = 'org_chart_node_types';

    protected $fillable = [
        'type_name',
        'bg_color',
        'text_color',
        'border_style',
        'border_color'
    ];

    /**
     * Nodes of this type.
     */
    public function nodes(): HasMany
    {
        return $this->hasMany(OrgChartNode::class, 'node_type_id');
    }
}
