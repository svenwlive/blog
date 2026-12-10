<div class="space-y-4">
    <div>
        <label for="title" class="label">Pealkiri</label>
        <input id="title" name="title" class="input input-bordered w-full @error('title') input-error @enderror" value="{{ old('title', $post->title ?? '') }}" required maxlength="255" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title') <p id="title-error" class="text-error" role="alert">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="body" class="label">Sisu</label>
        <textarea id="body" name="body" rows="10" class="textarea textarea-bordered w-full @error('body') textarea-error @enderror" required @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body', $post->body ?? '') }}</textarea>
        @error('body') <p id="body-error" class="text-error" role="alert">{{ $message }}</p> @enderror
    </div>
    <button class="btn btn-primary" type="submit">Salvesta</button>
    <a class="btn" href="{{ route('admin.posts.index') }}">Tagasi</a>
</div>
