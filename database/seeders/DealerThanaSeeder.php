<?php

namespace Database\Seeders;

use App\Models\Dealer;
use Illuminate\Database\Seeder;

/**
 * Thana for the imported dealer list (2026-10-27), worked out from the district and area of each shop.
 * Names match resources/data/bd_locations.php. Only places we are sure of are mapped (Uttara is left out:
 * East or West depends on the sector); the rest stay empty for the admin. Thanas already set are kept.
 * Every dealer is re-saved so its Bangla search keywords are built. Safe to re-run.
 *
 *   php artisan db:seed --class=DealerThanaSeeder
 */
class DealerThanaSeeder extends Seeder
{
    /** "District|Area" => thana. */
    private const BY_AREA = [
        'Bagerhat|Kachua' => 'Kachua',
        'Barishal|Sagordi' => 'Barishal Sadar',
        'Bhola|Char Fasson' => 'Char Fasson',
        'Bogura|Banani' => 'Bogura Sadar',
        'Bogura|Tinmatha' => 'Bogura Sadar',
        'Brahmanbaria|Bijoynagar' => 'Bijoynagar',
        'Brahmanbaria|Nandanpur' => 'Brahmanbaria Sadar',
        'Chattogram|Agrabad' => 'Double Mooring',
        'Chattogram|Chawkbazar' => 'Chawkbazar',
        'Chattogram|Halishahar' => 'Halishahar',
        'Chuadanga|Darshana' => 'Damurhuda',
        'Chuadanga|Doulatdiar' => 'Chuadanga Sadar',
        "Cox's Bazar|Chakaria" => 'Chakaria',
        'Cumilla|Chauddagram' => 'Chauddagram',
        'Cumilla|Daudkandi' => 'Daudkandi',
        'Cumilla|Laksam' => 'Laksam',
        'Cumilla|Muradnagar' => 'Muradnagar',
        'Cumilla|Poduar Bazar' => 'Cumilla Sadar Dakshin',
        'Dhaka|Adabor' => 'Adabor',
        'Dhaka|Arambagh' => 'Motijheel',
        'Dhaka|Ashulia' => 'Ashulia',
        'Dhaka|Badda' => 'Badda',
        'Dhaka|Dakshinkhan' => 'Dakshinkhan',
        'Dhaka|Demra' => 'Demra',
        'Dhaka|Dhamrai' => 'Dhamrai',
        'Dhaka|Dohar' => 'Dohar',
        'Dhaka|Hazaribagh' => 'Hazaribagh',
        'Dhaka|Jatrabari' => 'Jatrabari',
        'Dhaka|Kadamtali' => 'Kadamtali',
        'Dhaka|Keraniganj' => 'Keraniganj',
        'Dhaka|Khilgaon' => 'Khilgaon',
        'Dhaka|Mirpur' => 'Mirpur',
        'Dhaka|Mohammadpur' => 'Mohammadpur',
        'Dhaka|Motijheel' => 'Motijheel',
        'Dhaka|Nawabganj' => 'Nawabganj',
        'Dhaka|Postogola' => 'Shyampur',
        'Dhaka|Rayerbagh' => 'Kadamtali',
        'Dhaka|Saidabad' => 'Jatrabari',
        'Dhaka|Savar' => 'Savar',
        'Dhaka|Shyampur' => 'Shyampur',
        'Dhaka|Staff Quarter' => 'Demra',
        'Dhaka|Tejgaon' => 'Tejgaon',
        'Dhaka|Uttarkhan' => 'Uttarkhan',
        'Dhaka|Vatara' => 'Vatara',
        'Dhaka|Wari' => 'Wari',
        'Faridpur|Goalchamat' => 'Faridpur Sadar',
        'Feni|Daganbhuiyan' => 'Daganbhuiyan',
        'Feni|Mohipal' => 'Feni Sadar',
        'Feni|Parshuram' => 'Parshuram',
        'Gaibandha|Gobindaganj' => 'Gobindaganj',
        'Gazipur|Chandana Chowrasta' => 'Gazipur Sadar',
        'Gazipur|Joydebpur' => 'Gazipur Sadar',
        'Gazipur|Kaliakair' => 'Kaliakair',
        'Gazipur|Kaliganj' => 'Kaliganj',
        'Gazipur|Sreepur' => 'Sreepur',
        'Gazipur|Tongi' => 'Tongi',
        'Gopalganj|Kashiani' => 'Kashiani',
        'Habiganj|Madhabpur' => 'Madhabpur',
        'Habiganj|Nabiganj' => 'Nabiganj',
        'Habiganj|Shaistaganj' => 'Shaistaganj',
        'Jashore|Chanchra' => 'Jashore Sadar',
        'Jashore|Keshabpur' => 'Keshabpur',
        'Jashore|Navaron' => 'Jhikargacha',
        'Jhenaidah|Arabpur' => 'Jhenaidah Sadar',
        'Jhenaidah|Kaliganj' => 'Kaliganj',
        'Jhenaidah|Shailkupa' => 'Shailkupa',
        'Kishoreganj|Bhairab' => 'Bhairab',
        'Kushtia|Bheramara' => 'Bheramara',
        'Kushtia|Daulatpur' => 'Daulatpur',
        'Lakshmipur|Ramgati' => 'Ramgati',
        'Lakshmipur|Sadar' => 'Lakshmipur Sadar',
        'Magura|Arpara' => 'Shalikha',
        'Magura|Mohammadpur' => 'Mohammadpur',
        'Moulvibazar|Kulaura' => 'Kulaura',
        'Munshiganj|Louhajang' => 'Louhajang',
        'Munshiganj|Sadar' => 'Munshiganj Sadar',
        'Munshiganj|Sreenagar' => 'Sreenagar',
        'Mymensingh|Gafargaon' => 'Gafargaon',
        'Mymensingh|Maskanda' => 'Mymensingh Sadar',
        'Mymensingh|Phulpur' => 'Phulpur',
        'Mymensingh|Trishal' => 'Trishal',
        'Mymensingh|Valuka' => 'Bhaluka',
        'Narayanganj|Aliganj' => 'Narayanganj Sadar',
        'Narayanganj|Araihazar' => 'Araihazar',
        'Narayanganj|Chashara' => 'Narayanganj Sadar',
        'Narayanganj|Fatullah' => 'Fatullah',
        'Narayanganj|Rupganj' => 'Rupganj',
        'Narayanganj|Siddhirganj' => 'Siddhirganj',
        'Narayanganj|Sonargaon' => 'Sonargaon',
        'Narayanganj|Ukilpara' => 'Narayanganj Sadar',
        'Narsingdi|Belabo' => 'Belabo',
        'Narsingdi|Madhabdi' => 'Narsingdi Sadar',
        'Narsingdi|Pachdona' => 'Narsingdi Sadar',
        'Narsingdi|Palash' => 'Palash',
        'Narsingdi|Shibpur' => 'Shibpur',
        'Natore|Lalpur' => 'Lalpur',
        'Noakhali|Chatkhil' => 'Chatkhil',
        'Noakhali|Chowmuhani' => 'Begumganj',
        'Noakhali|Maijdee' => 'Noakhali Sadar',
        'Noakhali|Sonaimuri' => 'Sonaimuri',
        'Noakhali|Sonapur' => 'Noakhali Sadar',
        'Patuakhali|Bauphal' => 'Bauphal',
        'Patuakhali|Mohipur' => 'Kalapara',
        'Rangpur|Shathibari' => 'Mithapukur',
        'Shariatpur|Damudya' => 'Damudya',
        'Sirajganj|Raiganj' => 'Raiganj',
        'Sirajganj|Ullahpara' => 'Ullahpara',
        'Sunamganj|Jagannathpur' => 'Jagannathpur',
        'Sunamganj|Mollikpur' => 'Sunamganj Sadar',
        'Tangail|Delduar' => 'Delduar',
    ];

