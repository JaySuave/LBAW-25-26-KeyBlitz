@if($games->count() > 0)
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($games as $game)
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="game-platform">
                        @if($game->image)
                            <img src="{{ $game->image->url }}" alt="{{ $game->title }} cover" loading="lazy" class="cover-img">
                        @else
                            <img src="{{ asset('images/default_cover.png') }}" alt="Default cover" loading="lazy" class="cover-img">
                        @endif
                        <div class="game-platform-fold">
                            <span class="games-platform-name">{{ $game->platform }}</span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate fw-bold">{{ $game->title }}</h5>

                        <p class="card-text small mb-3">
                            {{ $game->categories->pluck('name')->join(', ') }}
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('games.show', $game->game_id) }}" class="button button-primary button-small">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info text-center py-5 mb-0">
        <h4>No games found!</h4>
        <p>Try adjusting your search filters.</p>
    </div>
@endif
