<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $settings = Pengaturan::all()->pluck('value', 'key');
        return view('admin.pengaturan.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', 'brosur']);

        foreach ($data as $key => $value) {
            $setting = Pengaturan::where('key', $key)->first();
            
            if ($request->hasFile($key) && $setting && $setting->type === 'image') {
                // Delete old logo
                if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                    Storage::disk('public')->delete($setting->value);
                }
                $path = $request->file($key)->store('uploads/logos', 'public');
                $setting->update(['value' => $path]);
            } else if (!$request->hasFile($key)) {
                // For string/text settings, use updateOrCreate to be safe
                Pengaturan::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value, 'type' => 'string'] // Default to string if new
                );
            }
        }

        // Handle Brochure (Multiple Images)
        if ($request->hasFile('brosur')) {
            $setting = Pengaturan::where('key', 'brosur')->first();
            $currentBrosur = json_decode($setting->value, true) ?? [];
            
            foreach ($request->file('brosur') as $file) {
                $path = $file->store('uploads/brosur', 'public');
                $currentBrosur[] = $path;
            }
            
            $setting->update(['value' => json_encode($currentBrosur)]);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui');
    }

    public function deleteBrosur(Request $request)
    {
        $path = $request->path;
        $setting = Pengaturan::where('key', 'brosur')->first();
        $currentBrosur = json_decode($setting->value, true) ?? [];

        if (($key = array_search($path, $currentBrosur)) !== false) {
            unset($currentBrosur[$key]);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $setting->update(['value' => json_encode(array_values($currentBrosur))]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'File tidak ditemukan'], 404);
    }
}
