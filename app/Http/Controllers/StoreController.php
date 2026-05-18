<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Services\StoreService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function __construct(private StoreService $storeService)
    {
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('profile_image')) {
            try {
                $path = $request->file('profile_image')->store('store_images', 'public');
                $data['profile_image_url'] = Storage::disk('public')->url($path);
            } catch (\Throwable $exception) {
                Log::error('Profile image upload failed: ' . $exception->getMessage(), ['exception' => $exception]);
                return response()->json([
                    'message' => 'Failed to upload store profile image.',
                    'error' => $exception->getMessage(),
                ], 500);
            }
        }

        $store = $this->storeService->create($data);

        return response()->json([
            'message' => 'Store created successfully.',
            'data' => $store,
        ], 201);
    }
}
