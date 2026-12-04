<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Friendship extends Model
{
    public const PENDING = 'pending';
    public const ACCEPTED = 'accepted';

    protected $fillable = ['requester_id', 'addressee_id', 'status'];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function addressee()
    {
        return $this->belongsTo(User::class, 'addressee_id');
    }

    public function scopeAccepted(Builder $query): Builder
    {
        return $query->where('status', self::ACCEPTED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::PENDING);
    }

    // Semua hubungan yang melibatkan user ini
    public function scopeInvolving(Builder $query, int $userId): Builder
    {
        return $query->where(fn ($q) => $q->where('requester_id', $userId)->orWhere('addressee_id', $userId));
    }

    public function isAccepted(): bool
    {
        return $this->status === self::ACCEPTED;
    }

    // Pihak lain dari sudut pandang $userId
    public function other(int $userId): User
    {
        return $this->requester_id === $userId ? $this->addressee : $this->requester;
    }
}
