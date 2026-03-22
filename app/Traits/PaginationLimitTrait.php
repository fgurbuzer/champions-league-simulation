<?php
namespace App\Traits;

trait PaginationLimitTrait
{
    /**
     * Override for setting max page size
     *
     * @return mixed
     */
    public function getPerPage()
    {
        // Get Max from config
        $pageSize = request('limit', config('pagination.max_items_per_page'));
        
        return min($pageSize, $pageSize);
    }
}
