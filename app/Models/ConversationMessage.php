<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $conversation_id
 * @property string|null $participant_type
 * @property int|null $participant_id
 * @property string $agent
 * @property string $role
 * @property string $content
 * @property string $attachments
 * @property string $steps
 * @property string $usage
 * @property string $meta
 * @property string $status
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Conversation $conversation
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereAttachments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereConversationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereMeta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereParticipantId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereParticipantType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereSteps($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConversationMessage whereUsage($value)
 *
 * @mixin \Eloquent
 */
class ConversationMessage extends Model
{
    protected $table = 'agent_conversation_messages';

    protected $keyType = 'string';

    public $incrementing = false;

    /**
     * @return BelongsTo<Conversation, $this>
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }
}
