<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductCatalogController extends Controller
{
    public function index(Request $request)
    {
        // 1. Validate incoming URL parameters.
        $validated = $request->validate([
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'search' => ['nullable', 'string', 'max:255'],

            'brands' => ['sometimes', 'array'],
            'brands.*' => ['string', 'max:150'],

            'prices' => ['sometimes', 'array'],
            'prices.*' => [
                'string',
                Rule::in([
                    'under_1000',
                    '1000_2000',
                    '2000_4000',
                    '4000_7000',
                    'above_7000',
                ]),
            ],

            'availability' => ['sometimes', 'array'],
            'availability.*' => [
                'string',
                Rule::in([
                    'coming_soon',
                    'in_stock',
                    'out_of_stock',
                ]),
            ],

            'discounts' => ['sometimes', 'array'],
            'discounts.*' => [
                'string',
                Rule::in(['10', '20', '30', '50']),
            ],

            'ratings' => ['sometimes', 'array'],
            'ratings.*' => [
                'string',
                Rule::in(['1', '2', '3', '4', '5']),
            ],

            'sort' => [
                'nullable',
                'string',
                Rule::in(['default', 'low_to_high', 'high_to_low']),
            ],
        ]);

        // 2. Get selected category.
        $categoryId = $validated['category'] ?? null;

        $selectedCategory = $categoryId
            ? DB::table('categories')->where('id', $categoryId)->first()
            : null;

        // 3. Get categories and their product counts.
        $categories = DB::table('categories')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('COUNT(products.id) as product_count')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('categories.name')
            ->get();

        $totalProducts = DB::table('products')->count();

        // 4. Get brands available in the selected category.
        $brands = collect();

        if ($categoryId) {
            $brands = DB::table('products')
                ->where('category_id', $categoryId)
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->distinct()
                ->orderBy('brand')
                ->pluck('brand');
        }

        // 5. Read validated filter selections.
        $selectedBrands = $validated['brands'] ?? [];
        $selectedPrices = $validated['prices'] ?? [];
        $selectedAvailability = $validated['availability'] ?? [];
        $selectedDiscounts = $validated['discounts'] ?? [];
        $selectedRatings = $validated['ratings'] ?? [];
        $sort = $validated['sort'] ?? 'default';
        $search = trim($validated['search'] ?? '');

        // Only allow brands that actually exist in the selected category.
        $selectedBrands = $categoryId
            ? array_values(array_intersect($selectedBrands, $brands->all()))
            : [];

        // Selling price after discount.
        $sellingPrice = '(products.original_price * (1 - COALESCE(products.discount_percentage, 0) / 100))';

        // 6. Main product query.
        $query = DB::table('products')
            ->select('products.*')

            // Main product image.
            ->selectSub(function ($subquery) {
                $subquery->from('product_images')
                    ->select('image_path')
                    ->whereColumn('product_images.product_id', 'products.id')
                    ->where('is_main', true)
                    ->limit(1);
            }, 'main_image')

            // Average customer rating.
            ->selectSub(function ($subquery) {
                $subquery->from('reviews')
                    ->selectRaw('AVG(rating)')
                    ->whereColumn('reviews.product_id', 'products.id');
            }, 'average_rating')

            // Number of reviews.
            ->selectSub(function ($subquery) {
                $subquery->from('reviews')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('reviews.product_id', 'products.id');
            }, 'review_count');

        // 7. Category filter.
        if ($categoryId) {
            $query->where('products.category_id', $categoryId);
        }

        // 8. Search filter.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.brand', 'like', "%{$search}%")
                    ->orWhere('products.description', 'like', "%{$search}%");
            });
        }

        // 9. Brand filter.
        if (!empty($selectedBrands)) {
            $query->whereIn('products.brand', $selectedBrands);
        }

        // 10. Price filter.
        if (!empty($selectedPrices)) {
            $query->where(function ($q) use ($selectedPrices, $sellingPrice) {
                foreach ($selectedPrices as $price) {
                    switch ($price) {
                        case 'under_1000':
                            $q->orWhereRaw("$sellingPrice < ?", [1000]);
                            break;

                        case '1000_2000':
                            $q->orWhereRaw("$sellingPrice >= ? AND $sellingPrice < ?", [1000, 2000]);
                            break;

                        case '2000_4000':
                            $q->orWhereRaw("$sellingPrice >= ? AND $sellingPrice < ?", [2000, 4000]);
                            break;

                        case '4000_7000':
                            $q->orWhereRaw("$sellingPrice >= ? AND $sellingPrice < ?", [4000, 7000]);
                            break;

                        case 'above_7000':
                            $q->orWhereRaw("$sellingPrice >= ?", [7000]);
                            break;
                    }
                }
            });
        }

        // 11. Availability filter.
        if (!empty($selectedAvailability)) {
            $query->where(function ($q) use ($selectedAvailability) {
                foreach ($selectedAvailability as $availability) {
                    if ($availability === 'coming_soon') {
                        $q->orWhere('products.availability_mode', 'coming_soon');
                    }

                    if ($availability === 'in_stock') {
                        $q->orWhere(function ($subquery) {
                            $subquery->where('products.availability_mode', 'automatic')
                                ->where('products.stock_quantity', '>', 0);
                        });
                    }

                    if ($availability === 'out_of_stock') {
                        $q->orWhere(function ($subquery) {
                            $subquery->where('products.availability_mode', 'automatic')
                                ->where('products.stock_quantity', 0);
                        });
                    }
                }
            });
        }

        // 12. Discount filter.
        if (!empty($selectedDiscounts)) {
            $minimumDiscount = min(array_map('intval', $selectedDiscounts));

            $query->where('products.discount_percentage', '>=', $minimumDiscount);
        }

        // 13. Customer rating filter.
        if (!empty($selectedRatings)) {
            $minimumRating = min(array_map('intval', $selectedRatings));

            $query->whereExists(function ($subquery) use ($minimumRating) {
                $subquery->selectRaw('1')
                    ->from('reviews')
                    ->whereColumn('reviews.product_id', 'products.id')
                    ->groupBy('reviews.product_id')
                    ->havingRaw('AVG(reviews.rating) >= ?', [$minimumRating]);
            });
        }

        // 14. Sorting.
        if ($sort === 'low_to_high') {
            $query->orderByRaw("$sellingPrice ASC");
        } elseif ($sort === 'high_to_low') {
            $query->orderByRaw("$sellingPrice DESC");
        } else {
            // Default: newest products first.
            $query->orderByDesc('products.created_at')
                ->orderByDesc('products.id');
        }

        // 15. Count matching products before retrieving them.
        $productCount = (clone $query)->count('products.id');

        // Retrieve all matching products for the Load More behavior.
        $products = $query->get();

        return view('products.index', compact(
            'categories',
            'totalProducts',
            'selectedCategory',
            'categoryId',
            'brands',
            'products',
            'productCount',
            'selectedBrands',
            'selectedPrices',
            'selectedAvailability',
            'selectedDiscounts',
            'selectedRatings',
            'sort'
        ));
    }
}