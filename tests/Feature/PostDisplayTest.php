<?php

use App\Models\Post;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the homepage displays post titles and bodies safely', function () {
    Post::factory()->create(['title' => '<script>bad</script>', 'body' => 'A post body']);

    $this->get('/')->assertOk()
        ->assertSee('<script>bad</script>')
        ->assertDontSee('<script>bad</script>', false)
        ->assertSee('A post body');
});

test('the homepage limits post previews to 150 characters', function () {
    $body = str_repeat('a', 150).'extra content';
    Post::factory()->create(['body' => $body]);

    $this->get('/')->assertOk()
        ->assertSee(str_repeat('a', 150).'...')
        ->assertDontSee('extra content');
});

test('post cards link to a full public post with a way back', function () {
    $post = Post::factory()->create(['title' => 'A public post', 'body' => str_repeat('Full content ', 20).'<script>unsafe</script>']);

    $this->get(route('home'))->assertOk()->assertSee('href="'.route('posts.show', $post).'"', false);
    $this->get(route('posts.show', $post))->assertOk()
        ->assertSee('A public post')->assertSee($post->body)
        ->assertDontSee('<script>unsafe</script>', false)
        ->assertSee('href="'.route('home').'"', false);
    $this->get('/posts/99999999')->assertNotFound();
});

test('the homepage paginates posts after twenty entries', function () {
    Post::factory()->count(20)->create(['title' => 'First page post']);
    Post::factory()->create(['title' => 'Second page post']);

    $this->get('/')->assertOk()->assertSee('Second page post')->assertSee('First page post')
        ->assertSeeInOrder(['Second page post', 'First page post'])
        ->assertSee('join-item btn btn-active', false);
    $this->get('/?page=2')->assertOk()->assertSee('First page post')->assertDontSee('Second page post');
});
