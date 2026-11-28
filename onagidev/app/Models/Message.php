<?php

namespace App\Models;

use App\Enums\MessageKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'kind',
        'body',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'kind' => MessageKind::class,
            'read_at' => 'datetime',
        ];
    }

    public function isListingIntro(): bool
    {
        return $this->kind === MessageKind::ListingIntro;
    }

    public function inboxPreviewText(?Listing $listing = null): string
    {
        if ($this->isListingIntro()) {
            $title = $listing?->title ?? $this->conversation?->listing?->title ?? 'this listing';

            return 'Enquiry about: '.$title;
        }

        return $this->body;
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}