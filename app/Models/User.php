<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cassettes()
    {
        return $this->hasMany(Cassette::class);
    }

    public function sentRequests()
    {
        return $this->hasMany(Friendship::class, 'requester_id');
    }

    public function receivedRequests()
    {
        return $this->hasMany(Friendship::class, 'addressee_id');
    }

    // Hubungan pertemanan yang sudah diterima
    public function acceptedFriendships(): Collection
    {
        return Friendship::accepted()->involving($this->id)->with(['requester', 'addressee'])->latest()->get();
    }

    public function isFriendWith(User $other): bool
    {
        return $this->id !== $other->id
            && Friendship::accepted()
                ->where(fn ($q) => $q
                    ->where(fn ($w) => $w->where('requester_id', $this->id)->where('addressee_id', $other->id))
                    ->orWhere(fn ($w) => $w->where('requester_id', $other->id)->where('addressee_id', $this->id)))
                ->exists();
    }
}
