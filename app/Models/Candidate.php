<?php

namespace App\Models;

use App\Models\Poll;
use App\Models\Vote;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'name',
        'position',
        'party',
        'constituency',
        'slogan',
        'program',
        'campaign_description',
        'start_date',
        'end_date',
        'photo_path',
        'created_by',
        'candidate_manager_id',
        'approval_status',
        'approval_note',
        'approved_by',
        'approved_at'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function polls()
    {
        return $this->belongsToMany(Poll::class, 'poll_candidate');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function candidateManager()
    {
        return $this->belongsTo(User::class, 'candidate_manager_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}