
<?php

// class Car {
//     public $make;
//     public $model;
//     public $year;

//     public function __construct($mk, $mdl, $yr)
//     {
//         $this->make = $mk;
//         $this->model = $mdl;
//         $this->year = $yr;
     
//     }

//     public function start(){
//         return "The $this->make $this->model is launcing in $this->year"; 
//     }
// }

// $myCar = new Car('Toyota','Camry','2022');

// echo $myCar->start();

// from w3 start

// class Fruit {
//   public $name;
//   public $color;

//   public function __construct($name, $color) {
//     $this->name = $name;
//     $this->color = $color; 
//   }

//   public function intro() {
//     echo "The fruit is $this->name and the color is $this->color."; 
//   }
// }


// class Strawberry extends Fruit {
//   public function message() {
//     echo "Am I a fruit or a berry? "; 
//   }
// }

// class Mango extends Fruit {
//     public function mangoMessage() {
//     echo "I am mango"; 
//   }
// }

// $strawberry = new Strawberry("Strawberry", "red");
// $mango = new Mango("Mango", "yellow");

// $strawberry->message();
// $strawberry->intro();

// end w3

// public

// class Car
// {
//     public $model;

//     public function __construct($model)
//     {
//         $this->model = $model;
//     }

//     public function start()
//     {
//         echo $this->model;
//     }
// }

// class Toyota extends Car
// {
//     public function start_one()
//     {
//         echo $this->model;
//     }
// }

// $myCar = new Car("Rav-4");
// $myCar->start();

// $myToyota = new Toyota("camry");
// $myToyota->start_one();

// echo "<br>";

// // protected

// class Vehicle
// {
//     protected $speed;

//     protected function accelerate()
//     {
//         $this->speed += 10;
//     }
// }

// class SportsCar extends Vehicle
// {
//     public function boost()
//     {
//         $this->accelerate();
//         echo "Now the speed is $this->speed km/hr";
//     }
// }

// $mySportsCar = new SportsCar();
// $mySportsCar->boost();


// echo "<br>";


// // private

// class BankAccount{
//     public $balance;

//     private function validateAmount($amount) {
//         return $amount>0;
//     }

//     public function deposit($amount) {
//         if($this->validateAmount($amount)) {
//             $this->balance = $amount;
//         }
//         echo $this->balance;
        
//     }
// }

// $account = new BankAccount();

// $account->deposit(200);
// Inheritance
// class Animal {
//   constructor(name, sound) {
//     this.name = name;
//     this.sound = sound;
//   }
//   makeSound() {
//     console.log('Woof');
//   }

//   animalName() {
//     console.log(this.name);
//   }
// }

// class Dog extends Animal {
  
//   // constructor(name, sound) {
//   //   this.fName = name;
//   //   this.itssound = sound;
//   // }

//   beastName() {
//     console.log(this);
//   }
//   createSound() {
//     console.log(this.sound);
//   }
// }

// var dog = new Dog('German Shephard', 'Bark');
// dog.makeSound();
// dog.createSound()
// dog.beastName();
// dog.animalName();


//Inheritance end

//Encapsulation
// Encapsulation means keeping properties and methods private inside a class, so that they are not accessible from outside that class. It refers to the practice of hiding the internal details of an object and exposing only the necessary information to the outside world.

// This will keep code that's outside the class from accidentally manipulating internal methods and properties.

// class BankAccount {
//   constructor(accountNumber, holderName, balance) {
//     this.accountNumber = accountNumber;
//     this.holderName = holderName;
//     this.balance = balance;
//   }

//   showDetails() {
//     console.log(`Account Number : ${this.accountNumber}`);
//     console.log(`Account Holder Name: ${this.holderName}`);
//     console.log(`Balance : ${this.balance}`);
//   }

//   deposit(amount) {
//     this.balance = this.balance + amount;
//     this.showDetails();
//   }

//   withdraw(amount) {
//       if(this.balance >= amount) {
//         this.balance = this.balance - amount;
//         this.showDetails();
//       }
//       else{
//         console.log(`Insuffient balance`);
//       }
//   }
// }

// var myBankAccount = new BankAccount("123456", "John Doe", 5000);

// myBankAccount.showDetails();
// myBankAccount.withdraw(2000); 
// myBankAccount.deposit(1000);

//Encapsulation end


// Polymorphism

// class A {
//    area(a,b) {
//     console.log(a*b);
//   }
// }

// class B extends A {
//   area(x,y) {
//    super.area(x,y);
//  }
// }

// var b = new B();
// b.area(10,20);


// Polymorphism end

//Method Overriding

// class  Shape {
//   constructor() {
//     this.name = 'Shape';
//   }
//    draw() {
//      return 'Drawing a ' + this.name;
//    }
// } 

// class Circle extends Shape {
//   constructor(radius) {
//     super();
//     this.name = 'Circle';
//     this.radius = radius;

//   } 
//   draw() {
//     return super.draw() + ' with radius ' + this.radius;
//   }
// }

// let circle = new Circle(5);
// console.log(circle.draw());
//Method Overriding end

// Abstraction start
// Abstraction means hiding certain details that don't matter to the user and only showing essential features or functions.

// For example, take a cell phone. We don't show details like verifyTemperature(), verifyVolt(), frontCamOn(), frontCamOff() and so on. Instead we provide essential features which matter to user like camera(), volumeBtn(), and others.

// class Vehicle {

//   constructor(make, model) {
//     this.make = make;
//     this.model = model;
//   }

//   start() {
//     console.log(`Starting the ${this.make} ${this.model}`);
//   }

//   stop() {
//     console.log(`Stopping the ${this.make} ${this.model}`);
//   }
// }

// class Car extends Vehicle {
//   constructor(make, model, fuel) {
//      super(make, model);
//      this.fuel = fuel;
//   }

//   drive() {
//     console.log(`Driving using ${this.fuel} ${this.make} ${this.model}`);
//   }
// }

// var c = new Car('Toyota', 'Camry', 'Gasoline');
// c.start();
// c.stop();
// c.drive();

// Abstraction end

// for WD-04

// encapsulation example in PHP
class BankAccount{
     private $balance;

     public function deposit($amount)   {
        $this->balance += $amount;
     }

     public function getBalance() {
        return $this->balance;
     }
}

$bank = new BankAccount();
$bank->deposit(150);
$bank->deposit(100);
$bank->deposit(20);
echo $bank->getBalance();

// polymorphism example in PHP
// class Bird{
//     public function makeSound() {
//         echo "Chirp Chirp";
//     }
// }

// class Cat{
//     public function makeSound() {
//         echo "Meow Meow";
//     }
// }

// function animalSound($animal) {
//    $animal->makeSound();
// }

// $bird = new Bird();
// $cat = new Cat();
// animalSound($bird); 
// animalSound($cat); 


// abstraction example in PHP

abstract class Animal {
    protected $name;

    abstract public function makeSound();

    public function setName( $name) {
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }
}

class Dog extends Animal {
    public function makeSound() {
        return "Woof!";
    }
}

class Cat extends Animal {
    public function makeSound() {
        return "Meow!";
    }
}

$dog = new Dog();
$dog->setName("Buddy");
echo $dog->getName() . " says: " . $dog->makeSound() . "<br>";

$cat = new Cat();
$cat->setName("Whiskers");
echo $cat->getName() . " says: " . $cat->makeSound() . "<br>";

// Uncommenting the following line will cause a Fatal Error:
// $genericAnimal = new Animal(); 
?>


