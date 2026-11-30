<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\MessageAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InboxAttachmentController extends Controller
{
    public function show(Request $request, MessageAttachment $attachment): StreamedResponse
    {
        $attachment->loadMissing('message.conversation');
        $conversation = $attachment->message?->conversation;
        $user = $request->user();

        if (! $conversation || ! $user || ! $conversation->includesUser($user)) {
            abort(403);
        }

        $disk = $attachment->storageDisk();
        if (! Storage::disk($disk)->exists($attachment->path)) {
            abort(404);
        }

        $disposition = $attachment->isImage() ? 'inline' : 'attachment';
        $filename = str_replace(['"', "\r", "\n"], '', $attachment->original_name);

        return Storage::disk($disk)->response(
            $attachment->path,
            $filename,
            [
                'Content-Type' => $attachment->mime,
                'Content-Disposition' => $disposition.'; filename="'.$filename.'"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
}