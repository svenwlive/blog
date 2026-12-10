<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('post management uses English interface text', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create(['title' => 'A sample post']);
    $this->actingAs($user);
    $this->get('/admin/posts')->assertOk()->assertSeeText('Posts')->assertSeeText('New post')
        ->assertSeeText('Title')->assertSeeText('Created')->assertSeeText('Actions')
        ->assertSeeText('View')->assertSeeText('Edit')->assertSeeText('Delete');
    $this->get('/admin/posts/create')->assertOk()->assertSeeText('New post')->assertSeeText('Content')->assertSeeText('Save');
    $this->get("/admin/posts/{$post->id}/edit")->assertOk()->assertSeeText('Edit post');
    $this->post('/admin/posts', ['title' => 'Fresh post', 'body' => 'Content'])
        ->assertSessionHas('status', 'Post created.');
});

test('post form groups its action controls for alignment', function () {
    $this->actingAs(User::factory()->create());
    $response = $this->get(route('admin.posts.create'))->assertOk();
    $dom = new DOMDocument;
    @$dom->loadHTML($response->getContent());
    $xpath = new DOMXPath($dom);
    expect($xpath->query("//div[contains(concat(' ', normalize-space(@class), ' '), ' flex ')][button[normalize-space(.)='Save'] and a[normalize-space(.)='Back']]")->length)->toBe(1);
});

test('authenticated users may list and create their own posts', function () {
    $user = User::factory()->create();
    expect($user->can('viewAny', Post::class))->toBeTrue()
        ->and($user->can('create', Post::class))->toBeTrue();
});

test('authenticated users can create a post', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/admin/posts', [
        'title' => 'Esimene postitus',
        'body' => 'Postituse sisu',
    ]);

    $response->assertRedirect('/admin/posts')->assertSessionHas('status');
    $this->assertDatabaseHas('posts', ['title' => 'Esimene postitus', 'body' => 'Postituse sisu', 'user_id' => $user->id]);
});

test('a different user cannot modify a post', function () {
    $owner = User::factory()->create();
    $post = Post::factory()->for($owner)->create(['title' => 'Protected post']);
    $this->actingAs(User::factory()->create());

    $this->get('/admin/posts')->assertOk()->assertDontSee('Protected post');
    $this->get("/admin/posts/{$post->id}")->assertForbidden();
    $this->get("/admin/posts/{$post->id}/edit")->assertForbidden();
    $this->put("/admin/posts/{$post->id}", ['title' => 'Tampered', 'body' => 'Tampered'])->assertForbidden();
    $this->delete("/admin/posts/{$post->id}")->assertForbidden();
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Protected post']);
    $this->get("/posts/{$post->id}")->assertOk()->assertSee('Protected post');
});

test('ownership cannot be assigned or transferred through submitted fields', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $this->actingAs($user)->post('/admin/posts', [
        'title' => 'My post', 'body' => 'Body', 'user_id' => $other->id,
    ])->assertRedirect('/admin/posts');
    $post = Post::where('title', 'My post')->firstOrFail();
    expect($post->user_id)->toBe($user->id);
    $this->put("/admin/posts/{$post->id}", [
        'title' => 'Still mine', 'body' => 'Body', 'user_id' => $other->id,
    ])->assertRedirect('/admin/posts');
    expect($post->fresh()->user_id)->toBe($user->id);
});

test('legacy posts without an owner stay public but cannot be managed', function () {
    $post = Post::factory()->create(['title' => 'Legacy post', 'user_id' => null]);
    $this->actingAs(User::factory()->create());
    $this->get('/admin/posts')->assertOk()->assertDontSee('Legacy post');
    $this->get("/posts/{$post->id}")->assertOk()->assertSee('Legacy post');
    $this->get("/admin/posts/{$post->id}/edit")->assertForbidden();
    $this->delete("/admin/posts/{$post->id}")->assertForbidden();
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
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create(['title' => '<script>Pealkiri</script>', 'body' => 'Sisu']);
    $this->actingAs($user);

    $this->get('/admin/posts')->assertOk()->assertSee($post->title)->assertDontSee($post->title, false);
    $this->get('/admin/posts/create')->assertOk()->assertSee('Title')->assertSee('Content');
    $this->get("/admin/posts/{$post->id}")->assertOk()->assertSee($post->title)->assertSee('Sisu');
    $this->get("/admin/posts/{$post->id}/edit")->assertOk()->assertSee($post->title)->assertSee('Sisu');
});

test('a post body is required when creating a post', function () {
    $this->actingAs(User::factory()->create());
    $this->from('/admin/posts/create')->post('/admin/posts', ['title' => 'Title', 'body' => ''])
        ->assertRedirect('/admin/posts/create')->assertSessionHasErrors('body');
});

test('posts are validated when created and updated', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    $this->actingAs($user);

    $this->from('/admin/posts/create')->post('/admin/posts', ['title' => '', 'body' => ['bad']])
        ->assertRedirect('/admin/posts/create')->assertSessionHasErrors(['title', 'body']);
    $this->from("/admin/posts/{$post->id}/edit")->put("/admin/posts/{$post->id}", ['title' => str_repeat('x', 256)])
        ->assertSessionHasErrors('title');
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => $post->title]);
});

test('authenticated users can update and delete posts', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    $this->actingAs($user);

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
