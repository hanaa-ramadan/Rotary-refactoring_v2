<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Drug;
use Illuminate\Database\Seeder;

class DrugSeeder extends Seeder
{
    public function run(): void
    {
        $drugs = [
            // Antibiotics
            ['name' => 'Amoxicillin 500mg',       'name_ar' => 'أموكسيسيلين 500 ملغ',        'category' => 'Antibiotic'],
            ['name' => 'Amoxicillin 250mg',       'name_ar' => 'أموكسيسيلين 250 ملغ',        'category' => 'Antibiotic'],
            ['name' => 'Amoxicillin-Clavulanate 625mg', 'name_ar' => 'أموكسيسيلين كلافولانات 625 ملغ', 'category' => 'Antibiotic'],
            ['name' => 'Metronidazole 500mg',     'name_ar' => 'ميترونيدازول 500 ملغ',        'category' => 'Antibiotic'],
            ['name' => 'Metronidazole 250mg',     'name_ar' => 'ميترونيدازول 250 ملغ',        'category' => 'Antibiotic'],
            ['name' => 'Clindamycin 300mg',       'name_ar' => 'كليندامايسين 300 ملغ',        'category' => 'Antibiotic'],
            ['name' => 'Azithromycin 500mg',      'name_ar' => 'أزيثرومايسين 500 ملغ',        'category' => 'Antibiotic'],
            ['name' => 'Erythromycin 500mg',      'name_ar' => 'إريثرومايسين 500 ملغ',        'category' => 'Antibiotic'],
            ['name' => 'Doxycycline 100mg',       'name_ar' => 'دوكسيسيكلين 100 ملغ',         'category' => 'Antibiotic'],

            // Analgesics
            ['name' => 'Ibuprofen 400mg',         'name_ar' => 'إيبوبروفين 400 ملغ',          'category' => 'Analgesic'],
            ['name' => 'Ibuprofen 600mg',         'name_ar' => 'إيبوبروفين 600 ملغ',          'category' => 'Analgesic'],
            ['name' => 'Paracetamol 500mg',       'name_ar' => 'باراسيتامول 500 ملغ',         'category' => 'Analgesic'],
            ['name' => 'Paracetamol 1000mg',      'name_ar' => 'باراسيتامول 1000 ملغ',        'category' => 'Analgesic'],
            ['name' => 'Diclofenac 50mg',         'name_ar' => 'ديكلوفيناك 50 ملغ',           'category' => 'Analgesic'],
            ['name' => 'Tramadol 50mg',           'name_ar' => 'ترامادول 50 ملغ',              'category' => 'Analgesic'],
            ['name' => 'Celecoxib 200mg',         'name_ar' => 'سيليكوكسيب 200 ملغ',          'category' => 'Analgesic'],

            // Anti-inflammatory
            ['name' => 'Prednisolone 5mg',        'name_ar' => 'بريدنيزولون 5 ملغ',           'category' => 'Anti-inflammatory'],
            ['name' => 'Dexamethasone 0.5mg',     'name_ar' => 'ديكساميثازون 0.5 ملغ',        'category' => 'Anti-inflammatory'],
            ['name' => 'Methylprednisolone 4mg',  'name_ar' => 'ميثيل بريدنيزولون 4 ملغ',     'category' => 'Anti-inflammatory'],
            ['name' => 'Naproxen 500mg',          'name_ar' => 'نابروكسين 500 ملغ',            'category' => 'Anti-inflammatory'],

            // Antifungal
            ['name' => 'Fluconazole 150mg',       'name_ar' => 'فلوكونازول 150 ملغ',          'category' => 'Antifungal'],
            ['name' => 'Nystatin Suspension',     'name_ar' => 'نيستاتين معلق',                'category' => 'Antifungal'],
            ['name' => 'Miconazole Oral Gel',     'name_ar' => 'ميكونازول جل للفم',            'category' => 'Antifungal'],

            // Antiseptic / Mouthwash
            ['name' => 'Chlorhexidine 0.12% Mouthwash', 'name_ar' => 'كلورهيكسيدين غسول 0.12%', 'category' => 'Antiseptic'],
            ['name' => 'Chlorhexidine 0.2% Mouthwash',  'name_ar' => 'كلورهيكسيدين غسول 0.2%',  'category' => 'Antiseptic'],
            ['name' => 'Hydrogen Peroxide 1.5% Mouthwash', 'name_ar' => 'بيروكسيد الهيدروجين 1.5% غسول', 'category' => 'Antiseptic'],

            // Vitamins
            ['name' => 'Vitamin C 500mg',         'name_ar' => 'فيتامين سي 500 ملغ',          'category' => 'Vitamin'],
            ['name' => 'Vitamin D3 1000 IU',      'name_ar' => 'فيتامين د3 1000 وحدة',        'category' => 'Vitamin'],
            ['name' => 'Calcium + Vitamin D',     'name_ar' => 'كالسيوم + فيتامين د',         'category' => 'Vitamin'],
        ];

        foreach ($drugs as $drug) {
            Drug::firstOrCreate(
                ['name' => $drug['name']],
                array_merge($drug, ['is_active' => true])
            );
        }
    }
}
