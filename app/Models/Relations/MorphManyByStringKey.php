<?php

declare(strict_types=1);

namespace Modules\Media\Models\Relations;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Relazione polimorfica il cui `*_id` è una stringa (contiene UUID e interi).
 *
 * Per i modelli con chiave intera Eloquent precarica con `whereIntegerInRaw`, cioè `model_id in (1)`:
 * PostgreSQL non confronta `varchar` con `integer` e la pagina si ferma. SQLite lo accetta, quindi i test
 * su SQLite non se ne accorgono.
 *
 * @template TRelatedModel of Model
 * @template TDeclaringModel of Model
 *
 * @extends MorphMany<TRelatedModel, TDeclaringModel>
 */
final class MorphManyByStringKey extends MorphMany
{
    protected function whereInMethod(Model $model, $key): string
    {
        return 'whereIn';
    }

    /**
     * @param  array<int, TDeclaringModel>  $models
     * @return array<int, string>
     */
    protected function getKeys(array $models, $key = null): array
    {
        return array_values(array_map(
            static fn (mixed $value): string => is_scalar($value) ? (string) $value : '',
            parent::getKeys($models, $key),
        ));
    }

    public function getParentKey(): ?string
    {
        $key = parent::getParentKey();

        return is_scalar($key) ? (string) $key : null;
    }

    /**
     * `withCount()` e `whereHas()` confrontano le due colonne: anche qui la chiave intera va letta come testo.
     *
     * @param  Builder<TRelatedModel>  $query
     * @param  Builder<TDeclaringModel>  $parentQuery
     * @param  array<int, string>|string  $columns
     * @return Builder<TRelatedModel>
     */
    public function getRelationExistenceQuery(Builder $query, Builder $parentQuery, $columns = ['*']): Builder
    {
        $grammar = $query->getQuery()->getGrammar();
        $type = in_array($query->getModel()->getConnection()->getDriverName(), ['mysql', 'mariadb'], true) ? 'char' : 'varchar';

        return $query->select($columns)
            ->whereRaw(sprintf(
                'cast(%s as %s) = %s',
                $grammar->wrap($this->getQualifiedParentKeyName()),
                $type,
                $grammar->wrap($this->getExistenceCompareKey()),
            ))
            ->where($query->qualifyColumn($this->getMorphType()), $this->morphClass);
    }

    /**
     * `morphMany($related, $name)` con chiave intera su colonna di testo.
     *
     * @template TRelated of Model
     * @template TParent of Model
     *
     * @param  TParent  $parent
     * @param  class-string<TRelated>  $related
     * @return self<TRelated, TParent>
     */
    public static function between(Model $parent, string $related, string $name): self
    {
        $instance = new $related;

        return new self(
            $instance->newQuery(),
            $parent,
            $instance->qualifyColumn($name.'_type'),
            $instance->qualifyColumn($name.'_id'),
            $parent->getKeyName(),
        );
    }
}
