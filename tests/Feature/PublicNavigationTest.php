<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('guests see public and authentication links in desktop and mobile menus', function () {
    $response = $this->get(route('home'))->assertOk();
    $html = $response->getContent();
    foreach (['home', 'buttons', 'login', 'register'] as $name) {
        expect(substr_count($html, 'href="'.route($name).'"'))->toBeGreaterThanOrEqual(2);
    }
    $response->assertDontSee('href="'.route('admin.posts.index').'"', false)
        ->assertSee('class="menu-active"', false);
});

test('authenticated users see account links and csrf protected logout on both menus', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('buttons'))->assertOk();
    $html = $response->getContent();
    foreach (['admin.posts.index', 'admin.posts.create', 'dashboard', 'profile.edit'] as $name) {
        expect(substr_count($html, 'href="'.route($name).'"'))->toBeGreaterThanOrEqual(2);
    }
    expect(substr_count($html, 'action="'.route('logout').'"'))->toBe(2)
        ->and(substr_count($html, 'name="_token"'))->toBeGreaterThanOrEqual(2);
    $response->assertDontSee('href="'.route('login').'"', false)
        ->assertSee('class="menu-active"', false);
});

test('the layout displays flashed status messages safely', function () {
    $this->withSession(['status' => '<b>Saved</b>'])->get(route('home'))
        ->assertOk()->assertSee('<b>Saved</b>')->assertDontSee('<b>Saved</b>', false)
        ->assertSee('role="alert"', false);
});

test('the buttons page and existing button test remain accessible', function () {
    $this->get('/buttons')->assertOk()->assertSee('Click me');
    $this->get('/button-test')->assertOk()->assertSee('Primary Button');
});

test('the homepage includes navigation to the buttons page', function () {
    $this->get('/')->assertOk()->assertSee('href="'.route('buttons').'"', false);
});
