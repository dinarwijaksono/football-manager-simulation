<nav class="navbar bg-base-100 shadow-sm px-12 flex">
    <div class="navbar-start w-3/12">
        @if (!is_null($profile->club_job_id))
            <a href="/club/info/{{ $club->id }}" class="btn btn-ghost text-xl">{{ $club->name }}</a>
        @endif
    </div>

    <div class="navbar-center flex justify-end w-8/12">
        <ul class="menu menu-horizontal px-1 items-center">
            <li class="px-2 text-slate-400"><a href="/profile">{{ $profile->name }}</a></li>
            <li class="px-2">{{ $currentDate }}</li>
        </ul>
    </div>

    <div class="navbar-end w-1/12">
        <button wire:click="nextDay" class="btn btn-xs btn-primary w-full">Selanjutnya</button>
    </div>
</nav>
