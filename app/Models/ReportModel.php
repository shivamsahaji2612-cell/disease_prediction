<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table            = 'reports';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['user_id', 'symptoms', 'result'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';

    /**
     * Get total reports count for a user
     */
    public function getTotalByUser(int $userId): int
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    /**
     * Get today's reports count for a user
     */
    public function getTodayCountByUser(int $userId): int
    {
        return $this->where('user_id', $userId)
                    ->where('DATE(created_at)', date('Y-m-d'))
                    ->countAllResults();
    }

    /**
     * Get unique diseases count for a user
     */
    public function getUniqueDiseasesByUser(int $userId): int
    {
        return $this->select('DISTINCT result')
                    ->where('user_id', $userId)
                    ->countAllResults();
    }

    /**
     * Get most common prediction for a user
     */
    public function getMostCommonByUser(int $userId): ?array
    {
        return $this->select('result, COUNT(*) as cnt')
                    ->where('user_id', $userId)
                    ->groupBy('result')
                    ->orderBy('cnt', 'DESC')
                    ->first();
    }

    /**
     * Get recent reports for a user
     */
    public function getRecentByUser(int $userId, int $limit = 5): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll($limit);
    }

    /**
     * Get paginated reports for a user
     */
    public function getPaginatedByUser(int $userId, int $perPage = 10)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->paginate($perPage);
    }

    /**
     * Delete a report owned by a specific user
     */
    public function deleteByUser(int $id, int $userId): bool
    {
        return $this->where('id', $id)
                    ->where('user_id', $userId)
                    ->delete();
    }
}
