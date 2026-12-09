<?php

declare(strict_types=1);

// enums1
//
// An enum is a type with a fixed set of values, its cases. A "backed" enum
// also gives every case a string or int value, handy for databases and JSON:
//
//   enum Size: string
//   {
//       case Small = 's';
//       case Large = 'l';
//   }
//
//   Size::Small->value   // 's'
//   Size::from('l')      // Size::Large
//   Size::cases()        // [Size::Small, Size::Large]

// TODO: define a string-backed enum Status with the cases
//       Draft ('draft') and Published ('published').

// ---- checks: no need to change anything below this line ----
assert_same('draft', Status::Draft->value);
assert_same(Status::Published, Status::from('published'));
assert_same(2, count(Status::cases()));
