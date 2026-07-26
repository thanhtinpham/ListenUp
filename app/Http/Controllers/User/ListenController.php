<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ListenController extends Controller
{
    /**
     * Display the AI Voice & IPA generation interface.
     */
    public function index()
    {
        return view('user.ca.index');
    }

    /**
     * Process the text input to generate IPA transcription and TTS audio file via REST API.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:1000',
            'gender' => 'nullable|string|in:male,female',
        ]);

        $text = $request->input('text');
        $gender = $request->input('gender', 'female');
        
        // Retrieve authenticated user's preferences if logged in
        $user = auth()->user();
        $accent = $user ? ($user->preferred_accent ?? 'en-US') : 'en-US';
        $speed = $user ? (float)($user->preferred_speed ?? 1.0) : 1.0;
        
        $pythonServiceUrl = config('services.python_ai.url', 'http://127.0.0.1:8001');

        try {
            $response = Http::timeout(15)->post("{$pythonServiceUrl}/api/tts/convert", [
                'text' => $text,
                'accent' => $accent,
                'speed' => $speed,
                'gender' => $gender,
            ]);

            if ($response->failed()) {
                Log::error("ListenController: API python trả về lỗi " . $response->status());
                return response()->json(['error' => 'Không thể kết nối với dịch vụ chuyển đổi AI.'], 500);
            }

            return response()->json($response->json());
        } catch (\Exception $e) {
            Log::error("ListenController: Lỗi kết nối API Python: " . $e->getMessage());
            return response()->json(['error' => 'Không thể kết nối với dịch vụ AI.'], 500);
        }
    }
}
