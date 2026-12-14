<?php
/**
 * PHP Malware Detection Test Fixture
 *
 * SAFE SIMULATION ONLY
 * Does not execute commands, create shells, or modify files.
 */

header('Content-Type: application/json');

$tests = [
    'dangerous_functions' => [
        'eval',
        'exec',
        'system',
        'shell_exec',
        'passthru',
        'proc_open',
        'popen',
    ],

    'obfuscation_indicators' => [
        'base64_decode',
        'gzinflate',
        'str_rot13',
        'gzuncompress',
        'hex2bin',
        'chr',
    ],

    'file_operation_indicators' => [
        'file_put_contents',
        'fopen',
        'fwrite',
        'unlink',
        'chmod',
        'move_uploaded_file',
    ],

    'request_indicators' => [
        '$_GET',
        '$_POST',
        '$_REQUEST',
        '$_COOKIE',
        'HTTP_USER_AGENT',
    ],

    'suspicious_patterns' => [
        'assert(',
        'create_function(',
        'php://input',
        'data://',
        'preg_replace',
        'call_user_func',
    ],
];

// These are inert strings, not executable PHP payloads.
$simulated_samples = [
    'shell_signature' =>
        'shell_exec($_GET["cmd"])',

    'encoded_payload' =>
        'eval(base64_decode($payload))',

    'command_execution' =>
        'system($command)',

    'file_upload' =>
        'move_uploaded_file($tmp, $destination)',

    'obfuscated_code' =>
        'gzinflate(base64_decode($payload))',

    'remote_input' =>
        '$_REQUEST["action"]',
];

$results = [];

foreach ($simulated_samples as $name => $sample) {
    $matches = [];

    foreach ($tests as $category => $indicators) {
        foreach ($indicators as $indicator) {
            if (stripos($sample, $indicator) !== false) {
                $matches[] = [
                    'category' => $category,
                    'indicator' => $indicator
                ];
            }
        }
    }

    $results[$name] = [
        'sample' => $sample,
        'detected' => count($matches) > 0,
        'matches' => $matches
    ];
}

echo json_encode([
    'test_name' => 'PHP Malware Detection Simulation',
    'simulation_only' => true,
    'execution_enabled' => false,
    'total_samples' => count($results),
    'detected_samples' => count(array_filter(
        $results,
        fn($r) => $r['detected']
    )),
    'results' => $results
], JSON_PRETTY_PRINT);
