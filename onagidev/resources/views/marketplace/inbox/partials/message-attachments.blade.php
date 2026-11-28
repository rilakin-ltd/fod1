@php
    /** @var \App\Models\Message $message */
    $attachments = $message->attachments ?? collect();
@endphp
@if ($attachments->isNotEmpty())
    <div class="mp-thread-attachments">
        @foreach ($attachments as $attachment)
            @if ($attachment->isImage())
                <a href="{{ $attachment->url() }}" class="mp-thread-attachment-image" target="_blank" rel="noopener">
                    <img src="{{ $attachment->url() }}" alt="{{ $attachment->original_name }}" loading="lazy">
                </a>
            @else
                <a href="{{ $attachment->url() }}" class="mp-thread-attachment-doc" target="_blank" rel="noopener" download>
                    <i data-lucide="file-text" aria-hidden="true"></i>
                    <span>{{ $attachment->original_name }}</span>
                </a>
            @endif
        @endforeach
    </div>
@endif