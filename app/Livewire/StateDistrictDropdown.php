<?php 
namespace App\Livewire;

use Livewire\Component;
use App\Models\State;
use App\Models\District;

class StateDistrictDropdown extends Component
{
    public $states = [];
    public $districts = [];
    
    public $selectedState = null;
    public $selectedDistrict = null;

    // Runs automatically when the component loads
    public function mount()
    {
        $this->states = State::all();
    }

    // Lifecycle hook: runs automatically whenever $selectedState changes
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

    public function render()
    {
        return view('livewire.state-district-dropdown');
    }
}
