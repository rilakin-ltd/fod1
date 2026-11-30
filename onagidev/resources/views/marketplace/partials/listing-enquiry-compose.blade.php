@props([
    'action' => '',
    'inputId' => 'mp-listing-enquiry-body',
    'formId' => 'mpListingEnquiryForm',
])

<div class="mp-listing-enquiry">
    <h2 class="mp-listing-enquiry-title">Send enquiry</h2>
    <form
        method="post"
        action="{{ $action }}"
        class="mp-inbox-compose"
        id="{{ $formId }}"
    >
        @csrf
        <div class="mp-inbox-compose-bar">
            <label for="{{ $inputId }}" class="mp-sr-only">Message to seller</label>
            <input
                type="text"
                id="{{ $inputId }}"
                name="body"
                class="mp-inbox-compose-input"
                value="{{ old('body') }}"
                placeholder="Is this item still available?"
                autocomplete="off"
                maxlength="2000"
                required
            >
            <button
                type="submit"
                class="mp-inbox-compose-send"
                id="{{ $formId }}-send"
                aria-label="Send enquiry"
                disabled
            >
                <i data-lucide="send" aria-hidden="true"></i>
            </button>
        </div>
        @error('body')<p class="mp-field-error">{{ $message }}</p>@enderror
        @error('message')<p class="mp-field-error">{{ $message }}</p>@enderror
    </form>
</div>

@once
    @push('scripts')
        <script{!! $cspScriptAttr ?? '' !!}>
        (function () {
            var form = document.getElementById('mpListingEnquiryForm');
            if (!form) {
                return;
            }
            var input = form.querySelector('.mp-inbox-compose-input');
            var sendBtn = form.querySelector('.mp-inbox-compose-send');
            function syncSendState() {
                if (!sendBtn) {
                    return;
                }
                sendBtn.disabled = !input || input.value.trim() === '';
            }
            if (input) {
                input.addEventListener('input', syncSendState);
                syncSendState();
            }
        })();
        </script>
    @endpush
@endonce