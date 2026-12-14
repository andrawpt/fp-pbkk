<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\MealLog;
use App\Models\MealPlanTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $goal = $request->query('goal');

        $query = MealPlanTemplate::with(['items.food'])->latest();

        if ($goal && in_array($goal, ['cutting', 'maintenance', 'bulking'], true)) {
            $query->where('goal', $goal);
        }

        $templates = $query->paginate(8)->withQueryString();

        return view('admin.templates.index', compact('templates', 'goal'));
    }

    public function create(): View
    {
        return view('admin.templates.form', [
            'template' => new MealPlanTemplate(['is_active' => true, 'goal' => 'cutting']),
            'foods' => Food::whereNull('user_id')->orderBy('name')->get(),
            'mealTypes' => MealLog::mealTypes(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTemplate($request);

        DB::transaction(function () use ($validated, $request) {
            $template = MealPlanTemplate::create([
                'name' => $validated['name'],
                'goal' => $validated['goal'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $this->syncItems($template, $validated['items']);
        });

        return redirect()->route('admin.templates.index')
            ->with('success', 'Paket Menu Preset "'.$validated['name'].'" berhasil dibuat.');
    }

    public function edit(MealPlanTemplate $template): View
    {
        $template->load('items.food');

        return view('admin.templates.form', [
            'template' => $template,
            'foods' => Food::whereNull('user_id')->orderBy('name')->get(),
            'mealTypes' => MealLog::mealTypes(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, MealPlanTemplate $template): RedirectResponse
    {
        $validated = $this->validateTemplate($request);

        DB::transaction(function () use ($template, $validated, $request) {
            $template->update([
                'name' => $validated['name'],
                'goal' => $validated['goal'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $template->items()->delete();
            $this->syncItems($template, $validated['items']);
        });

        return redirect()->route('admin.templates.index')
            ->with('success', 'Paket Menu Preset "'.$template->name.'" berhasil diperbarui.');
    }

    public function destroy(MealPlanTemplate $template): RedirectResponse
    {
        $name = $template->name;
        $template->delete();

        return redirect()->route('admin.templates.index')
            ->with('success', 'Paket Menu Preset "'.$name.'" berhasil dihapus.');
    }

    /**
     * @param  array<int, array{food_id: int|string, meal_type: string, servings: float|int|string}>  $items
     */
    private function syncItems(MealPlanTemplate $template, array $items): void
    {
        foreach ($items as $item) {
            $template->items()->create([
                'food_id' => $item['food_id'],
                'meal_type' => $item['meal_type'],
                'servings' => $item['servings'],
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTemplate(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'goal' => ['required', 'in:cutting,maintenance,bulking'],
            'description' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.food_id' => ['required', 'exists:foods,id'],
            'items.*.meal_type' => ['required', 'in:breakfast,lunch,dinner,snack'],
            'items.*.servings' => ['required', 'numeric', 'min:0.25', 'max:20'],
        ], [
            'items.required' => 'Minimal tambahkan 1 menu ke dalam paket preset.',
            'items.min' => 'Minimal tambahkan 1 menu ke dalam paket preset.',
        ]);
    }
}
