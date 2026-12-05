<?php

namespace App\Http\Filters\V1;

/**
 * The filters allowed on the users endpoint.
 */
class UserFilter extends QueryFilter
{
    protected array $sortable = [
        'name',
        'email',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * ?name=*john* searches for users whose name contains "john".
     */
    public function name($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where('name', 'like', $likeStr);
    }

    /**
     * ?email=*example.com* searches by email.
     */
    public function email($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where('email', 'like', $likeStr);
    }
}