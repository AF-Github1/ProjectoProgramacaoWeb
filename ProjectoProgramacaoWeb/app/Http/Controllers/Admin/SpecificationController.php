<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SpecificationRequest;
use App\Models\Specification;
use App\Services\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpecificationController extends Controller
{
    public function __construct(
        private readonly AdminActionLogger $logger,
    ) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $specifications = Specification::query()
            ->withCount('equipment')
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(function ($sub) use ($q, $like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('brand', 'like', $like);
                    if (ctype_digit($q)) {
                        $sub->orWhere('cat_code', (int) $q);
                    }
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventory.specifications.index', [
            'specifications' => $specifications,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.inventory.specifications.create');
    }

    public function store(SpecificationRequest $request): RedirectResponse
    {
        $spec = Specification::create($request->validated());

        $this->logger->log(
            $request->user('admin'),
            "Criou a especificação #{$spec->cat_code} ({$spec->name} {$spec->brand})."
        );

        return redirect()
            ->route('admin.specifications.index')
            ->with('success', "Especificação #{$spec->cat_code} criada com sucesso.");
    }

    public function show(Specification $specification): View
    {
        $specification->load(['equipment.category', 'equipment.location']);

        return view('admin.inventory.specifications.show', [
            'specification' => $specification,
        ]);
    }

    public function edit(Specification $specification): View
    {
        return view('admin.inventory.specifications.edit', [
            'specification' => $specification,
        ]);
    }

    public function update(SpecificationRequest $request, Specification $specification): RedirectResponse
    {
        $specification->update($request->validated());

        $this->logger->log(
            $request->user('admin'),
            "Atualizou a especificação #{$specification->cat_code} ({$specification->name} {$specification->brand})."
        );

        return redirect()
            ->route('admin.specifications.index')
            ->with('success', "Especificação #{$specification->cat_code} atualizada com sucesso.");
    }

    public function destroy(Request $request, Specification $specification): RedirectResponse
    {
        if ($specification->equipment()->exists()) {
            return redirect()
                ->route('admin.specifications.index')
                ->with('error', "Não é possível eliminar a especificação #{$specification->cat_code} porque existem equipamentos associados.");
        }

        $code = $specification->cat_code;
        $label = "{$specification->name} {$specification->brand}";
        $specification->delete();

        $this->logger->log(
            $request->user('admin'),
            "Eliminou a especificação #{$code} ({$label})."
        );

        return redirect()
            ->route('admin.specifications.index')
            ->with('success', "Especificação #{$code} eliminada com sucesso.");
    }
}
