<?php
namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    /**
     * @var Product
     */
    protected $product;

    /**
     * @var Category
     */
    protected $category;

    /**
     * ProductService constructor.
     *
     * @param Product $product
     * @param Category $category
     */
    public function __construct(Product $product, Category $category)
    {
        $this->product  = $product;
        $this->category = $category;
    }

    /**
     * Get all active products
     *
     * @param array $filters
     * @return Collection
     */
    public function getAllProducts(array $filters = []): Collection
    {
        $query = $this->product->where('is_active', 1);

        $query->when(isset($filters['category_id']) && $filters['category_id'], function ($q) use ($filters) {
            $q->where('category_id', $filters['category_id']);
        });

        $query->when(isset($filters['price']) && $filters['price'], function ($q) use ($filters) {
            $q->where('price', '<=', $filters['price']);
        });

        $query->when(isset($filters['search']) && $filters['search'], function ($q) use ($filters) {
            $search = $filters['search'];
            $q->where('title','LIKE','%' . $search . '%');
          
        });

        $query->when(isset($filters['sort']) && is_array($filters['sort']), function ($q) use ($filters) {
            foreach ($filters['sort'] as $field => $direction) {
                if (in_array(strtolower($direction), ['asc', 'desc'])) {
                    if ($field === 'title') {
                        $locale = app()->getLocale();
                        $q->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT(title, '$.$locale')) {$direction}");
                    } elseif ($field === 'price') {
                        $q->orderBy('price', $direction);
                    }
                }
            }
        });

        return $query->latest()->get();
    }

    /**
     * Get a product with related products
     *
     * @param int $productId
     * @return Product|null
     */
    public function getProductWithRelated(int $productId): ?Product
    {
        $product = $this->product->where('id', $productId)
            ->where('is_active', 1)
            ->first();

        if (! $product) {
            return null;
        }

        // Load the category relationship
        $product->load('category' , 'rates');

        // Get related products (same category, excluding current product)
        $relatedProducts = $this->product
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', 1)
            ->latest()
            ->take(5)
            ->get();

        // Add related products to the product as a custom property
        $product->related_products = $relatedProducts;

        return $product;
    }

    /**
     * Get products grouped by category
     *
     * @param int $limit Products per category
     * @return array
     */
    public function getProductsGroupedByCategory(): array
    {
        $categories = $this->category->where('is_active', 1)->get();
        $result = [];
    
        foreach ($categories as $category) {
            $products = $this->product
                ->where('category_id', $category->id)
                ->where('is_active', 1)
                ->latest()
                ->get();
    
            if ($products->isNotEmpty()) {
                $result[] = (object)[
                    'category_name' => $category->name,
                    'products' => $products,
                ];
            }
        }
    
        return $result;
    }
    
}
