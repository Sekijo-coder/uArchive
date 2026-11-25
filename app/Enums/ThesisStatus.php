<?php

namespace App\Enums;

enum ThesisStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
