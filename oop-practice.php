<?php
class BankAccount
{
    private $balance = 0;

    public function deposit($amount)
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    protected function withdrawAmount($amount)
    {
        $this->balance -= $amount;
    }

    protected function getBalanceValue()
    {
        return $this->balance;
    }

    public function getBalance()
    {
        return $this->balance;
    }
}

class SavingsAccount extends BankAccount
{

    public function withdraw($amount)
    {
        $total = $amount + 0.50;

        if ($this->getBalanceValue() >= $total) {
            $this->withdrawAmount($total);
            echo "Savings withdrawal successful. Fee applied: $0.50<br>";
        } else {
            echo "Savings withdrawal failed. Not enough balance.<br>";
        }
    }
}

class CheckingAccount extends BankAccount
{

    public function withdraw($amount)
    {
        if (($this->getBalanceValue() - $amount) >= -100) {
            $this->withdrawAmount($amount);
            echo "Checking withdrawal successful.<br>";
        } else {
            echo "Checking withdrawal denied. Overdraft limit reached.<br>";
        }
    }
}

$savings = new SavingsAccount();
$savings->deposit(100);
$savings->withdraw(20);
echo "Savings Balance: $" . $savings->getBalance() . "<br><br>";

$checking = new CheckingAccount();
$checking->deposit(50);
$checking->withdraw(120);
echo "Checking Balance: $" . $checking->getBalance() . "<br>";

$checking->withdraw(50); 
echo "Checking Balance: $" . $checking->getBalance() . "<br>";
