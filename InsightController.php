<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InsightController extends Controller
{
    public function generate(Request $request)
    {
        $text = (string) $request->input('text', '');
        if (trim($text) === '') {
            return response()->json(['error' => 'No text provided'], 422);
        }

        // Set your python binary. On Windows you may need a full path.
        // In .env you can add: PYTHON_BIN="python"  OR  "C:\Path\to\python.exe"
        $pythonBin = env('PYTHON_BIN', 'python'); // try 'python3' on Linux/Mac if needed
        $pythonScript = base_path('python_backend/generate_insight.py');

        $descriptorspec = [
            0 => ["pipe", "r"], // stdin
            1 => ["pipe", "w"], // stdout
            2 => ["pipe", "w"], // stderr
        ];

        // Quote paths to handle spaces (especially on Windows)
        $cmd = "\"{$pythonBin}\" \"{$pythonScript}\"";
        $process = proc_open($cmd, $descriptorspec, $pipes);

        if (!is_resource($process)) {
            return response()->json(['error' => 'Could not start Python process'], 500);
        }

        fwrite($pipes[0], $text);
        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $status = proc_close($process);

        if ($status !== 0) {
            return response()->json(['error' => trim($error) ?: 'Python script failed'], 500);
        }

        $result = json_decode($output, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['error' => 'Invalid JSON from Python', 'raw' => $output], 500);
        }

        return response()->json($result);
    }
}
