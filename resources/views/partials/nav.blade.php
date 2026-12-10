<nav class="bg-base-200 shadow-sm w-full rounded-md" aria-label="Main navigation">
    <div class="navbar">
        <a href="{{ route('home') }}" class="btn btn-ghost text-xl">Blog</a>
        <div class="hidden lg:block ml-auto">
            <ul class="menu menu-horizontal">
                <li><a href="{{ route('home') }}" @class(['menu-active' => request()->routeIs('home', 'posts.show')])>Home</a></li>
                <li><a href="{{ route('buttons') }}" @class(['menu-active' => request()->routeIs('buttons')])>Buttons</a></li>
                @guest
                    <li><a href="{{ route('login') }}" @class(['menu-active' => request()->routeIs('login')])>Log in</a></li>
                    <li><a href="{{ route('register') }}" @class(['menu-active' => request()->routeIs('register')])>Register</a></li>
                @else
                    <li>
                        <details>
                            <summary @class(['menu-active' => request()->routeIs('admin.posts.*')])>Haldus</summary>
                            <ul class="bg-base-200 rounded-box z-10 w-48 p-2">
                                <li><a href="{{ route('admin.posts.index') }}" @class(['menu-active' => request()->routeIs('admin.posts.index')])>Postitused</a></li>
                                <li><a href="{{ route('admin.posts.create') }}" @class(['menu-active' => request()->routeIs('admin.posts.create')])>Uus postitus</a></li>
                            </ul>
                        </details>
                    </li>
                    <li><a href="{{ route('dashboard') }}" @class(['menu-active' => request()->routeIs('dashboard')])>Dashboard</a></li>
                    <li><a href="{{ route('profile.edit') }}" @class(['menu-active' => request()->routeIs('profile.*')])>Profile</a></li>
                    <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form></li>
                @endguest
            </ul>
        </div>
        <details class="dropdown dropdown-end ml-auto lg:hidden">
            <summary class="btn btn-ghost" aria-label="Open navigation menu">Menu</summary>
            <ul class="menu dropdown-content bg-base-200 rounded-box z-10 w-52 p-2 shadow">
                <li><a href="{{ route('home') }}" @class(['menu-active' => request()->routeIs('home', 'posts.show')])>Home</a></li>
                <li><a href="{{ route('buttons') }}" @class(['menu-active' => request()->routeIs('buttons')])>Buttons</a></li>
                @guest
                    <li><a href="{{ route('login') }}" @class(['menu-active' => request()->routeIs('login')])>Log in</a></li>
                    <li><a href="{{ route('register') }}" @class(['menu-active' => request()->routeIs('register')])>Register</a></li>
                @else
                    <li>
                        <details>
                            <summary @class(['menu-active' => request()->routeIs('admin.posts.*')])>Haldus</summary>
                            <ul class="bg-base-200 rounded-box z-10 w-48 p-2">
                                <li><a href="{{ route('admin.posts.index') }}" @class(['menu-active' => request()->routeIs('admin.posts.index')])>Postitused</a></li>
                                <li><a href="{{ route('admin.posts.create') }}" @class(['menu-active' => request()->routeIs('admin.posts.create')])>Uus postitus</a></li>
                            </ul>
                        </details>
                    </li>
                    <li><a href="{{ route('dashboard') }}" @class(['menu-active' => request()->routeIs('dashboard')])>Dashboard</a></li>
                    <li><a href="{{ route('profile.edit') }}" @class(['menu-active' => request()->routeIs('profile.*')])>Profile</a></li>
                    <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form></li>
                @endguest
            </ul>
        </details>
    </div>
</nav>
