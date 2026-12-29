<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

class Search
{
    /**
     * Apply a portable LIKE search across one or more columns (including relations).
     *
     * @param  list<string>  $columns
     */
    public static function apply(Builder $query, array $columns, string $term): Builder
    {
        $pattern = '%'.$term.'%';

        return $query->where(function (Builder $group) use ($columns, $pattern) {
            foreach ($columns as $index => $column) {
                $first = $index === 0;

                if (str_contains($column, '.')) {
                    [$relation, $field] = explode('.', $column, 2);

                    $method = $first ? 'whereHas' : 'orWhereHas';
                    $group->{$method}($relation, fn (Builder $related) => $related->whereLike($field, $pattern));

                    continue;
                }

                $group->{$first ? 'whereLike' : 'orWhereLike'}($column, $pattern);
            }
        });
    }
}
