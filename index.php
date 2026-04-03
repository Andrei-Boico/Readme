<?php

declare(strict_types=1);


interface TransactionStorageInterface
{
    public function addTransaction(Transaction $transaction): void;

    public function removeTransactionById(int $id): void;

    public function getAllTransactions(): array;

    public function findById(int $id): ?Transaction;
}


class Transaction
{
    private int $id;
    private DateTime $date;
    private float $amount;
    private string $description;
    private string $merchant;
    private string $category;


    public function __construct(
        int $id,
        DateTime $date,
        float $amount,
        string $description,
        string $merchant,
        string $category
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->amount = $amount;
        $this->description = $description;
        $this->merchant = $merchant;
        $this->category = $category;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getMerchant(): string
    {
        return $this->merchant;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getDaysSinceTransaction(): int
    {
        $now = new DateTime();
        $diff = $now->diff($this->date);

        return (int)$diff->days;
    }
}


class TransactionRepository implements TransactionStorageInterface
{
  
    private array $transactions = [];

    public function addTransaction(Transaction $transaction): void
    {
        $this->transactions[] = $transaction;
    }

    public function removeTransactionById(int $id): void
    {
        foreach ($this->transactions as $key => $transaction) {
            if ($transaction->getId() === $id) {
                unset($this->transactions[$key]);
            }
        }

        $this->transactions = array_values($this->transactions);
    }

    public function getAllTransactions(): array
    {
        return $this->transactions;
    }

    public function findById(int $id): ?Transaction
    {
        foreach ($this->transactions as $transaction) {
            if ($transaction->getId() === $id) {
                return $transaction;
            }
        }

        return null;
    }
}

class TransactionManager
{
    public function __construct(
        private TransactionStorageInterface $repository
    ) {}

    public function calculateTotalAmount(): float
    {
        $total = 0;

        foreach ($this->repository->getAllTransactions() as $transaction) {
            $total += $transaction->getAmount();
        }

        return $total;
    }

    public function calculateTotalAmountByDateRange(string $startDate, string $endDate): float
    {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);

        $total = 0;

        foreach ($this->repository->getAllTransactions() as $transaction) {
            $date = $transaction->getDate();

            if ($date >= $start && $date <= $end) {
                $total += $transaction->getAmount();
            }
        }

        return $total;
    }

    public function countTransactionsByMerchant(string $merchant): int
    {
        $count = 0;

        foreach ($this->repository->getAllTransactions() as $transaction) {
            if ($transaction->getMerchant() === $merchant) {
                $count++;
            }
        }

        return $count;
    }


    public function sortTransactionsByDate(): array
    {
        $transactions = $this->repository->getAllTransactions();

        usort($transactions, function ($a, $b) {
            return $a->getDate() <=> $b->getDate();
        });

        return $transactions;
    }

    
    public function sortTransactionsByAmountDesc(): array
    {
        $transactions = $this->repository->getAllTransactions();

        usort($transactions, function ($a, $b) {
            return $b->getAmount() <=> $a->getAmount();
        });

        return $transactions;
    }
}


final class TransactionTableRenderer
{
   
    public function render(array $transactions): string
    {
        $html = "<table border='1' cellpadding='5'>";
        $html .= "<tr>
            <th>ID</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Merchant</th>
            <th>Category</th>
            <th>Days Ago</th>
        </tr>";

        foreach ($transactions as $transaction) {
            $html .= "<tr>
                <td>{$transaction->getId()}</td>
                <td>{$transaction->getDate()->format('Y-m-d')}</td>
                <td>{$transaction->getAmount()}</td>
                <td>{$transaction->getDescription()}</td>
                <td>{$transaction->getMerchant()}</td>
                <td>{$transaction->getCategory()}</td>
                <td>{$transaction->getDaysSinceTransaction()}</td>
            </tr>";
        }

        $html .= "</table>";

        return $html;
    }
}


$repository = new TransactionRepository();


$transactions = [
    new Transaction(1, new DateTime('2026-03-01'), 100.50, 'Groceries', 'Shop A', 'Food'),
    new Transaction(2, new DateTime('2026-03-05'), 250.00, 'Electronics', 'Tech Store', 'Tech'),
    new Transaction(3, new DateTime('2026-03-10'), 75.20, 'Books', 'Book Shop', 'Education'),
    new Transaction(4, new DateTime('2026-03-12'), 300.00, 'Clothes', 'Fashion Store', 'Clothing'),
    new Transaction(5, new DateTime('2026-03-15'), 50.00, 'Coffee', 'Cafe X', 'Food'),
    new Transaction(6, new DateTime('2026-03-18'), 500.00, 'Laptop', 'Tech Store', 'Tech'),
    new Transaction(7, new DateTime('2026-03-20'), 120.00, 'Shoes', 'Fashion Store', 'Clothing'),
    new Transaction(8, new DateTime('2026-03-22'), 90.00, 'Dinner', 'Restaurant Y', 'Food'),
    new Transaction(9, new DateTime('2026-03-25'), 60.00, 'Stationery', 'Office Shop', 'Education'),
    new Transaction(10, new DateTime('2026-03-28'), 400.00, 'Phone', 'Tech Store', 'Tech'),
];


foreach ($transactions as $transaction) {
    $repository->addTransaction($transaction);
}


$manager = new TransactionManager($repository);


$sortedTransactions = $manager->sortTransactionsByAmountDesc();



$renderer = new TransactionTableRenderer();

echo $renderer->render($sortedTransactions);
