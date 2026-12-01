<li id="sidebar-home">
    <a class="waves-effect waves-dark" href="#">
        <i class="icon-speedometer"></i><span class="hide-menu">Dashboard</span>
    </a>
</li>

<li id="sidebar-website">
    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
        <i class="ti-world"></i><span class="hide-menu">Website</span>
    </a>
    <ul aria-expanded="false" class="collapse">
        <li id="submenu-news"><a href="{{ route('app.relation.berita.index') }}">Berita</a></li>
        <li id="submenu-announcement"><a href="{{ route('app.shared.pengumuman.index') }}">Pengumuman</a></li>
    </ul>
</li>
