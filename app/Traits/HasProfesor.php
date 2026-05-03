<?php

namespace App\Traits;

use App\Models\Profesor;

trait HasProfesor
{
    protected function getProfesor(): ?Profesor
    {
        return Profesor::where('email', auth()->user()->email)->first();
    }

    protected function getProfesorId(): int
    {
        $profesor = $this->getProfesor();

        return $profesor ? $profesor->id_profesor : 0;
    }
}
