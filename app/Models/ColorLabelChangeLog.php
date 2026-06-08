<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ColorLabelChangeLog extends Model
{
    use HasFactory;
    const TYPE_COLOR_CHANGED = 'color_changed';
    const TYPE_LABEL_CHANGED = 'label_changed';

    protected $fillable = [
        'color_label_id', 'company_id', 'description', 'additional_data', 'user_id', 'log_type_type', 'log_type_id', 'labeled_at', 'label_date'
    ];

    public function logType(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * @return array
     */
    public function getColorArrayAttribute(): array
    {
        $pattern = "/\['(.*?)',\s*'(#.*?)'\]/";
        $extractedArrays = [];
        if ($this->description) {
            preg_match_all($pattern, $this->description, $matches);

            for ($i = 0; $i < count($matches[0]); $i++) {
                $extractedArrays[] = [
                    'value' => $matches[1][$i],
                    'color' => $matches[2][$i],
                ];
            }
        }
        return $extractedArrays;
    }
}
