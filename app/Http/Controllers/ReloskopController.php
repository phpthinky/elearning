<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReloskopController extends Controller
{
    /**
     * Main learning interface.
     * Exam module is embedded in this view (SPA — no page reload).
     */
    public function index()
    {
        return view('reloskop.index');
    }

    /**
     * Optional: standalone exam route (redirects to index SPA).
     * The exam is handled fully client-side inside index.blade.php.
     */
    public function exam()
    {
        return redirect()->route('reloskop.index');
    }

    /**
     * Optional server-side exam submission.
     * Not required — scoring is done client-side.
     * Use this if you want to log results to SQLite.
     */
    public function submitExam(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:80',
            'score' => 'required|integer|min:0',
            'total' => 'required|integer|min:1',
            'date'  => 'required|string',
            'sig'   => 'required|string',
        ]);

        // Optional: verify signature server-side
        $expected = $this->computeSig(
            $validated['name'],
            $validated['score'],
            $validated['date']
        );

        if ($expected !== $validated['sig']) {
            return response()->json(['error' => 'Invalid signature — result may be tampered.'], 422);
        }

        // Optional: persist to SQLite / JSON log
        // \DB::table('exam_results')->insert([
        //     'name'       => $validated['name'],
        //     'score'      => $validated['score'],
        //     'total'      => $validated['total'],
        //     'date'       => $validated['date'],
        //     'sig'        => $validated['sig'],
        //     'created_at' => now(),
        // ]);

        return response()->json(['status' => 'ok', 'score' => $validated['score']]);
    }

    /**
     * Optional: generate QR payload server-side.
     * Not required — QR is generated client-side for offline use.
     */
    public function generateQR(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:80',
            'score' => 'required|integer|min:0',
            'total' => 'required|integer|min:1',
        ]);

        $date = now()->format('F j, Y');
        $sig  = $this->computeSig($validated['name'], $validated['score'], $date);

        $payload = json_encode([
            'app'   => 'SRD',
            'name'  => $validated['name'],
            'score' => $validated['score'],
            'total' => $validated['total'],
            'pct'   => round(($validated['score'] / $validated['total']) * 100),
            'date'  => $date,
            'sig'   => $sig,
        ]);

        return response()->json(['payload' => $payload]);
    }

    /**
     * HMAC signature — must match the simpleHMAC() function in JS.
     * Uses the same djb2 double-pass algorithm for consistency.
     */
    private function computeSig(string $name, int $score, string $date): string
    {
        $secret   = 'SRD-FORX-2025-RELOSKOP';
        $message  = $name . $score . $date;
        $combined = $secret . '|' . $message . '|' . $secret;

        $h1 = 0x811c9dc5;
        $h2 = 0xdeadbeef;

        for ($i = 0; $i < strlen($combined); $i++) {
            $h1 ^= ord($combined[$i]);
            $h1  = ($h1 * 0x01000193) & 0xFFFFFFFF;
        }
        for ($i = strlen($combined) - 1; $i >= 0; $i--) {
            $h2 ^= ord($combined[$i]);
            $h2  = ($h2 * 0x00400003) & 0xFFFFFFFF;
        }

        return str_pad(dechex($h1), 8, '0', STR_PAD_LEFT)
             . str_pad(dechex($h2), 8, '0', STR_PAD_LEFT);
    }
}