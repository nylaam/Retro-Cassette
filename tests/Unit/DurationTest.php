<?php

use App\Support\Duration;

test('durasi diformat menit:detik', function () {
    expect(Duration::format(875))->toBe('14:35');
    expect(Duration::format(65))->toBe('1:05');
    expect(Duration::format(0))->toBe('0:00');
    expect(Duration::format(null))->toBe('0:00');
    expect(Duration::format('120'))->toBe('2:00');
    expect(Duration::format(-5))->toBe('0:00');
});
