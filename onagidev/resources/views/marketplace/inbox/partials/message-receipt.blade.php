@php
    /** @var \App\Models\Message $message */
    use App\Enums\MessageReceiptStatus;

    $status = $message->receiptStatusForSender();
    $title = match ($status) {
        MessageReceiptStatus::Read => 'Read',
        MessageReceiptStatus::Delivered => 'Delivered',
        default => 'Sent',
    };

    $waSingle = 'M15.01 3.316l-.478-.372a.365.365 0 0 0-.514.063L8.666 9.879a.32.32 0 0 1-.484.033l-.358-.325a.319.319 0 0 0-.484.032l-.378.483a.418.418 0 0 0 .036.541l1.32 1.266c.143.14.361.125.484-.033l6.272-8.048a.366.366 0 0 0-.064-.512z';
    $waDouble = 'M15.01 3.316l-.478-.372a.365.365 0 0 0-.514.063L8.666 9.879a.32.32 0 0 1-.484.033l-.358-.325a.319.319 0 0 0-.484.032l-.378.483a.418.418 0 0 0 .036.541l1.32 1.266c.143.14.361.125.484-.033l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.514.063L4.566 9.879a.32.32 0 0 1-.484.033L1.891 7.769a.366.366 0 0 0-.515.063L.943 9.17a.416.416 0 0 0 .045.536l3.235 3.118a.32.32 0 0 0 .484-.034l6.272-8.048a.365.365 0 0 0-.063-.51z';
@endphp
<span
    class="mp-msg-receipt mp-msg-receipt--{{ $status->value }}"
    data-receipt-status="{{ $status->value }}"
    title="{{ $title }}"
    aria-label="Message {{ strtolower($title) }}"
>
    <svg class="mp-msg-receipt-icon mp-msg-receipt-icon--single" viewBox="0 0 16 15" width="16" height="15" aria-hidden="true">
        <path fill="currentColor" d="{{ $waSingle }}"/>
    </svg>
    <svg class="mp-msg-receipt-icon mp-msg-receipt-icon--double" viewBox="0 0 16 15" width="16" height="15" aria-hidden="true">
        <path fill="currentColor" d="{{ $waDouble }}"/>
    </svg>
</span>