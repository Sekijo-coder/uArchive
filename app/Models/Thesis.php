<?php

namespace App\Models;

use App\Enums\ThesisStatus;
use Database\Factories\ThesisFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Review fields (status, remarks, reviewed_by, reviewed_at) and submitted_by are
 * intentionally not fillable so they cannot be mass-assigned from submission input.
 *
 * @property int $id
 * @property string $title
 * @property string $abstract
 * @property string|null $keywords
 * @property int $year
 * @property int $program_id
 * @property int|null $adviser_id
 * @property string $file_path
 * @property int $submitted_by
 * @property ThesisStatus $status
 * @property string|null $remarks
 * @property int|null $reviewed_by
 * @property Carbon|null $reviewed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
#[Fillable(['title', 'abstract', 'keywords', 'year', 'program_id', 'adviser_id', 'file_path'])]
class Thesis extends Model
{
    /** @use HasFactory<ThesisFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'status' => ThesisStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Program, $this>
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * @return BelongsTo<Adviser, $this>
     */
    public function adviser(): BelongsTo
    {
        return $this->belongsTo(Adviser::class);
    }

    /**
     * Get the user who submitted the thesis.
     *
     * @return BelongsTo<User, $this>
     */
    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * Get the admin who approved or rejected the thesis.
     *
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the thesis authors in byline order.
     *
     * @return HasMany<ThesisAuthor, $this>
     */
    public function authors(): HasMany
    {
        return $this->hasMany(ThesisAuthor::class)->orderBy('order');
    }

    /**
     * @param  Builder<Thesis>  $query
     * @return Builder<Thesis>
     */
    #[Scope]
    protected function approved(Builder $query): Builder
    {
        return $query->where('status', ThesisStatus::Approved);
    }

    /**
     * @param  Builder<Thesis>  $query
     * @return Builder<Thesis>
     */
    #[Scope]
    protected function pending(Builder $query): Builder
    {
        return $query->where('status', ThesisStatus::Pending);
    }

    /**
     * Full-text search on title, abstract and keywords (MySQL boolean mode).
     *
     * The term is split into words and each becomes a required prefix match
     * ("+word*"), so every word must appear. Boolean-mode operators typed by
     * users are stripped because some of them cause MySQL syntax errors.
     *
     * @param  Builder<Thesis>  $query
     * @return Builder<Thesis>
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', (string) $term, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($words === []) {
            return $query;
        }

        $booleanQuery = implode(' ', array_map(fn (string $word): string => "+{$word}*", $words));

        return $query->whereFullText(['title', 'abstract', 'keywords'], $booleanQuery, ['mode' => 'boolean']);
    }
}
