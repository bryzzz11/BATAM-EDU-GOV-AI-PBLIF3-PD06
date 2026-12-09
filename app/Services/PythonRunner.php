<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class PythonRunner
{
    /**
     * Resolve executable Python binary across Linux/macOS/Windows environments.
     */
    public static function binary(): string
    {
        $configured = env('PYTHON_BINARY');
        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        foreach (['python3', '/usr/bin/python3', 'python'] as $candidate) {
            $check = new Process(['which', $candidate]);
            $check->run();
            if ($check->isSuccessful() && trim($check->getOutput()) !== '') {
                return trim($check->getOutput());
            }
        }

        return 'python3';
    }

    /**
     * Run a Python script in ai/ and decode JSON stdout safely.
     */
    public static function runJson(string $relativeScriptPath, array $args = [], int $timeoutSeconds = 45): ?array
    {
        try {
            $scriptPath = base_path($relativeScriptPath);
            if (!file_exists($scriptPath)) {
                return null;
            }

            $command = array_merge([self::binary(), $scriptPath], $args);
            $process = new Process($command);
            $process->setTimeout($timeoutSeconds);
            $process->run();

            $output = trim($process->getOutput());
            if ($process->isSuccessful() && $output !== '') {
                $decoded = json_decode($output, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            }

            if (!$process->isSuccessful()) {
                Log::warning("Python script failed ({$relativeScriptPath}): " . ($process->getErrorOutput() ?: $output));
            }
        } catch (\Throwable $e) {
            Log::warning("PythonRunner exception ({$relativeScriptPath}): " . $e->getMessage());
        }

        return null;
    }
}
