<x-layout :title="$article->title">
    <aside class="spread__margin">
        <p class="margin-note">
            <time
                datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('F j, Y') }}</time><br>
            <a href="{{ route('users.show', $article->user) }}">
                {{ $article->user->name }}
            </a>
        </p>
        @if ($article->status->note())
            <p class="margin-note">{{ $article->status->note() }}</p>
        @endif
        @canany(['update', 'delete'], $article)
            <ul class="margin-actions">
                @can('update', $article)
                    <li>
                        <a href="{{ route('articles.edit', $article) }}">
                            {{ __('Edit') }}
                        </a>
                    </li>
                @endcan

                @can('delete', $article)
                    <li>
                        <form method="POST" action="{{ route('articles.destroy', $article) }}"
                            data-confirm="{{ __('Are you sure you want to delete this article?') }}">
                            @csrf
                            @method('DELETE')
                            <button class="link-button" type="submit">{{ __('Delete') }}</button>
                        </form>
                    </li>
                @endcan
            </ul>
        @endcanany
    </aside>

    <article class="spread__text">
        <h1 class="title">{{ $article->title }}</h1>
        @if ($article->image)
            <img class="article-image" src="{{ $article->image }}" alt="">
        @endif
        <div class="prose">
            @foreach (preg_split('/\R{2,}/', trim($article->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </article>
</x-layout>
