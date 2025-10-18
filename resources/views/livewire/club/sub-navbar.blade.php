<div class="mb-3 bg-base-100 card px-4 py-2">
    <div>
        <h3 class="text-info font-semibold mb-2">{{ $club->name }}</h3>
    </div>

    <ul class="menu menu-xs menu-horizontal rounded-box">
        <li><a href="/club/info/{{ $club->id }}" @class(['underline' => $currentPath == 'info'])>Info</a></li>
        <li><a>Klasemen</a></li>
        <li><a>Jadwal</a></li>
        <li><a>Sejarah</a></li>
    </ul>
</div>
