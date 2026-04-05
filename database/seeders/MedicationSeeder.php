<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicationSeeder extends Seeder
{
    public function run(): void
    {

    $categories = [
        'Pain & Headache' => [
            ['name' => 'Paracetamol', 'strength' => '500mg', 'form' => 'Tablet', 'inst' => '1-2 tabs every 4-6h'],
            ['name' => 'Ibuprofen', 'strength' => '400mg', 'form' => 'Tablet', 'inst' => 'Take with food for pain'],
            ['name' => 'Naproxen', 'strength' => '250mg', 'form' => 'Tablet', 'inst' => 'Take for severe migraine'],
            ['name' => 'Sumatriptan', 'strength' => '50mg', 'form' => 'Tablet', 'inst' => 'Take at onset of migraine'],
        ],
        'Infection (Antibiotics)' => [
            ['name' => 'Amoxicillin', 'strength' => '250mg', 'form' => 'Capsule', 'inst' => 'Finish the full course'],
            ['name' => 'Azithromycin', 'strength' => '500mg', 'form' => 'Tablet', 'inst' => 'Take once daily for 3 days'],
            ['name' => 'Ciprofloxacin', 'strength' => '500mg', 'form' => 'Tablet', 'inst' => 'Avoid dairy during course'],
            ['name' => 'Cephalexin', 'strength' => '500mg', 'form' => 'Capsule', 'inst' => 'Take every 6 hours'],
        ],
        'Cough & Flu' => [
            ['name' => 'Dextromethorphan', 'strength' => '15mg', 'form' => 'Syrup', 'inst' => '10ml every 6h for dry cough'],
            ['name' => 'Guaifenesin', 'strength' => '100mg/5ml', 'form' => 'Syrup', 'inst' => 'Drink plenty of water'],
            ['name' => 'Phenylephrine', 'strength' => '10mg', 'form' => 'Tablet', 'inst' => 'For nasal congestion'],
            ['name' => 'Oseltamivir', 'strength' => '75mg', 'form' => 'Capsule', 'inst' => 'Take twice daily for 5 days'],
        ],
        'Allergy & Skin' => [
            ['name' => 'Cetirizine', 'strength' => '10mg', 'form' => 'Tablet', 'inst' => 'Non-drowsy relief'],
            ['name' => 'Loratadine', 'strength' => '10mg', 'form' => 'Tablet', 'inst' => 'Once daily for allergies'],
            ['name' => 'Hydrocortisone', 'strength' => '1%', 'form' => 'Cream', 'inst' => 'Apply thin layer to rash'],
            ['name' => 'Diphenhydramine', 'strength' => '25mg', 'form' => 'Tablet', 'inst' => 'May cause drowsiness'],
        ],
        'Stomach & Digestion' => [
            ['name' => 'Omeprazole', 'strength' => '20mg', 'form' => 'Capsule', 'inst' => '30 mins before breakfast'],
            ['name' => 'Loperamide', 'strength' => '2mg', 'form' => 'Capsule', 'inst' => 'Take after loose motion'],
            ['name' => 'Gaviscon', 'strength' => 'Liquid', 'form' => 'Suspension', 'inst' => 'Take after meals for reflux'],
            ['name' => 'Ranitidine', 'strength' => '150mg', 'form' => 'Tablet', 'inst' => 'For acid reduction'],
        ],
        'Cardiovascular' => [
            ['name' => 'Amlodipine', 'strength' => '5mg', 'form' => 'Tablet', 'inst' => 'For BP control'],
            ['name' => 'Metoprolol', 'strength' => '25mg', 'form' => 'Tablet', 'inst' => 'Check heart rate before use'],
            ['name' => 'Atorvastatin', 'strength' => '20mg', 'form' => 'Tablet', 'inst' => 'Take at night for cholesterol'],
        ],
        'Diabetes Care' => [
            ['name' => 'Metformin', 'strength' => '500mg', 'form' => 'Tablet', 'inst' => 'Take with meals'],
            ['name' => 'Gliclazide', 'strength' => '80mg', 'form' => 'Tablet', 'inst' => 'Monitor blood sugar'],
        ],
        'Vitamins & Misc' => [
            ['name' => 'Vitamin C', 'strength' => '500mg', 'form' => 'Effervescent', 'inst' => 'Dissolve in water'],
            ['name' => 'Folic Acid', 'strength' => '5mg', 'form' => 'Tablet', 'inst' => 'Daily supplement'],
            ['name' => 'Multivitamin', 'strength' => 'Daily', 'form' => 'Tablet', 'inst' => 'Take after lunch'],
        ]
    ];

    foreach ($categories as $categoryName => $meds) {
        foreach ($meds as $med) {
            \App\Models\Medication::create([
                'name' => $med['name'],
                'category' => $categoryName,
                'dosage_form' => $med['form'],
                'strength' => $med['strength'],
                'usage_instructions' => $med['inst'],
            ]);
        }
    }
    }
}
