<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;
    protected $columns;
    protected $redactPII;

    public function __construct($filters = [], $columns = [], $redactPII = false)
    {
        $this->filters = $filters;
        $this->columns = $columns ?: ['id', 'name', 'email', 'role', 'email_verified_at', 'created_at'];
        $this->redactPII = $redactPII;
    }

    public function query()
    {
        $query = User::query();

        // Apply filters
        if (!empty($this->filters['role'])) {
            $query->where('role', $this->filters['role']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->where('created_at', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->where('created_at', '<=', $this->filters['date_to']);
        }

        return $query;
    }

    public function headings(): array
    {
        $headings = [];
        foreach ($this->columns as $column) {
            $headings[] = ucfirst(str_replace('_', ' ', $column));
        }
        return $headings;
    }

    public function map($user): array
    {
        $row = [];
        foreach ($this->columns as $column) {
            switch ($column) {
                case 'id':
                    $row[] = $user->id;
                    break;
                case 'name':
                    $row[] = $this->redactPII ? $this->redactName($user->name) : $user->name;
                    break;
                case 'email':
                    $row[] = $this->redactPII ? $this->redactEmail($user->email) : $user->email;
                    break;
                case 'role':
                    $row[] = ucfirst($user->role);
                    break;
                case 'email_verified_at':
                    $row[] = $user->email_verified_at ? $user->email_verified_at->format('Y-m-d H:i:s') : 'Not verified';
                    break;
                case 'created_at':
                    $row[] = $user->created_at->format('Y-m-d H:i:s');
                    break;
                case 'two_factor_enabled':
                    $row[] = $user->two_factor_enabled ? 'Yes' : 'No';
                    break;
                default:
                    $row[] = '';
            }
        }
        return $row;
    }

    private function redactName($name)
    {
        $parts = explode(' ', $name);
        return implode(' ', array_map(function($part) {
            return strlen($part) > 2 ? substr($part, 0, 1) . str_repeat('*', strlen($part) - 1) : $part;
        }, $parts));
    }

    private function redactEmail($email)
    {
        $parts = explode('@', $email);
        if (count($parts) === 2) {
            $local = $parts[0];
            $domain = $parts[1];
            $redactedLocal = strlen($local) > 2 ? substr($local, 0, 2) . str_repeat('*', strlen($local) - 2) : $local;
            return $redactedLocal . '@' . $domain;
        }
        return $email;
    }
}