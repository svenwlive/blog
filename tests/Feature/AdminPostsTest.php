<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('authenticated users can create a post', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/admin/posts', [
        'title' => 'Esimene postitus',
        'body' => 'Postituse sisu',
    ]);

    $response->assertRedirect('/admin/posts')->assertSessionHas('status');
    $this->assertDatabaseHas('posts', ['title' => 'Esimene postitus', 'body' => 'Postituse sisu']);
});

test('guests cannot access any admin post route', function () {
    $post = Post::factory()->create();
    foreach ([
        ['get', '/admin/posts'], ['get', '/admin/posts/create'],
        ['post', '/admin/posts'], ['get', "/admin/posts/{$post->id}"],
        ['get', "/admin/posts/{$post->id}/edit"], ['put', "/admin/posts/{$post->id}"],
        ['delete', "/admin/posts/{$post->id}"],
    ] as [$method, $url]) {
        $this->$method($url)->assertRedirect(route('login'));
    }
});

test('admin pages display posts and their forms safely', function () {
    $post = Post::factory()->create(['title' => '<script>Pealkiri</script>', 'body' => 'Sisu']);
    $this->actingAs(User::factory()->create());

    $this->get('/admin/posts')->assertOk()->assertSee($post->title)->assertDontSee($post->title, false);
    $this->get('/admin/posts/create')->assertOk()->assertSee('Pealkiri')->assertSee('Sisu');
    $this->get("/admin/posts/{$post->id}")->assertOk()->assertSee($post->title)->assertSee('Sisu');
    $this->get("/admin/posts/{$post->id}/edit")->assertOk()->assertSee($post->title)->assertSee('Sisu');
});

test('a post body is required when creating a post', function () {
    $this->actingAs(User::factory()->create());
    $this->from('/admin/posts/create')->post('/admin/posts', ['title' => 'Title', 'body' => ''])
        ->assertRedirect('/admin/posts/create')->assertSessionHasErrors('body');
});

test('posts are validated when created and updated', function () {
    $post = Post::factory()->create();
    $this->actingAs(User::factory()->create());

    $this->from('/admin/posts/create')->post('/admin/posts', ['title' => '', 'body' => ['bad']])
        ->assertRedirect('/admin/posts/create')->assertSessionHasErrors(['title', 'body']);
    $this->from("/admin/posts/{$post->id}/edit")->put("/admin/posts/{$post->id}", ['title' => str_repeat('x', 256)])
        ->assertSessionHasErrors('title');
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => $post->title]);
});

test('authenticated users can update and delete posts', function () {
    $post = Post::factory()->create();
    $this->actingAs(User::factory()->create());

    $this->put("/admin/posts/{$post->id}", ['title' => 'Muudetud', 'body' => 'Uus sisu'])
        ->assertRedirect('/admin/posts')->assertSessionHas('status');
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Muudetud', 'body' => 'Uus sisu']);
    $this->delete("/admin/posts/{$post->id}")->assertRedirect('/admin/posts')->assertSessionHas('status');
    $this->assertDatabaseMissing('posts', ['id' => $post->id]);
});

test('missing posts return not found for admin resource actions', function () {
    $this->actingAs(User::factory()->create());
    $this->get('/admin/posts/999999')->assertNotFound();
    $this->get('/admin/posts/999999/edit')->assertNotFound();
    $this->put('/admin/posts/999999', ['title' => 'Title'])->assertNotFound();
    $this->delete('/admin/posts/999999')->assertNotFound();
});
