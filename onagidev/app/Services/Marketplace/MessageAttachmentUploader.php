<?php

namespace App\Services\Marketplace;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAttachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MessageAttachmentUploader
{
    public function maxFiles(): int
    {
        return 5;
    }

    /**
     * @param  list<UploadedFile>  $files
     * @return list<MessageAttachment>
     */
    public function attachMany(Conversation $conversation, Message $message, array $files): array
    {
        if (count($files) > $this->maxFiles()) {
            throw ValidationException::withMessages([
                'attachments' => 'You can attach up to '.$this->maxFiles().' files per message.',
            ]);
        }

        $stored = [];
        foreach ($files as $file) {
            $stored[] = $this->attachOne($conversation, $message, $file);
        }

        return $stored;
    }

    public function attachOne(Conversation $conversation, Message $message, UploadedFile $file): MessageAttachment
    {
        $kind = $this->kindForMime((string) $file->getMimeType());
        $maxKb = $kind === 'image' ? 10_240 : 15_360;

        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages([
                'attachments' => 'Each file must be under '.($maxKb >= 1024 ? ($maxKb / 1024).' MB' : $maxKb.' KB').'.',
            ]);
        }

        $path = $file->store(
            'marketplace/inbox/'.$conversation->id.'/'.$message->id,
            'local'
        );

        return MessageAttachment::query()->create([
            'message_id' => $message->id,
            'kind' => $kind,
            'path' => $path,
            'storage_disk' => 'local',
            'original_name' => $this->safeOriginalName($file),
            'mime' => (string) ($file->getMimeType() ?: 'application/octet-stream'),
            'size_bytes' => (int) $file->getSize(),
        ]);
    }

    private function kindForMime(string $mime): string
    {
        if (Str::startsWith($mime, 'image/')) {
            return 'image';
        }

        return 'document';
    }

    private function safeOriginalName(UploadedFile $file): string
    {
        $name = (string) $file->getClientOriginalName();
        $name = trim($name) !== '' ? $name : 'attachment';

        return Str::limit($name, 180, '');
    }
}