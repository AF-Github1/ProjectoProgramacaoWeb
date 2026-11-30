<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SpecificationRequest;
use App\Http\Resources\SpecificationResource;
use App\Models\Specification;
use App\Services\AdminActionLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SpecificationController extends Controller
{
    public function __construct(
        private readonly AdminActionLogger $logger,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $specifications = Specification::withCount('equipment')
            ->orderBy('name')
            ->paginate(15);

        return SpecificationResource::collection($specifications);
    }

    public function show(Specification $specification): SpecificationResource
    {
        $specification->loadCount('equipment');

        return new SpecificationResource($specification);
    }

    public function store(SpecificationRequest $request): JsonResponse
    {
        $spec = Specification::create($request->validated());

        $this->logger->log(
            $request->user(),
            "API: Criou a especificação #{$spec->cat_code} ({$spec->name} {$spec->brand})."
        );

        return (new SpecificationResource($spec))
            ->response()
            ->setStatusCode(201);
    }

    public function update(SpecificationRequest $request, Specification $specification): SpecificationResource
    {
        $specification->update($request->validated());

        $this->logger->log(
            $request->user(),
            "API: Atualizou a especificação #{$specification->cat_code}."
        );

        return new SpecificationResource($specification);
    }

    public function destroy(Request $request, Specification $specification): JsonResponse
    {
        if ($specification->equipment()->exists()) {
            return response()->json([
                'message' => 'Não é possível eliminar a especificação porque existem equipamentos associados.',
            ], 422);
        }

        $code = $specification->cat_code;
        $specification->delete();

        $this->logger->log(
            $request->user(),
            "API: Eliminou a especificação #{$code}."
        );

        return response()->json(['message' => 'Especificação eliminada com sucesso.']);
    }
}
