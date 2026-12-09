<?php

declare(strict_types=1);

// variables4
//
// Reading an array key that does not exist is a warning. The null coalescing
// operator `??` supplies a default instead: it gives the left side when that
// exists and is not null, and the right side otherwise.
//
//   $name = $form['name'] ?? 'guest';

$config = ['host' => 'localhost'];

$host = $config['host'];
// TODO: fall back to 3306 when no port is configured.
$port = $config['port'];

// ---- checks: no need to change anything below this line ----
assert_same('localhost', $host);
assert_same(3306, $port);
