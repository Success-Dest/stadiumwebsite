<?php
class Pages extends Controller {
    private $pagesModel;

    public function __construct()
    {
        $this->pagesModel = $this->model('M_Pages');
    }

    public function index() {
        // Data for the homepage
        $data = [
            'title' => 'Book Your Sport Ground',
            'description' => 'Your All-in-One Solution for Finding and Booking Indoor & Outdoor Stadiums, Rent Sport Equipments, Attend Practise Sessions, Book Individual Coaching Sessions & Publish Your Advertisements'
        ];

        // Load the homepage view
        $this->view('v_home', $data);
    }

    public function about(){
        $users = $this->pagesModel->getUsers();

        $data = [
            'users' => $users
        ];

        $this->view('v_about', $data);
    }
}
?>