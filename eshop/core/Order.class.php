<?php
class Order {
    private $id;
    private $customer;
    private $email;
    private $phone;
    private $address;
    private $created;
    private $items = [];
    
    public function __construct($customer, $email, $phone, $address) {
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->created = date('Y-m-d H:i:s');
        
        $basket = Basket::read();
        unset($basket['order-id']);
        $this->items = $basket;
    }
    
    public function getId() { 
        return Basket::getOrderId();
    }
    
    public function getCustomer() { return $this->customer; }
    public function getEmail() { return $this->email; }
    public function getPhone() { return $this->phone; }
    public function getAddress() { return $this->address; }
    public function getCreated() { return $this->created; }
    public function getItems() { return $this->items; }
    
    public function setId($id) { $this->id = $id; }
    public function setCreated($created) { $this->created = $created; }
    public function setItems($items) { $this->items = $items; }
}
?>