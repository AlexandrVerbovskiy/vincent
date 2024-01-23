<?php

namespace App\Exports\Excel;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    private $sortBy;
    private $sortType;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct(string $sortType = 'asc', string $sortBy = 'Name')
    {
        $this->sortBy = $sortBy;
        $this->sortType = $sortType;
    }

    public function collection()
    {
        return User::join('roles', 'roles.id', '=', 'users.role_id')
            ->select('users.*', 'roles.title as role_title')
            ->orderBy($this->sortBy, $this->sortType)
            ->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
            'ID',
            'First Name',
            'Last Name',
            'Email',
            'Role',
            'Approved',
            'Created'
        ];
    }

    public function map($model): array
    {
        return [
            $model->id,
            $model->first_name,
            $model->last_name,
            $model->email,
            $model->role ? $model->role->title : null ,
            $model->approved,
            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}
