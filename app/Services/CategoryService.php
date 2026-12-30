<?php

namespace App\Services;

use App\Http\Resources\Api\V1\CategoryResource;
use App\Models\Category;

class CategoryService
{

    public function getCategories()
    {
        $categories =  Category::where('published', true)->get();
        return CategoryResource::collection($categories);
    }
}
