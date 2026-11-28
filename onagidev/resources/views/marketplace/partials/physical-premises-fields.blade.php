<div id="mp-premises-fields" class="mp-premises-fields" hidden>
    <h2 class="mp-premises-title">Building &amp; shop location @include('marketplace.partials.required-mark')</h2>
    <p class="mp-field-hint">Search for your building or mall, or tap the map to drop a pin. Add floor and shop or stall number if applicable.</p>

    <div class="mp-field">
        <label for="premises_search">Find building on map</label>
        <div class="mp-premises-search-row">
            <input
                id="premises_search"
                type="search"
                class="mp-input"
                placeholder="e.g. Two Rivers Mall, Nakumatt CBD…"
                autocomplete="off"
            >
            <button type="button" class="mp-btn" id="premises_search_btn">Search</button>
        </div>
        <ul id="premises_search_results" class="mp-premises-results" hidden></ul>
    </div>

    <div id="mp-premises-map" class="mp-premises-map" role="application" aria-label="Map to pick building location"></div>
    <p class="mp-field-hint" id="premises_map_hint">Click the map to set your exact shop location.</p>

    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
    @error('latitude')<p class="mp-field-error">{{ $message }}</p>@enderror
    @error('longitude')<p class="mp-field-error">{{ $message }}</p>@enderror

    <div class="mp-field">
        <label for="building_name">Building or complex name @include('marketplace.partials.required-mark')</label>
        <input id="building_name" name="building_name" type="text" class="mp-input" value="{{ old('building_name') }}" maxlength="200">
        @error('building_name')<p class="mp-field-error">{{ $message }}</p>@enderror
    </div>
    <div class="mp-field">
        <label for="building_address">Street address (from map)</label>
        <input id="building_address" name="building_address" type="text" class="mp-input" value="{{ old('building_address') }}" maxlength="500">
        @error('building_address')<p class="mp-field-error">{{ $message }}</p>@enderror
    </div>
    <div class="mp-premises-grid">
        <div class="mp-field">
            <label for="floor">Floor (optional)</label>
            <input id="floor" name="floor" type="text" class="mp-input" value="{{ old('floor') }}" placeholder="e.g. Ground, 2, Mezzanine">
            @error('floor')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>
        <div class="mp-field" id="mp-shop-number-field">
            <label for="shop_number">
                Shop / stall / unit no.
                <span id="mp-shop-number-required-mark" class="mp-required-mark" hidden aria-hidden="true">*</span>
            </label>
            <input id="shop_number" name="shop_number" type="text" class="mp-input" value="{{ old('shop_number') }}" placeholder="e.g. G12, B-204">
            @error('shop_number')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>
    </div>
</div>