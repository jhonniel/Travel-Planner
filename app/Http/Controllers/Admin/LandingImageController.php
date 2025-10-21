<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingImageController extends Controller
{
    public function index()
    {
        $images = LandingImage::ordered()->get();
        return view('admin.landing-images.index', compact('images'));
    }

    public function create()
    {
        return view('admin.landing-images.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'category' => 'required|in:hero,gallery,suggestion',
            'destination' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $imagePath = $request->file('image')->store('landing-images', 'public');

        LandingImage::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'category' => $request->category,
            'destination' => $request->destination,
            'price' => $request->price,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('admin.landing-images.index')
            ->with('success', 'Image uploaded successfully!');
    }

    public function show(LandingImage $landingImage)
    {
        return view('admin.landing-images.show', compact('landingImage'));
    }

    public function edit(LandingImage $landingImage)
    {
        return view('admin.landing-images.edit', compact('landingImage'));
    }

    public function update(Request $request, LandingImage $landingImage)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'category' => 'required|in:hero,gallery,suggestion',
            'destination' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'destination' => $request->destination,
            'price' => $request->price,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            Storage::disk('public')->delete($landingImage->image_path);
            // Store new image
            $data['image_path'] = $request->file('image')->store('landing-images', 'public');
        }

        $landingImage->update($data);

        return redirect()->route('admin.landing-images.index')
            ->with('success', 'Image updated successfully!');
    }

    public function destroy(LandingImage $landingImage)
    {
        // Delete image file
        Storage::disk('public')->delete($landingImage->image_path);

        $landingImage->delete();

        return redirect()->route('admin.landing-images.index')
            ->with('success', 'Image deleted successfully!');
    }
}
