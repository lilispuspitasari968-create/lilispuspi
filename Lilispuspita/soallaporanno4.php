<?php
class Animal {
    public function sound() {
        return "Suara hewan";
    }
}

class Dog extends Animal {
    // Overriding method sound() dari Animal
    public function sound() {
        return "Guk guk";
    }
}

$dog = new Dog();
echo $dog->sound(); // Output: Guk guk
?>
