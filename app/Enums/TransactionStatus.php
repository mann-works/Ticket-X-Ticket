<?php

namespace App\Enums;

enum TransactionStatus: string

{
    case pending = 'pending';
    case success = 'success';
    case failed = 'failed';
}
