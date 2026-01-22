<?php

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\User;

new class extends Component {
     $users = User::first();
};
?>

<div>

    <p>Hello World Throw Livewire {{ $users }}</p>
</div>
