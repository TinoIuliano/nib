<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Copia dei testi legali in vigore quando è stato dato un consenso. */
#[Fillable(['hash', 'version', 'content'])]
class LegalDocumentSnapshot extends Model
{
    public const UPDATED_AT = null;
}
