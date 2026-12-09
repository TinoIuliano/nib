<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['subject', 'body', 'roles', 'recipients_count', 'sent_by'])]
class MailCampaign extends Model
{
    protected function casts(): array
    {
        return ['roles' => 'array'];
    }
}
