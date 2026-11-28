<form
    method="post"
    action="{{ route('marketplace.inbox.messages.store', $conversation) }}"
    class="mp-inbox-compose"
    enctype="multipart/form-data"
    id="mpInboxComposeForm"
>
    @csrf

  <div class="mp-inbox-compose-preview" id="mpInboxComposePreview" hidden></div>

    <div class="mp-inbox-compose-bar">
        <div class="mp-inbox-compose-attach-wrap">
            <button
                type="button"
                class="mp-inbox-compose-icon-btn"
                id="mpInboxAttachToggle"
                aria-label="Attach file"
                aria-expanded="false"
                aria-controls="mpInboxAttachMenu"
            >
                <i data-lucide="paperclip" aria-hidden="true"></i>
            </button>
            <div
                id="mpInboxAttachMenu"
                class="mp-inbox-attach-menu"
                role="menu"
                hidden
            >
                <button type="button" class="mp-inbox-attach-menu-item" data-inbox-pick="document" role="menuitem">
                    <i data-lucide="file-text" aria-hidden="true"></i>
                    Document
                </button>
                <button type="button" class="mp-inbox-attach-menu-item" data-inbox-pick="image" role="menuitem">
                    <i data-lucide="image" aria-hidden="true"></i>
                    Photo &amp; image
                </button>
            </div>
        </div>

        <input
            type="file"
            name="attachments[]"
            id="mpInboxFileQueue"
            class="mp-sr-only"
            multiple
            tabindex="-1"
        >
        <input type="file" id="mpInboxPickDocument" class="mp-sr-only" tabindex="-1" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.csv,application/pdf,application/msword">
        <input type="file" id="mpInboxPickImage" class="mp-sr-only" tabindex="-1" accept="image/jpeg,image/png,image/gif,image/webp" multiple>
        <input type="file" id="mpInboxPickCamera" class="mp-sr-only" tabindex="-1" accept="image/*" capture="environment" multiple>

        <label for="mpInboxComposeInput" class="mp-sr-only">Type a message</label>
        <input
            type="text"
            id="mpInboxComposeInput"
            name="body"
            class="mp-inbox-compose-input"
            value="{{ old('body') }}"
            placeholder="Type a message"
            autocomplete="off"
            maxlength="2000"
        >

        <button
            type="button"
            class="mp-inbox-compose-icon-btn"
            id="mpInboxCameraBtn"
            aria-label="Take or upload a photo"
        >
            <i data-lucide="camera" aria-hidden="true"></i>
        </button>

        <button
            type="submit"
            class="mp-inbox-compose-send"
            id="mpInboxSendBtn"
            aria-label="Send message"
            disabled
        >
            <i data-lucide="send" aria-hidden="true"></i>
        </button>
    </div>

    @error('body')<p class="mp-field-error">{{ $message }}</p>@enderror
    @error('attachments')<p class="mp-field-error">{{ $message }}</p>@enderror
    @error('attachments.*')<p class="mp-field-error">{{ $message }}</p>@enderror
</form>