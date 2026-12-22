<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Plugin version and other meta-data are defined here.
 *
 * @package     local_socialcert
 * @copyright   2025 Manuel Bojaca <manuel@buendata.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['ai_actioncall'] = 'Buat pesan profesional untuk unggahan LinkedIn Anda dengan satu klik';
$string['ai_field_heading'] = 'Teks unggahan';
$string['aiassistant_enabled'] = 'Aktifkan asisten AI';
$string['aiassistant_enabled_desc'] = 'Menampilkan kartu AI yang menyusun unggahan LinkedIn. Jika dinonaktifkan, hanya opsi Bagikan di LinkedIn yang ditampilkan. Setiap pembuatan teks menghabiskan kredit AI lisensi. Layanan AI Datacurso secara bawaan membatasi setiap pengguna hingga 5 permintaan AI per jam untuk plugin ini. Administrator hanya dapat menetapkan batas yang lebih ketat, di halaman pengaturan plugin pada Penyedia AI Datacurso.';
$string['aiassistantdisabled'] = 'Asisten AI dinonaktifkan di situs ini.';
$string['ailogoalt'] = 'Logo Datacurso';
$string['airegionlabel'] = 'Asisten AI untuk menyusun unggahan Anda';
$string['airesponsebtn'] = 'Aktifkan AI';
$string['avatarlabel'] = 'Foto profil {$a}';
$string['buttonlabelshare'] = 'Bagikan di LinkedIn';
$string['certerror'] = "Anda perlu memiliki sertifikat yang diterbitkan sebelum dapat membagikannya di LinkedIn.";
$string['certerrordownload'] = 'Dapatkan sertifikat Anda terlebih dahulu: unduh sertifikat dari halaman ini agar dapat dibagikan di LinkedIn.';
$string['certerrornoorg'] = 'Berbagi di LinkedIn belum tersedia: administrator situs harus mengonfigurasi ID organisasi.';
$string['certificate_url'] = 'Tautan';
$string['certificateimage'] = 'certificate.png';
$string['checkproviderratelimit'] = 'Batas penggunaan asisten Bagikan Sertifikat dengan AI';
$string['checkproviderratelimit_assistantoff'] = 'Asisten AI dinonaktifkan, sehingga tidak ada pembuatan teks yang dapat menghabiskan kredit AI.';
$string['checkproviderratelimit_creditonly'] = 'Asisten AI aktif dan hanya batas kredit yang berlaku untuk plugin ini: permintaan simultan dari satu pengguna dapat melampauinya. Penyedia AI Datacurso yang terpasang tidak memiliki batas permintaan yang diterapkan oleh layanan: perbarui ke versi 1.10.3 atau yang lebih baru.';
$string['checkproviderratelimit_details'] = 'Bagikan Sertifikat dengan AI tidak menghitung permintaan sendiri: layanan AI Datacurso yang menghitungnya, dengan batas bawaan 5 permintaan per pengguna per jam yang tetap berlaku meskipun dinonaktifkan di Moodle. Administrator hanya dapat menetapkan batas yang lebih ketat di halaman pengaturan penyedia. Setiap pembuatan teks oleh asisten AI menghabiskan kredit lisensi penyedia. Pemeriksaan ini hanya memberi informasi: tidak pernah memblokir asisten.';
$string['checkproviderratelimit_error'] = 'Asisten AI aktif dan tidak ada batas penggunaan yang berlaku untuk plugin ini: kredit AI dapat dihabiskan tanpa batas. Penyedia AI Datacurso yang terpasang tidak memiliki batas permintaan yang diterapkan oleh layanan: perbarui ke versi 1.10.3 atau yang lebih baru.';
$string['copyarticlebuttontext'] = 'Salin artikel LinkedIn';
$string['copyconfirmation'] = 'Disalin ✔';
$string['copyfailed'] = 'Teks tidak dapat disalin: browser Anda memblokir akses ke papan klip. Pilih teks lalu salin secara manual.';
$string['copytextlabel'] = 'Salin teks yang dibuat';
$string['description'] = 'Memungkinkan pengguna untuk membagikan sertifikat mereka langsung di LinkedIn.';
$string['errorcredits'] = 'Kredit AI tidak mencukupi. Silakan kunjungi <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Kelola Kredit</a> di Toko Datacurso untuk mengalokasikan atau membeli kredit tambahan. Atau hubungi administrator Anda.';
$string['errorgeneric'] = 'Terjadi kesalahan saat membuat konten. Silakan coba lagi nanti.';
$string['errorlicense'] = 'Lisensi Anda tidak diizinkan untuk melakukan permintaan ini. Kelola lisensi dan kredit Anda di <a href="https://shop.datacurso.com/index.php?m=tokens_manager" target="_blank">Kelola Kredit</a> di Toko Datacurso.';
$string['errorproviderdisabled'] = 'Asisten AI tidak tersedia karena penyedia AI Datacurso dinonaktifkan di situs ini. Silakan hubungi administrator situs.';
$string['eventaitextgenerated'] = 'Teks unggahan dibuat dengan AI';
$string['eventcertificateshared'] = 'Sertifikat dibagikan di jejaring sosial';
$string['generating'] = 'Sedang membuat…';
$string['invalidcmid'] = 'Pengenal aktivitas pada permintaan tidak valid.';
$string['invalidsocialmedia'] = 'Jejaring sosial yang diminta tidak didukung oleh asisten.';
$string['linkcertbuttontext'] = 'Bagikan di LinkedIn';
$string['linktext'] = 'Tautan sertifikat';
$string['nocertificateissued'] = 'Anda memerlukan sertifikat yang diterbitkan pada aktivitas ini sebelum dapat membuat teks unggahan.';
$string['noissue'] = 'Anda belum memiliki sertifikat yang diterbitkan untuk kursus ini.';
$string['notacertificateactivity'] = 'Aktivitas yang diminta bukan sertifikat khusus.';
$string['nothingtoshare'] = 'Belum ada apa pun yang dapat dibagikan untuk sertifikat ini.';
$string['organizationid'] = 'ID organisasi LinkedIn';
$string['organizationid_desc'] = 'ID numerik perusahaan/organisasi yang digunakan oleh LinkedIn Add-to-Profile. Biarkan kosong untuk menonaktifkan hingga dikonfigurasi.';
$string['organizationname'] = 'Nama organisasi LinkedIn';
$string['organizationname_desc'] = 'Nama organisasi yang akan ditampilkan di LinkedIn. Harus sama persis seperti yang terdaftar di LinkedIn. Biarkan kosong untuk menonaktifkan hingga dikonfigurasi.';
$string['pluginname'] = 'Bagikan Sertifikat dengan AI';
$string['popupblocked'] = 'Aktifkan pop-up untuk melanjutkan.';
$string['privacy:metadata'] = 'Plugin Share Certificate AI tidak menyimpan data pribadi apa pun di basis data situs. Plugin ini mengirim data ke layanan eksternal, yang dinyatakan di bawah, termasuk pseudonim yang digunakan Datacurso AI Provider sebagai pengganti ID pengguna.';
$string['privacy:metadata:aiservice'] = 'Data sertifikat dan kursus yang dikirim ke layanan AI Datacurso untuk menyusun teks unggahan. Data Curso LLC memproses data ini atas nama situs, sesuai dengan ketentuan pemrosesan datanya, melalui Datacurso AI Provider. Layanan tidak menyimpan teks permintaan; penyimpanan pada penyedia model bahasa eksternal mengikuti ketentuannya sendiri. Yang disimpan dikaitkan dengan pseudonim pengguna: penghitung batas hingga jendelanya berakhir, permintaan tanpa tanda tangan yang valid selama 90 hari, dan rincian pemakaian, yang kehilangan pseudonimnya setelah 90 hari dan dihapus setelah 400 hari. Datacurso AI Provider menghapus dan mengekspor catatan ini melalui API privasi Moodle. Buku kredit toko lisensi disimpan selama lisensi masih ada; akses atau penghapusannya diminta melalui dukungan Datacurso di https://shop.datacurso.com. Pseudonim pengguna adalah pseudonim yang sama yang digunakan Datacurso AI Provider untuk semua plugin AI Datacurso, sehingga permintaan akses dan penghapusan mengidentifikasi pengguna melalui pseudonim yang sama.';
$string['privacy:metadata:aiservice:certname'] = 'Nama sertifikat yang menjadi topik unggahan.';
$string['privacy:metadata:aiservice:coursename'] = 'Nama kursus tempat sertifikat tersebut berasal.';
$string['privacy:metadata:aiservice:lang'] = 'Bahasa pengguna yang meminta pembuatan teks, agar teks ditulis dalam bahasa tersebut.';
$string['privacy:metadata:aiservice:organizationname'] = 'Nama organisasi penerbit yang dikonfigurasi oleh administrator situs.';
$string['privacy:metadata:aiservice:sitedata'] = 'Pengenal situs dan URL situs yang digunakan untuk mengotorisasi permintaan.';
$string['privacy:metadata:aiservice:socialmedia'] = 'Jejaring sosial tujuan unggahan, yang dipilih oleh pengguna.';
$string['privacy:metadata:aiservice:userid'] = 'Pseudonim pengguna yang meminta pembuatan teks, khusus untuk situs ini dan diturunkan dari ID-nya. Datacurso AI Provider menggunakannya sebagai pengganti ID pengguna Moodle sebelum permintaan meninggalkan situs, sehingga ID asli tidak pernah dikirim. Pseudonim ini sama dengan yang digunakan Datacurso AI Provider untuk semua plugin AI Datacurso.';
$string['privacy:metadata:linkedin'] = 'Data kredensial yang dikirim ke LinkedIn saat pengguna membagikan sertifikat di profilnya. Data hanya dikirim saat pengguna membuka tautan berbagi, dan LinkedIn menjadi pengendali atas apa yang ditambahkan pengguna ke profilnya. LinkedIn menyimpannya selama pengguna mempertahankannya di profil, sesuai kebijakan privasinya, dan pengguna dapat menghapusnya kapan saja. Permintaan akses atau penghapusan ditujukan ke LinkedIn sesuai kebijakan privasinya di https://www.linkedin.com/legal/privacy-policy.';
$string['privacy:metadata:linkedin:certificationname'] = 'Nama sertifikasi yang ditambahkan ke profil LinkedIn.';
$string['privacy:metadata:linkedin:credentialcode'] = 'Kode kredensial dari penerbitan sertifikat.';
$string['privacy:metadata:linkedin:expirationdate'] = 'Bulan dan tahun sertifikat kedaluwarsa, jika sertifikat memiliki tanggal kedaluwarsa.';
$string['privacy:metadata:linkedin:issuedate'] = 'Bulan dan tahun penerbitan sertifikat.';
$string['privacy:metadata:linkedin:organizationid'] = 'Pengenal numerik organisasi LinkedIn yang dikonfigurasi oleh administrator situs.';
$string['privacy:metadata:linkedin:verificationlink'] = 'Tautan verifikasi publik dari sertifikat.';
$string['providerlimit_active'] = 'Penyedia AI Datacurso membatasi plugin ini hingga {$a->limit} kredit per pengguna setiap {$a->window}.';
$string['providerlimit_assistantoff'] = 'Asisten AI dinonaktifkan, sehingga tidak ada pembuatan teks yang dapat menghabiskan kredit AI. Saat aktif, layanan AI Datacurso secara bawaan membatasi setiap pengguna hingga 5 permintaan per jam.';
$string['providerlimit_configure'] = 'Konfigurasikan batas penggunaan penyedia';
$string['providerlimit_creditonly'] = 'Batas kredit baru menghitung kredit setelah AI menjawab, sehingga beberapa permintaan yang dikirim bersamaan oleh satu pengguna dapat diterima semuanya dan melampaui batas. Penyedia AI Datacurso yang terpasang tidak memiliki batas permintaan, yang dihitung layanan sebelum pembuatan teks: perbarui ke versi 1.10.3 atau yang lebih baru.';
$string['providerlimit_creditonly_title'] = 'Permintaan simultan dapat melampaui batas kredit';
$string['providerlimit_missing'] = 'Penyedia AI Datacurso yang terpasang tidak memiliki batas permintaan yang diterapkan oleh layanan. Setiap pembuatan teks menghabiskan kredit AI lisensi, dan pengguna dengan sertifikat yang telah diterbitkan dapat memanggil layanan web pembuatan teks secara langsung dan berulang. Perbarui penyedia ke versi 1.10.3 atau yang lebih baru.';
$string['providerlimit_missing_title'] = 'Kredit AI tidak terlindungi';
$string['providerlimit_notice'] = 'Batas penggunaan asisten AI';
$string['providerlimit_requests_active'] = 'Layanan AI Datacurso membatasi plugin ini hingga {$a->limit} permintaan per pengguna setiap {$a->window}. Setiap permintaan dihitung sebelum teks dibuat.';
$string['sharecompleted'] = 'Berbagi di LinkedIn telah selesai.';
$string['shareinstruction'] = 'Rayakan pencapaian Anda! Klik di bawah ini untuk menampilkan sertifikat Anda di LinkedIn dan beri tahu jaringan Anda tentang keberhasilan Anda:';
$string['sharenowavailable'] = 'Sertifikat Anda telah diterbitkan, sehingga sekarang Anda dapat membagikannya di LinkedIn.';
$string['sharesubtitle'] = 'Kami akan memublikasikan tautan yang dapat diverifikasi ke sertifikat Anda.';
$string['sharetitle'] = 'Bagikan pencapaian Anda di LinkedIn';
$string['socialcert:useaiassistant'] = 'Menggunakan asisten AI untuk menyusun teks unggahan';
$string['socialcert:viewsharepanel'] = 'Melihat panel untuk membagikan sertifikat di jejaring sosial';
$string['verifywarning'] = 'Verifikasi sertifikat dinonaktifkan, sehingga tautan yang dipublikasikan di LinkedIn tidak dapat diverifikasi oleh pihak ketiga.';
$string['whatsharelabel'] = 'Apa yang kami bagikan?';
