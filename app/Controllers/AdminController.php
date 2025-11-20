<?php

namespace App\Controllers;

use App\Models\CarModel;
use App\Models\UserModel;
use App\Models\RentalModel;

class AdminController extends BaseController
{
    protected $carModel;
    protected $userModel;
    protected $rentalModel;

    public function __construct()
    {
        $this->carModel   = new CarModel();
        $this->userModel  = new UserModel();
        $this->rentalModel = new RentalModel();
    }

    public function index()
    {
        $allRentals = $this->rentalModel->findAll();
        $completedRentals = $this->rentalModel->where('status', 'completed')->findAll();

        $totalRevenue = 0;
        foreach ($completedRentals as $rental) {
            $totalRevenue += floatval($rental['total_price'] ?? 0);
        }

        $currentMonth = date('Y-m');
        $monthlyRevenue = 0;
        foreach ($completedRentals as $rental) {
            $compareDate = $rental['return_date'] ?? $rental['created_at'] ?? null;
            if ($compareDate && date('Y-m', strtotime($compareDate)) == $currentMonth) {
                $monthlyRevenue += floatval($rental['total_price'] ?? 0);
            }
        }

        $maintenanceCars = $this->carModel->where('status', 'maintenance')->countAllResults();

        $today = date('Y-m-d');
        $overdueRentals = 0;
        foreach ($allRentals as $rental) {
            if (($rental['status'] ?? '') === 'active' && ($rental['expected_return_date'] ?? '') < $today) {
                $overdueRentals++;
            }
        }

        $data = [
            'title' => 'Carea Admin Dashboard',
            'total_cars' => $this->carModel->countAllResults(),
            'available_cars' => $this->carModel->where('status', 'available')->countAllResults(),
            'rented_cars' => $this->carModel->where('status', 'rented')->countAllResults(),
            'maintenance_cars' => $maintenanceCars,
            'total_users' => $this->userModel->countAllResults(),
            'active_rentals' => $this->rentalModel->where('status', 'active')->countAllResults(),
            'completed_rentals' => count($completedRentals),
            'total_rentals' => count($allRentals),
            'total_revenue' => $totalRevenue,
            'monthly_revenue' => $monthlyRevenue,
            'overdue_rentals' => $overdueRentals,
        ];

        return view('admin/dashboard', $data);
    }

    

