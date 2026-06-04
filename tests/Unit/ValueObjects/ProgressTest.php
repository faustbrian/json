<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\ValueObjects\Progress;

it('tracks the progress', function (): void {
    $progress = new Progress();

    expect($progress)
        ->current()->toBe(0)
        ->total()->toBeNull()
        ->format()->toBeNull()
        ->percentage()->toBeNull()
        ->fraction()->toBeNull();

    $progress->setTotal(200)->setCurrent(33);

    expect($progress)
        ->current()->toBe(33)
        ->total()->toBe(200)
        ->format()->toBe('16.5%')
        ->percentage()->toBe(16.5)
        ->fraction()->toBe(0.165);
});
