<?php

declare(strict_types=1);

/**
 * Generates a JSON matrix of packages to split from src/Sylius/*
 * Excludes Behat directory
 *
 * Output format:
 * [
 *   {"name": "core", "directory": "src/Sylius/Component/Core", "repository": "Core"},
 *   {"name": "core-bundle", "directory": "src/Sylius/Bundle/CoreBundle", "repository": "CoreBundle"},
 *   ...
 * ]
 */

$packages = [];
$basePath = __DIR__ . '/../../src/Sylius';

// Components: src/Sylius/Component/{Name} → Sylius/{Name}
$componentPath = $basePath . '/Component';
if (is_dir($componentPath)) {
    foreach (new DirectoryIterator($componentPath) as $dir) {
        if ($dir->isDot() || !$dir->isDir()) {
            continue;
        }

        $name = $dir->getFilename();
        $packages[] = [
            'name' => strtolower($name),
            'directory' => 'src/Sylius/Component/' . $name,
            'repository' => $name,
        ];
    }
}

// Bundles: src/Sylius/Bundle/{Name}Bundle → Sylius/Sylius{Name}Bundle
$bundlePath = $basePath . '/Bundle';
if (is_dir($bundlePath)) {
    foreach (new DirectoryIterator($bundlePath) as $dir) {
        if ($dir->isDot() || !$dir->isDir()) {
            continue;
        }

        $name = $dir->getFilename();
        $packages[] = [
            'name' => strtolower(preg_replace('/Bundle$/', '', $name)) . '-bundle',
            'directory' => 'src/Sylius/Bundle/' . $name,
            'repository' => 'Sylius' . $name,
        ];
    }
}

// Abstractions: src/Sylius/Abstraction/{Name} → Sylius/{Name}Abstraction
$abstractionPath = $basePath . '/Abstraction';
if (is_dir($abstractionPath)) {
    foreach (new DirectoryIterator($abstractionPath) as $dir) {
        if ($dir->isDot() || !$dir->isDir()) {
            continue;
        }

        $name = $dir->getFilename();
        $packages[] = [
            'name' => strtolower($name) . '-abstraction',
            'directory' => 'src/Sylius/Abstraction/' . $name,
            'repository' => $name . 'Abstraction',
        ];
    }
}

// Sort by name for consistent ordering
usort($packages, fn ($a, $b) => $a['name'] <=> $b['name']);

echo json_encode($packages, JSON_UNESCAPED_SLASHES);
