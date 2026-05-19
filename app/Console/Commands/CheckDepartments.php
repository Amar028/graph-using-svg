<?php

namespace App\Console\Commands;

use App\Models\Department;
use Illuminate\Console\Command;

class CheckDepartments extends Command
{
    protected $signature = 'check:departments {--depth=2}';
    protected $description = 'Check seeded departments';

    public function handle(): int
    {
        $depth = (int) $this->option('depth');
        
        $this->info('Total departments: ' . Department::count());
        $this->line('');
        
        foreach (Department::root()->get() as $d) {
            $this->showDepartment($d, 0, $depth);
        }
        
        return Command::SUCCESS;
    }
    
    protected function showDepartment(Department $dept, int $indent, int $maxDepth): void
    {
        $prefix = str_repeat('  ', $indent);
        $type = $dept->is_leaf ? '[LEAF]' : '[FOLDER]';
        $this->line("{$prefix}{$dept->name} {$type}");
        
        if ($indent < $maxDepth && !$dept->is_leaf) {
            foreach ($dept->activeChildren as $child) {
                $this->showDepartment($child, $indent + 1, $maxDepth);
            }
        }
    }
}