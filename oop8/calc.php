
<?php

// Crea un trait chiamato “Calculator“ definendo le seguenti operazioni tra numeri:

// public function sum($a, $b) {
//   return $a + $b;
// }

// public function sub($a, $b) {
//   return $a - $b;
// }

// public function mul($a, $b) {
//   return $a * $b;
// }

// public function div($a, $b) {
//   return $a / $b;
// }

// public function sqr($a){
//   return sqrt($numero);
// }


// Crea quindi una classe Rettangolo con i seguenti attributi:
// Base (b);
// Altezza (h);

// Il tuo compito sara' quello di creare 3 metodi che andranno a calcolare:
// Area → b * h
// Perimetro → 2 * b + 2 * h
// Diagonale → √ hˆ2 + bˆ2 (Tutto sotto radice)

// Tutte queste operazioni pero' dovranno essere richiamate dal trait Calculator

// 1. trait
trait Calculator
{
  public function sum($a, $b) {
    return $a + $b;
  }
  
  public function sub($a, $b) {
    return $a - $b;
  }
  
  public function mul($a, $b) {
    return $a * $b;
  }
  
  public function div($a, $b) {
    return $a / $b;
  }
  
  public function sqr($a){
    return sqrt($a);
  }
}

// 2.classe Rettangolo

class Rettangolo{
  //  trait 
  use Calculator;
  
  public $base;
  public $altezza;
  
  
  public function __construct($b, $h)
  {
    $this->base = $b;
    $this->altezza = $h;
  }
  
  //3.metodi 
  
  public function Area(){
    return $this->mul($this->base, $this->altezza);
  }
  
  public function Perimetro()
  {
    $sum =$this->sum($this->base,$this->altezza);
    $result= $this->mul($sum,2);
    return $result;
  }
  
  public function Diagonale()
  {
    $baseQuadrato= $this->base**2;
    $altezzaQuadrato = $this->altezza**2;
    $sum = $this->sum($baseQuadrato,$altezzaQuadrato);
    $result= $this->sqr($sum);
    return $result;
  }
}
// oggetto 
$rettangolo1 = new Rettangolo(10,5);
echo $rettangolo1->Area() . "\n";
echo $rettangolo1->Perimetro() ."\n";
echo $rettangolo1->Diagonale() ."\n";



