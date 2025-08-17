<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateTypeScript extends Command
{
    protected $signature = 'typescript:generate';
    protected $description = 'Generate TypeScript definitions from PHP classes';

    public function handle()
    {
        $this->info('Generating TypeScript definitions...');

        try {
            // Check if output directory exists
            $outputDir = dirname(resource_path('js/types/generated.d.ts'));
            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0755, true);
                $this->info("Created directory: {$outputDir}");
            }

            // Use the working built-in command
            $exitCode = $this->call('typescript:transform');

            if ($exitCode === 0) {
                $this->info('TypeScript definitions generated successfully!');
                $this->line('File: ' . resource_path('js/types/generated.d.ts'));

                // Show what was generated
                if (file_exists(resource_path('js/types/generated.d.ts'))) {
                    $content = file_get_contents(resource_path('js/types/generated.d.ts'));
                    $lines = substr_count($content, "\n");
                    $this->line("Generated {$lines} lines of TypeScript definitions.");
                }
            } else {
                $this->error('Failed to generate TypeScript definitions.');
            }

            return $exitCode;

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }
}
