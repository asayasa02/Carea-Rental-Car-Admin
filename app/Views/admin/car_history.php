public function carHistory($carId)
{
    // Load models
    $carModel = new \App\Models\CarModel();
    $rentalModel = new \App\Models\RentalModel();
    $userModel = new \App\Models\UserModel();

    // Ambil data mobil
    $car = $carModel->find($carId);

    if (!$car) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException("Car not found");
    }

    // Ambil semua rental berdasarkan car_id
    $history = $rentalModel
        ->select('rentals.*, users.name AS user_name')
        ->join('users', 'users.id = rentals.user_id', 'left')
        ->where('rentals.car_id', $carId)
        ->orderBy('rentals.rental_date', 'DESC')
        ->findAll();

    $data = [
        'car' => $car,
        'history' => $history
    ];

    return view('admin/car_history', $data);
}