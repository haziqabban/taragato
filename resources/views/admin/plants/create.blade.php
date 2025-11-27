@extends('layouts.app')

@section('content')
<style>
    .bootstrap-select .dropdown-menu li .option-add-plant {
    color: #ff5722 !important;       /* orange highlight */
    font-weight: 600 !important;     /* bold */
    padding: 6px 10px;
    display: block;
}

/* Hover effect */
.bootstrap-select .dropdown-menu li .option-add-plant:hover {
    background: #ffe7df !important;   /* soft orange background */
    color: #e64a19 !important;        /* darker orange text */
}
</style>
<section class="">
    <div class="">

        {{-- Header --}}
        <div class="block-header">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <h2>Add Plant & Species
                        <small class="text-muted">Create new plant and species</small>
                    </h2>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <a href="{{ route('plants.index') }}"
                       class="btn btn-default btn-icon btn-round float-right m-l-10">
                        <i class="zmdi zmdi-arrow-left"></i>
                    </a>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('plants.index') }}">Plant List</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('species.index') }}">Species List</a>
                        </li>
                        <li class="breadcrumb-item active">Add Plant & Species</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Errors (for both forms) --}}
        @if ($errors->any())
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Two-column layout --}}
        <div class="row clearfix align-items-stretch">

            {{-- LEFT: PLANT FORM --}}
            <div class="col-lg-6 col-md-12 col-sm-12 d-flex">
                <div class="card w-100 h-100">
                    <div class="header">
                        <h2>New Plant</h2>
                    </div>
                    <div class="body">
                        <form method="POST" action="{{ route('plants.store') }}">
                            @csrf

                            <div class="form-group">
                                <label for="name">Plant Name</label>
                                <input type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    required>
                            </div>

                            <div class="form-group">
                            <label for="species_code">Plant Code (auto)</label>
                            <input type="text"
                                id="code"
                                class="form-control"
                                value="Will be generated automatically"
                                readonly>
                            <small class="text-muted">
                                Code will be generated automatically when you save.
                            </small>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Plant</button>
                            <a href="{{ route('plants.index') }}" class="btn btn-default">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>

            {{-- RIGHT: SPECIES FORM --}}
            <div class="col-lg-6 col-md-12 col-sm-12 d-flex">
            <div class="card w-100 h-100">
                <div class="header">
                    <h2>New Species</h2>
                </div>
                <div class="body">
                    <form method="POST" action="{{ route('species.store') }}">
                        @csrf

                        {{-- Plant dropdown --}}
                        <div class="form-group">
                            <label for="plant_id">Plant</label>
                            <select name="plant_id" id="plant_id"
                                    class="form-control show-tick"
                                    required>
                                <option value="">-- Select Plant --</option>

                                <option value="__add_new__"
                                        data-content="<span class='option-add-plant'>+ Add New Plant</span>">
                                    + Add New Plant
                                </option>

                                <option data-divider="true"></option>

                                @foreach($plants as $plant)
                                    <option value="{{ $plant->id }}"
                                        {{ old('plant_id') == $plant->id ? 'selected' : '' }}>
                                        {{ $plant->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Select plant or choose “+ Add New Plant”.</small>
                        </div>

                        {{-- Inline New Plant form (dropdown ke neeche) --}}
                        <div id="inline-plant-wrapper"
                            style="display:none; border:1px solid #eee; padding:10px; border-radius:4px; margin-bottom:15px;">
                            <h6 class="m-b-10">Add New Plant</h6>

                            <div class="form-group m-b-10">
                                <label for="inline_plant_name">Plant Name</label>
                                <input type="text"
                                    id="inline_plant_name"
                                    class="form-control"
                                    placeholder="e.g. Oak">
                            </div>

                            <div class="form-group m-b-10">
                                <label for="inline_plant_code">Plant Code (optional)</label>
                                <input type="text"
                                    id="inline_plant_code"
                                    class="form-control"
                                    placeholder="e.g. PLT-005">
                            </div>

                            <div class="form-group m-b-0">
                                <button type="button"
                                        class="btn btn-primary btn-sm"
                                        id="btn-save-inline-plant">
                                    Save Plant
                                </button>
                                <button type="button"
                                        class="btn btn-default btn-sm"
                                        id="btn-cancel-inline-plant">
                                    Cancel
                                </button>
                                <span id="inline-plant-message"
                                    class="text-danger m-l-10"
                                    style="display:none;"></span>
                            </div>
                        </div>

                        {{-- Species Name --}}
                        <div class="form-group">
                            <label for="species_name">Species Name</label>
                            <input type="text"
                                name="name"
                                id="species_name"
                                class="form-control"
                                value="{{ old('name') }}"
                                required>
                        </div>

                        {{-- NEW: Size --}}
                        <div class="form-group">
                            <label for="size">Size</label>
                            <input type="text"
                                name="size"
                                id="size"
                                class="form-control"
                                value="{{ old('size') }}"
                                placeholder="e.g. Small, Medium, Large or 20cm">
                        </div>

                        {{-- NEW: Count --}}
                        <div class="form-group">
                            <label for="count">Count</label>
                            <input type="number"
                                name="count"
                                id="count"
                                class="form-control"
                                value="{{ old('count') }}"
                                min="0"
                                placeholder="e.g. 50">
                        </div>

                        {{-- Code (auto generated, user cannot edit) --}}
                        <div class="form-group">
                            <label for="species_code">Species Code (auto)</label>
                            <input type="text"
                                id="species_code"
                                class="form-control"
                                value="Will be generated automatically"
                                readonly>
                            <small class="text-muted">
                                Code will be generated automatically when you save.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary">Save Species</button>
                        <a href="{{ route('species.index') }}" class="btn btn-default">Cancel</a>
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
    const wrapper       = document.getElementById('inline-plant-wrapper');
    const nameInput     = document.getElementById('inline_plant_name');
    const codeInput     = document.getElementById('inline_plant_code');
    const saveBtn       = document.getElementById('btn-save-inline-plant');
    const cancelBtn     = document.getElementById('btn-cancel-inline-plant');
    const messageSpan   = document.getElementById('inline-plant-message');

    const quickStoreUrl = "{{ route('plants.quick-store') }}";
    const csrfToken     = "{{ csrf_token() }}";

    function refreshSelectPicker() {
        if (typeof $ !== 'undefined' && $.fn.selectpicker) {
            $('.show-tick').selectpicker('refresh');
        }
    }

    function showInlineForm(show) {
        wrapper.style.display = show ? 'block' : 'none';
        messageSpan.style.display = 'none';
        messageSpan.textContent = '';
        if (show) {
            nameInput.focus();
        } else {
            nameInput.value = '';
            codeInput.value = '';
        }
    }

    // 🔹 Dropdown change: agar "+ Add New Plant" select hua
    plantSelect.addEventListener('change', function () {
        if (this.value === '__add_new__') {
            // reset actual value so form submit me ye value use na ho
            this.value = '';
            refreshSelectPicker();
            showInlineForm(true);
        }
    });

    // Cancel button – inline form hide
    cancelBtn.addEventListener('click', function () {
        showInlineForm(false);
    });

    // Save New Plant (AJAX)
    saveBtn.addEventListener('click', function () {
        const name = nameInput.value.trim();
        const code = codeInput.value.trim();

        if (!name) {
            messageSpan.textContent = 'Please enter plant name.';
            messageSpan.style.display = 'inline';
            return;
        }

        messageSpan.textContent = 'Saving...';
        messageSpan.style.display = 'inline';

        fetch(quickStoreUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                name: name,
                code: code
            })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success || !data.plant) {
                throw new Error(data.message || 'Failed to save plant.');
            }

            // Naya option dropdown me add karo
            const opt = document.createElement('option');
            opt.value = data.plant.id;
            opt.textContent = data.plant.name;

            // "+ Add New Plant" se pehle insert karein
            const addOption = Array.from(plantSelect.options)
                .find(o => o.value === '__add_new__');

            plantSelect.insertBefore(opt, addOption);
            plantSelect.value = data.plant.id;

            refreshSelectPicker();
            showInlineForm(false);
        })
        .catch(err => {
            console.error(err);
            messageSpan.textContent = err.message || 'Error saving plant.';
            messageSpan.style.display = 'inline';
        });
    });

    // Initial refresh for bootstrap-select
    refreshSelectPicker();
});
</script>

