<section>
    <div class="card w-full bg-base-100 shadow-sm">
        <div class="card-body">

            @foreach ($timetable as $period => $matchs)
                <div class="mb-4">
                    <p class="text-center">{{ $period }}</p>
                    <table class="table table-sm">
                        <tbody>
                            @foreach ($matchs as $match)
                                <tr class="text-center bg-red-100/5">
                                    <td class="w-2/12">{{ date('j F', $match->match_date) }}</td>
                                    <td class="w-2/12 text-info"><a
                                            href="/competition/info/{{ $match->division_id }}">{{ $match->division_name }}</a>
                                    </td>
                                    <td @class([
                                        'w-2/12',
                                        'text-emerald-400' => $profile->club_job_id == $match->home_club_id,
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
                                        'text-emerald-400' => $profile->club_job_id == $match->away_club_id,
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
</section>
