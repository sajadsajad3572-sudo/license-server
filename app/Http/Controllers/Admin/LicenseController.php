<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\License;
use Illuminate\Support\Str;

class LicenseController extends Controller
{





    public function index()
    {
        $licenses = License::latest()->get();

        return view(
            'admin.licenses',
            compact('licenses')
        );
    }

    public function generate()
    {
        do {

            $key = strtoupper(
                Str::random(5) . '-' .
                Str::random(5) . '-' .
                Str::random(5)
            );

        } while (
            License::where(
                'license_key',
                $key
            )->exists()
        );
License::create([
    'license_key' => $key,
    'expired_at' => now()->addDays(30)
]);

        return back();
    }

    public function disable($id)
    {
        $license = License::findOrFail($id);

        $license->status = false;

        $license->save();

        return back();
    }

    public function delete($id)
    {
        $license = License::findOrFail($id);

        $license->delete();

        return back();
    }
}
