@if ($allNews->isEmpty())
    <h4>Data berita tidak ada!</h4>
@else
    <div id="posts" class="small-thumbs">

        @foreach ($allNews as $news)
            <div class="entry clearfix">
                <div class="entry-image">
                    <a href="#"><img src="{{ $news->photoPath("medium") }}" alt="{{ $news->title }}"></a>
                </div>
                <div class="entry-c">
                    <div class="entry-title">
                        <h2><a href="{{ route('site.news.show', $news->slug) }}">{{ $news->title }}</a></h2>
                    </div>
                    <ul class="entry-meta clearfix">
                        <li><i class="icon-calendar3"></i> {{ $news->publishDate() }}</li>
                        <li><i class="icon-user"></i> {{ $news->author->full_name }}</li>
                        <li><i class="icon-eye"></i>  {{ views($news)->count() }} kali</li>
                    </ul>
                    <div class="entry-content">
                        <p>{!! $news->truncateContent() !!}</p>
                        <a href="{{ route('site.news.show', $news->slug) }}"class="more-link">Selengkapnya</a>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    <div class="row mb-3">
        <div class="col-4"></div>
        <div class="col-4">{{ $allNews->links() }}</div>
        <div class="col-4"></div>
    </div>
@endif
