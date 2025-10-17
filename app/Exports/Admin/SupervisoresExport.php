<?php

namespace App\Exports\Admin;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SupervisoresExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return User::query()
            ->where('role', 'supervisor')
            ->orderBy('name', 'asc');
    }

    public function map($user): array
    {
        return [
            $user->name ?? '',
            $user->email ?? '',
            $user->role ?? '',
            $user->created_at?->format('Y-m-d') ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Email',
            'Rol',
            'Fecha registro',
        ];
    }
}