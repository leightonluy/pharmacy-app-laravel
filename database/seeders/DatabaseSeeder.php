<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Medicine;
use App\Models\Batch;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test users
        $customer = User::create([
            'name' => 'John Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $pharmacist = User::create([
            'name' => 'Jane Pharmacist',
            'email' => 'pharmacist@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pharmacist',
        ]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create sample medicines
        $medicines = [
            [
                'name' => 'Aspirin',
                'generic_name' => 'Acetylsalicylic Acid',
                'dosage' => '500mg',
                'form' => 'Tablet',
                'description' => 'Pain reliever and fever reducer',
                'price' => 5.99,
                'is_prescription' => false,
            ],
            [
                'name' => 'Amoxicillin',
                'generic_name' => 'Amoxicillin',
                'dosage' => '250mg',
                'form' => 'Capsule',
                'description' => 'Antibiotic for bacterial infections',
                'price' => 12.50,
                'is_prescription' => true,
            ],
            [
                'name' => 'Lisinopril',
                'generic_name' => 'Lisinopril',
                'dosage' => '10mg',
                'form' => 'Tablet',
                'description' => 'Blood pressure medication',
                'price' => 8.75,
                'is_prescription' => true,
            ],
            [
                'name' => 'Ibuprofen',
                'generic_name' => 'Ibuprofen',
                'dosage' => '200mg',
                'form' => 'Tablet',
                'description' => 'Anti-inflammatory pain reliever',
                'price' => 4.99,
                'is_prescription' => false,
            ],
            [
                'name' => 'Metformin',
                'generic_name' => 'Metformin',
                'dosage' => '500mg',
                'form' => 'Tablet',
                'description' => 'Diabetes management medication',
                'price' => 6.50,
                'is_prescription' => true,
            ],
            [
                'name' => 'Vitamin C',
                'generic_name' => 'Ascorbic Acid',
                'dosage' => '1000mg',
                'form' => 'Tablet',
                'description' => 'Immune system support supplement',
                'price' => 3.99,
                'is_prescription' => false,
            ],
        ];

        $createdMedicines = [];
        foreach ($medicines as $medicineData) {
            $createdMedicines[] = Medicine::create($medicineData);
        }

        // Create batches for each medicine
        foreach ($createdMedicines as $medicine) {
            Batch::create([
                'medicine_id' => $medicine->id,
                'batch_number' => 'BATCH-' . strtoupper(Str::random(6)),
                'quantity' => rand(50, 200),
                'expiry_date' => now()->addMonths(rand(3, 24)),
            ]);

            if (rand(0, 1)) {
                Batch::create([
                    'medicine_id' => $medicine->id,
                    'batch_number' => 'BATCH-' . strtoupper(Str::random(6)),
                    'quantity' => rand(30, 100),
                    'expiry_date' => now()->addMonths(rand(3, 24)),
                ]);
            }
        }

        // Create sample orders
        $order1 = Order::create([
            'user_id' => $customer->id,
            'total_price' => 18.48,
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'medicine_id' => $createdMedicines[0]->id,
            'quantity' => 2,
            'price' => $createdMedicines[0]->price,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'medicine_id' => $createdMedicines[3]->id,
            'quantity' => 2,
            'price' => $createdMedicines[3]->price,
        ]);

        $order2 = Order::create([
            'user_id' => $customer->id,
            'total_price' => 25.00,
            'status' => 'pending_verification',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'medicine_id' => $createdMedicines[1]->id,
            'quantity' => 2,
            'price' => $createdMedicines[1]->price,
        ]);
    }
}
