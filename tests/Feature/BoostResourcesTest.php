<?php

use Illuminate\Support\Facades\Blade;
use Symfony\Component\Yaml\Yaml;

function boostPath(string $path = ''): string
{
    return dirname(__DIR__, 2).'/resources/boost'.($path !== '' ? '/'.$path : '');
}

function skillFrontmatter(string $contents): array
{
    expect(preg_match('/\A---\R(.*?)\R---\R/s', $contents, $matches))->toBe(1);

    if (class_exists(Yaml::class)) {
        return Yaml::parse($matches[1]);
    }

    preg_match_all('/^(\w+):\s*(.+)$/m', $matches[1], $pairs);

    return array_combine($pairs[1], array_map('trim', $pairs[2]));
}

it('ships the Boost guideline and skill files', function () {
    expect(boostPath('guidelines/core.blade.php'))->toBeFile()
        ->and(boostPath('skills/feature-voting-integration/SKILL.md'))->toBeFile();
});

it('gives every skill frontmatter whose name matches its folder', function () {
    $skills = glob(boostPath('skills/*/SKILL.md'));

    expect($skills)->not->toBeEmpty();

    foreach ($skills as $skill) {
        $frontmatter = skillFrontmatter(file_get_contents($skill));

        expect($frontmatter['name'] ?? null)->toBe(basename(dirname($skill)))
            ->and(trim((string) ($frontmatter['description'] ?? '')))->not->toBe('');
    }
});

it('renders the guideline through Blade', function () {
    $rendered = Blade::render(file_get_contents(boostPath('guidelines/core.blade.php')));

    expect($rendered)->toContain('FeatureVotingService')
        ->toContain('feature-voting-integration');
});
