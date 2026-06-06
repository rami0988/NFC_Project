<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CloudinaryService;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRequest;
use App\Models\Store;
use App\Traits\JsonResponseTrait;

class StoreController extends Controller
{
    use JsonResponseTrait;

    public function store(StoreRequest $request, CloudinaryService $cloudinary)
    {

        $upload = $cloudinary->upload(
            $request->file('img')
        );

        $store = Store::create([
            'name' => $request->input('name'),
            'profile_image_url' => $upload['secure_url'],
            'profile_image_public_id' => $upload['public_id'],
        ]);

        return $this->success($store, 'Store created successfully', 201);
    }

    public function uploadImage(Request $request, CloudinaryService $cloudinary)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'img' => 'required|image|max:2048',
        ]);

        $store = Store::find($request->input('store_id'));

        if ($store->profile_image_public_id) {
            $cloudinary->delete($store->profile_image_public_id);
        }

        $upload = $cloudinary->upload(
            $request->file('img')
        );

        $store->update([
            'profile_image_url' => $upload['secure_url'],
            'profile_image_public_id' => $upload['public_id'],
        ]);

        return $this->success($store, 'Image uploaded successfully');
    }
}