<?php

namespace App\Scout\Engines;

use Elasticsearch\Client;
use Laravel\Scout\Builder;
use Laravel\Scout\Engines\Engine;

class ElasticEngine extends Engine
{
    protected $elastic;

    public function __construct(Client $elastic)
    {
        $this->elastic = $elastic;
    }

    public function update($models)
    {
        foreach ($models as $model) {
            $this->elastic->index([
                'index' => $model->searchableAs(),
                'id'    => $model->getKey(),
                'body'  => $model->toSearchableArray()
            ]);
        }
    }

    public function delete($models)
    {
        foreach ($models as $model) {
            $this->elastic->delete([
                'index' => $model->searchableAs(),
                'id'    => $model->getKey(),
            ]);
        }
    }

    public function search(Builder $builder)
    {
        return $this->elastic->search([
            'index' => $builder->index ?: $builder->model->searchableAs(),
            'body'  => [
                'query' => [
                    'multi_match' => [
                        'query'  => $builder->query,
                        'fields' => ['*']
                    ]
                ]
            ]
        ]);
    }

    public function map($results, $model)
    {
        if (!isset($results['hits']['hits'])) {
            return collect();
        }

        return $model->whereIn(
            $model->getKeyName(),
            collect($results['hits']['hits'])->pluck('_id')->toArray()
        )->get();
    }
}
