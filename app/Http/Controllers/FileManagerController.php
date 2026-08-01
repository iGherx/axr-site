<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileManagerController extends Controller
{
    private const ROOT_DIRECTORY = 'file-manager';

    public function index(Request $request): View
    {
        $relativePath = $this->resolvePathFromQuery($request->query('path'));
        $storagePath = $this->storagePath($relativePath);

        $disk = Storage::disk('public');
        $disk->makeDirectory(self::ROOT_DIRECTORY);

        $folders = collect($disk->directories($storagePath))
            ->map(fn (string $folder): array => [
                'name' => basename($folder),
                'path' => $this->relativeFromStoragePath($folder),
            ])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $folderTree = $this->buildFolderTree(
            collect($disk->allDirectories(self::ROOT_DIRECTORY))
                ->map(fn (string $path): string => $this->relativeFromStoragePath($path))
                ->filter(fn (string $path): bool => $path !== '')
                ->values()
                ->all(),
            $relativePath,
        );

        $files = collect($disk->files($storagePath))
            ->map(function (string $file) use ($disk): array {
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                return [
                    'name' => basename($file),
                    'path' => $this->relativeFromStoragePath($file),
                    'extension' => $extension,
                    'size' => $this->formatBytes($disk->size($file)),
                    'last_modified' => date('M d, Y H:i', $disk->lastModified($file)),
                    'is_image' => in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true),
                    'url' => $disk->url($file),
                ];
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $breadcrumbs = $this->breadcrumbs($relativePath);

        return view('files.index', [
            'relativePath' => $relativePath,
            'breadcrumbs' => $breadcrumbs,
            'folders' => $folders,
            'folderTree' => $folderTree,
            'files' => $files,
        ]);
    }

    public function upload(Request $request): RedirectResponse
    {
        $relativePath = $this->resolvePathFromPayload($request->input('current_path'), 'current_path');

        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,csv', 'max:20480'],
        ]);

        $storagePath = $this->storagePath($relativePath);
        $disk = Storage::disk('public');
        $disk->makeDirectory($storagePath);

        foreach ($request->file('files', []) as $file) {
            $file->store($storagePath, 'public');
        }

        return redirect()
            ->route('files.index', $this->pathQuery($relativePath))
            ->with('status', 'Files uploaded successfully.');
    }

    public function storeFolder(Request $request): RedirectResponse
    {
        $relativePath = $this->resolvePathFromPayload($request->input('current_path'), 'current_path');

        $validated = $request->validate([
            'folder_name' => ['required', 'string', 'min:1', 'max:80', 'regex:/^[A-Za-z0-9._ -]+$/'],
        ]);

        $folderName = trim($validated['folder_name']);

        if ($folderName === '.' || $folderName === '..') {
            throw ValidationException::withMessages([
                'folder_name' => 'Please enter a valid folder name.',
            ]);
        }

        $disk = Storage::disk('public');
        $parentPath = $this->storagePath($relativePath);
        $newFolder = trim($parentPath.'/'.$folderName, '/');

        if ($disk->exists($newFolder)) {
            throw ValidationException::withMessages([
                'folder_name' => 'A file or folder with this name already exists.',
            ]);
        }

        $disk->makeDirectory($newFolder);

        return redirect()
            ->route('files.index', $this->pathQuery($relativePath))
            ->with('status', 'Folder created successfully.');
    }

    public function download(Request $request): StreamedResponse
    {
        $relativeFilePath = $this->resolvePathFromQuery($request->query('path'));

        if ($relativeFilePath === '') {
            abort(404);
        }

        $filePath = $this->storagePath($relativeFilePath);
        $disk = Storage::disk('public');

        if (! $disk->exists($filePath) || ! in_array($this->fileExtension($filePath), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'csv'], true)) {
            abort(404);
        }

        return $disk->download($filePath, basename($filePath));
    }

    private function storagePath(string $relativePath): string
    {
        return $relativePath === ''
            ? self::ROOT_DIRECTORY
            : self::ROOT_DIRECTORY.'/'.$relativePath;
    }

    private function relativeFromStoragePath(string $path): string
    {
        $prefix = self::ROOT_DIRECTORY.'/';

        if ($path === self::ROOT_DIRECTORY) {
            return '';
        }

        return str_starts_with($path, $prefix)
            ? substr($path, strlen($prefix))
            : $path;
    }

    private function resolvePathFromQuery(?string $path): string
    {
        try {
            return $this->sanitizePath($path);
        } catch (\InvalidArgumentException) {
            abort(404);
        }
    }

    private function resolvePathFromPayload(?string $path, string $field): string
    {
        try {
            return $this->sanitizePath($path);
        } catch (\InvalidArgumentException) {
            throw ValidationException::withMessages([
                $field => 'Invalid folder path.',
            ]);
        }
    }

    private function sanitizePath(?string $path): string
    {
        $normalized = trim(str_replace('\\', '/', (string) $path), '/');

        if ($normalized === '') {
            return '';
        }

        $segments = array_values(array_filter(explode('/', $normalized), fn (string $segment): bool => $segment !== ''));

        foreach ($segments as $segment) {
            if ($segment === '.' || $segment === '..') {
                throw new \InvalidArgumentException('Invalid path segment.');
            }

            if (! preg_match('/^[A-Za-z0-9._ -]+$/', $segment)) {
                throw new \InvalidArgumentException('Invalid path segment.');
            }
        }

        return implode('/', $segments);
    }

    private function breadcrumbs(string $relativePath): array
    {
        if ($relativePath === '') {
            return [
                ['label' => 'Root', 'path' => ''],
            ];
        }

        $segments = explode('/', $relativePath);
        $trail = [
            ['label' => 'Root', 'path' => ''],
        ];

        $path = '';

        foreach ($segments as $segment) {
            $path = $path === '' ? $segment : $path.'/'.$segment;
            $trail[] = ['label' => $segment, 'path' => $path];
        }

        return $trail;
    }

    private function pathQuery(string $relativePath): array
    {
        return $relativePath === '' ? [] : ['path' => $relativePath];
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1).' KB';
        }

        if ($bytes < 1073741824) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        return number_format($bytes / 1073741824, 1).' GB';
    }

    private function fileExtension(string $path): string
    {
        return strtolower(pathinfo($path, PATHINFO_EXTENSION));
    }

    private function buildFolderTree(array $folderPaths, string $currentPath): array
    {
        sort($folderPaths, SORT_NATURAL | SORT_FLAG_CASE);

        return $this->buildTreeNodes('', $folderPaths, $currentPath);
    }

    private function buildTreeNodes(string $parentPath, array $folderPaths, string $currentPath): array
    {
        $prefix = $parentPath === '' ? '' : $parentPath.'/';
        $seen = [];
        $nodes = [];

        foreach ($folderPaths as $path) {
            if (! str_starts_with($path, $prefix)) {
                continue;
            }

            $remaining = substr($path, strlen($prefix));

            if ($remaining === '') {
                continue;
            }

            $segment = str_contains($remaining, '/')
                ? strstr($remaining, '/', true)
                : $remaining;

            if ($segment === false || isset($seen[$segment])) {
                continue;
            }

            $seen[$segment] = true;

            $nodePath = $prefix.$segment;
            $children = $this->buildTreeNodes($nodePath, $folderPaths, $currentPath);
            $isActive = $currentPath === $nodePath;
            $isAncestor = $currentPath !== '' && str_starts_with($currentPath, $nodePath.'/');

            $nodes[] = [
                'name' => $segment,
                'path' => $nodePath,
                'active' => $isActive,
                'expanded' => $isActive || $isAncestor,
                'has_children' => count($children) > 0,
                'children' => $children,
            ];
        }

        usort($nodes, fn (array $left, array $right): int => strnatcasecmp($left['name'], $right['name']));

        return $nodes;
    }
}