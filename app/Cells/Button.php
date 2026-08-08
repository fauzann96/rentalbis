<?php

namespace App\Cells;
use App\Models\FleetType;
use App\Models\OwnershipStatus;

class Button
{
    public function editButton(array $params =[]): string
    {
        $html_string = '<button type="button" class="btn btn-warning"';
        if(!empty($params['onclick'])){
            $html_string=$html_string.' onclick="'.$params['onclick'].'"';
        }
        $html_string = $html_string.'><i class="fas fa-pencil-alt"></i></button>';
        return $html_string;
    }
    public function deleteButton(array $params =[]): string
    {
        $html_string = '<button type="button" class="btn btn-danger"';
        if(!empty($params['onclick'])){
            $html_string=$html_string.' onclick="'.$params['onclick'].'"';
        }
        $html_string = $html_string.'><i class="fas fa-trash-alt"></i></button>';
        return $html_string;
    }
    public function addButton(array $params =[]): string
    {
        $html_string = '<button type="button" class="btn btn-success"';
        if(!empty($params['onclick'])){
            $html_string=$html_string.' onclick="'.$params['onclick'].'"';
        }
        $html_string = $html_string.'><i class="fas fa-plus"></i></button>';
        return $html_string;
    }
}