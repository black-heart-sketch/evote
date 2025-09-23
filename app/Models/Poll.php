<?php

namespace App\Models;

use App\Models\Candidate;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'created_by',
        'status',
        'is_active',
        'max_votes_per_voter'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    // Election Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_ACTIVE = 'active';
    const STATUS_CLOSED = 'closed';
    const STATUS_CANCELLED = 'cancelled';

    public function isActive()
    {
        return $this->is_active && $this->status === self::STATUS_ACTIVE;
    }

    public function isUpcoming()
    {
        return $this->start_date->startOfDay() > now();
    }

    public function isOngoing()
    {
        return $this->start_date->startOfDay() <= now() && $this->end_date->endOfDay() >= now() && $this->isActive();
    }

    public function isEnded()
    {
        return $this->end_date->endOfDay() < now() || $this->status === self::STATUS_CLOSED;
    }

    public function getWinner()
    {
        if (!$this->isEnded()) {
            return null;
        }

        return $this->candidates()
            ->withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->first();
    }

    public function getResults()
    {
        return $this->candidates()
            ->withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->get();
    }

    public function canVote(User $user)
    {
        if (!$this->isOngoing()) {
            return false;
        }

        $voteCount = $this->votes()->where('voter_id', $user->id)->count();
        return $voteCount < ($this->max_votes_per_voter ?? 1);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'poll_candidate');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // Scopes
    public function scopeActiveToday($query)
    {
        $today = now()->toDateString();
        return $query->where('status', self::STATUS_ACTIVE)
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today);
    }
}