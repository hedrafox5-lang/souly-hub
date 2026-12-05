<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IvrNode extends Model
{
    protected $table = 'ivr_nodes';

    protected $fillable = [
        'ivr_tree_id',
        'parent_node_id',
        'dtmf_key',
        'title',
        'prompt_id',
        'action_type',
        'action_payload_json',
        'department_id',
        'timeout_seconds',
        'max_retries',
        'sort_order'
    ];

    protected $casts = [
        'action_payload_json' => 'array'
    ];

    public function ivrTree()
    {
        return $this->belongsTo(IvrTree::class, 'ivr_tree_id');
    }

    public function parentNode()
    {
        return $this->belongsTo(IvrNode::class, 'parent_node_id');
    }

    public function prompt()
    {
        return $this->belongsTo(IvrAudioPrompt::class, 'prompt_id');
    }

    public function department()
    {
        return $this->belongsTo(IvrDepartment::class, 'department_id');
    }
}
