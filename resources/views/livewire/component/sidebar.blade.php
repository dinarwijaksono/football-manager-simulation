<div>
    <ul class="menu w-full p-4">
        <li class="mb-2"><a href="/dashboard">Dashboard</a></li>

        @if (!is_null($profile->club_job_id))
            <li class="mb-2"><a href="/timetable">Jadwal</a></li>
            <li class="mb-2"><a href="/competition">Kompetisi</a></li>
        @endif
    </ul>
</div>
