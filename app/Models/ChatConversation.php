<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatConversation extends Model
{
    use HasFactory;

    protected $fillable = ['user_one_id', 'user_two_id', 'last_message_at'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id')->orderBy('created_at');
    }

    public function hasParticipant(User $user): bool
    {
        return in_array($user->id, [$this->user_one_id, $this->user_two_id], true);
    }

    /**
     * The participant on the other side of this conversation from $user.
     */
    public function otherUser(User $user): ?User
    {
        if ($user->id === $this->user_one_id) {
            return $this->userTwo;
        }
        if ($user->id === $this->user_two_id) {
            return $this->userOne;
        }
        return null;
    }

    /**
     * Find or create the (single) conversation between two users, always
     * stored in a consistent order so lookups work regardless of who
     * started it.
     */
    public static function between(User $a, User $b): self
    {
        $ids = [$a->id, $b->id];
        sort($ids);

        return static::firstOrCreate([
            'user_one_id' => $ids[0],
            'user_two_id' => $ids[1],
        ]);
    }
}
