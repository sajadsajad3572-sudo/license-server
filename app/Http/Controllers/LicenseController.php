<?php

namespace App\Http\Controllers;
use App\Models\License;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LicenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // License::create([
        //     'user_id' => 1,
        //     'license_key' => "ABC123",
        //     'expires_at' => now()->addDays(),
        // ]);
    License::create([
   'license_key' => 'ABC123'
]);
    }


    public function all()
{
    return response()->json(
        License::latest()->get()
    );
}

    public function check(Request $request)
    {
        $request->validate([
            'license_key' => 'required'
        ]);

        $license = License::where(
            'license_key',
            $request->license_key
        )->first();

        if (!$license) {

            return response()->json([
                'status' => false,
                'message' => 'Invalid License'
            ]);

        }

        if (!$license->status) {

            return response()->json([
                'status' => false,
                'message' => 'License Disabled'
            ]);

        }

        if (!$license->status) {

    return response()->json([
        'status' => false,
        'message' => 'License Disabled'
    ]);

}

if (
    $license->expired_at &&
    now()->gt($license->expired_at)
) {

    return response()->json([
        'status' => false,
        'message' => 'License Expired'
    ]);

}

return response()->json([
    'status' => true,
    'message' => 'License Valid'
]);

        return response()->json([
            'status' => true,
            'message' => 'License Valid'
        ]);
    }


    public function generate()
{
    $key = strtoupper(
        Str::random(5) . '-' .
        Str::random(5) . '-' .
        Str::random(5)
    );


    do {

    $key = strtoupper(
        Str::random(5) . '-' .
        Str::random(5) . '-' .
        Str::random(5)
    );

} while (License::where('license_key', $key)->exists());
    $license = License::create([
        'license_key' => $key
    ]);

    return response()->json([
        'status' => true,
        'license' => $license
    ]);
}

    /**
     * Display the specified resource.
     */
    public function show(License $license)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(License $license)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, License $license)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
  public function disable($id)
{
    $license = License::find($id);

    if (!$license) {

        return response()->json([
            'status' => false,
            'message' => 'License Not Found'
        ]);

    }

    $license->status = false;

    $license->save();

    return response()->json([
        'status' => true,
        'message' => 'License Disabled'
    ]);
}


public function delete($id)
{
    $license = License::find($id);

    if (!$license) {

        return response()->json([
            'status' => false,
            'message' => 'License Not Found'
        ]);

    }

    $license->delete();

    return response()->json([
        'status' => true,
        'message' => 'License Deleted'
    ]);
}
}
