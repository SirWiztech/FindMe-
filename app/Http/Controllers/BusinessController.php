<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;
use App\Models\Business;
use App\Services\BusinessService;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BusinessController extends Controller
{
    public function __construct(private BusinessService $businesses, private CategoryService $categories) {}

    public function create()
    {
        return Inertia::render('AddBusiness', ['categories' => $this->categories->list()]);
    }

    public function store(StoreBusinessRequest $request)
    {
        $business = $this->businesses->create($request->user(), $request->toData());

        return redirect()->route('business.show', $business)
            ->with('toast', ['type' => 'success', 'title' => 'Added Successfully', 'message' => 'Your business listing is live in the directory.']);
    }

    public function edit(Request $request, Business $business)
    {
        abort_unless($business->user_id === $request->user()->id, 403);

        return Inertia::render('AddBusiness', [
            'categories' => $this->categories->list(),
            'listing' => $this->businesses->formData($business),
        ]);
    }

    public function update(StoreBusinessRequest $request, Business $business)
    {
        abort_unless($business->user_id === $request->user()->id, 403);

        $this->businesses->update($business, $request->toData());

        return redirect()->route('business.show', $business)
            ->with('toast', ['type' => 'success', 'title' => 'Edited Successfully', 'message' => 'Your listing changes are live in the directory.']);
    }

    public function destroy(Request $request, Business $business)
    {
        abort_unless($business->user_id === $request->user()->id, 403);

        $this->businesses->delete($business);

        return redirect()->route('profile.edit')
            ->with('toast', ['type' => 'success', 'title' => 'Deleted Successfully', 'message' => 'Your listing has been removed from the directory.']);
    }

    public function show(Business $business)
    {
        return Inertia::render('Business', ['business' => $this->businesses->details($business)]);
    }

    public function report(Request $request, Business $business)
    {
        $this->businesses->report($business, $request->ip());

        return back();
    }
}
