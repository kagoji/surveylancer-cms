<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DateTime;

class Common extends Model
{

    /**
     * Convert data time to sec, min, hour, day, month, year.
     *
     * @param date $datetime
     * @param bool $full
     * @return string
     */
    public static function TiemElapasedString($datetime, $full = false)
    {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'year',
            'm' => 'month',
            'w' => 'week',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }
        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }


        /**
     * Common District.
     *
     * @param 
     * @return string
     */
    public static function AllDistrict()
    {

        $string = array(
                        'Dhaka',
                        'Faridpur',
                        'Gazipur',
                        'Gopalganj',
                        'Jamalpur',
                        'Kishoreganj',
                        'Madaripur',
                        'Manikganj',
                        'Munshiganj',
                        'Mymensingh',
                        'Narayanganj',
                        'Narsingdi',
                        'Netrokona',
                        'Rajbari',
                        'Shariatpur',
                        'Sherpur',
                        'Tangail',
                        'Bogura',
                        'Joypurhat',
                        'Naogaon',
                        'Natore',
                        'Chapainawabganj',
                        'Pabna',
                        'Rajshahi',
                        'Sirajgonj',
                        'Dinajpur',
                        'Gaibandha',
                        'Kurigram',
                        'Lalmonirhat',
                        'Nilphamari',
                        'Panchagarh',
                        'Rangpur',
                        'Thakurgaon',
                        'Barguna',
                        'Barishal',
                        'Bhola',
                        'Jhalokati',
                        'Patuakhali',
                        'Pirojpur',
                        'Bandarban',
                        'Brahmanbaria',
                        'Chandpur',
                        'Chattogram',
                        'Cumilla',
                        'Coxsbazar',
                        'Feni',
                        'Khagrachhari',
                        'Lakshmipur',
                        'Noakhali',
                        'Rangamati',
                        'Habiganj',
                        'Moulvibazar',
                        'Sunamganj',
                        'Sylhet',
                        'Bagerhat',
                        'Chuadanga',
                        'Jashore',
                        'Jhenaidah',
                        'Khulna',
                        'Kushtia',
                        'Magura',
                        'Meherpur',
                        'Narail',
                        'Satkhira'
                    );

        return $string;

        /*foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }
        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now'*/;
    }


    /**
     * @return array
     */
    public static function upzillaInfo($district)
    {
        $upzilla = [
            'Joypurhat' => ['Akkelpur', 'Joypurhat Sadar', 'Kalai', 'Khetlal', 'Panchbibi'],
            'Bogura' => ['Adamdighi', 'Bogura Sadar', 'Dhunat', 'Dhupchanchia', 'Gabtali', 'Kahaloo', 'Nandigram', 'Sariakandi', 'Shajahanpur', 'Sherpur', 'Shibganj', 'Sonatola'],
            'Naogaon' => ['Atrai', 'Badalgachhi', 'Manda', 'Dhamoirhat', 'Mohadevpur', 'Naogaon Sadar', 'Niamatpur', 'Patnitala', 'Porsha', 'Raninagar', 'Sapahar'],
            'Natore' => ['Bagatipara', 'Baraigram', 'Gurudaspur', 'Lalpur', 'Natore Sadar', 'Singra', 'Naldanga'],
            'Chapainawabganj' => ['Bholahat', 'Gomastapur', 'Nachole', 'Nawabganj Sadar', 'Shibganj'],
            'Pabna' => ['Ataikula', 'Atgharia', 'Bera', 'Bhangura', 'Chatmohar', 'Faridpur', 'Ishwardi', 'Pabna Sadar', 'Santhia', 'Sujanagar'],
            'Sirajgonj' => ['Belkuchi', 'Chauhali', 'Kamarkhanda', 'Kazipur', 'Raiganj', 'Shahjadpur', 'Sirajganj Sadar', 'Tarash', 'Ullahpara'],
            'Rajshahi' => ['Bagha', 'Bagmara', 'Charghat', 'Durgapur', 'Godagari', 'Mohanpur', 'Paba', 'Puthia'],
            'Dinajpur' => ['Birampur', 'Birganj', 'Biral', 'Bochaganj', 'Chirirbandar', 'Phulbari', 'Ghoraghat', 'Hakimpur', 'Kaharole', 'Khansama', 'Dinajpur Sadar', 'Nawabganj', 'Parbatipur',],
            'Gaibandha' => ['Phulchhari', 'Gaibandha Sadar', 'Gobindaganj', 'Palashbari', 'Sadullapur', 'Sughatta', 'Sundarganj',],
            'Kurigram' => ['Bhurungamari', 'Char Rajibpur', 'Chilmari', 'Phulbari', 'Kurigram Sadar', 'Nageshwari', 'Rajarhat', 'Raomari', 'Ulipur',],
            'Lalmonirhat' => ['Aditmari', 'Hatibandha', 'Kaliganj', 'Lalmonirhat Sadar', 'Patgram',],
            'Nilphamari' => ['Dimla', 'Domar', 'Jaldhaka', 'Kishoreganj', 'Nilphamari Sadar', 'Saidpur',],
            'Panchagarh' => ['Atwari', 'Boda', 'Debiganj', 'Panchagarh Sadar', 'Tetulia',],
            'Rangpur' => ['Badarganj', 'Gangachhara', 'Kaunia', 'Rangpur Sadar', 'Mithapukur', 'Pirgachha', 'Pirganj', 'Taraganj',],
            'Thakurgaon' => ['Baliadangi', 'Haripur', 'Pirganj', 'Ranisankail', 'Thakurgaon Sadar',],
            'Netrokona' => ['Atpara', 'Barhatta', 'Durgapur', 'Khaliajuri', 'Kalmakanda', 'Kendua', 'Madan', 'Mohanganj', 'Netrokona Sadar', 'Purbadhala',],
            'Sherpur' => ['Jhenaigati', 'Nakla', 'Nalitabari', 'Sherpur Sadar', 'Sreebardi',],
            'Jamalpur' => ['Baksiganj', 'Dewanganj', 'Islampur', 'Jamalpur Sadar', 'Madarganj', 'Melandaha', 'Sarishabari',],
            'Mymensingh' => ['Trishal', 'Dhobaura', 'Fulbaria', 'Gaffargaon', 'Gauripur', 'Haluaghat', 'Ishwarganj', 'Mymensingh Sadar', 'Muktagachha', 'Nandail', 'Phulpur', 'Bhaluka', 'Tara Khanda',],
            'Barguna' => ['Amtali', 'Bamna', 'Barguna Sadar', 'Betagi', 'Patharghata', 'Taltali',],
            'Barishal' => ['Agailjhara', 'Babuganj', 'Bakerganj', 'Banaripara', 'Gaurnadi', 'Hizla', 'Barishal Sadar', 'Mehendiganj', 'Muladi', 'Wazirpur',],
            'Bhola' => ['Bhola Sadar', 'Burhanuddin', 'Char Fasson', 'Daulatkhan', 'Lalmohan', 'Manpura', 'Tazumuddin',],
            'Jhalokati' => ['Jhalokati Sadar', 'Kathalia', 'Nalchity', 'Rajapur',],
            'Patuakhali' => ['Bauphal', 'Dashmina', 'Galachipa', 'Kalapara', 'Mirzaganj', 'Patuakhali Sadar', 'Rangabali', 'Dumki',],
            'Pirojpur' => ['Bhandaria', 'Kawkhali', 'Mathbaria', 'Nazirpur', 'Pirojpur Sadar', 'Nesarabad (Swarupkati)', 'Zianagar',],
            'Bandarban' => ['Ali Kadam', 'Bandarban Sadar', 'Lama', 'Naikhongchhari', 'Rowangchhari', 'Ruma', 'Thanchi',],
            'Brahmanbaria' => ['Akhaura', 'Bancharampur', 'Brahmanbaria Sadar', 'Kasba', 'Nabinagar', 'Nasirnagar', 'Sarail', 'Ashuganj', 'Bijoynagar',],
            'Chandpur' => ['Chandpur Sadar', 'Faridganj', 'Haimchar', 'Haziganj', 'Kachua', 'Matlab Dakshin', 'Matlab Uttar', 'Shahrasti',],
            'Chattogram' => ['Anwara', 'Banshkhali', 'Boalkhali', 'Chandanaish', 'Fatikchhari', 'Hathazari', 'Karnaphuli', 'Lohagara', 'Mirsharai', 'Patiya', 'Rangunia', 'Raozan', 'Sandwip', 'Satkania', 'Sitakunda', 'Bandar', 'Chandgaon', 'Double Mooring', 'Kotwali', 'Pahartali', 'Panchlaish', 'Bhujpur',],
            'Cumilla' => ['Barura', 'Brahmanpara', 'Burichang', 'Chandina', 'Chauddagram', 'Daudkandi', 'Debidwar', 'Homna', 'Laksam', 'Muradnagar', 'Nangalkot', 'Cumilla Adarsha Sadar', 'Meghna', 'Titas', 'Monohargonj', 'Cumilla Sadar Dakshin',],
            'Coxsbazar' => ['Chakaria', 'Coxs Bazar Sadar', 'Kutubdia', 'Maheshkhali', 'Ramu', 'Teknaf', 'Ukhia', 'Pekua',],
            'Feni' => ['Chhagalnaiya', 'Daganbhuiyan', 'Feni Sadar', 'Parshuram', 'Sonagazi', 'Fulgazi',],
            'Khagrachhari' => ['Dighinala', 'Khagrachhari', 'Lakshmichhari', 'Mahalchhari', 'Manikchhari', 'Matiranga', 'Panchhari', 'Ramgarh',],
            'Lakshmipur' => ['Lakshmipur Sadar', 'Raipur', 'Ramganj', 'Ramgati', 'Kamalnagar',],
            'Noakhali' => ['Begumganj', 'Noakhali Sadar', 'Chatkhil', 'Companiganj', 'Hatiya', 'Senbagh', 'Sonaimuri', 'Subarnachar', 'Kabirhat',],
            'Rangamati' => ['Bagaichhari', 'Barkal', 'Kawkhali (Betbunia)', 'Belaichhari', 'Kaptai', 'Juraichhari', 'Langadu', 'Naniyachar', 'Rajasthali', 'Rangamati Sadar',],
            'Dhaka' => ['Aftabnagar','Ashulia', 'Badda', 'Dhaka', 'Dhanmondi', 'Dhamrai','Demra','Gulshan','Jatrabari','Joypara','Keraniganj','Khilgaon','Khilkhet','Lalbag','Mirpur','Mohammadpur','Mohakhali','Motijheel','Motijheel','Nawabganj','Palton','Ramna','Sabujbag','Savar','Sutrapur','Tejgaon Industrial Area','Tejgaon','Uttara','Vatara'],
            'Gazipur' => ['Gazipur Sadar', 'Kaliakair', 'Kaliganj', 'Kapasia', 'Sreepur',],
            'Gopalganj' => ['Gopalganj Sadar', 'Kashiani', 'Kotalipara', 'Muksudpur', 'Tungipara',],
            'Kishoreganj' => ['Austagram', 'Bajitpur', 'Bhairab', 'Hossainpur', 'Itna', 'Karimganj', 'Katiadi', 'Kishoreganj Sadar', 'Kuliarchar', 'Mithamain', 'Nikli', 'Pakundia', 'Tarail',],
            'Madaripur' => ['Rajoir', 'Madaripur Sadar', 'Kalkini', 'Shibchar',],
            'Manikganj' => ['Daulatpur', 'Ghior', 'Harirampur', 'Manikgonj Sadar', 'Saturia', 'Shivalaya', 'Singair',],
            'Munshiganj' => ['Gazaria', 'Lohajang', 'Munshiganj Sadar', 'Sirajdikhan', 'Sreenagar', 'Tongibari',],
            'Narayanganj' => ['Araihazar', 'Bandar', 'Narayanganj Sadar', 'Rupganj', 'Sonargaon',],
            'Rajbari' => ['Baliakandi', 'Goalandaghat', 'Pangsha', 'Rajbari Sadar', 'Kalukhali',],
            'Shariatpur' => ['Bhedarganj', 'Damudya', 'Gosairhat', 'Naria', 'Shariatpur Sadar', 'Zajira', 'Shakhipur',],
            'Faridpur' => ['Alfadanga', 'Bhanga', 'Boalmari', 'Charbhadrasan', 'Faridpur Sadar', 'Madhukhali', 'Nagarkanda', 'Sadarpur', 'Saltha',],
            'Tangail' => ['Gopalpur', 'Basail', 'Bhuapur', 'Delduar', 'Ghatail', 'Kalihati', 'Madhupur', 'Mirzapur', 'Nagarpur', 'Sakhipur', 'Dhanbari', 'Tangail Sadar',],
            'Narsingdi' => ['Narsingdi Sadar', 'Belabo', 'Monohardi', 'Palash', 'Raipura', 'Shibpur',],
            'Bagerhat' => ['Bagerhat Sadar', 'Chitalmari', 'Fakirhat', 'Kachua', 'Mollahat', 'Mongla', 'Morrelganj', 'Rampal', 'Sarankhola',],
            'Chuadanga' => ['Alamdanga', 'Chuadanga Sadar', 'Damurhuda', 'Jibannagar',],
            'Jashore' => ['Abhaynagar', 'Bagherpara', 'Chaugachha', 'Jhikargachha', 'Keshabpur', 'Jashore Sadar', 'Manirampur', 'Sharsha',],
            'Jhenaidah' => ['Harinakunda', 'Jhenaidah Sadar', 'Kaliganj', 'Kotchandpur', 'Maheshpur', 'Shailkupa',],
            'Khulna' => ['Batiaghata', 'Dacope', 'Dumuria', 'Dighalia', 'Koyra', 'Paikgachha', 'Phultala', 'Rupsha', 'Terokhada', 'Daulatpur', 'Khalishpur', 'Khan Jahan Ali', 'Kotwali', 'Sonadanga', 'Harintana',],
            'Kushtia' => ['Bheramara', 'Daulatpur', 'Khoksa', 'Kumarkhali', 'Kushtia Sadar', 'Mirpur',],
            'Magura' => ['Magura Sadar', 'Mohammadpur', 'Shalikha', 'Sreepur',],
            'Meherpur' => ['Gangni', 'Meherpur Sadar', 'Mujibnagar',],
            'Narail' => ['Kalia', 'Lohagara', 'Narail Sadar', 'Naragati'],
            'Satkhira' => ['Assasuni', 'Debhata', 'Kalaroa', 'Kaliganj', 'Satkhira Sadar', 'Shyamnagar', 'Tala',],
            'Habiganj' => ['Ajmiriganj', 'Bahubal', 'Baniyachong', 'Chunarughat', 'Habiganj Sadar', 'Lakhai', 'Madhabpur', 'Nabiganj', 'Sayestaganj',],
            'Moulvibazar' => ['Barlekha', 'Juri', 'Kamalganj', 'Kulaura', 'Moulvibazar Sadar', 'Rajnagar', 'Sreemangal'],
            'Sunamganj' => ['Bishwamvarpur', 'Chhatak', 'Dakshin Sunamganj', 'Derai', 'Dharamapasha',
                'Dowarabazar', 'Jagannathpur', 'Jamalganj', 'Sullah', 'Sunamganj Sadar', 'Tahirpur',],
            'Sylhet' => ['Balaganj', 'Beanibazar', 'Bishwanath', 'Companigonj', 'Dakshin Surma', 'Fenchuganj', 'Golapganj', 'Gowainghat', 'Jaintiapur', 'Kanaighat', 'Osmani Nagar', 'Sylhet Sadar', 'Zakiganj',]
        ];
        return $upzilla[$district];
        // $hello = \App\Common::thanaInfo('Barishal');

    }


    /**
     * @return array
     * updated upazilla
     */
    public static function allUpzillaInfo()
    {
        $upzilla = [
            'Joypurhat' => ['Akkelpur', 'Joypurhat Sadar', 'Kalai', 'Khetlal', 'Panchbibi'],
            'Bogura' => ['Adamdighi', 'Bogura Sadar', 'Dhunat', 'Dhupchanchia', 'Gabtali', 'Kahaloo', 'Nandigram', 'Sariakandi', 'Shajahanpur', 'Sherpur', 'Shibganj', 'Sonatola'],
            'Naogaon' => ['Atrai', 'Badalgachhi', 'Manda', 'Dhamoirhat', 'Mohadevpur', 'Naogaon Sadar', 'Niamatpur', 'Patnitala', 'Porsha', 'Raninagar', 'Sapahar'],
            'Natore' => ['Bagatipara', 'Baraigram', 'Gurudaspur', 'Lalpur', 'Natore Sadar', 'Singra', 'Naldanga'],
            'Chapainawabganj' => ['Bholahat', 'Gomastapur', 'Nachole', 'Nawabganj Sadar', 'Shibganj'],
            'Pabna' => ['Ataikula', 'Atgharia', 'Bera', 'Bhangura', 'Chatmohar', 'Faridpur', 'Ishwardi', 'Pabna Sadar', 'Santhia', 'Sujanagar'],
            'Sirajgonj' => ['Belkuchi', 'Chauhali', 'Kamarkhanda', 'Kazipur', 'Raiganj', 'Shahjadpur', 'Sirajganj Sadar', 'Tarash', 'Ullahpara'],
            'Rajshahi' => ['Bagha', 'Bagmara', 'Charghat', 'Durgapur', 'Godagari', 'Mohanpur', 'Paba', 'Puthia'],
            'Dinajpur' => ['Birampur', 'Birganj', 'Biral', 'Bochaganj', 'Chirirbandar', 'Phulbari', 'Ghoraghat', 'Hakimpur', 'Kaharole', 'Khansama', 'Dinajpur Sadar', 'Nawabganj', 'Parbatipur',],
            'Gaibandha' => ['Phulchhari', 'Gaibandha Sadar', 'Gobindaganj', 'Palashbari', 'Sadullapur', 'Sughatta', 'Sundarganj',],
            'Kurigram' => ['Bhurungamari', 'Char Rajibpur', 'Chilmari', 'Phulbari', 'Kurigram Sadar', 'Nageshwari', 'Rajarhat', 'Raomari', 'Ulipur',],
            'Lalmonirhat' => ['Aditmari', 'Hatibandha', 'Kaliganj', 'Lalmonirhat Sadar', 'Patgram',],
            'Nilphamari' => ['Dimla', 'Domar', 'Jaldhaka', 'Kishoreganj', 'Nilphamari Sadar', 'Saidpur',],
            'Panchagarh' => ['Atwari', 'Boda', 'Debiganj', 'Panchagarh Sadar', 'Tetulia',],
            'Rangpur' => ['Badarganj', 'Gangachhara', 'Kaunia', 'Rangpur Sadar', 'Mithapukur', 'Pirgachha', 'Pirganj', 'Taraganj',],
            'Thakurgaon' => ['Baliadangi', 'Haripur', 'Pirganj', 'Ranisankail', 'Thakurgaon Sadar',],
            'Netrokona' => ['Atpara', 'Barhatta', 'Durgapur', 'Khaliajuri', 'Kalmakanda', 'Kendua', 'Madan', 'Mohanganj', 'Netrokona Sadar', 'Purbadhala',],
            'Sherpur' => ['Jhenaigati', 'Nakla', 'Nalitabari', 'Sherpur Sadar', 'Sreebardi',],
            'Jamalpur' => ['Baksiganj', 'Dewanganj', 'Islampur', 'Jamalpur Sadar', 'Madarganj', 'Melandaha', 'Sarishabari',],
            'Mymensingh' => ['Trishal', 'Dhobaura', 'Fulbaria', 'Gaffargaon', 'Gauripur', 'Haluaghat', 'Ishwarganj', 'Mymensingh Sadar', 'Muktagachha', 'Nandail', 'Phulpur', 'Bhaluka', 'Tara Khanda',],
            'Barguna' => ['Amtali', 'Bamna', 'Barguna Sadar', 'Betagi', 'Patharghata', 'Taltali',],
            'Barishal' => ['Agailjhara', 'Babuganj', 'Bakerganj', 'Banaripara', 'Gaurnadi', 'Hizla', 'Barishal Sadar', 'Mehendiganj', 'Muladi', 'Wazirpur',],
            'Bhola' => ['Bhola Sadar', 'Burhanuddin', 'Char Fasson', 'Daulatkhan', 'Lalmohan', 'Manpura', 'Tazumuddin',],
            'Jhalokati' => ['Jhalokati Sadar', 'Kathalia', 'Nalchity', 'Rajapur',],
            'Patuakhali' => ['Bauphal', 'Dashmina', 'Galachipa', 'Kalapara', 'Mirzaganj', 'Patuakhali Sadar', 'Rangabali', 'Dumki',],
            'Pirojpur' => ['Bhandaria', 'Kawkhali', 'Mathbaria', 'Nazirpur', 'Pirojpur Sadar', 'Nesarabad (Swarupkati)', 'Zianagar',],
            'Bandarban' => ['Ali Kadam', 'Bandarban Sadar', 'Lama', 'Naikhongchhari', 'Rowangchhari', 'Ruma', 'Thanchi',],
            'Brahmanbaria' => ['Akhaura', 'Bancharampur', 'Brahmanbaria Sadar', 'Kasba', 'Nabinagar', 'Nasirnagar', 'Sarail', 'Ashuganj', 'Bijoynagar',],
            'Chandpur' => ['Chandpur Sadar', 'Faridganj', 'Haimchar', 'Haziganj', 'Kachua', 'Matlab Dakshin', 'Matlab Uttar', 'Shahrasti',],
            'Chattogram' => ['Anwara', 'Banshkhali', 'Boalkhali', 'Chandanaish', 'Fatikchhari', 'Hathazari', 'Karnaphuli', 'Lohagara', 'Mirsharai', 'Patiya', 'Rangunia', 'Raozan', 'Sandwip', 'Satkania', 'Sitakunda', 'Bandar', 'Chandgaon', 'Double Mooring', 'Kotwali', 'Pahartali', 'Panchlaish', 'Bhujpur',],
            'Cumilla' => ['Barura', 'Brahmanpara', 'Burichang', 'Chandina', 'Chauddagram', 'Daudkandi', 'Debidwar', 'Homna', 'Laksam', 'Muradnagar', 'Nangalkot', 'Cumilla Adarsha Sadar', 'Meghna', 'Titas', 'Monohargonj', 'Cumilla Sadar Dakshin',],
            'Coxsbazar' => ['Chakaria', 'Coxs Bazar Sadar', 'Kutubdia', 'Maheshkhali', 'Ramu', 'Teknaf', 'Ukhia', 'Pekua',],
            'Feni' => ['Chhagalnaiya', 'Daganbhuiyan', 'Feni Sadar', 'Parshuram', 'Sonagazi', 'Fulgazi',],
            'Khagrachhari' => ['Dighinala', 'Khagrachhari', 'Lakshmichhari', 'Mahalchhari', 'Manikchhari', 'Matiranga', 'Panchhari', 'Ramgarh',],
            'Lakshmipur' => ['Lakshmipur Sadar', 'Raipur', 'Ramganj', 'Ramgati', 'Kamalnagar',],
            'Noakhali' => ['Begumganj', 'Noakhali Sadar', 'Chatkhil', 'Companiganj', 'Hatiya', 'Senbagh', 'Sonaimuri', 'Subarnachar', 'Kabirhat',],
            'Rangamati' => ['Bagaichhari', 'Barkal', 'Kawkhali (Betbunia)', 'Belaichhari', 'Kaptai', 'Juraichhari', 'Langadu', 'Naniyachar', 'Rajasthali', 'Rangamati Sadar',],
            'Dhaka' => ['Dhamrai', 'Dohar', 'Keraniganj', 'Nawabganj', 'Savar', 'Tejgaon Circle',],
            'Gazipur' => ['Gazipur Sadar', 'Kaliakair', 'Kaliganj', 'Kapasia', 'Sreepur',],
            'Gopalganj' => ['Gopalganj Sadar', 'Kashiani', 'Kotalipara', 'Muksudpur', 'Tungipara',],
            'Kishoreganj' => ['Austagram', 'Bajitpur', 'Bhairab', 'Hossainpur', 'Itna', 'Karimganj', 'Katiadi', 'Kishoreganj Sadar', 'Kuliarchar', 'Mithamain', 'Nikli', 'Pakundia', 'Tarail',],
            'Madaripur' => ['Rajoir', 'Madaripur Sadar', 'Kalkini', 'Shibchar',],
            'Manikganj' => ['Daulatpur', 'Ghior', 'Harirampur', 'Manikgonj Sadar', 'Saturia', 'Shivalaya', 'Singair',],
            'Munshiganj' => ['Gazaria', 'Lohajang', 'Munshiganj Sadar', 'Sirajdikhan', 'Sreenagar', 'Tongibari',],
            'Narayanganj' => ['Araihazar', 'Bandar', 'Narayanganj Sadar', 'Rupganj', 'Sonargaon',],
            'Rajbari' => ['Baliakandi', 'Goalandaghat', 'Pangsha', 'Rajbari Sadar', 'Kalukhali',],
            'Shariatpur' => ['Bhedarganj', 'Damudya', 'Gosairhat', 'Naria', 'Shariatpur Sadar', 'Zajira', 'Shakhipur',],
            'Faridpur' => ['Alfadanga', 'Bhanga', 'Boalmari', 'Charbhadrasan', 'Faridpur Sadar', 'Madhukhali', 'Nagarkanda', 'Sadarpur', 'Saltha',],
            'Tangail' => ['Gopalpur', 'Basail', 'Bhuapur', 'Delduar', 'Ghatail', 'Kalihati', 'Madhupur', 'Mirzapur', 'Nagarpur', 'Sakhipur', 'Dhanbari', 'Tangail Sadar',],
            'Narsingdi' => ['Narsingdi Sadar', 'Belabo', 'Monohardi', 'Palash', 'Raipura', 'Shibpur',],
            'Bagerhat' => ['Bagerhat Sadar', 'Chitalmari', 'Fakirhat', 'Kachua', 'Mollahat', 'Mongla', 'Morrelganj', 'Rampal', 'Sarankhola',],
            'Chuadanga' => ['Alamdanga', 'Chuadanga Sadar', 'Damurhuda', 'Jibannagar',],
            'Jashore' => ['Abhaynagar', 'Bagherpara', 'Chaugachha', 'Jhikargachha', 'Keshabpur', 'Jashore Sadar', 'Manirampur', 'Sharsha',],
            'Jhenaidah' => ['Harinakunda', 'Jhenaidah Sadar', 'Kaliganj', 'Kotchandpur', 'Maheshpur', 'Shailkupa',],
            'Khulna' => ['Batiaghata', 'Dacope', 'Dumuria', 'Dighalia', 'Koyra', 'Paikgachha', 'Phultala', 'Rupsha', 'Terokhada', 'Daulatpur', 'Khalishpur', 'Khan Jahan Ali', 'Kotwali', 'Sonadanga', 'Harintana',],
            'Kushtia' => ['Bheramara', 'Daulatpur', 'Khoksa', 'Kumarkhali', 'Kushtia Sadar', 'Mirpur',],
            'Magura' => ['Magura Sadar', 'Mohammadpur', 'Shalikha', 'Sreepur',],
            'Meherpur' => ['Gangni', 'Meherpur Sadar', 'Mujibnagar',],
            'Narail' => ['Kalia', 'Lohagara', 'Narail Sadar', 'Naragati'],
            'Satkhira' => ['Assasuni', 'Debhata', 'Kalaroa', 'Kaliganj', 'Satkhira Sadar', 'Shyamnagar', 'Tala',],
            'Habiganj' => ['Ajmiriganj', 'Bahubal', 'Baniyachong', 'Chunarughat', 'Habiganj Sadar', 'Lakhai', 'Madhabpur', 'Nabiganj', 'Sayestaganj',],
            'Moulvibazar' => ['Barlekha', 'Juri', 'Kamalganj', 'Kulaura', 'Moulvibazar Sadar', 'Rajnagar', 'Sreemangal'],
            'Sunamganj' => ['Bishwamvarpur', 'Chhatak', 'Dakshin Sunamganj', 'Derai', 'Dharamapasha',
                'Dowarabazar', 'Jagannathpur', 'Jamalganj', 'Sullah', 'Sunamganj Sadar', 'Tahirpur',],
            'Sylhet' => ['Balaganj', 'Beanibazar', 'Bishwanath', 'Companigonj', 'Dakshin Surma', 'Fenchuganj', 'Golapganj', 'Gowainghat', 'Jaintiapur', 'Kanaighat', 'Osmani Nagar', 'Sylhet Sadar', 'Zakiganj',]
        ];
        return $upzilla;

    }


    /**
     * Age Calculate.
     *
     * @param 
     * @return string
     */
    public static function ageCalculate($date)
    {
        $age = (date('Y') - date('Y',strtotime($date)));
        if($age > 50){
            $range ="51-100";
        } elseif ($age > 35){
            $range ="36-50";
        } elseif ($age > 25){
            $range ="26-35";
        } elseif ($age > 18){
            $range ="19-25";
        } else {
            $range ="0-18";
        }
        return $range;
    }




    /**
     * postcodeInfo
     *
     * @param 
     * @return string
     */
    public static function postcodeInfo()
    {

        $postcode = ["Satkhira"=>["Satkhira Sadar"=>["9403","9402","9401","9400"],"Kalaroa"=>["9415","9413","9412","9410","9414","9411"],"Kaliganj"=>["1720","1721","1722","1723"]],"Narail"=>["Lohagara"=>["4398","4396","4397"],"Kalia"=>["7520"]],"Magura"=>["Magura Sadar"=>["7600"],"Mohammadpur"=>["1207","1225","7631","7630","7632"],"Sreepur"=>["1743","1747","1748","1745","1744","1740"]],"Kushtia"=>["Kumarkhali"=>["7010","7011"],"Mirpur"=>["1216","7032","7030","7031"],"Bheramara"=>["7042","7040","7041"]],"Khulna"=>["Paikgachha"=>["9284","9285","9281","9282","9283","9280"],"Phultala"=>["9210"]],"Jhenaidah"=>["Maheshpur"=>["7340"],"Kaliganj"=>["1720","1721","1722","1723"],"Kotchandpur"=>["7330"]],"Jashore"=>["Keshabpur"=>["7450"],"Jessore Sadar"=>["7406","7402","7407","7404","7403","7400","7401","7405"],"Chaugachha"=>["7410"],"Jhikargachha"=>["7420"]],"Chuadanga"=>["Damurhuda"=>["7222","7220","7221"],"Alamdanga"=>["7210","7211"]],"Bagerhat"=>["Bagerhat Sadar"=>["9300","9301","9302"],"Chitalmari"=>["9361","9360"],"Fakirhat"=>["9372","9370","9371"],"Kachua"=>["3630","3631","3632","3633"],"Mollahat"=>["9383","9382","9381","9380","9384","9385"],"Rampal"=>["9341","9343","9340","9342"]],"Sylhet"=>["Sylhet Sadar"=>["3106","3107","3104","3111","3112","3103","3113","3108","3109","3114","3105","3100","3102","3101"],"Bishwanath"=>["3130","3131","3133","3132","3134"],"Balaganj"=>["3120","3125","3122","3128","3124","3121","3127","3129","3126","3123"],"Fenchuganj"=>["3116","3117"],"Kanaighat"=>["3181","3183","3180","3182"]],"Sunamganj"=>["Chhatak"=>["3080","3081","3082","3893","3083","3084","3088","3087","3085","3086"],"Sunamganj Sadar"=>["3001","3002","3000"],"Tahirpur"=>["3030"]],"Maulvibazar"=>["Moulvibazar Sadar"=>["3203","3201","3202","3200"],"Kamalganj"=>["3220","3221","3224","3222","3223"],"Kulaura"=>["3237","3234","3235","3230","3232","3233","3231"],"Rajnagar"=>["3240"]],"Habiganj"=>["Baniachang"=>["3350","3351","3352"],"Bahubal"=>["3310"],"Chunarughat"=>["3321","3320","3322"],"Madhabpur"=>["3331","3330","3333","3332"],"Nabiganj"=>["3373","3372","3371","3374","3370"]],"Rangamati"=>["Rangamati Sadar"=>["4500"],"Kaptai"=>["4531","4530","4533","4532"],"Kaukhali"=>["8513","8512","8510","8511"]],"Noakhali"=>["Noakhali Sadar"=>["3811","3812","3809","3803","3807","3808","3806","3801","3800","3804","3802"],"Begumganj"=>["3831","3847","3822","3824","3820","3837","3821","3843","3848","3828","3825","3844","3829","3833","3842","3838","3823","3839","3841","3835","3834","3827","3832","3845"],"Chatkhil"=>["3879","3873","3870","3878","3877","3872","3871","3874","3881","3882","3883","3875"]],"Lakshmipur"=>["Ramganj"=>["3721","3725","3723","3724","3722","3720"]],"Khagrachari"=>["Mahalchhari"=>["4430"],"Manikchhari"=>["4460"],"Matiranga"=>["4450"],"Panchhari"=>["4410"]],"Feni"=>["Feni Sadar"=>["3901","3900","3903","3902"],"Sonagazi"=>["3932","3933","3931","3930"]],"Coxsbazar"=>["Kutubdia"=>["4720"],"Ramu"=>["4730"],"Teknaf"=>["4761","4762","4760"],"Ukhia"=>["4750"]],"Cumilla"=>["Barura"=>["3560","3562","3561"],"Brahmanpara"=>["3526"],"Chandina"=>["3510","3511"],"Daudkandi"=>["3518","3516","3519","3517"],"Homna"=>["3546"],"Comilla Sadar"=>["3501","3500","3503","3502","3504"],"Laksam"=>["3572","3570","3571"],"Muradnagar"=>["3543","3542","3540","3545","3541","3544"]],"Chattogram"=>["Boalkhali"=>["4366","4369","4365","4368","4363","4367","4364"],"Fatikchhari"=>["4352","4350","4354","4353","4351","4355"],"Hathazari"=>["4331","4335","4332","4330","4333","4339","4334","4337","4338"],"Lohagara"=>["4398","4396","4397"],"Mirsharai"=>["4321","4325","4323","4322","4324","4327","4320","4328"],"Patiya"=>["4371","4370"],"Rangunia"=>["4361","4360"],"Sandwip"=>["4300","4301","4302"],"Satkania"=>["4387","4388","4386"],"Sitakunda"=>["4312","4311","4313","4315","4316","4317","4314","4310"]],"Chandpur"=>["Chandpur Sadar"=>["3602","3600","3601","3603"],"Faridganj"=>["3651","3650","3653","3655","3654","3652"],"Kachua"=>["3630","3631","3632","3633"],"Shahrasti"=>["3623","3624","3621","3622","3620"]],"Brahmanbaria"=>["Nasirnagar"=>["3441","3440"],"Nabinagar"=>["3419","3417","3411","3410","3412","3414","3418","3415","3413"],"Sarail"=>["3432","3430","3431"],"Kasba"=>["3462","3463","3464","3460","3461"],"Akhaura"=>["3450","3451","3452"]],"Bandarban"=>["Bandarban Sadar"=>["4600"],"Thanchi"=>["4641","4630"],"Ruma"=>["4620"]],"Pirojpur"=>["Bhandaria"=>["8550","8552","8551"],"Kaukhali"=>["8513","8512","8510","8511"],"Mathbaria"=>["8565","8563","8562","8560","8566","8564","8561"],"Nazirpur"=>["8540","8541"],"Pirojpur Sadar"=>["8501","8502","8500"]],"Patuakhali"=>["Bauphal"=>["8621","8620","8622","8624","8623"],"Dashmina"=>["8630"],"Galachipa"=>["8640","8641"]],"Jhalokati"=>["Kathalia"=>["8431","8430","8432","8433"],"Rajapur"=>["8410"]],"Bhola"=>["Bhola Sadar"=>["8300","8301"]],"Barishal"=>["Muladi"=>["8252","8251","8250"],"Babuganj"=>["8210","8216","8212","8213","8215","8211","8214"],"Barishal Sadar"=>["8200","8201","8206","8205","8204","8202","8203"],"Banaripara"=>["8530","8531"]],"Barguna"=>["Amtali"=>["8710"],"Bamna"=>["8730"],"Barguna Sadar"=>["8700","8701"],"Betagi"=>["8740","8741"],"Patharghata"=>["8721","8720"]],"Thakurgaon"=>["Pirganj"=>["5110","5470"],"Baliadangi"=>["5140","5141"]],"Rangpur"=>["Badarganj"=>["5430","5431"],"Mithapukur"=>["5460"],"Gangachara"=>["5410"],"Kaunia"=>["5441","5440"],"Rangpur Sadar"=>["5402","5403","5404","5405","5400","5401"],"Pirgachha"=>["5450"],"Pirganj"=>["5110","5470"],"Taraganj"=>["5420"]],"Panchagarh"=>["Boda"=>["5010"],"Tetulia"=>["5030"]],"Nilphamari"=>["Nilphamari Sadar"=>["5300","5301"],"Jaldhaka"=>["5330"],"Domar"=>["5341","5340"],"Dimla"=>["5350","5351"]],"Lalmonirhat"=>["Aditmari"=>["5510"],"Kaliganj"=>["1720","1721","1722","1723"],"Hatibandha"=>["5530"],"Patgram"=>["5541","5542","5540"]],"Kurigram"=>["Kurigram Sadar"=>["5600","5601","5680"],"Bhurungamari"=>["5670"],"Phulbari"=>["5260"],"Rajarhat"=>["5611","5610"],"Ulipur"=>["5621","5620"],"Chilmari"=>["5630","5631"]],"Gaibandha"=>["Gaibandha sadar"=>["5700"],"Gobindaganj"=>["5740","5741"],"Palashbari"=>["5730"],"Sundarganj"=>["5721","5720"]],"Dinajpur"=>["Birampur"=>["5266"],"Birganj"=>["5220"],"Biral"=>["5210"],"Phulbari"=>["5260"],"Khansama"=>["5230","5231"],"Dinajpur Sadar"=>["5201","5200"],"Nawabganj"=>["1323","1325","1322","1321","1324","1320"],"Parbatipur"=>["5250"]],"Sirajgonj"=>["Sirajganj Sadar"=>["6701","6702","6700"],"Belkuchi"=>["6740","6751","6742","6741","6752"],"Kazipur"=>["6712","6710","6711"],"Shahjadpur"=>["6772","6773","6771","6770"],"Tarash"=>["6780"]],"Rajshahi"=>["Bagha"=>["6281","6280"],"Charghat"=>["6270","6271"],"Durgapur"=>["6240"],"Godagari"=>["6290","6291"]],"Pabna"=>["Bera"=>["6680","6682","6681","6683"],"Bhangura"=>["6640"],"Chatmohar"=>["6630"],"Ishwardi"=>["6621","6620","6622","6623"],"Pabna Sadar"=>["6602","6601","6600"],"Sujanagar"=>["6661","6660"]],"Nawabganj"=>["Bholahat"=>["6330"],"Shibganj"=>["5810"]],"Natore"=>["Natore Sadar"=>["6402","6401","6403","6400","6402","6401","6403","6400"]],"Naogaon"=>["Naogaon Sadar"=>["6500"],"Niamatpur"=>["6520"],"Raninagar"=>["6591","6590"],"Patnitala"=>["6540"],"Sapahar"=>["6561","6560"],"Badalgachhi"=>["6570"]],"Joypurhat"=>["Akkelpur"=>["5940","5941","5942"],"Kalai"=>["5930"],"Khetlal"=>["5920"],"Panchbibi"=>["5910"]],"Bogura"=>["Bogra Sadar"=>["5801","5800"],"Sherpur"=>["5841","5842","5840"],"Dhunat"=>["5850","5851"],"Nandigram"=>["5860"],"Sariakandi"=>["5831","5830"],"Shibganj"=>["5810"]],"Tangail"=>["Tangail Sadar"=>["1901","1903","1904","1902","1900"],"Sakhipur"=>["1951","1950"],"Basail"=>["1920"],"Madhupur"=>["1997","1996"],"Ghatail"=>["1982","1983","1980","1984","1981"],"Kalihati"=>["1973","1974","1970","1977","1976","1972","1975","1971"],"Nagarpur"=>["1937","1936","1938"],"Mirzapur"=>["1941","1944","1942","1940","1945","1943"],"Gopalpur"=>["1990","1992","1991"],"Delduar"=>["1910","1913","1914","1911","1915","1912"],"Bhuapur"=>["1960"]],"Sherpur"=>["Nakla"=>["2151","2150"],"Nalitabari"=>["2111","2110"]],"Shariatpur"=>["Naria"=>["8021","8022","8024","8020","8023"],"Jajira"=>["8010"],"Gosairhat"=>["8050"]],"Rajbari"=>["Baliakandi"=>["7730","7731"],"Pangsha"=>["7723","7720","7721","7722"],"Rajbari Sadar"=>["7710","7711","7700"]],"Netrokona"=>["Kendua"=>["2480"],"Atpara"=>["2470"],"Barhatta"=>["2440"],"Durgapur"=>["6240"],"Kalmakanda"=>["2430"],"Madan"=>["2490"],"Mohanganj"=>["2446"],"Khaliajuri"=>["2460","2462"]],"Narsingdi"=>["Belabo"=>["1640"],"Palash"=>["1612","1613","1611","1610"],"Raypura"=>["1631","1632","1630"],"Shibpur"=>["1620"]],"Narayanganj"=>["Araihazar"=>["1450","1451"],"Bandar"=>["1410","1413","1411","1414","1412"],"Rupganj"=>["1462","1461","1464","1463","1460"]],"Mymensingh"=>["Bhaluka"=>["2240"],"Trishal"=>["2221","2223","2222","2220"],"Haluaghat"=>["2261","2260","2262"],"Muktagachha"=>["2210"],"Dhobaura"=>["2416","2417"],"Fulbaria"=>["2216"],"Mymensingh Sadar"=>["2202","2204","2201","2200","2205","2203"],"Nandail"=>["2291","2290"],"Phulpur"=>["2251","2250","2252"]],"Munshiganj"=>["Sirajdikhan"=>["1542","1541","1543","1544","1540"]],"Manikganj"=>["Manikganj Sadar"=>["1804","1802","1803","1801","1800"],"Saturia"=>["1811","1810"]],"Madaripur"=>["Madaripur Sadar"=>["7901","7903","7902","7900","7904"],"Kalkini"=>["7920","7921"],"Rajoir"=>["7911","7910"]],"Kishoreganj"=>["Bajitpur"=>["2336","2338","2337"],"Itna"=>["2390"],"Karimganj"=>["2310"],"Katiadi"=>["2331","2330"],"Kuliarchar"=>["2341","2340"],"Nikli"=>["2360"],"Pakundia"=>["2326"]],"Jamalpur"=>["Islampur"=>["2021","2022","2020"]],"Gopalganj"=>["Gopalganj Sadar"=>["8102","8013","8100","8101"],"Kashiani"=>["8133","8130","8131","8132"],"Kotalipara"=>["8110"],"Tungipara"=>["8121","8120"]],"Gazipur"=>["Sripur"=>["1741","1742"],"Kaliganj"=>["1720","1721","1722","1723"]],"Faridpur"=>["Faridpur Sadar"=>["7802","7803","7800","7801"],"Boalmari"=>["7860","7861"],"Alfadanga"=>["7870"],"Bhanga"=>["7830"],"Nagarkanda"=>["7840","7841"],"Charbhadrasan"=>["7810"],"Sadarpur"=>["7822","7821","7820"]],"Dhaka"=>["Dhamrai"=>["1350","1351"],"Keraniganj"=>["1312","1311","1313","1310"],"Nawabganj"=>["1323","1325","1322","1321","1324","1320"],"Savar"=>["1348","1341","1349","1342","1346","1347","1340","1344","1343","1345"]]];

        return $postcode;

    }



    /**
     * singlePostcodeInfo.
     *
     * @param 
     * @return string
     */
    public static function singlePostcodeInfo($district, $upzilla)
    {

        $postcode = ["Satkhira"=>["Satkhira Sadar"=>["9403","9402","9401","9400"],"Kalaroa"=>["9415","9413","9412","9410","9414","9411"],"Kaliganj"=>["1720","1721","1722","1723"]],"Narail"=>["Lohagara"=>["4398","4396","4397"],"Kalia"=>["7520"]],"Magura"=>["Magura Sadar"=>["7600"],"Mohammadpur"=>["1207","1225","7631","7630","7632"],"Sreepur"=>["1743","1747","1748","1745","1744","1740"]],"Kushtia"=>["Kumarkhali"=>["7010","7011"],"Mirpur"=>["1216","7032","7030","7031"],"Bheramara"=>["7042","7040","7041"]],"Khulna"=>["Paikgachha"=>["9284","9285","9281","9282","9283","9280"],"Phultala"=>["9210"]],"Jhenaidah"=>["Maheshpur"=>["7340"],"Kaliganj"=>["1720","1721","1722","1723"],"Kotchandpur"=>["7330"]],"Jashore"=>["Keshabpur"=>["7450"],"Jessore Sadar"=>["7406","7402","7407","7404","7403","7400","7401","7405"],"Chaugachha"=>["7410"],"Jhikargachha"=>["7420"]],"Chuadanga"=>["Damurhuda"=>["7222","7220","7221"],"Alamdanga"=>["7210","7211"]],"Bagerhat"=>["Bagerhat Sadar"=>["9300","9301","9302"],"Chitalmari"=>["9361","9360"],"Fakirhat"=>["9372","9370","9371"],"Kachua"=>["3630","3631","3632","3633"],"Mollahat"=>["9383","9382","9381","9380","9384","9385"],"Rampal"=>["9341","9343","9340","9342"]],"Sylhet"=>["Sylhet Sadar"=>["3106","3107","3104","3111","3112","3103","3113","3108","3109","3114","3105","3100","3102","3101"],"Bishwanath"=>["3130","3131","3133","3132","3134"],"Balaganj"=>["3120","3125","3122","3128","3124","3121","3127","3129","3126","3123"],"Fenchuganj"=>["3116","3117"],"Kanaighat"=>["3181","3183","3180","3182"]],"Sunamganj"=>["Chhatak"=>["3080","3081","3082","3893","3083","3084","3088","3087","3085","3086"],"Sunamganj Sadar"=>["3001","3002","3000"],"Tahirpur"=>["3030"]],"Maulvibazar"=>["Moulvibazar Sadar"=>["3203","3201","3202","3200"],"Kamalganj"=>["3220","3221","3224","3222","3223"],"Kulaura"=>["3237","3234","3235","3230","3232","3233","3231"],"Rajnagar"=>["3240"]],"Habiganj"=>["Baniachang"=>["3350","3351","3352"],"Bahubal"=>["3310"],"Chunarughat"=>["3321","3320","3322"],"Madhabpur"=>["3331","3330","3333","3332"],"Nabiganj"=>["3373","3372","3371","3374","3370"]],"Rangamati"=>["Rangamati Sadar"=>["4500"],"Kaptai"=>["4531","4530","4533","4532"],"Kaukhali"=>["8513","8512","8510","8511"]],"Noakhali"=>["Noakhali Sadar"=>["3811","3812","3809","3803","3807","3808","3806","3801","3800","3804","3802"],"Begumganj"=>["3831","3847","3822","3824","3820","3837","3821","3843","3848","3828","3825","3844","3829","3833","3842","3838","3823","3839","3841","3835","3834","3827","3832","3845"],"Chatkhil"=>["3879","3873","3870","3878","3877","3872","3871","3874","3881","3882","3883","3875"]],"Lakshmipur"=>["Ramganj"=>["3721","3725","3723","3724","3722","3720"]],"Khagrachari"=>["Mahalchhari"=>["4430"],"Manikchhari"=>["4460"],"Matiranga"=>["4450"],"Panchhari"=>["4410"]],"Feni"=>["Feni Sadar"=>["3901","3900","3903","3902"],"Sonagazi"=>["3932","3933","3931","3930"]],"Coxsbazar"=>["Kutubdia"=>["4720"],"Ramu"=>["4730"],"Teknaf"=>["4761","4762","4760"],"Ukhia"=>["4750"]],"Cumilla"=>["Barura"=>["3560","3562","3561"],"Brahmanpara"=>["3526"],"Chandina"=>["3510","3511"],"Daudkandi"=>["3518","3516","3519","3517"],"Homna"=>["3546"],"Comilla Sadar"=>["3501","3500","3503","3502","3504"],"Laksam"=>["3572","3570","3571"],"Muradnagar"=>["3543","3542","3540","3545","3541","3544"]],"Chattogram"=>["Boalkhali"=>["4366","4369","4365","4368","4363","4367","4364"],"Fatikchhari"=>["4352","4350","4354","4353","4351","4355"],"Hathazari"=>["4331","4335","4332","4330","4333","4339","4334","4337","4338"],"Lohagara"=>["4398","4396","4397"],"Mirsharai"=>["4321","4325","4323","4322","4324","4327","4320","4328"],"Patiya"=>["4371","4370"],"Rangunia"=>["4361","4360"],"Sandwip"=>["4300","4301","4302"],"Satkania"=>["4387","4388","4386"],"Sitakunda"=>["4312","4311","4313","4315","4316","4317","4314","4310"]],"Chandpur"=>["Chandpur Sadar"=>["3602","3600","3601","3603"],"Faridganj"=>["3651","3650","3653","3655","3654","3652"],"Kachua"=>["3630","3631","3632","3633"],"Shahrasti"=>["3623","3624","3621","3622","3620"]],"Brahmanbaria"=>["Nasirnagar"=>["3441","3440"],"Nabinagar"=>["3419","3417","3411","3410","3412","3414","3418","3415","3413"],"Sarail"=>["3432","3430","3431"],"Kasba"=>["3462","3463","3464","3460","3461"],"Akhaura"=>["3450","3451","3452"]],"Bandarban"=>["Bandarban Sadar"=>["4600"],"Thanchi"=>["4641","4630"],"Ruma"=>["4620"]],"Pirojpur"=>["Bhandaria"=>["8550","8552","8551"],"Kaukhali"=>["8513","8512","8510","8511"],"Mathbaria"=>["8565","8563","8562","8560","8566","8564","8561"],"Nazirpur"=>["8540","8541"],"Pirojpur Sadar"=>["8501","8502","8500"]],"Patuakhali"=>["Bauphal"=>["8621","8620","8622","8624","8623"],"Dashmina"=>["8630"],"Galachipa"=>["8640","8641"]],"Jhalokati"=>["Kathalia"=>["8431","8430","8432","8433"],"Rajapur"=>["8410"]],"Bhola"=>["Bhola Sadar"=>["8300","8301"]],"Barishal"=>["Muladi"=>["8252","8251","8250"],"Babuganj"=>["8210","8216","8212","8213","8215","8211","8214"],"Barishal Sadar"=>["8200","8201","8206","8205","8204","8202","8203"],"Banaripara"=>["8530","8531"]],"Barguna"=>["Amtali"=>["8710"],"Bamna"=>["8730"],"Barguna Sadar"=>["8700","8701"],"Betagi"=>["8740","8741"],"Patharghata"=>["8721","8720"]],"Thakurgaon"=>["Pirganj"=>["5110","5470"],"Baliadangi"=>["5140","5141"]],"Rangpur"=>["Badarganj"=>["5430","5431"],"Mithapukur"=>["5460"],"Gangachara"=>["5410"],"Kaunia"=>["5441","5440"],"Rangpur Sadar"=>["5402","5403","5404","5405","5400","5401"],"Pirgachha"=>["5450"],"Pirganj"=>["5110","5470"],"Taraganj"=>["5420"]],"Panchagarh"=>["Boda"=>["5010"],"Tetulia"=>["5030"]],"Nilphamari"=>["Nilphamari Sadar"=>["5300","5301"],"Jaldhaka"=>["5330"],"Domar"=>["5341","5340"],"Dimla"=>["5350","5351"]],"Lalmonirhat"=>["Aditmari"=>["5510"],"Kaliganj"=>["1720","1721","1722","1723"],"Hatibandha"=>["5530"],"Patgram"=>["5541","5542","5540"]],"Kurigram"=>["Kurigram Sadar"=>["5600","5601","5680"],"Bhurungamari"=>["5670"],"Phulbari"=>["5260"],"Rajarhat"=>["5611","5610"],"Ulipur"=>["5621","5620"],"Chilmari"=>["5630","5631"]],"Gaibandha"=>["Gaibandha sadar"=>["5700"],"Gobindaganj"=>["5740","5741"],"Palashbari"=>["5730"],"Sundarganj"=>["5721","5720"]],"Dinajpur"=>["Birampur"=>["5266"],"Birganj"=>["5220"],"Biral"=>["5210"],"Phulbari"=>["5260"],"Khansama"=>["5230","5231"],"Dinajpur Sadar"=>["5201","5200"],"Nawabganj"=>["1323","1325","1322","1321","1324","1320"],"Parbatipur"=>["5250"]],"Sirajgonj"=>["Sirajganj Sadar"=>["6701","6702","6700"],"Belkuchi"=>["6740","6751","6742","6741","6752"],"Kazipur"=>["6712","6710","6711"],"Shahjadpur"=>["6772","6773","6771","6770"],"Tarash"=>["6780"]],"Rajshahi"=>["Bagha"=>["6281","6280"],"Charghat"=>["6270","6271"],"Durgapur"=>["6240"],"Godagari"=>["6290","6291"]],"Pabna"=>["Bera"=>["6680","6682","6681","6683"],"Bhangura"=>["6640"],"Chatmohar"=>["6630"],"Ishwardi"=>["6621","6620","6622","6623"],"Pabna Sadar"=>["6602","6601","6600"],"Sujanagar"=>["6661","6660"]],"Nawabganj"=>["Bholahat"=>["6330"],"Shibganj"=>["5810"]],"Natore"=>["Natore Sadar"=>["6402","6401","6403","6400","6402","6401","6403","6400"]],"Naogaon"=>["Naogaon Sadar"=>["6500"],"Niamatpur"=>["6520"],"Raninagar"=>["6591","6590"],"Patnitala"=>["6540"],"Sapahar"=>["6561","6560"],"Badalgachhi"=>["6570"]],"Joypurhat"=>["Akkelpur"=>["5940","5941","5942"],"Kalai"=>["5930"],"Khetlal"=>["5920"],"Panchbibi"=>["5910"]],"Bogura"=>["Bogra Sadar"=>["5801","5800"],"Sherpur"=>["5841","5842","5840"],"Dhunat"=>["5850","5851"],"Nandigram"=>["5860"],"Sariakandi"=>["5831","5830"],"Shibganj"=>["5810"]],"Tangail"=>["Tangail Sadar"=>["1901","1903","1904","1902","1900"],"Sakhipur"=>["1951","1950"],"Basail"=>["1920"],"Madhupur"=>["1997","1996"],"Ghatail"=>["1982","1983","1980","1984","1981"],"Kalihati"=>["1973","1974","1970","1977","1976","1972","1975","1971"],"Nagarpur"=>["1937","1936","1938"],"Mirzapur"=>["1941","1944","1942","1940","1945","1943"],"Gopalpur"=>["1990","1992","1991"],"Delduar"=>["1910","1913","1914","1911","1915","1912"],"Bhuapur"=>["1960"]],"Sherpur"=>["Nakla"=>["2151","2150"],"Nalitabari"=>["2111","2110"]],"Shariatpur"=>["Naria"=>["8021","8022","8024","8020","8023"],"Jajira"=>["8010"],"Gosairhat"=>["8050"]],"Rajbari"=>["Baliakandi"=>["7730","7731"],"Pangsha"=>["7723","7720","7721","7722"],"Rajbari Sadar"=>["7710","7711","7700"]],"Netrokona"=>["Kendua"=>["2480"],"Atpara"=>["2470"],"Barhatta"=>["2440"],"Durgapur"=>["6240"],"Kalmakanda"=>["2430"],"Madan"=>["2490"],"Mohanganj"=>["2446"],"Khaliajuri"=>["2460","2462"]],"Narsingdi"=>["Belabo"=>["1640"],"Palash"=>["1612","1613","1611","1610"],"Raypura"=>["1631","1632","1630"],"Shibpur"=>["1620"]],"Narayanganj"=>["Araihazar"=>["1450","1451"],"Bandar"=>["1410","1413","1411","1414","1412"],"Rupganj"=>["1462","1461","1464","1463","1460"]],"Mymensingh"=>["Bhaluka"=>["2240"],"Trishal"=>["2221","2223","2222","2220"],"Haluaghat"=>["2261","2260","2262"],"Muktagachha"=>["2210"],"Dhobaura"=>["2416","2417"],"Fulbaria"=>["2216"],"Mymensingh Sadar"=>["2202","2204","2201","2200","2205","2203"],"Nandail"=>["2291","2290"],"Phulpur"=>["2251","2250","2252"]],"Munshiganj"=>["Sirajdikhan"=>["1542","1541","1543","1544","1540"]],"Manikganj"=>["Manikganj Sadar"=>["1804","1802","1803","1801","1800"],"Saturia"=>["1811","1810"]],"Madaripur"=>["Madaripur Sadar"=>["7901","7903","7902","7900","7904"],"Kalkini"=>["7920","7921"],"Rajoir"=>["7911","7910"]],"Kishoreganj"=>["Bajitpur"=>["2336","2338","2337"],"Itna"=>["2390"],"Karimganj"=>["2310"],"Katiadi"=>["2331","2330"],"Kuliarchar"=>["2341","2340"],"Nikli"=>["2360"],"Pakundia"=>["2326"]],"Jamalpur"=>["Islampur"=>["2021","2022","2020"]],"Gopalganj"=>["Gopalganj Sadar"=>["8102","8013","8100","8101"],"Kashiani"=>["8133","8130","8131","8132"],"Kotalipara"=>["8110"],"Tungipara"=>["8121","8120"]],"Gazipur"=>["Sripur"=>["1741","1742"],"Kaliganj"=>["1720","1721","1722","1723"]],"Faridpur"=>["Faridpur Sadar"=>["7802","7803","7800","7801"],"Boalmari"=>["7860","7861"],"Alfadanga"=>["7870"],"Bhanga"=>["7830"],"Nagarkanda"=>["7840","7841"],"Charbhadrasan"=>["7810"],"Sadarpur"=>["7822","7821","7820"]],"Dhaka"=>["Dhamrai"=>["1350","1351"],"Keraniganj"=>["1312","1311","1313","1310"],"Nawabganj"=>["1323","1325","1322","1321","1324","1320"],"Savar"=>["1348","1341","1349","1342","1346","1347","1340","1344","1343","1345"]]];

        return isset($postcode[$district][$upzilla])? $postcode[$district][$upzilla] : '';

    }

    
    /**
     * signUpRewardPoint
     *
     * @param
     * @return integer
     */
    public static function signUpRewardPoint()
    {
        $rewards_points =20;
        return $rewards_points;
    }

     /**
     * profileCompleteRewardPoint
     *
     * @param
     * @return integer
     */
    public static function profileCompleteRewardPoint()
    {
        $rewards_points =50;
        return $rewards_points;
    }

    /**
     * profilePointsList
     *
     * @param
     * @return integer
     */
    
    public static function profilePointsList()
    {
        $point_list = array(
            "participate_mobile" => 10,
            "participate_name" => 10,
            "participate_email" => 10,
            "participate_district" => 10,
            "participate_post_code" => 10,
            "participate_address" => 10,
           // "participate_nid" => 5,
            "participate_gender" => 10,
            "participate_religion" => 10,
            "participate_school" => 10,
            "participate_age" => 10,
        );
        return $point_list;
    }





}
