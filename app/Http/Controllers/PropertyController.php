<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    private function companyId(): int
    {
        return auth()->user()->company_id;
    }

    public function index(Request $request)
    {
        $query = Property::where('company_id', $this->companyId())->with('agent');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('operation')) {
            $query->where('operation', $request->operation);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%");
            });
        }

        $properties = $query->orderByDesc('created_at')->paginate(12)->withQueryString();
        
        $types = Property::$types;
        $operations = Property::$operations;
        $statuses = Property::$statuses;

        return view('properties.index', compact('properties', 'types', 'operations', 'statuses'));
    }

    public function create()
    {
        $agents = Agent::where('company_id', $this->companyId())->where('active', true)->get();
        $types = Property::$types;
        $operations = Property::$operations;
        $statuses = Property::$statuses;
        
        return view('properties.create', compact('agents', 'types', 'operations', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'type'      => 'required|in:' . implode(',', array_keys(Property::$types)),
            'operation' => 'required|in:' . implode(',', array_keys(Property::$operations)),
            'price'     => 'nullable|numeric|min:0',
            'images.*'  => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except(['_token', 'images']);
        $data['company_id'] = $this->companyId();
        
        // Handle images
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $imagePaths[] = $path;
            }
        }
        $data['images'] = $imagePaths;
        
        // Handle boolean fields
        $data['has_pool'] = $request->boolean('has_pool');
        $data['has_garden'] = $request->boolean('has_garden');
        $data['has_terrace'] = $request->boolean('has_terrace');
        $data['furnished'] = $request->boolean('furnished');
        $data['featured'] = $request->boolean('featured');

        Property::create($data);

        return redirect()->route('properties.index')->with('success', 'Propiedad creada exitosamente.');
    }

    public function show(Property $property)
    {
        abort_if($property->company_id !== $this->companyId(), 403);
        $property->load('agent', 'leads.stage');
        
        $types = Property::$types;
        $operations = Property::$operations;
        $statuses = Property::$statuses;
        
        return view('properties.show', compact('property', 'types', 'operations', 'statuses'));
    }

    public function edit(Property $property)
    {
        abort_if($property->company_id !== $this->companyId(), 403);
        
        $agents = Agent::where('company_id', $this->companyId())->where('active', true)->get();
        $types = Property::$types;
        $operations = Property::$operations;
        $statuses = Property::$statuses;
        
        return view('properties.edit', compact('property', 'agents', 'types', 'operations', 'statuses'));
    }

    public function update(Request $request, Property $property)
    {
        abort_if($property->company_id !== $this->companyId(), 403);

        $request->validate([
            'title'     => 'required|string|max:255',
            'type'      => 'required|in:' . implode(',', array_keys(Property::$types)),
            'operation' => 'required|in:' . implode(',', array_keys(Property::$operations)),
            'price'     => 'nullable|numeric|min:0',
            'images.*'  => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except(['_token', '_method', 'images', 'remove_images']);
        
        // Handle images
        $imagePaths = $property->images ?? [];
        
        // Remove selected images
        if ($request->has('remove_images')) {
            foreach ($request->remove_images as $path) {
                if (in_array($path, $imagePaths)) {
                    Storage::disk('public')->delete($path);
                    $imagePaths = array_diff($imagePaths, [$path]);
                }
            }
            // Re-index array
            $imagePaths = array_values($imagePaths);
        }

        // Add new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $imagePaths[] = $path;
            }
        }
        
        $data['images'] = $imagePaths;

        // Handle boolean fields
        $data['has_pool'] = $request->boolean('has_pool');
        $data['has_garden'] = $request->boolean('has_garden');
        $data['has_terrace'] = $request->boolean('has_terrace');
        $data['furnished'] = $request->boolean('furnished');
        $data['featured'] = $request->boolean('featured');

        $property->update($data);

        return redirect()->route('properties.show', $property)->with('success', 'Propiedad actualizada.');
    }

    public function destroy(Property $property)
    {
        abort_if($property->company_id !== $this->companyId(), 403);
        
        // Delete images
        if (!empty($property->images)) {
            foreach ($property->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $property->delete();
        
        return redirect()->route('properties.index')->with('success', 'Propiedad eliminada.');
    }
}
