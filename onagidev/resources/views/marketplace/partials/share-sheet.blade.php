<div
    class="mp-share-sheet mp-overlay-root mp-overlay-root--sheet"
    id="mp-share-sheet"
    role="dialog"
    aria-modal="true"
    aria-labelledby="mp-share-sheet-title"
    hidden
>
    <div class="mp-share-sheet-backdrop mp-overlay-backdrop" data-share-sheet-close></div>
    <div class="mp-share-sheet-panel mp-overlay-panel">
        <header class="mp-share-sheet-header">
            <h2 id="mp-share-sheet-title" class="mp-share-sheet-title">Share</h2>
            <button type="button" class="mp-share-sheet-close" data-share-sheet-close aria-label="Close">&times;</button>
        </header>
        <p class="mp-share-sheet-preview" id="mp-share-sheet-preview" hidden></p>

        <div class="mp-share-sheet-section">
            <p class="mp-share-sheet-section-label">Quick share</p>
            <div class="mp-share-sheet-grid mp-share-sheet-grid--3">
                <button type="button" class="mp-share-option" data-share-action="copy">
                    <span class="mp-share-option-icon" aria-hidden="true"><i data-lucide="link"></i></span>
                    <span class="mp-share-option-label">Copy link</span>
                </button>
                <a href="#" class="mp-share-option mp-share-option--wa" data-share-action="whatsapp" target="_blank" rel="noopener noreferrer">
                    <span class="mp-share-option-icon mp-share-option-icon--wa" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </span>
                    <span class="mp-share-option-label">WhatsApp</span>
                </a>
                <a href="#" class="mp-share-option mp-share-option--wa" data-share-action="whatsapp-business" target="_blank" rel="noopener noreferrer">
                    <span class="mp-share-option-icon mp-share-option-icon--wab" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </span>
                    <span class="mp-share-option-label">WhatsApp Business</span>
                </a>
            </div>
        </div>

        <div class="mp-share-sheet-section" id="mp-share-social-section">
            <p class="mp-share-sheet-section-label">Social</p>
            <div class="mp-share-sheet-grid mp-share-sheet-grid--social">
                <a href="#" class="mp-share-option mp-share-option--compact" data-share-action="x" target="_blank" rel="noopener noreferrer">
                    <span class="mp-share-option-icon mp-share-option-icon--x" aria-hidden="true">𝕏</span>
                    <span class="mp-share-option-label">X</span>
                </a>
                <a href="#" class="mp-share-option mp-share-option--compact" data-share-action="facebook" target="_blank" rel="noopener noreferrer">
                    <span class="mp-share-option-icon mp-share-option-icon--fb" aria-hidden="true">f</span>
                    <span class="mp-share-option-label">Facebook</span>
                </a>
                <a href="#" class="mp-share-option mp-share-option--compact" data-share-action="linkedin" target="_blank" rel="noopener noreferrer">
                    <span class="mp-share-option-icon mp-share-option-icon--li" aria-hidden="true">in</span>
                    <span class="mp-share-option-label">LinkedIn</span>
                </a>
            </div>
        </div>

        <div class="mp-share-sheet-section">
            <p class="mp-share-sheet-section-label">More</p>
            <div class="mp-share-sheet-grid mp-share-sheet-grid--3">
                <a href="#" class="mp-share-option" data-share-action="telegram" target="_blank" rel="noopener noreferrer">
                    <span class="mp-share-option-icon mp-share-option-icon--tg" aria-hidden="true">
                        <i data-lucide="send"></i>
                    </span>
                    <span class="mp-share-option-label">Telegram</span>
                </a>
                <a href="#" class="mp-share-option" data-share-action="email">
                    <span class="mp-share-option-icon" aria-hidden="true"><i data-lucide="mail"></i></span>
                    <span class="mp-share-option-label">Email</span>
                </a>
                <button type="button" class="mp-share-option" data-share-action="native" id="mp-share-native-btn" hidden>
                    <span class="mp-share-option-icon" aria-hidden="true"><i data-lucide="smartphone"></i></span>
                    <span class="mp-share-option-label">More apps</span>
                </button>
                <a href="#" class="mp-share-option" data-share-action="sms" id="mp-share-sms-btn">
                    <span class="mp-share-option-icon" aria-hidden="true"><i data-lucide="message-square"></i></span>
                    <span class="mp-share-option-label">SMS</span>
                </a>
            </div>
        </div>

        <p class="mp-share-sheet-status" id="mp-share-sheet-status" role="status" hidden></p>
    </div>
</div>

@once
    @push('scripts')
        @include('marketplace.partials.share-sheet-script')
    @endpush
@endonce