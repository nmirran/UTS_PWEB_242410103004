<nav class="navbar">
    <h1>GNS Auto Body Repair</h1>
    <ul>
        <li><a href="{{ route('dashboard', ['username' => request('username')]) }}">Dashboard</a></li>
        <li><a href="{{ route('pengelolaan', ['username' => request('username')]) }}">Pengelolaan</a></li>
        <li><a href="{{ route('profile', ['username' => request('username')]) }}">Profile</a></li>
        <li><a href="{{ route('logout') }}">Logout</a></li>
    </ul>
</nav>
