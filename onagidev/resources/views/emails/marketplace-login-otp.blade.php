Hello{{ $user->name ? ' '.$user->name : '' }},

Your one-time sign-in code for {{ config('marketplace.seo.site_name', 'LunaMart') }} is:

{{ $code }}

This code expires in {{ $ttlMinutes }} minutes. If you did not try to sign in, you can ignore this email.

- {{ config('marketplace.seo.site_name', 'LunaMart') }}