@extends('layouts.app')
@section('content')
<section class="">
    <div class="">

        <div class="block-header">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <h2>Add Plant Entry
                        <small class="text-muted">Create new plant record</small>
                    </h2>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <a href="{{ route('plant-entries.index') }}"
                       class="btn btn-default btn-icon btn-round float-right m-l-10">
                        <i class="zmdi zmdi-arrow-left"></i>
                    </a>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('plant-entries.index') }}">Plant Entries</a></li>
                        <li class="breadcrumb-item active">Add</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                    <div class="header">
                        <h2>New Plant Entry</h2>
                    </div>
                    <div class="body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('plant-entries.store') }}">
                            @csrf

                            {{-- Row: Plant, Species, Count --}}
                            <div class="row clearfix">
                                {{-- Plant --}}
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="plant_id">Plant</label>
                                        <select name="plant_id" id="plant_id" class="form-control show-tick" required>
                                            <option value="">-- Select Plant --</option>
                                            @foreach($plants as $plant)
                                                <option value="{{ $plant->id }}" {{ old('plant_id') == $plant->id ? 'selected' : '' }}>
                                                    {{ $plant->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Species (auto-fill based on plant) --}}
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="species_id">Species</label>
                                        <select name="species_id" id="species_id" class="form-control show-tick">
                                            <option value="">-- Select Species --</option>
                                            {{-- JS se fill hoga --}}
                                        </select>
                                        <small class="text-muted">Choose plant first; related species will appear here.</small>
                                    </div>
                                </div>

                                {{-- Count / Remaining --}}
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="remaining_count">Remaining Count</label>
                                        <input type="number"
                                               name="remaining_count"
                                               id="remaining_count"
                                               class="form-control"
                                               min="0"
                                               value="{{ old('remaining_count') }}"
                                               placeholder="e.g. 50">
                                        <small class="text-muted">Write how many plants of this species are remaining.</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Location --}}
                            <div class="form-group">
                                <label for="location">Location (optional)</label>
                                <input type="text" name="location" id="location" class="form-control"
                                       value="{{ old('location') }}" placeholder="e.g. Greenhouse A1">
                            </div>

                            {{-- Notes --}}
                            <div class="form-group">
                                <label for="notes">Notes (optional)</label>
                                <textarea name="notes" id="notes" rows="3" class="form-control"
                                          placeholder="Any additional details...">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Save Entry</button>
                            <a href="{{ route('plant-entries.index') }}" class="btn btn-default">Cancel</a>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection


<script>
document.addEventListener('DOMContentLoaded', function () {
    const plantSelect   = document.getElementById('plant_id');
    const speciesSelect = document.getElementById('species_id');

    function refreshSelectPicker() {
        if (typeof $ !== 'undefined' && $.fn.selectpicker) {
            $('.show-tick').selectpicker('refresh');
        }
    }

    function loadSpecies(plantId, preselectedId = null) {
        speciesSelect.innerHTML = '<option value="">Loading...</option>';
        refreshSelectPicker();

        if (!plantId) {
            speciesSelect.innerHTML = '<option value="">-- Select Species --</option>';
            refreshSelectPicker();
            return;
        }

        fetch(`/plants/${plantId}/species`)
            .then(response => response.json())
            .then(data => {
                let options = '<option value="">-- Select Species --</option>';
                data.forEach(function (item) {
                    const selected = (preselectedId && preselectedId == item.id) ? 'selected' : '';
                    options += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                });
                speciesSelect.innerHTML = options;
                refreshSelectPicker();
            })
            .catch(() => {
                speciesSelect.innerHTML = '<option value="">Failed to load species</option>';
                refreshSelectPicker();
            });
    }

    // On plant change
    plantSelect.addEventListener('change', function () {
        loadSpecies(this.value);
    });

    // If form returned with error & old species exists, reload species
    @if(old('plant_id'))
        loadSpecies('{{ old('plant_id') }}', '{{ old('species_id') }}');
    @else
        refreshSelectPicker();
    @endif
});
</script>

