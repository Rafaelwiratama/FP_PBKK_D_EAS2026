<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KomikverseSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $hash = password_hash('password123', PASSWORD_DEFAULT);

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('detail_peminjaman')->truncate();
        $this->db->table('peminjaman')->truncate();
        $this->db->table('anggota')->truncate();
        $this->db->table('komik')->truncate();
        $this->db->table('genres')->truncate();
        $this->db->table('users')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        $this->db->table('users')->insertBatch([
            ['id' => 1, 'nama' => 'Admin Komikverse', 'email' => 'admin@komikverse.id', 'password_hash' => $hash, 'role' => 'admin', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama' => 'Petugas Perpustakaan', 'email' => 'petugas@komikverse.id', 'password_hash' => $hash, 'role' => 'petugas', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama' => 'Raka Pratama', 'email' => 'raka@komikverse.id', 'password_hash' => $hash, 'role' => 'anggota', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('genres')->insertBatch([
            ['id' => 1, 'nama_genre' => 'Mad Cave', 'slug' => 'mad-cave', 'deskripsi' => 'Koleksi komik terbitan Mad Cave Studios dengan cerita sci-fi, horor, aksi, dan komedi.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama_genre' => 'Image Comics', 'slug' => 'image-comics', 'deskripsi' => 'Komik independen penuh kisah epik, konspirasi, dan sci-fi dari Image Comics.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama_genre' => 'Dynamite', 'slug' => 'dynamite', 'deskripsi' => 'Komik aksi, horor klasik, petualangan fantasi, dan sci-fi terbitan Dynamite Entertainment.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'nama_genre' => 'Marvel Comics', 'slug' => 'marvel-comics', 'deskripsi' => 'Semesta superhero dan petualangan aksi ikonik dari Marvel Comics.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'nama_genre' => 'Dark Horse', 'slug' => 'dark-horse', 'deskripsi' => 'Komik petualangan, cyberpunk, fantasi, dan adaptasi populer dari Dark Horse Comics.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'nama_genre' => 'IDW', 'slug' => 'idw', 'deskripsi' => 'Komik waralaba populer seperti Sonic, TMNT, Star Trek, Godzilla, dan thriller dari IDW Publishing.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'nama_genre' => 'Valiant', 'slug' => 'valiant', 'deskripsi' => 'Komik superhero dan sci-fi aksi dari Valiant Entertainment & Alien Books.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'nama_genre' => 'Archie', 'slug' => 'archie', 'deskripsi' => 'Koleksi komik klasik ringan, komedi, dan edisi digest dari Archie Comics.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'nama_genre' => 'DC Comics', 'slug' => 'dc-comics', 'deskripsi' => 'Komik superhero, aksi, dan kisah legendaris dari DC Comics.', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'nama_genre' => 'Lainnya', 'slug' => 'lainnya', 'deskripsi' => 'Koleksi komik dari genre atau penerbit lainnya.', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $sqlFile = dirname(ROOTPATH, 2) . DIRECTORY_SEPARATOR . '02_DATABASE' . DIRECTORY_SEPARATOR . 'database.sql';
        if (is_file($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            if (preg_match('/INSERT INTO `komik`.*?;/s', $sql, $m)) {
                $this->db->query($m[0]);
            }
            if (preg_match('/UPDATE `komik` SET `is_hot`.*?;/s', $sql, $m)) {
                $this->db->query($m[0]);
            }
            if (preg_match('/INSERT INTO `anggota`.*?;/s', $sql, $m)) {
                $this->db->query($m[0]);
            }
            if (preg_match('/INSERT INTO `peminjaman`.*?;/s', $sql, $m)) {
                $this->db->query($m[0]);
            }
            if (preg_match('/INSERT INTO `detail_peminjaman`.*?;/s', $sql, $m)) {
                $this->db->query($m[0]);
            }
        }
    }
}
