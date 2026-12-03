<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Boishakh greeting'],
            [
                'title' => 'Boishakh greeting',
                'happened_on' => 'শুভ নববর্ষ',
                'place' => 'Bengali',
                'summary' => 'Shubho noboborsho. Said at Pohela Boishakh.',
                'practice' => 'Script and sound both belong on the card.',
                'source' => 'Everyday Bengali',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Saat phere and a nikah'],
            [
                'title' => 'Saat phere and a nikah',
                'happened_on' => 'Not the same wedding',
                'place' => 'South Asia',
                'summary' => 'Seven steps around a fire are a Hindu rite. A nikah is a Muslim contract. Anand Karaj is Sikh. They do not combine because the guest list does.',
                'practice' => 'Store the rite the couple named.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ganga aarti'],
            [
                'title' => 'Ganga aarti',
                'happened_on' => 'Dusk',
                'place' => 'Varanasi and Haridwar',
                'summary' => 'Lamps at the river. The two cities do not hold the same gathering.',
                'practice' => 'Name the ghat.',
                'source' => 'Public rite',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alpana and kolam'],
            [
                'title' => 'Alpana and kolam',
                'happened_on' => 'Drawn at dawn',
                'place' => 'Bengal and Tamil homes',
                'summary' => 'Rice-flour drawings at the door. The motif is regional.',
                'practice' => 'Use powder on the ground, not paint on a neighbour\'s step.',
                'source' => 'House craft',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Bharatanatyam and Kathak'],
            [
                'title' => 'Bharatanatyam and Kathak',
                'happened_on' => 'Two stages',
                'place' => 'Tamil Nadu and the north',
                'summary' => 'Bharatanatyam is a temple-descended solo form. Kathak is a storytelling form with a different spine.',
                'practice' => 'Name the form and the teacher. Do not call both belly dance.',
                'source' => 'Dance lineages',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A kitchen spice is not a cure'],
            [
                'title' => 'A kitchen spice is not a cure',
                'happened_on' => 'Ayurveda in the house',
                'place' => 'South Asia',
                'summary' => 'Turmeric and tulsi sit in kitchens. A vaidya\'s prescription is a different document.',
                'practice' => 'This desk stores the cultural place of a ingredient. It does not dose anyone.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
    }
}
