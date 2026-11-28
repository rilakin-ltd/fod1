<?php

namespace App\Models;

use App\Enums\MessageKind;
use App\Enums\MessageReceiptStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'kind',
        'body',
        'read_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'kind' => MessageKind::class,
            'read_at' => 'datetime',
            'delivered_at' => 'datetime',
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

        if (trim((string) $this->body) === '' && $this->relationLoaded('attachments') && $this->attachments->isNotEmpty()) {
            return 'Sent an attachment';
        }

        return (string) $this->body;
    }

    /**
     * @return HasMany<MessageAttachment, $this>
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(MessageAttachment::class);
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

    public function isDelivered(): bool
    {
        return $this->delivered_at !== null;
    }

    public function receiptStatusForSender(): MessageReceiptStatus
    {
        if ($this->read_at !== null) {
            return MessageReceiptStatus::Read;
        }

        if ($this->delivered_at !== null) {
            return MessageReceiptStatus::Delivered;
        }

        return MessageReceiptStatus::Sent;
    }
}