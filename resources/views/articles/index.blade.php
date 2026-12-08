<x-layout>
    <h1 class="title spread__text">{{ __('Articles') }}</h1>

    @forelse ($articles as $article)
        <article class="entry">
            <p class="entry__meta spread__margin">
                <time datetime="{{ $article->created_at->toDateString() }}">
                    {{ $article->created_at->format('F j, Y') }}
                </time><br>
                <a href="{{ route('users.show', $article->user) }}">
                    {{ $article->user->name }}
                </a>
            </p>

            <h2 class="entry__title spread__text">
                <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
            </h2>
        </article>
    @empty
        <p class="spread__text">
            {{ __('No articles published yet.') }}
            @auth
                <a href="{{ route('articles.create') }}">
                    {{ __('Write the first one') }}
                </a>
            @endauth
        </p>
    @endforelse
</x-layout>
