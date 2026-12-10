<?php

namespace App\Models;

use App\Models\Concerns\RecordsAdminActions;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'lat', 'lng', 'position', 'is_active'])]
class MeetingPoint extends Model
{
    use RecordsAdminActions;

    public function auditLabel(): string
    {
        return $this->name;
    }

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Punti proposti nel form del giro, nell'ordine scelto dall'admin. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('position')->orderBy('id');
    }

    public function mapUrl(): string
    {
        return "https://www.openstreetmap.org/?mlat={$this->lat}&mlon={$this->lng}#map=17/{$this->lat}/{$this->lng}";
    }
}
