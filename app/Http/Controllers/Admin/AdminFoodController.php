<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFoodController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $category = $request->query('category');
        $goal = $request->query('goal');
        $source = $request->query('source');

        $query = Food::with('user')->latest();

        if ($search) {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if ($category && array_key_exists($category, Food::categories())) {
            $query->where('category', $category);
        }

        if ($goal && in_array($goal, ['cutting', 'maintenance', 'bulking'], true)) {
            $query->whereJsonContains('goal_tags', $goal);
        }

        if ($source === 'global') {
            $query->whereNull('user_id');
        } elseif ($source === 'custom') {
            $query->whereNotNull('user_id');
        }

        $foods = $query->paginate(12)->withQueryString();
        $customCount = Food::whereNotNull('user_id')->count();

        return view('admin.foods.index', [
            'foods' => $foods,
            'search' => $search,
            'category' => $category,
            'goal' => $goal,
            'source' => $source,
            'customCount' => $customCount,
            'categories' => Food::categories(),
        ]);
    }

    public function create(): View
    {
        return view('admin.foods.form', [
            'food' => new Food(),
            'categories' => Food::categories(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFood($request);
        $imageUrl = $this->resolveImageUrl($request, $validated['image_url'] ?? null);

        Food::create([
            'user_id' => null,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'image_url' => $imageUrl,
            'serving_size' => $validated['serving_size'],
            'serving_grams' => $validated['serving_grams'],
            'calories' => $validated['calories'],
            'protein' => $validated['protein'],
            'carbs' => $validated['carbs'],
            'fat' => $validated['fat'],
            'fiber' => $validated['fiber'] ?? 0,
            'goal_tags' => $validated['goal_tags'] ?? [],
            'diet_tags' => $validated['diet_tags'] ?? [],
            'estimated_price' => $validated['estimated_price'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_approved' => true,
        ]);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Makanan "'.$validated['name'].'" berhasil ditambahkan ke katalog global.');
    }

    public function edit(Food $food): View
    {
        return view('admin.foods.form', [
            'food' => $food,
            'categories' => Food::categories(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Food $food): RedirectResponse
    {
        $validated = $this->validateFood($request);
        $imageUrl = $this->resolveImageUrl($request, $validated['image_url'] ?? $food->image_url);

        $food->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'image_url' => $imageUrl,
            'serving_size' => $validated['serving_size'],
            'serving_grams' => $validated['serving_grams'],
            'calories' => $validated['calories'],
            'protein' => $validated['protein'],
            'carbs' => $validated['carbs'],
            'fat' => $validated['fat'],
            'fiber' => $validated['fiber'] ?? 0,
            'goal_tags' => $validated['goal_tags'] ?? [],
            'diet_tags' => $validated['diet_tags'] ?? [],
            'estimated_price' => $validated['estimated_price'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_approved' => $request->boolean('is_approved', true),
        ]);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Data makanan "'.$food->name.'" berhasil diperbarui.');
    }

    public function destroy(Food $food): RedirectResponse
    {
        $name = $food->name;
        $food->delete();

        return redirect()->route('admin.foods.index')
            ->with('success', 'Makanan "'.$name.'" berhasil dihapus.');
    }

    public function promote(Food $food): RedirectResponse
    {
        if ($food->user_id === null) {
            return back()->with('success', 'Makanan "'.$food->name.'" sudah berada di katalog global.');
        }

        $food->update([
            'user_id' => null,
            'is_approved' => true,
        ]);

        return redirect()->route('admin.foods.index', ['source' => 'custom'])
            ->with('success', 'Custom food "'.$food->name.'" disetujui dan dipromosikan ke Katalog Global.');
    }

    private function resolveImageUrl(Request $request, ?string $fallbackUrl): ?string
    {
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('foods', 'public');

            return '/storage/'.$path;
        }

        return $fallbackUrl ?: null;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFood(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:protein,karbohidrat,sayur_buah,lemak_sehat,menu_lengkap,minuman_snack'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'serving_size' => ['required', 'string', 'max:80'],
            'serving_grams' => ['required', 'numeric', 'min:1', 'max:5000'],
            'calories' => ['required', 'numeric', 'min:0', 'max:5000'],
            'protein' => ['required', 'numeric', 'min:0', 'max:500'],
            'carbs' => ['required', 'numeric', 'min:0', 'max:500'],
            'fat' => ['required', 'numeric', 'min:0', 'max:300'],
            'fiber' => ['nullable', 'numeric', 'min:0', 'max:150'],
            'goal_tags' => ['nullable', 'array'],
            'goal_tags.*' => ['in:cutting,maintenance,bulking'],
            'diet_tags' => ['nullable', 'array'],
            'diet_tags.*' => ['in:high_protein,low_carb,vegetarian,budget'],
            'estimated_price' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