    public function cars()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $cars = $this->carModel
                ->groupStart()
                ->like('brand', $q)
                ->orLike('model', $q)
                ->orLike('license_plate', $q)
                ->groupEnd()
                ->findAll();
        } else {
            $cars = $this->carModel->findAll();
        }

        return view('admin/cars/index', ['title' => 'Manage Cars', 'cars' => $cars ?: [], 'q' => $q]);
    }

    public function createCar()
    {
        return view('admin/cars/create', ['title' => 'Add New Car']);
    }

    public function storeCar()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'brand' => 'required',
            'model' => 'required',
            'license_plate' => 'required|is_unique[cars.license_plate]',
            'year' => 'permit_empty|integer',
            'price_per_day' => 'permit_empty|decimal',
            'status' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'brand' => $this->request->getPost('brand'),
            'model' => $this->request->getPost('model'),
            'license_plate' => $this->request->getPost('license_plate'),
            'year' => $this->request->getPost('year') ?: null,
            'price_per_day' => $this->request->getPost('price_per_day') ?: null,
            'status' => $this->request->getPost('status'),
        ];

        if ($this->carModel->insert($data) === false) {
            return redirect()->back()->withInput()->with('errors', 'Failed to save');
        }

        return redirect()->to(base_url('admin/cars'))->with('success', 'Car added successfully');
    }

    public function editCar($id)
    {
        $car = $this->carModel->find($id);
        if (!$car) {
            return redirect()->to(base_url('admin/cars'))->with('error', 'Car not found');
        }

        return view('admin/cars/edit', ['title' => 'Edit Car', 'car' => $car]);
    }

    public function updateCar($id)
    {
        $car = $this->carModel->find($id);
        if (!$car) {
            return redirect()->to(base_url('admin/cars'))->with('error', 'Car not found');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'brand' => 'required',
            'model' => 'required',
            // NOTE: use double quotes so {$id} interpolates
            'license_plate' => "required|is_unique[cars.license_plate,id,{$id}]",
            'year' => 'permit_empty|integer',
            'price_per_day' => 'permit_empty|decimal',
            'status' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'brand' => $this->request->getPost('brand'),
            'model' => $this->request->getPost('model'),
            'license_plate' => $this->request->getPost('license_plate'),
            'year' => $this->request->getPost('year') !== '' ? (int)$this->request->getPost('year') : null,
            'color' => $this->request->getPost('color'),
            'price_per_day' => $this->request->getPost('price_per_day') !== '' ? (float)$this->request->getPost('price_per_day') : null,
            'status' => $this->request->getPost('status'),
        ];

        if ($this->carModel->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', 'Update failed');
        }

        return redirect()->to(base_url('admin/cars'))->with('success', 'Car updated successfully');
    }

    public function deleteCar($id)
    {
        if ($this->carModel->delete($id) === false) {
            return redirect()->to(base_url('admin/cars'))->with('error', 'Failed to delete car');
        }

        return redirect()->to(base_url('admin/cars'))->with('success', 'Car deleted successfully');
    }

    public function users()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $users = $this->userModel
                ->groupStart()
                ->like('name', $q)
                ->orLike('email', $q)
                ->orLike('phone', $q)
                ->groupEnd()
                ->findAll();
        } else {
            $users = $this->userModel->findAll();
        }

        return view('admin/users/index', ['title' => 'Manage Users', 'users' => $users ?: [], 'q' => $q]);
    }

    public function createUser()
    {
        return view('admin/users/create', ['title' => 'Add New User']);
    }

    public function storeUser()
    {
        $rules = ['name' => 'required', 'email' => 'required|valid_email', 'phone' => 'required'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'license_number' => $this->request->getPost('license_number'),
        ]);

        return redirect()->to(base_url('admin/users'))->with('success', 'User added successfully!');
    }

    public function editUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(base_url('admin/users'))->with('error', 'User not found');
        }

        return view('admin/users/edit', ['title' => 'Edit User', 'user' => $user]);
    }

    public function updateUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(base_url('admin/users'))->with('error', 'User not found');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'phone' => 'required',
            'address' => 'permit_empty',
            'license_number' => 'permit_empty'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'license_number' => $this->request->getPost('license_number'),
        ];

        if ($this->userModel->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', 'Update failed');
        }

        return redirect()->to(base_url('admin/users'))->with('success', 'User updated successfully');
    }

    public function deleteUser($id)
    {
        if ($this->userModel->delete($id) === false) {
            return redirect()->to(base_url('admin/users'))->with('error', 'Failed to delete user');
        }

        return redirect()->to(base_url('admin/users'))->with('success', 'User deleted successfully');
    }

    public function rentals()
    {
        $q = $this->request->getGet('q');
        $db = \Config\Database::connect();
        $builder = $db->table('rentals r')
            ->select('r.*, c.brand, c.model, c.license_plate, u.name AS user_name')
            ->join('cars c', 'c.id = r.car_id')
            ->join('users u', 'u.id = r.user_id');

        if ($q) {
            $builder->groupStart()->like('c.brand', $q)->orLike('c.model', $q)->orLike('c.license_plate', $q)->orLike('u.name', $q)->groupEnd();
        }

        $rentals = $builder->orderBy('r.id', 'DESC')->get()->getResultArray();
        return view('admin/rentals/index', ['title' => 'Manage Rentals', 'rentals' => $rentals, 'q' => $q]);
    }

    public function createRental()
    {
        helper('form');
        $cars = $this->carModel->where('status', 'available')->findAll();
        $users = $this->userModel->findAll();
        return view('admin/rentals/create', ['cars' => $cars, 'users' => $users]);
    }

    public function editRental($id)
    {
        $rental = $this->rentalModel->find($id);
        if (!$rental) {
            return redirect()->back()->with('error', 'Rental not found');
        }

        if ($this->request->getMethod() === 'post') {
            $data = [
                'status' => $this->request->getPost('status'),
                'return_date' => $this->request->getPost('return_date') ?: null
            ];
            $this->rentalModel->update($id, $data);
            return redirect()->to(base_url('admin/rentals'))->with('success', 'Rental updated successfully');
        }

        return view('admin/rentals/edit', [
            'rental' => $rental,
            'cars' => $this->carModel->findAll(),
            'users' => $this->userModel->findAll()
        ]);
    }

    public function deleteRental($id)
    {
        $rental = $this->rentalModel->find($id);
        if (!$rental) {
            return redirect()->back()->with('error', 'Rental not found');
        }

        if (($rental['status'] ?? '') === 'active') {
            $this->carModel->update($rental['car_id'], ['status' => 'available']);
        }

        if ($this->rentalModel->delete($id) === false) {
            return redirect()->to(base_url('admin/rentals'))->with('error', 'Failed to delete rental');
        }

        return redirect()->to(base_url('admin/rentals'))->with('success', 'Rental deleted successfully');
    }

    public function completeRental($id)
    {
        $rental = $this->rentalModel->find($id);
        if (!$rental) {
            return redirect()->back()->with('error', 'Rental not found');
        }

        $this->rentalModel->update($id, ['status' => 'completed', 'return_date' => date('Y-m-d')]);
        return redirect()->to(base_url('admin/rentals'))->with('success', 'Rental completed, car is now available');
    }

    public function processReturn($id = null)
    {
        if (!$this->request->isAJAX() || !$id) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        try {
            $rental = $this->rentalModel->find($id);
            if (!$rental || ($rental['status'] ?? '') === 'completed') {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid rental']);
            }

            $returnDate = date('Y-m-d');
            $d1 = new \DateTime($rental['rental_date']);
            $d2 = new \DateTime($returnDate);
            $days = max(1, (int) $d1->diff($d2)->days);

            $car = $this->carModel->find($rental['car_id']);
            $totalPrice = ($car['price_per_day'] ?? 0) * $days;

            $this->rentalModel->update($id, ['status' => 'completed', 'return_date' => $returnDate, 'total_price' => $totalPrice]);

            return $this->response->setJSON(['success' => true, 'message' => 'Rental returned!', 'return_date' => $returnDate, 'total_price' => number_format($totalPrice, 2)]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function rentalReceipt($id)
    {
        $db = \Config\Database::connect();
        $rental = $db->table('rentals r')
            ->select('r.*, c.brand, c.model, c.license_plate, c.price_per_day, u.name AS user_name, u.phone AS user_phone')
            ->join('cars c', 'c.id = r.car_id')
            ->join('users u', 'u.id = r.user_id')
            ->where('r.id', $id)
            ->get()->getRowArray();

        if (!$rental) {
            return redirect()->to(base_url('admin/rentals'))->with('error', 'Rental not found');
        }

        return view('admin/rentals/receipt', ['rental' => $rental]);
    }

    public function tracker()
    {
        $q = $this->request->getGet('q');
        $db = \Config\Database::connect();
        $builder = $db->table('rentals r')
            ->select('r.*, c.id as car_id, c.brand, c.model, c.license_plate, u.name AS user_name')
            ->join('cars c', 'c.id = r.car_id')
            ->join('users u', 'u.id = r.user_id');

        if ($q) {
            $builder->groupStart()->like('c.brand', $q)->orLike('c.model', $q)->orLike('c.license_plate', $q)->orLike('u.name', $q)->groupEnd();
        }

        $rentals = $builder->get()->getResultArray();
        $cars = $this->carModel->findAll();
        return view('admin/tracker', ['title' => 'Car Tracker', 'rentals' => $rentals, 'cars' => $cars, 'q' => $q]);
    }

    public function testData()
    {
        $db = \Config\Database::connect();
        echo "<h2>Database Test</h2>";

        try {
            $cars = $db->query("SELECT * FROM cars")->getResultArray();
            echo "<h3>Cars: " . count($cars) . "</h3><pre>" . print_r($cars, true) . "</pre>";
        } catch (\Exception $e) {
            echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
        }
    }

 public function storeRental()
{
    $validation = \Config\Services::validation();

    $validation->setRules([
        'user_id' => 'required|integer|is_not_unique[users.id]',
        'car_id' => 'required|integer|is_not_unique[cars.id]',
        'rental_date' => 'required|valid_date[Y-m-d]',
        'expected_return_date' => 'required|valid_date[Y-m-d]',
        'total_price' => 'required|decimal'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    $data = [
        'user_id' => $this->request->getPost('user_id'),
        'car_id' => $this->request->getPost('car_id'),
        'rental_date' => $this->request->getPost('rental_date'),
        'expected_return_date' => $this->request->getPost('expected_return_date'),
        'total_price' => $this->request->getPost('total_price'),
    ];

    if (!$this->rentalModel->save($data)) {
        return redirect()->back()->withInput()->with('errors', 'Failed to save rental');
    }

    return redirect()->to(base_url('admin/rentals'))
        ->with('success', 'Rental created successfully');
}


public function carHistory($carId)
{
    $car = $this->carModel->find($carId);

    if (!$car) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException("Car not found");
    }

    // Ambil history rental + join user
    $history = $this->rentalModel
        ->select('rentals.*, users.name as user_name')
        ->join('users', 'users.id = rentals.user_id')
        ->where('rentals.car_id', $carId)
        ->orderBy('rental_date', 'DESC')
        ->findAll();

    $data = [
        'car' => $car,
        'history' => $history
    ];

    return view('admin/car_history', $data);
}
}