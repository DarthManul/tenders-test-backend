<?php

namespace App\Http\Controllers;

use App\Http\Requests\TenderIndexRequest;
use App\Http\Requests\TenderStoreRequest;
use App\Models\Tender;
use App\Repositories\TenderRepository;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenderController extends Controller
{
    public function __construct(private TenderRepository $tenderRepository){}
    public function index(TenderIndexRequest $request): JsonResponse
    {
        $dto = [
            'offset' => $request->input('offset'),
            'limit' => $request->input('limit'),
            'name' => $request->input('name'),
            'date' => $request->input('date'),
        ];

        $tenders = $this->tenderRepository->index($dto);

        return response()->json([
                'status' => 'success',
                'data' => $tenders
            ],Response::HTTP_OK);
    }

    public function show(Request $request, int $tender): JsonResponse
    {
        $tender = $this->tenderRepository->show($tender);
        return response()->json(
            [
                'status' => 'success',
                'data' => $tender
            ]
        , Response::HTTP_OK);
    }

    public function store(TenderStoreRequest $request): JsonResponse
    {
        $dto = [
            'number' => $request->input('number'),
            'name' => $request->input('name'),
            'status' => $request->input('status'),
            'created_at' => $request->input('updated_at', Carbon::now()),
            'updated_at' => $request->input('updated_at', Carbon::now()),
        ];
        $tender = $this->tenderRepository->store($dto);
        return response()->json($tender, Response::HTTP_CREATED);

    }
}
