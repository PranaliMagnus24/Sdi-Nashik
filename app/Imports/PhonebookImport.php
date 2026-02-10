<?php

namespace App\Imports;

use App\Models\Phonebook;
use Maatwebsite\Excel\Concerns\ToModel;

class PhonebookImport implements ToModel
{
    protected $groupId;

    // Accept group_id via constructor
    public function __construct($groupId)
    {
        $this->groupId = $groupId;
    }

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip header row by checking for valid phone
        if ($row[0] === 'name' || $row[1] === 'phone') {
            return null;
        }

        return new Phonebook([
            'group_id' => $this->groupId,
            'name'     => $row[0],
            'phone'    => $row[1],
        ]);
    }
}
