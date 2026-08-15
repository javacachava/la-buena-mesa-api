<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = MenuItem::query();

        if ($request->filled('category')) {
            $query->category($request->string('category'));
        }

        if ($request->has('is_available')) {
            $query->where('is_available', $request->boolean('is_available'));
        }

        $menuItems = $query->orderBy('category')->orderBy('name')->get();

        return MenuItemResource::collection($menuItems)
            ->additional(['meta' => ['total' => $menuItems->count()]])
            ->response();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMenuItemRequest $request): JsonResponse
    {
        $menuItem = MenuItem::create($request->validated());

        return (new MenuItemResource($menuItem))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MenuItem $menuItem): JsonResponse
    {
        return (new MenuItemResource($menuItem))->response();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): JsonResponse
    {
        $menuItem->update($request->validated());

        return (new MenuItemResource($menuItem))->response();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuItem $menuItem): JsonResponse
    {
        $menuItem->delete();

        return response()->json(null, 204);
    }

    /**
     * Display a listing of the resource filtered by category.
     */
    public function byCategory(string $category): JsonResponse
    {
        $menuItems = MenuItem::category($category)
            ->orderBy('name')
            ->get();

        return MenuItemResource::collection($menuItems)
            ->additional(['meta' => ['total' => $menuItems->count(), 'category' => $category]])
            ->response();
    }
}
