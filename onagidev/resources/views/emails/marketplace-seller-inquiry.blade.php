Hello,

You have a new enquiry on {{ config('marketplace.seo.site_name', 'LunaMart') }}.

From: {{ $buyer->name }} ({{ $buyer->email }})
@if ($listing)
Item: {{ $listing->title }}
Price: {{ $listing->formattedPrice() }}
View listing: {{ $productUrl }}
@else
Item: (listing unavailable)
@endif

Message:
{{ $message->body }}

@if ($message->relationLoaded('attachments') && $message->attachments->isNotEmpty())
Attachments: {{ $message->attachments->count() }} file(s) - open the chat to view.
@endif

Open this chat:
{{ $chatUrl }}

Inbox:
{{ $inboxUrl }}

- {{ config('marketplace.seo.site_name', 'LunaMart') }}