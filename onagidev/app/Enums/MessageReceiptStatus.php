<?php

namespace App\Enums;

enum MessageReceiptStatus: string
{
    case Sent = 'sent';
    case Delivered = 'delivered';
    case Read = 'read';
}