<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        $query = LandingPage::latest();

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
        }

        $pages = $query->paginate(15)->withQueryString();

        return view('admin.landing-pages.index', compact('pages'));
    }

    public function create()
    {
        $products = Product::active()->orderBy('name')->get();
        return view('admin.landing-pages.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'               => 'required|string|max:255',
            'slug'                => 'nullable|string|max:255|unique:landing_pages,slug',
            'content'             => 'nullable|string',
            'product_name'        => 'required|string|max:255',
            'product_price'       => 'required|numeric|min:0',
            'old_price'           => 'nullable|numeric|min:0',
            'product_description' => 'nullable|string',
            'video_url'           => 'nullable|url|max:255',
            'accent_color'        => 'nullable|string|max:20',
            'cta_text'            => 'nullable|string|max:100',
            'badge_text'          => 'nullable|string|max:100',
            'whatsapp_number'     => 'nullable|string|max:20',
            'promo_code'          => 'nullable|string|max:50',
            'meta_title'          => 'nullable|string|max:255',
            'meta_description'    => 'nullable|string|max:500',
            'is_active'           => 'nullable|boolean',
            'product_image'       => 'nullable|image|max:2048',
            'background_image'    => 'nullable|image|max:2048',
            'gallery_images.*'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('product_image')) {
            $data['product_image'] = $request->file('product_image')->store('landing-pages', 'public');
        }

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('landing-pages', 'public');
        }

        if ($request->hasFile('gallery_images')) {
            $gallery = [];
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('landing-pages', 'public');
            }
            $data['gallery_images'] = json_encode($gallery);
        }

        $data['is_active'] = $request->boolean('is_active', true);

        LandingPage::create($data);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page created successfully!');
    }

    public function edit(LandingPage $landingPage)
    {
        return view('admin.landing-pages.edit', compact('landingPage'));
    }

    public function update(Request $request, LandingPage $landingPage)
    {
        $data = $request->validate([
            'title'               => 'required|string|max:255',
            'slug'                => 'nullable|string|max:255|unique:landing_pages,slug,' . $landingPage->id,
            'content'             => 'nullable|string',
            'product_name'        => 'required|string|max:255',
            'product_price'       => 'required|numeric|min:0',
            'old_price'           => 'nullable|numeric|min:0',
            'product_description' => 'nullable|string',
            'video_url'           => 'nullable|url|max:255',
            'accent_color'        => 'nullable|string|max:20',
            'cta_text'            => 'nullable|string|max:100',
            'badge_text'          => 'nullable|string|max:100',
            'whatsapp_number'     => 'nullable|string|max:20',
            'promo_code'          => 'nullable|string|max:50',
            'meta_title'          => 'nullable|string|max:255',
            'meta_description'    => 'nullable|string|max:500',
            'is_active'           => 'nullable|boolean',
            'product_image'       => 'nullable|image|max:2048',
            'background_image'    => 'nullable|image|max:2048',
            'gallery_images.*'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('product_image')) {
            if ($landingPage->product_image && \Storage::disk('public')->exists($landingPage->product_image)) {
                \Storage::disk('public')->delete($landingPage->product_image);
            }
            $data['product_image'] = $request->file('product_image')->store('landing-pages', 'public');
        }

        if ($request->hasFile('background_image')) {
            if ($landingPage->background_image && \Storage::disk('public')->exists($landingPage->background_image)) {
                \Storage::disk('public')->delete($landingPage->background_image);
            }
            $data['background_image'] = $request->file('background_image')->store('landing-pages', 'public');
        }

        if ($request->hasFile('gallery_images')) {
            // Delete old gallery images
            $oldGallery = json_decode($landingPage->gallery_images, true) ?: [];
            foreach ($oldGallery as $oldImg) {
                if (\Storage::disk('public')->exists($oldImg)) {
                    \Storage::disk('public')->delete($oldImg);
                }
            }

            $gallery = [];
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('landing-pages', 'public');
            }
            $data['gallery_images'] = json_encode($gallery);
        }

        $data['is_active'] = $request->boolean('is_active', true);

        $landingPage->update($data);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page updated successfully!');
    }

    public function destroy(LandingPage $landingPage)
    {
        if ($landingPage->product_image && \Storage::disk('public')->exists($landingPage->product_image)) {
            \Storage::disk('public')->delete($landingPage->product_image);
        }
        if ($landingPage->background_image && \Storage::disk('public')->exists($landingPage->background_image)) {
            \Storage::disk('public')->delete($landingPage->background_image);
        }
        $gallery = json_decode($landingPage->gallery_images, true) ?: [];
        foreach ($gallery as $img) {
            if (\Storage::disk('public')->exists($img)) {
                \Storage::disk('public')->delete($img);
            }
        }

        $landingPage->delete();

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page deleted successfully!');
    }
}
