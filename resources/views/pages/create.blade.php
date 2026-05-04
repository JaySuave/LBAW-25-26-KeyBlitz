@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/listings.css') }}">
@endpush

@section('content')
    <div class="page-container">
        <div class="content-card">
        <h1 class="mb-3">Create New Listing <x-help-tip text="Create a listing to sell your game keys. Keys are delivered automatically to buyers after payment. You earn money from each sale." /></h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('listings.store') }}" method="POST" id="listing-form" enctype="multipart/form-data">
            @csrf
            
            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

            <input type="hidden" name="title" id="hidden_title">
            <input type="hidden" name="platform" id="hidden_platform">

            <div class="form-group mb-4">
                <label for="game_option">Game <span class="text-danger">*</span></label>
                <select name="game_option" id="game_option" class="form-control form-contrast" onchange="updateGameFields()">
                    <option value="">-- Select or Add Game --</option>
                    <option value="new">[+] Add New Game</option>
                    @if(isset($games) && $games->count() > 0)
                        @foreach($games as $game)
                            <option value="existing_{{ $game->game_id }}" data-title="{{ $game->title }}"
                                data-platform="{{ $game->platform }}">
                                {{ $game->title }} ({{ $game->platform }})
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div id="new-game-fields" class="border p-3 mb-4" style="display: none;">
                <h6>New Game Details</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="new_title">Game Title <span class="text-danger">*</span></label>
                            <input type="text" name="new_title" id="new_title" class="form-control form-contrast"
                                oninput="updateHiddenTitle()">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="new_platform">Platform <span class="text-danger">*</span></label>
                            <select name="new_platform" id="new_platform" class="form-control form-contrast"
                                onchange="updateHiddenPlatform()">
                                <option value="">Select Platform</option>
                                <option value="PC">PC</option>
                                <option value="PlayStation 5">PlayStation 5</option>
                                <option value="Xbox Series X/S">Xbox Series X/S</option>
                                <option value="Nintendo Switch">Nintendo Switch</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="category">Category <span class="text-danger">*</span></label>
                    <div class="category-grid mt-2">
                        @foreach($categories as $category)
                            <label class="category-option">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->category_id }}">
                                <span class="category-name">{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <small class="text-muted d-block mt-2">Click to select one or more categories.</small>
                </div>

                <div class="form-group mb-3">
                    <label for="description">Game Description</label>
                    <textarea name="description" id="description" class="form-control form-contrast"
                        rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="cover_image">Game Cover Image</label>
                    <input type="file" name="cover_image" id="cover_image" class="form-control form-contrast">
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="price">Price per key (€) <span class="text-danger">*</span> <x-help-tip text="Set a competitive price. Check similar listings for the same game. Lower prices sell faster but reduce profit." /></label>
                        <input type="number" step="0.01" min="0.01" name="price" value="{{ old('price', '10.00') }}"
                            class="form-control form-contrast" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="region">Region <span class="text-danger">*</span> <x-help-tip text="Specify where the key can be activated. Global keys work worldwide. Regional keys only work in specific areas." /></label>
                        <select name="region" class="form-control form-contrast" required>
                            <option value="Global">Global</option>
                            <option value="EU">Europe (EU)</option>
                            <option value="NA">North America (NA)</option>
                            <option value="LATAM">Latin America (LATAM)</option>
                            <option value="Asia">Asia</option>
                            <option value="ROW">Rest of World (ROW)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group mb-4">
                <label for="discount_percent">Discount (%) <x-help-tip text="Optional discount to attract buyers. Discounts are shown prominently on the game page and increase visibility." /></label>
                <input type="number" step="1" min="0" max="100" name="discount_percent" value="{{ old('discount_percent', 0) }}"
                    class="form-control">
                <small class="text-muted">Optional. Leave at 0 for no discount.</small>
            </div>

            <div class="form-group mb-4">
                <label>Game Keys (one per line) <span class="text-danger">*</span> <x-help-tip text="Enter valid game activation keys, one per line. Each key will be sold separately. Keys are automatically transferred to buyers after purchase." /></label>
                <textarea name="keys" class="form-control form-contrast" rows="6" required>{{ old('keys') }}</textarea>
            </div>

            <button type="submit" class="button button-primary" onclick="return validateForm()">Create Listing</button>
            <a href="{{ url('/') }}" class="button button-secondary ms-2">Cancel</a>
        </form>
        </div>
    </div>

    <script>
        function updateGameFields() {
            const select = document.getElementById('game_option');
            const newFields = document.getElementById('new-game-fields');
            const hiddenTitle = document.getElementById('hidden_title');
            const hiddenPlatform = document.getElementById('hidden_platform');
            const newTitleInput = document.getElementById('new_title');
            const newPlatformSelect = document.getElementById('new_platform');

            if (select.value === 'new') {
                newFields.style.display = 'block';
                newTitleInput.value = '';
                newPlatformSelect.value = '';
                hiddenTitle.value = '';
                hiddenPlatform.value = '';
            } else if (select.value.startsWith('existing_')) {
                newFields.style.display = 'none';
                const selectedOption = select.options[select.selectedIndex];
                hiddenTitle.value = selectedOption.getAttribute('data-title');
                hiddenPlatform.value = selectedOption.getAttribute('data-platform');
                newTitleInput.value = '';
                newPlatformSelect.value = '';
            } else {
                newFields.style.display = 'none';
                hiddenTitle.value = '';
                hiddenPlatform.value = '';
                newTitleInput.value = '';
                newPlatformSelect.value = '';
            }
        }

        function updateHiddenTitle() {
            const select = document.getElementById('game_option');
            if (select.value === 'new') {
                document.getElementById('hidden_title').value = document.getElementById('new_title').value;
            }
        }

        function updateHiddenPlatform() {
            const select = document.getElementById('game_option');
            if (select.value === 'new') {
                document.getElementById('hidden_platform').value = document.getElementById('new_platform').value;
            }
        }

        function validateForm() {
            const select = document.getElementById('game_option');
            const hiddenTitle = document.getElementById('hidden_title').value;
            const hiddenPlatform = document.getElementById('hidden_platform').value;
            if (!select.value) {
                alert('Please select or add a game.');
                select.focus();
                return false;
            }
            if (!hiddenTitle || !hiddenPlatform) {
                if (select.value === 'new') {
                    alert('Please fill in the new game details.');
                    document.getElementById('new_title').focus();
                } else {
                    alert('Please select a game from the list.');
                }
                return false;
            }
            const keysTextarea = document.querySelector('textarea[name="keys"]');
            const lines = keysTextarea.value.split('\n').filter(line => line.trim() !== '');
            if (lines.length === 0) {
                alert('Please enter at least one game key.');
                keysTextarea.focus();
                return false;
            }
            return confirm(`Create listing for "${hiddenTitle}" (${hiddenPlatform}) with ${lines.length} keys?`);
        }
    </script>
@endsection