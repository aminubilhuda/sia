<?php

namespace App\Http\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\Expression;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait HasDataTable
{
    /**
     * Handle Tabulator server-side AJAX request.
     *
     * Usage in controller:
     * public function api(Request $request)
     * {
     *     return $this->dataTable(
     *         request: $request,
     *         query: Siswa::with(['kelas', 'orangTua']),
     *         columns: ['id', 'nisn', 'nama_lengkap', 'jenis_kelamin', 'kelas.nama_kelas', 'status'],
     *         searchable: ['nisn', 'nama_lengkap'],
     *     );
     * }
     */
    protected function dataTable(Request $request, $query, array $columns, array $searchable = [], ?callable $mapRow = null, array $sortMap = []): JsonResponse
    {
        $page = (int) $request->input('page', 1);
        $pageSize = (int) $request->input('size', 10);

        // Apply search filter
        $search = $request->input('search.value');
        if ($search && ! empty($searchable)) {
            $query->where(function ($q) use ($search, $searchable) {
                foreach ($searchable as $column) {
                    if (str_contains($column, '.')) {
                        $parts = explode('.', $column);
                        $relation = $parts[0];
                        $field = $parts[1];
                        $q->orWhereHas($relation, function ($q2) use ($field, $search) {
                            $q2->where($field, 'like', "%{$search}%");
                        });
                    } else {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });
        }

        // Apply Tabulator filters (Tabulator 6.x sends 'filter' array)
        $filters = $request->input('filter', []);
        foreach ($filters as $filter) {
            $field = $filter['field'] ?? null;
            $type = $filter['type'] ?? '=';
            $value = $filter['value'] ?? null;

            if (! $field || $value === null) {
                continue;
            }

            if (str_contains($field, '.')) {
                $parts = explode('.', $field, 2);
                $relation = $parts[0];
                $relationField = $parts[1];
                $query->whereHas($relation, function ($q) use ($relationField, $type, $value) {
                    $this->applyFilter($q, $relationField, $type, $value);
                });
            } else {
                $this->applyFilter($query, $field, $type, $value);
            }
        }

        // Apply sorting (Tabulator 6.x sends 'sort' array)
        $sort = $request->input('sort', []);
        if (! empty($sort)) {
            // Clear default orderBy from controller (e.g. orderBy('id', 'desc')) so user sort isn't overwritten
            $query->reorder();

            foreach ($sort as $s) {
                $field = $s['field'] ?? null;
                $dir = strtolower($s['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
                if ($field) {
                    // Map virtual field name to real DB column if sortMap provided
                    if (isset($sortMap[$field])) {
                        $field = $sortMap[$field];
                    }

                    if ($field instanceof Expression) {
                        $query->orderBy($field, $dir);

                        continue;
                    }

                    if (str_contains($field, '.')) {
                        $parts = explode('.', $field, 2);
                        $relationName = $parts[0];
                        $relationField = $parts[1];
                        $model = $query->getModel();

                        if (method_exists($model, $relationName)) {
                            $relation = $model->{$relationName}();
                            $related = $relation->getRelated();

                            if ($relation instanceof BelongsTo) {
                                $subQuery = $related->select($relationField)
                                    ->whereColumn(
                                        $relation->getQualifiedOwnerKeyName(),
                                        '=',
                                        $relation->getQualifiedForeignKeyName()
                                    )
                                    ->take(1);
                                $query->orderBy($subQuery, $dir);
                            } elseif ($relation instanceof HasOne) {
                                $subQuery = $related->select($relationField)
                                    ->whereColumn(
                                        $relation->getQualifiedForeignKeyName(),
                                        '=',
                                        $relation->getQualifiedParentKeyName()
                                    )
                                    ->take(1);
                                $query->orderBy($subQuery, $dir);
                            } else {
                                $query->orderBy($field, $dir);
                            }
                        } else {
                            $query->orderBy($field, $dir);
                        }
                    } else {
                        $query->orderBy($field, $dir);
                    }
                }
            }
        }

        // Get total count before pagination
        $total = $query->count();
        $lastPage = max((int) ceil($total / $pageSize), 1);

        // Paginate
        $items = $query->skip(($page - 1) * $pageSize)->take($pageSize)->get();

        // Transform data to flat array for Tabulator
        if ($mapRow) {
            $data = $items->map($mapRow)->toArray();
        } else {
            $data = $items->map(function ($item) use ($columns) {
                $row = [];
                foreach ($columns as $column) {
                    $row[$column] = $this->resolveColumnValue($item, $column);
                }
                // Always include id
                $row['id'] = $item->id;

                return $row;
            })->toArray();
        }

        return response()->json([
            'last_page' => $lastPage,
            'data' => $data,
        ]);
    }

    protected function applyFilter($query, string $field, string $type, mixed $value): void
    {
        match ($type) {
            'like' => $query->where($field, 'like', "%{$value}%"),
            '!=', '<>' => $query->where($field, '!=', $value),
            '<' => $query->where($field, '<', $value),
            '<=' => $query->where($field, '<=', $value),
            '>' => $query->where($field, '>', $value),
            '>=' => $query->where($field, '>=', $value),
            'in' => $query->whereIn($field, is_array($value) ? $value : [$value]),
            default => $query->where($field, $value),
        };
    }

    protected function resolveColumnValue($item, string $column): mixed
    {
        if (str_contains($column, '.')) {
            $parts = explode('.', $column, 2);
            $relation = $parts[0];
            $field = $parts[1];
            $related = $item->{$relation};

            return $related ? ($related->{$field} ?? null) : null;
        }

        return $item->{$column} ?? null;
    }
}
