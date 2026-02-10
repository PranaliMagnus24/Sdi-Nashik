@foreach ($menus[$parentId] ?? [] as $menu)
    @php
        $children = $menus[$menu->id] ?? [];
        $hasChildren = count($children) > 0;
        $menuLink = $menu->route ? route($menu->route) : ($menu->url ?? '#');
        $menuTarget = $menu->url ? '_blank' : '_self';
    @endphp

@if ($hasChildren)
    <li class="nav-item {{ $parentId !== null ? 'dropdown-submenu' : 'dropdown' }}">
        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            {{ $menu->title }}
        </a>
        <ul class="dropdown-menu">
            @include('partials.nav-item', ['menus' => $menus, 'parentId' => $menu->id])
        </ul>
    </li>
@else
    <li class="nav-item">
        <a class="nav-link" href="{{ $menuLink }}">
            {{ $menu->title }}
        </a>
    </li>
@endif

@endforeach
