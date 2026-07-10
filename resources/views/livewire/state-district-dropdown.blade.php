<?php

use Livewire\Component;
use App\Models\State;
use App\Models\District;

new class extends Component {
    // Component properties
    public $states = [];
    public $districts = [];
    
    public $selectedState = null;
    public $selectedDistrict = null;

    // Mounted on initial page render
    public function mount()
    {
        $this->states = State::all();
    }

    // Automatically hooks into changes on $selectedState
    public function updatedSelectedState($stateId)
    {
        if (!empty($stateId)) {
            $this->districts = District::where('state_id', $stateId)->get();
        } else {
            $this->districts = [];
        }
        
        // Reset district selection if state changes
        $this->selectedDistrict = null; 
    }
}; ?>

<div class="space-y-4 max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow">
    
    <!-- State Dropdown -->
    <div>
        <label for="state" class="block font-medium text-gray-700">Select State</label>
        <select wire:model.live="selectedState" id="state" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
            <option value="">-- Choose State --</option>
            @foreach($states as $state)
                <option value="{{ $state->id }}">{{ $state->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- District Dropdown -->
    <div>
        <label for="district" class="block font-medium text-gray-700">Select District</label>
        <select wire:model="selectedDistrict" id="district" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border" {{ empty($districts) ? 'disabled' : '' }}>
            <option value="">-- Choose District --</option>
            <option>ff</option>
            @foreach($districts as $district)
                <option value="{{ $district->id }}">{{ $district->name }}</option>
            @endforeach
        </select>
    </div>
    
</div>
