<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'subject', 'body', 'action_label', 'active'])]
class MailTemplate extends Model
{
    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