    /** Districts whose shops without an area are all in the district town, so in its Sadar thana. */
    private const TOWN_IS_SADAR = [
        'Barguna', 'Barishal', 'Chandpur', 'Chapai Nawabganj', 'Chuadanga', "Cox's Bazar", 'Dinajpur', 'Feni',
        'Habiganj', 'Jamalpur', 'Jashore', 'Jhalokati', 'Jhenaidah', 'Khulna', 'Kishoreganj', 'Kushtia', 'Magura',
        'Manikganj', 'Moulvibazar', 'Mymensingh', 'Naogaon', 'Narail', 'Narayanganj', 'Narsingdi', 'Pabna', 'Rajbari',
        'Rangpur', 'Satkhira', 'Shariatpur', 'Sherpur', 'Sirajganj', 'Tangail',
    ];

    public function run(): void
    {
        foreach (Dealer::all() as $dealer) {
            if (! $dealer->thana) {
                $dealer->thana = $dealer->area
                    ? (self::BY_AREA[$dealer->district.'|'.$dealer->area] ?? null)
                    : (in_array($dealer->district, self::TOWN_IS_SADAR, true) ? $dealer->district.' Sadar' : null);
            }

            // Saving rebuilds the Bangla search keywords even when the thana stays empty.
            $dealer->save();
        }
    }
}
