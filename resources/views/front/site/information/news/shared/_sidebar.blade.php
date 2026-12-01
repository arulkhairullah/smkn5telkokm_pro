<div class="sidebar-widgets-wrap">

    <div class="widget clearfix">

        <h4>Terakhir dilihat</h4>
        <div id="post-list-footer">

            @foreach ($views as $view)
                <div class="spost clearfix">
                    <div class="entry-image">
                        <a href="#" class="nobg"><img src="{{ $view->photoPath("small") }}" alt="{{ $view->title }}"></a>
                    </div>
                    <div class="entry-c">
                        <div class="entry-title">
                            <h4><a href="{{ route('site.news.show', $view->slug) }}">{{ $view->title }}</a></h4>
                        </div>
                        <ul class="entry-meta">
                            <li>{{ $view->publishDate() }}</li>
                        </ul>
                    </div>
                </div>
            @endforeach

        </div>

    </div>

    <div class="widget clearfix">
        <h4>Kaitan</h4>
        <div class="tagcloud">
            @foreach ($tags as $tag)
                <a href="{{ route('site.news.tag', $tag->slug) }}">{{ $tag->name }}</a>
            @endforeach
        </div>
    </div>

    <div class="widget widget_links mb-5 clearfix">
        <h4>Arsip</h4>
        <ul>
            @foreach ($archives as $archive)
                <li><a href="{{ route('site.news.archive', $archive->year) }}"><div>{{ $archive->year }}</div></a></li>
            @endforeach
        </ul>
    </div>

</div>
