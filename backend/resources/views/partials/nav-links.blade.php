<ul class="nav flex-column nav-sidebar">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>

    @if (auth()->user()->isAdmin())
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('permintaan.*') ? 'active' : '' }}" href="{{ route('permintaan.index') }}">
                <i class="bi bi-card-checklist"></i> Permintaan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}" href="{{ route('pengguna.index') }}">
                <i class="bi bi-people"></i> Pengguna
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('perangkat-daerah.*') ? 'active' : '' }}" href="{{ route('perangkat-daerah.index') }}">
                <i class="bi bi-building"></i> Perangkat Daerah
            </a>
        </li>
    @elseif (auth()->user()->isDeveloper())
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('permintaan.*') ? 'active' : '' }}" href="{{ route('permintaan.index') }}">
                <i class="bi bi-kanban"></i> Tugas Saya
            </a>
        </li>
    @else
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('permintaan.index') || request()->routeIs('permintaan.show') || request()->routeIs('permintaan.edit') ? 'active' : '' }}" href="{{ route('permintaan.index') }}">
                <i class="bi bi-card-list"></i> Permintaan Saya
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('permintaan.create') ? 'active' : '' }}" href="{{ route('permintaan.create') }}">
                <i class="bi bi-plus-circle"></i> Ajukan Baru
            </a>
        </li>
    @endif
</ul>
