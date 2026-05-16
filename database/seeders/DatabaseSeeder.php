<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        DB::table('admins')->insertOrIgnore([
            'id'         => 1,
            'first_name' => 'Site',
            'last_name'  => 'Admin',
            'username'   => 'admin',
            'password'   => Hash::make('Admin@1234'),
            'email'      => 'admin@alburhanhealthcare.com',
            'status'     => '1',
            'added_by'   => 'system',
            'created_at' => '2026-04-30 07:38:24',
            'updated_at' => '2026-04-30 07:38:24',
        ]);

        // Doctors
        DB::table('doctors')->insertOrIgnore([
            ['id'=>1,'name'=>'Dr. Ayesha Khan','specialization'=>'Consultant Gynecologist','image'=>'dr._ayesha_khan_1.png','rating'=>4.90,'schedule'=>'{"monday":["09:00-13:00","14:00-17:00"],"wednesday":["09:00-13:00"],"friday":["14:00-18:00"]}','status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>2,'name'=>'Dr. Imran Siddiqui','specialization'=>'Cardiologist','image'=>'dr._imran_siddiqui_2.png','rating'=>4.80,'schedule'=>'{"tuesday":["10:00-14:00"],"thursday":["10:00-14:00"],"saturday":["09:00-12:00"]}','status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>3,'name'=>'Dr. Sana Tariq','specialization'=>'Child Specialist','image'=>'dr._sana_tariq_3.png','rating'=>4.90,'schedule'=>'{"monday":["08:00-12:00"],"tuesday":["13:00-17:00"],"thursday":["08:00-12:00"],"friday":["08:00-11:00"]}','status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>4,'name'=>'Dr. Hamza Rehman','specialization'=>'Orthopedic Surgeon','image'=>'dr._hamza_rehman_4.png','rating'=>4.70,'schedule'=>'{"monday":["11:00-15:00"],"wednesday":["11:00-15:00"],"friday":["09:00-13:00"]}','status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>5,'name'=>'Dr. Nadia Shah','specialization'=>'Dermatologist','image'=>'dr._nadia_shah_5.png','rating'=>4.80,'schedule'=>'{"tuesday":["09:00-13:00"],"thursday":["14:00-18:00"],"saturday":["10:00-14:00"]}','status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>6,'name'=>'Dr. Faisal Mehmood','specialization'=>'General Physician','image'=>'dr._faisal_mehmood_6.png','rating'=>4.60,'schedule'=>'{"monday":["08:00-12:00","14:00-18:00"],"tuesday":["08:00-12:00"],"wednesday":["14:00-18:00"],"thursday":["08:00-12:00"],"friday":["08:00-12:00"]}','status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>7,'name'=>'Dr. Mahnoor Iqbal','specialization'=>'ENT Specialist','image'=>'dr._mahnoor_iqbal_7.png','rating'=>4.70,'schedule'=>'{"monday":["09:00-12:00"],"wednesday":["14:00-17:00"],"friday":["10:00-13:00"]}','status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>8,'name'=>'Dr. Usman Cheema','specialization'=>'Neurologist','image'=>'dr._usman_cheema_8.png','rating'=>4.90,'status'=>'1','added_by'=>'admin','updated_by'=>'admin','created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
        ]);

        // Services
        DB::table('services')->insertOrIgnore([
            ['id'=>1,'service_name'=>'Cardiology','service_icon'=>'fas fa-heartbeat','service_description'=>'Comprehensive heart care including diagnostics, ECG, echocardiography and 24/7 cardiac emergency support by board-certified cardiologists.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>2,'service_name'=>'Pediatrics','service_icon'=>'fas fa-baby','service_description'=>'Compassionate care for infants, children and adolescents — vaccinations, growth monitoring, and treatment of common childhood illnesses.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>3,'service_name'=>'Orthopedics','service_icon'=>'fas fa-bone','service_description'=>'Advanced treatment for bone, joint and muscle conditions including fracture care, joint replacement and sports injury rehabilitation.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>4,'service_name'=>'Gynecology','service_icon'=>'fas fa-venus','service_description'=>'Complete women\'s health services covering routine check-ups, prenatal care, and minimally invasive gynecological surgery.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>5,'service_name'=>'Dermatology','service_icon'=>'fas fa-allergies','service_description'=>'Expert care for skin, hair and nail conditions — including acne, eczema, cosmetic dermatology and skin cancer screening.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>6,'service_name'=>'Emergency Care','service_icon'=>'fas fa-ambulance','service_description'=>'24/7 emergency department staffed by experienced physicians, with rapid triage and a fully equipped trauma response team.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>7,'service_name'=>'Diagnostic Imaging','service_icon'=>'fas fa-x-ray','service_description'=>'Modern imaging services including X-ray, ultrasound, CT and MRI — fast reports reviewed by senior radiologists.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>8,'service_name'=>'Laboratory Services','service_icon'=>'fas fa-flask','service_description'=>'Accurate, on-site laboratory testing for blood, pathology and microbiology with same-day results for most panels.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
        ]);

        // Testimonials
        DB::table('testimonials')->insertOrIgnore([
            ['id'=>1,'name'=>'Ayesha Malik','type'=>'Cardiology Patient','feedback_message'=>'The cardiology team at Al Burhan was exceptional. From the very first consultation to my follow-up, every step was handled with professionalism and genuine care.','user_image'=>'','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>2,'name'=>'Bilal Ahmed','type'=>'Father of Patient','feedback_message'=>'Our daughter was treated by the pediatric team and we couldn\'t be happier. The doctors were patient, kind and explained everything clearly. Highly recommended.','user_image'=>'','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>3,'name'=>'Fatima Noor','type'=>'Maternity Patient','feedback_message'=>'Throughout my pregnancy, the gynecology department was supportive and attentive. The delivery was smooth and the post-natal care was outstanding.','user_image'=>'','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>4,'name'=>'Zain Raza','type'=>'Orthopedic Patient','feedback_message'=>'After my knee surgery, the rehabilitation team helped me get back on my feet faster than I ever expected. Truly world-class facility.','user_image'=>'','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>5,'name'=>'Hira Saleem','type'=>'Dermatology Patient','feedback_message'=>'I have been visiting the dermatology clinic for over a year. The treatments are effective and the staff makes you feel at home every single time.','user_image'=>'','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
        ]);

        // FAQs
        DB::table('faqs')->insertOrIgnore([
            ['id'=>1,'question'=>'What are your operating hours?','answer'=>'Our outpatient clinics are open Monday to Saturday from 9:00 AM to 9:00 PM. The emergency department and ambulance service operate 24/7, every day of the year.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>2,'question'=>'How do I book an appointment?','answer'=>'You can book an appointment using the "Book Your Appointment" form on our home page, or call our helpline at +92 314 1110800. We confirm most bookings within 30 minutes.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>3,'question'=>'Do you accept health insurance?','answer'=>'Yes. We work with most major health insurance providers in Pakistan. Please contact our reception with your policy details and we will verify coverage before your visit.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>4,'question'=>'Is an ambulance service available?','answer'=>'Yes, our 24/7 ambulance service is available across the city. Each ambulance is equipped with essential life-support equipment and staffed by trained paramedics.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>5,'question'=>'Do you offer online consultations?','answer'=>'Yes, video consultations are available with most of our specialists. Select the "Online Consultation" option while booking, and we will send you a secure meeting link.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
            ['id'=>6,'question'=>'How do I get my lab or imaging reports?','answer'=>'Reports are usually ready within 24 hours and can be collected from the lab reception or downloaded from the patient portal using the credentials shared at registration.','status'=>1,'added_by'=>'admin','updated_by'=>null,'created_at'=>'2026-04-30 07:38:24','updated_at'=>'2026-04-30 07:38:24'],
        ]);

        // Appointment
        DB::table('appointments')->insertOrIgnore([
            ['id'=>1,'first_name'=>'Daniyal','last_name'=>'Khan','phone_no'=>'+44 1111 111111','email'=>'daniyal.khan.42501@gmail.com','requested_doctor'=>'Dr. Imran Siddiqui (Cardiologist)','requested_slot'=>'tuesday-15:00','message'=>'Follow-up consultation required.','assigned_doctor_id'=>null,'scheduled_at'=>null,'status'=>'pending','admin_notes'=>null,'updated_by'=>null,'created_at'=>'2026-04-30 07:48:37','updated_at'=>'2026-04-30 07:48:37'],
        ]);

        // Contact message
        DB::table('contact_messages')->insertOrIgnore([
            ['id'=>1,'name'=>'Daniyal Khan','email'=>'daniyal.khan.42501@gmail.com','phone'=>'03172959985','subject'=>'General Enquiry','message'=>'I would like to know more about your services and specialist availability.','status'=>'1','created_at'=>'2026-04-30 07:49:05','updated_at'=>'2026-04-30 07:49:05'],
        ]);
    }
}
