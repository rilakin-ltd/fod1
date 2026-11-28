<?php

namespace App\Enums;

enum MessageKind: string
{
    case Text = 'text';
    case ListingIntro = 'listing_intro';
}