<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Messaggio predefinito per l'avviso del sito, scelto dalla lista in «Avvisi e dati». */
#[Fillable(['type', 'title', 'text'])]
class NoticePreset extends Model {}
