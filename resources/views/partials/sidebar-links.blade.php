@php
    $user = auth()->user();
    $userRole = $user->role ?? null;

    $prefix = match ($userRole) {
        'super_admin' => 'admin',
        'kepala_unit' => 'kepala-unit',
        'pegawai' => 'pegawai',
        default => '',
    };

    $links = [
        [
            'label' => 'Dashboard',
            'name' => 'dashboard.*',
            'role' => ['super_admin', 'kepala_unit', 'pegawai'],
            'icon' => 'fas fa-tachometer-alt',
        ],
        [
            'label' => 'Tambah User',
            'name' => 'create-user',
            'role' => ['super_admin'],
            'icon' => 'fas fa-user-plus',
        ],
        [
            'label' => 'Kelola Unit',
            'name' => 'jurusan.*',
            'role' => ['super_admin'],
            'icon' => 'fas fa-building',
        ],
        [
            'label' => 'Kelola Divisi',
            'name' => 'prodi.*',
            'role' => ['super_admin'],
            'icon' => 'fas fa-sitemap',
        ],
        [
            'label' => 'Kelola Lokasi',
            'name' => 'lokasi.*',
            'role' => ['super_admin'],
            'icon' => 'fas fa-map-marker-alt',
        ],
        [
            'label' => 'Kelola Kendaraan',
            'name' => 'kendaraan.*',
            'role' => ['super_admin'],
            'icon' => 'fas fa-car-side',
        ],
        
        [
            'label' => 'Kendaraan',
            'name' => 'kendaraan.*',
            'role' => ['pegawai'],
            'icon' => 'fas fa-car',
        ],
        [
            'label' => 'Monitoring GPS',
            'name' => 'monitoring.index',
            'role' => ['super_admin',],
            'icon' => 'fas fa-map-marked-alt',
        ],
        [
            'label' => 'Peminjaman',
            'name' => 'peminjaman.*',
            'role' => ['kepala_unit', 'pegawai'],
            'icon' => 'fas fa-clipboard-list',
        ],
        [
            'label' => 'Pengembalian',
            'name' => 'pengembalian.*',
            'role' => ['kepala_unit'],
            'icon' => 'fas fa-undo',
        ],
        [
            'label' => 'Aktivitas',
            'name' => 'aktivitas.*',
            'role' => ['kepala_unit', 'pegawai'],
            'icon' => 'fas fa-chart-line',
        ],
        
    ];
@endphp

<ul class="nav flex-column">
    @foreach ($links as $link)
        @if (in_array($userRole, $link['role']))
            @php
                $routeName = $prefix . '.' . $link['name'];
                $isActive = request()->routeIs($routeName);
            @endphp
            <li class="nav-item">
                <a href="{{ route(str_replace('.*', '.index', $routeName)) }}"
                    class="nav-link text-white text-uppercase {{ $isActive ? 'bg-secondary' : '' }}">
                    <i class="{{ $link['icon'] }} me-2"></i>{{ $link['label'] }}
                </a>
            </li>
        @endif
    @endforeach
</ul>
