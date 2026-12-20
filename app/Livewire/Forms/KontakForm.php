<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class KontakForm extends Form
{
    #[Validate('required|string|max:100', as: 'nama')]
    public string $nama = '';

    #[Validate('required|email:rfc|max:120', as: 'email')]
    public string $email = '';

    #[Validate('required|string|min:5|max:150', as: 'subjek')]
    public string $subjek = '';

    #[Validate('required|string|min:20|max:3000', as: 'pesan')]
    public string $pesan = '';
}
