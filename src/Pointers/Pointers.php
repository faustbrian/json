<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Pointers;

use Cline\Json\Exceptions\IntersectingPointersException;
use Cline\Json\ValueObjects\Tree;

use function count;
use function end;
use function str_starts_with;

/**
 * The JSON pointers aggregate.
 *
 * This registry validates pointer combinations up front, tracks the currently
 * matched pointer during traversal, and remembers which pointers have already
 * been satisfied so the parser can stop early when possible.
 */
final class Pointers
{
    /**
     * The JSON pointers.
     *
     * @var array<Pointer>
     */
    private array $pointers = [];

    /**
     * The JSON pointer matching with the current tree.
     */
    private Pointer $matching;

    /**
     * The list of pointers that were found within the JSON.
     *
     * @var array<string, bool>
     */
    private array $found = [];

    /**
     * Add the given pointer
     */
    public function add(Pointer $pointer): void
    {
        foreach ($this->pointers as $existingPointer) {
            if (
                str_starts_with((string) $existingPointer, $pointer.'/')
                || str_starts_with((string) $pointer, $existingPointer.'/')
            ) {
                throw IntersectingPointersException::forPointers($existingPointer, $pointer);
            }
        }

        $this->pointers[] = $pointer;
    }

    /**
     * Retrieve the pointer matching the current tree
     */
    public function matching(): Pointer
    {
        return $this->matching ??= $this->pointers[0] ?? new Pointer('');
    }

    /**
     * Retrieve the pointer matching the given tree
     */
    public function matchTree(Tree $tree): Pointer
    {
        if (count($this->pointers) < 2) {
            return $this->matching;
        }

        $pointers = [];
        $originalTree = $tree->original();

        foreach ($this->pointers as $pointer) {
            if ($pointer->referenceTokens == $originalTree) {
                return $this->matching = $pointer;
            }

            foreach ($originalTree as $depth => $key) {
                if (!$pointer->depthMatchesKey($depth, $key)) {
                    continue 2;
                }

                if (isset($pointers[$depth])) {
                    continue;
                }

                $pointers[$depth] = $pointer;
            }
        }

        return $this->matching = end($pointers) ?: $this->matching;
    }

    /**
     * Mark the given pointer as found
     */
    public function markAsFound(): Pointer
    {
        if (!$this->matching->wasFound) {
            $this->found[(string) $this->matching] = $this->matching->wasFound = true;
        }

        return $this->matching;
    }

    /**
     * Determine whether all pointers were found in the given tree
     */
    public function wereFoundInTree(Tree $tree): bool
    {
        return count($this->pointers) === count($this->found)
            && $this->pointers !== []
            && !$this->matching->includesTree($tree);
    }
}
