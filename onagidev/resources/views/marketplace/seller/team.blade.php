@extends('marketplace.seller.layout')

@php
    $pageTitle = 'Shop team';
@endphp

@section('seller-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">Shop team</h1>
            <p class="mp-breadcrumb">
                Invite colleagues to manage listings, branding, and inbox for <strong>{{ $seller->display_name }}</strong>.
            </p>
        </div>
    </header>

    @if (session('status'))
        <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
    @endif

    <div class="mp-form-card">
        <h2 class="mp-account-section-title">People with access</h2>
        <ul class="mp-team-list">
            <li class="mp-team-row">
                <div>
                    <strong>{{ $seller->owner?->name ?? 'Owner' }}</strong>
                    <span class="mp-team-meta">{{ $seller->owner?->email }}</span>
                </div>
                <span class="mp-team-badge">Owner</span>
            </li>
            @foreach ($seller->members as $member)
                <li class="mp-team-row">
                    <div>
                        <strong>{{ $member->user?->name }}</strong>
                        <span class="mp-team-meta">{{ $member->user?->email }}</span>
                    </div>
                    <div class="mp-team-row-actions">
                        <span class="mp-team-badge">{{ $member->role->label() }}</span>
                        @if ($canManageTeam)
                            <form method="post" action="{{ route('marketplace.seller.team.destroy', $member) }}" onsubmit="return confirm('Remove this team member?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="mp-btn mp-btn-outline mp-btn-sm">Remove</button>
                            </form>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    @if ($canManageTeam)
        <form method="post" action="{{ route('marketplace.seller.team.store') }}" class="mp-form-card" style="margin-top:1rem;">
            @csrf
            <h2 class="mp-account-section-title">Invite someone</h2>
            <p class="mp-field-hint" style="margin-top:0;">
                They must already have a marketplace account. <strong>Manager</strong> can manage listings and shop branding; <strong>Editor</strong> can manage listings only.
            </p>
            <div class="mp-field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" class="mp-input" value="{{ old('email') }}" required placeholder="colleague@example.com">
                @error('email')<p class="mp-field-error">{{ $message }}</p>@enderror
            </div>
            <div class="mp-field">
                <label for="role">Role</label>
                <select id="role" name="role" class="mp-input" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
                @error('role')<p class="mp-field-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="mp-btn mp-btn-primary">Add to team</button>
        </form>
    @else
        <p class="mp-field-hint" style="margin-top:1rem;">Only the shop owner can invite or remove team members.</p>
    @endif
@endsection