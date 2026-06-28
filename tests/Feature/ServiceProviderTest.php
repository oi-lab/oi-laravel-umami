<?php

it('loads the package configuration', function () {
    expect(config('oi-laravel-umami'))->toBeArray();
});
