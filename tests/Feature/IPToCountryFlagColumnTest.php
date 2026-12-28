<?php

use Filament\Tables\Columns\TextColumn;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Mohammadhprp\IPToCountryFlagColumn\Columns\IPToCountryFlagColumn;

it('creates a filament text column', function () {
    $column = IPToCountryFlagColumn::make('ip');

    expect($column)->toBeInstanceOf(TextColumn::class)
        ->and($column->getFlagPosition())->toBe('right')
        ->and($column->getLocationPosition())->toBe('below')
        ->and($column->getHideIP())->toBeFalse()
        ->and($column->getHideFlag())->toBeFalse()
        ->and($column->getHideLocation())->toBeFalse();
});

it('supports fluent display configuration', function () {
    $column = IPToCountryFlagColumn::make('ip')
        ->hideIP()
        ->hideFlag()
        ->hideLocation()
        ->flagPosition('left')
        ->location('above', ' - ');

    expect($column->getHideIP())->toBeTrue()
        ->and($column->getHideFlag())->toBeTrue()
        ->and($column->getHideLocation())->toBeTrue()
        ->and($column->getFlagPosition())->toBe('left')
        ->and($column->getLocationPosition())->toBe('above');
});

it('resolves an IP without making a network request', function () {
    $column = IPToCountryFlagColumn::make('ip')
        ->record(['ip' => '8.8.8.8'])
        ->locationResolver(fn (string $ip): array => [
            'country_code' => 'US',
            'country_name' => 'United States',
            'city' => 'Mountain View',
        ]);

    expect($column->getIP())->toBe('8.8.8.8')
        ->and($column->getFlag())->toBe('🇺🇸')
        ->and($column->getLocation())->toBe('Mountain View, United States');
});

it('handles invalid and localhost addresses', function (string $ip, string $expected) {
    $column = IPToCountryFlagColumn::make('ip')->record(['ip' => $ip]);

    expect($column->getIP())->toBe($expected);
})->with([
    ['not-an-ip', 'Invalid IP address'],
    ['127.0.0.1', '127.0.0.1 🏠'],
]);

it('does not reuse location data from a previous record', function () {
    $column = IPToCountryFlagColumn::make('ip')
        ->locationResolver(fn (): array => [
            'country_code' => 'US',
            'country_name' => 'United States',
            'city' => 'Mountain View',
        ]);

    $column->record(['ip' => '8.8.8.8']);
    $column->getIP();

    $column->record(['ip' => '127.0.0.1']);

    expect($column->getIP())->toBe('127.0.0.1 🏠')
        ->and($column->getFlag())->toBeNull()
        ->and($column->getLocation())->toBe('');
});

it('formats locations when city or country is hidden', function () {
    $base = fn (): IPToCountryFlagColumn => IPToCountryFlagColumn::make('ip')
        ->record(['ip' => '8.8.8.8'])
        ->locationResolver(fn (): array => [
            'country_code' => 'US',
            'country_name' => 'United States',
            'city' => 'Mountain View',
        ]);

    $countryHidden = $base()->hideCountry();
    $countryHidden->getIP();

    $cityHidden = $base()->hideCity();
    $cityHidden->getIP();

    expect($countryHidden->getLocation())->toBe('Mountain View')
        ->and($cityHidden->getLocation())->toBe('United States');
});

it('renders the registered column view', function () {
    expect(view('filament-ip-to-country-flag-column::columns.ip-to-country-flag-column'))
        ->toBeInstanceOf(View::class);
});

/** Stub the default network request; no public service is contacted by tests. */
class StubbedIPToCountryFlagColumn extends IPToCountryFlagColumn
{
    public int $requests = 0;

    protected function requestLocation(string $ip): Collection
    {
        $this->requests++;

        return collect(['country_code' => 'US', 'city' => 'Mountain View', 'country_name' => 'United States']);
    }
}

it('never sends non-public or multicast addresses to the default location service', function (string $ip) {
    $column = StubbedIPToCountryFlagColumn::make('ip')->record(['ip' => $ip]);

    expect($column->getIP())->toBe($ip)
        ->and($column->requests)->toBe(0)
        ->and($column->getFlag())->toBeNull()
        ->and($column->getLocation())->toBe('');
})->with([
    '10.0.0.1',
    '192.168.1.1',
    '169.254.169.254',
    '100.64.0.1',
    '127.0.0.2',
    '192.0.2.1',
    '224.0.0.1',
    '::1',
    'fc00::1',
    'fe80::1',
    'ff02::1',
    '2001:db8::1',
    '::ffff:192.168.1.1',
]);

it('still resolves public addresses with the default provider and permits an explicit private resolver', function () {
    $column = StubbedIPToCountryFlagColumn::make('ip')->record(['ip' => '8.8.8.8']);
    expect($column->getIP())->toBe('8.8.8.8')->and($column->requests)->toBe(1);

    $column->record(['ip' => '10.0.0.1'])->locationResolver(fn (): array => [
        'country_code' => 'US',
        'country_name' => 'United States',
        'city' => 'Internal',
    ]);

    expect($column->getIP())->toBe('10.0.0.1')
        ->and($column->getLocation())->toBe('Internal, United States')
        ->and($column->requests)->toBe(1);
});

it('bounds the default lookup and verifies TLS without following redirects', function () {
    $column = IPToCountryFlagColumn::make('ip');
    $body = '';
    $options = (new ReflectionMethod($column, 'lookupOptions'))->invokeArgs($column, ['8.8.8.8', &$body]);

    expect($options[CURLOPT_URL])->toBe('https://iplocation.com/')
        ->and($options[CURLOPT_POSTFIELDS])->toBe('ip=8.8.8.8')
        ->and($options[CURLOPT_FOLLOWLOCATION])->toBeFalse()
        ->and($options[CURLOPT_SSL_VERIFYPEER])->toBeTrue()
        ->and($options[CURLOPT_SSL_VERIFYHOST])->toBe(2)
        ->and($options[CURLOPT_CONNECTTIMEOUT_MS])->toBe(2000)
        ->and($options[CURLOPT_TIMEOUT_MS])->toBe(5000);

    $write = $options[CURLOPT_WRITEFUNCTION];
    expect($write(null, str_repeat('a', 262143)))->toBe(262143)
        ->and($write(null, 'b'))->toBe(1)
        ->and($write(null, 'c'))->toBe(0)
        ->and(strlen($body))->toBe(262144);
});
