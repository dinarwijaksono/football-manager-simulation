<section>
    @if (!$seasons->isEmpty())
        <div class="w-full shadow-sm flex justify-end">
            <div class="join m-2 justify-end w-2/12">
                <button type="button" wire:click="previousSeason" @disabled($currentIndexSeason == count($seasons) - 1)
                    class="join-item btn btn-xs btn-info w-3/12">«</button>
                <button class="join-item btn btn-xs btn-info w-6/12">{{ $seasons[$currentIndexSeason]->season }}</button>
                <button type="button" wire:click="nextSeason" @disabled($currentIndexSeason == 0)
                    class="join-item btn btn-xs btn-info w-3/12">»</button>
            </div>
        </div>

        <div class="card w-full bg-base-100 shadow-sm">
            <div class="card-body">
                @foreach ($matchSchedule as $period => $matchs)
                    <div class="mb-4">
                        <p class="text-center">{{ $period }}</p>
                        <table class="table table-sm">
                            <tbody>
                                @foreach ($matchs as $match)
                                    <tr class="text-center">
                                        <td class="w-2/12">{{ date('j F Y', $match->match_date) }}</td>
                                        <td class="w-2/12 text-info"><a
                                                href="/competition/info/{{ $match->division_id }}">{{ $match->division_name }}</a>
                                        </td>
                                        <td @class([
                                            'w-2/12',
                                            'text-emerald-400' => $match->home_club_id == $myClubId,
                                        ])><a
                                                href="/club/info/{{ $match->home_club_id }}">{{ $match->home_club_name }}</a>
                                        </td>
                                        @if ($match->type == 'finished')
                                            <td class="w-1/12">{{ $match->home_score }}</td>
                                            <td class="w-1/12">-</td>
                                            <td class="w-1/12">{{ $match->away_score }}</td>
                                        @else
                                            <td colspan="3" class="w-3/12">-</td>
                                        @endif
                                        <td @class([
                                            'w-2/12',
                                            'text-emerald-400' => $match->away_club_id == $myClubId,
                                        ])><a
                                                href="/club/info/{{ $match->away_club_id }}">{{ $match->away_club_name }}</a>
                                        </td>
                                        <td class="w-1/12"><a href="/timetable/match-result/{{ $match->match_id }}"
                                                class="text-primary w-full">Detail</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach

            </div>
        </div>
    @else
        <div class="card w-full bg-base-100 shadow-sm">
            <div class="card-body">
                <p class="text-center italic">- Belum ada jadwal -</p>
            </div>
        </div>
    @endif
</section>
