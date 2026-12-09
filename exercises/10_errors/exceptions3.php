<?php

declare(strict_types=1);

// exceptions3
//
// Cleanup has to happen even when things go wrong. A finally block runs
// after the try block, whether that returned normally or threw:
//
//   try {
//       return $file->read();
//   } finally {
//       $file->close();
//   }

final class Lock
{
    public bool $held = false;
}

function with_lock(Lock $lock, callable $work): mixed
{
    // TODO: release the lock even when $work throws.
    $lock->held = true;
    $result = $work();
    $lock->held = false;

    return $result;
}

// ---- checks: no need to change anything below this line ----
$lock = new Lock();
assert_same('done', with_lock($lock, fn () => 'done'));
assert_same(false, $lock->held);

assert_throws(RuntimeException::class, fn () => with_lock($lock, fn () => throw new RuntimeException('boom')));
assert_same(false, $lock->held);
