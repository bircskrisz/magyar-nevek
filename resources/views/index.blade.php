@extends('layout')

@section('title', 'Nevek listája')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h1 class="h4 mb-3">Névkereső</h1>
            <form action="{{ route('index') }}" method="GET" class="row g-2">
                <div class="col-md-9">
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-lg" placeholder="Írj be egy nevet, pl. Anna">
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Keresés</button>
                </div>
            </form>
        </div>
    </div>

    @if ($error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        @if ($search != '')
            <h2 class="h5 mb-0">Találatok erre: „{{ $search }}”</h2>
            <a href="{{ route('index') }}" class="btn btn-outline-secondary btn-sm">Összes név</a>
        @else
            <h2 class="h5 mb-0">Összes név</h2>
        @endif
    </div>

    @if (count($names) == 0 && !$error)
        <div class="alert alert-warning">Nincs találat. Próbálj meg másik nevet keresni!</div>
    @endif

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        @foreach ($names as $item)
            <div class="col">
                <a href="{{ route('show', $item['name']) }}" class="text-decoration-none">
                    <div class="card nev-kartya h-100 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <span class="fs-5 text-dark">{{ $item['name'] }}</span>
                            @if (($item['sex'] ?? 0) == 1)
                                <span class="badge bg-info">fiú</span>
                            @elseif (($item['sex'] ?? 0) == 2)
                                <span class="badge bg-danger">lány</span>
                            @elseif (($item['sex'] ?? 0) == 3)
                                <span class="badge bg-secondary">uniszex</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between mt-4">
        @if (request('page'))
            <a href="{{ route('index', ['search' => $search]) }}" class="btn btn-outline-primary">Első oldal</a>
        @else
            <span></span>
        @endif

        @if ($next)
            <a href="{{ route('index', ['search' => $search, 'page' => $next]) }}" class="btn btn-primary">Következő oldal</a>
        @endif
    </div>
@endsection
