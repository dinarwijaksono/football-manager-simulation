<div class="overflow-x-auto border border-base-content/5 bg-base-100">
    @if (!$season->isEmpty())
        <div class="join m-2 mb-3">
            <button type="button" wire:click="previousSeason" class="join-item btn btn-sm btn-info"
                @disabled($currentSeasonIndex == 0)>«</button>
            <button class="join-item btn btn-sm btn-info">Musim {{ $season[$currentSeasonIndex]->season }}</button>
            <button type="button" wire:click="nextSeason" class="join-item btn btn-sm btn-info"
                @disabled($currentSeasonIndex == count($season) - 1)>»</button>
        </div>

        <table class="table table-sm">
            <thead>
                <tr class="bg-slate-300 text-black text-center border-l-5 border-l-slate-300">
                    <th class="w-1/12 border-b border-slate-400">Pos</th>
                    <th class="w-auto border-b border-slate-400">Club</th>
                    <th class="w-1/12 border-b border-slate-400">Main</th>
                    <th class="w-1/12 border-b border-slate-400">M</th>
                    <th class="w-1/12 border-b border-slate-400">S</th>
                    <th class="w-1/12 border-b border-slate-400">K</th>
                    <th class="w-1/12 border-b border-slate-400">GM</th>
                    <th class="w-1/12 border-b border-slate-400">GK</th>
                    <th class="w-1/12 border-b border-slate-400">SG</th>
                    <th class="w-1/12 border-b border-slate-400">Poin</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($standings as $key)
                    <tr @class([
                        'bg-slate-300 text-black text-center border-l-5 border-l-slate-300',
                        'nth-of-type-1:border-l-primary nth-of-type-2:border-l-primary nth-of-type-3:border-l-primary',
                        'nth-of-type-8:border-l-error nth-of-type-9:border-l-error nth-of-type-10:border-l-error',
                    ])>
                        <td class="w-1/12 font-semibold border-primary">{{ $key->ranking }}</td>
                        <td class="w-auto text-left">
                            <a href="/club/info/{{ $key->club_id }}"
                                @class([
                                    'hover:underline',
                                    'text-green-700 font-semibold' => $profile->club_job_id == $key->club_id,
                                ])>{{ $key->club_name }}</a>
                        </td>
                        <td class="w-1/12 font-semibold">{{ $key->played }}</td>
                        <td class="w-1/12">{{ $key->win }}</td>
                        <td class="w-1/12">{{ $key->draw }}</td>
                        <td class="w-1/12">{{ $key->lost }}</td>
                        <td class="w-1/12">{{ $key->gol_in }}</td>
                        <td class="w-1/12">{{ $key->gol_out }}</td>
                        <td class="w-1/12">{{ $key->gol_difference }}</td>
                        <td class="w-1/12 font-semibold">{{ $key->point }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="join m-2 mb-3 p-4 flex">
            <h1 class="text-center w-full italic">Belum Klasemen sementara<h1>
        </div>
    @endif
</div>
