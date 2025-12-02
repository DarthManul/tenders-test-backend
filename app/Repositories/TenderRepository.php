<?php

namespace App\Repositories;

use App\Models\Tender;

class TenderRepository
{
    public function index(array $dto): array
    {
        return Tender::query()
            ->when($dto['name'], function ($query, $name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($dto['date'], function ($query, $date) {
                return $query->whereDate('updated_at', $date);
            })
            ->orderBy('updated_at', 'desc')
            ->offset($dto['offset'])
            ->limit($dto['limit'])
            ->get()
            ->toArray();
    }

    public function show(int $id): Tender
    {
        return Tender::query()->findOrFail($id);
    }

    public function store(array $dto): Tender
    {
        $model = new Tender($dto);
        $model->save();

        return $model;
    }
}
