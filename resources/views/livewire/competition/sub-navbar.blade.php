<div class="mb-3 bg-base-100 card px-4 py-2">
    <div>
        <h3 class="text-info font-semibold mb-2">{{ $division->name }}</h3>
    </div>

    <ul class="menu menu-xs menu-horizontal rounded-box">
        <li><a href="/competition/info/{{ $competitionId }}" @class(['underline' => $currentPath == 'info'])>Info</a></li>
        <li><a href="/competition/standing/{{ $competitionId }}" @class(['underline' => $currentPath == 'standing'])>Klasemen</a></li>
        <li><a href="/competition/timetable/{{ $competitionId }}" @class(['underline' => $currentPath == 'timetable'])>Jadwal</a></li>
        <li><a>Sejarah</a></li>
    </ul>
</div>
