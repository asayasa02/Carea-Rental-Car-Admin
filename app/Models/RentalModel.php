<?php

namespace App\Models;

use CodeIgniter\Model;

class RentalModel extends Model
{
    protected $table = 'rentals';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'car_id', 'user_id', 'rental_date', 'expected_return_date', 'return_date',
        'price_per_day', 'total_price', 'status', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected bool $allowEmptyInserts = false;

    // Validation - HAPUS return_date dari rules
    protected $validationRules = [
        'car_id'                => 'required|integer',
        'user_id'               => 'required|integer',
        'rental_date'           => 'required|valid_date',
        'expected_return_date'  => 'required|valid_date',
        // 'return_date' dihapus dari sini karena optional
        'total_price'           => 'required|numeric',
        'status'                => 'permit_empty|in_list[active,completed,cancelled]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;
    protected $cleanValidationRules = true;

    // Callbacks untuk auto-update status mobil
    protected $afterInsert = ['updateCarStatusAfterInsert'];
    protected $afterUpdate = ['updateCarStatusAfterUpdate'];

    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    /**
     * Callback setelah insert rental baru
     * Otomatis set status mobil jadi 'rented' jika rental statusnya 'active'
     */
    protected function updateCarStatusAfterInsert(array $data)
    {
        if (isset($data['id'])) {
            $rental = $this->find($data['id']);
            
            if ($rental && $rental['status'] === 'active') {
                $carModel = new \App\Models\CarModel();
                $carModel->update($rental['car_id'], ['status' => 'rented']);
                
                log_message('info', "Car ID {$rental['car_id']} status changed to 'rented' (Rental ID: {$rental['id']})");
            }
        }
        
        return $data;
    }

    /**
     * Callback setelah update rental
     * Update status mobil berdasarkan status rental
     */
    protected function updateCarStatusAfterUpdate(array $data)
    {
        if (isset($data['id'])) {
            // Handle single or multiple IDs
            $ids = is_array($data['id']) ? $data['id'] : [$data['id']];
            
            foreach ($ids as $id) {
                $rental = $this->find($id);
                
                if ($rental) {
                    $carModel = new \App\Models\CarModel();
                    
                    // Jika rental completed atau cancelled
                    if (in_array($rental['status'], ['completed', 'cancelled'])) {
                        // Cek apakah masih ada rental active untuk mobil ini
                        $activeRental = $this->where('car_id', $rental['car_id'])
                            ->where('status', 'active')
                            ->where('id !=', $id)
                            ->first();
                        
                        // Jika tidak ada rental active lain, set mobil jadi available
                        if (!$activeRental) {
                            $carModel->update($rental['car_id'], ['status' => 'available']);
                            log_message('info', "Car ID {$rental['car_id']} status changed to 'available' (Rental ID: {$id} {$rental['status']})");
                        }
                    }
                    // Jika rental active, set mobil jadi rented
                    elseif ($rental['status'] === 'active') {
                        $carModel->update($rental['car_id'], ['status' => 'rented']);
                        log_message('info', "Car ID {$rental['car_id']} status changed to 'rented' (Rental ID: {$id})");
                    }
                }
            }
        }
        
        return $data;
    }

    /**
     * Get all rentals dengan detail mobil dan user
     */
    public function getRentalsWithDetails()
    {
        return $this->select('rentals.*, cars.brand, cars.model, cars.license_plate, cars.status as car_status, users.name as user_name, users.email as user_email')
            ->join('cars', 'cars.id = rentals.car_id')
            ->join('users', 'users.id = rentals.user_id')
            ->orderBy('rentals.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get rental detail by ID
     */
    public function getRentalDetails($id)
    {
        return $this->select('rentals.*, cars.brand, cars.model, cars.license_plate, cars.year, cars.price_per_day as car_price, cars.status as car_status, users.name as user_name, users.email as user_email, users.phone as user_phone')
            ->join('cars', 'cars.id = rentals.car_id')
            ->join('users', 'users.id = rentals.user_id')
            ->where('rentals.id', $id)
            ->first();
    }

    /**
     * Get active rentals (untuk dashboard/report)
     */
    public function getActiveRentals()
    {
        return $this->select('rentals.*, cars.brand, cars.model, cars.license_plate, users.name as user_name')
            ->join('cars', 'cars.id = rentals.car_id')
            ->join('users', 'users.id = rentals.user_id')
            ->where('rentals.status', 'active')
            ->orderBy('rentals.rental_date', 'DESC')
            ->findAll();
    }

    /**
     * Get rentals by user ID
     */
    public function getRentalsByUser($userId)
    {
        return $this->select('rentals.*, cars.brand, cars.model, cars.license_plate')
            ->join('cars', 'cars.id = rentals.car_id')
            ->where('rentals.user_id', $userId)
            ->orderBy('rentals.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Cek apakah mobil tersedia pada range tanggal tertentu
     */
    public function isCarAvailable($carId, $rentalDate, $expectedReturnDate, $excludeRentalId = null)
    {
        $builder = $this->db->table($this->table);
        
        $builder->where('car_id', $carId)
            ->where('status', 'active')
            ->groupStart()
                ->where('rental_date <=', $expectedReturnDate)
                ->where('expected_return_date >=', $rentalDate)
            ->groupEnd();
        
        // Exclude rental yang sedang diedit
        if ($excludeRentalId) {
            $builder->where('id !=', $excludeRentalId);
        }
        
        $count = $builder->countAllResults();
        
        return $count === 0; // True jika tidak ada overlap
    }

    /**
     * Complete rental dan kembalikan mobil
     */
    public function completeRental($rentalId, $returnDate = null)
    {
        $data = [
            'status' => 'completed',
            'return_date' => $returnDate ?: date('Y-m-d')
        ];
        
        // Update akan trigger callback untuk set mobil jadi available
        return $this->update($rentalId, $data);
    }

    /**
     * Cancel rental
     */
    public function cancelRental($rentalId)
    {
        // Update akan trigger callback untuk set mobil jadi available
        return $this->update($rentalId, ['status' => 'cancelled']);
    }
}