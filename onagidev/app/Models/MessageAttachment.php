<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MessageAttachment extends Model
{
    protected $fillable = [
        'message_id',
        'kind',
        'path',
        'storage_disk',
        'original_name',
        'mime',
        'size_bytes',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
        ];
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function isImage(): bool
    {
        return $this->kind === 'image';
    }

    public function storageDisk(): string
    {
        if (filled($this->storage_disk)) {
            return (string) $this->storage_disk;
        }

        if (Storage::disk('local')->exists($this->path)) {
            return 'local';
        }

        return 'public';
    }

    public function isPrivate(): bool
    {
        return $this->storageDisk() === 'local';
    }

    public function url(): string
    {
        if ($this->isPrivate()) {
            return route('marketplace.inbox.attachments.show', $this);
        }

        return Storage::disk('public')->url($this->path);
    }
}