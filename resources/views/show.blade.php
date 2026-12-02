@extends('layout')

@section('title', $name['name'])

@section('content')
    <a href="{{ url()->previous() == url()->current() ? route('index') : url()->previous() }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Vissza</a>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <h1 class="display-5 mb-0 me-2">{{ $name['name'] }}</h1>
                @if (($name['sex'] ?? 0) == 1)
                    <span class="badge bg-info fs-6">férfinév</span>
                @elseif (($name['sex'] ?? 0) == 2)
                    <span class="badge bg-danger fs-6">női név</span>
                @elseif (($name['sex'] ?? 0) == 3)
                    <span class="badge bg-secondary fs-6">uniszex név</span>
                @endif
                @if (isset($name['certificate']))
                    @if ($name['certificate'])
                        <span class="badge bg-success fs-6">anyakönyvezhető</span>
                    @else
                        <span class="badge bg-warning text-dark fs-6">nem anyakönyvezhető</span>
                    @endif
                @endif
            </div>
            @if (!empty($name['phonetic']))
                <p class="text-muted mb-0">Kiejtés: {{ $name['phonetic'] }}</p>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Leírás</div>
                <div class="card-body">
                    @if (!empty($name['description']))
                        <p class="mb-0">{{ $name['description'] }}</p>
                    @else
                        <p class="text-muted mb-0">Ehhez a névhez nincs leírás.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Névnapok</div>
                @if (count($namedays) > 0)
                    <ul class="list-group list-group-flush">
                        @foreach ($namedays as $day)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $day['hu'] }}
                                @if (!empty($day['main']))
                                    <span class="badge bg-primary">fő névnap</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="card-body text-muted">Ehhez a névhez nincs névnap megadva.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white fw-bold">Statisztika – hány gyermek kapta ezt a nevet</div>
        @if (count($stats) > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>Év</th>
                            <th class="text-end">Első névként</th>
                            <th class="text-end">Második névként</th>
                            <th class="text-end">Összesen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stats as $row)
                            <tr>
                                <td>{{ str_starts_with($row['year'], '0-') ? substr($row['year'], 2) . '-ig' : $row['year'] }}</td>
                                <td class="text-end">{{ !empty($row['first']) ? $row['first'] : '–' }}</td>
                                <td class="text-end">{{ !empty($row['middle']) ? $row['middle'] : '–' }}</td>
                                <td class="text-end fw-bold">{{ (int) ($row['first'] ?? 0) + (int) ($row['middle'] ?? 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card-body text-muted">Ehhez a névhez nincs statisztikai adat.</div>
        @endif
    </div>
@endsection
